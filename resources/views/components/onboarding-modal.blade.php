@props(['portal' => 'public'])

@php
    $isAdminPortal = $portal === 'admin';
    $user = auth()->user();

    if ($isAdminPortal) {
        $steps = [
            [
                'badge' => __('Dashboard'),
                'icon' => 'bi-house-door',
                'selectors' => '[data-tour-target="admin-dashboard"]',
                'strict' => false,
                'title' => __('Home & Summary'),
                'summary' => __('See how many lost items, found items, claims, and matches need your attention today.'),
                'ctaLabel' => __('Go to Dashboard'),
                'ctaUrl' => route('admin.dashboard'),
            ],
            [
                'badge' => __('Add Lost'),
                'icon' => 'bi-megaphone',
                'selectors' => '[data-tour-target="admin-register-lost"]',
                'strict' => true,
                'title' => __('Add Walk-In Lost Item'),
                'summary' => __('Use this when an owner reports a lost item in person at the desk. Check their Valid ID before saving.'),
                'ctaLabel' => $user?->hasPermission('report.encode_on_behalf') ? __('Add Lost Item') : null,
                'ctaUrl' => $user?->hasPermission('report.encode_on_behalf') ? route('admin.lost.create') : null,
            ],
            [
                'badge' => __('Add Found'),
                'icon' => 'bi-plus-lg',
                'selectors' => '[data-tour-target="admin-register-found"]',
                'strict' => true,
                'title' => __('Add Walk-In Found Item'),
                'summary' => __('Use this when someone turns in a found item in person. Check their Valid ID first before recording custody.'),
                'ctaLabel' => $user?->hasPermission('report.encode_on_behalf') ? __('Add Found Item') : null,
                'ctaUrl' => $user?->hasPermission('report.encode_on_behalf') ? route('admin.found.create') : null,
            ],
            [
                'badge' => __('Reports'),
                'icon' => 'bi-clipboard-check',
                'selectors' => '[data-tour-target="admin-reports"]',
                'strict' => true,
                'title' => __('All Lost & Found Reports'),
                'summary' => __('Approve reports, check photos, move booth items to the station, call or text the owner, or download CSV/PDF.'),
                'ctaLabel' => $user?->hasPermission('report.view_org') ? __('Open Reports') : null,
                'ctaUrl' => $user?->hasPermission('report.view_org') ? route('admin.reports.index') : null,
            ],
            [
                'badge' => __('Matches'),
                'icon' => 'bi-cpu',
                'selectors' => '[data-tour-target="admin-matches"]',
                'strict' => true,
                'title' => __('Matched Items'),
                'summary' => __('See Lost and Found items that look similar. Compare their photos side-by-side and call or text the owner right away.'),
                'ctaLabel' => $user?->hasPermission('match.view') ? __('Open Matches') : null,
                'ctaUrl' => $user?->hasPermission('match.view') ? route('admin.matches.index') : null,
            ],
            [
                'badge' => __('Claims'),
                'icon' => 'bi-patch-check',
                'selectors' => '[data-tour-target="admin-claims"]',
                'strict' => true,
                'title' => __('Owner Claims'),
                'summary' => __('Check the owner\'s proof and photos, call or text their number if needed, then approve or reject the claim.'),
                'ctaLabel' => $user?->hasPermission('claim.view_org') ? __('Open Claims') : null,
                'ctaUrl' => $user?->hasPermission('claim.view_org') ? route('admin.claims.index') : null,
            ],
            [
                'badge' => __('Valid IDs'),
                'icon' => 'bi-person-badge',
                'selectors' => '[data-tour-target="admin-user-verifications"]',
                'strict' => true,
                'title' => __('Check User IDs'),
                'summary' => __('Check and approve a citizen\'s Valid ID here so they can submit ownership claims safely.'),
                'ctaLabel' => $user?->hasPermission('claim.view_org') ? __('Check IDs') : null,
                'ctaUrl' => $user?->hasPermission('claim.view_org') ? route('admin.user_verifications.index') : null,
            ],
            [
                'badge' => __('Check Logs'),
                'icon' => 'bi-journal-check',
                'selectors' => '[data-tour-target="admin-verification-logs"]',
                'strict' => true,
                'title' => __('Verification Logs'),
                'summary' => __('Review past claim check attempts, checklist scores, and staff verification notes.'),
                'ctaLabel' => $user?->hasPermission('claim.view_org') ? __('Open Logs') : null,
                'ctaUrl' => $user?->hasPermission('claim.view_org') ? route('admin.verification_records.index') : null,
            ],
            [
                'badge' => __('Recoveries'),
                'icon' => 'bi-bag-check',
                'selectors' => '[data-tour-target="admin-recoveries"]',
                'strict' => true,
                'title' => __('Return Item & Receipt'),
                'summary' => __('Record the receiver\'s ID when handing over the item, mark it as returned, and print the receipt.'),
                'ctaLabel' => $user?->hasPermission('recovery.record') ? __('Open Recoveries') : null,
                'ctaUrl' => $user?->hasPermission('recovery.record') ? route('admin.recoveries.index') : null,
            ],
            [
                'badge' => __('Disposals'),
                'icon' => 'bi-archive',
                'selectors' => '[data-tour-target="admin-disposals"]',
                'strict' => true,
                'title' => __('Old Unclaimed Items'),
                'summary' => __('Manage old unclaimed items for disposal. Owners can still claim them until marked as disposed.'),
                'ctaLabel' => $user?->hasPermission('disposal.view') ? __('Open Disposals') : null,
                'ctaUrl' => $user?->hasPermission('disposal.view') ? route('admin.disposals.index') : null,
            ],
            [
                'badge' => __('Analytics'),
                'icon' => 'bi-bar-chart-line',
                'selectors' => '[data-tour-target="admin-analytics"]',
                'strict' => true,
                'title' => __('Charts & Reports'),
                'summary' => __('Filter counts by date, station, or category and export CSV or PDF reports.'),
                'ctaLabel' => $user?->hasPermission('analytics.view') ? __('Open Analytics') : null,
                'ctaUrl' => $user?->hasPermission('analytics.view') ? route('admin.analytics.index') : null,
            ],
            [
                'badge' => __('Users & Stations'),
                'icon' => 'bi-people',
                'selectors' => '[data-tour-target="admin-users-menu"]',
                'strict' => true,
                'title' => __('Stations, Staff & Access'),
                'summary' => __('Open this menu to manage police stations, booths, staff accounts, roles, permissions, and invites.'),
                'ctaLabel' => null,
                'ctaUrl' => null,
            ],
            [
                'badge' => __('Master Data'),
                'icon' => 'bi-database',
                'selectors' => '[data-tour-target="admin-master-data"]',
                'strict' => true,
                'title' => __('Categories & Places'),
                'summary' => __('Add or update item categories and Boracay landmarks used in forms and filters.'),
                'ctaLabel' => null,
                'ctaUrl' => null,
            ],
            [
                'badge' => __('System'),
                'icon' => 'bi-gear',
                'selectors' => '[data-tour-target="admin-system"]',
                'strict' => true,
                'title' => __('Settings, Audit Logs & Backups'),
                'summary' => __('Open this menu to change app settings, view activity logs, and check system health or backups.'),
                'ctaLabel' => null,
                'ctaUrl' => null,
            ],
            [
                'badge' => __('Search'),
                'icon' => 'bi-search',
                'selectors' => '.blf-topbar [data-open-smart-search="text"]',
                'strict' => true,
                'title' => __('Quick Search (Ctrl+K)'),
                'summary' => __('Click here or press Ctrl+K anytime to quickly search reports by item name or code.'),
                'ctaLabel' => null,
                'ctaUrl' => null,
            ],
            [
                'badge' => __('Photo Search'),
                'icon' => 'bi-camera',
                'selectors' => '.blf-topbar [data-open-smart-search="photo"]',
                'strict' => true,
                'title' => __('Search by Photo'),
                'summary' => __('Upload a photo here to find visually similar Lost or Found items right away.'),
                'ctaLabel' => null,
                'ctaUrl' => null,
            ],
            [
                'badge' => __('Language'),
                'icon' => 'bi-translate',
                'selectors' => '[data-tour-target="admin-lang"]',
                'strict' => true,
                'title' => __('Change Language'),
                'summary' => __('Switch the dashboard language here anytime.'),
                'ctaLabel' => null,
                'ctaUrl' => null,
            ],
            [
                'badge' => __('Alerts'),
                'icon' => 'bi-bell',
                'selectors' => '[data-tour-target="admin-notifications"]',
                'strict' => true,
                'title' => __('Notifications'),
                'summary' => __('See new report, claim, and verification updates here.'),
                'ctaLabel' => null,
                'ctaUrl' => null,
            ],
            [
                'badge' => __('Public Site'),
                'icon' => 'bi-box-arrow-up-right',
                'selectors' => '[data-tour-target="admin-public-portal"]',
                'strict' => true,
                'title' => __('Open Public Website'),
                'summary' => __('Switch back to the public Lost & Found portal anytime.'),
                'ctaLabel' => __('Visit Public Site'),
                'ctaUrl' => route('home'),
            ],
            [
                'badge' => __('Guide'),
                'icon' => 'bi-compass',
                'selectors' => '[data-open-onboarding="admin"]',
                'strict' => false,
                'title' => __('View Guide Anytime'),
                'summary' => __('Click this Guide button anytime you want to see these steps again.'),
                'ctaLabel' => null,
                'ctaUrl' => null,
            ],
        ];
        $tourTitle = __('Staff & Admin Quick Onboarding Guide');
    } else {
        $steps = [
            [
                'badge' => __('Home'),
                'icon' => 'bi-house-door',
                'selectors' => '[data-tour-target="public-home"]',
                'strict' => false,
                'title' => __('Main Page'),
                'summary' => __('Come back here anytime to search for lost or found items.'),
                'ctaLabel' => __('Go to Home'),
                'ctaUrl' => route('home'),
            ],
            [
                'badge' => __('Word Search'),
                'icon' => 'bi-search',
                'selectors' => '#homeTabText',
                'strict' => true,
                'title' => __('Search by Word'),
                'summary' => __('Type the item name, color, or place to look for matching Lost or Found items.'),
                'ctaLabel' => null,
                'ctaUrl' => null,
            ],
            [
                'badge' => __('Photo Search'),
                'icon' => 'bi-camera',
                'selectors' => '#homeTabPhoto',
                'strict' => true,
                'title' => __('Search by Photo'),
                'summary' => __('Upload a clear photo of the item to find items that look similar right away.'),
                'ctaLabel' => null,
                'ctaUrl' => null,
            ],
            [
                'badge' => __('Browse'),
                'icon' => 'bi-grid',
                'selectors' => '[data-tour-target="public-browse"]',
                'strict' => false,
                'title' => __('See All Active Items'),
                'summary' => __('Browse Lost and Found items by category, place, or date. Click Claim if you find your item.'),
                'ctaLabel' => __('Open Browse'),
                'ctaUrl' => route('public.items.index'),
            ],
            [
                'badge' => __('Report Lost'),
                'icon' => 'bi-megaphone',
                'selectors' => '[data-tour-target="public-report-lost"]',
                'strict' => false,
                'title' => __('Post a Lost Item'),
                'summary' => __('Can\'t see your item yet? Fill out a Lost report and add your mobile number so the police can call or text you.'),
                'ctaLabel' => __('Report Lost'),
                'ctaUrl' => route('reports.lost.create'),
            ],
            [
                'badge' => __('Report Found'),
                'icon' => 'bi-box-seam',
                'selectors' => '[data-tour-target="public-report-found"]',
                'strict' => false,
                'title' => __('Post a Found Item'),
                'summary' => __('Found something? Take 1 clear photo, share where you found it, and wait for police return instructions.'),
                'ctaLabel' => __('Report Found'),
                'ctaUrl' => route('reports.found.create'),
            ],
            [
                'badge' => __('Quick Search'),
                'icon' => 'bi-search',
                'selectors' => '[data-open-smart-search="text"], [data-open-smart-search="photo"]',
                'strict' => true,
                'title' => __('Quick Search (Ctrl+K)'),
                'summary' => __('Click here or press Ctrl+K on any page to search quickly by word or photo.'),
                'ctaLabel' => null,
                'ctaUrl' => null,
            ],
            [
                'badge' => __('Language'),
                'icon' => 'bi-translate',
                'selectors' => '[data-tour-target="public-lang"]',
                'strict' => true,
                'title' => __('Change Language'),
                'summary' => __('Switch languages here anytime while using the site.'),
                'ctaLabel' => null,
                'ctaUrl' => null,
            ],
            [
                'badge' => __('Alerts'),
                'icon' => 'bi-bell',
                'selectors' => '[data-tour-target="public-notifications"]',
                'strict' => true,
                'title' => __('Notifications'),
                'summary' => __('Watch the bell icon for updates when your report is verified or your claim is approved.'),
                'ctaLabel' => __('All Notifications'),
                'ctaUrl' => route('notifications.index'),
            ],
            [
                'badge' => __('Admin'),
                'icon' => 'bi-speedometer2',
                'selectors' => '[data-tour-target="public-admin-btn"]',
                'strict' => true,
                'title' => __('Open Staff Workspace'),
                'summary' => __('Staff and admins can click here to switch to the Admin Dashboard.'),
                'ctaLabel' => $user?->isInstitutionalUser() ? __('Open Admin') : null,
                'ctaUrl' => $user?->isInstitutionalUser() ? route('admin.dashboard') : null,
            ],
            [
                'badge' => __('Your Account'),
                'icon' => 'bi-person-badge',
                'selectors' => '[data-tour-target="public-user-menu"], [data-tour-target="public-login"]',
                'strict' => false,
                'title' => $user ? __('My Reports, Claims & Valid ID') : __('Sign In with Google'),
                'summary' => $user
                    ? __('Open your profile menu to upload your Valid ID, track My Reports, or check My Claims.')
                    : __('Sign in with Google so you can submit reports, verify your Valid ID, and claim items.'),
                'ctaLabel' => $user ? __('Verify My ID') : __('Sign In'),
                'ctaUrl' => $user ? route('verification.show') : route('login'),
            ],
            [
                'badge' => __('Help'),
                'icon' => 'bi-question-circle',
                'selectors' => '[data-tour-target="public-help"]',
                'strict' => true,
                'title' => __('Help & FAQ'),
                'summary' => __('Read quick answers about reporting, claiming, and picking up recovered items.'),
                'ctaLabel' => __('Open Help'),
                'ctaUrl' => route('public.help'),
            ],
            [
                'badge' => __('Guide'),
                'icon' => 'bi-compass',
                'selectors' => '[data-open-onboarding="public"]',
                'strict' => false,
                'title' => __('View Guide Anytime'),
                'summary' => __('Click this Guide button anytime to replay these tour steps again.'),
                'ctaLabel' => null,
                'ctaUrl' => null,
            ],
        ];
        $tourTitle = __('Welcome to Boracay Lost & Found');
    }
@endphp

<div
    id="blfOnboardingModal"
    class="d-none"
    role="dialog"
    aria-modal="true"
    aria-labelledby="blfOnboardingTitle"
    data-onboarding-portal="{{ $portal }}"
    data-onboarding-total="{{ count($steps) }}"
>
    <div id="blfTourBackdrop" class="blf-tour-backdrop"></div>
    <div id="blfTourSpotlight" class="blf-tour-spotlight d-none" aria-hidden="true"></div>

    <div id="blfTourPopover" class="blf-tour-popover">
        <div class="px-3 py-2 border-bottom bg-light d-flex align-items-center justify-content-between gap-2">
            <div class="d-flex align-items-center gap-2 min-w-0">
                <i class="bi bi-compass text-primary" aria-hidden="true"></i>
                <span class="small fw-bold text-navy text-truncate" id="blfOnboardingTitle">{{ $tourTitle }}</span>
            </div>
            <button type="button" class="btn-close btn-sm" style="font-size: 0.72rem;" data-onboarding-close aria-label="{{ __('Close') }}"></button>
        </div>

        <div class="p-3">
            @foreach ($steps as $idx => $step)
                <div
                    class="{{ $idx === 0 ? '' : 'd-none' }}"
                    data-onboarding-pane="{{ $idx }}"
                    data-tour-selectors="{{ $step['selectors'] }}"
                    data-tour-strict="{{ $step['strict'] ? '1' : '0' }}"
                >
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle" style="font-size: 0.68rem;">
                            <i class="bi {{ $step['icon'] }} me-1" aria-hidden="true"></i>{{ $step['badge'] }}
                        </span>
                        <span class="small text-secondary fw-medium" style="font-size: 0.74rem;" data-onboarding-counter>
                            {{ __('Step :current / :total', ['current' => $idx + 1, 'total' => count($steps)]) }}
                        </span>
                    </div>

                    <h3 class="h6 fw-bold text-navy mb-1">{{ $step['title'] }}</h3>
                    <p class="small text-secondary mb-2" style="line-height: 1.45;">{{ $step['summary'] }}</p>

                    @if (! empty($step['ctaUrl']) && ! empty($step['ctaLabel']))
                        <div class="mb-1">
                            <a href="{{ $step['ctaUrl'] }}" class="small fw-semibold text-decoration-none">
                                {{ $step['ctaLabel'] }} <i class="bi bi-arrow-right" aria-hidden="true"></i>
                            </a>
                        </div>
                    @endif
                </div>
            @endforeach

            <div class="d-flex flex-wrap align-items-center justify-content-center gap-1 pt-2 mt-2 border-top">
                @foreach ($steps as $idx => $step)
                    <button
                        type="button"
                        class="blf-tour-dot {{ $idx === 0 ? 'is-active' : '' }}"
                        data-onboarding-tab="{{ $idx }}"
                        aria-label="{{ __('Go to step :n', ['n' => $idx + 1]) }}"
                    ></button>
                @endforeach
            </div>
        </div>

        <div class="px-3 py-2 border-top bg-light d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div class="form-check m-0">
                <input class="form-check-input" type="checkbox" id="blfOnboardingDontShow">
                <label class="form-check-label text-secondary" style="font-size: 0.74rem;" for="blfOnboardingDontShow">
                    {{ __('Do not show again') }}
                </label>
            </div>

            <div class="d-flex align-items-center gap-1">
                <button type="button" class="btn btn-sm btn-link text-secondary text-decoration-none px-2 py-1" style="font-size: 0.76rem;" data-onboarding-close>
                    {{ __('Skip') }}
                </button>
                <button type="button" class="btn btn-sm btn-outline-secondary py-1 px-2 d-none" style="font-size: 0.76rem;" data-onboarding-prev>
                    {{ __('Back') }}
                </button>
                <button type="button" class="btn btn-sm btn-primary py-1 px-3" style="font-size: 0.76rem;" data-onboarding-next>
                    {{ __('Next') }} <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
                </button>
                <button type="button" class="btn btn-sm btn-success py-1 px-3 d-none" style="font-size: 0.76rem;" data-onboarding-finish>
                    {{ __('Done') }}
                </button>
            </div>
        </div>
    </div>
</div>
