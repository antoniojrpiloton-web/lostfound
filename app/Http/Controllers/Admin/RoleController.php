<?php

namespace App\Http\Controllers\Admin;

use App\Enums\RoleScope;
use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\Role;
use App\Services\Audit\AuditService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Permission\PermissionRegistrar;

class RoleController extends Controller
{
    public const CORE_ROLE_KEYS = [
        'platform_super_admin',
        'institution_admin',
        'institution_staff',
        'public_user',
    ];

    public function __construct(public AuditService $auditService) {}

    public function index(): View
    {
        $roles = Role::query()
            ->withCount(['permissions', 'users'])
            ->with('permissions')
            ->orderByRaw("FIELD(scope, 'platform', 'organization', 'public')")
            ->orderBy('name')
            ->paginate(15);

        $permissionsByGroup = Permission::query()
            ->orderBy('group')
            ->orderBy('name')
            ->get()
            ->groupBy('group');

        $stats = [
            'total_roles' => Role::query()->count(),
            'custom_roles' => Role::query()->whereNotIn('key', self::CORE_ROLE_KEYS)->count(),
            'total_permissions' => Permission::query()->count(),
            'total_assignments' => DB::table(config('permission.table_names.role_has_permissions', 'role_has_permissions'))->count(),
        ];

        return view('admin.rbac.roles', compact('roles', 'permissionsByGroup', 'stats'));
    }

    public function show(Role $role): JsonResponse
    {
        $role->load('permissions');

        return response()->json([
            'role' => [
                'id' => $role->id,
                'key' => $role->key,
                'name' => $role->name,
                'scope' => $role->scope instanceof RoleScope ? $role->scope->value : (string) $role->scope,
                'description' => (string) ($role->description ?? ''),
                'is_core' => in_array($role->key, self::CORE_ROLE_KEYS, true),
                'users_count' => $role->users()->count(),
            ],
            'permission_ids' => $role->permissions->pluck('id')->values()->all(),
        ]);
    }

    public function permissions(Role $role): View
    {
        $role->load('permissions');
        $assignedIds = $role->permissions->pluck('id')->all();
        $permissions = Permission::query()
            ->orderBy('group')
            ->orderBy('key')
            ->get();

        return view('admin.rbac.role-permissions', compact('role', 'permissions', 'assignedIds'));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('roles', 'name')],
            'key' => ['nullable', 'string', 'max:50', 'regex:/^[a-z][a-z0-9_]*$/', Rule::unique('roles', 'key')],
            'scope' => ['required', 'string', Rule::in(RoleScope::values())],
            'description' => ['nullable', 'string', 'max:500'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['integer', Rule::exists('permissions', 'id')],
        ]);

        $key = trim((string) ($validated['key'] ?? ''));
        if ($key === '') {
            $key = Str::snake(Str::slug($validated['name'], ' '));
        }

        if (Role::query()->where('key', $key)->exists()) {
            return response()->json([
                'message' => __('A role with this key already exists.'),
                'errors' => ['key' => [__('A role with this key already exists.')]],
            ], 422);
        }

        $role = Role::create([
            'key' => $key,
            'name' => trim($validated['name']),
            'guard_name' => 'web',
            'scope' => $validated['scope'],
            'description' => $validated['description'] ?? null,
        ]);

        if (! empty($validated['permissions'])) {
            $perms = Permission::query()->whereIn('id', $validated['permissions'])->get();
            $role->syncPermissions($perms);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $this->auditService->record(
            action: 'rbac.role_created',
            auditable: $role,
            newValues: [
                'key' => $role->key,
                'name' => $role->name,
                'scope' => $role->scope instanceof RoleScope ? $role->scope->value : (string) $role->scope,
                'permission_count' => $role->permissions()->count(),
            ],
            actor: $request->user(),
            request: $request,
        );

        return response()->json([
            'message' => __('Role :name created successfully.', ['name' => $role->name]),
            'role' => $role->fresh('permissions'),
        ], 201);
    }

    public function update(Request $request, Role $role): JsonResponse
    {
        $isCore = in_array($role->key, self::CORE_ROLE_KEYS, true);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('roles', 'name')->ignore($role->id)],
            'key' => ['nullable', 'string', 'max:50', 'regex:/^[a-z][a-z0-9_]*$/', Rule::unique('roles', 'key')->ignore($role->id)],
            'scope' => ['required', 'string', Rule::in(RoleScope::values())],
            'description' => ['nullable', 'string', 'max:500'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['integer', Rule::exists('permissions', 'id')],
        ]);

        $oldValues = [
            'key' => $role->key,
            'name' => $role->name,
            'scope' => $role->scope instanceof RoleScope ? $role->scope->value : (string) $role->scope,
            'description' => $role->description,
        ];

        $newKey = $isCore ? $role->key : (trim((string) ($validated['key'] ?? '')) ?: $role->key);
        $newScope = $isCore ? ($role->scope instanceof RoleScope ? $role->scope->value : (string) $role->scope) : $validated['scope'];

        $role->forceFill([
            'key' => $newKey,
            'name' => trim($validated['name']),
            'scope' => $newScope,
            'description' => $validated['description'] ?? null,
        ])->save();

        if ($request->has('permissions')) {
            $perms = Permission::query()->whereIn('id', $validated['permissions'] ?? [])->get();
            $role->syncPermissions($perms);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $this->auditService->record(
            action: 'rbac.role_updated',
            auditable: $role,
            oldValues: $oldValues,
            newValues: [
                'key' => $role->key,
                'name' => $role->name,
                'scope' => $newScope,
                'description' => $role->description,
            ],
            actor: $request->user(),
            request: $request,
        );

        return response()->json([
            'message' => __('Role :name updated successfully.', ['name' => $role->name]),
            'role' => $role->fresh('permissions'),
        ]);
    }

    public function syncPermissions(Request $request, Role $role): JsonResponse
    {
        $validated = $request->validate([
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['integer', Rule::exists('permissions', 'id')],
        ]);

        $oldKeys = $role->permissions()->pluck('key')->sort()->values()->all();
        $perms = Permission::query()->whereIn('id', $validated['permissions'] ?? [])->get();
        $role->syncPermissions($perms);
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $newKeys = $role->fresh('permissions')->permissions->pluck('key')->sort()->values()->all();

        $this->auditService->record(
            action: 'rbac.role_permissions_synced',
            auditable: $role,
            oldValues: ['permissions' => $oldKeys],
            newValues: ['permissions' => $newKeys],
            actor: $request->user(),
            request: $request,
        );

        return response()->json([
            'message' => __('Assigned :count permission(s) to :role.', [
                'count' => count($newKeys),
                'role' => $role->name,
            ]),
            'permission_ids' => $perms->pluck('id')->values()->all(),
        ]);
    }

    public function togglePermission(Request $request, Role $role): JsonResponse
    {
        $validated = $request->validate([
            'permission_id' => ['required', 'integer', Rule::exists('permissions', 'id')],
            'enabled' => ['required', 'boolean'],
        ]);

        $permission = Permission::query()->findOrFail((int) $validated['permission_id']);
        $enabled = (bool) $validated['enabled'];

        if ($enabled) {
            $role->givePermissionTo($permission);
        } else {
            $role->revokePermissionTo($permission);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $this->auditService->record(
            action: $enabled ? 'rbac.role_permission_granted' : 'rbac.role_permission_revoked',
            auditable: $role,
            newValues: [
                'role' => $role->key,
                'permission' => $permission->key,
                'enabled' => $enabled,
            ],
            actor: $request->user(),
            request: $request,
        );

        return response()->json([
            'message' => $enabled
                ? __('Granted :perm to :role.', ['perm' => $permission->key, 'role' => $role->name])
                : __('Revoked :perm from :role.', ['perm' => $permission->key, 'role' => $role->name]),
            'enabled' => $enabled,
            'permission_count' => $role->permissions()->count(),
        ]);
    }

    public function destroy(Request $request, Role $role): JsonResponse
    {
        if (in_array($role->key, self::CORE_ROLE_KEYS, true)) {
            return response()->json([
                'message' => __('Core system roles cannot be deleted.'),
            ], 422);
        }

        if ($role->memberships()->exists() || $role->invitations()->exists()) {
            return response()->json([
                'message' => __('This role is linked to station memberships or invitations and cannot be deleted.'),
            ], 422);
        }

        $oldValues = ['key' => $role->key, 'name' => $role->name];
        $roleName = $role->name;

        $role->delete();

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $this->auditService->record(
            action: 'rbac.role_deleted',
            auditable: null,
            oldValues: $oldValues,
            actor: $request->user(),
            request: $request,
        );

        return response()->json([
            'message' => __('Role :name deleted.', ['name' => $roleName]),
        ]);
    }
}
