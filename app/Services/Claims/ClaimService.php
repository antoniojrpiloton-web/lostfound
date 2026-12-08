<?php

namespace App\Services\Claims;

use App\Enums\ClaimStatus;
use App\Enums\CustodyStage;
use App\Enums\ItemStatus;
use App\Enums\StatusDimension;
use App\Models\Claim;
use App\Models\ClaimEvidence;
use App\Models\ClaimHistory;
use App\Models\ItemReport;
use App\Models\ReportStatusHistory;
use App\Models\User;
use App\Models\VerificationAttempt;
use App\Services\Audit\AuditService;
use App\Services\MasterData\MasterDataCacheService;
use App\Services\Notifications\NotificationDispatcher;
use App\Services\Reports\ReferenceNumberService;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class ClaimService
{
    private const ACTIVE_STATUSES = [
        ClaimStatus::Submitted->value,
        ClaimStatus::UnderReview->value,
        ClaimStatus::InfoRequested->value,
        ClaimStatus::Approved->value,
    ];

    public function __construct(
        public ReferenceNumberService $referenceNumbers,
        public AuditService $auditService,
        public NotificationDispatcher $notifications,
        public MasterDataCacheService $masterData,
    ) {}

    public function maxVerificationAttempts(): int
    {
        return max(1, (int) $this->masterData->setting('claims.max_verification_attempts', 3));
    }

    public function requireVerifiedUserForClaim(): bool
    {
        return (bool) $this->masterData->setting('claims.require_verified_user', false);
    }

    public function attemptsUsedForItem(User $claimant, ItemReport $foundReport): int
    {
        return Claim::query()
            ->where('item_report_id', $foundReport->id)
            ->where('claimant_user_id', $claimant->id)
            ->count();
    }

    public function remainingVerificationAttempts(User $claimant, ItemReport $foundReport): int
    {
        return max(0, $this->maxVerificationAttempts() - $this->attemptsUsedForItem($claimant, $foundReport));
    }

    public function isReportClaimable(ItemReport $report): bool
    {
        return $report->isClaimable();
    }

    public function submit(User $claimant, ItemReport $foundReport, array $data, array $evidenceFiles = [], ?Request $request = null): Claim
    {
        if (! $this->isReportClaimable($foundReport)) {
            throw new RuntimeException(__('This item is not currently eligible for ownership claims.'));
        }

        $claimant->refresh();

        if ($this->requireVerifiedUserForClaim() && ! $claimant->hasVerifiedIdentity()) {
            throw new RuntimeException(__('Identity verification is required before submitting a claim. Please upload your Valid ID for verification first.'));
        }

        $duplicateActive = Claim::query()
            ->where('item_report_id', $foundReport->id)
            ->where('claimant_user_id', $claimant->id)
            ->whereIn('status', self::ACTIVE_STATUSES)
            ->exists();

        if ($duplicateActive) {
            throw new RuntimeException(__('You already have an active claim for this found item.'));
        }

        $attemptsUsed = $this->attemptsUsedForItem($claimant, $foundReport);
        $maxAttempts = $this->maxVerificationAttempts();
        if ($attemptsUsed >= $maxAttempts) {
            throw new RuntimeException(__('You have reached the maximum limit of :max verification attempts for this item.', ['max' => $maxAttempts]));
        }

        return DB::transaction(function () use ($claimant, $foundReport, $data, $evidenceFiles, $request, $attemptsUsed): Claim {
            $referenceNo = $this->referenceNumbers->next('BLF-C');
            $attemptNumber = $attemptsUsed + 1;

            $initialChecklist = [
                'identity_verified' => $claimant->hasVerifiedIdentity(),
                'evidence_attached' => count($evidenceFiles) > 0,
                'lost_report_linked' => ! empty($data['lost_report_id']),
            ];

            $claim = Claim::query()->create([
                'reference_no' => $referenceNo,
                'item_report_id' => $foundReport->id,
                'lost_report_id' => ! empty($data['lost_report_id']) ? (int) $data['lost_report_id'] : null,
                'claimant_user_id' => $claimant->id,
                'ownership_description' => $data['ownership_description'],
                'distinguishing_details' => $data['distinguishing_details'],
                'contact_phone_enc' => ! empty($data['contact_phone']) ? trim((string) $data['contact_phone']) : null,
                'alternate_contact_enc' => ! empty($data['alternate_contact']) ? trim((string) $data['alternate_contact']) : null,
                'status' => ClaimStatus::Submitted,
                'attempt_number' => $attemptNumber,
                'verification_checklist' => $initialChecklist,
                'submitted_at' => now(),
            ]);

            foreach ($evidenceFiles as $file) {
                $this->storeEvidence($claim, $file, $data['evidence_description'] ?? null);
            }

            if (in_array($foundReport->item_status, [ItemStatus::InCustody, ItemStatus::DisposalPending], true)) {
                $fromStatus = $foundReport->item_status->value;
                $foundReport->forceFill(['item_status' => ItemStatus::ClaimPending])->save();

                ReportStatusHistory::query()->create([
                    'item_report_id' => $foundReport->id,
                    'dimension' => StatusDimension::Item,
                    'from_status' => $fromStatus,
                    'to_status' => ItemStatus::ClaimPending->value,
                    'changed_by' => $claimant->id,
                    'remarks' => __('Ownership claim :ref submitted (Attempt :n).', ['ref' => $referenceNo, 'n' => $attemptNumber]),
                    'related_type' => Claim::class,
                    'related_id' => $claim->id,
                ]);
            }

            ClaimHistory::query()->create([
                'claim_id' => $claim->id,
                'action' => 'submitted',
                'from_status' => null,
                'to_status' => ClaimStatus::Submitted->value,
                'changed_by' => $claimant->id,
                'remarks' => __('Claim submitted for institutional review (Attempt :n of :max).', [
                    'n' => $attemptNumber,
                    'max' => $this->maxVerificationAttempts(),
                ]),
            ]);

            $this->logVerificationAttempt(
                claim: $claim,
                action: 'claim_submitted',
                status: ClaimStatus::Submitted->value,
                verifier: null,
                checklist: $initialChecklist,
                score: null,
                remarks: __('Claim submitted by claimant (Attempt :n of :max).', [
                    'n' => $attemptNumber,
                    'max' => $this->maxVerificationAttempts(),
                ]),
            );

            $this->auditService->record(
                action: 'claim.submitted',
                auditable: $claim,
                newValues: [
                    'reference_no' => $referenceNo,
                    'item_report_id' => $foundReport->id,
                    'evidence_count' => count($evidenceFiles),
                ],
                actor: $claimant,
                organizationId: $foundReport->custody_organization_id,
                request: $request,
            );

            $claimBody = $foundReport->item_status === ItemStatus::AwaitingTurnover
                ? __('Your ownership claim for ":item" has been submitted. This item is currently held by the finder; once police verify your claim, the finder will be notified to bring it to the Police Booth for supervised return.', ['item' => $foundReport->item_name])
                : __('Your ownership claim for ":item" has been submitted for institutional verification.', ['item' => $foundReport->item_name]);

            $emailContext = self::buildClaimEmailContext($claim);

            $this->notifications->send(
                recipient: $claimant,
                eventKey: 'claim.submitted',
                title: __('Claim Submitted (:ref)', ['ref' => $referenceNo]),
                body: $claimBody,
                actionUrl: route('claims.show_own', $claim),
                meta: array_merge(['claim_id' => $claim->id], $emailContext),
            );

            $this->notifyHandlingStaff(
                claim: $claim,
                foundReport: $foundReport,
                eventKey: 'claim.submitted_staff',
                title: __('New Ownership Claim (:ref)', ['ref' => $referenceNo]),
                body: __(':name submitted an ownership claim for ":item" (:item_ref) and it is ready for verification.', [
                    'name' => $claimant->name,
                    'item' => $foundReport->item_name,
                    'item_ref' => $foundReport->reference_no,
                ]),
                meta: array_merge(['claim_id' => $claim->id, 'report_id' => $foundReport->id], $emailContext),
                excludeUserId: $claimant->id,
            );

            return $claim;
        });
    }

    public function requestAdditionalInfo(Claim $claim, User $actor, string $remarks, ?Request $request = null): Claim
    {
        $claim->loadMissing('itemReport');

        if (
            ! in_array($claim->status, [
                ClaimStatus::Submitted,
                ClaimStatus::UnderReview,
                ClaimStatus::InfoRequested,
                ClaimStatus::Approved,
            ], true)
            || $claim->itemReport?->item_status === ItemStatus::Returned
        ) {
            throw new RuntimeException(__('Additional information cannot be requested once a claim is completed or closed.'));
        }

        $updated = $this->transition($claim, ClaimStatus::InfoRequested, 'info_requested', $actor, $remarks, $request);

        $this->logVerificationAttempt(
            claim: $updated,
            action: 'info_requested',
            status: ClaimStatus::InfoRequested->value,
            verifier: $actor,
            checklist: $updated->verification_checklist ?? [],
            score: $updated->verification_score,
            remarks: $remarks,
        );

        $updated->loadMissing(['claimant', 'itemReport']);
        $emailContext = self::buildClaimEmailContext($updated);

        $this->notifications->send(
            recipient: $updated->claimant,
            eventKey: 'claim.info_requested',
            title: __('Additional Information Requested (:ref)', ['ref' => $updated->reference_no]),
            body: __('Additional ownership information is needed for your claim on ":item". Reviewer remarks: :remarks Please sign in and submit your response.', [
                'item' => $updated->itemReport?->item_name ?? __('Found Item'),
                'remarks' => $remarks,
            ]),
            actionUrl: route('claims.show_own', $updated),
            meta: array_merge(['claim_id' => $updated->id, 'remarks' => $remarks], $emailContext),
        );

        return $updated;
    }

    public function respondToInfoRequest(Claim $claim, User $claimant, string $details, array $evidenceFiles = [], ?Request $request = null): Claim
    {
        if (! self::isChatOpen($claim)) {
            throw new RuntimeException(__('Additional responses cannot be submitted once a claim is completed or closed.'));
        }

        return DB::transaction(function () use ($claim, $claimant, $details, $evidenceFiles, $request): Claim {
            $combined = trim(($claim->distinguishing_details ?? '')."\n\n[Additional Response]: ".$details);
            $claim->forceFill(['distinguishing_details' => $combined])->save();

            foreach ($evidenceFiles as $file) {
                $this->storeEvidence($claim, $file, __('Additional information response'));
            }

            $nextStatus = $claim->status === ClaimStatus::InfoRequested
                ? ClaimStatus::UnderReview
                : $claim->status;

            $updated = $this->transition($claim, $nextStatus, 'info_provided', $claimant, $details, $request);

            $this->logVerificationAttempt(
                claim: $updated,
                action: 'info_provided',
                status: $nextStatus->value,
                verifier: null,
                checklist: $updated->verification_checklist ?? [],
                score: $updated->verification_score,
                remarks: $details,
            );

            $updated->loadMissing('itemReport');
            $emailContext = self::buildClaimEmailContext($updated);

            $this->notifications->send(
                recipient: $claimant,
                eventKey: 'claim.info_provided',
                title: __('Additional Information Submitted (:ref)', ['ref' => $updated->reference_no]),
                body: __('We received your additional details for ":item". Your claim is now back under institutional review.', [
                    'item' => $updated->itemReport?->item_name ?? __('Found Item'),
                ]),
                actionUrl: route('claims.show_own', $updated),
                meta: array_merge(['claim_id' => $updated->id], $emailContext),
            );

            $this->notifyHandlingStaff(
                claim: $updated,
                foundReport: $updated->itemReport,
                eventKey: 'claim.info_provided_staff',
                title: __('Claimant Responded to Info Request (:ref)', ['ref' => $updated->reference_no]),
                body: __(':name submitted additional information for ":item": :details', [
                    'name' => $claimant->name,
                    'item' => $updated->itemReport?->item_name ?? __('Found Item'),
                    'details' => $details,
                ]),
                meta: array_merge(['claim_id' => $updated->id, 'evidence_count' => count($evidenceFiles)], $emailContext),
                excludeUserId: $claimant->id,
            );

            return $updated;
        });
    }

    public function approve(
        Claim $claim,
        User $actor,
        ?string $turnoverScheduledAt = null,
        ?string $remarks = null,
        ?Request $request = null,
        ?string $pickupMode = null,
        ?string $pickupLocation = null,
        array $checklist = [],
    ): Claim {
        if ($claim->claimant_user_id === $actor->id) {
            throw new RuntimeException(__('You cannot approve your own claim.'));
        }

        if (! in_array($claim->status, [ClaimStatus::Submitted, ClaimStatus::UnderReview, ClaimStatus::InfoRequested], true)) {
            throw new RuntimeException(__('This claim cannot be approved in its current state.'));
        }

        return DB::transaction(function () use ($claim, $actor, $turnoverScheduledAt, $remarks, $request, $pickupMode, $pickupLocation, $checklist): Claim {
            $alreadyApproved = Claim::query()
                ->where('item_report_id', $claim->item_report_id)
                ->whereKeyNot($claim->id)
                ->whereIn('status', [ClaimStatus::Approved->value, ClaimStatus::Completed->value])
                ->lockForUpdate()
                ->exists();

            if ($alreadyApproved) {
                throw new RuntimeException(__('Another claim for this physical item is already approved or completed.'));
            }

            $normalizedPickupMode = in_array($pickupMode, ['station_pickup', 'next_day_booth'], true)
                ? $pickupMode
                : 'station_pickup';
            $normalizedPickupLocation = $pickupLocation !== null && trim($pickupLocation) !== ''
                ? trim($pickupLocation)
                : null;

            [$normalizedChecklist, $score] = $this->evaluateChecklist($claim, $checklist, defaultAllPassedOnApprove: true);

            $from = $claim->status->value;
            $claim->forceFill([
                'status' => ClaimStatus::Approved,
                'turnover_scheduled_at' => $turnoverScheduledAt ?: null,
                'pickup_mode' => $normalizedPickupMode,
                'pickup_location' => $normalizedPickupLocation,
                'decided_by' => $actor->id,
                'decided_at' => now(),
                'decision_remarks' => $remarks,
                'verification_checklist' => $normalizedChecklist,
                'verification_score' => $score,
            ])->save();

            $foundReport = $claim->itemReport()->first();
            if ($foundReport instanceof ItemReport && $normalizedPickupMode === 'next_day_booth') {
                $foundReport->forceFill([
                    'custody_stage' => CustodyStage::ScheduledForBooth,
                    'booth_location' => $normalizedPickupLocation ?: $foundReport->booth_location,
                ])->save();
            }

            $pickupNote = $normalizedPickupMode === 'next_day_booth'
                ? __('Scheduled for next-day Police Booth bring-back at :loc.', ['loc' => $normalizedPickupLocation ?: __('designated beach booth')])
                : __('Owner to claim directly at the Police Station.');

            ClaimHistory::query()->create([
                'claim_id' => $claim->id,
                'action' => 'approved',
                'from_status' => $from,
                'to_status' => ClaimStatus::Approved->value,
                'changed_by' => $actor->id,
                'remarks' => trim(($remarks ? $remarks.' ' : '').$pickupNote),
            ]);

            $this->logVerificationAttempt(
                claim: $claim,
                action: 'approved',
                status: ClaimStatus::Approved->value,
                verifier: $actor,
                checklist: $normalizedChecklist,
                score: $score,
                remarks: trim(($remarks ? $remarks.' ' : '').$pickupNote),
            );

            $this->auditService->record(
                action: 'claim.approved',
                auditable: $claim,
                oldValues: ['status' => $from],
                newValues: [
                    'status' => ClaimStatus::Approved->value,
                    'turnover_scheduled_at' => $turnoverScheduledAt,
                    'pickup_mode' => $normalizedPickupMode,
                    'pickup_location' => $normalizedPickupLocation,
                ],
                actor: $actor,
                organizationId: $claim->itemReport?->custody_organization_id,
                request: $request,
            );

            $notificationBody = $normalizedPickupMode === 'next_day_booth'
                ? __('Your ownership claim has been approved. Officers will bring your item to :loc on the scheduled date. Please present a valid ID.', ['loc' => $normalizedPickupLocation ?: __('your designated Police Booth')])
                : __('Your ownership claim has been approved. Because unclaimed items remain secured at the station, please visit the Police Station with a valid ID to complete physical turnover.');

            $emailContext = self::buildClaimEmailContext($claim);

            $this->notifications->send(
                recipient: $claim->claimant,
                eventKey: 'claim.approved',
                title: __('Claim Approved (:ref)', ['ref' => $claim->reference_no]),
                body: $notificationBody,
                actionUrl: route('claims.show_own', $claim),
                meta: array_merge(
                    ['claim_id' => $claim->id, 'pickup_mode' => $normalizedPickupMode, 'pickup_location' => $normalizedPickupLocation],
                    $emailContext,
                ),
            );

            return $claim->fresh();
        });
    }

    public function rescheduleTurnover(
        Claim $claim,
        User $actor,
        string $pickupMode,
        ?string $pickupLocation,
        string $turnoverScheduledAt,
        ?string $remarks = null,
        ?Request $request = null,
    ): Claim {
        if ($claim->status !== ClaimStatus::Approved) {
            throw new RuntimeException(__('Only approved claims can be rescheduled.'));
        }

        if ($claim->recovery()->exists()) {
            throw new RuntimeException(__('A claim with an existing physical recovery record cannot be rescheduled.'));
        }

        return DB::transaction(function () use ($claim, $actor, $pickupMode, $pickupLocation, $turnoverScheduledAt, $remarks, $request): Claim {
            $normalizedPickupMode = in_array($pickupMode, ['station_pickup', 'next_day_booth'], true)
                ? $pickupMode
                : 'station_pickup';
            $normalizedPickupLocation = $pickupLocation !== null && trim($pickupLocation) !== ''
                ? trim($pickupLocation)
                : null;

            $oldSchedule = $claim->turnover_scheduled_at?->toIso8601String();
            $oldMode = $claim->pickup_mode;
            $oldLocation = $claim->pickup_location;

            $claim->forceFill([
                'pickup_mode' => $normalizedPickupMode,
                'pickup_location' => $normalizedPickupLocation,
                'turnover_scheduled_at' => $turnoverScheduledAt,
            ])->save();

            $foundReport = $claim->itemReport()->first();
            if ($foundReport instanceof ItemReport) {
                if ($normalizedPickupMode === 'next_day_booth') {
                    $foundReport->forceFill([
                        'custody_stage' => CustodyStage::ScheduledForBooth,
                        'booth_location' => $normalizedPickupLocation ?: $foundReport->booth_location,
                    ])->save();
                } elseif ($foundReport->custody_stage === CustodyStage::ScheduledForBooth) {
                    $foundReport->forceFill([
                        'custody_stage' => CustodyStage::AtStation,
                    ])->save();
                }
            }

            $formattedDate = $claim->fresh()->turnover_scheduled_at?->format('F d, Y h:i A') ?? $turnoverScheduledAt;
            $scheduleNote = __('Pickup rescheduled to :date (:mode:loc).', [
                'date' => $formattedDate,
                'mode' => $normalizedPickupMode === 'next_day_booth' ? __('Police Booth') : __('Police Station'),
                'loc' => $normalizedPickupLocation ? ' — '.$normalizedPickupLocation : '',
            ]);
            $fullRemarks = trim(($remarks ? $remarks.' ' : '').$scheduleNote);

            ClaimHistory::query()->create([
                'claim_id' => $claim->id,
                'action' => 'rescheduled',
                'from_status' => ClaimStatus::Approved->value,
                'to_status' => ClaimStatus::Approved->value,
                'changed_by' => $actor->id,
                'remarks' => $fullRemarks,
            ]);

            $this->logVerificationAttempt(
                claim: $claim,
                action: 'rescheduled',
                status: ClaimStatus::Approved->value,
                verifier: $actor,
                checklist: $claim->verification_checklist ?? [],
                score: $claim->verification_score,
                remarks: $fullRemarks,
            );

            $this->auditService->record(
                action: 'claim.rescheduled',
                auditable: $claim,
                oldValues: [
                    'pickup_mode' => $oldMode,
                    'pickup_location' => $oldLocation,
                    'turnover_scheduled_at' => $oldSchedule,
                ],
                newValues: [
                    'pickup_mode' => $normalizedPickupMode,
                    'pickup_location' => $normalizedPickupLocation,
                    'turnover_scheduled_at' => $turnoverScheduledAt,
                ],
                actor: $actor,
                organizationId: $foundReport?->custody_organization_id,
                request: $request,
            );

            $claim->loadMissing('claimant');
            $emailContext = self::buildClaimEmailContext($claim);

            $this->notifications->send(
                recipient: $claim->claimant,
                eventKey: 'claim.rescheduled',
                title: __('Pickup Rescheduled (:ref)', ['ref' => $claim->reference_no]),
                body: __('Your pickup schedule for ":item" has been updated. :note Please bring an original Valid ID at the venue.', [
                    'item' => $foundReport?->item_name ?? __('Found Item'),
                    'note' => $fullRemarks,
                ]),
                actionUrl: route('claims.show_own', $claim),
                meta: array_merge([
                    'claim_id' => $claim->id,
                    'pickup_mode' => $normalizedPickupMode,
                    'pickup_location' => $normalizedPickupLocation,
                    'turnover_scheduled_at' => $turnoverScheduledAt,
                ], $emailContext),
            );

            return $claim->fresh();
        });
    }

    public function reject(Claim $claim, User $actor, string $remarks, ?Request $request = null, array $checklist = []): Claim
    {
        if ($claim->claimant_user_id === $actor->id) {
            throw new RuntimeException(__('You cannot decide your own claim.'));
        }

        if (! in_array($claim->status?->value, self::ACTIVE_STATUSES, true)) {
            throw new RuntimeException(__('Only active claims can be rejected.'));
        }

        if ($claim->recovery()->exists()) {
            throw new RuntimeException(__('A claim with an existing physical recovery record cannot be rejected.'));
        }

        return DB::transaction(function () use ($claim, $actor, $remarks, $request, $checklist): Claim {
            [$normalizedChecklist, $score] = $this->evaluateChecklist($claim, $checklist, defaultAllPassedOnApprove: false);

            $from = $claim->status->value;
            $claim->forceFill([
                'status' => ClaimStatus::Rejected,
                'decided_by' => $actor->id,
                'decided_at' => now(),
                'decision_remarks' => $remarks,
                'verification_checklist' => $normalizedChecklist,
                'verification_score' => $score,
            ])->save();

            ClaimHistory::query()->create([
                'claim_id' => $claim->id,
                'action' => 'rejected',
                'from_status' => $from,
                'to_status' => ClaimStatus::Rejected->value,
                'changed_by' => $actor->id,
                'remarks' => $remarks,
            ]);

            $this->logVerificationAttempt(
                claim: $claim,
                action: 'rejected',
                status: ClaimStatus::Rejected->value,
                verifier: $actor,
                checklist: $normalizedChecklist,
                score: $score,
                remarks: $remarks,
            );

            $this->revertItemIfNoActiveClaims($claim, $actor);

            $this->auditService->record(
                action: 'claim.rejected',
                auditable: $claim,
                oldValues: ['status' => $from],
                newValues: ['status' => ClaimStatus::Rejected->value, 'decision_remarks' => $remarks],
                actor: $actor,
                organizationId: $claim->itemReport?->custody_organization_id,
                request: $request,
            );

            $emailContext = self::buildClaimEmailContext($claim);

            $this->notifications->send(
                recipient: $claim->claimant,
                eventKey: 'claim.rejected',
                title: __('Claim Rejected (:ref)', ['ref' => $claim->reference_no]),
                body: __('Your ownership claim was not approved. Remarks: :remarks', ['remarks' => $remarks]),
                actionUrl: route('claims.show_own', $claim),
                meta: array_merge(['claim_id' => $claim->id], $emailContext),
            );

            return $claim->fresh();
        });
    }

    public function withdraw(Claim $claim, User $claimant, ?string $remarks = null, ?Request $request = null): Claim
    {
        if (! in_array($claim->status, [ClaimStatus::Submitted, ClaimStatus::UnderReview, ClaimStatus::InfoRequested], true)) {
            throw new RuntimeException(__('Only pending claims can be withdrawn.'));
        }

        return DB::transaction(function () use ($claim, $claimant, $remarks, $request): Claim {
            $updated = $this->transition($claim, ClaimStatus::Withdrawn, 'withdrawn', $claimant, $remarks ?: __('Claim withdrawn by claimant.'), $request);
            $this->logVerificationAttempt(
                claim: $updated,
                action: 'withdrawn',
                status: ClaimStatus::Withdrawn->value,
                verifier: null,
                checklist: $updated->verification_checklist ?? [],
                score: $updated->verification_score,
                remarks: $remarks ?: __('Claim withdrawn by claimant.'),
            );
            $this->revertItemIfNoActiveClaims($updated, $claimant);

            $updated->loadMissing('itemReport');
            $emailContext = self::buildClaimEmailContext($updated);

            $this->notifications->send(
                recipient: $claimant,
                eventKey: 'claim.withdrawn',
                title: __('Claim Withdrawn (:ref)', ['ref' => $updated->reference_no]),
                body: __('Your ownership claim for ":item" has been withdrawn.', [
                    'item' => $updated->itemReport?->item_name ?? __('Found Item'),
                ]),
                actionUrl: route('claims.show_own', $updated),
                meta: array_merge(['claim_id' => $updated->id], $emailContext),
            );

            $this->notifyHandlingStaff(
                claim: $updated,
                foundReport: $updated->itemReport,
                eventKey: 'claim.withdrawn_staff',
                title: __('Ownership Claim Withdrawn (:ref)', ['ref' => $updated->reference_no]),
                body: __(':name withdrew their ownership claim for ":item".', [
                    'name' => $claimant->name,
                    'item' => $updated->itemReport?->item_name ?? __('Found Item'),
                ]),
                meta: array_merge(['claim_id' => $updated->id], $emailContext),
                excludeUserId: $claimant->id,
            );

            return $updated;
        });
    }

    /**
     * Evaluate structured verification checklist items and compute a 0-100 score.
     *
     * @return array{0: array<string, bool>, 1: int}
     */
    protected function evaluateChecklist(Claim $claim, array $input, bool $defaultAllPassedOnApprove): array
    {
        $claim->loadMissing(['claimant', 'evidence']);
        $keys = [
            'identity_verified',
            'ownership_match',
            'distinguishing_match',
            'evidence_verified',
        ];

        $hasExplicitChecklist = false;
        foreach ($keys as $key) {
            if (array_key_exists($key, $input)) {
                $hasExplicitChecklist = true;
                break;
            }
        }

        if ($hasExplicitChecklist) {
            $checklist = [];
            foreach ($keys as $key) {
                $checklist[$key] = filter_var($input[$key] ?? false, FILTER_VALIDATE_BOOLEAN);
            }
        } else {
            $checklist = [
                'identity_verified' => $claim->claimant?->hasVerifiedIdentity() ?? false,
                'ownership_match' => $defaultAllPassedOnApprove,
                'distinguishing_match' => $defaultAllPassedOnApprove,
                'evidence_verified' => $defaultAllPassedOnApprove || $claim->evidence->isNotEmpty(),
            ];
        }

        $passedCount = count(array_filter($checklist));
        $score = (int) round(($passedCount / count($keys)) * 100);

        return [$checklist, $score];
    }

    protected function logVerificationAttempt(
        Claim $claim,
        string $action,
        string $status,
        ?User $verifier,
        array $checklist = [],
        ?int $score = null,
        ?string $remarks = null,
    ): VerificationAttempt {
        return VerificationAttempt::query()->create([
            'claim_id' => $claim->id,
            'item_report_id' => $claim->item_report_id,
            'user_id' => $claim->claimant_user_id,
            'attempt_number' => max(1, (int) ($claim->attempt_number ?: 1)),
            'action' => $action,
            'status' => $status,
            'checklist' => $checklist,
            'score' => $score,
            'verified_by' => $verifier?->id,
            'remarks' => $remarks,
            'attempted_at' => now(),
        ]);
    }

    protected function transition(
        Claim $claim,
        ClaimStatus $to,
        string $action,
        User $actor,
        ?string $remarks = null,
        ?Request $request = null,
    ): Claim {
        $from = $claim->status->value;
        $claim->forceFill(['status' => $to])->save();

        ClaimHistory::query()->create([
            'claim_id' => $claim->id,
            'action' => $action,
            'from_status' => $from,
            'to_status' => $to->value,
            'changed_by' => $actor->id,
            'remarks' => $remarks,
        ]);

        $this->auditService->record(
            action: 'claim.'.$action,
            auditable: $claim,
            oldValues: ['status' => $from],
            newValues: ['status' => $to->value],
            actor: $actor,
            organizationId: $claim->itemReport?->custody_organization_id,
            request: $request,
        );

        return $claim->fresh();
    }

    protected function revertItemIfNoActiveClaims(Claim $claim, User $actor): void
    {
        $report = $claim->itemReport()->first();
        if (! $report instanceof ItemReport || $report->item_status !== ItemStatus::ClaimPending) {
            return;
        }

        $hasOtherActive = Claim::query()
            ->where('item_report_id', $report->id)
            ->whereIn('status', self::ACTIVE_STATUSES)
            ->exists();

        if (! $hasOtherActive) {
            $updates = ['item_status' => ItemStatus::InCustody];
            if ($report->custody_stage === CustodyStage::ScheduledForBooth) {
                $updates['custody_stage'] = CustodyStage::AtStation;
            }
            $report->forceFill($updates)->save();

            ReportStatusHistory::query()->create([
                'item_report_id' => $report->id,
                'dimension' => StatusDimension::Item,
                'from_status' => ItemStatus::ClaimPending->value,
                'to_status' => ItemStatus::InCustody->value,
                'changed_by' => $actor->id,
                'remarks' => __('Reverted to in custody after no active claims remained.'),
                'related_type' => Claim::class,
                'related_id' => $claim->id,
            ]);
        }
    }

    public static function isChatOpen(Claim $claim): bool
    {
        $claim->loadMissing('itemReport');

        return in_array($claim->status, [
            ClaimStatus::Submitted,
            ClaimStatus::UnderReview,
            ClaimStatus::InfoRequested,
            ClaimStatus::Approved,
        ], true) && $claim->itemReport?->item_status !== ItemStatus::Returned;
    }

    /**
     * Build chronological chat-style messages for the claim conversation UI.
     *
     * @return array<int, array{id: string, sender: string, role: string, is_self: bool, is_claimant: bool, action: string, action_label: string, message: string, timestamp: string, attachments: array<int, array{id: int, name: string, is_image: bool, url: string}>}>
     */
    public static function buildChatMessages(Claim $claim, int $viewerUserId, bool $isAdmin = false): array
    {
        $claim->loadMissing(['claimant', 'evidence']);

        $histories = $claim->histories()
            ->with('changer')
            ->orderBy('created_at')
            ->orderBy('id')
            ->get();

        $formatAttachment = static function (ClaimEvidence $file) use ($claim, $isAdmin): array {
            return [
                'id' => (int) $file->id,
                'name' => (string) $file->original_name,
                'is_image' => str_starts_with((string) $file->mime, 'image/'),
                'url' => $isAdmin
                    ? route('admin.claims.evidence', [$claim, $file])
                    : route('claims.evidence_own', [$claim, $file]),
            ];
        };

        $remainingEvidence = $claim->evidence->sortBy('created_at')->values();
        $usedEvidenceIds = [];

        $responseHistories = $histories->where('action', 'info_provided')->values();
        $evidenceByHistoryId = [];

        foreach ($responseHistories as $history) {
            $historyTime = $history->created_at;
            if ($historyTime === null) {
                continue;
            }

            $matched = $remainingEvidence->filter(function (ClaimEvidence $file) use ($historyTime, $usedEvidenceIds): bool {
                if (in_array($file->id, $usedEvidenceIds, true)) {
                    return false;
                }

                return $file->created_at !== null
                    && abs($file->created_at->diffInSeconds($historyTime)) <= 5;
            });

            if ($matched->isNotEmpty()) {
                $evidenceByHistoryId[$history->id] = $matched->map($formatAttachment)->values()->all();
                foreach ($matched as $file) {
                    $usedEvidenceIds[] = $file->id;
                }
            }
        }

        $initialAttachments = $remainingEvidence
            ->reject(fn (ClaimEvidence $file): bool => in_array($file->id, $usedEvidenceIds, true))
            ->map($formatAttachment)
            ->values()
            ->all();

        $messages = [];

        $initialDetails = trim((string) explode("\n\n[Additional Response]:", (string) ($claim->distinguishing_details ?? ''), 2)[0]);
        $initialParts = array_filter([
            $claim->ownership_description ? __('Ownership Proof: :text', ['text' => trim($claim->ownership_description)]) : null,
            $initialDetails !== '' ? __('Distinguishing Details: :text', ['text' => $initialDetails]) : null,
        ]);

        $messages[] = [
            'id' => 'initial-'.$claim->id,
            'sender' => $claim->claimant?->name ?? __('Claimant'),
            'role' => __('Claimant'),
            'is_self' => $claim->claimant_user_id === $viewerUserId,
            'is_claimant' => true,
            'action' => 'submitted',
            'action_label' => __('Claim Submitted'),
            'message' => implode("\n", $initialParts),
            'timestamp' => ($claim->submitted_at ?? $claim->created_at)?->format('M d, Y h:i A') ?? '',
            'attachments' => $initialAttachments,
        ];

        $actionLabels = [
            'info_requested' => __('Info Requested'),
            'info_provided' => __('Response'),
            'approved' => __('Approved'),
            'rescheduled' => __('Rescheduled'),
            'rejected' => __('Rejected'),
            'withdrawn' => __('Withdrawn'),
            'completed' => __('Item Released'),
        ];

        foreach ($histories as $history) {
            if ($history->action === 'submitted') {
                continue;
            }

            $isClaimant = $history->changed_by !== null && $history->changed_by === $claim->claimant_user_id;
            $senderName = $history->changer?->name ?? ($isClaimant ? __('Claimant') : __('System'));

            $messages[] = [
                'id' => 'history-'.$history->id,
                'sender' => $senderName,
                'role' => $isClaimant ? __('Claimant') : __('Institution Reviewer'),
                'is_self' => $history->changed_by !== null && $history->changed_by === $viewerUserId,
                'is_claimant' => $isClaimant,
                'action' => (string) $history->action,
                'action_label' => $actionLabels[$history->action] ?? ucwords(str_replace('_', ' ', (string) $history->action)),
                'message' => trim((string) ($history->remarks ?? '')),
                'timestamp' => $history->created_at?->format('M d, Y h:i A') ?? '',
                'attachments' => $evidenceByHistoryId[$history->id] ?? [],
            ];
        }

        return $messages;
    }

    /**
     * Build email summary and chronological conversation thread for a claim.
     *
     * @return array{mail_summary: array<string, string>, conversation: array<int, array<string, string>>}
     */
    public static function buildClaimEmailContext(Claim $claim): array
    {
        $claim->loadMissing([
            'itemReport.custodyOrganization',
            'claimant',
            'recovery',
        ]);

        $histories = $claim->histories()
            ->with('changer')
            ->orderBy('created_at')
            ->orderBy('id')
            ->get();

        $itemLabel = trim(
            ($claim->itemReport?->item_name ?? __('Found Item'))
            .($claim->itemReport?->reference_no ? ' ('.$claim->itemReport->reference_no.')' : '')
        );

        $summary = [
            __('Claim Reference') => $claim->reference_no,
            __('Found Item') => $itemLabel,
            __('Current Status') => ucwords(str_replace('_', ' ', $claim->status->value)),
        ];

        if ($claim->itemReport?->custodyOrganization?->name) {
            $summary[__('Custody Institution')] = $claim->itemReport->custodyOrganization->name;
        }

        if ($claim->pickup_location) {
            $summary[__('Pickup Location')] = $claim->pickup_location;
        }

        if ($claim->turnover_scheduled_at) {
            $summary[__('Scheduled Turnover')] = $claim->turnover_scheduled_at->format('F d, Y h:i A');
        }

        if ($claim->recovery) {
            $summary[__('Received By')] = $claim->recovery->received_by_name;
            $summary[__('Verified ID (Venue)')] = $claim->recovery->id_type.' ****'.$claim->recovery->id_last4;
        }

        $conversation = [];

        $initialDetails = trim((string) explode("\n\n[Additional Response]:", (string) ($claim->distinguishing_details ?? ''), 2)[0]);
        $initialParts = array_filter([
            $claim->ownership_description ? __('Ownership Proof: :text', ['text' => trim($claim->ownership_description)]) : null,
            $initialDetails !== '' ? __('Distinguishing Details: :text', ['text' => $initialDetails]) : null,
        ]);

        $conversation[] = [
            'sender' => ($claim->claimant?->name ?? __('Claimant')).' ('.__('Claimant').')',
            'action' => __('Claim Submitted'),
            'timestamp' => ($claim->submitted_at ?? $claim->created_at)?->format('M d, Y h:i A') ?? '',
            'message' => implode(' | ', $initialParts),
        ];

        $actionLabels = [
            'info_requested' => __('Info Requested'),
            'info_provided' => __('Claimant Response'),
            'approved' => __('Claim Approved'),
            'rescheduled' => __('Pickup Rescheduled'),
            'rejected' => __('Claim Rejected'),
            'withdrawn' => __('Claim Withdrawn'),
            'completed' => __('Item Released'),
        ];

        foreach ($histories as $history) {
            if ($history->action === 'submitted') {
                continue;
            }

            $isClaimant = $history->changed_by !== null && $history->changed_by === $claim->claimant_user_id;
            $roleTag = $isClaimant ? __('Claimant') : __('Institution Reviewer');
            $senderName = $history->changer?->name ?? ($isClaimant ? __('Claimant') : __('System'));

            $conversation[] = [
                'sender' => $senderName.' ('.$roleTag.')',
                'action' => $actionLabels[$history->action] ?? ucwords(str_replace('_', ' ', (string) $history->action)),
                'timestamp' => $history->created_at?->format('M d, Y h:i A') ?? '',
                'message' => trim((string) ($history->remarks ?? '')),
            ];
        }

        $host = parse_url((string) config('app.url'), PHP_URL_HOST) ?: 'boracay-lost-and-found.local';

        return [
            'mail_subject' => __('Claim :ref — :item', [
                'ref' => $claim->reference_no,
                'item' => $claim->itemReport?->item_name ?? __('Found Item'),
            ]),
            'mail_thread_id' => '<claim-'.strtolower($claim->reference_no).'@'.$host.'>',
            'mail_summary' => $summary,
            'conversation' => $conversation,
        ];
    }

    /**
     * Notify active institutional staff, admins, and platform super admins handling the claim.
     *
     * @param  array<string, mixed>  $meta
     * @param  array<int, string>  $roleKeys
     */
    protected function notifyHandlingStaff(
        Claim $claim,
        ?ItemReport $foundReport,
        string $eventKey,
        string $title,
        string $body,
        array $meta = [],
        ?int $excludeUserId = null,
        array $roleKeys = ['institution_admin', 'institution_staff'],
    ): void {
        $orgIds = array_values(array_unique(array_filter([
            $foundReport?->custody_organization_id,
            $foundReport?->handling_organization_id,
        ])));

        $reviewerIds = $claim->histories()
            ->whereNotNull('changed_by')
            ->where('changed_by', '!=', $claim->claimant_user_id)
            ->pluck('changed_by')
            ->unique()
            ->values()
            ->all();

        $recipients = User::query()
            ->where('status', 'active')
            ->when($excludeUserId !== null, fn ($query) => $query->whereKeyNot($excludeUserId))
            ->where(function ($query) use ($orgIds, $roleKeys, $reviewerIds): void {
                if ($orgIds !== []) {
                    $query->orWhereHas('memberships', function ($membershipQuery) use ($orgIds, $roleKeys): void {
                        $membershipQuery->whereIn('organization_id', $orgIds)
                            ->where('status', 'active')
                            ->whereHas('role', function ($roleQuery) use ($roleKeys): void {
                                $roleQuery->whereIn('key', $roleKeys);
                            });
                    });
                }

                $query->orWhereHas('memberships', function ($membershipQuery): void {
                    $membershipQuery->where('status', 'active')
                        ->whereHas('role', function ($roleQuery): void {
                            $roleQuery->where('key', 'platform_super_admin');
                        });
                });

                $query->orWhereHas('roles', function ($roleQuery): void {
                    $roleQuery->where('key', 'platform_super_admin');
                });

                if ($reviewerIds !== []) {
                    $query->orWhereIn('id', $reviewerIds);
                }
            })
            ->get()
            ->unique('id');

        foreach ($recipients as $recipient) {
            $this->notifications->send(
                recipient: $recipient,
                eventKey: $eventKey,
                title: $title,
                body: $body,
                actionUrl: route('admin.claims.show', $claim),
                meta: $meta,
            );
        }
    }

    protected function storeEvidence(Claim $claim, UploadedFile $file, ?string $description = null): ClaimEvidence
    {
        $realPath = $file->getRealPath();
        $sha256 = $realPath !== false ? hash_file('sha256', $realPath) : hash('sha256', (string) $file->get());
        $ext = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension() ?: 'bin');
        $uuid = (string) Str::uuid();
        $privatePath = "claim-evidence/private/{$claim->id}/{$uuid}.{$ext}";

        Storage::disk('local')->putFileAs("claim-evidence/private/{$claim->id}", $file, "{$uuid}.{$ext}");

        return ClaimEvidence::query()->create([
            'claim_id' => $claim->id,
            'private_path' => $privatePath,
            'original_name' => $file->getClientOriginalName() ?: "{$uuid}.{$ext}",
            'mime' => (string) ($file->getMimeType() ?: 'application/octet-stream'),
            'size' => (int) $file->getSize(),
            'sha256' => (string) $sha256,
            'description' => $description,
        ]);
    }
}
