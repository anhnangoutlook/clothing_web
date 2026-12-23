<div
    class="relative"
    data-notification-bell
    data-notification-user="{{ auth()->id() }}"
    data-unread-url="{{ route('notifications.unread') }}"
    data-read-url-template="{{ route('notifications.read', ['id' => '__notification_id__']) }}"
    data-read-all-url="{{ route('notifications.read-all') }}"
>
    <button
        type="button"
        class="relative grid h-10 w-10 place-items-center rounded-full text-current hover:bg-black/10"
        data-notification-toggle
        aria-label="{{ __('app.notifications.title') }}"
        aria-expanded="false"
        aria-controls="notification-dropdown"
    >
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"/>
        </svg>
        <span data-notification-count class="absolute -right-0.5 -top-0.5 hidden min-w-5 rounded-full bg-orange-600 px-1 text-center text-[10px] font-bold leading-5 text-white"></span>
    </button>
    <section
        id="notification-dropdown"
        class="absolute right-0 top-full z-[100] mt-3 hidden w-80 max-w-[calc(100vw_-_2rem)] overflow-hidden rounded-2xl border border-slate-200 bg-white text-left text-slate-800 shadow-xl"
        data-notification-dropdown
        aria-label="{{ __('app.notifications.recent') }}"
    >
        <header class="flex items-center justify-between gap-3 border-b border-slate-100 px-4 py-3">
            <h2 class="text-sm font-bold">{{ __('app.notifications.title') }}</h2>
            <button type="button" class="text-xs font-semibold text-orange-700 hover:text-orange-800 disabled:cursor-not-allowed disabled:opacity-50" data-notification-read-all>
                {{ __('app.notifications.mark_all_read') }}
            </button>
        </header>
        <ul class="max-h-[min(60vh,28rem)] overflow-y-auto divide-y divide-slate-100" data-notification-list></ul>
        <p class="hidden px-4 py-8 text-center text-sm text-slate-500" data-notification-empty>{{ __('app.notifications.empty') }}</p>
    </section>
</div>

@once
    <script>
        (() => {
            document.querySelectorAll('[data-notification-bell]').forEach((root) => {
                const toggle = root.querySelector('[data-notification-toggle]');
                const dropdown = root.querySelector('[data-notification-dropdown]');
                const badge = root.querySelector('[data-notification-count]');
                const list = root.querySelector('[data-notification-list]');
                const emptyState = root.querySelector('[data-notification-empty]');
                const readAllButton = root.querySelector('[data-notification-read-all]');
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
                const seenStorageKey = `order-notification-seen:${root.dataset.notificationUser}`;
                const seenNotificationIds = new Set();
                let hasSeenBaseline = false;
                let initialFeedLoaded = false;
                let refreshInProgress = false;
                let errorToastShown = false;

                try {
                    const storedIds = sessionStorage.getItem(seenStorageKey);
                    if (storedIds !== null) {
                        const parsedIds = JSON.parse(storedIds);
                        if (Array.isArray(parsedIds)) {
                            parsedIds.forEach((id) => seenNotificationIds.add(String(id)));
                            hasSeenBaseline = true;
                        }
                    }
                } catch (error) {
                    console.error(error);
                }

                const setOpen = (isOpen) => {
                    dropdown.classList.toggle('hidden', !isOpen);
                    toggle.setAttribute('aria-expanded', String(isOpen));
                };

                const showError = () => {
                    if (!errorToastShown) {
                        window.showToast?.({
                            title: @js(__('app.notifications.unavailable_title')),
                            message: @js(__('app.notifications.unavailable_message')),
                            type: 'error',
                        });
                        errorToastShown = true;
                    }
                };

                const clearError = () => {
                    errorToastShown = false;
                };

                const persistSeenIds = () => {
                    const recentIds = Array.from(seenNotificationIds).slice(-100);
                    seenNotificationIds.clear();
                    recentIds.forEach((id) => seenNotificationIds.add(id));
                    hasSeenBaseline = true;
                    try {
                        sessionStorage.setItem(seenStorageKey, JSON.stringify(recentIds));
                    } catch (error) {
                        console.error(error);
                    }
                };

                const notifyNewItems = (items) => {
                    items.forEach((item) => {
                        const id = String(item.id);
                        if (hasSeenBaseline && !item.read_at && !seenNotificationIds.has(id)) {
                            window.showToast?.({
                                title: item.title,
                                message: item.message,
                                type: 'info',
                                url: item.url,
                                duration: 6000,
                            });
                        }
                        seenNotificationIds.add(id);
                    });
                    initialFeedLoaded = true;
                    persistSeenIds();
                };

                const send = async (url, method = 'GET') => {
                    const response = await fetch(url, {
                        method,
                        credentials: 'same-origin',
                        headers: {
                            Accept: 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                    });

                    if (!response.ok) {
                        throw new Error(`Notification request failed with status ${response.status}`);
                    }

                    return response.json();
                };

                const renderItems = (items) => {
                    list.replaceChildren();
                    emptyState.classList.toggle('hidden', items.length > 0);

                    items.forEach((item) => {
                        const row = document.createElement('li');
                        const itemButton = document.createElement('button');
                        const content = document.createElement('span');
                        const title = document.createElement('span');
                        const message = document.createElement('span');
                        const time = document.createElement('span');

                        itemButton.type = 'button';
                        itemButton.className = 'flex w-full items-start gap-3 px-4 py-3 text-left hover:bg-slate-50';
                        content.className = 'grid min-w-0 flex-1 gap-1';
                        title.className = 'text-sm font-semibold text-slate-900';
                        title.textContent = item.title;
                        message.className = 'line-clamp-2 text-xs leading-5 text-slate-600';
                        message.textContent = item.message;
                        time.className = 'text-[11px] text-slate-400';
                        time.textContent = item.created_at;
                        content.append(title, message, time);

                        if (!item.read_at) {
                            const unreadDot = document.createElement('span');
                            unreadDot.className = 'mt-1.5 h-2 w-2 shrink-0 rounded-full bg-orange-600';
                            unreadDot.setAttribute('aria-label', 'Unread');
                            itemButton.append(unreadDot);
                        }

                        itemButton.append(content);
                        itemButton.addEventListener('click', async () => {
                            try {
                                const readUrl = root.dataset.readUrlTemplate.replace(
                                    '__notification_id__',
                                    encodeURIComponent(String(item.id)),
                                );
                                await send(readUrl, 'POST');
                                const target = new URL(item.url, window.location.origin);
                                if (target.origin !== window.location.origin) {
                                    throw new Error('Notification destination must be on this site.');
                                }
                                window.location.assign(target.href);
                            } catch (error) {
                                console.error(error);
                                showError();
                            }
                        });
                        row.append(itemButton);
                        list.append(row);
                    });
                };

                const refresh = async () => {
                    if (refreshInProgress) {
                        return;
                    }
                    refreshInProgress = true;
                    try {
                        const payload = await send(root.dataset.unreadUrl);
                        if (!Number.isInteger(payload.unread_count) || !Array.isArray(payload.items)) {
                            throw new Error('Notification response has an invalid shape.');
                        }

                        if (!initialFeedLoaded && !hasSeenBaseline) {
                            payload.items.forEach((item) => seenNotificationIds.add(String(item.id)));
                            initialFeedLoaded = true;
                            persistSeenIds();
                        } else {
                            notifyNewItems(payload.items);
                        }
                        badge.textContent = payload.unread_count > 99 ? '99+' : String(payload.unread_count);
                        badge.setAttribute('aria-label', `${payload.unread_count} unread notifications`);
                        badge.classList.toggle('hidden', payload.unread_count === 0);
                        readAllButton.disabled = payload.unread_count === 0;
                        renderItems(payload.items);
                        clearError();
                    } catch (error) {
                        console.error(error);
                        showError();
                    } finally {
                        refreshInProgress = false;
                    }
                };

                toggle.addEventListener('click', () => {
                    const isOpen = toggle.getAttribute('aria-expanded') !== 'true';
                    setOpen(isOpen);
                    if (isOpen) {
                        refresh();
                    }
                });

                readAllButton.addEventListener('click', async () => {
                    try {
                        const payload = await send(root.dataset.readAllUrl, 'POST');
                        window.showToast?.({
                            message: payload.message,
                            type: 'success',
                        });
                        await refresh();
                    } catch (error) {
                        console.error(error);
                        showError();
                    }
                });

                document.addEventListener('click', (event) => {
                    if (!root.contains(event.target)) {
                        setOpen(false);
                    }
                });

                refresh();
                window.setInterval(refresh, 15000);
            });
        })();
    </script>
@endonce
