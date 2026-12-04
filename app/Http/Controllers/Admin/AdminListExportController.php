<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ClaimStatus;
use App\Enums\DisposalStatus;
use App\Enums\MatchStatus;
use App\Enums\ReportType;
use App\Enums\VerificationStatus;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Claim;
use App\Models\ItemDisposal;
use App\Models\ItemMatch;
use App\Models\ItemRecovery;
use App\Models\ItemReport;
use App\Models\User;
use App\Services\Disposals\DisposalService;
use App\Services\MasterData\AdminListFilterService;
use App\Services\Reports\OfficialPdfService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminListExportController extends Controller
{
    private const PERMISSION_MAP = [
        'reports' => 'report.view_org',
        'matches' => 'match.view',
        'claims' => 'claim.view_org',
        'recoveries' => 'recovery.record',
        'disposals' => 'disposal.view',
        'audit_logs' => 'analytics.view',
    ];

    public function __construct(
        public AdminListFilterService $listFilters,
        public OfficialPdfService $pdfService,
    ) {}

    public function export(Request $request, string $dataset, string $format): StreamedResponse|Response
    {
        $user = $request->user();
        abort_unless($user instanceof User && $user->hasPermission('export.generate'), 403);

        $datasetPermission = self::PERMISSION_MAP[$dataset] ?? null;
        abort_unless($datasetPermission !== null && $user->hasPermission($datasetPermission), 403);

        $payload = match ($dataset) {
            'reports' => $this->buildReportsDataset($request, $user),
            'matches' => $this->buildMatchesDataset($request, $user),
            'claims' => $this->buildClaimsDataset($request, $user),
            'recoveries' => $this->buildRecoveriesDataset($request, $user),
            'disposals' => $this->buildDisposalsDataset($request, $user),
            'audit_logs' => $this->buildAuditLogsDataset($request, $user),
            default => abort(404),
        };

        $timestamp = now()->format('Ymd-His');

        if ($format === 'csv') {
            $filename = "boracay-lf-{$dataset}-{$timestamp}.csv";

            return $this->streamCsv($filename, $payload['headers'], $payload['rows']);
        }

        $periodLabel = $this->formatPeriodLabel($request);
        $filterSummary = $this->formatFilterSummary($request);
        $pdfRows = array_slice($payload['rows'], 0, 250);

        $bytes = $this->pdfService->buildTabularListReport(
            user: $user,
            documentTitle: $payload['pdf_title'],
            introText: $payload['pdf_intro'],
            periodLabel: $periodLabel,
            filterSummary: $filterSummary,
            headers: $payload['headers'],
            widths: $payload['widths'],
            aligns: $payload['aligns'],
            rows: $pdfRows,
        );

        $filename = "boracay-lf-{$dataset}-{$timestamp}.pdf";

        return response($bytes, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.$filename.'"',
        ]);
    }

    /**
     * @return array{pdf_title: string, pdf_intro: string, headers: list<string>, widths: list<float>, aligns: list<string>, rows: list<list<string>>}
     */
    protected function buildReportsDataset(Request $request, User $user): array
    {
        $query = ItemReport::query()
            ->visibleTo($user)
            ->with(['category', 'location', 'handlingOrganization', 'custodyOrganization'])
            ->latest('id');

        if ($request->filled('type') && in_array($request->string('type')->toString(), ReportType::values(), true)) {
            $query->where('type', $request->string('type')->toString());
        }

        if ($request->filled('verification_status') && in_array($request->string('verification_status')->toString(), VerificationStatus::values(), true)) {
            $query->where('verification_status', $request->string('verification_status')->toString());
        }

        $this->listFilters->applyCategoryFilter($query, $request);
        $this->listFilters->applyDateRangeFilter($query, $request, 'occurred_date', false);

        $rows = $query->limit(2000)->get()->map(function (ItemReport $report): array {
            $location = $report->location?->name ?: ($report->location_details ?: 'Boracay Island');
            $institution = $report->custodyOrganization?->name ?? $report->handlingOrganization?->name ?? '—';

            return [
                $report->reference_no,
                strtoupper($report->type->value),
                $report->item_name,
                (string) ($report->category?->label() ?? '—'),
                (string) $location,
                $report->occurred_date?->format('Y-m-d') ?? '—',
                $report->verification_status->label(),
                ucfirst(str_replace('_', ' ', $report->item_status->value)),
                (string) $institution,
            ];
        })->all();

        return [
            'pdf_title' => 'REPORTS MASTERLIST — LOST & FOUND REGISTRY',
            'pdf_intro' => 'Official masterlist export of verified and pending Lost & Found item reports filtered by active date, category, type, and verification status criteria.',
            'headers' => ['Reference No.', 'Type', 'Item Name', 'Category', 'Location', 'Occurred', 'Verification', 'Status', 'Institution'],
            'widths' => [34, 15, 42, 32, 32, 22, 24, 24, 44],
            'aligns' => ['L', 'C', 'L', 'L', 'L', 'C', 'C', 'C', 'L'],
            'rows' => $rows,
        ];
    }

    /**
     * @return array{pdf_title: string, pdf_intro: string, headers: list<string>, widths: list<float>, aligns: list<string>, rows: list<list<string>>}
     */
    protected function buildMatchesDataset(Request $request, User $user): array
    {
        $query = ItemMatch::query()->with(['lostReport.category', 'foundReport.category'])->orderByDesc('score');

        if (! $user->isPlatformSuperAdmin()) {
            $orgId = $user->organizationId();
            $query->where(function ($builder) use ($orgId): void {
                $builder->whereHas('lostReport', fn ($q) => $q->where('handling_organization_id', $orgId))
                    ->orWhereHas('foundReport', fn ($q) => $q->where('handling_organization_id', $orgId)->orWhere('custody_organization_id', $orgId));
            });
        }

        if ($request->filled('status') && in_array($request->string('status')->toString(), MatchStatus::values(), true)) {
            $query->where('status', $request->string('status')->toString());
        }

        $this->listFilters->applyCategoryFilter($query, $request, ['lostReport', 'foundReport']);
        $this->listFilters->applyDateRangeFilter($query, $request, 'created_at', true);

        $rows = $query->limit(2000)->get()->map(function (ItemMatch $match): array {
            $pct = (int) round(((float) $match->score) * 100);

            return [
                $pct.'%',
                (string) ($match->algorithm_version ?? '—'),
                (string) ($match->lostReport?->reference_no ?? '—'),
                (string) ($match->lostReport?->item_name ?? '—'),
                (string) ($match->foundReport?->reference_no ?? '—'),
                (string) ($match->foundReport?->item_name ?? '—'),
                (string) ($match->foundReport?->category?->label() ?? $match->lostReport?->category?->label() ?? '—'),
                ucfirst($match->status->value),
                $match->created_at?->format('Y-m-d H:i') ?? '—',
            ];
        })->all();

        return [
            'pdf_title' => 'ITEM MATCHING CANDIDATES REPORT',
            'pdf_intro' => 'Automated Lost & Found match pair candidates ranked by similarity score. Final ownership must always be confirmed through human verification.',
            'headers' => ['Score', 'Engine', 'Lost Ref', 'Lost Item', 'Found Ref', 'Found Item', 'Category', 'Status', 'Matched'],
            'widths' => [16, 22, 30, 38, 30, 38, 32, 24, 30],
            'aligns' => ['C', 'L', 'L', 'L', 'L', 'L', 'L', 'C', 'C'],
            'rows' => $rows,
        ];
    }

    /**
     * @return array{pdf_title: string, pdf_intro: string, headers: list<string>, widths: list<float>, aligns: list<string>, rows: list<list<string>>}
     */
    protected function buildClaimsDataset(Request $request, User $user): array
    {
        $query = Claim::query()->with(['claimant', 'itemReport.category'])->latest('submitted_at');

        if (! $user->isPlatformSuperAdmin()) {
            $orgId = $user->organizationId();
            $query->whereHas('itemReport', fn ($q) => $q->where('handling_organization_id', $orgId)->orWhere('custody_organization_id', $orgId));
        }

        if ($request->filled('status') && in_array($request->string('status')->toString(), ClaimStatus::values(), true)) {
            $query->where('status', $request->string('status')->toString());
        }

        $this->listFilters->applyCategoryFilter($query, $request, ['itemReport']);
        $this->listFilters->applyDateRangeFilter($query, $request, 'submitted_at', true);

        $rows = $query->limit(2000)->get()->map(function (Claim $claim): array {
            return [
                $claim->reference_no,
                (string) ($claim->claimant?->name ?? '—'),
                (string) ($claim->claimant?->email ?? '—'),
                (string) ($claim->itemReport?->reference_no ?? '—'),
                (string) ($claim->itemReport?->item_name ?? '—'),
                (string) ($claim->itemReport?->category?->label() ?? '—'),
                ucwords(str_replace('_', ' ', $claim->status->value)),
                $claim->submitted_at?->format('Y-m-d H:i') ?? '—',
            ];
        })->all();

        return [
            'pdf_title' => 'OWNERSHIP CLAIMS VERIFICATION LOG',
            'pdf_intro' => 'Institutional record of submitted ownership claims with claimant identity, target found item, category, and current verification outcome.',
            'headers' => ['Claim Ref', 'Claimant', 'Email', 'Found Ref', 'Found Item', 'Category', 'Status', 'Submitted'],
            'widths' => [32, 36, 44, 30, 40, 32, 26, 29],
            'aligns' => ['L', 'L', 'L', 'L', 'L', 'L', 'C', 'C'],
            'rows' => $rows,
        ];
    }

    /**
     * @return array{pdf_title: string, pdf_intro: string, headers: list<string>, widths: list<float>, aligns: list<string>, rows: list<list<string>>}
     */
    protected function buildRecoveriesDataset(Request $request, User $user): array
    {
        $query = ItemRecovery::query()->with(['itemReport.category', 'claim', 'organization'])->latest('turnover_at');

        if (! $user->isPlatformSuperAdmin()) {
            $query->where('organization_id', $user->organizationId());
        }

        $this->listFilters->applyCategoryFilter($query, $request, ['itemReport']);
        $this->listFilters->applyDateRangeFilter($query, $request, 'turnover_at', true);

        $rows = $query->limit(2000)->get()->map(function (ItemRecovery $recovery): array {
            return [
                (string) ($recovery->itemReport?->reference_no ?? '—'),
                (string) ($recovery->itemReport?->item_name ?? '—'),
                (string) ($recovery->itemReport?->category?->label() ?? '—'),
                (string) ($recovery->claim?->reference_no ?? '—'),
                (string) $recovery->received_by_name,
                trim((string) $recovery->id_type.' (****'.(string) $recovery->id_last4.')'),
                (string) ($recovery->organization?->name ?? '—'),
                $recovery->turnover_at?->format('Y-m-d H:i') ?? '—',
                $recovery->confirmed_by !== null ? 'Confirmed' : 'Pending Confirm',
            ];
        })->all();

        return [
            'pdf_title' => 'RECOVERY & PHYSICAL TURNOVER LOG',
            'pdf_intro' => 'Official audit log of released and recovered Lost & Found items including receiving claimant verification and turnover timestamps.',
            'headers' => ['Item Ref', 'Item Name', 'Category', 'Claim Ref', 'Recipient', 'ID Presented', 'Institution', 'Turnover', 'Status'],
            'widths' => [28, 36, 28, 28, 32, 30, 34, 28, 25],
            'aligns' => ['L', 'L', 'L', 'L', 'L', 'L', 'L', 'C', 'C'],
            'rows' => $rows,
        ];
    }

    /**
     * @return array{pdf_title: string, pdf_intro: string, headers: list<string>, widths: list<float>, aligns: list<string>, rows: list<list<string>>}
     */
    protected function buildDisposalsDataset(Request $request, User $user): array
    {
        $query = ItemDisposal::query()->with(['itemReport.category', 'organization'])->latest('id');

        if (! $user->isPlatformSuperAdmin()) {
            $query->where('organization_id', $user->organizationId());
        }

        if ($request->filled('status') && in_array($request->string('status')->toString(), DisposalStatus::values(), true)) {
            $query->where('status', $request->string('status')->toString());
        }

        $this->listFilters->applyCategoryFilter($query, $request, ['itemReport']);
        $this->listFilters->applyDateRangeFilter($query, $request, 'eligible_on', false);

        $methods = DisposalService::METHODS;

        $rows = $query->limit(2000)->get()->map(function (ItemDisposal $disposal) use ($methods): array {
            return [
                (string) ($disposal->itemReport?->reference_no ?? '—'),
                (string) ($disposal->itemReport?->item_name ?? '—'),
                (string) ($disposal->itemReport?->category?->label() ?? '—'),
                (string) ($disposal->organization?->name ?? '—'),
                $disposal->eligible_on?->format('Y-m-d') ?? '—',
                (string) ($methods[$disposal->method] ?? ($disposal->method ?: '—')),
                ucfirst($disposal->status->value),
            ];
        })->all();

        return [
            'pdf_title' => 'CUSTODY DISPOSAL & RETENTION REGISTER',
            'pdf_intro' => 'Register of unclaimed found items eligible or processed for institutional disposal after completion of the custody retention period.',
            'headers' => ['Item Ref', 'Item Name', 'Category', 'Institution', 'Eligible On', 'Method', 'Status'],
            'widths' => [34, 52, 38, 52, 28, 36, 29],
            'aligns' => ['L', 'L', 'L', 'L', 'C', 'L', 'C'],
            'rows' => $rows,
        ];
    }

    /**
     * @return array{pdf_title: string, pdf_intro: string, headers: list<string>, widths: list<float>, aligns: list<string>, rows: list<list<string>>}
     */
    protected function buildAuditLogsDataset(Request $request, User $user): array
    {
        $query = AuditLog::query()->with(['user', 'organization'])->latest('created_at');

        if (! $user->isPlatformSuperAdmin()) {
            $query->where('organization_id', $user->organizationId());
        }

        if ($request->filled('action')) {
            $query->where('action', (string) $request->string('action'));
        }

        $this->listFilters->applyDateRangeFilter($query, $request, 'created_at', true);

        $rows = $query->limit(2000)->get()->map(function (AuditLog $log): array {
            $target = $log->auditable_type ? class_basename($log->auditable_type).' #'.$log->auditable_id : '—';

            return [
                $log->action,
                (string) ($log->user?->name ?? 'System'),
                (string) ($log->organization?->name ?? '—'),
                $target,
                (string) ($log->ip_address ?: '—'),
                $log->created_at?->format('Y-m-d H:i:s') ?? '—',
            ];
        })->all();

        return [
            'pdf_title' => 'IMMUTABLE SYSTEM AUDIT TRAIL',
            'pdf_intro' => 'Timestamped audit record of system verifications, match reviews, claim approvals, custody transfers, and administrative changes.',
            'headers' => ['Event Action', 'Actor', 'Institution', 'Target Record', 'IP Address', 'Timestamp'],
            'widths' => [54, 42, 54, 44, 34, 41],
            'aligns' => ['L', 'L', 'L', 'L', 'C', 'C'],
            'rows' => $rows,
        ];
    }

    /**
     * @param  list<string>  $headers
     * @param  list<list<string>>  $rows
     */
    protected function streamCsv(string $filename, array $headers, array $rows): StreamedResponse
    {
        return response()->streamDownload(function () use ($headers, $rows): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, $headers);

            foreach ($rows as $row) {
                fputcsv($handle, $row);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    protected function formatPeriodLabel(Request $request): string
    {
        $from = trim((string) $request->query('date_from', ''));
        $to = trim((string) $request->query('date_to', ''));

        if ($from === '' && $to === '') {
            return 'All Recorded Dates';
        }

        return ($from !== '' ? $from : 'Start').' to '.($to !== '' ? $to : 'Present');
    }

    protected function formatFilterSummary(Request $request): string
    {
        $parts = [];

        if ($request->filled('type')) {
            $parts[] = 'Type: '.Str::title((string) $request->query('type'));
        }
        if ($request->filled('verification_status')) {
            $parts[] = 'Verification: '.Str::title((string) $request->query('verification_status'));
        }
        if ($request->filled('status')) {
            $parts[] = 'Status: '.Str::title(str_replace('_', ' ', (string) $request->query('status')));
        }
        if ($request->filled('action')) {
            $parts[] = 'Event: '.(string) $request->query('action');
        }
        if ($request->filled('category_id')) {
            $cat = $this->listFilters->masterData->categories()->firstWhere('id', (int) $request->query('category_id'));
            if ($cat !== null) {
                $parts[] = 'Category: '.$cat->label();
            }
        }

        return $parts !== [] ? implode(' | ', $parts) : 'All Records';
    }
}
