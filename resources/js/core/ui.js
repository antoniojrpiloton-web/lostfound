import { Tooltip, Toast } from 'bootstrap';

export function initTooltips(root = document) {
    root.querySelectorAll('[data-bs-toggle="tooltip"]').forEach((element) => {
        Tooltip.getOrCreateInstance(element);
    });
}

export function initToasts(root = document) {
    root.querySelectorAll('.toast[data-autoshow="true"]').forEach((element) => {
        Toast.getOrCreateInstance(element).show();
    });

    if (!window.blfToast) {
        window.blfToast = (message, tone = 'success') => {
            const container = document.querySelector('.toast-container');
            if (!container) {
                return;
            }
            const bgClass = tone === 'danger' ? 'text-bg-danger' : 'text-bg-success';
            const iconClass = tone === 'danger' ? 'bi-exclamation-triangle' : 'bi-check-circle';
            const el = document.createElement('div');
            el.className = `toast align-items-center ${bgClass} border-0`;
            el.setAttribute('role', 'status');
            el.setAttribute('data-bs-delay', tone === 'danger' ? '5500' : '4000');

            const row = document.createElement('div');
            row.className = 'd-flex';

            const body = document.createElement('div');
            body.className = 'toast-body small';
            const icon = document.createElement('i');
            icon.className = `bi ${iconClass} me-1`;
            body.appendChild(icon);
            body.appendChild(document.createTextNode(String(message || '')));

            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'btn-close btn-close-white me-2 m-auto';
            btn.setAttribute('data-bs-dismiss', 'toast');
            btn.setAttribute('aria-label', 'Close');

            row.appendChild(body);
            row.appendChild(btn);
            el.appendChild(row);
            container.appendChild(el);

            el.addEventListener('hidden.bs.toast', () => el.remove(), { once: true });
            Toast.getOrCreateInstance(el).show();
        };
    }
}
