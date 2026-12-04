export function initOnboarding() {
    const root = document.getElementById('blfOnboardingModal');
    if (!root) {
        return;
    }

    const portal = root.dataset.onboardingPortal || 'public';
    const persistKey = `blf_onboarding_hide_${portal}_v1`;
    const sessionKey = `blf_onboarding_seen_session_${portal}_v1`;

    const backdropEl = root.querySelector('#blfTourBackdrop');
    const spotlightEl = root.querySelector('#blfTourSpotlight');
    const popoverEl = root.querySelector('#blfTourPopover');
    const allPanes = Array.from(root.querySelectorAll('[data-onboarding-pane]'));
    const allDots = Array.from(root.querySelectorAll('[data-onboarding-tab]'));
    const prevBtn = root.querySelector('[data-onboarding-prev]');
    const nextBtn = root.querySelector('[data-onboarding-next]');
    const finishBtn = root.querySelector('[data-onboarding-finish]');
    const closeBtns = Array.from(root.querySelectorAll('[data-onboarding-close]'));
    const dontShowCheckbox = root.querySelector('#blfOnboardingDontShow');

    let activeStepIndices = [];
    let currentPos = 0;
    let isOpen = false;
    let activeTarget = null;

    const getStorageFlag = (storage, key) => {
        try {
            return storage.getItem(key) === '1';
        } catch {
            return false;
        }
    };

    const setStorageFlag = (storage, key, val) => {
        try {
            if (val) {
                storage.setItem(key, '1');
            } else {
                storage.removeItem(key);
            }
        } catch {
            // Ignore storage restrictions
        }
    };

    const clearTargetHighlight = () => {
        if (activeTarget) {
            activeTarget.classList.remove('blf-tour-highlight-pulse');
            activeTarget = null;
        }
    };

    const findVisibleTarget = (pane) => {
        const raw = pane?.dataset.tourSelectors || '';
        const selectors = raw.split(',').map((s) => s.trim()).filter(Boolean);
        for (const selector of selectors) {
            const matches = document.querySelectorAll(selector);
            for (const el of matches) {
                const rect = el.getBoundingClientRect();
                if (rect.width > 0 && rect.height > 0) {
                    return el;
                }
            }
        }
        return null;
    };

    const computeActiveSteps = () => {
        const selected = [];
        allPanes.forEach((pane, idx) => {
            const isStrict = pane.dataset.tourStrict === '1';
            const target = findVisibleTarget(pane);
            if (!isStrict || target !== null) {
                selected.push(idx);
            }
        });
        activeStepIndices = selected.length > 0 ? selected : allPanes.map((_, idx) => idx);

        allDots.forEach((dot, idx) => {
            const included = activeStepIndices.includes(idx);
            dot.classList.toggle('d-none', !included);
        });
    };

    const positionTour = () => {
        if (!isOpen || !popoverEl || !spotlightEl || !backdropEl) {
            return;
        }

        const paneIdx = activeStepIndices[currentPos] ?? 0;
        const pane = allPanes[paneIdx];
        clearTargetHighlight();
        const target = findVisibleTarget(pane);

        const vw = window.innerWidth;
        const vh = window.innerHeight;
        const popRect = popoverEl.getBoundingClientRect();
        const popW = popRect.width || Math.min(370, vw - 24);
        const popH = popRect.height || 240;

        if (!target) {
            spotlightEl.classList.add('d-none');
            backdropEl.classList.add('is-centered');
            popoverEl.style.left = `${Math.max(12, Math.round((vw - popW) / 2))}px`;
            popoverEl.style.top = `${Math.max(12, Math.round((vh - popH) / 2))}px`;
            return;
        }

        activeTarget = target;
        target.classList.add('blf-tour-highlight-pulse');

        const rect = target.getBoundingClientRect();
        const pad = 6;
        const spotTop = Math.max(4, rect.top - pad);
        const spotLeft = Math.max(4, rect.left - pad);
        const spotW = Math.min(vw - 8 - spotLeft, rect.width + pad * 2);
        const spotH = Math.min(vh - 8 - spotTop, rect.height + pad * 2);

        backdropEl.classList.remove('is-centered');
        spotlightEl.classList.remove('d-none');
        spotlightEl.style.top = `${Math.round(spotTop)}px`;
        spotlightEl.style.left = `${Math.round(spotLeft)}px`;
        spotlightEl.style.width = `${Math.round(spotW)}px`;
        spotlightEl.style.height = `${Math.round(spotH)}px`;

        const gap = 14;
        const isSidebarItem = Boolean(target.closest('.blf-sidebar'));
        let top;
        let left;

        if (isSidebarItem && rect.right + gap + popW <= vw - 12) {
            left = rect.right + gap;
            top = Math.min(Math.max(12, rect.top - 10), vh - popH - 12);
        } else if (rect.bottom + gap + popH <= vh - 12) {
            top = rect.bottom + gap;
            left = Math.min(Math.max(12, rect.left + rect.width / 2 - popW / 2), vw - popW - 12);
        } else if (rect.top - gap - popH >= 12) {
            top = rect.top - gap - popH;
            left = Math.min(Math.max(12, rect.left + rect.width / 2 - popW / 2), vw - popW - 12);
        } else {
            left = Math.max(12, Math.round((vw - popW) / 2));
            top = Math.max(12, Math.round((vh - popH) / 2));
        }

        popoverEl.style.left = `${Math.round(left)}px`;
        popoverEl.style.top = `${Math.round(Math.max(12, top))}px`;
    };

    const renderPosition = (pos) => {
        const totalActive = activeStepIndices.length;
        currentPos = Math.max(0, Math.min(totalActive - 1, pos));
        const activeIdx = activeStepIndices[currentPos] ?? 0;

        allPanes.forEach((pane, idx) => {
            const isCurrent = idx === activeIdx;
            pane.classList.toggle('d-none', !isCurrent);
            if (isCurrent) {
                const counter = pane.querySelector('[data-onboarding-counter]');
                if (counter) {
                    counter.textContent = `Step ${currentPos + 1} / ${totalActive}`;
                }
            }
        });

        allDots.forEach((dot, idx) => {
            const active = idx === activeIdx;
            dot.classList.toggle('is-active', active);
            dot.setAttribute('aria-current', active ? 'step' : 'false');
        });

        prevBtn?.classList.toggle('d-none', currentPos === 0);
        nextBtn?.classList.toggle('d-none', currentPos >= totalActive - 1);
        finishBtn?.classList.toggle('d-none', currentPos < totalActive - 1);

        const target = findVisibleTarget(allPanes[activeIdx]);
        if (target) {
            const rect = target.getBoundingClientRect();
            const outOfView = rect.top < 0 || rect.bottom > window.innerHeight;
            if (outOfView) {
                target.scrollIntoView({ behavior: 'smooth', block: 'center', inline: 'nearest' });
                window.setTimeout(positionTour, 260);
                return;
            }
        }

        window.requestAnimationFrame(positionTour);
    };

    const openTour = () => {
        computeActiveSteps();
        isOpen = true;
        if (dontShowCheckbox) {
            dontShowCheckbox.checked = getStorageFlag(localStorage, persistKey);
        }
        root.classList.remove('d-none');
        root.removeAttribute('aria-hidden');
        renderPosition(0);
    };

    const closeTour = () => {
        isOpen = false;
        clearTargetHighlight();
        spotlightEl?.classList.add('d-none');
        root.classList.add('d-none');
        root.setAttribute('aria-hidden', 'true');
        setStorageFlag(sessionStorage, sessionKey, true);
        if (dontShowCheckbox) {
            setStorageFlag(localStorage, persistKey, dontShowCheckbox.checked);
        }
    };

    allDots.forEach((dot, idx) => {
        dot.addEventListener('click', () => {
            const pos = activeStepIndices.indexOf(idx);
            if (pos !== -1) {
                renderPosition(pos);
            }
        });
    });

    prevBtn?.addEventListener('click', () => renderPosition(currentPos - 1));
    nextBtn?.addEventListener('click', () => renderPosition(currentPos + 1));
    finishBtn?.addEventListener('click', closeTour);
    closeBtns.forEach((btn) => btn.addEventListener('click', closeTour));

    document.addEventListener('keydown', (event) => {
        if (!isOpen) {
            return;
        }
        if (event.key === 'Escape') {
            closeTour();
        } else if (event.key === 'ArrowRight' && currentPos < activeStepIndices.length - 1) {
            renderPosition(currentPos + 1);
        } else if (event.key === 'ArrowLeft' && currentPos > 0) {
            renderPosition(currentPos - 1);
        }
    });

    window.addEventListener('resize', () => {
        if (isOpen) {
            window.requestAnimationFrame(positionTour);
        }
    });

    window.addEventListener('scroll', () => {
        if (isOpen) {
            window.requestAnimationFrame(positionTour);
        }
    }, { passive: true, capture: true });

    document.querySelectorAll('[data-open-onboarding]').forEach((trigger) => {
        trigger.addEventListener('click', openTour);
    });

    const isHiddenPermanently = getStorageFlag(localStorage, persistKey);
    const seenThisSession = getStorageFlag(sessionStorage, sessionKey);
    if (!isHiddenPermanently && !seenThisSession) {
        window.setTimeout(openTour, 450);
    }
}
