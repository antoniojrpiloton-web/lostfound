@extends('layouts.admin')

@section('eyebrow', __('Users & Stations · Spatie RBAC'))
@section('title', __('Permissions Management'))

@section('breadcrumbs')
    <x-breadcrumbs :items="[['label' => __('Dashboard'), 'url' => route('admin.dashboard')], ['label' => __('Permissions')]]" />
@endsection

@section('actions')
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.roles.index') }}" class="btn btn-sm btn-light bg-white border text-navy">
            <i class="bi bi-shield-lock me-1" aria-hidden="true"></i>{{ __('Roles') }}
        </a>
        <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-light bg-white border text-navy">
            <i class="bi bi-person-gear me-1" aria-hidden="true"></i>{{ __('Users & Access') }}
        </a>
        <button type="button" id="btnNewPermission" class="btn btn-sm btn-primary">
            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>{{ __('New Permission') }}
        </button>
    </div>
@endsection

@section('content')
    <div class="row g-3 mb-3">
        <div class="col-4">
            <div class="blf-panel-card p-3">
                <div class="small text-secondary">{{ __('Total Permissions') }}</div>
                <div class="fs-4 fw-bold text-navy">{{ $stats['total_permissions'] }}</div>
            </div>
        </div>
        <div class="col-4">
            <div class="blf-panel-card p-3">
                <div class="small text-secondary">{{ __('Permission Groups') }}</div>
                <div class="fs-4 fw-bold text-primary">{{ $stats['total_groups'] }}</div>
            </div>
        </div>
        <div class="col-4">
            <div class="blf-panel-card p-3">
                <div class="small text-secondary">{{ __('Direct User Grants') }}</div>
                <div class="fs-4 fw-bold text-navy">{{ $stats['direct_assignments'] }}</div>
            </div>
        </div>
    </div>

    <div class="blf-panel-card overflow-hidden">
        <div class="p-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2 bg-white">
            <form id="permissionsFilterForm" class="d-flex flex-wrap align-items-center gap-2">
                <select name="group" class="form-select form-select-sm" style="width: 210px;">
                    <option value="">{{ __('All Groups') }}</option>
                    @foreach ($groups as $grp)
                        <option value="{{ $grp }}">{{ strtoupper($grp) }}</option>
                    @endforeach
                </select>
            </form>
            <span class="small text-secondary">{{ __('Manage Spatie permission keys and labels across modules.') }}</span>
        </div>

        <div class="table-responsive">
            <table
                id="permissionsDataTable"
                class="table blf-table table-hover mb-0 w-100"
                data-datatable-url="{{ route('admin.datatables.permissions') }}"
                data-datatable-filter="#permissionsFilterForm"
                data-datatable-total="{{ $permissions->total() }}"
                data-datatable-order-col="2"
                data-datatable-order-dir="asc"
            >
                <thead>
                    <tr>
                        <th>{{ __('Actions') }}</th>
                        <th>{{ __('Permission') }}</th>
                        <th>{{ __('Group') }}</th>
                        <th>{{ __('Assigned Roles') }}</th>
                        <th>{{ __('Direct Users') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($permissions as $permission)
                        @php $isCore = in_array($permission->key, App\Http\Controllers\Admin\PermissionController::CORE_PERMISSION_KEYS, true); @endphp
                        <tr>
                            <td class="text-nowrap">
                                <div class="btn-group btn-group-sm">
                                    <button type="button" class="btn btn-outline-secondary" data-perm-edit="{{ $permission->id }}">
                                        <i class="bi bi-pencil me-1" aria-hidden="true"></i>{{ __('Edit') }}
                                    </button>
                                    @if (! $isCore)
                                        <button type="button" class="btn btn-outline-danger" data-perm-delete="{{ $permission->id }}" data-perm-key="{{ $permission->key }}">
                                            <i class="bi bi-trash" aria-hidden="true"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="fw-medium text-navy">{{ $permission->name }}</div>
                                <code class="small text-primary">{{ $permission->key }}</code>
                            </td>
                            <td><span class="badge bg-light text-secondary border text-uppercase">{{ $permission->group }}</span></td>
                            <td>
                                @forelse ($permission->roles->take(4) as $r)
                                    <span class="badge bg-light text-navy border fw-normal">{{ $r->name }}</span>
                                @empty
                                    <span class="small text-secondary">—</span>
                                @endforelse
                            </td>
                            <td><span class="badge bg-light text-navy border">{{ $permission->users()->count() }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="permissionFormModal" tabindex="-1" aria-labelledby="permissionFormModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form id="permissionForm" class="modal-content">
                <div class="modal-header py-2 px-3">
                    <h2 class="modal-title h6 text-navy mb-0" id="permissionFormModalLabel">{{ __('Create Permission') }}</h2>
                    <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
                </div>
                <div class="modal-body p-3">
                    <div id="permFormErrors" class="alert alert-danger small d-none py-2 mb-3"></div>
                    <input type="hidden" id="permFormId" value="">

                    <div class="mb-3">
                        <label for="permKeyInput" class="form-label small fw-medium">{{ __('Permission Key') }}</label>
                        <input id="permKeyInput" name="key" type="text" class="form-control form-control-sm font-monospace" placeholder="e.g. report.export_special" required>
                        <div class="form-text">{{ __('Format: module.action (lowercase letters, dots, underscores).') }}</div>
                    </div>
                    <div class="mb-3">
                        <label for="permNameInput" class="form-label small fw-medium">{{ __('Display Name') }}</label>
                        <input id="permNameInput" name="name" type="text" class="form-control form-control-sm" placeholder="{{ __('e.g. Export Special Reports') }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="permGroupInput" class="form-label small fw-medium">{{ __('Module Group') }}</label>
                        <input id="permGroupInput" name="group" list="permGroupList" type="text" class="form-control form-control-sm" placeholder="reports" required>
                        <datalist id="permGroupList">
                            @foreach ($groups as $grp)
                                <option value="{{ $grp }}"></option>
                            @endforeach
                        </datalist>
                    </div>
                    <div class="mb-0">
                        <label for="permDescriptionInput" class="form-label small fw-medium">{{ __('Description') }}</label>
                        <textarea id="permDescriptionInput" name="description" rows="2" class="form-control form-control-sm" placeholder="{{ __('Optional notes about this permission...') }}"></textarea>
                    </div>
                </div>
                <div class="modal-footer py-2 px-3">
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="submit" id="permFormSubmitBtn" class="btn btn-sm btn-primary">{{ __('Save Permission') }}</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="permissionDeleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-sm modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header py-2 px-3">
                    <h2 class="modal-title h6 text-danger mb-0">{{ __('Delete Permission') }}</h2>
                    <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
                </div>
                <div class="modal-body p-3 small">
                    <p class="mb-0">{{ __('Delete permission') }} <code id="permDeleteKey"></code>?</p>
                </div>
                <div class="modal-footer py-2 px-3">
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="button" id="permDeleteConfirmBtn" class="btn btn-sm btn-danger">{{ __('Delete') }}</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@pushOnce('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const tableEl = document.getElementById('permissionsDataTable');
    const modalEl = document.getElementById('permissionFormModal');
    const delModalEl = document.getElementById('permissionDeleteModal');

    const modal = window.bootstrap.Modal.getOrCreateInstance(modalEl);
    const delModal = window.bootstrap.Modal.getOrCreateInstance(delModalEl);

    const form = document.getElementById('permissionForm');
    const errorBox = document.getElementById('permFormErrors');
    const idInput = document.getElementById('permFormId');
    const keyInput = document.getElementById('permKeyInput');
    const nameInput = document.getElementById('permNameInput');
    const groupInput = document.getElementById('permGroupInput');
    const descInput = document.getElementById('permDescriptionInput');
    const modalTitle = document.getElementById('permissionFormModalLabel');
    const submitBtn = document.getElementById('permFormSubmitBtn');

    let deletePermId = null;

    function reloadTable() {
        if (tableEl && tableEl._blfDataTable) {
            tableEl._blfDataTable.ajax.reload(null, false);
        } else {
            window.location.reload();
        }
    }

    function showError(payload) {
        const list = payload?.errors ? Object.values(payload.errors).flat() : [payload?.message || 'Request failed.'];
        errorBox.textContent = list.join(' ');
        errorBox.classList.remove('d-none');
    }

    document.getElementById('btnNewPermission')?.addEventListener('click', () => {
        form.reset();
        errorBox.classList.add('d-none');
        idInput.value = '';
        keyInput.readOnly = false;
        modalTitle.textContent = @json(__('Create Permission'));
        modal.show();
    });

    form?.addEventListener('submit', async (event) => {
        event.preventDefault();
        errorBox.classList.add('d-none');
        submitBtn.disabled = true;

        const id = idInput.value;
        const url = id ? `/admin/permissions/${id}` : @json(route('admin.permissions.store'));
        const method = id ? 'PUT' : 'POST';

        try {
            const response = await fetch(url, {
                method,
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrf,
                },
                body: JSON.stringify({
                    key: keyInput.value,
                    name: nameInput.value,
                    group: groupInput.value,
                    description: descInput.value,
                }),
            });
            const payload = await response.json();
            if (!response.ok) {
                showError(payload);
                return;
            }
            modal.hide();
            window.blfToast?.(payload.message || 'Saved.', 'success');
            reloadTable();
        } catch {
            showError({ message: 'Network error while saving permission.' });
        } finally {
            submitBtn.disabled = false;
        }
    });

    document.addEventListener('click', async (event) => {
        const editBtn = event.target.closest('[data-perm-edit]');
        if (editBtn) {
            const id = editBtn.getAttribute('data-perm-edit');
            errorBox.classList.add('d-none');
            const res = await fetch(`/admin/permissions/${id}`, { headers: { Accept: 'application/json' } });
            const payload = await res.json();
            if (!res.ok) return;

            const p = payload.permission;
            idInput.value = String(p.id);
            keyInput.value = p.key;
            keyInput.readOnly = Boolean(p.is_core);
            nameInput.value = p.name;
            groupInput.value = p.group;
            descInput.value = p.description || '';
            modalTitle.textContent = @json(__('Edit Permission')) + `: ${p.key}`;
            modal.show();
            return;
        }

        const delBtn = event.target.closest('[data-perm-delete]');
        if (delBtn) {
            deletePermId = delBtn.getAttribute('data-perm-delete');
            document.getElementById('permDeleteKey').textContent = delBtn.getAttribute('data-perm-key') || '';
            delModal.show();
        }
    });

    document.getElementById('permDeleteConfirmBtn')?.addEventListener('click', async () => {
        if (!deletePermId) return;
        const res = await fetch(`/admin/permissions/${deletePermId}`, {
            method: 'DELETE',
            headers: {
                Accept: 'application/json',
                'X-CSRF-TOKEN': csrf,
            },
        });
        const payload = await res.json();
        delModal.hide();
        if (!res.ok) {
            window.blfToast?.(payload.message || 'Unable to delete permission.', 'danger');
            return;
        }
        window.blfToast?.(payload.message || 'Permission deleted.', 'success');
        reloadTable();
    });
});
</script>
@endPushOnce
