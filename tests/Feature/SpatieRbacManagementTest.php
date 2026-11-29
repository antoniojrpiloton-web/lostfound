<?php

namespace Tests\Feature;

use App\Enums\MembershipStatus;
use App\Models\Organization;
use App\Models\OrganizationMembership;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SpatieRbacManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_super_admin_can_perform_ajax_crud_and_assign_permissions_on_roles(): void
    {
        $superAdmin = $this->createUserWithRole('platform_super_admin');
        $verifyPerm = Permission::findByName('report.verify');
        $claimPerm = Permission::findByName('claim.approve');

        $this->actingAs($superAdmin)->get(route('admin.roles.index'))->assertOk();
        $this->actingAs($superAdmin)->getJson(route('admin.datatables.roles'))->assertOk();

        $createRes = $this->actingAs($superAdmin)->postJson(route('admin.roles.store'), [
            'name' => 'Shift Supervisor',
            'key' => 'shift_supervisor',
            'scope' => 'organization',
            'description' => 'Handles evening booth verification.',
            'permissions' => [$verifyPerm->id],
        ])->assertCreated();

        $roleId = (int) $createRes->json('role.id');
        $role = Role::query()->findOrFail($roleId);
        $this->assertTrue($role->hasPermissionTo('report.verify'));
        $this->assertFalse($role->hasPermissionTo('claim.approve'));

        $this->actingAs($superAdmin)
            ->getJson(route('admin.roles.show', $role))
            ->assertOk()
            ->assertJsonPath('role.key', 'shift_supervisor')
            ->assertJsonPath('permission_ids.0', $verifyPerm->id);

        $this->actingAs($superAdmin)->putJson(route('admin.roles.update', $role), [
            'name' => 'Lead Shift Supervisor',
            'key' => 'shift_supervisor',
            'scope' => 'organization',
            'description' => 'Updated role summary.',
        ])->assertOk();

        $this->assertSame('Lead Shift Supervisor', $role->fresh()->name);

        $this->actingAs($superAdmin)->putJson(route('admin.roles.permissions.sync', $role), [
            'permissions' => [$verifyPerm->id, $claimPerm->id],
        ])->assertOk();

        $role->refresh();
        $this->assertTrue($role->hasPermissionTo('report.verify'));
        $this->assertTrue($role->hasPermissionTo('claim.approve'));

        $this->actingAs($superAdmin)->get(route('admin.roles.permissions', $role))->assertOk();
        $this->actingAs($superAdmin)->patchJson(route('admin.roles.permissions.toggle', $role), [
            'permission_id' => $claimPerm->id,
            'enabled' => false,
        ])->assertOk()->assertJsonPath('enabled', false);

        $this->assertFalse($role->fresh()->hasPermissionTo('claim.approve'));

        $this->actingAs($superAdmin)->get(route('admin.roles.permissions', $role))->assertOk();
        $this->actingAs($superAdmin)->patchJson(route('admin.roles.permissions.toggle', $role), [
            'permission_id' => $claimPerm->id,
            'enabled' => true,
        ])->assertOk()->assertJsonPath('enabled', true);

        $this->assertTrue($role->fresh()->hasPermissionTo('claim.approve'));

        $this->actingAs($superAdmin)->deleteJson(route('admin.roles.destroy', $role))->assertOk();
        $this->assertSoftDeleted('roles', ['id' => $roleId]);
        $this->assertNull(Role::query()->find($roleId));

        $coreRole = Role::findByName('institution_admin');
        $this->actingAs($superAdmin)->deleteJson(route('admin.roles.destroy', $coreRole))->assertUnprocessable();
    }

    public function test_super_admin_can_perform_ajax_crud_on_permissions(): void
    {
        $superAdmin = $this->createUserWithRole('platform_super_admin');

        $this->actingAs($superAdmin)->get(route('admin.permissions.index'))->assertOk();
        $this->actingAs($superAdmin)->getJson(route('admin.datatables.permissions'))->assertOk();

        $createRes = $this->actingAs($superAdmin)->postJson(route('admin.permissions.store'), [
            'key' => 'report.vip_flag',
            'name' => 'Flag VIP High-Value Reports',
            'group' => 'reports',
            'description' => 'Marks priority tourist reports.',
        ])->assertCreated();

        $permId = (int) $createRes->json('permission.id');
        $permission = Permission::query()->findOrFail($permId);

        $this->actingAs($superAdmin)
            ->getJson(route('admin.permissions.show', $permission))
            ->assertOk()
            ->assertJsonPath('permission.key', 'report.vip_flag');

        $this->actingAs($superAdmin)->putJson(route('admin.permissions.update', $permission), [
            'key' => 'report.vip_flag',
            'name' => 'Flag Priority Tourist Reports',
            'group' => 'reports',
            'description' => 'Updated description.',
        ])->assertOk();

        $this->assertSame('Flag Priority Tourist Reports', $permission->fresh()->name);

        $this->actingAs($superAdmin)->deleteJson(route('admin.permissions.destroy', $permission))->assertOk();
        $this->assertSoftDeleted('permissions', ['id' => $permId]);
        $this->assertNull(Permission::query()->find($permId));

        $corePerm = Permission::findByName('report.verify');
        $this->actingAs($superAdmin)->deleteJson(route('admin.permissions.destroy', $corePerm))->assertUnprocessable();
    }

    public function test_super_admin_can_assign_specific_roles_and_direct_permissions_to_users(): void
    {
        $superAdmin = $this->createUserWithRole('platform_super_admin');
        $targetUser = User::factory()->create();
        $org = Organization::query()->firstOrFail();

        $staffRole = Role::findByName('institution_staff');
        $customRole = Role::create([
            'key' => 'booth_auditor',
            'name' => 'Booth Auditor',
            'scope' => 'organization',
            'guard_name' => 'web',
        ]);
        $customRole->givePermissionTo('audit.view');

        $directPerm = Permission::findByName('report.verify');

        $this->actingAs($superAdmin)->get(route('admin.users.index'))->assertOk();
        $this->actingAs($superAdmin)->getJson(route('admin.datatables.users'))->assertOk();

        $this->actingAs($superAdmin)->putJson(route('admin.users.access.update', $targetUser), [
            'roles' => [$staffRole->id, $customRole->id],
            'direct_permissions' => [$directPerm->id],
            'organization_id' => $org->id,
            'status' => 'active',
        ])->assertOk();

        $targetUser->refresh();
        $this->assertTrue($targetUser->hasRole('institution_staff'));
        $this->assertTrue($targetUser->hasRole('booth_auditor'));
        $this->assertTrue($targetUser->hasDirectPermission('report.verify'));
        $this->assertTrue($targetUser->hasPermission('report.verify'));
        $this->assertTrue($targetUser->hasPermission('audit.view'));
        $this->assertTrue($targetUser->hasPermission('report.encode_on_behalf'));
        $this->assertSame($org->id, $targetUser->organizationId());

        $this->actingAs($superAdmin)
            ->get(route('admin.users.access.show', $targetUser))
            ->assertOk()
            ->assertSee($targetUser->email);

        $this->actingAs($superAdmin)
            ->getJson(route('admin.users.access.show', $targetUser))
            ->assertOk()
            ->assertJsonCount(2, 'role_ids')
            ->assertJsonPath('direct_permission_ids.0', $directPerm->id);

        $extraPerm = Permission::findByName('claim.approve');
        $this->actingAs($superAdmin)->patchJson(route('admin.users.permissions.toggle', $targetUser), [
            'permission_id' => $extraPerm->id,
            'enabled' => true,
        ])->assertOk()->assertJsonPath('enabled', true);

        $this->assertTrue($targetUser->fresh()->hasDirectPermission('claim.approve'));

        $this->actingAs($superAdmin)->patchJson(route('admin.users.permissions.toggle', $targetUser), [
            'permission_id' => $extraPerm->id,
            'enabled' => false,
        ])->assertOk()->assertJsonPath('enabled', false);

        $this->assertFalse($targetUser->fresh()->hasDirectPermission('claim.approve'));

        $this->actingAs($superAdmin)->patchJson(route('admin.users.roles.toggle', $targetUser), [
            'role_id' => $customRole->id,
            'enabled' => false,
            'organization_id' => $org->id,
        ])->assertOk()->assertJsonPath('enabled', false);

        $this->assertFalse($targetUser->fresh()->hasRole('booth_auditor'));

        $this->actingAs($superAdmin)->patchJson(route('admin.users.roles.toggle', $targetUser), [
            'role_id' => $customRole->id,
            'enabled' => true,
            'organization_id' => $org->id,
        ])->assertOk()->assertJsonPath('enabled', true);

        $this->assertTrue($targetUser->fresh()->hasRole('booth_auditor'));
    }

    public function test_non_super_admin_cannot_manage_rbac_routes(): void
    {
        $org = Organization::query()->firstOrFail();
        $orgAdmin = $this->createUserWithRole('institution_admin', $org);

        $this->actingAs($orgAdmin)->get(route('admin.roles.index'))->assertForbidden();
        $this->actingAs($orgAdmin)->get(route('admin.permissions.index'))->assertForbidden();
        $this->actingAs($orgAdmin)->get(route('admin.users.index'))->assertForbidden();
    }

    public function test_super_admin_can_crud_system_users_and_set_credentials_excluding_public_users(): void
    {
        $superAdmin = $this->createUserWithRole('platform_super_admin');
        $org = Organization::query()->firstOrFail();
        $staffRole = Role::findByName('institution_staff');
        $publicRole = Role::findByName('public_user');

        $createSystemRes = $this->actingAs($superAdmin)->postJson(route('admin.users.store'), [
            'name' => 'Desk Officer Santos',
            'email' => 'santos.desk@boracay.gov.ph',
            'roles' => [$staffRole->id],
            'organization_id' => $org->id,
            'status' => 'active',
            'password' => 'PolicePass123!',
            'password_confirmation' => 'PolicePass123!',
        ])->assertCreated();

        $staffUser = User::query()->findOrFail((int) $createSystemRes->json('user.id'));
        $this->assertTrue($staffUser->isInstitutionalUser());
        $this->assertNotNull($staffUser->password);

        $this->actingAs($superAdmin)->putJson(route('admin.users.update', $staffUser), [
            'name' => 'Officer Santos Updated',
            'email' => 'santos.desk@boracay.gov.ph',
            'status' => 'active',
        ])->assertOk();
        $this->assertSame('Officer Santos Updated', $staffUser->fresh()->name);

        $this->actingAs($superAdmin)->patchJson(route('admin.users.password', $staffUser), [
            'password' => 'NewSecret99!',
            'password_confirmation' => 'NewSecret99!',
        ])->assertOk();

        auth()->logout();
        $this->get(route('staff.login'))->assertOk()->assertSee('System User Sign-In');
        $this->post(route('staff.login.attempt'), [
            'email' => 'santos.desk@boracay.gov.ph',
            'password' => 'NewSecret99!',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($staffUser);
        auth()->logout();

        $publicUser = User::factory()->create(['email' => 'tourist.tracker@example.com']);
        $publicUser->assignRole($publicRole);

        $this->actingAs($superAdmin)->patchJson(route('admin.users.password', $publicUser), [
            'password' => 'ShouldFail123!',
            'password_confirmation' => 'ShouldFail123!',
        ])->assertUnprocessable();

        $this->actingAs($superAdmin)->postJson(route('admin.users.store'), [
            'name' => 'Tourist With Password',
            'email' => 'tourist2@example.com',
            'roles' => [$publicRole->id],
            'status' => 'active',
            'password' => 'ShouldFail123!',
            'password_confirmation' => 'ShouldFail123!',
        ])->assertUnprocessable();

        $this->actingAs($superAdmin)->deleteJson(route('admin.users.destroy', $staffUser))->assertOk();
        $this->assertSoftDeleted('users', ['id' => $staffUser->id]);
        $this->assertNull(User::query()->find($staffUser->id));

        $this->actingAs($superAdmin)->deleteJson(route('admin.users.destroy', $superAdmin))->assertUnprocessable();
    }

    protected function createUserWithRole(string $roleKey, ?Organization $organization = null): User
    {
        $user = User::factory()->create();
        $role = Role::query()->where('key', $roleKey)->firstOrFail();

        OrganizationMembership::query()->create([
            'user_id' => $user->id,
            'organization_id' => $organization?->id,
            'role_id' => $role->id,
            'status' => MembershipStatus::Active,
            'approved_at' => now(),
        ]);

        return $user->fresh();
    }
}
