import $ from 'jquery';
import DataTable from 'datatables.net-bs5';
import { initConfirmDialogs } from './core-confirm-hook';

window.BLFClientTable = (tableEl, options = {}) => {
    if (!tableEl) {
        return null;
    }
    if (tableEl._blfDataTable) {
        return tableEl._blfDataTable;
    }

    const dt = new DataTable(tableEl, {
        pageLength: 10,
        lengthMenu: [10, 25, 50, 100],
        order: [[0, 'asc']],
        columnDefs: [
            { targets: -1, orderable: false, searchable: false, className: 'text-end' },
        ],
        language: {
            search: '',
            searchPlaceholder: 'Search table...',
            lengthMenu: 'Show _MENU_',
        },
        ...options,
    });
    tableEl._blfDataTable = dt;
    return dt;
};

export function initDataTables() {
    document.querySelectorAll('table[data-datatable-url]').forEach((tableEl) => {
        if (tableEl.dataset.dtInitialized === '1') {
            return;
        }
        tableEl.dataset.dtInitialized = '1';

        const url = tableEl.getAttribute('data-datatable-url');
        const filterSelector = tableEl.getAttribute('data-datatable-filter');
        const filterForm = filterSelector ? document.querySelector(filterSelector) : null;
        const orderCol = parseInt(tableEl.getAttribute('data-datatable-order-col') || '1', 10);
        const orderDir = tableEl.getAttribute('data-datatable-order-dir') || 'desc';
        const pageLength = parseInt(tableEl.getAttribute('data-datatable-page-length') || '15', 10);
        const deferTotal = parseInt(tableEl.getAttribute('data-datatable-total') || '-1', 10);

        const config = {
            processing: true,
            serverSide: true,
            pageLength,
            lengthMenu: [10, 15, 25, 50, 100],
            order: [[orderCol, orderDir]],
            columnDefs: [
                { targets: 0, orderable: false, searchable: false, className: 'text-nowrap' },
            ],
            ajax: {
                url,
                type: 'GET',
                data: (params) => {
                    if (filterForm) {
                        const fd = new FormData(filterForm);
                        fd.forEach((value, key) => {
                            params[key] = value;
                        });
                    }
                    return params;
                },
            },
            language: {
                search: '',
                searchPlaceholder: 'Search table...',
                lengthMenu: 'Show _MENU_',
                processing: '<span class="spinner-border spinner-border-sm text-primary me-1"></span>Loading...',
            },
        };

        const hasEmptyStateRow = tableEl.querySelector('tbody td[colspan]') !== null;
        if (deferTotal >= 0 && !hasEmptyStateRow) {
            config.deferLoading = deferTotal;
        } else if (hasEmptyStateRow) {
            const tbody = tableEl.querySelector('tbody');
            if (tbody) {
                tbody.innerHTML = '';
            }
        }

        const dt = new DataTable(tableEl, config);
        tableEl._blfDataTable = dt;

        $(tableEl).on('draw.dt', () => {
            initConfirmDialogs();
        });

        if (filterForm) {
            const resetBtn = filterForm.querySelector('[data-filter-reset]');
            const syncResetState = () => {
                if (!resetBtn) {
                    return;
                }
                const hasActive = Array.from(filterForm.querySelectorAll('select, input[type="date"], input[type="search"], input[type="text"]'))
                    .some((el) => String(el.value || '').trim() !== '');
                resetBtn.classList.toggle('d-none', !hasActive);
            };

            syncResetState();

            filterForm.addEventListener('submit', (event) => {
                event.preventDefault();
                syncResetState();
                dt.ajax.reload();
            });

            filterForm.querySelectorAll('select, input[type="date"]').forEach((control) => {
                control.addEventListener('change', () => {
                    syncResetState();
                    dt.ajax.reload();
                });
            });

            resetBtn?.addEventListener('click', () => {
                filterForm.querySelectorAll('select, input[type="date"], input[type="search"], input[type="text"]').forEach((control) => {
                    control.value = '';
                });
                syncResetState();
                dt.ajax.reload();
            });
        }
    });

    document.querySelectorAll('a[data-export-filter]').forEach((linkEl) => {
        if (linkEl.dataset.exportBound === '1') {
            return;
        }
        linkEl.dataset.exportBound = '1';

        const baseHref = linkEl.getAttribute('href') || '';
        const selector = linkEl.getAttribute('data-export-filter');
        const syncExportHref = () => {
            const form = selector ? document.querySelector(selector) : null;
            if (!form || !baseHref) {
                return;
            }
            const urlObj = new URL(baseHref, window.location.origin);
            urlObj.search = '';
            const fd = new FormData(form);
            fd.forEach((value, key) => {
                const str = String(value || '').trim();
                if (str !== '') {
                    urlObj.searchParams.set(key, str);
                }
            });
            linkEl.setAttribute('href', urlObj.pathname + urlObj.search);
        };

        linkEl.addEventListener('click', syncExportHref);
        linkEl.addEventListener('mousedown', syncExportHref);
    });
}
