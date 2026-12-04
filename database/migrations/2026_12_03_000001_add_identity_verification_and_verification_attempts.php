<?php

use App\Enums\IdentityVerificationStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('identity_verification_status', 20)
                ->default(IdentityVerificationStatus::Unverified->value)
                ->after('status');
            $table->string('identity_id_type', 60)->nullable()->after('identity_verification_status');
            $table->string('identity_id_number_last4', 12)->nullable()->after('identity_id_type');
            $table->string('identity_document_path', 255)->nullable()->after('identity_id_number_last4');
            $table->timestamp('identity_submitted_at')->nullable()->after('identity_document_path');
            $table->foreignId('identity_verified_by')->nullable()->after('identity_submitted_at')
                ->constrained('users')->nullOnDelete();
            $table->timestamp('identity_verified_at')->nullable()->after('identity_verified_by');
            $table->text('identity_rejection_reason')->nullable()->after('identity_verified_at');
        });

        Schema::table('claims', function (Blueprint $table): void {
            $table->unsignedInteger('attempt_number')->default(1)->after('status');
            $table->json('verification_checklist')->nullable()->after('decision_remarks');
            $table->unsignedTinyInteger('verification_score')->nullable()->after('verification_checklist');
        });

        Schema::create('verification_attempts', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('claim_id')->nullable()->constrained('claims')->cascadeOnDelete();
            $table->foreignId('item_report_id')->constrained('item_reports')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedInteger('attempt_number')->default(1);
            $table->string('action', 40);
            $table->string('status', 40);
            $table->json('checklist')->nullable();
            $table->unsignedTinyInteger('score')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('remarks')->nullable();
            $table->timestamp('attempted_at');
            $table->timestamps();

            $table->index(['item_report_id', 'user_id']);
            $table->index(['claim_id', 'attempted_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('verification_attempts');

        Schema::table('claims', function (Blueprint $table): void {
            $table->dropColumn(['attempt_number', 'verification_checklist', 'verification_score']);
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('identity_verified_by');
            $table->dropColumn([
                'identity_verification_status',
                'identity_id_type',
                'identity_id_number_last4',
                'identity_document_path',
                'identity_submitted_at',
                'identity_verified_at',
                'identity_rejection_reason',
            ]);
        });
    }
};
