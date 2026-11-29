@extends('layouts.admin')

@section('eyebrow', __('Users & Stations · Spatie RBAC'))
@section('title', __('Roles Management'))

@section('breadcrumbs')
    <x-breadcrumbs :items="[['label' => __('Dashboard'), 'url' => route('admin.dashboard')], ['label' => __('Roles')]]" />
@endsection

@section('actions')
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.permissions.index') }}" class="btn btn-sm btn-light bg-white border text-navy">
            <i class="bi bi-key me-1" aria-hidden="true"></i>{{ __('Permissions') }}
        </a>
        <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-light bg-white border text-navy">
            <i class="bi bi-person-gear me-1" aria-hidden="true"></i>{{ __('Users & Access') }}
        </a>
        <button type="button" id="btnNewRole" class="btn btn-sm btn-primary">
            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>{{ __('New Role') }}
        </button>
    </div>
@endsection

@section('content')
    <div class="row g-3 mb-3">
        <div class="col-6 col-md-3">
            <div class="blf-panel-card p-3">
                <div class="small text-secondary">{{ __('Total Roles') }}</div>
                <div class="fs-4 fw-bold text-navy">{{ $stats['total_roles'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="blf-panel-card p-3">
                <div class="small text-secondary">{{ __('Custom Roles') }}</div>
                <div class="fs-4 fw-bold text-primary">{{ $stats['custom_roles'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="blf-panel-card p-3">
                <div class="small text-secondary">{{ __('Permissions Available') }}</div>
                <div class="fs-4 fw-bold text-navy">{{ $stats['total_permissions'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="blf-panel-card p-3">
                <div class="small text-secondary">{{ __('Role Assignments') }}</div>
                <div class="fs-4 fw-bold text-success">{{ $stats['total_assignments'] }}</div>
            </div>
        </div>
    </div>

    <div class="blf-panel-card overflow-hidden">
        <div class="p-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2 bg-white">
            <form id="rolesFilterForm" class="d-flex flex-wrap align-items-center gap-2">
                <select name="scope" class="form-select form-select-sm" style="width: 190px;">
                    <option value="">{{ __('All Scopes') }}</option>
                    <option value="platform">{{ __('Platform Scope') }}</option>
                    <option value="organization">{{ __('Organization Scope') }}</option>
                    <option value="public">{{ __('Public Scope') }}</option>
                </select>
            </form>
            <span class="small text-secondary">
                <i class="bi bi-shield-check text-primary me-1" aria-hidden="true"></i>{{ __('Powered by Spatie Laravel Permission') }}
            </span>
        </div>

        <div class="table-responsive">
            <table
                id="rolesDataTable"
                class="table blf-table table-hover mb-0 w-100"
                data-datatable-url="{{ route('admin.datatables.roles') }}"
                data-datatable-filter="#rolesFilterForm"
                data-datatable-total="{{ $roles->total() }}"
                data-datatable-order-col="1"
                data-datatable-order-dir="asc"
            >
                <thead>
                    <tr>
                        <th>{{ __('Actions') }}</th>
                        <th>{{ __('Role') }}</th>
                        <th>{{ __('Scope') }}</th>
                        <th>{{ __('Assigned Permissions') }}</th>
                        <th>{{ __('Users') }}</th>
                        <th>{{ __('Description') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($roles as $role)
                        @php $isCore = in_array($role->key, App\Http\Controllers\Admin\RoleController::CORE_ROLE_KEYS, true); @endphp
                        <tr>
                            <td class="text-nowrap">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.roles.permissions', $role) }}" class="btn btn-outline-primary">
                                        <i class="bi bi-shield-check me-1" aria-hidden="true"></i>{{ __('Permissions') }}
                                    </a>
                                    <button type="button" class="btn btn-outline-secondary" data-role-edit="{{ $role->id }}" title="{{ __('Edit Role') }}">
                                        <i class="bi bi-pencil" aria-hidden="true"></i>
                                    </button>
                                    @if (! $isCore)
                                        <button type="button" class="btn btn-outline-danger" data-role-delete="{{ $role->id }}" data-role-name="{{ $role->name }}" title="{{ __('Delete Role') }}">
                                            <i class="bi bi-trash" aria-hidden="true"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="fw-medium text-navy">
                                    {{ $role->name }}
                                    @if ($isCore)
                                        <span class="badge bg-light text-secondary border fw-normal ms-1">{{ __('Core') }}</span>
                                    @endif
                                </div>
                                <code class="small text-primary">{{ $role->key }}</code>
                            </td>
                            <td>
                                @php $scopeVal = $role->scope instanceof App\Enums\RoleScope ? $role->scope->value : (string) $role->scope; @endphp
                                <span class="badge {{ $scopeVal === 'platform' ? 'bg-primary-subtle text-primary border-primary-subtle' : ($scopeVal === 'organization' ? 'bg-info-subtle text-info-emphasis border-info-subtle' : 'bg-light text-secondary') }} border">
                                    {{ ucfirst($scopeVal) }}
                                </span>
                            </td>
                            <td>
                                <div class="fw-semibold text-navy small mb-1">{{ __(':count permissions', ['count' => $role->permissions_count]) }}</div>
                                <div>
                                    @foreach ($role->permissions->take(3) as $perm)
                                        <span class="badge bg-light text-navy border fw-normal">{{ $perm->key }}</span>
                                    @endforeach
                                    @if ($role->permissions_count > 3)
                                        <span class="small text-secondary">+{{ $role->permissions_count - 3 }}</span>
                                    @endif
                                </div>
                            </td>
                            <td><span class="badge bg-light text-navy border">{{ $role->users_count }}</span></td>
                            <td><span class="small text-secondary">{{ $role->description ?: '—' }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="roleFormModal" tabindex="-1" aria-labelledby="roleFormModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form id="roleForm" class="modal-content">
                <div class="modal-header py-2 px-3">
                    <h2 class="modal-title h6 text-navy mb-0" id="roleFormModalLabel">{{ __('Create Role') }}</h2>
                    <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
                </div>
                <div class="modal-body p-3">
                    <div id="roleFormErrors" class="alert alert-danger small d-none py-2 mb-3"></div>
                    <input type="hidden" id="roleFormId" value="">

                    <div class="mb-3">
                        <label for="roleNameInput" class="form-label small fw-medium">{{ __('Role Name') }}</label>
                        <input id="roleNameInput" name="name" type="text" class="form-control form-control-sm" placeholder="{{ __('e.g. Shift Supervisor') }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="roleKeyInput" class="form-label small fw-medium">{{ __('Role Key') }}</label>
                        <input id="roleKeyInput" name="key" type="text" class="form-control form-control-sm font-monospace" placeholder="shift_supervisor">
                        <div class="form-text">{{ __('Lowercase letters, numbers, and underscores only.') }}</div>
                    </div>
                    <div class="mb-3">
                        <label for="roleScopeInput" class="form-label small fw-medium">{{ __('Scope') }}</label>
                        <select id="roleScopeInput" name="scope" class="form-select form-select-sm" required>
                            <option value="organization">{{ __('Organization') }}</option>
                            <option value="platform">{{ __('Platform') }}</option>
                            <option value="public">{{ __('Public') }}</option>
                        </select>
                    </div>
                    <div class="mb-0">
                        <label for="roleDescriptionInput" class="form-label small fw-medium">{{ __('Description') }}</label>
                        <textarea id="roleDescriptionInput" name="description" rows="2" class="form-control form-control-sm" placeholder="{{ __('Brief summary of responsibilities...') }}"></textarea>
                    </div>
                </div>
                <div class="modal-footer py-2 px-3">
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="submit" id="roleFormSubmitBtn" class="btn btn-sm btn-primary">{{ __('Save Role') }}</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="roleDeleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-sm modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header py-2 px-3">
                    <h2 class="modal-title h6 text-danger mb-0">{{ __('Delete Role') }}</h2>
                    <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
                </div>
                <div class="modal-body p-3 small">
                    <p class="mb-0">{{ __('Are you sure you want to delete the role') }} <strong id="roleDeleteName"></strong>?</p>
                </div>
                <div class="modal-footer py-2 px-3">
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="button" id="roleDeleteConfirmBtn" class="btn btn-sm btn-danger">{{ __('Delete') }}</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@pushOnce('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const tableEl = document.getElementById('rolesDataTable');
    const roleModalEl = document.getElementById('roleFormModal');
    const deleteModalEl = document.getElementById('roleDeleteModal');

    const roleModal = window.bootstrap.Modal.getOrCreateInstance(roleModalEl);
    const deleteModal = window.bootstrap.Modal.getOrCreateInstance(deleteModalEl);

    const roleForm = document.getElementById('roleForm');
    const roleFormErrors = document.getElementById('roleFormErrors');
    const roleFormTitle = document.getElementById('roleFormModalLabel');
    const roleIdInput = document.getElementById('roleFormId');
    const roleNameInput = document.getElementById('roleNameInput');
    const roleKeyInput = document.getElementById('roleKeyInput');
    const roleScopeInput = document.getElementById('roleScopeInput');
    const roleDescInput = document.getElementById('roleDescriptionInput');
    const roleSubmitBtn = document.getElementById('roleFormSubmitBtn');

    let deleteRoleId = null;

    function reloadTable() {
        if (tableEl && tableEl._blfDataTable) {
            tableEl._blfDataTable.ajax.reload(null, false);
        } else {
            window.location.reload();
        }
    }

    function showErrorBox(box, payload) {
        if (!box) return;
        const list = payload?.errors ? Object.values(payload.errors).flat() : [payload?.message || 'Request failed.'];
        box.textContent = list.join(' ');
        box.classList.remove('d-none');
    }

    roleNameInput?.addEventListener('input', () => {
        if (roleIdInput.value === '' && !roleKeyInput.dataset.manual) {
            roleKeyInput.value = roleNameInput.value
                .toLowerCase()
                .replace(/[^a-z0-9]+/g, '_')
                .replace(/^_+|_+$/g, '');
        }
    });

    roleKeyInput?.addEventListener('input', () => {
        roleKeyInput.dataset.manual = roleKeyInput.value !== '' ? '1' : '';
    });

    document.getElementById('btnNewRole')?.addEventListener('click', () => {
        roleForm.reset();
        roleFormErrors.classList.add('d-none');
        roleIdInput.value = '';
        roleKeyInput.readOnly = false;
        roleScopeInput.disabled = false;
        delete roleKeyInput.dataset.manual;
        roleFormTitle.textContent = @json(__('Create Role'));
        roleModal.show();
    });

    roleForm?.addEventListener('submit', async (event) => {
        event.preventDefault();
        roleFormErrors.classList.add('d-none');
        roleSubmitBtn.disabled = true;

        const id = roleIdInput.value;
        const url = id ? `/admin/roles/${id}` : @json(route('admin.roles.store'));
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
                    name: roleNameInput.value,
                    key: roleKeyInput.value,
                    scope: roleScopeInput.value,
                    description: roleDescInput.value,
                }),
            });

            const payload = await response.json();
            if (!response.ok) {
                showErrorBox(roleFormErrors, payload);
                return;
            }

            roleModal.hide();
            window.blfToast?.(payload.message || 'Saved.', 'success');
            reloadTable();
        } catch {
            showErrorBox(roleFormErrors, { message: 'Network error while saving role.' });
        } finally {
            roleSubmitBtn.disabled = false;
        }
    });

    document.addEventListener('click', async (event) => {
        const editBtn = event.target.closest('[data-role-edit]');
        if (editBtn) {
            const id = editBtn.getAttribute('data-role-edit');
            roleFormErrors.classList.add('d-none');
            const res = await fetch(`/admin/roles/${id}`, { headers: { Accept: 'application/json' } });
            const payload = await res.json();
            if (!res.ok) return;

            const r = payload.role;
            roleIdInput.value = String(r.id);
            roleNameInput.value = r.name;
            roleKeyInput.value = r.key;
            roleKeyInput.readOnly = Boolean(r.is_core);
            roleScopeInput.value = r.scope;
            roleScopeInput.disabled = Boolean(r.is_core);
            roleDescInput.value = r.description || '';
            roleFormTitle.textContent = @json(__('Edit Role')) + `: ${r.name}`;
            roleModal.show();
            return;
        }

        const delBtn = event.target.closest('[data-role-delete]');
        if (delBtn) {
            deleteRoleId = delBtn.getAttribute('data-role-delete');
            document.getElementById('roleDeleteName').textContent = delBtn.getAttribute('data-role-name') || '';
            deleteModal.show();
        }
    });

    document.getElementById('roleDeleteConfirmBtn')?.addEventListener('click', async () => {
        if (!deleteRoleId) return;
        const response = await fetch(`/admin/roles/${deleteRoleId}`, {
            method: 'DELETE',
            headers: {
                Accept: 'application/json',
                'X-CSRF-TOKEN': csrf,
            },
        });
        const payload = await response.json();
        deleteModal.hide();
        if (!response.ok) {
            window.blfToast?.(payload.message || 'Unable to delete role.', 'danger');
            return;
        }
        window.blfToast?.(payload.message || 'Role deleted.', 'success');
        reloadTable();
    });
});
</script>
@endPushOnce
