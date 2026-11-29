@extends('layouts.admin')

@section('eyebrow', __('Users & Stations · Spatie RBAC'))
@section('title', __('Users Management'))

@section('breadcrumbs')
    <x-breadcrumbs :items="[['label' => __('Dashboard'), 'url' => route('admin.dashboard')], ['label' => __('Users & Access')]]" />
@endsection

@section('actions')
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.roles.index') }}" class="btn btn-sm btn-light bg-white border text-navy">
            <i class="bi bi-shield-lock me-1" aria-hidden="true"></i>{{ __('Manage Roles') }}
        </a>
        <a href="{{ route('admin.permissions.index') }}" class="btn btn-sm btn-light bg-white border text-navy">
            <i class="bi bi-key me-1" aria-hidden="true"></i>{{ __('Manage Permissions') }}
        </a>
        <button type="button" id="btnNewUser" class="btn btn-sm btn-primary">
            <i class="bi bi-person-plus me-1" aria-hidden="true"></i>{{ __('New System User') }}
        </button>
    </div>
@endsection

@section('content')
    <div class="blf-panel-card overflow-hidden">
        <div class="p-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2 bg-white">
            <form id="usersAccessFilterForm" class="d-flex flex-wrap align-items-center gap-2">
                <select name="role_id" class="form-select form-select-sm" style="width: 210px;">
                    <option value="">{{ __('All Roles') }}</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role->id }}">{{ $role->name }}</option>
                    @endforeach
                </select>
                <select name="status" class="form-select form-select-sm" style="width: 160px;">
                    <option value="">{{ __('All Statuses') }}</option>
                    <option value="active">{{ __('Active') }}</option>
                    <option value="suspended">{{ __('Suspended') }}</option>
                </select>
            </form>
            <span class="small text-secondary">
                {{ __('Full User CRUD, Spatie Roles, Direct Permissions, and System User Credentials.') }}
            </span>
        </div>

        <div class="table-responsive">
            <table
                id="usersAccessDataTable"
                class="table blf-table table-hover mb-0 w-100"
                data-datatable-url="{{ route('admin.datatables.users') }}"
                data-datatable-filter="#usersAccessFilterForm"
                data-datatable-total="{{ $users->total() }}"
                data-datatable-order-col="1"
                data-datatable-order-dir="asc"
            >
                <thead>
                    <tr>
                        <th>{{ __('Actions') }}</th>
                        <th>{{ __('User') }}</th>
                        <th>{{ __('Station / Scope') }}</th>
                        <th>{{ __('Assigned Roles') }}</th>
                        <th>{{ __('Direct Permissions') }}</th>
                        <th>{{ __('Status') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @php $actor = auth()->user(); @endphp
                    @foreach ($users as $u)
                        @php
                            $membership = $u->activeInstitutionalMembership();
                            $isSystemUser = $u->isInstitutionalUser();
                            $isSuperAdmin = $u->isPlatformSuperAdmin();
                        @endphp
                        <tr>
                            <td class="text-nowrap">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.users.access.show', $u) }}" class="btn btn-outline-primary" title="{{ __('Roles & Permissions') }}">
                                        <i class="bi bi-shield-check me-1" aria-hidden="true"></i>{{ __('Access') }}
                                    </a>
                                    <button type="button" class="btn btn-outline-secondary" data-user-edit="{{ $u->id }}" title="{{ __('Edit User') }}">
                                        <i class="bi bi-pencil" aria-hidden="true"></i>
                                    </button>
                                    @if ($isSystemUser)
                                        <button type="button" class="btn btn-outline-secondary" data-user-password="{{ $u->id }}" data-user-name="{{ $u->name }}" title="{{ __('Set / Change Password') }}">
                                            <i class="bi bi-key" aria-hidden="true"></i>
                                        </button>
                                    @endif
                                    @if (! $isSuperAdmin && (! $actor || $actor->id !== $u->id))
                                        <button type="button" class="btn btn-outline-danger" data-user-delete="{{ $u->id }}" data-user-name="{{ $u->name }}" title="{{ __('Delete User') }}">
                                            <i class="bi bi-trash" aria-hidden="true"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="fw-medium text-navy">
                                    {{ $u->name }}
                                    @if ($isSystemUser)
                                        <span class="badge bg-light text-secondary border fw-normal ms-1">{{ $u->password ? __('Password Set') : __('Google') }}</span>
                                    @else
                                        <span class="badge bg-light text-secondary border fw-normal ms-1">{{ __('Public Only') }}</span>
                                    @endif
                                </div>
                                <div class="small text-secondary">{{ $u->email }}</div>
                            </td>
                            <td>
                                <span class="small text-secondary">{{ $membership?->organization?->name ?? ($isSuperAdmin ? __('Platform-Wide') : __('Public Account')) }}</span>
                            </td>
                            <td>
                                @forelse ($u->roles as $r)
                                    <span class="badge bg-light text-navy border fw-normal">{{ $r->name }}</span>
                                @empty
                                    <span class="badge bg-light text-secondary border fw-normal">{{ __('Public User') }}</span>
                                @endforelse
                            </td>
                            <td>
                                @forelse ($u->permissions->take(2) as $p)
                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle fw-normal">{{ $p->key }}</span>
                                @empty
                                    <span class="small text-secondary">—</span>
                                @endforelse
                            </td>
                            <td><x-status-badge :status="$u->status" /></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="userCreateModal" tabindex="-1" aria-labelledby="userCreateModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <form id="userCreateForm" class="modal-content">
                <div class="modal-header py-2 px-3">
                    <h2 class="modal-title h6 text-navy mb-0" id="userCreateModalLabel">{{ __('Create System User') }}</h2>
                    <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
                </div>
                <div class="modal-body p-3">
                    <div id="userCreateErrors" class="alert alert-danger small d-none py-2 mb-3"></div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="createUserName" class="form-label small fw-medium">{{ __('Full Name') }}</label>
                            <input id="createUserName" type="text" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-6">
                            <label for="createUserEmail" class="form-label small fw-medium">{{ __('Email Address') }}</label>
                            <input id="createUserEmail" type="email" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-6">
                            <label for="createUserOrg" class="form-label small fw-medium">{{ __('Assigned Station / Booth') }}</label>
                            <select id="createUserOrg" class="form-select form-select-sm">
                                <option value="">{{ __('Platform-Wide / None') }}</option>
                                @foreach ($organizations as $org)
                                    <option value="{{ $org->id }}">{{ $org->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="createUserStatus" class="form-label small fw-medium">{{ __('Status') }}</label>
                            <select id="createUserStatus" class="form-select form-select-sm">
                                <option value="active">{{ __('Active') }}</option>
                                <option value="suspended">{{ __('Suspended') }}</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <div class="small fw-medium text-navy mb-2">{{ __('Assign Role(s)') }}</div>
                            <div class="row g-2">
                                @foreach ($roles as $role)
                                    @php $scopeVal = $role->scope instanceof App\Enums\RoleScope ? $role->scope->value : (string) $role->scope; @endphp
                                    <div class="col-md-6">
                                        <div class="form-check border rounded p-2 bg-light small">
                                            <input class="form-check-input ms-0 me-2 create-user-role-cb" type="checkbox" value="{{ $role->id }}" data-scope="{{ $scopeVal }}" id="cu_role_{{ $role->id }}">
                                            <label class="form-check-label fw-medium text-navy" for="cu_role_{{ $role->id }}">
                                                {{ $role->name }}
                                                <span class="text-secondary fw-normal">({{ $scopeVal }})</span>
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="col-12 border-top pt-3" id="createUserCredentialsSection">
                            <div class="small fw-semibold text-navy mb-1">{{ __('Login Credentials (System Users Only)') }}</div>
                            <div id="createUserPublicHint" class="small text-secondary mb-2 d-none">{{ __('Public item-tracking users sign in with Google only; password is disabled.') }}</div>
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <label for="createUserPassword" class="form-label small fw-medium">{{ __('Password (min 8 chars, optional)') }}</label>
                                    <input id="createUserPassword" type="password" class="form-control form-control-sm" autocomplete="new-password">
                                </div>
                                <div class="col-md-6">
                                    <label for="createUserPasswordConfirm" class="form-label small fw-medium">{{ __('Confirm Password') }}</label>
                                    <input id="createUserPasswordConfirm" type="password" class="form-control form-control-sm" autocomplete="new-password">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer py-2 px-3">
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="submit" id="userCreateSubmitBtn" class="btn btn-sm btn-primary">{{ __('Create User') }}</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="userEditModal" tabindex="-1" aria-labelledby="userEditModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form id="userEditForm" class="modal-content">
                <div class="modal-header py-2 px-3">
                    <h2 class="modal-title h6 text-navy mb-0" id="userEditModalLabel">{{ __('Edit User') }}</h2>
                    <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
                </div>
                <div class="modal-body p-3">
                    <div id="userEditErrors" class="alert alert-danger small d-none py-2 mb-3"></div>
                    <input type="hidden" id="editUserId" value="">
                    <div class="mb-3">
                        <label for="editUserName" class="form-label small fw-medium">{{ __('Full Name') }}</label>
                        <input id="editUserName" type="text" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-3">
                        <label for="editUserEmail" class="form-label small fw-medium">{{ __('Email Address') }}</label>
                        <input id="editUserEmail" type="email" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-3">
                        <label for="editUserStatus" class="form-label small fw-medium">{{ __('Account Status') }}</label>
                        <select id="editUserStatus" class="form-select form-select-sm">
                            <option value="active">{{ __('Active') }}</option>
                            <option value="suspended">{{ __('Suspended') }}</option>
                        </select>
                    </div>
                    <div id="editUserPasswordWrap" class="border-top pt-3">
                        <div class="small fw-semibold text-navy mb-2">{{ __('Optional: Set / Reset Password') }}</div>
                        <div class="mb-2">
                            <label for="editUserPassword" class="form-label small fw-medium">{{ __('New Password') }}</label>
                            <input id="editUserPassword" type="password" class="form-control form-control-sm" autocomplete="new-password">
                        </div>
                        <div class="mb-0">
                            <label for="editUserPasswordConfirm" class="form-label small fw-medium">{{ __('Confirm New Password') }}</label>
                            <input id="editUserPasswordConfirm" type="password" class="form-control form-control-sm" autocomplete="new-password">
                        </div>
                    </div>
                    <div id="editUserPublicNotice" class="alert alert-light border small text-secondary d-none mb-0">
                        {{ __('Public users sign in with Google only to trace or claim items. Password credentials are restricted to system users.') }}
                    </div>
                </div>
                <div class="modal-footer py-2 px-3">
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="submit" id="userEditSubmitBtn" class="btn btn-sm btn-primary">{{ __('Save Changes') }}</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="userPasswordModal" tabindex="-1" aria-labelledby="userPasswordModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-sm">
            <form id="userPasswordForm" class="modal-content">
                <div class="modal-header py-2 px-3">
                    <div>
                        <h2 class="modal-title h6 text-navy mb-0" id="userPasswordModalLabel">{{ __('Set / Change Password') }}</h2>
                        <div id="userPasswordSubtitle" class="small text-secondary"></div>
                    </div>
                    <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
                </div>
                <div class="modal-body p-3">
                    <div id="userPasswordErrors" class="alert alert-danger small d-none py-2 mb-3"></div>
                    <input type="hidden" id="pwdUserId" value="">
                    <div class="mb-2">
                        <label for="pwdNewInput" class="form-label small fw-medium">{{ __('New Password') }}</label>
                        <input id="pwdNewInput" type="password" class="form-control form-control-sm" minlength="8" required autocomplete="new-password">
                    </div>
                    <div class="mb-0">
                        <label for="pwdConfirmInput" class="form-label small fw-medium">{{ __('Confirm Password') }}</label>
                        <input id="pwdConfirmInput" type="password" class="form-control form-control-sm" minlength="8" required autocomplete="new-password">
                    </div>
                </div>
                <div class="modal-footer py-2 px-3">
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="submit" id="userPasswordSubmitBtn" class="btn btn-sm btn-primary">{{ __('Save Password') }}</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="userDeleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-sm modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header py-2 px-3">
                    <h2 class="modal-title h6 text-danger mb-0">{{ __('Delete User') }}</h2>
                    <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
                </div>
                <div class="modal-body p-3 small">
                    <p class="mb-0">{{ __('Are you sure you want to delete') }} <strong id="userDeleteName"></strong>?</p>
                </div>
                <div class="modal-footer py-2 px-3">
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="button" id="userDeleteConfirmBtn" class="btn btn-sm btn-danger">{{ __('Delete') }}</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@pushOnce('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const tableEl = document.getElementById('usersAccessDataTable');

    const createModal = window.bootstrap.Modal.getOrCreateInstance(document.getElementById('userCreateModal'));
    const editModal = window.bootstrap.Modal.getOrCreateInstance(document.getElementById('userEditModal'));
    const pwdModal = window.bootstrap.Modal.getOrCreateInstance(document.getElementById('userPasswordModal'));
    const deleteModal = window.bootstrap.Modal.getOrCreateInstance(document.getElementById('userDeleteModal'));

    const createForm = document.getElementById('userCreateForm');
    const createErrors = document.getElementById('userCreateErrors');
    const createSubmitBtn = document.getElementById('userCreateSubmitBtn');
    const createPwd = document.getElementById('createUserPassword');
    const createPwdConfirm = document.getElementById('createUserPasswordConfirm');
    const createPublicHint = document.getElementById('createUserPublicHint');

    const editForm = document.getElementById('userEditForm');
    const editErrors = document.getElementById('userEditErrors');
    const editId = document.getElementById('editUserId');
    const editName = document.getElementById('editUserName');
    const editEmail = document.getElementById('editUserEmail');
    const editStatus = document.getElementById('editUserStatus');
    const editPwdWrap = document.getElementById('editUserPasswordWrap');
    const editPublicNotice = document.getElementById('editUserPublicNotice');
    const editPwd = document.getElementById('editUserPassword');
    const editPwdConfirm = document.getElementById('editUserPasswordConfirm');
    const editSubmitBtn = document.getElementById('userEditSubmitBtn');

    const pwdForm = document.getElementById('userPasswordForm');
    const pwdErrors = document.getElementById('userPasswordErrors');
    const pwdUserId = document.getElementById('pwdUserId');
    const pwdSubtitle = document.getElementById('userPasswordSubtitle');
    const pwdNew = document.getElementById('pwdNewInput');
    const pwdConfirm = document.getElementById('pwdConfirmInput');
    const pwdSubmitBtn = document.getElementById('userPasswordSubmitBtn');

    let deleteUserId = null;

    function reloadTable() {
        if (tableEl && tableEl._blfDataTable) {
            tableEl._blfDataTable.ajax.reload(null, false);
        } else {
            window.location.reload();
        }
    }

    function showError(box, payload) {
        const list = payload?.errors ? Object.values(payload.errors).flat() : [payload?.message || 'Request failed.'];
        box.textContent = list.join(' ');
        box.classList.remove('d-none');
    }

    function syncCreatePasswordLock() {
        const checkedScopes = Array.from(document.querySelectorAll('.create-user-role-cb:checked')).map((cb) => cb.getAttribute('data-scope'));
        const isPublicOnly = checkedScopes.length > 0 && !checkedScopes.some((s) => s === 'platform' || s === 'organization');
        createPwd.disabled = isPublicOnly;
        createPwdConfirm.disabled = isPublicOnly;
        if (isPublicOnly) {
            createPwd.value = '';
            createPwdConfirm.value = '';
        }
        createPublicHint.classList.toggle('d-none', !isPublicOnly);
    }

    document.querySelectorAll('.create-user-role-cb').forEach((cb) => {
        cb.addEventListener('change', syncCreatePasswordLock);
    });

    document.getElementById('btnNewUser')?.addEventListener('click', () => {
        createForm.reset();
        createErrors.classList.add('d-none');
        syncCreatePasswordLock();
        createModal.show();
    });

    createForm?.addEventListener('submit', async (event) => {
        event.preventDefault();
        createErrors.classList.add('d-none');
        createSubmitBtn.disabled = true;

        const roles = Array.from(document.querySelectorAll('.create-user-role-cb:checked')).map((cb) => Number(cb.value));

        try {
            const response = await fetch(@json(route('admin.users.store')), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrf,
                },
                body: JSON.stringify({
                    name: document.getElementById('createUserName').value,
                    email: document.getElementById('createUserEmail').value,
                    organization_id: document.getElementById('createUserOrg').value ? Number(document.getElementById('createUserOrg').value) : null,
                    status: document.getElementById('createUserStatus').value,
                    roles,
                    password: createPwd.value || null,
                    password_confirmation: createPwdConfirm.value || null,
                }),
            });
            const payload = await response.json();
            if (!response.ok) {
                showError(createErrors, payload);
                return;
            }
            createModal.hide();
            window.blfToast?.(payload.message || 'User created.', 'success');
            reloadTable();
        } catch {
            showError(createErrors, { message: 'Network error while creating user.' });
        } finally {
            createSubmitBtn.disabled = false;
        }
    });

    document.addEventListener('click', async (event) => {
        const editBtn = event.target.closest('[data-user-edit]');
        if (editBtn) {
            const id = editBtn.getAttribute('data-user-edit');
            editErrors.classList.add('d-none');
            editPwd.value = '';
            editPwdConfirm.value = '';

            const res = await fetch(`/admin/users/${id}/access`, { headers: { Accept: 'application/json' } });
            const payload = await res.json();
            if (!res.ok) return;

            const u = payload.user;
            editId.value = String(u.id);
            editName.value = u.name;
            editEmail.value = u.email;
            editStatus.value = u.status || 'active';
            editStatus.disabled = Boolean(u.is_super_admin);
            editPwdWrap.classList.toggle('d-none', !u.is_system_user);
            editPublicNotice.classList.toggle('d-none', Boolean(u.is_system_user));
            editModal.show();
            return;
        }

        const pwdBtn = event.target.closest('[data-user-password]');
        if (pwdBtn) {
            pwdForm.reset();
            pwdErrors.classList.add('d-none');
            pwdUserId.value = pwdBtn.getAttribute('data-user-password');
            pwdSubtitle.textContent = pwdBtn.getAttribute('data-user-name') || '';
            pwdModal.show();
            return;
        }

        const delBtn = event.target.closest('[data-user-delete]');
        if (delBtn) {
            deleteUserId = delBtn.getAttribute('data-user-delete');
            document.getElementById('userDeleteName').textContent = delBtn.getAttribute('data-user-name') || '';
            deleteModal.show();
        }
    });

    editForm?.addEventListener('submit', async (event) => {
        event.preventDefault();
        editErrors.classList.add('d-none');
        editSubmitBtn.disabled = true;

        try {
            const response = await fetch(`/admin/users/${editId.value}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrf,
                },
                body: JSON.stringify({
                    name: editName.value,
                    email: editEmail.value,
                    status: editStatus.value,
                    password: editPwd.value || null,
                    password_confirmation: editPwdConfirm.value || null,
                }),
            });
            const payload = await response.json();
            if (!response.ok) {
                showError(editErrors, payload);
                return;
            }
            editModal.hide();
            window.blfToast?.(payload.message || 'User updated.', 'success');
            reloadTable();
        } catch {
            showError(editErrors, { message: 'Network error while updating user.' });
        } finally {
            editSubmitBtn.disabled = false;
        }
    });

    pwdForm?.addEventListener('submit', async (event) => {
        event.preventDefault();
        pwdErrors.classList.add('d-none');
        pwdSubmitBtn.disabled = true;

        try {
            const response = await fetch(`/admin/users/${pwdUserId.value}/password`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrf,
                },
                body: JSON.stringify({
                    password: pwdNew.value,
                    password_confirmation: pwdConfirm.value,
                }),
            });
            const payload = await response.json();
            if (!response.ok) {
                showError(pwdErrors, payload);
                return;
            }
            pwdModal.hide();
            window.blfToast?.(payload.message || 'Password updated.', 'success');
            reloadTable();
        } catch {
            showError(pwdErrors, { message: 'Network error while updating password.' });
        } finally {
            pwdSubmitBtn.disabled = false;
        }
    });

    document.getElementById('userDeleteConfirmBtn')?.addEventListener('click', async () => {
        if (!deleteUserId) return;
        const response = await fetch(`/admin/users/${deleteUserId}`, {
            method: 'DELETE',
            headers: {
                Accept: 'application/json',
                'X-CSRF-TOKEN': csrf,
            },
        });
        const payload = await response.json();
        deleteModal.hide();
        if (!response.ok) {
            window.blfToast?.(payload.message || 'Unable to delete user.', 'danger');
            return;
        }
        window.blfToast?.(payload.message || 'User deleted.', 'success');
        reloadTable();
    });
});
</script>
@endPushOnce
