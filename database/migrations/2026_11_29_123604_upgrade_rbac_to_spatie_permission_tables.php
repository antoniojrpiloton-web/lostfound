<?php

use App\Enums\MembershipStatus;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration
{
    public function up(): void
    {
        $tableNames = config('permission.table_names');
        $columnNames = config('permission.column_names');
        $pivotRole = $columnNames['role_pivot_key'] ?? 'role_id';
        $pivotPermission = $columnNames['permission_pivot_key'] ?? 'permission_id';

        if (! Schema::hasColumn($tableNames['permissions'], 'guard_name')) {
            Schema::table($tableNames['permissions'], static function (Blueprint $table): void {
                $table->string('guard_name', 50)->default('web')->after('name');
                $table->unique(['key', 'guard_name']);
            });
        }

        if (! Schema::hasColumn($tableNames['roles'], 'guard_name')) {
            Schema::table($tableNames['roles'], static function (Blueprint $table): void {
                $table->string('guard_name', 50)->default('web')->after('name');
                $table->unique(['key', 'guard_name']);
            });
        }

        if (! Schema::hasTable($tableNames['model_has_permissions'])) {
            Schema::create($tableNames['model_has_permissions'], static function (Blueprint $table) use ($tableNames, $columnNames, $pivotPermission): void {
                $table->unsignedBigInteger($pivotPermission);
                $table->string('model_type');
                $table->unsignedBigInteger($columnNames['model_morph_key']);
                $table->index([$columnNames['model_morph_key'], 'model_type'], 'model_has_permissions_model_id_model_type_index');

                $table->foreign($pivotPermission)
                    ->references('id')
                    ->on($tableNames['permissions'])
                    ->cascadeOnDelete();

                $table->primary([$pivotPermission, $columnNames['model_morph_key'], 'model_type'], 'model_has_permissions_permission_model_type_primary');
            });
        }

        if (! Schema::hasTable($tableNames['model_has_roles'])) {
            Schema::create($tableNames['model_has_roles'], static function (Blueprint $table) use ($tableNames, $columnNames, $pivotRole): void {
                $table->unsignedBigInteger($pivotRole);
                $table->string('model_type');
                $table->unsignedBigInteger($columnNames['model_morph_key']);
                $table->index([$columnNames['model_morph_key'], 'model_type'], 'model_has_roles_model_id_model_type_index');

                $table->foreign($pivotRole)
                    ->references('id')
                    ->on($tableNames['roles'])
                    ->cascadeOnDelete();

                $table->primary([$pivotRole, $columnNames['model_morph_key'], 'model_type'], 'model_has_roles_role_model_type_primary');
            });
        }

        if (! Schema::hasTable($tableNames['role_has_permissions'])) {
            Schema::create($tableNames['role_has_permissions'], static function (Blueprint $table) use ($tableNames, $pivotRole, $pivotPermission): void {
                $table->unsignedBigInteger($pivotPermission);
                $table->unsignedBigInteger($pivotRole);

                $table->foreign($pivotPermission)
                    ->references('id')
                    ->on($tableNames['permissions'])
                    ->cascadeOnDelete();

                $table->foreign($pivotRole)
                    ->references('id')
                    ->on($tableNames['roles'])
                    ->cascadeOnDelete();

                $table->primary([$pivotPermission, $pivotRole], 'role_has_permissions_permission_id_role_id_primary');
            });
        }

        if (Schema::hasTable('permission_role')) {
            $existingPairs = DB::table('permission_role')->select('permission_id', 'role_id')->get();
            foreach ($existingPairs as $pair) {
                DB::table($tableNames['role_has_permissions'])->insertOrIgnore([
                    $pivotPermission => $pair->permission_id,
                    $pivotRole => $pair->role_id,
                ]);
            }

            Schema::dropIfExists('permission_role');
        }

        if (Schema::hasTable('organization_memberships')) {
            $activeMemberships = DB::table('organization_memberships')
                ->where('status', MembershipStatus::Active->value)
                ->select('user_id', 'role_id')
                ->distinct()
                ->get();

            foreach ($activeMemberships as $membership) {
                DB::table($tableNames['model_has_roles'])->insertOrIgnore([
                    $pivotRole => $membership->role_id,
                    'model_type' => User::class,
                    $columnNames['model_morph_key'] => $membership->user_id,
                ]);
            }
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function down(): void
    {
        $tableNames = config('permission.table_names');

        if (! Schema::hasTable('permission_role')) {
            Schema::create('permission_role', static function (Blueprint $table): void {
                $table->foreignId('role_id')->constrained('roles')->cascadeOnDelete();
                $table->foreignId('permission_id')->constrained('permissions')->cascadeOnDelete();
                $table->primary(['role_id', 'permission_id']);
            });

            if (Schema::hasTable($tableNames['role_has_permissions'])) {
                $pairs = DB::table($tableNames['role_has_permissions'])->select('role_id', 'permission_id')->get();
                foreach ($pairs as $pair) {
                    DB::table('permission_role')->insertOrIgnore([
                        'role_id' => $pair->role_id,
                        'permission_id' => $pair->permission_id,
                    ]);
                }
            }
        }

        Schema::dropIfExists($tableNames['role_has_permissions']);
        Schema::dropIfExists($tableNames['model_has_roles']);
        Schema::dropIfExists($tableNames['model_has_permissions']);

        if (Schema::hasColumn($tableNames['roles'], 'guard_name')) {
            Schema::table($tableNames['roles'], static function (Blueprint $table): void {
                $table->dropUnique(['key', 'guard_name']);
                $table->dropColumn('guard_name');
            });
        }

        if (Schema::hasColumn($tableNames['permissions'], 'guard_name')) {
            Schema::table($tableNames['permissions'], static function (Blueprint $table): void {
                $table->dropUnique(['key', 'guard_name']);
                $table->dropColumn('guard_name');
            });
        }
    }
};
