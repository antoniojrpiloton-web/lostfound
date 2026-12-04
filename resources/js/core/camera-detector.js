export function initCameraDetector() {
    const modalEl = document.getElementById('blfCameraDetectorModal');
    if (!modalEl || !window.bootstrap) {
        return;
    }

    const detectUrl = modalEl.getAttribute('data-detect-url') || '/api/images/detect';
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const stageEl = document.getElementById('cameraStage');
    const stagePillEl = document.getElementById('cameraStagePill');
    const stageDotEl = document.getElementById('cameraStageDot');
    const stagePillTextEl = document.getElementById('cameraStagePillText');
    const videoEl = document.getElementById('cameraPreviewVideo');
    const liveHudEl = document.getElementById('cameraLiveHudCanvas');
    const canvasEl = document.getElementById('cameraOverlayCanvas');
    const placeholderEl = document.getElementById('cameraPlaceholder');
    const errorEl = document.getElementById('cameraErrorAlert');
    const captureBtn = document.getElementById('cameraCaptureBtn');
    const liveToggleBtn = document.getElementById('cameraLiveToggleBtn');
    const switchBtn = document.getElementById('cameraSwitchBtn');
    const retakeBtn = document.getElementById('cameraRetakeBtn');
    const fallbackInput = document.getElementById('cameraFallbackInput');
    const statusEl = document.getElementById('cameraDetectionStatus');
    const detectionsListEl = document.getElementById('cameraDetectionsList');
    const modelBadgeEl = document.getElementById('cameraModelBadge');
    const usePhotoBtn = document.getElementById('cameraUsePhotoBtn');
    const modal = window.bootstrap.Modal.getOrCreateInstance(modalEl);

    let activeDropzoneRoot = null;
    let stream = null;
    let facingMode = 'environment';
    let liveRunning = false;
    let liveTimer = null;
    let liveBusy = false;
    let lastCapturedFile = null;
    let lastSuggestedCategory = null;

    const escapeHtml = (value) => String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');

    const setStagePill = (mode, text) => {
        if (!stagePillEl || !stageDotEl || !stagePillTextEl) return;
        if (!mode) {
            stagePillEl.classList.add('d-none');
            return;
        }
        stagePillEl.classList.remove('d-none');
        stageDotEl.className = `blf-cam-dot ${mode === 'live' ? 'is-live' : mode === 'captured' ? 'is-captured' : ''}`;
        stagePillTextEl.textContent = text;
    };

    const setStatusBadge = (text, toneClass = 'bg-white text-secondary border') => {
        if (!modelBadgeEl) return;
        modelBadgeEl.className = `badge rounded-pill text-truncate ${toneClass}`;
        modelBadgeEl.textContent = text;
    };

    const clearLiveHud = () => {
        if (!liveHudEl) return;
        const ctx = liveHudEl.getContext('2d');
        if (ctx) {
            ctx.clearRect(0, 0, liveHudEl.width, liveHudEl.height);
        }
    };

    const drawLiveHudBoxes = (detections) => {
        if (!liveHudEl || !stageEl || !videoEl || videoEl.classList.contains('d-none')) {
            return;
        }
        const stageW = stageEl.clientWidth || 0;
        const stageH = stageEl.clientHeight || 0;
        if (stageW <= 0 || stageH <= 0) return;

        if (liveHudEl.width !== stageW || liveHudEl.height !== stageH) {
            liveHudEl.width = stageW;
            liveHudEl.height = stageH;
        }

        const ctx = liveHudEl.getContext('2d');
        if (!ctx) return;
        ctx.clearRect(0, 0, stageW, stageH);

        const vw = videoEl.videoWidth || 640;
        const vh = videoEl.videoHeight || 480;
        const vRect = videoEl.getBoundingClientRect();
        const sRect = stageEl.getBoundingClientRect();
        const scale = Math.min(vRect.width / vw, vRect.height / vh);
        const drawW = vw * scale;
        const drawH = vh * scale;
        const offsetX = (vRect.left - sRect.left) + (vRect.width - drawW) / 2;
        const offsetY = (vRect.top - sRect.top) + (vRect.height - drawH) / 2;

        detections.forEach((det) => {
            const norm = Array.isArray(det.bbox_norm) ? det.bbox_norm : [];
            if (norm.length !== 4) return;
            const [nx1, ny1, nx2, ny2] = norm;
            const x = offsetX + nx1 * drawW;
            const y = offsetY + ny1 * drawH;
            const bw = Math.max(8, (nx2 - nx1) * drawW);
            const bh = Math.max(8, (ny2 - ny1) * drawH);

            ctx.fillStyle = 'rgba(34, 197, 94, 0.12)';
            ctx.fillRect(x, y, bw, bh);

            ctx.lineWidth = 2.5;
            ctx.strokeStyle = '#22c55e';
            ctx.strokeRect(x, y, bw, bh);

            // Crisp corner brackets
            const corner = Math.min(18, bw * 0.25, bh * 0.25);
            ctx.lineWidth = 4;
            ctx.strokeStyle = '#16a34a';
            ctx.beginPath();
            ctx.moveTo(x, y + corner); ctx.lineTo(x, y); ctx.lineTo(x + corner, y);
            ctx.moveTo(x + bw - corner, y); ctx.lineTo(x + bw, y); ctx.lineTo(x + bw, y + corner);
            ctx.moveTo(x, y + bh - corner); ctx.lineTo(x, y + bh); ctx.lineTo(x + corner, y + bh);
            ctx.moveTo(x + bw - corner, y + bh); ctx.lineTo(x + bw, y + bh); ctx.lineTo(x + bw, y + bh - corner);
            ctx.stroke();

            const labelText = `${det.label || det.raw_class || 'Object'} (${det.confidence_pct || 0}%)`;
            ctx.font = 'bold 13px system-ui, sans-serif';
            const tw = ctx.measureText(labelText).width;
            const boxH = 22;
            const ly = y >= boxH ? y - boxH : y;

            ctx.fillStyle = '#16a34a';
            ctx.fillRect(x, ly, tw + 14, boxH);
            ctx.fillStyle = '#ffffff';
            ctx.fillText(labelText, x + 7, ly + 15);
        });
    };

    const stopLiveDetection = () => {
        liveRunning = false;
        if (liveTimer) {
            clearTimeout(liveTimer);
            liveTimer = null;
        }
        clearLiveHud();
        liveHudEl?.classList.add('d-none');
        if (liveToggleBtn) {
            liveToggleBtn.classList.remove('btn-success', 'text-white');
            liveToggleBtn.classList.add('btn-outline-secondary');
            liveToggleBtn.innerHTML = '<i class="bi bi-eye me-1" aria-hidden="true"></i>Auto-Scan: OFF';
        }
        if (stream) {
            setStagePill('idle', 'Camera Ready');
        }
    };

    const stopCameraStream = () => {
        stopLiveDetection();
        setStagePill(null, '');
        if (stream) {
            stream.getTracks().forEach((track) => track.stop());
            stream = null;
        }
        if (videoEl) {
            videoEl.srcObject = null;
            videoEl.classList.add('d-none');
        }
    };

    const showError = (msg) => {
        if (!errorEl) return;
        errorEl.textContent = msg;
        errorEl.classList.remove('d-none');
    };

    const clearError = () => {
        if (!errorEl) return;
        errorEl.textContent = '';
        errorEl.classList.add('d-none');
    };

    const setLiveButtonsEnabled = (enabled) => {
        if (captureBtn) captureBtn.disabled = !enabled;
        if (liveToggleBtn) liveToggleBtn.disabled = !enabled;
        if (switchBtn) switchBtn.disabled = !enabled;
    };

    const startCameraStream = async () => {
        clearError();
        if (canvasEl) canvasEl.classList.add('d-none');
        if (retakeBtn) retakeBtn.classList.add('d-none');
        setLiveButtonsEnabled(false);

        const isLocal = ['localhost', '127.0.0.1', '::1'].includes(window.location.hostname);
        if (!window.isSecureContext && !isLocal) {
            placeholderEl?.classList.remove('d-none');
            showError(
                `Browser blocked live webcam because "${window.location.origin}" is HTTP (not HTTPS/localhost). ` +
                `Fix in Chrome/Edge: open chrome://flags/#unsafely-treat-insecure-origin-as-secure, enable it, add "${window.location.origin}", and relaunch — OR click "Upload" below.`
            );
            return;
        }

        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            placeholderEl?.classList.remove('d-none');
            showError('Live browser webcam API is unavailable on this browser/device. Use "Upload" below to select a photo.');
            return;
        }

        stopCameraStream();
        try {
            try {
                stream = await navigator.mediaDevices.getUserMedia({
                    video: { facingMode: { ideal: facingMode }, width: { ideal: 1280 }, height: { ideal: 720 } },
                    audio: false,
                });
            } catch (_) {
                stream = await navigator.mediaDevices.getUserMedia({ video: true, audio: false });
            }

            if (videoEl) {
                videoEl.classList.remove('d-none');
                videoEl.srcObject = stream;
                await videoEl.play().catch(() => {});
            }
            placeholderEl?.classList.add('d-none');
            setLiveButtonsEnabled(true);
            startLiveDetection();
        } catch (err) {
            placeholderEl?.classList.remove('d-none');
            showError(`Webcam access blocked or not found (${err?.name || 'Error'}: ${err?.message || 'unavailable'}). Use "Device Cam / Photo" below as fallback.`);
        }
    };

    const drawBoxesOnCanvas = (sourceEl, srcW, srcH, detections) => {
        if (!canvasEl) return;
        const ctx = canvasEl.getContext('2d');
        if (!ctx) return;

        canvasEl.width = srcW;
        canvasEl.height = srcH;
        ctx.clearRect(0, 0, srcW, srcH);
        ctx.drawImage(sourceEl, 0, 0, srcW, srcH);

        detections.forEach((det, idx) => {
            const box = Array.isArray(det.bbox) ? det.bbox : [];
            if (box.length !== 4) return;
            const [x1, y1, x2, y2] = box;
            const bw = Math.max(4, x2 - x1);
            const bh = Math.max(4, y2 - y1);
            const color = idx === 0 ? '#16a34a' : '#2563eb';

            ctx.lineWidth = Math.max(3, Math.round(srcW / 240));
            ctx.strokeStyle = color;
            ctx.strokeRect(x1, y1, bw, bh);

            const labelText = `${det.label || det.raw_class || 'Object'} (${det.confidence_pct || 0}%)`;
            const fontSize = Math.max(14, Math.round(srcW / 42));
            ctx.font = `bold ${fontSize}px system-ui, sans-serif`;
            const metrics = ctx.measureText(labelText);
            const padX = 8;
            const boxH = fontSize + 10;
            const ly = Math.max(0, y1 - boxH);

            ctx.fillStyle = color;
            ctx.fillRect(x1, ly, metrics.width + padX * 2, boxH);
            ctx.fillStyle = '#ffffff';
            ctx.fillText(labelText, x1 + padX, ly + fontSize + 2);
        });
    };

    const renderDetectionPanel = (data) => {
        const detections = Array.isArray(data.detections) ? data.detections : [];
        lastSuggestedCategory = data.suggested_category || null;

        if (!data.available) {
            setStatusBadge('Unavailable', 'bg-warning-subtle text-warning-emphasis border');
            if (statusEl) {
                statusEl.innerHTML = `<span class="text-warning-emphasis"><i class="bi bi-exclamation-triangle me-1"></i>${escapeHtml(data.reason || 'Auto-detection is currently unavailable.')}</span>`;
            }
            if (detectionsListEl) detectionsListEl.innerHTML = '';
            return;
        }

        if (detections.length === 0) {
            setStatusBadge(liveRunning ? 'Scanning' : 'Standby', 'bg-white text-secondary border');
            if (statusEl) {
                statusEl.innerHTML = '<span class="text-secondary">Hold one item centered in the frame. You can still capture and upload any photo manually.</span>';
            }
            if (detectionsListEl) detectionsListEl.innerHTML = '';
            return;
        }

        const count = detections.length;
        setStatusBadge(count === 1 ? '1 Match' : `${count} Matches`, 'bg-success-subtle text-success border');

        if (statusEl) {
            statusEl.innerHTML = `<span class="text-success fw-medium"><i class="bi bi-check-circle-fill me-1"></i>${count === 1 ? 'Item recognized automatically' : `${count} items recognized`}</span>`;
        }

        if (detectionsListEl) {
            detectionsListEl.innerHTML = detections.map((det) => {
                const pct = Math.min(100, Math.max(0, Number(det.confidence_pct || 0)));
                return `
                    <div class="blf-cam-result-card">
                        <div class="d-flex justify-content-between align-items-center gap-2">
                            <span class="fw-semibold text-navy" style="font-size: 0.92rem;">${escapeHtml(det.label)}</span>
                            <span class="badge rounded-pill bg-success-subtle text-success fw-semibold">${pct}%</span>
                        </div>
                        <div class="blf-cam-score-bar" aria-hidden="true">
                            <div class="blf-cam-score-fill" style="width: ${pct}%;"></div>
                        </div>
                        ${det.category_label ? `<div class="text-secondary mt-2 d-flex align-items-center gap-1" style="font-size: 0.75rem;"><i class="bi bi-tag text-primary" aria-hidden="true"></i><span>${escapeHtml(det.category_label)}</span></div>` : ''}
                    </div>
                `;
            }).join('');
        }
    };

    const runDetectOnBlob = async (blob, fileName, drawSourceEl, srcW, srcH, keepLive = false) => {
        setStatusBadge('Analyzing...', 'bg-primary-subtle text-primary border');
        if (statusEl) {
            statusEl.innerHTML = '<span class="text-primary"><span class="spinner-border spinner-border-sm me-1"></span>Checking photo details...</span>';
        }

        const file = new File([blob], fileName, { type: blob.type || 'image/jpeg', lastModified: Date.now() });
        if (!keepLive) {
            lastCapturedFile = file;
            if (usePhotoBtn) usePhotoBtn.disabled = false;
            setStagePill('captured', 'Captured');
        }

        const fd = new FormData();
        fd.append('image', file);

        try {
            const response = await fetch(detectUrl, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: fd,
            });
            const data = await response.json();
            drawBoxesOnCanvas(drawSourceEl, srcW, srcH, Array.isArray(data.detections) ? data.detections : []);
            if (!keepLive && canvasEl) {
                videoEl?.classList.add('d-none');
                canvasEl.classList.remove('d-none');
                retakeBtn?.classList.remove('d-none');
            }
            renderDetectionPanel(data);
        } catch (_) {
            setStatusBadge('Error', 'bg-danger-subtle text-danger border');
            if (statusEl) {
                statusEl.innerHTML = '<span class="text-danger">Could not analyze photo right now. You can still attach it manually.</span>';
            }
        }
    };

    const captureFrameBlob = () => new Promise((resolve) => {
        if (!videoEl || !videoEl.videoWidth || !videoEl.videoHeight) {
            resolve(null);
            return;
        }
        const temp = document.createElement('canvas');
        temp.width = videoEl.videoWidth;
        temp.height = videoEl.videoHeight;
        const ctx = temp.getContext('2d');
        ctx.drawImage(videoEl, 0, 0, temp.width, temp.height);
        temp.toBlob((blob) => resolve({ blob, width: temp.width, height: temp.height }), 'image/jpeg', 0.92);
    });

    captureBtn?.addEventListener('click', async () => {
        stopLiveDetection();
        const frame = await captureFrameBlob();
        if (!frame || !frame.blob) {
            showError('Camera frame is not ready yet. Ensure webcam permission is granted or use "Upload".');
            return;
        }
        await runDetectOnBlob(frame.blob, `camera-capture-${Date.now()}.jpg`, videoEl, frame.width, frame.height, false);
    });

    const runLiveTick = async () => {
        if (!liveRunning || !stream || !videoEl || videoEl.classList.contains('d-none')) {
            return;
        }
        if (!liveBusy && videoEl.videoWidth > 0 && videoEl.videoHeight > 0) {
            liveBusy = true;
            try {
                const frame = await captureFrameBlob();
                if (frame && frame.blob && liveRunning) {
                    const fd = new FormData();
                    fd.append('image', new File([frame.blob], 'live-frame.jpg', { type: 'image/jpeg' }));
                    const res = await fetch(detectUrl, {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                        body: fd,
                    });
                    if (res.ok && liveRunning) {
                        const data = await res.json();
                        drawLiveHudBoxes(Array.isArray(data.detections) ? data.detections : []);
                        renderDetectionPanel(data);
                    }
                }
            } catch (_) {
            } finally {
                liveBusy = false;
            }
        }
        if (liveRunning) {
            liveTimer = setTimeout(runLiveTick, 700);
        }
    };

    const startLiveDetection = () => {
        if (!stream || !videoEl || videoEl.classList.contains('d-none')) {
            showError('Auto-scan requires an active webcam stream.');
            return;
        }
        if (liveRunning) return;
        liveRunning = true;
        liveHudEl?.classList.remove('d-none');
        setStagePill('live', 'Auto-Scan');
        setStatusBadge('Scanning', 'bg-white text-secondary border');
        if (liveToggleBtn) {
            liveToggleBtn.classList.remove('btn-outline-secondary');
            liveToggleBtn.classList.add('btn-success', 'text-white');
            liveToggleBtn.innerHTML = '<i class="bi bi-eye-fill me-1" aria-hidden="true"></i>Auto-Scan: ON';
        }
        liveTimer = setTimeout(runLiveTick, 350);
    };

    liveToggleBtn?.addEventListener('click', () => {
        if (liveRunning) {
            stopLiveDetection();
            return;
        }
        startLiveDetection();
    });

    switchBtn?.addEventListener('click', () => {
        facingMode = facingMode === 'environment' ? 'user' : 'environment';
        startCameraStream();
    });

    retakeBtn?.addEventListener('click', () => {
        lastCapturedFile = null;
        if (usePhotoBtn) usePhotoBtn.disabled = true;
        canvasEl?.classList.add('d-none');
        retakeBtn.classList.add('d-none');
        if (stream && videoEl) {
            videoEl.classList.remove('d-none');
            startLiveDetection();
        } else {
            startCameraStream();
        }
    });

    fallbackInput?.addEventListener('change', () => {
        const file = fallbackInput.files?.[0];
        if (!file) return;
        const img = new Image();
        const url = URL.createObjectURL(file);
        img.onload = async () => {
            stopCameraStream();
            placeholderEl?.classList.add('d-none');
            await runDetectOnBlob(file, file.name || `device-cam-${Date.now()}.jpg`, img, img.naturalWidth, img.naturalHeight, false);
            URL.revokeObjectURL(url);
        };
        img.src = url;
    });

    usePhotoBtn?.addEventListener('click', () => {
        if (!lastCapturedFile || !activeDropzoneRoot) {
            modal.hide();
            return;
        }

        if (typeof activeDropzoneRoot.blfAddFiles === 'function') {
            activeDropzoneRoot.blfAddFiles([lastCapturedFile]);
        }

        if (lastSuggestedCategory && lastSuggestedCategory.id) {
            const form = activeDropzoneRoot.closest('form');
            const categorySelect = form?.querySelector('[name="category_id"]');
            if (categorySelect && !categorySelect.value) {
                const option = new Option(lastSuggestedCategory.label || lastSuggestedCategory.slug, String(lastSuggestedCategory.id), true, true);
                categorySelect.appendChild(option);
                categorySelect.dispatchEvent(new Event('change', { bubbles: true }));
            }
        }

        modal.hide();
    });

    document.addEventListener('click', (event) => {
        const trigger = event.target.closest('[data-camera-open]');
        if (!trigger) return;
        event.preventDefault();
        event.stopPropagation();

        activeDropzoneRoot = trigger.closest('[data-dropzone-root]');
        lastCapturedFile = null;
        lastSuggestedCategory = null;
        if (usePhotoBtn) usePhotoBtn.disabled = true;
        if (detectionsListEl) detectionsListEl.innerHTML = '';
        setStatusBadge('Standby', 'bg-white text-secondary border');
        setStagePill(null, '');
        if (statusEl) statusEl.textContent = 'Center the item in view, then capture a crisp photo.';
        modal.show();
    });

    modalEl.addEventListener('shown.bs.modal', () => {
        const backdrops = document.querySelectorAll('.modal-backdrop');
        if (backdrops.length > 1) {
            backdrops[backdrops.length - 1].style.zIndex = '1060';
        }
        startCameraStream();
    });

    modalEl.addEventListener('hidden.bs.modal', () => {
        stopCameraStream();
        canvasEl?.classList.add('d-none');
        if (document.querySelector('.modal.show')) {
            document.body.classList.add('modal-open');
        }
    });
}
