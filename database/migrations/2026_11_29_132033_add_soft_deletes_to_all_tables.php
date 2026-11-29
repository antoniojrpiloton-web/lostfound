<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const TABLES = [
        'users',
        'roles',
        'permissions',
        'organizations',
        'organization_memberships',
        'organization_invitations',
        'barangays',
        'locations',
        'categories',
        'item_images',
        'image_embeddings',
        'item_matches',
        'report_status_histories',
        'claims',
        'claim_evidence',
        'claim_histories',
        'item_recoveries',
        'item_custody_records',
        'item_disposals',
        'item_disposal_documents',
        'audit_logs',
        'system_settings',
        'notification_deliveries',
        'translations',
        'reference_sequences',
    ];

    public function up(): void
    {
        foreach (self::TABLES as $tableName) {
            if (Schema::hasTable($tableName) && ! Schema::hasColumn($tableName, 'deleted_at')) {
                Schema::table($tableName, static function (Blueprint $table): void {
                    $table->softDeletes();
                });
            }
        }
    }

    public function down(): void
    {
        foreach (self::TABLES as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'deleted_at')) {
                Schema::table($tableName, static function (Blueprint $table): void {
                    $table->dropSoftDeletes();
                });
            }
        }
    }
};
