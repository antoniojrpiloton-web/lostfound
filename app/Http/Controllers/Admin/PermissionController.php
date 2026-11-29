<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Services\Audit\AuditService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Permission\PermissionRegistrar;

class PermissionController extends Controller
{
    public const CORE_PERMISSION_KEYS = [
        'public.browse',
        'report.create',
        'report.view_own',
        'report.encode_on_behalf',
        'report.view_org',
        'report.update_org',
        'report.verify',
        'report.reject',
        'report.photo_exception',
        'image.review',
        'match.view',
        'match.review',
        'claim.create',
        'claim.view_own',
        'claim.view_org',
        'claim.evidence_view',
        'claim.request_info',
        'claim.approve',
        'claim.reject',
        'claim.complete',
        'recovery.record',
        'recovery.confirm',
        'custody.manage',
        'disposal.view',
        'disposal.propose',
        'disposal.approve',
        'staff.invite',
        'staff.manage',
        'organization.manage',
        'masterdata.manage',
        'location.manage',
        'settings.manage',
        'analytics.view',
        'export.generate',
        'audit.view',
    ];

    public function __construct(public AuditService $auditService) {}

    public function index(Request $request): View
    {
        $permissions = Permission::query()
            ->with('roles')
            ->orderBy('group')
            ->orderBy('key')
            ->paginate(20);

        $groups = Permission::query()
            ->select('group')
            ->distinct()
            ->orderBy('group')
            ->pluck('group');

        $stats = [
            'total_permissions' => Permission::query()->count(),
            'total_groups' => $groups->count(),
            'direct_assignments' => DB::table(config('permission.table_names.model_has_permissions', 'model_has_permissions'))->count(),
        ];

        return view('admin.rbac.permissions', compact('permissions', 'groups', 'stats'));
    }

    public function show(Permission $permission): JsonResponse
    {
        $permission->load('roles');

        return response()->json([
            'permission' => [
                'id' => $permission->id,
                'key' => $permission->key,
                'name' => $permission->name,
                'group' => $permission->group,
                'description' => (string) ($permission->description ?? ''),
                'is_core' => in_array($permission->key, self::CORE_PERMISSION_KEYS, true),
                'roles' => $permission->roles->pluck('name')->values()->all(),
                'direct_users_count' => $permission->users()->count(),
            ],
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'key' => ['required', 'string', 'max:80', 'regex:/^[a-z][a-z0-9._]*$/', Rule::unique('permissions', 'key')],
            'name' => ['required', 'string', 'max:120'],
            'group' => ['required', 'string', 'max:50', 'regex:/^[a-z][a-z0-9_-]*$/'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $permission = Permission::create([
            'key' => strtolower(trim($validated['key'])),
            'name' => trim($validated['name']),
            'group' => strtolower(trim($validated['group'])),
            'guard_name' => 'web',
            'description' => $validated['description'] ?? null,
        ]);

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $this->auditService->record(
            action: 'rbac.permission_created',
            auditable: $permission,
            newValues: [
                'key' => $permission->key,
                'name' => $permission->name,
                'group' => $permission->group,
            ],
            actor: $request->user(),
            request: $request,
        );

        return response()->json([
            'message' => __('Permission :key created successfully.', ['key' => $permission->key]),
            'permission' => $permission,
        ], 201);
    }

    public function update(Request $request, Permission $permission): JsonResponse
    {
        $isCore = in_array($permission->key, self::CORE_PERMISSION_KEYS, true);

        $validated = $request->validate([
            'key' => ['nullable', 'string', 'max:80', 'regex:/^[a-z][a-z0-9._]*$/', Rule::unique('permissions', 'key')->ignore($permission->id)],
            'name' => ['required', 'string', 'max:120'],
            'group' => ['required', 'string', 'max:50', 'regex:/^[a-z][a-z0-9_-]*$/'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $oldValues = [
            'key' => $permission->key,
            'name' => $permission->name,
            'group' => $permission->group,
            'description' => $permission->description,
        ];

        $permission->forceFill([
            'key' => $isCore ? $permission->key : strtolower(trim((string) ($validated['key'] ?? $permission->key))),
            'name' => trim($validated['name']),
            'group' => strtolower(trim($validated['group'])),
            'description' => $validated['description'] ?? null,
        ])->save();

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $this->auditService->record(
            action: 'rbac.permission_updated',
            auditable: $permission,
            oldValues: $oldValues,
            newValues: [
                'key' => $permission->key,
                'name' => $permission->name,
                'group' => $permission->group,
                'description' => $permission->description,
            ],
            actor: $request->user(),
            request: $request,
        );

        return response()->json([
            'message' => __('Permission :key updated successfully.', ['key' => $permission->key]),
            'permission' => $permission->fresh(),
        ]);
    }

    public function destroy(Request $request, Permission $permission): JsonResponse
    {
        if (in_array($permission->key, self::CORE_PERMISSION_KEYS, true)) {
            return response()->json([
                'message' => __('Core system permissions cannot be deleted.'),
            ], 422);
        }

        $oldValues = ['key' => $permission->key, 'name' => $permission->name];
        $key = $permission->key;

        $permission->delete();

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $this->auditService->record(
            action: 'rbac.permission_deleted',
            auditable: null,
            oldValues: $oldValues,
            actor: $request->user(),
            request: $request,
        );

        return response()->json([
            'message' => __('Permission :key deleted.', ['key' => $key]),
        ]);
    }
}
