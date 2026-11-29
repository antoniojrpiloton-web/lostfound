@extends('layouts.admin')

@section('eyebrow', __('Roles Management · Spatie RBAC'))
@section('title', __('Role Permissions'))

@section('breadcrumbs')
    <x-breadcrumbs :items="[
        ['label' => __('Dashboard'), 'url' => route('admin.dashboard')],
        ['label' => __('Roles'), 'url' => route('admin.roles.index')],
        ['label' => $role->name],
    ]" />
@endsection

@section('actions')
    <a href="{{ route('admin.roles.index') }}" class="btn btn-sm btn-light bg-white border text-navy">
        <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>{{ __('Back to Roles') }}
    </a>
@endsection

@section('content')
    @php
        $scopeVal = $role->scope instanceof App\Enums\RoleScope ? $role->scope->value : (string) $role->scope;
    @endphp

    <div class="blf-panel-card p-3 mb-3">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                    <h2 class="h5 fw-bold text-navy mb-0">{{ $role->name }}</h2>
                    <code class="px-2 py-1 rounded bg-light border small text-primary">{{ $role->key }}</code>
                    <span class="badge bg-light text-secondary border text-uppercase">{{ $scopeVal }}</span>
                </div>
                <div class="small text-secondary">{{ $role->description ?: __('Toggle permissions below to grant or revoke access for this role immediately.') }}</div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <span id="rolePermAssignedCount" class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-2">
                    {{ count($assignedIds) }} / {{ $permissions->count() }} {{ __('enabled') }}
                </span>
                <button type="button" id="rolePermEnableAllBtn" class="btn btn-sm btn-outline-primary">{{ __('Enable All') }}</button>
                <button type="button" id="rolePermDisableAllBtn" class="btn btn-sm btn-outline-secondary">{{ __('Disable All') }}</button>
            </div>
        </div>
    </div>

    <div id="rolePermErrorBanner" class="alert alert-danger small d-none mb-3"></div>

    <div class="blf-panel-card overflow-hidden">
        <div class="table-responsive">
            <table id="rolePermissionsPageTable" class="table blf-table table-hover mb-0 w-100">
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
                                <div class="fw-medium text-navy">{{ $perm->name }}</div>
                                <div class="text-secondary text-uppercase" style="font-size: 0.7rem;">{{ $perm->group }}</div>
                            </td>
                            <td><span class="small text-secondary">{{ $perm->guard_name ?: 'web' }}</span></td>
                            <td class="text-end">
                                <div class="form-check form-switch d-inline-flex justify-content-end m-0">
                                    <input
                                        class="form-check-input blf-perm-switch role-perm-toggle-cb"
                                        type="checkbox"
                                        role="switch"
                                        value="{{ $perm->id }}"
                                        aria-label="{{ $perm->key }}"
                                        @checked(in_array($perm->id, $assignedIds, true))
                                    >
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

@pushOnce('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const tableEl = document.getElementById('rolePermissionsPageTable');
    const countBadge = document.getElementById('rolePermAssignedCount');
    const errorBanner = document.getElementById('rolePermErrorBanner');
    const dt = window.BLFClientTable ? window.BLFClientTable(tableEl, { pageLength: 10 }) : null;

    function allSwitches() {
        if (dt) {
            return Array.from(dt.rows().nodes()).map((tr) => tr.querySelector('.role-perm-toggle-cb')).filter(Boolean);
        }
        return Array.from(document.querySelectorAll('.role-perm-toggle-cb'));
    }

    function updateBadge() {
        const boxes = allSwitches();
        const enabledCount = boxes.filter((cb) => cb.checked).length;
        countBadge.textContent = `${enabledCount} / ${boxes.length} ${@json(__('enabled'))}`;
    }

    tableEl?.addEventListener('change', async (event) => {
        const cb = event.target;
        if (!cb.classList.contains('role-perm-toggle-cb')) {
            return;
        }

        const permissionId = Number(cb.value);
        const enabled = cb.checked;
        cb.disabled = true;
        errorBanner.classList.add('d-none');

        try {
            const response = await fetch(@json(route('admin.roles.permissions.toggle', $role)), {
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
                errorBanner.textContent = payload?.message || 'Unable to update permission.';
                errorBanner.classList.remove('d-none');
                return;
            }
            updateBadge();
            window.blfToast?.(payload.message || 'Permission updated.', 'success');
        } catch {
            cb.checked = !enabled;
            errorBanner.textContent = 'Network error while updating permission.';
            errorBanner.classList.remove('d-none');
        } finally {
            cb.disabled = false;
        }
    });

    async function syncAll(enableAll) {
        const boxes = allSwitches();
        boxes.forEach((cb) => {
            cb.checked = enableAll;
            cb.disabled = true;
        });
        errorBanner.classList.add('d-none');

        const permissionIds = enableAll ? boxes.map((cb) => Number(cb.value)) : [];
        try {
            const response = await fetch(@json(route('admin.roles.permissions.sync', $role)), {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrf,
                },
                body: JSON.stringify({ permissions: permissionIds }),
            });
            const payload = await response.json();
            if (!response.ok) {
                errorBanner.textContent = payload?.message || 'Unable to update permissions.';
                errorBanner.classList.remove('d-none');
                return;
            }
            updateBadge();
            window.blfToast?.(payload.message || 'Permissions updated.', 'success');
        } finally {
            boxes.forEach((cb) => { cb.disabled = false; });
        }
    }

    document.getElementById('rolePermEnableAllBtn')?.addEventListener('click', () => syncAll(true));
    document.getElementById('rolePermDisableAllBtn')?.addEventListener('click', () => syncAll(false));
});
</script>
@endPushOnce
