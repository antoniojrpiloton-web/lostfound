<?php

namespace App\Http\Controllers\Admin;

use App\Enums\MembershipStatus;
use App\Enums\RoleScope;
use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use App\Models\ItemDisposal;
use App\Models\ItemRecovery;
use App\Models\ItemReport;
use App\Models\Organization;
use App\Models\OrganizationMembership;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Services\Audit\AuditService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Permission\PermissionRegistrar;

class UserAccessController extends Controller
{
    public function __construct(public AuditService $auditService) {}

    public function index(): View
    {
        $users = User::query()
            ->with(['roles.permissions', 'permissions', 'activeMemberships.organization', 'activeMemberships.role'])
            ->latest('id')
            ->paginate(15);

        $roles = Role::query()
            ->with('permissions')
            ->orderByRaw("FIELD(scope, 'platform', 'organization', 'public')")
            ->orderBy('name')
            ->get();

        $permissionsByGroup = Permission::query()
            ->orderBy('group')
            ->orderBy('name')
            ->get()
            ->groupBy('group');

        $organizations = Organization::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.rbac.users', compact('users', 'roles', 'permissionsByGroup', 'organizations'));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')],
            'roles' => ['required', 'array', 'min:1'],
            'roles.*' => ['integer', Rule::exists('roles', 'id')],
            'organization_id' => ['nullable', 'integer', Rule::exists('organizations', 'id')],
            'status' => ['required', 'string', Rule::in(UserStatus::values())],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $actor = $request->user();
        $roles = Role::query()->whereIn('id', $validated['roles'])->get();
        $hasInstitutionalRole = $roles->contains(fn (Role $r): bool => in_array($r->scope, [RoleScope::Platform, RoleScope::Organization], true));
        $hasPassword = ! empty($validated['password']);

        if (! $hasInstitutionalRole && $hasPassword) {
            return response()->json([
                'message' => __('Credentials can only be set for institutional system users, not public item-tracking accounts.'),
                'errors' => ['password' => [__('Credentials can only be set for institutional system users, not public item-tracking accounts.')]],
            ], 422);
        }

        $orgScopedRole = $roles->first(fn (Role $r): bool => $r->scope === RoleScope::Organization);
        if ($orgScopedRole !== null && empty($validated['organization_id'])) {
            return response()->json([
                'message' => __('Please select a Police Station or Assistance Booth for organization-scoped roles.'),
                'errors' => ['organization_id' => [__('Organization is required for institutional roles.')]],
            ], 422);
        }

        $user = DB::transaction(function () use ($validated, $roles, $actor): User {
            $newStatus = UserStatus::from($validated['status']);
            $newUser = User::query()->create([
                'name' => trim($validated['name']),
                'email' => strtolower(trim($validated['email'])),
                'locale' => (string) config('localization.default', 'en'),
                'status' => $newStatus,
                'password' => ! empty($validated['password']) ? $validated['password'] : null,
            ]);
            $newUser->forceFill(['email_verified_at' => now()])->save();

            $platformRole = $roles->first(fn (Role $r): bool => $r->scope === RoleScope::Platform);
            $orgRole = $roles->first(fn (Role $r): bool => $r->scope === RoleScope::Organization);
            $primaryInstitutionalRole = $platformRole ?? $orgRole;

            if ($primaryInstitutionalRole !== null) {
                $targetOrgId = $primaryInstitutionalRole->scope === RoleScope::Platform
                    ? null
                    : (int) $validated['organization_id'];

                OrganizationMembership::query()->create([
                    'user_id' => $newUser->id,
                    'organization_id' => $targetOrgId,
                    'role_id' => $primaryInstitutionalRole->id,
                    'status' => $newStatus === UserStatus::Active ? MembershipStatus::Active : MembershipStatus::Suspended,
                    'invited_by' => $actor?->id,
                    'approved_by' => $actor?->id,
                    'approved_at' => now(),
                ]);
            }

            $newUser->syncRoles($roles);

            return $newUser;
        });

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $this->auditService->record(
            action: 'rbac.user_created',
            auditable: $user,
            newValues: [
                'email' => $user->email,
                'roles' => $roles->pluck('key')->values()->all(),
                'has_password' => $user->password !== null,
            ],
            actor: $actor,
            request: $request,
        );

        return response()->json([
            'message' => __('User :name created successfully.', ['name' => $user->name]),
            'user' => $user->fresh('roles'),
        ], 201);
    }

    public function updateInfo(Request $request, User $user): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'status' => ['required', 'string', Rule::in(UserStatus::values())],
            'organization_id' => ['nullable', 'integer', Rule::exists('organizations', 'id')],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        if ($user->isPlatformSuperAdmin() && $validated['status'] !== UserStatus::Active->value) {
            return response()->json([
                'message' => __('Platform Super Administrator accounts cannot be suspended.'),
            ], 422);
        }

        $isSystemUser = $user->isInstitutionalUser();
        if (! $isSystemUser && ! empty($validated['password'])) {
            return response()->json([
                'message' => __('Credentials can only be set for institutional system users, not public item-tracking accounts.'),
                'errors' => ['password' => [__('Credentials can only be set for institutional system users, not public item-tracking accounts.')]],
            ], 422);
        }

        $oldValues = [
            'name' => $user->name,
            'email' => $user->email,
            'status' => $user->status instanceof UserStatus ? $user->status->value : (string) $user->status,
        ];

        $updates = [
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'status' => UserStatus::from($validated['status']),
        ];

        if (! empty($validated['password'])) {
            $updates['password'] = $validated['password'];
            $updates['email_verified_at'] = $user->email_verified_at ?? now();
        }

        $user->forceFill($updates)->save();

        if (array_key_exists('organization_id', $validated) && ! empty($validated['organization_id'])) {
            $orgMembership = $user->activeMemberships()
                ->whereHas('role', fn ($q) => $q->where('scope', RoleScope::Organization->value))
                ->first();

            if ($orgMembership instanceof OrganizationMembership) {
                $orgMembership->forceFill([
                    'organization_id' => (int) $validated['organization_id'],
                ])->save();
            }
        }

        if ($updates['status'] === UserStatus::Suspended) {
            OrganizationMembership::query()
                ->where('user_id', $user->id)
                ->update(['status' => MembershipStatus::Suspended]);

            if (config('session.driver') === 'database') {
                DB::table(config('session.table', 'sessions'))
                    ->where('user_id', $user->id)
                    ->delete();
            }
        } elseif ($updates['status'] === UserStatus::Active) {
            OrganizationMembership::query()
                ->where('user_id', $user->id)
                ->update(['status' => MembershipStatus::Active]);
        }

        $this->auditService->record(
            action: 'rbac.user_updated',
            auditable: $user,
            oldValues: $oldValues,
            newValues: [
                'name' => $user->name,
                'email' => $user->email,
                'status' => $validated['status'],
                'organization_id' => $validated['organization_id'] ?? null,
                'password_changed' => ! empty($validated['password']),
            ],
            actor: $request->user(),
            request: $request,
        );

        return response()->json([
            'message' => __('User :name updated successfully.', ['name' => $user->name]),
        ]);
    }

    public function updatePassword(Request $request, User $user): JsonResponse
    {
        if (! $user->isInstitutionalUser()) {
            return response()->json([
                'message' => __('Credentials can only be set for institutional system users, not public item-tracking accounts.'),
            ], 422);
        }

        $validated = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user->forceFill([
            'password' => $validated['password'],
            'email_verified_at' => $user->email_verified_at ?? now(),
        ])->save();

        $this->auditService->record(
            action: 'rbac.user_credentials_updated',
            auditable: $user,
            newValues: ['user_id' => $user->id, 'email' => $user->email],
            actor: $request->user(),
            request: $request,
        );

        return response()->json([
            'message' => __('Password credentials updated for :name.', ['name' => $user->name]),
        ]);
    }

    public function destroy(Request $request, User $user): JsonResponse
    {
        $actor = $request->user();
        if ($actor instanceof User && $actor->id === $user->id) {
            return response()->json([
                'message' => __('You cannot delete your own active account.'),
            ], 422);
        }

        if ($user->isPlatformSuperAdmin()) {
            return response()->json([
                'message' => __('Platform Super Administrator accounts cannot be deleted.'),
            ], 422);
        }

        $hasHistory = $user->reportedItems()->exists()
            || $user->claims()->exists()
            || ItemReport::query()->where('encoded_by', $user->id)->orWhere('verified_by', $user->id)->exists()
            || ItemRecovery::query()->where('claimant_user_id', $user->id)->orWhere('processed_by', $user->id)->orWhere('confirmed_by', $user->id)->exists()
            || ItemDisposal::query()->where('proposed_by', $user->id)->orWhere('approved_by', $user->id)->exists();

        if ($hasHistory) {
            return response()->json([
                'message' => __('This user has linked report, claim, or custody records. Suspend the account instead of deleting it.'),
            ], 422);
        }

        $oldValues = ['name' => $user->name, 'email' => $user->email];
        $deletedName = $user->name;

        DB::transaction(function () use ($user): void {
            OrganizationMembership::query()->where('user_id', $user->id)->delete();
            if (config('session.driver') === 'database') {
                DB::table(config('session.table', 'sessions'))->where('user_id', $user->id)->delete();
            }
            $user->delete();
        });

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $this->auditService->record(
            action: 'rbac.user_deleted',
            auditable: null,
            oldValues: $oldValues,
            actor: $actor,
            request: $request,
        );

        return response()->json([
            'message' => __('User :name deleted.', ['name' => $deletedName]),
        ]);
    }

    public function show(Request $request, User $user): JsonResponse|View
    {
        $user->load(['roles.permissions', 'permissions', 'activeMemberships']);
        $membership = $user->activeInstitutionalMembership();

        $roleIds = $user->roles->pluck('id')->values()->all();
        if ($roleIds === [] && $membership?->role_id) {
            $roleIds = [$membership->role_id];
        }

        $inheritedIds = $user->getPermissionsViaRoles()->pluck('id')->unique()->values()->all();
        $directIds = $user->getDirectPermissions()->pluck('id')->values()->all();

        if ($request->expectsJson()) {
            return response()->json([
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'status' => $user->status instanceof UserStatus ? $user->status->value : (string) $user->status,
                    'is_super_admin' => $user->isPlatformSuperAdmin(),
                    'is_system_user' => $user->isInstitutionalUser(),
                    'has_password' => $user->password !== null,
                    'organization_id' => $membership?->organization_id,
                ],
                'role_ids' => $roleIds,
                'direct_permission_ids' => $directIds,
                'inherited_permission_ids' => $inheritedIds,
            ]);
        }

        $roles = Role::query()
            ->with('permissions')
            ->orderByRaw("FIELD(scope, 'platform', 'organization', 'public')")
            ->orderBy('name')
            ->get();

        $permissions = Permission::query()
            ->orderBy('group')
            ->orderBy('key')
            ->get();

        $organizations = Organization::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.rbac.user-access', compact(
            'user',
            'membership',
            'roles',
            'permissions',
            'organizations',
            'roleIds',
            'directIds',
            'inheritedIds',
        ));
    }

    public function update(Request $request, User $user): JsonResponse
    {
        $validated = $request->validate([
            'roles' => ['nullable', 'array'],
            'roles.*' => ['integer', Rule::exists('roles', 'id')],
            'direct_permissions' => ['nullable', 'array'],
            'direct_permissions.*' => ['integer', Rule::exists('permissions', 'id')],
            'organization_id' => ['nullable', 'integer', Rule::exists('organizations', 'id')],
            'status' => ['required', 'string', Rule::in(UserStatus::values())],
        ]);

        $actor = $request->user();
        $roles = Role::query()->whereIn('id', $validated['roles'] ?? [])->get();
        $directPermissions = Permission::query()->whereIn('id', $validated['direct_permissions'] ?? [])->get();

        $willHaveSuperAdmin = $roles->contains('key', 'platform_super_admin');
        $wasSuperAdmin = $user->isPlatformSuperAdmin();

        if ($wasSuperAdmin && ! $willHaveSuperAdmin) {
            if ($actor instanceof User && $actor->id === $user->id) {
                return response()->json([
                    'message' => __('You cannot remove your own Platform Super Administrator role.'),
                ], 422);
            }

            $otherSuperAdmins = User::query()
                ->whereKeyNot($user->id)
                ->where('status', UserStatus::Active)
                ->whereHas('roles', fn ($q) => $q->where('key', 'platform_super_admin'))
                ->exists();

            if (! $otherSuperAdmins) {
                return response()->json([
                    'message' => __('At least one active Platform Super Administrator is required.'),
                ], 422);
            }
        }

        if (($wasSuperAdmin || $willHaveSuperAdmin) && $validated['status'] !== UserStatus::Active->value) {
            return response()->json([
                'message' => __('Platform Super Administrator accounts cannot be suspended.'),
            ], 422);
        }

        $orgScopedRole = $roles->first(fn (Role $r): bool => $r->scope === RoleScope::Organization);
        if ($orgScopedRole !== null && empty($validated['organization_id'])) {
            return response()->json([
                'message' => __('Please select a Police Station or Assistance Booth for organization-scoped roles.'),
                'errors' => ['organization_id' => [__('Organization is required for institutional roles.')]],
            ], 422);
        }

        $oldSnapshot = [
            'roles' => $user->roles()->pluck('key')->sort()->values()->all(),
            'direct_permissions' => $user->getDirectPermissions()->pluck('key')->sort()->values()->all(),
            'status' => $user->status instanceof UserStatus ? $user->status->value : (string) $user->status,
        ];

        DB::transaction(function () use ($user, $roles, $directPermissions, $validated, $actor): void {
            $newStatus = UserStatus::from($validated['status']);
            $user->forceFill(['status' => $newStatus])->save();

            $platformRole = $roles->first(fn (Role $r): bool => $r->scope === RoleScope::Platform);
            $orgRole = $roles->first(fn (Role $r): bool => $r->scope === RoleScope::Organization);
            $primaryInstitutionalRole = $platformRole ?? $orgRole;

            if ($primaryInstitutionalRole !== null) {
                $targetOrgId = $primaryInstitutionalRole->scope === RoleScope::Platform
                    ? null
                    : (int) $validated['organization_id'];

                $membershipStatus = $newStatus === UserStatus::Active
                    ? MembershipStatus::Active
                    : MembershipStatus::Suspended;

                $existing = OrganizationMembership::withTrashed()
                    ->where('user_id', $user->id)
                    ->where('organization_id', $targetOrgId)
                    ->first();

                if ($existing instanceof OrganizationMembership) {
                    if ($existing->trashed()) {
                        $existing->restore();
                    }
                    $existing->forceFill([
                        'role_id' => $primaryInstitutionalRole->id,
                        'status' => $membershipStatus,
                        'approved_by' => $existing->approved_by ?? $actor?->id,
                        'approved_at' => $existing->approved_at ?? now(),
                    ])->save();
                } else {
                    OrganizationMembership::query()->create([
                        'user_id' => $user->id,
                        'organization_id' => $targetOrgId,
                        'role_id' => $primaryInstitutionalRole->id,
                        'status' => $membershipStatus,
                        'invited_by' => $actor?->id,
                        'approved_by' => $actor?->id,
                        'approved_at' => now(),
                    ]);
                }

                OrganizationMembership::query()
                    ->where('user_id', $user->id)
                    ->when($targetOrgId === null, fn ($q) => $q->whereNotNull('organization_id'))
                    ->when($targetOrgId !== null, fn ($q) => $q->where(fn ($sub) => $sub->whereNull('organization_id')->orWhere('organization_id', '!=', $targetOrgId)))
                    ->delete();
            } else {
                OrganizationMembership::query()->where('user_id', $user->id)->delete();
            }

            $user->syncRoles($roles);
            $user->syncPermissions($directPermissions);

            if ($newStatus === UserStatus::Suspended && config('session.driver') === 'database') {
                DB::table(config('session.table', 'sessions'))
                    ->where('user_id', $user->id)
                    ->delete();
            }
        });

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $freshUser = $user->fresh(['roles', 'permissions']);
        $this->auditService->record(
            action: 'rbac.user_access_updated',
            auditable: $user,
            oldValues: $oldSnapshot,
            newValues: [
                'roles' => $freshUser?->roles->pluck('key')->sort()->values()->all() ?? [],
                'direct_permissions' => $freshUser?->getDirectPermissions()->pluck('key')->sort()->values()->all() ?? [],
                'status' => $validated['status'],
                'organization_id' => $validated['organization_id'] ?? null,
            ],
            actor: $actor,
            request: $request,
        );

        return response()->json([
            'message' => __('Updated roles and direct permissions for :name.', ['name' => $user->name]),
        ]);
    }

    public function togglePermission(Request $request, User $user): JsonResponse
    {
        $validated = $request->validate([
            'permission_id' => ['required', 'integer', Rule::exists('permissions', 'id')],
            'enabled' => ['required', 'boolean'],
        ]);

        $permission = Permission::query()->findOrFail((int) $validated['permission_id']);
        $enabled = (bool) $validated['enabled'];

        if ($enabled) {
            $user->givePermissionTo($permission);
        } else {
            $user->revokePermissionTo($permission);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $this->auditService->record(
            action: $enabled ? 'rbac.user_permission_granted' : 'rbac.user_permission_revoked',
            auditable: $user,
            newValues: [
                'user_id' => $user->id,
                'permission' => $permission->key,
                'enabled' => $enabled,
            ],
            actor: $request->user(),
            request: $request,
        );

        return response()->json([
            'message' => $enabled
                ? __('Granted direct permission :perm to :user.', ['perm' => $permission->key, 'user' => $user->name])
                : __('Revoked direct permission :perm from :user.', ['perm' => $permission->key, 'user' => $user->name]),
            'enabled' => $enabled,
            'direct_count' => $user->getDirectPermissions()->count(),
        ]);
    }

    public function toggleRole(Request $request, User $user): JsonResponse
    {
        $validated = $request->validate([
            'role_id' => ['required', 'integer', Rule::exists('roles', 'id')],
            'enabled' => ['required', 'boolean'],
            'organization_id' => ['nullable', 'integer', Rule::exists('organizations', 'id')],
        ]);

        $actor = $request->user();
        $role = Role::query()->findOrFail((int) $validated['role_id']);
        $enabled = (bool) $validated['enabled'];

        if ($role->key === 'platform_super_admin' && ! $enabled) {
            if ($actor instanceof User && $actor->id === $user->id) {
                return response()->json([
                    'message' => __('You cannot remove your own Platform Super Administrator role.'),
                ], 422);
            }

            $otherSuperAdmins = User::query()
                ->whereKeyNot($user->id)
                ->where('status', UserStatus::Active)
                ->whereHas('roles', fn ($q) => $q->where('key', 'platform_super_admin'))
                ->exists();

            if (! $otherSuperAdmins) {
                return response()->json([
                    'message' => __('At least one active Platform Super Administrator is required.'),
                ], 422);
            }
        }

        if ($enabled && $role->scope === RoleScope::Organization && empty($validated['organization_id'])) {
            $existingOrgId = $user->activeInstitutionalMembership()?->organization_id;
            if ($existingOrgId === null) {
                return response()->json([
                    'message' => __('Please select a Police Station or Assistance Booth first before enabling an organization role.'),
                ], 422);
            }
            $validated['organization_id'] = $existingOrgId;
        }

        DB::transaction(function () use ($user, $role, $enabled, $validated, $actor): void {
            if ($enabled) {
                $user->assignRole($role);
            } else {
                $user->removeRole($role);
            }

            $currentRoles = $user->fresh('roles')->roles;
            $platformRole = $currentRoles->first(fn (Role $r): bool => $r->scope === RoleScope::Platform);
            $orgRole = $currentRoles->first(fn (Role $r): bool => $r->scope === RoleScope::Organization);
            $primaryInstitutionalRole = $platformRole ?? $orgRole;

            if ($primaryInstitutionalRole !== null) {
                $targetOrgId = $primaryInstitutionalRole->scope === RoleScope::Platform
                    ? null
                    : (int) ($validated['organization_id'] ?: $user->activeInstitutionalMembership()?->organization_id);

                $membershipStatus = $user->status === UserStatus::Active
                    ? MembershipStatus::Active
                    : MembershipStatus::Suspended;

                $existing = OrganizationMembership::withTrashed()
                    ->where('user_id', $user->id)
                    ->where('organization_id', $targetOrgId)
                    ->first();

                if ($existing instanceof OrganizationMembership) {
                    if ($existing->trashed()) {
                        $existing->restore();
                    }
                    $existing->forceFill([
                        'role_id' => $primaryInstitutionalRole->id,
                        'status' => $membershipStatus,
                        'approved_by' => $existing->approved_by ?? $actor?->id,
                        'approved_at' => $existing->approved_at ?? now(),
                    ])->save();
                } else {
                    OrganizationMembership::query()->create([
                        'user_id' => $user->id,
                        'organization_id' => $targetOrgId,
                        'role_id' => $primaryInstitutionalRole->id,
                        'status' => $membershipStatus,
                        'invited_by' => $actor?->id,
                        'approved_by' => $actor?->id,
                        'approved_at' => now(),
                    ]);
                }

                OrganizationMembership::query()
                    ->where('user_id', $user->id)
                    ->when($targetOrgId === null, fn ($q) => $q->whereNotNull('organization_id'))
                    ->when($targetOrgId !== null, fn ($q) => $q->where(fn ($sub) => $sub->whereNull('organization_id')->orWhere('organization_id', '!=', $targetOrgId)))
                    ->delete();
            } else {
                OrganizationMembership::query()->where('user_id', $user->id)->delete();
            }

            $user->syncRoles($currentRoles);
        });

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $freshUser = $user->fresh(['roles', 'permissions']);

        $this->auditService->record(
            action: $enabled ? 'rbac.user_role_assigned' : 'rbac.user_role_removed',
            auditable: $user,
            newValues: [
                'user_id' => $user->id,
                'role' => $role->key,
                'enabled' => $enabled,
            ],
            actor: $actor,
            request: $request,
        );

        return response()->json([
            'message' => $enabled
                ? __('Assigned role :role to :user.', ['role' => $role->name, 'user' => $user->name])
                : __('Removed role :role from :user.', ['role' => $role->name, 'user' => $user->name]),
            'enabled' => $enabled,
            'roles_count' => $freshUser?->roles->count() ?? 0,
            'is_system_user' => $freshUser?->isInstitutionalUser() ?? false,
        ]);
    }
}
