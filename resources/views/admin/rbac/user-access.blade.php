@extends('layouts.admin')

@section('eyebrow', __('Users & Access · Spatie RBAC'))
@section('title', $user->name)

@section('breadcrumbs')
    <x-breadcrumbs :items="[
        ['label' => __('Dashboard'), 'url' => route('admin.dashboard')],
        ['label' => __('Users & Access'), 'url' => route('admin.users.index')],
        ['label' => $user->name],
    ]" />
@endsection

@section('actions')
    <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-light bg-white border text-navy">
        <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>{{ __('Back to Users') }}
    </a>
@endsection

@section('content')
    @php
        $isSuperAdmin = $user->isPlatformSuperAdmin();
        $isSystemUser = $user->isInstitutionalUser();
        $userStatus = $user->status instanceof App\Enums\UserStatus ? $user->status->value : (string) $user->status;
        $initials = collect(explode(' ', trim($user->name)))
            ->filter()
            ->take(2)
            ->map(fn (string $part): string => strtoupper(substr($part, 0, 1)))
            ->implode('');
    @endphp

    <div class="blf-panel-card p-3 mb-3">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3">
                @if ($user->avatar_url)
                    <img src="{{ $user->avatar_url }}" alt="" class="blf-avatar" style="width: 46px; height: 46px;">
                @else
                    <span class="blf-avatar" style="width: 46px; height: 46px; font-size: 1rem;" aria-hidden="true">{{ $initials ?: 'U' }}</span>
                @endif
                <div>
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <h2 class="h5 fw-bold text-navy mb-0" id="headerUserName">{{ $user->name }}</h2>
                        <x-status-badge :status="$user->status" />
                        <span id="headerAccountTypeBadge" class="badge {{ $isSystemUser ? 'bg-primary-subtle text-primary border-primary-subtle' : 'bg-light text-secondary' }} border">
                            {{ $isSystemUser ? __('System User') : __('Public Account') }}
                        </span>
                    </div>
                    <div class="small text-secondary" id="headerUserEmail">{{ $user->email }}</div>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2 small">
                <span class="badge bg-light text-navy border px-2 py-2" id="headerRolesCountBadge">
                    <i class="bi bi-shield-lock text-primary me-1" aria-hidden="true"></i>{{ count($roleIds) }} {{ __('Roles') }}
                </span>
                <span class="badge bg-light text-navy border px-2 py-2" id="headerDirectCountBadge">
                    <i class="bi bi-key text-primary me-1" aria-hidden="true"></i>{{ count($directIds) }} {{ __('Direct Permissions') }}
                </span>
            </div>
        </div>
    </div>

    <div id="userAccessErrors" class="alert alert-danger small d-none mb-3"></div>

    <ul class="nav nav-tabs mb-3" id="userAccessTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active fw-medium small" id="tab-overview-btn" data-bs-toggle="tab" data-bs-target="#tab-overview" type="button" role="tab" aria-controls="tab-overview" aria-selected="true">
                <i class="bi bi-person-vcard me-1" aria-hidden="true"></i>{{ __('Overview & Credentials') }}
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-medium small" id="tab-roles-btn" data-bs-toggle="tab" data-bs-target="#tab-roles" type="button" role="tab" aria-controls="tab-roles" aria-selected="false">
                <i class="bi bi-shield-lock me-1" aria-hidden="true"></i>{{ __('Roles') }}
                <span class="badge bg-primary-subtle text-primary ms-1" id="tabRolesCount">{{ count($roleIds) }}</span>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-medium small" id="tab-permissions-btn" data-bs-toggle="tab" data-bs-target="#tab-permissions" type="button" role="tab" aria-controls="tab-permissions" aria-selected="false">
                <i class="bi bi-key me-1" aria-hidden="true"></i>{{ __('Direct Permissions') }}
                <span class="badge bg-primary-subtle text-primary ms-1" id="tabDirectCount">{{ count($directIds) }}</span>
            </button>
        </li>
    </ul>

    <div class="tab-content" id="userAccessTabContent">
        <div class="tab-pane fade show active" id="tab-overview" role="tabpanel" aria-labelledby="tab-overview-btn">
            <div class="row g-3">
                <div class="col-lg-7">
                    <form id="userProfileForm" class="blf-panel-card p-3 h-100">
                        <h3 class="h6 fw-semibold text-navy mb-3">{{ __('Account Details & Station Assignment') }}</h3>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="profileNameInput" class="form-label small fw-medium mb-1">{{ __('Full Name') }}</label>
                                <input id="profileNameInput" type="text" value="{{ $user->name }}" class="form-control form-control-sm" required>
                            </div>
                            <div class="col-md-6">
                                <label for="profileEmailInput" class="form-label small fw-medium mb-1">{{ __('Email Address') }}</label>
                                <input id="profileEmailInput" type="email" value="{{ $user->email }}" class="form-control form-control-sm" required>
                            </div>
                            <div class="col-md-6">
                                <label for="userAccessOrgSelect" class="form-label small fw-medium mb-1">{{ __('Assigned Station / Booth') }}</label>
                                <select id="userAccessOrgSelect" name="organization_id" class="form-select form-select-sm">
                                    <option value="">{{ __('Platform-Wide / None') }}</option>
                                    @foreach ($organizations as $org)
                                        <option value="{{ $org->id }}" @selected($membership?->organization_id === $org->id)>{{ $org->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="userAccessStatusSelect" class="form-label small fw-medium mb-1">{{ __('Account Status') }}</label>
                                <select id="userAccessStatusSelect" name="status" class="form-select form-select-sm" @disabled($isSuperAdmin)>
                                    <option value="active" @selected($userStatus === 'active')>{{ __('Active') }}</option>
                                    <option value="suspended" @selected($userStatus === 'suspended')>{{ __('Suspended') }}</option>
                                </select>
                            </div>
                        </div>
                        <div class="mt-3 pt-3 border-top d-flex justify-content-end">
                            <button type="submit" id="userProfileSaveBtn" class="btn btn-sm btn-primary">
                                <i class="bi bi-check2-circle me-1" aria-hidden="true"></i>{{ __('Save Account Settings') }}
                            </button>
                        </div>
                    </form>
                </div>

                <div class="col-lg-5">
                    <div id="userCredentialsCard" class="blf-panel-card p-3 h-100">
                        <h3 class="h6 fw-semibold text-navy mb-2">
                            <i class="bi bi-key text-primary me-1" aria-hidden="true"></i>{{ __('System User Credentials') }}
                        </h3>
                        <form id="userCredentialsForm" class="{{ $isSystemUser ? '' : 'd-none' }}">
                            <p class="small text-secondary mb-3">{{ __('Set or change the login password for this institutional system user.') }}</p>
                            <div class="mb-2">
                                <label for="pageUserPassword" class="form-label small fw-medium mb-1">{{ __('New Password') }}</label>
                                <input id="pageUserPassword" type="password" class="form-control form-control-sm" minlength="8" required autocomplete="new-password">
                            </div>
                            <div class="mb-3">
                                <label for="pageUserPasswordConfirm" class="form-label small fw-medium mb-1">{{ __('Confirm Password') }}</label>
                                <input id="pageUserPasswordConfirm" type="password" class="form-control form-control-sm" minlength="8" required autocomplete="new-password">
                            </div>
                            <button type="submit" id="userCredentialsSaveBtn" class="btn btn-sm btn-outline-primary w-100">
                                {{ __('Set / Update Password') }}
                            </button>
                        </form>
                        <div id="userPublicCredentialsNotice" class="alert alert-light border small text-secondary mb-0 {{ $isSystemUser ? 'd-none' : '' }}">
                            <i class="bi bi-google text-primary me-1" aria-hidden="true"></i>
                            {{ __('Public item-tracking account (Google Sign-In only). Password credentials are restricted to institutional system users.') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="tab-roles" role="tabpanel" aria-labelledby="tab-roles-btn">
            <div class="blf-panel-card overflow-hidden">
                <div class="px-3 py-2 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2 bg-white">
                    <span class="small text-secondary">{{ __('Toggle switches to assign or remove Spatie roles immediately. Organization-scoped roles use the station chosen in Overview.') }}</span>
                </div>
                <div class="table-responsive">
                    <table id="userRolesPageTable" class="table blf-table table-hover mb-0 w-100">
                        <thead>
                            <tr>
                                <th style="width: 56px;">#</th>
                                <th>{{ __('Role / Key') }}</th>
                                <th>{{ __('Details / Description') }}</th>
                                <th style="width: 120px;">{{ __('Scope') }}</th>
                                <th class="text-end" style="width: 100px;">{{ __('Action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($roles as $rIdx => $role)
                                @php
                                    $scopeVal = $role->scope instanceof App\Enums\RoleScope ? $role->scope->value : (string) $role->scope;
                                    $permIdCsv = $role->permissions->pluck('id')->implode(',');
                                @endphp
                                <tr>
                                    <td class="text-secondary small">{{ $rIdx + 1 }}</td>
                                    <td>
                                        <div class="fw-medium text-navy">{{ $role->name }}</div>
                                        <code class="small text-primary">{{ $role->key }}</code>
                                    </td>
                                    <td>
                                        <span class="small text-secondary">{{ $role->description ?: __(':count permissions included', ['count' => $role->permissions->count()]) }}</span>
                                    </td>
                                    <td><span class="badge bg-light text-secondary border text-uppercase">{{ $scopeVal }}</span></td>
                                    <td class="text-end">
                                        <div class="form-check form-switch d-inline-flex justify-content-end m-0">
                                            <input
                                                class="form-check-input blf-perm-switch user-role-cb"
                                                type="checkbox"
                                                role="switch"
                                                value="{{ $role->id }}"
                                                data-role-perms="{{ $permIdCsv }}"
                                                aria-label="{{ $role->name }}"
                                                @checked(in_array($role->id, $roleIds, true))
                                            >
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="tab-permissions" role="tabpanel" aria-labelledby="tab-permissions-btn">
            <div class="blf-panel-card overflow-hidden">
                <div class="px-3 py-2 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2 bg-white">
                    <span class="small text-secondary">{{ __('Toggle any switch to grant or revoke user-specific direct permissions immediately.') }}</span>
                </div>
                <div class="table-responsive">
                    <table id="userDirectPermissionsPageTable" class="table blf-table table-hover mb-0 w-100">
                        <thead>
                            <tr>
                                <th style="width: 56px;">#</th>
                                <th>{{ __('Name / Code') }}</th>
                                <th>{{ __('Details / Description') }}</th>
                                <th style="width: 100px;">{{ __('Guard') }}</th>
                                <th class="text-end" style="width: 100px;">{{ __('Action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($permissions as $idx => $perm)
                                <tr>
                                    <td class="text-secondary small">{{ $idx + 1 }}</td>
                                    <td>
                                        <code class="small text-primary">{{ $perm->key }}</code>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-wrap align-items-center gap-2">
                                            <span class="fw-medium text-navy">{{ $perm->name }}</span>
                                            <span class="badge bg-light text-secondary border inherited-badge {{ in_array($perm->id, $inheritedIds, true) ? '' : 'd-none' }}" data-inherited-for="{{ $perm->id }}" style="font-size: 0.68rem;">
                                                {{ __('Via Role') }}
                                            </span>
                                        </div>
                                        <div class="text-secondary text-uppercase" style="font-size: 0.7rem;">{{ $perm->group }}</div>
                                    </td>
                                    <td><span class="small text-secondary">{{ $perm->guard_name ?: 'web' }}</span></td>
                                    <td class="text-end">
                                        <div class="form-check form-switch d-inline-flex justify-content-end m-0">
                                            <input
                                                class="form-check-input blf-perm-switch user-direct-perm-cb"
                                                type="checkbox"
                                                role="switch"
                                                value="{{ $perm->id }}"
                                                aria-label="{{ $perm->key }}"
                                                @checked(in_array($perm->id, $directIds, true))
                                            >
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@pushOnce('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const errorBox = document.getElementById('userAccessErrors');

    const profileForm = document.getElementById('userProfileForm');
    const profileName = document.getElementById('profileNameInput');
    const profileEmail = document.getElementById('profileEmailInput');
    const orgSelect = document.getElementById('userAccessOrgSelect');
    const statusSelect = document.getElementById('userAccessStatusSelect');
    const profileSaveBtn = document.getElementById('userProfileSaveBtn');

    const credForm = document.getElementById('userCredentialsForm');
    const publicNotice = document.getElementById('userPublicCredentialsNotice');
    const rolesTableEl = document.getElementById('userRolesPageTable');
    const permTableEl = document.getElementById('userDirectPermissionsPageTable');

    const tabRolesCount = document.getElementById('tabRolesCount');
    const tabDirectCount = document.getElementById('tabDirectCount');
    const headerRolesBadge = document.getElementById('headerRolesCountBadge');
    const headerDirectBadge = document.getElementById('headerDirectCountBadge');
    const headerAccountTypeBadge = document.getElementById('headerAccountTypeBadge');

    const rolesDt = window.BLFClientTable ? window.BLFClientTable(rolesTableEl, { pageLength: 10 }) : null;
    const permDt = window.BLFClientTable ? window.BLFClientTable(permTableEl, { pageLength: 10 }) : null;

    document.querySelectorAll('#userAccessTabs [data-bs-toggle="tab"]').forEach((tabBtn) => {
        tabBtn.addEventListener('shown.bs.tab', () => {
            rolesDt?.columns.adjust();
            permDt?.columns.adjust();
        });
    });

    function allRoleSwitches() {
        if (rolesDt) {
            return Array.from(rolesDt.rows().nodes()).map((tr) => tr.querySelector('.user-role-cb')).filter(Boolean);
        }
        return Array.from(document.querySelectorAll('.user-role-cb'));
    }

    function allDirectSwitches() {
        if (permDt) {
            return Array.from(permDt.rows().nodes()).map((tr) => tr.querySelector('.user-direct-perm-cb')).filter(Boolean);
        }
        return Array.from(document.querySelectorAll('.user-direct-perm-cb'));
    }

    function allInheritedBadges() {
        if (permDt) {
            return Array.from(permDt.rows().nodes()).map((tr) => tr.querySelector('.inherited-badge')).filter(Boolean);
        }
        return Array.from(document.querySelectorAll('.inherited-badge'));
    }

    function showError(payload, fallback) {
        const list = payload?.errors ? Object.values(payload.errors).flat() : [payload?.message || fallback];
        errorBox.textContent = list.join(' ');
        errorBox.classList.remove('d-none');
    }

    function syncCounters(isSystemUser) {
        const rolesCount = allRoleSwitches().filter((cb) => cb.checked).length;
        const directCount = allDirectSwitches().filter((cb) => cb.checked).length;
        tabRolesCount.textContent = String(rolesCount);
        tabDirectCount.textContent = String(directCount);
        headerRolesBadge.innerHTML = `<i class="bi bi-shield-lock text-primary me-1" aria-hidden="true"></i>${rolesCount} ${@json(__('Roles'))}`;
        headerDirectBadge.innerHTML = `<i class="bi bi-key text-primary me-1" aria-hidden="true"></i>${directCount} ${@json(__('Direct Permissions'))}`;

        if (typeof isSystemUser === 'boolean') {
            credForm?.classList.toggle('d-none', !isSystemUser);
            publicNotice?.classList.toggle('d-none', isSystemUser);
            headerAccountTypeBadge.textContent = isSystemUser ? @json(__('System User')) : @json(__('Public Account'));
            headerAccountTypeBadge.className = isSystemUser
                ? 'badge bg-primary-subtle text-primary border-primary-subtle border'
                : 'badge bg-light text-secondary border';
        }
    }

    function refreshViaRoleBadges() {
        const inherited = new Set();
        allRoleSwitches().filter((cb) => cb.checked).forEach((cb) => {
            const csv = cb.getAttribute('data-role-perms') || '';
            csv.split(',').forEach((id) => {
                if (id.trim() !== '') inherited.add(id.trim());
            });
        });

        allInheritedBadges().forEach((badge) => {
            const permId = badge.getAttribute('data-inherited-for');
            badge.classList.toggle('d-none', !inherited.has(permId));
        });
    }

    rolesTableEl?.addEventListener('change', async (event) => {
        const cb = event.target;
        if (!cb.classList.contains('user-role-cb')) {
            return;
        }

        const roleId = Number(cb.value);
        const enabled = cb.checked;
        cb.disabled = true;
        errorBox.classList.add('d-none');

        try {
            const response = await fetch(@json(route('admin.users.roles.toggle', $user)), {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrf,
                },
                body: JSON.stringify({
                    role_id: roleId,
                    enabled,
                    organization_id: orgSelect.value ? Number(orgSelect.value) : null,
                }),
            });
            const payload = await response.json();
            if (!response.ok) {
                cb.checked = !enabled;
                showError(payload, 'Unable to update role.');
                return;
            }
            refreshViaRoleBadges();
            syncCounters(payload.is_system_user);
            window.blfToast?.(payload.message || 'Role updated.', 'success');
        } catch {
            cb.checked = !enabled;
            showError(null, 'Network error while updating role.');
        } finally {
            cb.disabled = false;
        }
    });

    permTableEl?.addEventListener('change', async (event) => {
        const cb = event.target;
        if (!cb.classList.contains('user-direct-perm-cb')) {
            return;
        }

        const permissionId = Number(cb.value);
        const enabled = cb.checked;
        cb.disabled = true;
        errorBox.classList.add('d-none');

        try {
            const response = await fetch(@json(route('admin.users.permissions.toggle', $user)), {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrf,
                },
                body: JSON.stringify({ permission_id: permissionId, enabled }),
            });
            const payload = await response.json();
            if (!response.ok) {
                cb.checked = !enabled;
                showError(payload, 'Unable to update direct permission.');
                return;
            }
            syncCounters();
            window.blfToast?.(payload.message || 'Direct permission updated.', 'success');
        } catch {
            cb.checked = !enabled;
            showError(null, 'Network error while updating direct permission.');
        } finally {
            cb.disabled = false;
        }
    });

    profileForm?.addEventListener('submit', async (event) => {
        event.preventDefault();
        errorBox.classList.add('d-none');
        profileSaveBtn.disabled = true;

        try {
            const response = await fetch(@json(route('admin.users.update', $user)), {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrf,
                },
                body: JSON.stringify({
                    name: profileName.value,
                    email: profileEmail.value,
                    organization_id: orgSelect.value ? Number(orgSelect.value) : null,
                    status: statusSelect.value,
                }),
            });
            const payload = await response.json();
            if (!response.ok) {
                showError(payload, 'Unable to update account settings.');
                return;
            }
            document.getElementById('headerUserName').textContent = profileName.value;
            document.getElementById('headerUserEmail').textContent = profileEmail.value;
            window.blfToast?.(payload.message || 'Account updated.', 'success');
        } catch {
            showError(null, 'Network error while saving account settings.');
        } finally {
            profileSaveBtn.disabled = false;
        }
    });

    credForm?.addEventListener('submit', async (event) => {
        event.preventDefault();
        errorBox.classList.add('d-none');
        const btn = document.getElementById('userCredentialsSaveBtn');
        const pwd = document.getElementById('pageUserPassword');
        const confirmPwd = document.getElementById('pageUserPasswordConfirm');
        btn.disabled = true;

        try {
            const response = await fetch(@json(route('admin.users.password', $user)), {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrf,
                },
                body: JSON.stringify({
                    password: pwd.value,
                    password_confirmation: confirmPwd.value,
                }),
            });
            const payload = await response.json();
            if (!response.ok) {
                showError(payload, 'Unable to update password.');
                return;
            }
            credForm.reset();
            window.blfToast?.(payload.message || 'Password updated.', 'success');
        } catch {
            showError(null, 'Network error while updating password.');
        } finally {
            btn.disabled = false;
        }
    });
});
</script>
@endPushOnce
