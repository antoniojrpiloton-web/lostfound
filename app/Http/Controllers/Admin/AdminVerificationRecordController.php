<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VerificationAttempt;
use App\Services\MasterData\AdminListFilterService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminVerificationRecordController extends Controller
{
    public function __construct(public AdminListFilterService $listFilters) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        $status = $request->query('status');
        $search = trim((string) $request->query('q', ''));

        $query = VerificationAttempt::query()
            ->with(['claim', 'itemReport', 'claimant', 'verifier'])
            ->latest('attempted_at');

        if (! $user->isPlatformSuperAdmin()) {
            $orgId = $user->organizationId();
            $query->whereHas('itemReport', function ($q) use ($orgId): void {
                $q->where('custody_organization_id', $orgId)
                    ->orWhere('handling_organization_id', $orgId);
            });
        }

        if (is_string($status) && $status !== '') {
            $query->where('status', $status);
        }

        $this->listFilters->applyCategoryFilter($query, $request, ['itemReport']);
        $this->listFilters->applyDateRangeFilter($query, $request, 'attempted_at', true);

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->whereHas('claim', fn ($c) => $c->where('reference_no', 'like', "%{$search}%"))
                    ->orWhereHas('itemReport', fn ($r) => $r->where('reference_no', 'like', "%{$search}%")->orWhere('item_name', 'like', "%{$search}%"))
                    ->orWhereHas('claimant', fn ($u) => $u->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"));
            });
        }

        $attempts = $query->paginate(20)->withQueryString();

        $stats = [
            'total' => VerificationAttempt::query()->count(),
            'approved' => VerificationAttempt::query()->where('action', 'approved')->count(),
            'rejected' => VerificationAttempt::query()->where('action', 'rejected')->count(),
            'info_requested' => VerificationAttempt::query()->where('action', 'info_requested')->count(),
        ];

        return view('admin.verifications.records', compact('attempts', 'stats', 'status', 'search'));
    }
}
