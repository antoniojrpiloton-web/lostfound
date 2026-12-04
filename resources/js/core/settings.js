import { http } from './http';

const STATUS_RESET_MS = 2500;

function setStatus(statusEl, text = '', tone = 'secondary') {
    if (!statusEl) {
        return;
    }

    if (statusEl._blfResetTimer) {
        clearTimeout(statusEl._blfResetTimer);
        statusEl._blfResetTimer = null;
    }

    statusEl.className = `small text-nowrap text-${tone}`;
    statusEl.textContent = text;

    if (text && tone === 'success') {
        statusEl._blfResetTimer = setTimeout(() => {
            statusEl.textContent = '';
        }, STATUS_RESET_MS);
    }
}

function syncBooleanLabel(form, labelEl, enabled) {
    if (!labelEl) {
        return;
    }

    const enabledLabel = form.dataset.enabledLabel || 'Enabled';
    const disabledLabel = form.dataset.disabledLabel || 'Disabled';

    labelEl.textContent = enabled ? enabledLabel : disabledLabel;
    labelEl.classList.toggle('text-primary', enabled);
    labelEl.classList.toggle('text-secondary', !enabled);
}

function extractErrorMessage(error) {
    const firstFieldError = error?.payload?.errors?.value?.[0];
    if (firstFieldError) {
        return firstFieldError;
    }

    return error?.message || 'Unable to update system setting.';
}

async function saveBooleanSetting(form) {
    const toggle = form.querySelector('[data-setting-toggle]');
    const label = form.querySelector('[data-setting-toggle-label]');
    const status = form.querySelector('[data-setting-status]');

    if (!toggle) {
        return;
    }

    const nextChecked = Boolean(toggle.checked);
    const previousChecked = !nextChecked;

    syncBooleanLabel(form, label, nextChecked);
    toggle.disabled = true;
    setStatus(status, 'Saving...', 'secondary');

    try {
        const payload = await http.put(form.action, { value: nextChecked ? '1' : '0' });
        const persisted = Boolean(payload?.setting?.value?.value ?? nextChecked);

        toggle.checked = persisted;
        syncBooleanLabel(form, label, persisted);
        setStatus(status, 'Saved', 'success');
        window.blfToast?.(payload?.message || 'System setting updated.', 'success');
    } catch (error) {
        toggle.checked = previousChecked;
        syncBooleanLabel(form, label, previousChecked);
        const message = extractErrorMessage(error);
        setStatus(status, 'Error', 'danger');
        window.blfToast?.(message, 'danger');
    } finally {
        toggle.disabled = false;
    }
}

async function saveScalarSetting(form) {
    const input = form.querySelector('[data-setting-input]');
    const submitBtn = form.querySelector('[data-setting-submit]');
    const status = form.querySelector('[data-setting-status]');

    if (!input) {
        return;
    }

    input.disabled = true;
    if (submitBtn) {
        submitBtn.disabled = true;
    }
    setStatus(status, 'Saving...', 'secondary');

    try {
        const payload = await http.put(form.action, { value: input.value });
        if (payload?.setting?.display_value !== undefined) {
            input.value = payload.setting.display_value;
        }
        setStatus(status, 'Saved', 'success');
        window.blfToast?.(payload?.message || 'System setting updated.', 'success');
    } catch (error) {
        const message = extractErrorMessage(error);
        setStatus(status, 'Error', 'danger');
        window.blfToast?.(message, 'danger');
    } finally {
        input.disabled = false;
        if (submitBtn) {
            submitBtn.disabled = false;
        }
    }
}

export function initSystemSettings(root = document) {
    const forms = root.querySelectorAll('[data-setting-form]');
    if (!forms.length) {
        return;
    }

    forms.forEach((form) => {
        if (form.dataset.blfSettingsBound === '1') {
            return;
        }
        form.dataset.blfSettingsBound = '1';

        const mode = form.dataset.settingForm;

        form.addEventListener('submit', (event) => {
            event.preventDefault();
            if (mode === 'boolean') {
                saveBooleanSetting(form);
            } else {
                saveScalarSetting(form);
            }
        });

        if (mode === 'boolean') {
            const toggle = form.querySelector('[data-setting-toggle]');
            toggle?.addEventListener('change', () => {
                saveBooleanSetting(form);
            });
        }
    });
}
