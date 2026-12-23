@php
    $toastFlashMessages = collect([
        'success' => session('success'),
        'status' => session('status'),
        'error' => session('error'),
        'warning' => session('warning'),
        'info' => session('info'),
    ])->filter(fn ($message) => filled($message))
        ->map(fn ($message, $type): array => [
            'title' => match ($type) {
                'success' => __('app.toast.success'),
                'status' => __('app.toast.status'),
                'error' => __('app.toast.error'),
                'warning' => __('app.toast.warning'),
                default => __('app.toast.information'),
            },
            'message' => (string) $message,
            'type' => $type === 'status' ? 'info' : $type,
        ])->values();
    $toastValidationErrors = $errors->all();
@endphp

<div
    data-toast-stack
    aria-live="polite"
    aria-atomic="false"
    style="position: fixed !important; top: auto !important; bottom: 20px !important; right: 20px !important; left: auto !important; z-index: 99999 !important; display: flex !important; flex-direction: column !important; align-items: flex-end !important; gap: 12px !important; width: 360px; max-width: calc(100vw - 32px); pointer-events: none;"
></div>

<style>
    [data-toast-stack] {
        position: fixed !important;
        top: auto !important;
        bottom: 20px !important;
        right: 20px !important;
        left: auto !important;
        z-index: 99999 !important;
        display: flex !important;
        flex-direction: column !important;
        align-items: flex-end !important;
        gap: 12px !important;
        width: 360px !important;
        max-width: calc(100vw - 32px) !important;
        pointer-events: none !important;
    }

    [data-toast-card] {
        pointer-events: auto !important;
        background: #ffffff !important;
        box-shadow: 0 10px 15px -3px rgb(15 23 42 / 0.14), 0 4px 6px -4px rgb(15 23 42 / 0.14) !important;
        padding: 16px 44px 20px 16px !important;
    }

    @keyframes toast-enter {
        from {
            opacity: 0;
            transform: translate3d(24px, 24px, 0);
        }
        to {
            opacity: 1;
            transform: translate3d(0, 0, 0);
        }
    }

    @keyframes toast-exit {
        to {
            opacity: 0;
            transform: translate3d(16px, 16px, 0);
        }
    }

    @keyframes toast-progress {
        to {
            transform: scaleX(0);
        }
    }

    [data-toast-card] {
        animation: toast-enter 220ms cubic-bezier(0.2, 0.8, 0.2, 1) both;
    }

    [data-toast-card][data-toast-leaving] {
        animation: toast-exit 200ms ease-in both;
    }

    [data-toast-progress] {
        animation: toast-progress var(--toast-duration, 4500ms) linear forwards;
    }

    [data-toast-card][data-toast-paused="true"] [data-toast-progress] {
        animation-play-state: paused;
    }

    @media (prefers-reduced-motion: reduce) {
        [data-toast-card],
        [data-toast-card][data-toast-leaving],
        [data-toast-progress] {
            animation-duration: 1ms;
        }
    }
</style>

<script>
    (() => {
        const toastStack = document.querySelector('[data-toast-stack]');
        if (!toastStack) {
            return;
        }

        const variants = {
            success: {
                accent: 'border-emerald-500',
                icon: 'bg-emerald-50 text-emerald-700',
                progress: 'bg-emerald-500',
                paths: ['M20 6 9 17l-5-5'],
            },
            error: {
                accent: 'border-rose-500',
                icon: 'bg-rose-50 text-rose-700',
                progress: 'bg-rose-500',
                paths: ['M18 6 6 18', 'm6 6 12 12'],
            },
            warning: {
                accent: 'border-amber-500',
                icon: 'bg-amber-50 text-amber-700',
                progress: 'bg-amber-500',
                paths: ['M12 3 2 21h20L12 3Z', 'M12 9v4', 'M12 17h.01'],
            },
            info: {
                accent: 'border-sky-500',
                icon: 'bg-sky-50 text-sky-700',
                progress: 'bg-sky-500',
                paths: ['M12 22a10 10 0 1 0 0-20 10 10 0 0 0 0 20Z', 'M12 11v5', 'M12 8h.01'],
            },
        };

        const iconNamespace = 'http://www.w3.org/2000/svg';

        window.showToast = ({ title = '', message = '', type = 'info', url = null, duration = 4500 } = {}) => {
            const toastTitle = String(title ?? '');
            const toastMessage = String(message ?? '');
            if (!toastTitle && !toastMessage) {
                return null;
            }

            const toastType = Object.prototype.hasOwnProperty.call(variants, type) ? type : 'info';
            const variant = variants[toastType];
            let destination = null;
            if (url) {
                try {
                    const target = new URL(url, window.location.origin);
                    if (target.origin === window.location.origin) {
                        destination = target.href;
                    }
                } catch (error) {
                    console.error(error);
                }
            }

            const toast = document.createElement('article');
            toast.className = `pointer-events-auto relative flex items-start gap-3 overflow-hidden rounded-xl border border-slate-200 border-l-4 ${variant.accent} bg-white p-4 pr-11 text-slate-800 shadow-xl`;
            toast.dataset.toastCard = '';
            toast.style.pointerEvents = 'auto';
            toast.style.background = '#ffffff';
            toast.style.boxShadow = '0 10px 15px -3px rgba(15, 23, 42, 0.14), 0 4px 6px -4px rgba(15, 23, 42, 0.14)';
            toast.style.padding = '16px 44px 20px 16px';
            toast.style.setProperty('--toast-duration', `${Math.max(0, Number(duration) || 0)}ms`);
            toast.setAttribute('role', toastType === 'error' ? 'alert' : 'status');
            toast.setAttribute('aria-live', toastType === 'error' ? 'assertive' : 'polite');

            const iconWrap = document.createElement('span');
            iconWrap.className = `mt-0.5 grid h-9 w-9 shrink-0 place-items-center rounded-full ${variant.icon}`;
            iconWrap.setAttribute('aria-hidden', 'true');

            const icon = document.createElementNS(iconNamespace, 'svg');
            icon.setAttribute('class', 'h-5 w-5');
            icon.setAttribute('viewBox', '0 0 24 24');
            icon.setAttribute('fill', 'none');
            icon.setAttribute('stroke', 'currentColor');
            icon.setAttribute('stroke-width', '1.8');
            icon.setAttribute('stroke-linecap', 'round');
            icon.setAttribute('stroke-linejoin', 'round');
            variant.paths.forEach((pathData) => {
                const path = document.createElementNS(iconNamespace, 'path');
                path.setAttribute('d', pathData);
                icon.append(path);
            });
            iconWrap.append(icon);

            const content = document.createElement('div');
            content.className = 'min-w-0 flex-1';
            if (toastTitle) {
                const titleNode = document.createElement('p');
                titleNode.className = 'text-sm font-bold text-slate-900';
                titleNode.textContent = toastTitle;
                content.append(titleNode);
            }
            if (toastMessage) {
                const messageNode = document.createElement('p');
                messageNode.className = 'mt-0.5 break-words text-sm leading-5 text-slate-600';
                messageNode.textContent = toastMessage;
                content.append(messageNode);
            }

            const closeButton = document.createElement('button');
            closeButton.type = 'button';
            closeButton.className = 'absolute right-2 top-2 grid h-8 w-8 place-items-center rounded-full text-xl leading-none text-slate-400 transition hover:bg-slate-100 hover:text-slate-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-sky-500';
            closeButton.setAttribute('aria-label', @js(__('app.toast.dismiss')));
            closeButton.dataset.toastClose = '';
            closeButton.textContent = '×';

            const progressTrack = document.createElement('span');
            progressTrack.className = 'absolute inset-x-0 bottom-0 h-1 bg-slate-100';
            progressTrack.setAttribute('aria-hidden', 'true');
            const progress = document.createElement('span');
            progress.className = `block h-full origin-left ${variant.progress}`;
            progress.dataset.toastProgress = '';
            progressTrack.append(progress);

            toast.append(iconWrap, content, closeButton, progressTrack);

            if (destination) {
                toast.classList.add('cursor-pointer');
                toast.setAttribute('role', 'link');
                toast.tabIndex = 0;
                toast.addEventListener('click', (event) => {
                    if (!event.target.closest('[data-toast-close]')) {
                        window.location.assign(destination);
                    }
                });
                toast.addEventListener('keydown', (event) => {
                    if (event.key === 'Enter' && !event.target.closest('[data-toast-close]')) {
                        window.location.assign(destination);
                    }
                });
            }

            let remaining = Math.max(0, Number(duration) || 0);
            let timer = null;
            let startedAt = 0;
            let dismissed = false;

            const removeToast = () => {
                if (dismissed) {
                    return;
                }
                dismissed = true;
                if (timer !== null) {
                    window.clearTimeout(timer);
                }
                toast.dataset.toastLeaving = '';
                window.setTimeout(() => toast.remove(), 220);
            };

            const resumeTimer = () => {
                if (dismissed) {
                    return;
                }
                toast.removeAttribute('data-toast-paused');
                startedAt = performance.now();
                timer = window.setTimeout(removeToast, remaining);
            };

            toast.addEventListener('mouseenter', () => {
                if (timer !== null && !dismissed) {
                    window.clearTimeout(timer);
                    timer = null;
                    remaining = Math.max(0, remaining - (performance.now() - startedAt));
                    toast.dataset.toastPaused = 'true';
                }
            });
            toast.addEventListener('mouseleave', resumeTimer);
            closeButton.addEventListener('click', (event) => {
                event.stopPropagation();
                removeToast();
            });

            toastStack.append(toast);
            resumeTimer();

            return toast;
        };

        const flashMessages = {{ Illuminate\Support\Js::from($toastFlashMessages) }};
        const validationErrors = {{ Illuminate\Support\Js::from($toastValidationErrors) }};

        flashMessages.forEach((flash) => {
            window.showToast({
                title: flash.title,
                message: flash.message,
                type: flash.type,
            });
        });

        validationErrors.forEach((message) => {
            window.showToast({
                title: @js(__('app.toast.check_form')),
                message,
                type: 'error',
                duration: 6000,
            });
        });

        @if (!empty($viewOnlyMode) && !empty($viewOnlyRole))
            window.showToast({
                title: 'View Only',
                message: @js("{$viewOnlyRole} account — browsing only, shopping actions are disabled."),
                type: 'warning',
                duration: 6000,
            });
        @endif
    })();
</script>
