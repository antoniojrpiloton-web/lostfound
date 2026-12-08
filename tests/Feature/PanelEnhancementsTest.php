<?php

namespace Tests\Feature;

use App\Enums\ClaimStatus;
use App\Enums\IdentityVerificationStatus;
use App\Enums\ItemStatus;
use App\Enums\MembershipStatus;
use App\Models\Barangay;
use App\Models\Category;
use App\Models\Claim;
use App\Models\ItemReport;
use App\Models\Organization;
use App\Models\OrganizationMembership;
use App\Models\Role;
use App\Models\SystemSetting;
use App\Models\User;
use App\Models\VerificationAttempt;
use App\Services\MasterData\MasterDataCacheService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PanelEnhancementsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_yolo_object_detection_endpoint_maps_detected_objects_to_categories(): void
    {
        // Excluded by default unless enabled in System Settings
        $this->postJson(route('api.images.detect'), [
            'image' => UploadedFile::fake()->image('phone.jpg', 640, 480),
        ])
            ->assertOk()
            ->assertJsonPath('available', false);

        SystemSetting::query()->where('key', 'detection.yolo_enabled')->update(['value' => ['value' => true]]);
        app(MasterDataCacheService::class)->forgetSettings();

        Http::fake([
            '*/v1/detect' => Http::response([
                'available' => true,
                'model_version' => 'ultralytics:yolov8n.pt',
                'image_width' => 640,
                'image_height' => 480,
                'detections' => [
                    [
                        'raw_class' => 'cell phone',
                        'label' => 'Mobile Phone',
                        'suggested_category_slug' => 'mobile-phones',
                        'confidence' => 0.9125,
                        'bbox' => [100.0, 80.0, 320.0, 400.0],
                        'bbox_norm' => [0.1563, 0.1667, 0.5, 0.8333],
                    ],
                ],
                'processing_summary' => [
                    'algorithm' => 'YOLO',
                    'confidence_threshold' => 0.25,
                    'detected_count' => 1,
                    'steps' => ['Step 1', 'Step 2'],
                ],
            ], 200),
        ]);

        $response = $this->postJson(route('api.images.detect'), [
            'image' => UploadedFile::fake()->image('phone.jpg', 640, 480),
        ]);

        $response->assertOk()
            ->assertJsonPath('available', true)
            ->assertJsonPath('model_version', 'ultralytics:yolov8n.pt')
            ->assertJsonPath('detections.0.label', 'Mobile Phone')
            ->assertJsonPath('detections.0.confidence_pct', 91)
            ->assertJsonPath('suggested_category.slug', 'mobile-phones');
    }

    public function test_unverified_user_can_claim_without_online_id_and_is_verified_in_person_at_venue(): void
    {
        $balabag = Organization::query()->where('code', 'LGU-BALABAG')->firstOrFail();
        $admin = $this->createUserWithRole('institution_admin', $balabag);
        $publicUser = User::factory()->identityUnverified()->create();

        $found = ItemReport::factory()->found()->verified()->create([
            'handling_organization_id' => $balabag->id,
            'custody_organization_id' => $balabag->id,
            'category_id' => Category::query()->firstOrFail()->id,
            'barangay_id' => Barangay::query()->where('code', 'BRGY-BALABAG')->firstOrFail()->id,
            'item_status' => ItemStatus::InCustody,
        ]);

        $this->actingAs($publicUser)
            ->get(route('claims.create', $found->reference_no))
            ->assertOk()
            ->assertSee('In-Person ID Verification at Pickup Venue');

        $this->actingAs($publicUser)
            ->post(route('claims.store', $found->reference_no), [
                'ownership_description' => 'This is my smartphone lost at Station 2.',
                'distinguishing_details' => 'Has a cracked corner protector.',
            ])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $claim = Claim::query()->firstOrFail();

        $this->actingAs($admin)
            ->patch(route('admin.claims.approve', $claim), [
                'pickup_mode' => 'station_pickup',
                'remarks' => 'Ownership details match.',
            ])
            ->assertRedirect();

        $this->actingAs($publicUser)
            ->get(route('claims.show_own', $claim))
            ->assertOk()
            ->assertSee('Claim Approved — Bring a Valid ID to the Venue');

        $this->actingAs($admin)
            ->post(route('admin.claims.recovery.store', $claim), [
                'received_by_name' => $publicUser->name,
                'id_type' => 'Passport',
                'id_last4' => '4821',
                'verification_outcome' => 'verified',
                'confirm_now' => '1',
            ])
            ->assertRedirect();

        $publicUser->refresh();
        $this->assertSame(IdentityVerificationStatus::Verified, $publicUser->identity_verification_status);
        $this->assertSame('Passport', $publicUser->identity_id_type);
        $this->assertSame('4821', $publicUser->identity_id_number_last4);
        $this->assertSame(ItemStatus::Returned, $found->fresh()->item_status);
    }

    public function test_unverified_user_cannot_claim_until_valid_id_is_approved_by_admin(): void
    {
        Storage::fake('local');

        SystemSetting::query()->where('key', 'claims.require_verified_user')->update([
            'value' => ['value' => true],
        ]);
        app(MasterDataCacheService::class)->forgetSettings();

        $balabag = Organization::query()->where('code', 'LGU-BALABAG')->firstOrFail();
        $admin = $this->createUserWithRole('institution_admin', $balabag);
        $publicUser = User::factory()->identityUnverified()->create();

        $found = ItemReport::factory()->found()->verified()->create([
            'handling_organization_id' => $balabag->id,
            'custody_organization_id' => $balabag->id,
            'category_id' => Category::query()->firstOrFail()->id,
            'barangay_id' => Barangay::query()->where('code', 'BRGY-BALABAG')->firstOrFail()->id,
            'item_status' => ItemStatus::InCustody,
        ]);

        $this->actingAs($publicUser)
            ->post(route('claims.store', $found->reference_no), [
                'ownership_description' => 'This is my smartphone lost at Station 2.',
                'distinguishing_details' => 'Has a cracked corner protector.',
            ])
            ->assertSessionHasErrors('claim');

        $this->assertDatabaseCount('claims', 0);

        $this->actingAs($publicUser)
            ->post(route('verification.store'), [
                'identity_id_type' => 'Passport',
                'identity_id_number_last4' => '4821',
                'identity_document' => UploadedFile::fake()->image('passport.jpg', 600, 400),
            ])
            ->assertRedirect(route('verification.show'));

        $publicUser->refresh();
        $this->assertSame(IdentityVerificationStatus::Pending, $publicUser->identity_verification_status);
        Storage::disk('local')->assertExists((string) $publicUser->identity_document_path);

        $this->actingAs($admin)
            ->patch(route('admin.user_verifications.approve', $publicUser))
            ->assertRedirect(route('admin.user_verifications.index'));

        $publicUser->refresh();
        $this->assertSame(IdentityVerificationStatus::Verified, $publicUser->identity_verification_status);

        $this->actingAs($publicUser)
            ->post(route('claims.store', $found->reference_no), [
                'ownership_description' => 'This is my smartphone lost at Station 2.',
                'distinguishing_details' => 'Has a cracked corner protector.',
            ])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('claims', 1);
    }

    public function test_item_verification_attempt_limit_and_structured_checklist_records_are_enforced(): void
    {
        $balabag = Organization::query()->where('code', 'LGU-BALABAG')->firstOrFail();
        $admin = $this->createUserWithRole('institution_admin', $balabag);
        $claimant = User::factory()->create();

        $found = ItemReport::factory()->found()->verified()->create([
            'handling_organization_id' => $balabag->id,
            'custody_organization_id' => $balabag->id,
            'category_id' => Category::query()->firstOrFail()->id,
            'barangay_id' => Barangay::query()->where('code', 'BRGY-BALABAG')->firstOrFail()->id,
            'item_status' => ItemStatus::InCustody,
        ]);

        for ($attempt = 1; $attempt <= 3; $attempt++) {
            $this->actingAs($claimant)
                ->post(route('claims.store', $found->reference_no), [
                    'ownership_description' => "Attempt {$attempt} ownership narrative for my item.",
                    'distinguishing_details' => "Attempt {$attempt} secret mark details.",
                ])
                ->assertRedirect();

            $latestClaim = Claim::query()->where('claimant_user_id', $claimant->id)->latest('id')->firstOrFail();
            $this->assertSame($attempt, $latestClaim->attempt_number);

            if ($attempt < 3) {
                $this->actingAs($admin)
                    ->patch(route('admin.claims.reject', $latestClaim), [
                        'remarks' => "Attempt {$attempt} insufficient proof.",
                        'checklist' => [
                            'identity_verified' => '1',
                            'ownership_match' => '0',
                            'distinguishing_match' => '0',
                            'evidence_verified' => '0',
                        ],
                    ])
                    ->assertRedirect();
            } else {
                $this->actingAs($admin)
                    ->patch(route('admin.claims.approve', $latestClaim), [
                        'remarks' => 'Verified on final attempt.',
                        'checklist' => [
                            'identity_verified' => '1',
                            'ownership_match' => '1',
                            'distinguishing_match' => '1',
                            'evidence_verified' => '1',
                        ],
                    ])
                    ->assertRedirect();
                $this->assertSame(100, $latestClaim->fresh()->verification_score);
                $this->assertSame(ClaimStatus::Approved, $latestClaim->fresh()->status);
            }
        }

        $otherClaimant = User::factory()->create();
        $found2 = ItemReport::factory()->found()->verified()->create([
            'handling_organization_id' => $balabag->id,
            'custody_organization_id' => $balabag->id,
            'category_id' => Category::query()->firstOrFail()->id,
            'barangay_id' => Barangay::query()->where('code', 'BRGY-BALABAG')->firstOrFail()->id,
            'item_status' => ItemStatus::InCustody,
        ]);

        for ($i = 1; $i <= 3; $i++) {
            $this->actingAs($otherClaimant)->post(route('claims.store', $found2->reference_no), [
                'ownership_description' => "Retry {$i} description for item two.",
                'distinguishing_details' => "Retry {$i} details.",
            ])->assertRedirect();

            $c = Claim::query()->where('claimant_user_id', $otherClaimant->id)->latest('id')->firstOrFail();
            $this->actingAs($admin)->patch(route('admin.claims.reject', $c), [
                'remarks' => 'Proof did not match.',
            ])->assertRedirect();
        }

        // 4th attempt must be blocked by max verification attempts limit (3)
        $this->actingAs($otherClaimant)->post(route('claims.store', $found2->reference_no), [
            'ownership_description' => '4th attempt should be blocked.',
            'distinguishing_details' => 'Details on 4th attempt.',
        ])->assertSessionHasErrors('claim');

        $this->assertGreaterThanOrEqual(6, VerificationAttempt::query()->count());

        $this->actingAs($admin)
            ->get(route('admin.verification_records.index'))
            ->assertOk()
            ->assertSee($found2->reference_no);
    }

    public function test_public_and_admin_portals_render_onboarding_guide_with_do_not_show_toggle(): void
    {
        $balabag = Organization::query()->where('code', 'LGU-BALABAG')->firstOrFail();
        $admin = $this->createUserWithRole('institution_admin', $balabag);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('blfOnboardingModal')
            ->assertSee('blfTourSpotlight')
            ->assertSee('blfTourPopover')
            ->assertSee('data-onboarding-portal="public"', false)
            ->assertSee('data-open-onboarding="public"', false)
            ->assertSee('data-tour-target="public-home"', false)
            ->assertSee('data-tour-target="public-browse"', false)
            ->assertSee('data-tour-target="public-report-lost"', false)
            ->assertSee('data-tour-target="public-report-found"', false)
            ->assertSee('data-tour-target="public-help"', false)
            ->assertSee('blfOnboardingDontShow')
            ->assertSee('Do not show again')
            ->assertSee('Welcome to Boracay Lost &amp; Found', false);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('blfOnboardingModal')
            ->assertSee('blfTourSpotlight')
            ->assertSee('blfTourPopover')
            ->assertSee('data-onboarding-portal="admin"', false)
            ->assertSee('data-open-onboarding="admin"', false)
            ->assertSee('data-tour-target="admin-dashboard"', false)
            ->assertSee('data-tour-target="admin-reports"', false)
            ->assertSee('data-tour-target="admin-matches"', false)
            ->assertSee('data-tour-target="admin-claims"', false)
            ->assertSee('data-tour-target="admin-verification-logs"', false)
            ->assertSee('data-tour-target="admin-recoveries"', false)
            ->assertSee('data-tour-target="admin-disposals"', false)
            ->assertSee('data-tour-target="admin-analytics"', false)
            ->assertSee('data-tour-target="admin-register-lost"', false)
            ->assertSee('data-tour-target="admin-register-found"', false)
            ->assertSee('data-tour-target="admin-public-portal"', false)
            ->assertSee('blfOnboardingDontShow')
            ->assertSee('Do not show again')
            ->assertSee('Staff &amp; Admin Quick Onboarding Guide', false);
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

        return $user;
    }
}
