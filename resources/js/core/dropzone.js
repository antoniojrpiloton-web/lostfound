function formatBytes(bytes) {
    if (!bytes) return '0 B';
    const units = ['B', 'KB', 'MB', 'GB'];
    const i = Math.min(Math.floor(Math.log(bytes) / Math.log(1024)), units.length - 1);
    return `${(bytes / (1024 ** i)).toFixed(i === 0 ? 0 : 1)} ${units[i]}`;
}

export function initDropzones() {
    document.querySelectorAll('[data-dropzone-root]').forEach((root) => {
        if (root.dataset.dropzoneInitialized === '1') {
            return;
        }

        const area = root.querySelector('[data-dropzone-area]');
        const input = root.querySelector('[data-dropzone-input]');
        const previews = root.querySelector('[data-dropzone-previews]');
        if (!area || !input || !previews) {
            return;
        }
        root.dataset.dropzoneInitialized = '1';

        const isMultiple = input.hasAttribute('multiple');
        const maxFiles = parseInt(root.getAttribute('data-max-files') || '0', 10);
        const maxFileBytes = parseInt(root.getAttribute('data-max-bytes') || String(5 * 1024 * 1024), 10);
        const acceptRaw = (input.getAttribute('accept') || '')
            .split(',')
            .map((token) => token.trim().toLowerCase())
            .filter(Boolean);
        const validateUrl = root.getAttribute('data-validate-url') || '';
        const detectUrl = root.getAttribute('data-detect-url') || '';
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        const validationCache = new WeakMap();
        const detectionCache = new WeakMap();
        const objectUrls = [];
        let storedFiles = [];
        let noticeMessage = '';

        const escapeHtml = (value) => String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');

        const buildStatusHtml = (state) => {
            if (!state) return '';
            if (state.loading) {
                return '<div class="mt-1 small text-primary"><span class="spinner-border spinner-border-sm me-1" style="width:0.7rem;height:0.7rem;"></span>Checking clarity &amp; subject...</div>';
            }
            if (state.status === 'passed') {
                const conf = state.metrics?.object_confidence ? ` · Subject ${state.metrics.object_confidence}%` : '';
                return `<div class="mt-1 small text-success fw-medium"><i class="bi bi-check-circle-fill me-1"></i>Clear &amp; recognizable${escapeHtml(conf)}</div>`;
            }
            if (state.status === 'rejected') {
                const reason = (state.messages && state.messages.length > 0)
                    ? state.messages.join(' ')
                    : 'Photo rejected. Please upload a clearer photo of the item.';
                return `<div class="mt-1 small text-danger fw-medium"><i class="bi bi-exclamation-octagon-fill me-1"></i>${escapeHtml(reason)}</div>`;
            }
            if (state.status === 'review') {
                const reason = (state.messages && state.messages.length > 0)
                    ? state.messages.join(' ')
                    : 'Borderline quality — will require manual review.';
                return `<div class="mt-1 small text-warning-emphasis fw-medium"><i class="bi bi-exclamation-triangle-fill me-1"></i>${escapeHtml(reason)}</div>`;
            }
            return '';
        };

        const runLiveValidation = async (file) => {
            if (!validateUrl || !file.type || !file.type.startsWith('image/')) {
                return;
            }
            if (validationCache.has(file)) {
                return;
            }

            validationCache.set(file, { loading: true });
            renderPreviews();

            try {
                const fd = new FormData();
                fd.append('image', file);
                const form = root.closest('form');
                const categoryInput = form?.querySelector('[name="category_id"]');
                if (categoryInput && categoryInput.value) {
                    fd.append('category_id', categoryInput.value);
                }

                const response = await fetch(validateUrl, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: fd,
                });

                if (!response.ok) {
                    validationCache.set(file, {
                        loading: false,
                        status: 'review',
                        messages: ['Unable to pre-check image quality right now.'],
                    });
                } else {
                    const data = await response.json();
                    validationCache.set(file, {
                        loading: false,
                        status: data.status || 'review',
                        messages: Array.isArray(data.messages) ? data.messages : [],
                        metrics: data.metrics || {},
                    });
                }
            } catch (_) {
                validationCache.set(file, {
                    loading: false,
                    status: 'review',
                    messages: [],
                });
            }

            renderPreviews();
        };

        const syncInput = () => {
            try {
                const dt = new DataTransfer();
                storedFiles.forEach((file) => dt.items.add(file));
                input.files = dt.files;
            } catch (_) {
            }
        };

        const syncQualityBanner = () => {
            const warnings = [];
            storedFiles.forEach((file) => {
                const state = validationCache.get(file);
                if (state && !state.loading && (state.status === 'rejected' || state.status === 'review')) {
                    warnings.push({
                        name: file.name,
                        status: state.status,
                        messages: Array.isArray(state.messages) ? state.messages : [],
                    });
                }
            });

            root.blfQualityWarnings = warnings;
            root.dispatchEvent(new CustomEvent('blf:quality-changed', { bubbles: true, detail: { warnings } }));

            let banner = root.querySelector('[data-dropzone-quality-banner]');
            if (warnings.length === 0) {
                if (banner) banner.remove();
                return;
            }

            if (!banner) {
                banner = document.createElement('div');
                banner.setAttribute('data-dropzone-quality-banner', '');
                banner.className = 'alert alert-warning d-flex align-items-start gap-2 mt-2 mb-0 py-2 px-3 small';
                banner.style.borderRadius = '0.65rem';
                previews.insertAdjacentElement('afterend', banner);
            }

            const hasRejected = warnings.some((w) => w.status === 'rejected');
            const reasons = [...new Set(warnings.flatMap((w) => w.messages).filter(Boolean))];
            const reasonSummary = reasons.length > 0 ? ` (${reasons.join(' ')})` : '';

            banner.innerHTML = `
                <i class="bi bi-exclamation-triangle-fill text-warning-emphasis fs-6 flex-shrink-0 mt-1" aria-hidden="true"></i>
                <div>
                    <div class="fw-semibold text-warning-emphasis">${hasRejected ? 'Low Image Quality Detected — Predictions May Be Inaccurate' : 'Borderline Image Quality — Match Accuracy May Vary'}</div>
                    <div class="text-body-secondary mt-1">
                        One or more selected photos may be blurry, too dark, overexposed, or have an unclear subject${escapeHtml(reasonSummary)}.
                        Visual search results and AI similarity scores may contain inaccurate matches — for best results, use a sharp, well-lit photo focused on the item.
                    </div>
                </div>
            `;
        };

        const syncNoticeBanner = () => {
            let notice = root.querySelector('[data-dropzone-notice]');
            if (!noticeMessage) {
                if (notice) notice.remove();
                return;
            }
            if (!notice) {
                notice = document.createElement('div');
                notice.setAttribute('data-dropzone-notice', '');
                notice.className = 'alert alert-warning py-2 px-3 small mt-2 mb-0 d-flex align-items-center justify-content-between gap-2';
                previews.insertAdjacentElement('afterend', notice);
            }
            notice.innerHTML = `<span><i class="bi bi-exclamation-triangle me-1" aria-hidden="true"></i>${escapeHtml(noticeMessage)}</span>`;
        };

        const isAcceptedFile = (file) => {
            if (acceptRaw.length === 0) {
                return true;
            }
            const mime = (file.type || '').toLowerCase();
            const ext = '.' + (file.name.split('.').pop() || '').toLowerCase();
            return acceptRaw.some((rule) => {
                if (rule.startsWith('.')) {
                    return ext === rule;
                }
                if (rule.endsWith('/*')) {
                    return mime.startsWith(rule.slice(0, -1));
                }
                if (rule === 'image/jpeg' && (ext === '.jpg' || ext === '.jpeg')) {
                    return mime === 'image/jpeg' || mime === '';
                }
                if (rule === 'image/png' && ext === '.png') {
                    return mime === 'image/png' || mime === '';
                }
                if (rule === 'image/webp' && ext === '.webp') {
                    return mime === 'image/webp' || mime === '';
                }
                if (rule === 'application/pdf' && ext === '.pdf') {
                    return mime === 'application/pdf' || mime === '';
                }
                return mime === rule;
            });
        };

        const renderPreviews = () => {
            while (objectUrls.length > 0) {
                URL.revokeObjectURL(objectUrls.pop());
            }
            previews.innerHTML = '';
            storedFiles.forEach((file, index) => {
                const state = validationCache.get(file);
                const item = document.createElement('div');
                item.className = 'blf-dropzone-item';
                if (state && !state.loading && state.status === 'rejected') {
                    item.classList.add('border-danger', 'bg-danger-subtle');
                } else if (state && !state.loading && state.status === 'passed') {
                    item.classList.add('border-success');
                } else if (state && !state.loading && state.status === 'review') {
                    item.classList.add('border-warning');
                }

                if (file.type && file.type.startsWith('image/')) {
                    const img = document.createElement('img');
                    img.className = 'blf-dropzone-thumb';
                    img.alt = file.name;
                    const objectUrl = URL.createObjectURL(file);
                    objectUrls.push(objectUrl);
                    img.src = objectUrl;
                    item.appendChild(img);
                } else {
                    const icon = document.createElement('div');
                    icon.className = 'blf-dropzone-file-icon';
                    icon.innerHTML = '<i class="bi bi-file-earmark-pdf"></i>';
                    item.appendChild(icon);
                }

                const meta = document.createElement('div');
                meta.className = 'blf-dropzone-meta';
                const detState = detectionCache.get(file);
                const detHtml = detState && Array.isArray(detState.detections) && detState.detections.length > 0
                    ? `<div class="mt-1 d-flex flex-wrap gap-1">${detState.detections.slice(0, 2).map((d) => `<span class="badge bg-primary-subtle text-primary border" style="font-size:0.68rem; white-space:normal; text-align:left; line-height:1.25; max-width:100%;">YOLO: ${escapeHtml(d.label)} (${d.confidence_pct}%)</span>`).join('')}</div>`
                    : '';
                meta.innerHTML = `
                    <div class="blf-dropzone-name" title="${escapeHtml(file.name)}">${escapeHtml(file.name)}</div>
                    <div class="blf-dropzone-size">${formatBytes(file.size)}</div>
                    ${buildStatusHtml(state)}
                    ${detHtml}
                `;
                item.appendChild(meta);

                const removeBtn = document.createElement('button');
                removeBtn.type = 'button';
                removeBtn.className = 'blf-dropzone-remove';
                removeBtn.setAttribute('aria-label', `Remove ${file.name}`);
                removeBtn.innerHTML = '&times;';
                removeBtn.addEventListener('click', (event) => {
                    event.preventDefault();
                    event.stopPropagation();
                    storedFiles.splice(index, 1);
                    noticeMessage = '';
                    syncInput();
                    renderPreviews();
                });
                item.appendChild(removeBtn);

                previews.appendChild(item);
            });

            syncNoticeBanner();
            syncQualityBanner();
        };

        const runYoloDetection = async (file) => {
            if (!detectUrl || !file.type || !file.type.startsWith('image/') || detectionCache.has(file)) {
                return;
            }
            detectionCache.set(file, { loading: true });
            try {
                const fd = new FormData();
                fd.append('image', file);
                const response = await fetch(detectUrl, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: fd,
                });
                if (response.ok) {
                    const data = await response.json();
                    detectionCache.set(file, {
                        loading: false,
                        detections: Array.isArray(data.detections) ? data.detections : [],
                        suggestedCategory: data.suggested_category || null,
                    });
                    if (data.suggested_category?.id) {
                        const form = root.closest('form');
                        const catSelect = form?.querySelector('[name="category_id"]');
                        if (catSelect && !catSelect.value) {
                            const opt = new Option(data.suggested_category.label || data.suggested_category.slug, String(data.suggested_category.id), true, true);
                            catSelect.appendChild(opt);
                            catSelect.dispatchEvent(new Event('change', { bubbles: true }));
                        }
                    }
                    renderPreviews();
                }
            } catch (_) {
            }
        };

        const addFiles = (fileList) => {
            const incoming = Array.from(fileList || []);
            if (incoming.length === 0) {
                return;
            }

            noticeMessage = '';
            const accepted = [];
            const rejectedNotes = [];

            incoming.forEach((file) => {
                if (!isAcceptedFile(file)) {
                    rejectedNotes.push(`${file.name} has an unsupported file type.`);
                    return;
                }
                if (maxFileBytes > 0 && file.size > maxFileBytes) {
                    rejectedNotes.push(`${file.name} exceeds ${formatBytes(maxFileBytes)}.`);
                    return;
                }
                const alreadyAdded = storedFiles.some(
                    (existing) => existing.name === file.name && existing.size === file.size && existing.lastModified === file.lastModified
                );
                if (!alreadyAdded) {
                    accepted.push(file);
                }
            });

            if (isMultiple) {
                storedFiles = [...storedFiles, ...accepted];
                if (maxFiles > 0 && storedFiles.length > maxFiles) {
                    rejectedNotes.push(`Only up to ${maxFiles} files can be attached.`);
                    storedFiles = storedFiles.slice(0, maxFiles);
                }
            } else if (accepted.length > 0) {
                storedFiles = [accepted[0]];
            }

            if (rejectedNotes.length > 0) {
                noticeMessage = rejectedNotes.join(' ');
            }

            syncInput();
            renderPreviews();
            storedFiles.forEach((file) => {
                runLiveValidation(file);
                runYoloDetection(file);
            });
        };

        root.blfAddFiles = (incoming) => addFiles(incoming);

        area.addEventListener('click', (event) => {
            if (event.target !== input) {
                input.click();
            }
        });

        input.addEventListener('change', () => {
            if (!input.files || input.files.length === 0) {
                return;
            }
            addFiles(input.files);
        });

        input.addEventListener('blf:sync-files', () => {
            storedFiles = Array.from(input.files || []);
            noticeMessage = '';
            renderPreviews();
            storedFiles.forEach((file) => {
                runLiveValidation(file);
                runYoloDetection(file);
            });
        });

        ['dragenter', 'dragover'].forEach((eventName) => {
            area.addEventListener(eventName, (event) => {
                event.preventDefault();
                event.stopPropagation();
                area.classList.add('is-dragover');
            });
        });

        ['dragleave', 'drop'].forEach((eventName) => {
            area.addEventListener(eventName, (event) => {
                event.preventDefault();
                event.stopPropagation();
                area.classList.remove('is-dragover');
            });
        });

        area.addEventListener('drop', (event) => {
            const files = event.dataTransfer?.files;
            if (files && files.length > 0) {
                addFiles(files);
            }
        });
    });
}
