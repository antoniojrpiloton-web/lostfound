@props([
    'messages' => [],
    'sendUrl',
    'pollUrl',
    'referenceNo' => null,
    'method' => 'POST',
    'fieldName' => 'details',
    'canSend' => false,
    'allowAttachments' => false,
    'title' => null,
    'placeholder' => null,
    'submitLabel' => null,
    'closedNotice' => null,
    'chatId' => 'claimChatBox',
])

@php
    $chatTitle = $title ?? __('Messages');
    $inputPlaceholder = $placeholder ?? __('Write a message...');
    $buttonLabel = $submitLabel ?? __('Send');
    $closedText = $closedNotice ?? __('Conversation closed.');
    $initialCount = count($messages);

    $shortenFilename = static function (string $name, int $maxLength = 28): string {
        if (mb_strlen($name) <= $maxLength) {
            return $name;
        }
        $ext = pathinfo($name, PATHINFO_EXTENSION);
        $base = $ext !== '' ? mb_substr($name, 0, -(mb_strlen($ext) + 1)) : $name;
        $keepStart = max(8, (int) floor(($maxLength - mb_strlen($ext) - 4) * 0.65));
        $keepEnd = max(4, $maxLength - mb_strlen($ext) - 4 - $keepStart);

        return mb_substr($base, 0, $keepStart).'...'.mb_substr($base, -$keepEnd).($ext !== '' ? '.'.$ext : '');
    };
@endphp

@pushOnce('styles')
<style>
    .blf-claim-chat-launcher {
        position: fixed;
        right: 20px;
        bottom: 20px;
        z-index: 1055;
    }

    .blf-claim-chat-fab {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        border: 0;
        border-radius: 999px;
        padding: 0.68rem 1.1rem;
        background: #0d6efd;
        color: #ffffff;
        font-size: 0.85rem;
        font-weight: 600;
        box-shadow: 0 8px 24px rgba(13, 110, 253, 0.34);
        transition: transform 0.14s ease, box-shadow 0.14s ease, background-color 0.14s ease;
    }

    .blf-claim-chat-fab:hover {
        background: #0b5ed7;
        transform: translateY(-1px);
        box-shadow: 0 12px 28px rgba(13, 110, 253, 0.42);
        color: #ffffff;
    }

    .blf-claim-chat-window {
        position: fixed;
        right: 20px;
        bottom: 76px;
        width: 370px;
        max-width: calc(100vw - 24px);
        height: 495px;
        max-height: calc(100vh - 98px);
        z-index: 1056;
        display: flex;
        flex-direction: column;
        border-radius: 12px;
        overflow: hidden;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        box-shadow: 0 12px 32px rgba(15, 23, 42, 0.16);
    }

    .blf-claim-chat-window.is-hidden {
        display: none;
    }

    .blf-claim-chat-header {
        background: #ffffff;
        color: #0f172a;
        padding: 0.7rem 0.85rem;
        border-bottom: 1px solid #e2e8f0;
    }

    .blf-claim-chat-body {
        flex: 1 1 auto;
        overflow-y: auto;
        padding: 0.85rem;
        background: #ffffff;
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .blf-claim-chat-meta {
        font-size: 0.7rem;
        color: #64748b;
        margin-bottom: 0.2rem;
        padding: 0 0.2rem;
    }

    .blf-claim-chat-bubble {
        max-width: 82%;
        padding: 0.5rem 0.78rem;
        font-size: 0.84rem;
        line-height: 1.4;
        white-space: pre-wrap;
        word-break: break-word;
        border-radius: 14px;
    }

    .blf-claim-chat-bubble.is-self {
        background: #0d6efd;
        color: #ffffff;
        border-bottom-right-radius: 4px;
    }

    .blf-claim-chat-bubble.is-other {
        background: #f1f5f9;
        color: #0f172a;
        border-bottom-left-radius: 4px;
    }

    .blf-claim-chat-attachments {
        display: flex;
        flex-direction: column;
        gap: 0.35rem;
        margin-top: 0.4rem;
    }

    .blf-claim-chat-img-link {
        display: block;
        border-radius: 8px;
        overflow: hidden;
        max-width: 220px;
        border: 1px solid rgba(15, 23, 42, 0.08);
    }

    .blf-claim-chat-img-link img {
        display: block;
        width: 100%;
        max-height: 150px;
        object-fit: cover;
    }

    .blf-claim-chat-file-link {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        max-width: 220px;
        padding: 0.28rem 0.55rem;
        border-radius: 8px;
        font-size: 0.74rem;
        text-decoration: none;
        overflow: hidden;
    }

    .blf-claim-chat-bubble.is-self .blf-claim-chat-file-link {
        background: rgba(255, 255, 255, 0.18);
        color: #ffffff;
    }

    .blf-claim-chat-bubble.is-other .blf-claim-chat-file-link {
        background: #ffffff;
        color: #0f172a;
        border: 1px solid #e2e8f0;
    }

    .blf-claim-chat-file-link span {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .blf-claim-chat-footer {
        background: #ffffff;
        border-top: 1px solid #e2e8f0;
        padding: 0.6rem 0.7rem;
    }

    .blf-claim-chat-file-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        max-width: 100%;
        padding: 0.2rem 0.5rem;
        border-radius: 6px;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        font-size: 0.74rem;
        color: #334155;
    }

    .blf-claim-chat-file-chip-name {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        min-width: 0;
    }

    .blf-claim-chat-input {
        resize: none;
        border-radius: 10px;
        font-size: 0.84rem;
        padding: 0.42rem 0.65rem;
        min-height: 36px;
        max-height: 84px;
        line-height: 1.35;
    }

    @media (max-width: 575.98px) {
        .blf-claim-chat-launcher {
            right: 12px;
            bottom: 12px;
        }

        .blf-claim-chat-window {
            right: 12px;
            bottom: 66px;
            width: calc(100vw - 24px);
            height: 70vh;
        }
    }
</style>
@endPushOnce

<div
    id="{{ $chatId }}"
    data-claim-chat="1"
    data-send-url="{{ $sendUrl }}"
    data-poll-url="{{ $pollUrl }}"
    data-http-method="{{ strtoupper($method) }}"
    data-field-name="{{ $fieldName }}"
>
    <div class="blf-claim-chat-window is-hidden" data-chat-window role="dialog" aria-label="{{ $chatTitle }}">
        <div class="blf-claim-chat-header d-flex align-items-center justify-content-between gap-2">
            <div class="min-w-0 flex-grow-1 overflow-hidden">
                <div class="fw-semibold text-truncate" style="font-size: 0.88rem;" title="{{ $chatTitle }}">{{ $chatTitle }}</div>
                @if ($referenceNo)
                    <div class="text-secondary font-monospace text-truncate" style="font-size: 0.7rem;">{{ $referenceNo }}</div>
                @endif
            </div>
            <button
                type="button"
                class="btn btn-sm btn-light border-0 text-secondary px-2 py-1 lh-1 flex-shrink-0"
                aria-label="{{ __('Close chat') }}"
                data-chat-close
            >
                <i class="bi bi-x-lg" aria-hidden="true"></i>
            </button>
        </div>

        <div class="blf-claim-chat-body" data-chat-messages>
            @forelse ($messages as $msg)
                @php
                    $isSelf = (bool) ($msg['is_self'] ?? false);
                    $attachments = is_array($msg['attachments'] ?? null) ? $msg['attachments'] : [];
                @endphp
                <div class="d-flex flex-column {{ $isSelf ? 'align-items-end' : 'align-items-start' }}" data-chat-message-id="{{ $msg['id'] ?? '' }}">
                    <div class="blf-claim-chat-meta">
                        <span class="fw-medium">{{ $msg['sender'] ?? __('User') }}</span>
                        @if (! empty($msg['timestamp']))
                            <span>· {{ $msg['timestamp'] }}</span>
                        @endif
                    </div>
                    <div class="blf-claim-chat-bubble {{ $isSelf ? 'is-self' : 'is-other' }}">
                        @if (! empty($msg['message']))
                            <div>{{ $msg['message'] }}</div>
                        @endif
                        @if ($attachments !== [])
                            <div class="blf-claim-chat-attachments">
                                @foreach ($attachments as $att)
                                    @if (! empty($att['is_image']))
                                        <a href="{{ $att['url'] }}" target="_blank" rel="noopener" class="blf-claim-chat-img-link" title="{{ $att['name'] }}">
                                            <img src="{{ $att['url'] }}" alt="{{ $att['name'] }}" loading="lazy">
                                        </a>
                                    @endif
                                    <a href="{{ $att['url'] }}" target="_blank" rel="noopener" class="blf-claim-chat-file-link" title="{{ $att['name'] }}">
                                        <i class="bi {{ ! empty($att['is_image']) ? 'bi-image' : 'bi-file-earmark-text' }} flex-shrink-0" aria-hidden="true"></i>
                                        <span>{{ $shortenFilename((string) ($att['name'] ?? 'file')) }}</span>
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="text-center text-secondary small py-4" data-chat-empty>{{ __('No messages yet.') }}</div>
            @endforelse
        </div>

        <div class="blf-claim-chat-footer" data-chat-composer-wrap>
            @if ($canSend)
                <div class="alert alert-danger py-1 px-2 small mb-2 d-none" role="alert" data-chat-error></div>

                <form
                    method="POST"
                    action="{{ $sendUrl }}"
                    @if ($allowAttachments) enctype="multipart/form-data" @endif
                    data-chat-form
                >
                    @csrf
                    @if (strtoupper($method) !== 'POST')
                        @method($method)
                    @endif

                    @if ($allowAttachments)
                        <div class="mb-2 d-none" data-chat-file-preview>
                            <div class="blf-claim-chat-file-chip">
                                <i class="bi bi-paperclip flex-shrink-0" aria-hidden="true"></i>
                                <span class="blf-claim-chat-file-chip-name" data-chat-file-label></span>
                                <button type="button" class="btn btn-sm p-0 border-0 bg-transparent text-secondary lh-1 flex-shrink-0" aria-label="{{ __('Remove attachment') }}" data-chat-file-clear>
                                    <i class="bi bi-x" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>
                    @endif

                    <div class="d-flex align-items-end gap-2">
                        @if ($allowAttachments)
                            <label class="btn btn-sm btn-light border text-secondary mb-0 flex-shrink-0 d-inline-flex align-items-center justify-content-center" style="cursor: pointer; height: 36px; width: 36px;" title="{{ __('Attach file') }}">
                                <i class="bi bi-paperclip" aria-hidden="true"></i>
                                <input
                                    type="file"
                                    name="evidence[]"
                                    accept="image/jpeg,image/png,image/webp,application/pdf"
                                    multiple
                                    class="d-none"
                                    data-chat-files
                                >
                            </label>
                        @endif

                        <textarea
                            name="{{ $fieldName }}"
                            rows="1"
                            minlength="5"
                            maxlength="{{ $fieldName === 'remarks' ? 500 : 1500 }}"
                            class="form-control form-control-sm blf-claim-chat-input flex-grow-1"
                            placeholder="{{ $inputPlaceholder }}"
                            required
                            data-chat-input
                        ></textarea>

                        <button type="submit" class="btn btn-sm btn-primary px-3 flex-shrink-0" style="height: 36px;" data-chat-submit>
                            <span data-chat-submit-label>{{ $buttonLabel }}</span>
                            <span class="d-none" data-chat-submit-spinner>
                                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                            </span>
                        </button>
                    </div>
                </form>
            @else
                <div class="small text-secondary text-center py-1">{{ $closedText }}</div>
            @endif
        </div>
    </div>

    <div class="blf-claim-chat-launcher">
        <button
            type="button"
            class="blf-claim-chat-fab"
            aria-expanded="false"
            data-chat-toggle
        >
            <i class="bi bi-chat-dots-fill" aria-hidden="true"></i>
            <span>{{ __('Messages') }}</span>
            <span class="badge rounded-pill bg-white text-primary" data-chat-badge>{{ $initialCount }}</span>
        </button>
    </div>
</div>

@pushOnce('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const boxes = document.querySelectorAll('[data-claim-chat="1"]');

    const shortenFilename = (name, maxLength = 28) => {
        if (!name || name.length <= maxLength) return name || 'file';
        const dotIdx = name.lastIndexOf('.');
        const ext = dotIdx > 0 ? name.slice(dotIdx) : '';
        const base = dotIdx > 0 ? name.slice(0, dotIdx) : name;
        const keepStart = Math.max(8, Math.floor((maxLength - ext.length - 3) * 0.65));
        const keepEnd = Math.max(4, maxLength - ext.length - 3 - keepStart);
        return `${base.slice(0, keepStart)}...${base.slice(-keepEnd)}${ext}`;
    };

    boxes.forEach((box) => {
        const windowEl = box.querySelector('[data-chat-window]');
        const toggleBtn = box.querySelector('[data-chat-toggle]');
        const closeBtn = box.querySelector('[data-chat-close]');
        const badgeEl = box.querySelector('[data-chat-badge]');
        const listEl = box.querySelector('[data-chat-messages]');
        const formEl = box.querySelector('[data-chat-form]');
        const inputEl = box.querySelector('[data-chat-input]');
        const filesEl = box.querySelector('[data-chat-files]');
        const filePreviewEl = box.querySelector('[data-chat-file-preview]');
        const fileLabelEl = box.querySelector('[data-chat-file-label]');
        const fileClearBtn = box.querySelector('[data-chat-file-clear]');
        const submitBtn = box.querySelector('[data-chat-submit]');
        const submitLabel = box.querySelector('[data-chat-submit-label]');
        const submitSpinner = box.querySelector('[data-chat-submit-spinner]');
        const errorEl = box.querySelector('[data-chat-error]');
        const pollUrl = box.dataset.pollUrl;
        const sendUrl = box.dataset.sendUrl;

        let isOpen = false;
        let unreadCount = 0;

        const scrollToBottom = () => {
            if (listEl) {
                listEl.scrollTop = listEl.scrollHeight;
            }
        };

        const clearFileSelection = () => {
            if (filesEl) filesEl.value = '';
            if (fileLabelEl) {
                fileLabelEl.textContent = '';
                fileLabelEl.removeAttribute('title');
            }
            filePreviewEl?.classList.add('d-none');
        };

        const setOpen = (open) => {
            isOpen = open;
            windowEl?.classList.toggle('is-hidden', !open);
            toggleBtn?.setAttribute('aria-expanded', open ? 'true' : 'false');
            if (open) {
                unreadCount = 0;
                if (badgeEl) {
                    badgeEl.classList.remove('bg-danger', 'text-white');
                    badgeEl.classList.add('bg-white', 'text-primary');
                    const total = listEl?.querySelectorAll('[data-chat-message-id]').length || 0;
                    badgeEl.textContent = String(total);
                }
                scrollToBottom();
                setTimeout(() => inputEl?.focus(), 50);
            }
        };

        toggleBtn?.addEventListener('click', () => setOpen(!isOpen));
        closeBtn?.addEventListener('click', () => setOpen(false));
        fileClearBtn?.addEventListener('click', clearFileSelection);

        let lastSignature = Array.from(listEl?.querySelectorAll('[data-chat-message-id]') || [])
            .map((el) => el.getAttribute('data-chat-message-id'))
            .join(',');
        let lastCount = listEl?.querySelectorAll('[data-chat-message-id]').length || 0;

        const renderMessages = (messages, fromPoll = false) => {
            if (!listEl || !Array.isArray(messages)) return;
            const signature = messages
                .map((m) => `${m.id}:${Array.isArray(m.attachments) ? m.attachments.length : 0}`)
                .join(',');
            if (signature === lastSignature) return;

            const newIncoming = Math.max(0, messages.length - lastCount);
            const wasNearBottom = (listEl.scrollHeight - listEl.scrollTop - listEl.clientHeight) < 80;
            lastSignature = signature;
            lastCount = messages.length;
            listEl.innerHTML = '';

            if (messages.length === 0) {
                const empty = document.createElement('div');
                empty.className = 'text-center text-secondary small py-4';
                empty.textContent = 'No messages yet.';
                listEl.appendChild(empty);
                return;
            }

            messages.forEach((msg) => {
                const wrapper = document.createElement('div');
                wrapper.className = `d-flex flex-column ${msg.is_self ? 'align-items-end' : 'align-items-start'}`;
                wrapper.setAttribute('data-chat-message-id', msg.id || '');

                const meta = document.createElement('div');
                meta.className = 'blf-claim-chat-meta';

                const sender = document.createElement('span');
                sender.className = 'fw-medium';
                sender.textContent = msg.sender || 'User';
                meta.appendChild(sender);

                if (msg.timestamp) {
                    const ts = document.createElement('span');
                    ts.textContent = ` · ${msg.timestamp}`;
                    meta.appendChild(ts);
                }

                const bubble = document.createElement('div');
                bubble.className = `blf-claim-chat-bubble ${msg.is_self ? 'is-self' : 'is-other'}`;

                if (msg.message) {
                    const textDiv = document.createElement('div');
                    textDiv.textContent = msg.message;
                    bubble.appendChild(textDiv);
                }

                if (Array.isArray(msg.attachments) && msg.attachments.length > 0) {
                    const attWrap = document.createElement('div');
                    attWrap.className = 'blf-claim-chat-attachments';

                    msg.attachments.forEach((att) => {
                        if (att.is_image && att.url) {
                            const imgLink = document.createElement('a');
                            imgLink.href = att.url;
                            imgLink.target = '_blank';
                            imgLink.rel = 'noopener';
                            imgLink.className = 'blf-claim-chat-img-link';
                            imgLink.title = att.name || 'image';

                            const img = document.createElement('img');
                            img.src = att.url;
                            img.alt = att.name || 'attachment';
                            img.loading = 'lazy';
                            imgLink.appendChild(img);
                            attWrap.appendChild(imgLink);
                        }

                        if (att.url) {
                            const fileLink = document.createElement('a');
                            fileLink.href = att.url;
                            fileLink.target = '_blank';
                            fileLink.rel = 'noopener';
                            fileLink.className = 'blf-claim-chat-file-link';
                            fileLink.title = att.name || 'file';

                            const icon = document.createElement('i');
                            icon.className = `bi ${att.is_image ? 'bi-image' : 'bi-file-earmark-text'} flex-shrink-0`;
                            icon.setAttribute('aria-hidden', 'true');

                            const nameSpan = document.createElement('span');
                            nameSpan.textContent = shortenFilename(att.name || 'file');

                            fileLink.appendChild(icon);
                            fileLink.appendChild(nameSpan);
                            attWrap.appendChild(fileLink);
                        }
                    });

                    bubble.appendChild(attWrap);
                }

                wrapper.appendChild(meta);
                wrapper.appendChild(bubble);
                listEl.appendChild(wrapper);
            });

            if (badgeEl) {
                if (!isOpen && fromPoll && newIncoming > 0) {
                    unreadCount += newIncoming;
                    badgeEl.classList.remove('bg-white', 'text-primary');
                    badgeEl.classList.add('bg-danger', 'text-white');
                    badgeEl.textContent = `+${unreadCount}`;
                } else {
                    badgeEl.textContent = String(messages.length);
                }
            }

            if (isOpen && wasNearBottom) {
                scrollToBottom();
            }
        };

        if (filesEl && fileLabelEl) {
            filesEl.addEventListener('change', () => {
                const count = filesEl.files?.length || 0;
                if (count === 0) {
                    clearFileSelection();
                    return;
                }

                if (count === 1) {
                    const fullName = filesEl.files[0].name;
                    fileLabelEl.textContent = shortenFilename(fullName, 32);
                    fileLabelEl.title = fullName;
                } else {
                    const names = Array.from(filesEl.files).map((f) => f.name).join(', ');
                    fileLabelEl.textContent = `${count} files (${shortenFilename(filesEl.files[0].name, 20)}...)`;
                    fileLabelEl.title = names;
                }

                filePreviewEl?.classList.remove('d-none');
            });
        }

        if (inputEl && formEl) {
            inputEl.addEventListener('keydown', (event) => {
                if (event.key === 'Enter' && !event.shiftKey) {
                    event.preventDefault();
                    formEl.requestSubmit();
                }
            });
        }

        if (formEl) {
            formEl.addEventListener('submit', async (event) => {
                event.preventDefault();
                if (!sendUrl) return;

                if (errorEl) {
                    errorEl.classList.add('d-none');
                    errorEl.textContent = '';
                }

                const setBusy = (busy) => {
                    if (submitBtn) submitBtn.disabled = busy;
                    if (submitLabel) submitLabel.classList.toggle('d-none', busy);
                    if (submitSpinner) submitSpinner.classList.toggle('d-none', !busy);
                };

                setBusy(true);

                try {
                    const formData = new FormData(formEl);
                    const response = await fetch(sendUrl, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                        body: formData,
                    });

                    const data = await response.json().catch(() => ({}));

                    if (!response.ok) {
                        const firstValidationError = data?.errors ? Object.values(data.errors).flat()[0] : null;
                        const errMsg = firstValidationError || data?.message || 'Unable to send message.';
                        if (errorEl) {
                            errorEl.textContent = errMsg;
                            errorEl.classList.remove('d-none');
                        }
                        return;
                    }

                    if (Array.isArray(data.messages)) {
                        renderMessages(data.messages, false);
                        scrollToBottom();
                    }

                    if (inputEl) inputEl.value = '';
                    clearFileSelection();

                    if (typeof window.blfFlushPendingMail === 'function') {
                        window.blfFlushPendingMail();
                    }
                } catch (_) {
                    if (errorEl) {
                        errorEl.textContent = 'Connection error. Please try again.';
                        errorEl.classList.remove('d-none');
                    }
                } finally {
                    setBusy(false);
                }
            });
        }

        if (pollUrl) {
            setInterval(async () => {
                if (document.visibilityState !== 'visible') return;
                try {
                    const response = await fetch(pollUrl, {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                    });
                    if (!response.ok) return;
                    const data = await response.json().catch(() => null);
                    if (data && Array.isArray(data.messages)) {
                        renderMessages(data.messages, true);
                    }
                } catch (_) {
                    // Ignore transient polling errors
                }
            }, 8000);
        }
    });
});
</script>
@endPushOnce
