<div
    class="modal fade"
    id="blfCameraDetectorModal"
    tabindex="-1"
    aria-labelledby="blfCameraDetectorLabel"
    aria-hidden="true"
    data-detect-url="{{ route('api.images.detect') }}"
    style="z-index: 1065;"
>
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg overflow-hidden" style="border-radius: 1rem;">
            <div class="modal-header bg-white border-bottom py-3 px-4">
                <div class="d-flex align-items-center gap-3 min-w-0">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-3 flex-shrink-0" style="width: 38px; height: 38px; background: #eff6ff; color: #1d4ed8;">
                        <i class="bi bi-camera fs-5" aria-hidden="true"></i>
                    </span>
                    <div class="min-w-0">
                        <h2 class="modal-title h6 fw-bold text-navy mb-0" id="blfCameraDetectorLabel">{{ __('Item Camera Capture') }}</h2>
                        <div class="text-secondary text-truncate" style="font-size: 0.78rem;">{{ __('Point at the item to capture a clear photo and auto-fill category details.') }}</div>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
            </div>

            <div class="modal-body p-3 p-md-4 bg-white">
                <div id="cameraErrorAlert" class="alert alert-warning small d-none mb-3 rounded-3"></div>

                <div class="row g-3 g-md-4 align-items-stretch">
                    <div class="col-lg-7 d-flex flex-column">
                        <div id="cameraStage" class="blf-cam-stage w-100">
                            <span id="cameraStagePill" class="blf-cam-pill d-none">
                                <span id="cameraStageDot" class="blf-cam-dot"></span>
                                <span id="cameraStagePillText">{{ __('Live') }}</span>
                            </span>

                            <video id="cameraPreviewVideo" autoplay playsinline muted class="w-100 h-100 d-none" style="object-fit: contain;"></video>
                            <canvas id="cameraLiveHudCanvas" class="position-absolute top-0 start-0 w-100 h-100 d-none" style="pointer-events: none; z-index: 3;"></canvas>
                            <canvas id="cameraOverlayCanvas" class="w-100 h-100 d-none" style="object-fit: contain;"></canvas>

                            <div id="cameraPlaceholder" class="text-center text-white text-opacity-75 p-4 small">
                                <i class="bi bi-camera-video fs-1 d-block mb-2 opacity-50" aria-hidden="true"></i>
                                <div class="fw-medium text-white mb-1">{{ __('Starting camera...') }}</div>
                                <div style="font-size: 0.76rem; opacity: 0.8;">{{ __('Allow webcam permission or upload a photo from your device.') }}</div>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-3">
                            <div class="d-flex align-items-center gap-2">
                                <button type="button" id="cameraCaptureBtn" class="btn btn-sm btn-primary rounded-pill px-3 py-2 fw-medium">
                                    <i class="bi bi-camera-fill me-1" aria-hidden="true"></i>{{ __('Capture Photo') }}
                                </button>
                                <button type="button" id="cameraRetakeBtn" class="btn btn-sm btn-light border rounded-pill px-3 py-2 fw-medium d-none">
                                    <i class="bi bi-arrow-counterclockwise me-1" aria-hidden="true"></i>{{ __('Retake') }}
                                </button>
                            </div>

                            <div class="d-flex align-items-center gap-1 flex-wrap">
                                <button type="button" id="cameraLiveToggleBtn" class="btn btn-sm btn-outline-secondary rounded-pill px-2 py-1" style="font-size: 0.78rem;">
                                    <i class="bi bi-eye me-1" aria-hidden="true"></i>{{ __('Auto-Scan: OFF') }}
                                </button>
                                <button type="button" id="cameraSwitchBtn" class="btn btn-sm btn-light border rounded-pill px-2 py-1" title="{{ __('Switch Camera') }}" style="font-size: 0.78rem;">
                                    <i class="bi bi-arrow-repeat" aria-hidden="true"></i>
                                    <span class="d-none d-sm-inline ms-1">{{ __('Flip') }}</span>
                                </button>
                                <label class="btn btn-sm btn-light border rounded-pill px-2 py-1 mb-0" title="{{ __('Choose photo or mobile camera') }}" style="font-size: 0.78rem; cursor: pointer;">
                                    <i class="bi bi-upload me-1" aria-hidden="true"></i>{{ __('Upload') }}
                                    <input type="file" id="cameraFallbackInput" accept="image/*" capture="environment" class="d-none">
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-5 d-flex flex-column">
                        <div class="border rounded-3 p-3 flex-grow-1 d-flex flex-column justify-content-between" style="background: #f8fafc;">
                            <div>
                                <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                                    <span class="small fw-semibold text-navy">{{ __('Detected Item') }}</span>
                                    <span id="cameraModelBadge" class="badge rounded-pill bg-white text-secondary border text-truncate" style="font-size: 0.7rem; max-width: 130px;">{{ __('Standby') }}</span>
                                </div>

                                <div id="cameraDetectionStatus" class="small text-secondary mb-3">
                                    {{ __('Center the item in view, then capture a crisp photo.') }}
                                </div>

                                <div id="cameraDetectionsList" class="d-flex flex-column gap-2"></div>
                            </div>

                            <div class="mt-3 pt-2 border-top text-secondary d-flex align-items-start gap-2" style="font-size: 0.74rem;">
                                <i class="bi bi-lightbulb text-warning mt-1 flex-shrink-0" aria-hidden="true"></i>
                                <span>{{ __('Tip: Hold one item centered against a plain background with good lighting.') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer bg-light border-top px-4 py-3 d-flex justify-content-between align-items-center">
                <button type="button" class="btn btn-sm btn-light border rounded-pill px-3" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                <button type="button" id="cameraUsePhotoBtn" class="btn btn-sm btn-primary rounded-pill px-4 fw-medium" disabled>
                    <i class="bi bi-check2-circle me-1" aria-hidden="true"></i>{{ __('Use This Photo') }}
                </button>
            </div>
        </div>
    </div>
</div>
