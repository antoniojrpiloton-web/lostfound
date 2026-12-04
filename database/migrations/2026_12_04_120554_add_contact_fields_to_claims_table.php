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
        Schema::table('claims', function (Blueprint $table): void {
            $table->text('contact_phone_enc')->nullable()->after('distinguishing_details');
            $table->text('alternate_contact_enc')->nullable()->after('contact_phone_enc');
        });
    }

    public function down(): void
    {
        Schema::table('claims', function (Blueprint $table): void {
            $table->dropColumn([
                'contact_phone_enc',
                'alternate_contact_enc',
            ]);
        });
    }
};
