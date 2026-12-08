<?php

namespace Tests\Feature;

use App\Enums\ClaimStatus;
use App\Enums\CustodyStage;
use App\Enums\ItemStatus;
use App\Enums\MembershipStatus;
use App\Enums\NotificationDeliveryStatus;
use App\Models\Barangay;
use App\Models\Category;
use App\Models\Claim;
use App\Models\ItemReport;
use App\Models\NotificationDelivery;
use App\Models\Organization;
use App\Models\OrganizationMembership;
use App\Models\Role;
use App\Models\SystemSetting;
use App\Models\User;
use App\Notifications\SystemEventNotification;
use App\Services\MasterData\MasterDataCacheService;
use App\Services\Notifications\NotificationDispatcher;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ClaimManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_user_can_submit_claim_with_private_evidence_and_evidence_is_protected(): void
    {
        Storage::fake('local');

        $balabag = Organization::query()->where('code', 'LGU-BALABAG')->firstOrFail();
        $yapak = Organization::query()->where('code', 'LGU-YAPAK')->firstOrFail();
        $balabagAdmin = $this->createUserWithRole('institution_admin', $balabag);
        $yapakAdmin = $this->createUserWithRole('institution_admin', $yapak);

        $claimant = User::factory()->create();
        $otherPublic = User::factory()->create();

        $found = ItemReport::factory()->found()->verified()->create([
            'handling_organization_id' => $balabag->id,
            'custody_organization_id' => $balabag->id,
            'category_id' => Category::query()->firstOrFail()->id,
            'barangay_id' => Barangay::query()->where('code', 'BRGY-BALABAG')->firstOrFail()->id,
            'item_status' => ItemStatus::InCustody,
        ]);

        $this->actingAs($balabagAdmin)
            ->get(route('claims.create', $found->reference_no))
            ->assertForbidden();

        $response = $this->actingAs($claimant)->post(route('claims.store', $found->reference_no), [
            'ownership_description' => 'This is my blue phone lost at Station 2 last evening.',
            'distinguishing_details' => 'Lock screen shows my dog and IMEI ends in 8842.',
            'evidence' => [UploadedFile::fake()->image('receipt.jpg', 500, 400)],
        ]);

        $claim = Claim::query()->firstOrFail();
        $response->assertRedirect(route('claims.show_own', $claim));

        $this->assertSame('BLF-C-'.now()->year.'-000001', $claim->reference_no);
        $this->assertSame(ClaimStatus::Submitted, $claim->status);
        $this->assertSame(ItemStatus::ClaimPending, $found->fresh()->item_status);
        $this->assertCount(1, $claim->evidence);

        $evidence = $claim->evidence->firstOrFail();
        Storage::disk('local')->assertExists($evidence->private_path);

        $this->actingAs($claimant)->get(route('claims.evidence_own', [$claim, $evidence]))->assertOk();
        $this->actingAs($otherPublic)->get(route('claims.evidence_own', [$claim, $evidence]))->assertForbidden();
        $this->actingAs($balabagAdmin)->get(route('admin.claims.evidence', [$claim, $evidence]))->assertOk();
        $this->actingAs($yapakAdmin)->get(route('admin.claims.evidence', [$claim, $evidence]))->assertForbidden();
    }

    public function test_staff_can_request_info_claimant_can_respond_and_admin_approval_blocks_second_approval(): void
    {
        $balabag = Organization::query()->where('code', 'LGU-BALABAG')->firstOrFail();
        $admin = $this->createUserWithRole('institution_admin', $balabag);
        $staff = $this->createUserWithRole('institution_staff', $balabag);

        $claimant1 = User::factory()->create();
        $claimant2 = User::factory()->create();

        $found = ItemReport::factory()->found()->verified()->create([
            'handling_organization_id' => $balabag->id,
            'custody_organization_id' => $balabag->id,
            'category_id' => Category::query()->firstOrFail()->id,
            'barangay_id' => Barangay::query()->where('code', 'BRGY-BALABAG')->firstOrFail()->id,
            'item_status' => ItemStatus::InCustody,
        ]);

        $this->actingAs($claimant1)->post(route('claims.store', $found->reference_no), [
            'ownership_description' => 'Claimant one ownership description for found item.',
            'distinguishing_details' => 'Has hidden serial mark A123.',
        ])->assertRedirect();

        $this->actingAs($claimant2)->post(route('claims.store', $found->reference_no), [
            'ownership_description' => 'Claimant two ownership description for found item.',
            'distinguishing_details' => 'Claims to recognize the case.',
        ])->assertRedirect();

        $claim1 = Claim::query()->where('claimant_user_id', $claimant1->id)->firstOrFail();
        $claim2 = Claim::query()->where('claimant_user_id', $claimant2->id)->firstOrFail();

        $this->actingAs($staff)
            ->patch(route('admin.claims.request_info', $claim1), ['remarks' => 'Please provide purchase receipt date.'])
            ->assertRedirect(route('admin.claims.show', $claim1));
        $this->assertSame(ClaimStatus::InfoRequested, $claim1->fresh()->status);

        $this->actingAs($claimant1)
            ->post(route('claims.respond', $claim1), ['details' => 'Purchased Jan 15, 2026 in Manila.'])
            ->assertRedirect(route('claims.show_own', $claim1));
        $this->assertSame(ClaimStatus::UnderReview, $claim1->fresh()->status);

        $this->actingAs($staff)->patch(route('admin.claims.approve', $claim1))->assertForbidden();

        $this->actingAs($admin)
            ->patch(route('admin.claims.approve', $claim1), [
                'turnover_scheduled_at' => now()->addDay()->format('Y-m-d H:i:s'),
                'remarks' => 'Ownership verified.',
            ])
            ->assertRedirect(route('admin.claims.show', $claim1));
        $this->assertSame(ClaimStatus::Approved, $claim1->fresh()->status);

        $this->actingAs($admin)
            ->patch(route('admin.claims.approve', $claim2))
            ->assertSessionHasErrors('claim');
        $this->assertSame(ClaimStatus::Submitted, $claim2->fresh()->status);
    }

    public function test_withdrawing_or_rejecting_last_active_claim_reverts_item_to_in_custody(): void
    {
        $balabag = Organization::query()->where('code', 'LGU-BALABAG')->firstOrFail();
        $claimant = User::factory()->create();

        $found = ItemReport::factory()->found()->verified()->create([
            'handling_organization_id' => $balabag->id,
            'custody_organization_id' => $balabag->id,
            'category_id' => Category::query()->firstOrFail()->id,
            'barangay_id' => Barangay::query()->where('code', 'BRGY-BALABAG')->firstOrFail()->id,
            'item_status' => ItemStatus::InCustody,
        ]);

        $this->actingAs($claimant)->post(route('claims.store', $found->reference_no), [
            'ownership_description' => 'I believe this found item belongs to me.',
            'distinguishing_details' => 'Blue strap attached.',
        ])->assertRedirect();

        $claim = Claim::query()->firstOrFail();
        $this->assertSame(ItemStatus::ClaimPending, $found->fresh()->item_status);

        $this->actingAs($claimant)->post(route('claims.withdraw', $claim))->assertRedirect();

        $this->assertSame(ClaimStatus::Withdrawn, $claim->fresh()->status);
        $this->assertSame(ItemStatus::InCustody, $found->fresh()->item_status);
    }

    public function test_police_station_can_contact_owner_and_claimant_using_non_email_channels(): void
    {
        $balabag = Organization::query()->where('code', 'LGU-BALABAG')->firstOrFail();
        $staff = $this->createUserWithRole('institution_staff', $balabag);
        $owner = User::factory()->create();

        $category = Category::query()->firstOrFail();
        $barangay = Barangay::query()->where('code', 'BRGY-BALABAG')->firstOrFail();

        $lostReport = ItemReport::factory()->create([
            'handling_organization_id' => $balabag->id,
            'reporter_user_id' => $owner->id,
            'category_id' => $category->id,
            'barangay_id' => $barangay->id,
            'contact_phone_enc' => '+63 917 888 9999',
            'contact_preferences' => ['in_app' => true, 'phone' => true, 'email' => false],
        ]);

        $this->actingAs($staff)
            ->get(route('admin.reports.show', $lostReport))
            ->assertOk()
            ->assertSee('+63 917 888 9999')
            ->assertSee('tel:+639178889999')
            ->assertSee('sms:+639178889999')
            ->assertSee('https://wa.me/639178889999');

        $found = ItemReport::factory()->found()->verified()->create([
            'handling_organization_id' => $balabag->id,
            'custody_organization_id' => $balabag->id,
            'category_id' => $category->id,
            'barangay_id' => $barangay->id,
            'item_status' => ItemStatus::InCustody,
        ]);

        $this->actingAs($owner)->post(route('claims.store', $found->reference_no), [
            'ownership_description' => 'Lost this camera with yellow float strap yesterday.',
            'distinguishing_details' => 'Has scratch on screen protector.',
            'contact_phone' => '09171234567',
            'alternate_contact' => 'Viber 09171234567',
        ])->assertRedirect();

        $claim = Claim::query()->firstOrFail();
        $this->assertSame('09171234567', $claim->contact_phone_enc);
        $this->assertSame('Viber 09171234567', $claim->alternate_contact_enc);

        $this->actingAs($staff)
            ->get(route('admin.claims.index'))
            ->assertOk()
            ->assertSee('09171234567');

        $this->actingAs($staff)
            ->get(route('admin.claims.show', $claim))
            ->assertOk()
            ->assertSee('09171234567')
            ->assertSee('tel:09171234567')
            ->assertSee('sms:09171234567')
            ->assertSee('https://wa.me/639171234567')
            ->assertSee('Viber 09171234567');
    }

    public function test_disposal_pending_found_item_can_still_be_claimed_until_disposed(): void
    {
        $balabag = Organization::query()->where('code', 'LGU-BALABAG')->firstOrFail();
        $claimant = User::factory()->create();

        $pendingDisposal = ItemReport::factory()->found()->verified()->create([
            'handling_organization_id' => $balabag->id,
            'custody_organization_id' => $balabag->id,
            'category_id' => Category::query()->firstOrFail()->id,
            'barangay_id' => Barangay::query()->where('code', 'BRGY-BALABAG')->firstOrFail()->id,
            'item_status' => ItemStatus::DisposalPending,
            'is_public' => true,
        ]);

        $this->actingAs($claimant)
            ->get(route('public.items.show', $pendingDisposal->reference_no))
            ->assertOk()
            ->assertSee('Claim This Found Item');

        $this->actingAs($claimant)
            ->get(route('claims.create', $pendingDisposal->reference_no))
            ->assertOk();

        $this->actingAs($claimant)->post(route('claims.store', $pendingDisposal->reference_no), [
            'ownership_description' => 'This G-Shock watch is mine, dropped at White Beach in May.',
            'distinguishing_details' => 'Light scuff on bezel near start button.',
        ])->assertRedirect();

        $this->assertSame(ItemStatus::ClaimPending, $pendingDisposal->fresh()->item_status);

        $alreadyDisposed = ItemReport::factory()->found()->verified()->create([
            'handling_organization_id' => $balabag->id,
            'custody_organization_id' => $balabag->id,
            'category_id' => Category::query()->firstOrFail()->id,
            'barangay_id' => Barangay::query()->where('code', 'BRGY-BALABAG')->firstOrFail()->id,
            'item_status' => ItemStatus::Disposed,
        ]);

        $this->assertFalse($alreadyDisposed->isClaimable());
    }

    public function test_institutional_user_sees_claim_notice_instead_of_claim_button_on_public_found_item(): void
    {
        $balabag = Organization::query()->where('code', 'LGU-BALABAG')->firstOrFail();
        $admin = $this->createUserWithRole('institution_admin', $balabag);

        $foundReport = ItemReport::factory()->found()->verified()->create([
            'handling_organization_id' => $balabag->id,
            'custody_organization_id' => $balabag->id,
            'category_id' => Category::query()->firstOrFail()->id,
            'barangay_id' => Barangay::query()->where('code', 'BRGY-BALABAG')->firstOrFail()->id,
            'item_status' => ItemStatus::AwaitingTurnover,
            'is_public' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('public.items.show', $foundReport->reference_no))
            ->assertOk()
            ->assertDontSee('Claim This Found Item')
            ->assertSee('Staff and admin accounts cannot submit ownership claims.');
    }

    public function test_requesting_additional_claim_info_notifies_claimant_via_email_and_database(): void
    {
        Notification::fake();

        SystemSetting::query()->where('key', 'notifications.email_enabled')->update([
            'value' => ['value' => true],
        ]);
        app(MasterDataCacheService::class)->forgetSettings();

        $balabag = Organization::query()->where('code', 'LGU-BALABAG')->firstOrFail();
        $admin = $this->createUserWithRole('institution_admin', $balabag);
        $claimant = User::factory()->create();

        $foundReport = ItemReport::factory()->found()->verified()->create([
            'handling_organization_id' => $balabag->id,
            'custody_organization_id' => $balabag->id,
            'category_id' => Category::query()->firstOrFail()->id,
            'barangay_id' => Barangay::query()->where('code', 'BRGY-BALABAG')->firstOrFail()->id,
            'item_status' => ItemStatus::InCustody,
            'item_name' => 'Aqua Flask Tumbler',
        ]);

        $this->actingAs($claimant)
            ->post(route('claims.store', $foundReport->reference_no), [
                'ownership_description' => 'Lost my yellow aqua flask near Tambisaan port.',
                'distinguishing_details' => 'Small dent at the bottom.',
            ])
            ->assertRedirect();

        $claim = Claim::query()->firstOrFail();

        $this->actingAs($admin)
            ->patch(route('admin.claims.request_info', $claim), [
                'remarks' => 'Please share a photo of the sticker or purchase receipt.',
            ])
            ->assertRedirect(route('admin.claims.show', $claim));

        $this->assertSame(ClaimStatus::InfoRequested, $claim->fresh()->status);

        $this->actingAs($admin)
            ->get(route('admin.claims.show', $claim))
            ->assertOk()
            ->assertDontSee('Conversation closed.');

        $this->actingAs($admin)
            ->patch(route('admin.claims.request_info', $claim), [
                'remarks' => 'Also include the approximate time you dropped it.',
            ])
            ->assertRedirect(route('admin.claims.show', $claim))
            ->assertSessionHasNoErrors();

        Notification::assertSentTo(
            $claimant,
            SystemEventNotification::class,
            function (SystemEventNotification $notification, array $channels) use ($claim): bool {
                return $notification->eventKey === 'claim.info_requested'
                    && in_array('mail', $channels, true)
                    && in_array('database', $channels, true)
                    && str_contains($notification->body, 'Please share a photo of the sticker or purchase receipt.')
                    && $notification->actionUrl === route('claims.show_own', $claim);
            }
        );

        Notification::assertSentTo(
            $admin,
            SystemEventNotification::class,
            fn (SystemEventNotification $n, array $channels): bool => $n->eventKey === 'claim.submitted_staff'
                && in_array('mail', $channels, true)
        );

        $this->actingAs($claimant)
            ->post(route('claims.respond', $claim), [
                'details' => 'Attached receipt and sticker photo from last week.',
            ])
            ->assertRedirect(route('claims.show_own', $claim));

        Notification::assertSentTo(
            $claimant,
            SystemEventNotification::class,
            function (SystemEventNotification $n, array $channels) use ($claimant, $claim): bool {
                if ($n->eventKey !== 'claim.info_provided' || ! in_array('mail', $channels, true)) {
                    return false;
                }

                $mailMessage = $n->toMail($claimant);
                $mailText = implode("\n", $mailMessage->introLines);

                return $mailMessage->subject === '['.config('app.name').'] Claim '.$claim->reference_no.' — Aqua Flask Tumbler'
                    && str_contains($mailText, 'Claim Conversation & Updates')
                    && str_contains($mailText, 'Please share a photo of the sticker or purchase receipt.')
                    && str_contains($mailText, 'Attached receipt and sticker photo from last week.');
            }
        );

        Notification::assertSentTo(
            $admin,
            SystemEventNotification::class,
            fn (SystemEventNotification $n, array $channels): bool => $n->eventKey === 'claim.info_provided_staff'
                && in_array('mail', $channels, true)
                && str_contains($n->body, 'Attached receipt and sticker photo from last week.')
        );

        $this->actingAs($admin)
            ->patch(route('admin.claims.approve', $claim), [
                'pickup_mode' => 'station_pickup',
                'remarks' => 'Verified ownership proof.',
            ])
            ->assertRedirect();

        Notification::assertSentTo(
            $claimant,
            SystemEventNotification::class,
            fn (SystemEventNotification $n, array $channels): bool => $n->eventKey === 'claim.approved'
                && in_array('mail', $channels, true)
        );

        $staff = $this->createUserWithRole('institution_staff', $balabag);

        $this->actingAs($staff)
            ->post(route('admin.claims.recovery.store', $claim), [
                'received_by_name' => $claimant->name,
                'id_type' => 'Passport',
                'id_last4' => '4821',
                'verification_outcome' => 'verified',
            ])
            ->assertRedirect();

        Notification::assertSentTo(
            $claimant,
            SystemEventNotification::class,
            fn (SystemEventNotification $n, array $channels): bool => $n->eventKey === 'recovery.recorded'
                && in_array('mail', $channels, true)
        );

        Notification::assertSentTo(
            $admin,
            SystemEventNotification::class,
            fn (SystemEventNotification $n, array $channels): bool => $n->eventKey === 'recovery.pending_confirmation'
                && in_array('mail', $channels, true)
        );

        $recovery = $claim->fresh()->recovery;
        $this->assertNotNull($recovery);

        $this->actingAs($admin)
            ->patch(route('admin.recoveries.confirm', $recovery))
            ->assertRedirect();

        Notification::assertSentTo(
            $claimant,
            SystemEventNotification::class,
            fn (SystemEventNotification $n, array $channels): bool => $n->eventKey === 'item.recovered'
                && in_array('mail', $channels, true)
        );

        $this->actingAs($admin)
            ->get(route('admin.claims.show', $claim))
            ->assertOk()
            ->assertSee('Conversation closed.');
    }

    public function test_ajax_claim_chat_endpoints_work_for_admin_and_claimant(): void
    {
        $balabag = Organization::query()->where('code', 'LGU-BALABAG')->firstOrFail();
        $admin = $this->createUserWithRole('institution_admin', $balabag);
        $claimant = User::factory()->create();

        $foundReport = ItemReport::factory()->found()->verified()->create([
            'handling_organization_id' => $balabag->id,
            'custody_organization_id' => $balabag->id,
            'category_id' => Category::query()->firstOrFail()->id,
            'barangay_id' => Barangay::query()->where('code', 'BRGY-BALABAG')->firstOrFail()->id,
            'item_status' => ItemStatus::InCustody,
        ]);

        $this->actingAs($claimant)
            ->post(route('claims.store', $foundReport->reference_no), [
                'ownership_description' => 'Lost my waterproof camera near Station 1.',
                'distinguishing_details' => 'Blue wrist strap attached.',
            ])
            ->assertRedirect();

        $claim = Claim::query()->firstOrFail();

        $this->actingAs($admin)
            ->patchJson(route('admin.claims.request_info', $claim), [
                'remarks' => 'Can you tell us the memory card brand inside?',
            ])
            ->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('status', ClaimStatus::InfoRequested->value)
            ->assertJsonCount(2, 'messages');

        $this->actingAs($claimant)
            ->getJson(route('claims.messages_own', $claim))
            ->assertOk()
            ->assertJsonPath('chat_open', true)
            ->assertJsonFragment(['message' => 'Can you tell us the memory card brand inside?']);

        $this->actingAs($claimant)
            ->postJson(route('claims.respond', $claim), [
                'details' => 'It has a SanDisk Extreme 64GB microSD card.',
                'evidence' => [UploadedFile::fake()->image('very_long_camera_receipt_filename_12345678901234567890.jpg', 400, 300)],
            ])
            ->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('status', ClaimStatus::UnderReview->value)
            ->assertJsonCount(3, 'messages')
            ->assertJsonPath('messages.2.attachments.0.is_image', true);

        $this->actingAs($admin)
            ->getJson(route('admin.claims.messages', $claim))
            ->assertOk()
            ->assertJsonPath('chat_open', true)
            ->assertJsonFragment(['message' => 'It has a SanDisk Extreme 64GB microSD card.'])
            ->assertJsonPath('messages.2.attachments.0.name', 'very_long_camera_receipt_filename_12345678901234567890.jpg');
    }

    public function test_approved_claim_can_be_rejected_at_venue_and_reverts_item_to_in_custody(): void
    {
        $balabag = Organization::query()->where('code', 'LGU-BALABAG')->firstOrFail();
        $admin = $this->createUserWithRole('institution_admin', $balabag);
        $wrongClaimant = User::factory()->create();

        $foundReport = ItemReport::factory()->found()->verified()->create([
            'handling_organization_id' => $balabag->id,
            'custody_organization_id' => $balabag->id,
            'category_id' => Category::query()->firstOrFail()->id,
            'barangay_id' => Barangay::query()->where('code', 'BRGY-BALABAG')->firstOrFail()->id,
            'item_status' => ItemStatus::InCustody,
            'custody_stage' => CustodyStage::AtStation,
        ]);

        $this->actingAs($wrongClaimant)
            ->post(route('claims.store', $foundReport->reference_no), [
                'ownership_description' => 'I think this black phone is mine lost near Station 2.',
                'distinguishing_details' => 'Has a dark case.',
            ])
            ->assertRedirect();

        $claim = Claim::query()->firstOrFail();

        $this->actingAs($admin)
            ->patch(route('admin.claims.approve', $claim), [
                'pickup_mode' => 'next_day_booth',
                'pickup_location' => 'Station 2 Tent',
            ])
            ->assertRedirect();

        $this->assertSame(CustodyStage::ScheduledForBooth, $foundReport->fresh()->custody_stage);

        $this->actingAs($admin)
            ->get(route('admin.claims.show', $claim))
            ->assertOk()
            ->assertSee('Release Item')
            ->assertSee('Failed Verification');

        $this->actingAs($admin)
            ->patch(route('admin.claims.reject', $claim), [
                'remarks' => 'Failed in-person inspection: claimant could not unlock the device.',
            ])
            ->assertRedirect(route('admin.claims.show', $claim));

        $this->assertSame(ClaimStatus::Rejected, $claim->fresh()->status);
        $this->assertSame(ItemStatus::InCustody, $foundReport->fresh()->item_status);
        $this->assertSame(CustodyStage::AtStation, $foundReport->fresh()->custody_stage);
        $this->assertTrue($foundReport->fresh()->isClaimable());
    }

    public function test_approved_claim_can_be_rescheduled_without_closing_transaction(): void
    {
        Notification::fake();

        SystemSetting::query()->where('key', 'notifications.email_enabled')->update([
            'value' => ['value' => true],
        ]);
        app(MasterDataCacheService::class)->forgetSettings();

        $balabag = Organization::query()->where('code', 'LGU-BALABAG')->firstOrFail();
        $admin = $this->createUserWithRole('institution_admin', $balabag);
        $claimant = User::factory()->create();

        $foundReport = ItemReport::factory()->found()->verified()->create([
            'handling_organization_id' => $balabag->id,
            'custody_organization_id' => $balabag->id,
            'category_id' => Category::query()->firstOrFail()->id,
            'barangay_id' => Barangay::query()->where('code', 'BRGY-BALABAG')->firstOrFail()->id,
            'item_status' => ItemStatus::InCustody,
            'custody_stage' => CustodyStage::AtStation,
        ]);

        $this->actingAs($claimant)
            ->post(route('claims.store', $foundReport->reference_no), [
                'ownership_description' => 'Lost my passport pouch near Station 1.',
                'distinguishing_details' => 'Has a green luggage tag inside.',
            ])
            ->assertRedirect();

        $claim = Claim::query()->firstOrFail();

        $this->actingAs($admin)
            ->patch(route('admin.claims.approve', $claim), [
                'pickup_mode' => 'station_pickup',
                'pickup_location' => 'Boracay Tourist Police Station',
            ])
            ->assertRedirect();

        $nextDate = now()->addDays(2)->format('Y-m-d\TH:i');

        $this->actingAs($admin)
            ->patch(route('admin.claims.reschedule', $claim), [
                'pickup_mode' => 'next_day_booth',
                'pickup_location' => 'Station 1 Police Booth',
                'turnover_scheduled_at' => $nextDate,
                'remarks' => 'Owner requested reschedule because Valid ID was left at the hotel.',
            ])
            ->assertRedirect(route('admin.claims.show', $claim))
            ->assertSessionHasNoErrors();

        $claim->refresh();
        $this->assertSame(ClaimStatus::Approved, $claim->status);
        $this->assertSame('next_day_booth', $claim->pickup_mode);
        $this->assertSame('Station 1 Police Booth', $claim->pickup_location);
        $this->assertSame(CustodyStage::ScheduledForBooth, $foundReport->fresh()->custody_stage);

        Notification::assertSentTo(
            $claimant,
            SystemEventNotification::class,
            fn (SystemEventNotification $n, array $channels): bool => $n->eventKey === 'claim.rescheduled'
                && in_array('mail', $channels, true)
                && str_contains($n->body, 'Owner requested reschedule because Valid ID was left at the hotel.')
        );
    }

    public function test_platform_super_admin_receives_claimant_reply_and_background_mail_flushes(): void
    {
        Notification::fake();

        SystemSetting::query()->where('key', 'notifications.email_enabled')->update([
            'value' => ['value' => true],
        ]);
        app(MasterDataCacheService::class)->forgetSettings();

        $balabag = Organization::query()->where('code', 'LGU-BALABAG')->firstOrFail();
        $superAdmin = $this->createUserWithRole('platform_super_admin', null);
        $claimant = User::factory()->create();

        $foundReport = ItemReport::factory()->found()->verified()->create([
            'handling_organization_id' => $balabag->id,
            'custody_organization_id' => $balabag->id,
            'category_id' => Category::query()->firstOrFail()->id,
            'barangay_id' => Barangay::query()->where('code', 'BRGY-BALABAG')->firstOrFail()->id,
            'item_status' => ItemStatus::InCustody,
        ]);

        $this->actingAs($claimant)
            ->post(route('claims.store', $foundReport->reference_no), [
                'ownership_description' => 'Lost my watch at White Beach.',
                'distinguishing_details' => 'Scratched clasp.',
            ])
            ->assertRedirect();

        $claim = Claim::query()->firstOrFail();

        $this->actingAs($claimant)
            ->postJson(route('claims.respond', $claim), [
                'details' => 'Here is my extra detail for the admin.',
            ])
            ->assertOk();

        Notification::assertSentTo(
            $superAdmin,
            SystemEventNotification::class,
            fn (SystemEventNotification $n, array $channels): bool => $n->eventKey === 'claim.info_provided_staff'
                && in_array('mail', $channels, true)
        );

        // Verify non-blocking deferred mail queue + background flush endpoint
        $dispatcher = app(NotificationDispatcher::class);
        $dispatcher->send(
            recipient: $superAdmin,
            eventKey: 'claim.info_provided_staff',
            title: 'Deferred Test Email',
            body: 'Testing background mail flush.',
            actionUrl: route('admin.claims.show', $claim),
            meta: ['claim_id' => $claim->id],
            deferMail: true,
        );

        $queuedDelivery = NotificationDelivery::query()
            ->where('user_id', $superAdmin->id)
            ->where('channel', 'mail')
            ->where('status', NotificationDeliveryStatus::Queued->value)
            ->latest('id')
            ->first();

        $this->assertNotNull($queuedDelivery);
        $this->assertTrue($dispatcher->hasPendingMail());

        // Create the matching database notification row so flushQueuedMail can send it (since Notification::fake intercepted notifyNow)
        $superAdmin->notifications()->create([
            'id' => $queuedDelivery->notification_id,
            'type' => SystemEventNotification::class,
            'data' => [
                'event' => 'claim.info_provided_staff',
                'title' => 'Deferred Test Email',
                'body' => 'Testing background mail flush.',
                'action_url' => route('admin.claims.show', $claim),
                'meta' => ['claim_id' => $claim->id],
            ],
        ]);

        $this->actingAs($claimant)
            ->postJson(route('notifications.flush_mail'))
            ->assertOk()
            ->assertJsonPath('sent', 1)
            ->assertJsonPath('remaining', 0);

        $this->assertSame(NotificationDeliveryStatus::Sent, $queuedDelivery->fresh()->status);
        $this->assertFalse($dispatcher->hasPendingMail());
    }

    public function test_withdrawn_claims_masterlist_filters_for_public_and_admin_users(): void
    {
        $balabag = Organization::query()->where('code', 'LGU-BALABAG')->firstOrFail();
        $admin = $this->createUserWithRole('institution_admin', $balabag);
        $claimant = User::factory()->create();

        $categoryId = Category::query()->firstOrFail()->id;
        $barangayId = Barangay::query()->where('code', 'BRGY-BALABAG')->firstOrFail()->id;

        $foundWithdrawn = ItemReport::factory()->found()->verified()->create([
            'handling_organization_id' => $balabag->id,
            'custody_organization_id' => $balabag->id,
            'category_id' => $categoryId,
            'barangay_id' => $barangayId,
            'item_status' => ItemStatus::InCustody,
            'item_name' => 'Withdrawn Sunnies',
        ]);

        $foundActive = ItemReport::factory()->found()->verified()->create([
            'handling_organization_id' => $balabag->id,
            'custody_organization_id' => $balabag->id,
            'category_id' => $categoryId,
            'barangay_id' => $barangayId,
            'item_status' => ItemStatus::InCustody,
            'item_name' => 'Active Backpack',
        ]);

        $this->actingAs($claimant)
            ->post(route('claims.store', $foundWithdrawn->reference_no), [
                'ownership_description' => 'Thought these sunglasses were mine.',
                'distinguishing_details' => 'Black frame.',
            ])
            ->assertRedirect();

        $withdrawnClaim = Claim::query()->where('item_report_id', $foundWithdrawn->id)->firstOrFail();

        $this->actingAs($claimant)
            ->post(route('claims.withdraw', $withdrawnClaim))
            ->assertRedirect();

        $this->actingAs($claimant)
            ->post(route('claims.store', $foundActive->reference_no), [
                'ownership_description' => 'This blue backpack belongs to me.',
                'distinguishing_details' => 'Keychain on front zipper.',
            ])
            ->assertRedirect();

        $activeClaim = Claim::query()->where('item_report_id', $foundActive->id)->firstOrFail();

        // Public user withdrawn masterlist
        $this->actingAs($claimant)
            ->get(route('claims.mine', ['status' => 'withdrawn']))
            ->assertOk()
            ->assertViewHas('claims', fn ($claims): bool => $claims->pluck('id')->all() === [$withdrawnClaim->id])
            ->assertSee($withdrawnClaim->reference_no);

        // Admin withdrawn masterlist + DataTable endpoint
        $this->actingAs($admin)
            ->get(route('admin.claims.index', ['status' => 'withdrawn']))
            ->assertOk()
            ->assertViewHas('claims', fn ($claims): bool => $claims->pluck('id')->all() === [$withdrawnClaim->id])
            ->assertSee($withdrawnClaim->reference_no);

        $this->actingAs($admin)
            ->getJson(route('admin.datatables.claims', ['status' => 'withdrawn']))
            ->assertOk()
            ->assertJsonPath('recordsFiltered', 1);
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
