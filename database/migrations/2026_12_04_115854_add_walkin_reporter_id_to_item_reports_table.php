<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('item_reports', function (Blueprint $table): void {
            $table->string('reporter_id_type', 60)->nullable()->after('finder_contact_enc');
            $table->string('reporter_id_last4', 12)->nullable()->after('reporter_id_type');
            $table->boolean('reporter_id_verified')->default(false)->after('reporter_id_last4');
        });
    }

    public function down(): void
    {
        Schema::table('item_reports', function (Blueprint $table): void {
            $table->dropColumn([
                'reporter_id_type',
                'reporter_id_last4',
                'reporter_id_verified',
            ]);
        });
    }
};
