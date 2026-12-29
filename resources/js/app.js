/**
 * Storefront & Dashboard Interactive Behaviors
 * Lightweight vanilla ES module implementing Modern Web Guidance patterns:
 * - Two-state color-scheme toggle (system default vs explicit override)
 * - Native <dialog> confirmation modal with light-dismiss fallback
 * - Accessible password visibility toggle (aria-pressed)
 * - Mobile navigation / sidebar drawer toggles
 * - Double-submit guard on mutating forms
 */

function initAsyncStylesheets() {
    document.querySelectorAll('link[data-async-stylesheet]').forEach((link) => {
        if (!(link instanceof HTMLLinkElement)) return;
        const activate = () => {
            link.media = 'all';
        };
        if (link.sheet) {
            activate();
        } else {
            link.addEventListener('load', activate, { once: true });
        }
    });
}

function initThemeToggle() {
    const meta = document.querySelector('meta[name="color-scheme"]');
    if (!meta) return;

    const mql = window.matchMedia('(prefers-color-scheme: dark)');

    const getStored = () => {
        try {
            const val = localStorage.getItem('color-scheme');
            return val === 'light' || val === 'dark' ? val : null;
        } catch {
            return null;
        }
    };

    const getRenderedScheme = () => {
        const stored = getStored();
        if (stored) return stored;
        return mql.matches ? 'dark' : 'light';
    };

    const applyScheme = (storedValue) => {
        meta.content = storedValue ?? 'light dark';
    };

    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const systemScheme = mql.matches ? 'dark' : 'light';
            const targetScheme = getRenderedScheme() === 'dark' ? 'light' : 'dark';

            let nextStored = null;
            if (targetScheme !== systemScheme) {
                nextStored = targetScheme;
            }

            try {
                if (nextStored) {
                    localStorage.setItem('color-scheme', nextStored);
                } else {
                    localStorage.removeItem('color-scheme');
                }
            } catch {
                // Still apply to page even if storage is blocked
            }

            applyScheme(nextStored);
        });
    });

    window.addEventListener('storage', (event) => {
        if (event.key === 'color-scheme') {
            applyScheme(event.newValue === 'light' || event.newValue === 'dark' ? event.newValue : null);
        }
    });
}

function initConfirmDialog() {
    const dialog = document.getElementById('app-confirm-dialog');
    if (!dialog || typeof dialog.showModal !== 'function') return;

    const titleEl = dialog.querySelector('[data-confirm-dialog-title]');
    const messageEl = dialog.querySelector('[data-confirm-dialog-message]');
    const confirmBtn = dialog.querySelector('[data-confirm-dialog-accept]');

    let pendingForm = null;

    // Fallback for browsers without <dialog closedby="any">
    if (!('closedBy' in HTMLDialogElement.prototype)) {
        const isOutside = (e) => {
            const rect = dialog.getBoundingClientRect();
            return (
                e.clientX < rect.left ||
                e.clientX > rect.right ||
                e.clientY < rect.top ||
                e.clientY > rect.bottom
            );
        };
        let pressedOutside = false;
        dialog.addEventListener('pointerdown', (e) => {
            pressedOutside = isOutside(e);
        });
        dialog.addEventListener('pointerup', (e) => {
            if (pressedOutside && isOutside(e)) {
                dialog.close('cancel');
            }
        });
    }

    dialog.addEventListener('close', () => {
        const action = dialog.returnValue;
        dialog.returnValue = '';

        if (action === 'confirm' && pendingForm) {
            const formToSubmit = pendingForm;
            pendingForm = null;
            formToSubmit.dataset.confirmed = 'true';
            formToSubmit.submit();
        } else {
            pendingForm = null;
        }
    });

    document.addEventListener('submit', (event) => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement)) return;
        const message = form.dataset.confirmMessage;
        if (!message || form.dataset.confirmed === 'true') return;

        event.preventDefault();
        pendingForm = form;

        if (titleEl) {
            titleEl.textContent = form.dataset.confirmTitle || 'Confirm action';
        }
        if (messageEl) {
            messageEl.textContent = message;
        }
        if (confirmBtn) {
            confirmBtn.textContent = form.dataset.confirmButton || 'Confirm';
        }

        dialog.showModal();
    });
}

function initPasswordToggles() {
    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
        const targetId = button.getAttribute('aria-controls');
        const input = targetId ? document.getElementById(targetId) : null;
        if (!input) return;

        button.addEventListener('click', () => {
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            button.setAttribute('aria-pressed', String(isHidden));
            button.textContent = isHidden ? 'Hide' : 'Show';
        });
    });
}

function initSidebarDrawers() {
    const toggleBtn = document.querySelector('[data-sidebar-toggle]');
    const sidebar = document.getElementById('dashboard-sidebar');
    const backdrop = document.getElementById('sidebar-backdrop');
    if (!toggleBtn || !sidebar) return;

    const setOpen = (open) => {
        sidebar.classList.toggle('-translate-x-full', !open);
        sidebar.classList.toggle('translate-x-0', open);
        toggleBtn.setAttribute('aria-expanded', String(open));
        if (backdrop) {
            backdrop.classList.toggle('hidden', !open);
        }
    };

    toggleBtn.addEventListener('click', () => {
        const isOpen = toggleBtn.getAttribute('aria-expanded') === 'true';
        setOpen(!isOpen);
    });

    if (backdrop) {
        backdrop.addEventListener('click', () => setOpen(false));
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && toggleBtn.getAttribute('aria-expanded') === 'true') {
            setOpen(false);
            toggleBtn.focus();
        }
    });
}

function initNavbarDropdowns() {
    const popovers = document.querySelectorAll('[data-dropdown-popover]');
    if (!popovers.length) return;

    const hasNativePopover = Object.hasOwn(HTMLElement.prototype, 'popover');
    const supportsAnchorArea =
        typeof CSS !== 'undefined' &&
        typeof CSS.supports === 'function' &&
        CSS.supports('position-area', 'block-end');

    const positionPopoverFallback = (trigger, popover) => {
        const triggerRect = trigger.getBoundingClientRect();
        const popRect = popover.getBoundingClientRect();
        const gap = 8;

        let top = triggerRect.bottom + gap;
        if (top + popRect.height > window.innerHeight - gap) {
            top = Math.max(gap, triggerRect.top - popRect.height - gap);
        }

        const alignEnd = popover.dataset.dropdownAlign === 'end';
        let left = alignEnd ? triggerRect.right - popRect.width : triggerRect.left;
        left = Math.max(gap, Math.min(left, window.innerWidth - popRect.width - gap));

        popover.style.top = `${Math.round(top)}px`;
        popover.style.left = `${Math.round(left)}px`;
    };

    const instances = [];

    popovers.forEach((popover) => {
        const id = popover.id;
        if (!id) return;
        const trigger = document.querySelector(`[aria-controls="${id}"][data-dropdown-trigger]`);
        const wrapper = popover.closest('[data-dropdown-wrapper]');
        if (!trigger) return;

        const instance = { popover, trigger, wrapper };
        instances.push(instance);

        if (hasNativePopover) {
            popover.addEventListener('toggle', (event) => {
                const isOpen = event.newState === 'open';
                trigger.setAttribute('aria-expanded', String(isOpen));
                if (isOpen && !supportsAnchorArea) {
                    positionPopoverFallback(trigger, popover);
                }
            });

            if (wrapper) {
                wrapper.addEventListener('focusout', (event) => {
                    const next = event.relatedTarget;
                    if (
                        next instanceof Node &&
                        !wrapper.contains(next) &&
                        !popover.contains(next) &&
                        popover.matches(':popover-open')
                    ) {
                        popover.hidePopover();
                    }
                });
            }
        } else {
            const setManualOpen = (open) => {
                popover.classList.toggle(':popover-open', open);
                trigger.setAttribute('aria-expanded', String(open));
                if (open) {
                    positionPopoverFallback(trigger, popover);
                }
            };

            trigger.addEventListener('click', (event) => {
                event.stopPropagation();
                const isOpen = popover.classList.contains(':popover-open');
                instances.forEach((other) => {
                    if (other.popover !== popover) {
                        other.popover.classList.remove(':popover-open');
                        other.trigger.setAttribute('aria-expanded', 'false');
                    }
                });
                setManualOpen(!isOpen);
            });

            if (wrapper) {
                wrapper.addEventListener('focusout', (event) => {
                    const next = event.relatedTarget;
                    if (
                        next instanceof Node &&
                        !wrapper.contains(next) &&
                        !popover.contains(next) &&
                        popover.classList.contains(':popover-open')
                    ) {
                        setManualOpen(false);
                    }
                });
            }
        }
    });

    if (!supportsAnchorArea || !hasNativePopover) {
        const repositionOpen = () => {
            instances.forEach(({ popover, trigger }) => {
                const isOpen = hasNativePopover
                    ? popover.matches(':popover-open')
                    : popover.classList.contains(':popover-open');
                if (isOpen) {
                    positionPopoverFallback(trigger, popover);
                }
            });
        };
        window.addEventListener('resize', repositionOpen, { passive: true });
        window.addEventListener('scroll', repositionOpen, { passive: true });
    }

    if (!hasNativePopover) {
        document.addEventListener('click', (event) => {
            const target = event.target;
            instances.forEach(({ popover, trigger, wrapper }) => {
                if (
                    popover.classList.contains(':popover-open') &&
                    target instanceof Node &&
                    !(wrapper && wrapper.contains(target)) &&
                    !popover.contains(target)
                ) {
                    popover.classList.remove(':popover-open');
                    trigger.setAttribute('aria-expanded', 'false');
                }
            });
        });

        document.addEventListener('keydown', (event) => {
            if (event.key !== 'Escape') return;
            instances.forEach(({ popover, trigger }) => {
                if (popover.classList.contains(':popover-open')) {
                    popover.classList.remove(':popover-open');
                    trigger.setAttribute('aria-expanded', 'false');
                    trigger.focus();
                }
            });
        });
    }
}

function initMobileMenu() {
    const menuBtn = document.querySelector('[data-mobile-menu-toggle]');
    const menuPanel = document.getElementById('mobile-nav-panel');
    if (!menuBtn || !menuPanel) return;

    menuBtn.addEventListener('click', () => {
        const expanded = menuBtn.getAttribute('aria-expanded') === 'true';
        menuBtn.setAttribute('aria-expanded', String(!expanded));
        menuPanel.hidden = expanded;
    });
}

function initDoubleSubmitProtection() {
    document.addEventListener('submit', (event) => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement)) return;
        if (form.dataset.confirmMessage && form.dataset.confirmed !== 'true') return;
        if (form.method.toLowerCase() !== 'post') return;

        const submitter = event.submitter || form.querySelector('button[type="submit"]');
        if (submitter instanceof HTMLButtonElement && !submitter.disabled) {
            submitter.dataset.originalText = submitter.textContent || '';
            submitter.dataset.submitLocked = 'true';
            submitter.setAttribute('aria-busy', 'true');
            // Defer disabling by one microtask so button name/value is still included in FormData
            queueMicrotask(() => {
                submitter.disabled = true;
            });
        }
    });

    // Re-enable buttons if the page is restored from bfcache (Back/Forward navigation)
    window.addEventListener('pageshow', (event) => {
        if (!event.persisted) return;
        document.querySelectorAll('button[data-submit-locked="true"]').forEach((btn) => {
            btn.disabled = false;
            btn.removeAttribute('aria-busy');
            delete btn.dataset.submitLocked;
        });
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initAsyncStylesheets();
    initThemeToggle();
    initConfirmDialog();
    initPasswordToggles();
    initSidebarDrawers();
    initNavbarDropdowns();
    initMobileMenu();
    initDoubleSubmitProtection();
});
