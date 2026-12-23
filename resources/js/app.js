const uiMessages = window.uiMessages;
let filterRequestId = 0;
let filterOriginalMarkup = null;

function createProductSkeleton() {
    const card = document.createElement('article');
    card.className = 'frontend-skeleton-card';
    card.setAttribute('aria-hidden', 'true');

    const image = document.createElement('div');
    image.className = 'frontend-skeleton-block frontend-skeleton-image';
    const name = document.createElement('div');
    name.className = 'frontend-skeleton-block frontend-skeleton-line';
    const price = document.createElement('div');
    price.className = 'frontend-skeleton-block frontend-skeleton-line-short';
    card.append(image, name, price);

    return card;
}

function showProductSkeletons(target) {
    const grid = target.matches('.grid') ? target : target.querySelector('.grid');
    if (!grid) {
        return;
    }

    target.dataset.ajaxLoading = 'true';
    const count = Math.min(Math.max(grid.children.length || 8, 6), 12);
    grid.replaceChildren(...Array.from({ length: count }, createProductSkeleton));
}

function showToast(message, type = 'success') {
    if (!message) {
        return null;
    }

    return window.showToast?.({ message, type });
}

function responseMessage(payload, fallback) {
    if (payload?.message) {
        return payload.message;
    }

    const firstError = Object.values(payload?.errors ?? {}).flat()[0];

    return firstError || fallback;
}

async function requestJson(url, options = {}) {
    const headers = new Headers(options.headers ?? {});
    headers.set('Accept', 'application/json');
    headers.set('X-Requested-With', 'XMLHttpRequest');

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
    if (csrfToken) {
        headers.set('X-CSRF-TOKEN', csrfToken);
    }

    const response = await fetch(url, { ...options, headers });
    const contentType = response.headers.get('content-type') ?? '';
    const payload = contentType.includes('application/json') ? await response.json() : null;

    if (!response.ok) {
        const error = new Error(responseMessage(payload, uiMessages.requestFailed));
        error.status = response.status;
        throw error;
    }

    if (!payload) {
        throw new Error(uiMessages.unexpectedResponse);
    }

    return payload;
}

function setWishlistButtonState(button, wishlisted) {
    button.setAttribute('aria-pressed', String(wishlisted));
    button.setAttribute('aria-label', wishlisted ? uiMessages.removeWishlist : uiMessages.addWishlist);
    button.classList.toggle('border-rose-500', wishlisted);
    button.classList.toggle('bg-rose-50', wishlisted);
    button.classList.toggle('text-amber-500', wishlisted);
    button.classList.toggle('text-slate-500', !wishlisted);

    const star = button.querySelector('[data-wishlist-icon]');
    if (star) {
        star.setAttribute('fill', wishlisted ? 'currentColor' : 'none');
        star.setAttribute('stroke', 'currentColor');
    }
}

function formatPrice(amount, currency, exchangeRate) {
    const value = Number(amount);

    if (currency === 'KHR') {
        return `៛${Math.round(value * exchangeRate).toLocaleString('en-US')}`;
    }

    return `$${value.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
}

function setPrice(node, amount, currency, exchangeRate) {
    if (!node) {
        return;
    }

    node.dataset.priceUsd = String(amount);
    node.textContent = formatPrice(amount, currency, exchangeRate);
}

function updateDeliverySummary(payload, currency, exchangeRate) {
    const deliveryFee = Math.max(0, Number(payload.deliveryFee) || 0);
    const freeDelivery = Boolean(payload.freeDelivery);

    document.querySelectorAll('[data-delivery-value]').forEach((node) => {
        setPrice(node.querySelector('[data-price-usd]'), deliveryFee, currency, exchangeRate);
    });
    document.querySelectorAll('[data-free-delivery-badge]').forEach((badge) => {
        badge.classList.toggle('hidden', !freeDelivery);
    });
    document.querySelectorAll('[data-free-delivery-notice]').forEach((notice) => {
        const remaining = Number(payload.remainingForFreeDelivery);
        const shouldShow = payload.remainingForFreeDelivery !== null
            && payload.remainingForFreeDelivery !== undefined
            && Number.isFinite(remaining)
            && remaining > 0;
        notice.classList.toggle('hidden', !shouldShow);
        if (shouldShow) {
            setPrice(notice.querySelector('[data-free-delivery-remaining] [data-price-usd]'), remaining, currency, exchangeRate);
        }
    });

    if (typeof payload.deliveryEstimatedText === 'string') {
        document.querySelectorAll('[data-delivery-estimated-text]').forEach((node) => {
            node.textContent = payload.deliveryEstimatedText;
        });
    }
}

function updateCouponSummary(payload) {
    const discount = Math.max(0, Number(payload.discountAmount) || 0);
    const couponCode = payload.couponCode ?? '';
    const currency = document.querySelector('meta[name="active-currency"]')?.content ?? 'USD';
    const exchangeRate = Number(document.querySelector('meta[name="currency-exchange-rate"]')?.content ?? 4100);
    const row = document.querySelector('[data-coupon-row]');
    const label = row?.querySelector('[data-coupon-label]');
    const discountNode = row?.querySelector('[data-coupon-discount]');

    if (row) {
        row.classList.toggle('hidden', discount <= 0);
    }
    if (label) {
        label.textContent = couponCode ? `${uiMessages.coupon} (${couponCode})` : uiMessages.coupon;
    }
    setPrice(discountNode?.querySelector('[data-price-usd]'), discount, currency, exchangeRate);
    document.querySelectorAll('[data-coupon-input]').forEach((input) => {
        input.value = couponCode;
    });
    document.querySelectorAll('[data-remove-coupon]').forEach((button) => {
        button.classList.toggle('hidden', !couponCode);
    });

    const subtotal = Math.max(0, Number(payload.subtotal) || 0);
    const deliveryFee = Math.max(0, Number(payload.deliveryFee) || 0);
    updateDeliverySummary(payload, currency, exchangeRate);
    const cartSubtotal = document.querySelector('[data-cart-subtotal]');
    const cartTotal = document.querySelector('[data-cart-total]');
    setPrice(cartSubtotal?.querySelector('[data-price-usd]'), subtotal, currency, exchangeRate);
    setPrice(cartTotal?.querySelector('[data-price-usd]'), Math.max(0, subtotal - discount) + deliveryFee, currency, exchangeRate);

    const checkoutSubtotal = document.querySelector('[data-checkout-subtotal]');
    const checkoutTax = document.querySelector('[data-checkout-tax]');
    const checkoutGrandTotal = document.querySelector('[data-checkout-grand-total]');
    if (checkoutSubtotal && checkoutTax && checkoutGrandTotal) {
        const taxRate = Number(checkoutTax.dataset.taxRate) || 0;
        const tax = Math.round(Math.max(0, subtotal - discount) * taxRate) / 100;
        const delivery = deliveryFee;
        checkoutGrandTotal.dataset.deliveryFee = String(delivery);
        setPrice(checkoutSubtotal.querySelector('[data-price-usd]'), subtotal, currency, exchangeRate);
        setPrice(checkoutTax.querySelector('[data-price-usd]'), tax, currency, exchangeRate);
        const grandTotal = Math.max(0, subtotal - discount) + tax + delivery;
        setPrice(checkoutGrandTotal.querySelector('[data-price-usd]'), grandTotal, currency, exchangeRate);

        const khqrPanel = document.querySelector('[data-khqr-payment]');
        if (khqrPanel) {
            const khqrRate = Number(khqrPanel.dataset.exchangeRate) || 4100;
            const khqrUsd = khqrPanel.querySelector('[data-khqr-usd]');
            const khqrKhr = khqrPanel.querySelector('[data-khqr-khr]');
            if (khqrUsd) {
                khqrUsd.textContent = `$${grandTotal.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
            }
            if (khqrKhr) {
                khqrKhr.textContent = `៛${Math.round(grandTotal * khqrRate).toLocaleString('en-US')}`;
            }
            window.dispatchEvent(new CustomEvent('checkout:total-updated', { detail: { grandTotal } }));
        }
    }
}

function setCartCount(count) {
    document.querySelectorAll('[data-cart-count]').forEach((badge) => {
        badge.textContent = String(count);
        badge.classList.toggle('hidden', count < 1);
    });

    const cartLink = document.querySelector('[data-cart-link]');
    if (cartLink) {
        cartLink.setAttribute('aria-label', count > 0
            ? uiMessages.cartAria.replace(':count', count)
            : uiMessages.cartLabel);
    }
}

function updateCart(payload, form) {
    setCartCount(payload.cartCount ?? 0);

    if (!document.querySelector('[data-cart-page]')) {
        return;
    }

    if (form.matches('[data-ajax-cart-clear]')) {
        document.querySelectorAll('[data-cart-line]').forEach((line) => line.remove());
    } else {
        const key = new FormData(form).get('key');
        const line = [...document.querySelectorAll('[data-cart-line]')].find((item) => item.dataset.cartLine === String(key));
        const updatedLine = payload.lines?.find((item) => item.key === key);
        const currency = document.querySelector('meta[name="active-currency"]')?.content ?? 'USD';
        const exchangeRate = Number(document.querySelector('meta[name="currency-exchange-rate"]')?.content ?? 4100);

        if (line && updatedLine) {
            const quantity = line.querySelector('[data-cart-quantity]');
            if (quantity) {
                quantity.textContent = String(updatedLine.quantity);
            }

            setPrice(line.querySelector('[data-cart-line-total] [data-price-usd]'), updatedLine.total, currency, exchangeRate);
        } else if (line) {
            line.remove();
        }
    }

    updateCouponSummary(payload);

    const hasLines = Boolean(payload.lines?.length);
    document.querySelector('[data-cart-empty]')?.classList.toggle('hidden', hasLines);
    document.querySelector('[data-cart-content]')?.classList.toggle('hidden', !hasLines);
}

function updateCurrency(payload) {
    const currency = payload.currency;
    const exchangeRate = Number(payload.exchangeRate);
    const currencyMeta = document.querySelector('meta[name="active-currency"]');
    const exchangeRateMeta = document.querySelector('meta[name="currency-exchange-rate"]');

    if (currencyMeta) {
        currencyMeta.content = currency;
    }
    if (exchangeRateMeta) {
        exchangeRateMeta.content = String(exchangeRate);
    }

    document.querySelectorAll('[data-ajax-currency] select[name="currency"]').forEach((select) => {
        select.value = currency;
    });
    document.querySelectorAll('[data-price-usd]').forEach((node) => {
        setPrice(node, node.dataset.priceUsd, currency, exchangeRate);
    });
}

function statusLabel(status) {
    const labels = {
        preparing: uiMessages.statusPreparing,
        pending: uiMessages.statusPending,
        shipped: uiMessages.statusShipped,
        completed: uiMessages.statusCompleted,
        cancelled: uiMessages.statusCancelled,
        approved: uiMessages.statusApproved,
        rejected: uiMessages.statusRejected,
        refunded: uiMessages.statusRefunded,
        paid: uiMessages.paymentPaid,
        failed: uiMessages.paymentFailed,
    };

    return labels[status] ?? status.charAt(0).toUpperCase() + status.slice(1);
}

function applyStatus(payload, form) {
    const scope = form.closest('[data-status-container], article, tr') ?? document;
    const badge = scope.querySelector('[data-status-badge]') ?? document.querySelector('[data-status-badge]');

    if (badge && payload.status) {
        badge.textContent = payload.statusLabel ?? statusLabel(payload.status);
        badge.dataset.status = payload.status;
        if (form.matches('[data-ajax-review-approve]')) {
            badge.classList.remove('bg-emerald-50', 'text-emerald-700', 'bg-slate-100', 'text-slate-600');
            badge.classList.add(payload.status === 'approved' ? 'bg-emerald-50' : 'bg-slate-100');
            badge.classList.add(payload.status === 'approved' ? 'text-emerald-700' : 'text-slate-600');
        }
    }

    if (payload.paymentStatus) {
        const paymentBadge = document.querySelector('[data-payment-status]');
        if (paymentBadge) {
            paymentBadge.textContent = statusLabel(payload.paymentStatus);
        }
        const timelinePayment = document.querySelector('[data-timeline-payment]');
        if (timelinePayment) {
            timelinePayment.textContent = statusLabel(payload.paymentStatus);
        }
    }

    updateOrderTimeline(payload);

    if (form.matches('[data-ajax-confirm-payment]') && payload.paymentStatus === 'paid') {
        form.remove();
    }

    function updateOrderTimeline(payload) {
        const steps = [...document.querySelectorAll('[data-order-timeline-step]')];
        if (!steps.length || !payload.status) {
            return;
        }

        const finalStep = steps[steps.length - 1];
        if (['completed', 'cancelled'].includes(payload.status) && finalStep.dataset.orderTimelineStep !== payload.status) {
            finalStep.dataset.orderTimelineStep = payload.status;
            finalStep.querySelector('[data-order-timeline-label]').textContent = statusLabel(payload.status);
        }

        const activeIndex = steps.findIndex((step) => step.dataset.orderTimelineStep === payload.status);
        if (activeIndex < 0) {
            return;
        }

        steps.forEach((step, index) => {
            const reached = index <= activeIndex;
            const dot = step.querySelector('[data-order-timeline-dot]');
            step.classList.toggle('border-emerald-200', reached);
            step.classList.toggle('bg-emerald-50', reached);
            step.classList.toggle('border-slate-200', !reached);
            step.classList.toggle('bg-slate-50', !reached);
            dot.classList.toggle('bg-emerald-600', reached);
            dot.classList.toggle('text-white', reached);
            dot.classList.toggle('bg-slate-200', !reached);
            dot.classList.toggle('text-slate-500', !reached);
            dot.textContent = reached ? '✓' : String(index + 1);
        });

        if (payload.statusUpdatedAt) {
            steps[activeIndex].querySelector('[data-order-timeline-time]').textContent = payload.statusUpdatedAt;
        }
    }

    const statusSelect = form.querySelector('select[name="status"]');
    if (statusSelect && payload.status) {
        statusSelect.value = payload.status;
    }

    if (payload.status && form.matches('[data-ajax-review-approve]')) {
        const button = form.querySelector('button');
        if (button) {
            button.textContent = payload.status === 'approved' ? uiMessages.unapprove : uiMessages.approve;
        }
        return;
    }

    if (form.matches('[data-ajax-return-status]')) {
        if (payload.status === 'approved') {
            const select = form.querySelector('select[name="status"]');
            if (select) {
                select.replaceChildren(new Option('Mark refunded', 'refunded'));
            }
        } else if (['rejected', 'refunded'].includes(payload.status)) {
            form.remove();
        }
    }
}

function appendReview(payload) {
    const list = document.querySelector('[data-review-list]');
    const review = payload.review;
    if (!list || !review) {
        return;
    }

    list.querySelector('[data-empty-reviews]')?.remove();

    const article = document.createElement('article');
    article.className = 'border-t border-slate-100 pt-4 first:border-0 first:pt-0';

    const header = document.createElement('div');
    header.className = 'flex items-center justify-between gap-3';
    const author = document.createElement('p');
    author.className = 'text-sm font-semibold';
    author.textContent = review.userName;
    const rating = document.createElement('span');
    rating.className = 'text-sm text-amber-500';
    rating.setAttribute('aria-label', uiMessages.ratingOutOf.replace(':rating', review.rating));
    rating.textContent = `${'★'.repeat(review.rating)}${'☆'.repeat(5 - review.rating)}`;
    header.append(author, rating);

    const comment = document.createElement('p');
    comment.className = 'mt-2 text-sm leading-6 text-slate-600';
    comment.textContent = review.comment;
    const time = document.createElement('time');
    time.className = 'mt-2 block text-xs text-slate-400';
    time.dateTime = review.createdAtIso;
    time.textContent = review.createdAt;
    article.append(header, comment, time);
    list.prepend(article);

    const count = document.querySelector('[data-review-count]');
    const average = document.querySelector('[data-review-average]');
    if (count) {
        count.textContent = String(payload.reviewCount);
    }
    if (average) {
        average.textContent = `${Number(payload.averageRating).toFixed(1)} / 5`;
    }
}

async function submitAjaxForm(form, submitter) {
    if (form.matches('[data-ajax-coupon-save]') && form.dataset.ajaxSaved === 'true') {
        return;
    }

    if (form.matches('[data-ajax-delete]') && !window.confirm(form.dataset.confirm ?? uiMessages.deleteItemConfirm)) {
        return;
    }

    const formData = new FormData(form);
    if (submitter?.name) {
        formData.set(submitter.name, submitter.value);
    }

    const buttons = [...form.querySelectorAll('button[type="submit"], button:not([type])')];
    buttons.forEach((button) => {
        button.disabled = true;
    });

    try {
        if (form.matches('[data-ajax-cart]')) {
            const sourceImg = form.closest('.product-detail-section')?.querySelector('.product-gallery-main-image img')
                ?? form.closest('article')?.querySelector('a img');
            window.flyToCart?.(sourceImg);
        }

        const payload = await requestJson(form.action, {
            method: form.method.toUpperCase(),
            body: formData,
        });

        if (form.matches('[data-ajax-cart], [data-ajax-cart-update], [data-ajax-cart-remove], [data-ajax-cart-clear]')) {
            updateCart(payload, form);
        } else if (form.matches('[data-ajax-currency]')) {
            updateCurrency(payload);
        } else if (form.matches('[data-ajax-review]')) {
            appendReview(payload);
            form.reset();
        } else if (form.matches('[data-ajax-status], [data-ajax-return-status], [data-ajax-review-approve]')) {
            applyStatus(payload, form);
        } else if (form.matches('[data-ajax-coupon-save]')) {
            const button = form.querySelector('button[type="submit"], button:not([type])');
            if (form.dataset.couponSaveMode === 'create') {
                form.dataset.ajaxSaved = 'true';
                if (button) {
                    button.textContent = uiMessages.couponCreated;
                }
                const listLink = document.createElement('a');
                listLink.href = form.querySelector('a[href]')?.href ?? '/admin/coupons';
                listLink.className = 'rounded-xl border border-slate-200 px-6 py-3 font-semibold';
                listLink.textContent = uiMessages.viewCoupons;
                button?.parentElement?.append(listLink);
            } else if (button) {
                button.textContent = uiMessages.couponSaved;
            }
        } else if (form.matches('[data-ajax-delete]')) {
            const item = form.closest('tr, article');
            if (item?.matches('tr') && item.closest('.admin-main')) {
                if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                    item.remove();
                } else {
                    let fallbackTimer;
                    const removeRow = () => {
                        if (!item.isConnected) {
                            return;
                        }
                        window.clearTimeout(fallbackTimer);
                        item.remove();
                    };
                    item.addEventListener('transitionend', (transitionEvent) => {
                        if (transitionEvent.target === item) {
                            removeRow();
                        }
                    }, { once: true });
                    fallbackTimer = window.setTimeout(removeRow, 400);
                    window.requestAnimationFrame(() => item.classList.add('admin-row-removing'));
                }
            } else {
                item?.remove();
            }
        }

        showToast(payload.message ?? uiMessages.changesSaved);
    } catch (error) {
        showToast(error.message, 'error');
    } finally {
        buttons.forEach((button) => {
            button.disabled = form.dataset.ajaxSaved === 'true';
        });
    }
}

async function loadFilteredResults(url, pushState = true) {
    const target = document.querySelector('[data-ajax-filter-target]');
    if (!target) {
        return;
    }

    const requestId = ++filterRequestId;
    const originalMarkup = target.dataset.ajaxLoading === 'true' ? filterOriginalMarkup : target.innerHTML;
    filterOriginalMarkup = originalMarkup;
    showProductSkeletons(target);

    try {
        const payload = await requestJson(url);
        if (requestId !== filterRequestId) {
            return;
        }
        if (payload.html) {
            target.outerHTML = payload.html;
            const refreshedTarget = document.querySelector('[data-ajax-filter-target]');
            if (refreshedTarget) {
                refreshedTarget.classList.add('frontend-filter-fade-in');
                window.requestAnimationFrame(() => refreshedTarget.classList.add('is-visible'));
            }
        } else {
            target.innerHTML = originalMarkup;
            delete target.dataset.ajaxLoading;
        }
        filterOriginalMarkup = null;
        if (pushState) {
            window.history.pushState({}, '', url);
        }
        syncFilterForms(url);
        showToast(payload.message ?? uiMessages.productsUpdated);
    } catch (error) {
        if (requestId !== filterRequestId) {
            return;
        }
        target.innerHTML = originalMarkup;
        delete target.dataset.ajaxLoading;
        filterOriginalMarkup = null;
        showToast(error.message, 'error');
    }
}

function syncFilterForms(url) {
    const params = new URL(url, window.location.origin).searchParams;
    const gender = ['men', 'women'].includes(params.get('gender') ?? '') ? params.get('gender') : null;

    document.dispatchEvent(new CustomEvent('gender-filter-change', {
        detail: { gender },
    }));

    document.querySelectorAll('form[data-ajax-filter-form]').forEach((form) => {
        form.querySelectorAll('input[type="hidden"][name]').forEach((input) => {
            input.value = params.get(input.name) ?? '';
        });
        form.querySelectorAll('input[type="search"], input[type="text"], input[type="number"]').forEach((input) => {
            input.value = params.get(input.name) ?? '';
        });
        form.querySelectorAll('select[name]').forEach((select) => {
            select.value = params.get(select.name) ?? '';
        });
        form.querySelectorAll('input[type="checkbox"][name]').forEach((checkbox) => {
            checkbox.checked = params.getAll(checkbox.name).includes(checkbox.value);
        });
    });
}

function showLiveSearchMessage(results, message) {
    if (!results) {
        return;
    }

    const status = document.createElement('p');
    status.className = 'px-4 py-3 text-sm text-slate-500';
    status.setAttribute('role', 'status');
    status.textContent = message;
    results.replaceChildren(status);
    results.hidden = false;
}

function renderLiveSearchResults(input, products) {
    const results = document.getElementById(input.getAttribute('aria-controls'));
    if (!results) {
        return;
    }

    if (!products.length) {
        showLiveSearchMessage(results, uiMessages.noMatchingProducts);
        input.setAttribute('aria-expanded', 'true');
        return;
    }

    const exchangeRate = Number(document.querySelector('meta[name="currency-exchange-rate"]')?.content ?? 4100);
    const links = products.map((product) => {
        const link = document.createElement('a');
        link.className = 'live-search-result';
        link.href = product.url;
        link.setAttribute('role', 'option');

        if (product.image) {
            const image = document.createElement('img');
            image.src = product.image;
            image.alt = '';
            image.loading = 'lazy';
            link.append(image);
        }

        const details = document.createElement('span');
        details.className = 'min-w-0 flex-1';
        const name = document.createElement('span');
        name.className = 'block truncate text-sm font-semibold';
        name.textContent = product.name;
        const meta = document.createElement('span');
        meta.className = 'mt-1 flex items-center justify-between gap-2 text-xs text-slate-500';
        const gender = document.createElement('span');
        gender.className = 'capitalize';
        gender.textContent = product.gender ?? uiMessages.collection;
        const price = document.createElement('span');
        price.className = 'font-semibold text-slate-700';
        price.textContent = `${formatPrice(product.price, 'USD', exchangeRate)} · ${formatPrice(product.price, 'KHR', exchangeRate)}`;
        meta.append(gender, price);
        details.append(name, meta);
        link.append(details);
        return link;
    });

    results.replaceChildren(...links);
    results.hidden = false;
    input.setAttribute('aria-expanded', 'true');
}

function closeLiveSearch(input) {
    const results = document.getElementById(input.getAttribute('aria-controls'));
    if (results) {
        results.hidden = true;
    }
    input.setAttribute('aria-expanded', 'false');
}

const liveSearchTimers = new WeakMap();
const liveSearchControllers = new WeakMap();

function scheduleLiveSearch(input) {
    window.clearTimeout(liveSearchTimers.get(input));
    liveSearchControllers.get(input)?.abort();
    const requestId = Number(input.dataset.searchRequestId ?? 0) + 1;
    input.dataset.searchRequestId = String(requestId);
    const query = input.value.trim();
    if (query.length < 2) {
        closeLiveSearch(input);
        return;
    }

    liveSearchTimers.set(input, window.setTimeout(async () => {
        const controller = new AbortController();
        liveSearchControllers.set(input, controller);
        const searchUrl = new URL(input.dataset.searchUrl, window.location.origin);
        searchUrl.searchParams.set('q', query);
        const results = document.getElementById(input.getAttribute('aria-controls'));

        if (results) {
            showLiveSearchMessage(results, uiMessages.searching);
        }

        try {
            const payload = await requestJson(searchUrl, { signal: controller.signal });
            if (requestId === Number(input.dataset.searchRequestId)) {
                renderLiveSearchResults(input, payload.products ?? []);
            }
        } catch (error) {
            if (error.name !== 'AbortError' && requestId === Number(input.dataset.searchRequestId)) {
                showLiveSearchMessage(results, error.message);
                input.setAttribute('aria-expanded', 'true');
            }
        }
    }, 300));
}

function updateSizeGuideUnits(unit) {
    const modal = document.querySelector('[data-size-guide-modal]');
    if (!modal) {
        return;
    }

    modal.querySelectorAll('[data-size-unit]').forEach((button) => {
        const isSelected = button.dataset.sizeUnit === unit;
        button.setAttribute('aria-pressed', String(isSelected));
        button.classList.toggle('bg-slate-900', isSelected);
        button.classList.toggle('text-white', isSelected);
        button.classList.toggle('text-slate-600', !isSelected);
    });

    modal.querySelectorAll('[data-size-row]').forEach((row) => {
        ['chest', 'waist', 'length'].forEach((measurement) => {
            const value = Number(row.dataset[measurement]);
            row.querySelector(`[data-measure="${measurement}"]`).textContent = unit === 'in'
                ? `${(value / 2.54).toFixed(1)} in`
                : `${value} cm`;
        });
        const minHeight = Number(row.dataset.heightMin);
        const maxHeight = Number(row.dataset.heightMax);
        const height = unit === 'in'
            ? `${(minHeight / 2.54).toFixed(0)}–${(maxHeight / 2.54).toFixed(0)} in`
            : `${minHeight}–${maxHeight} cm`;
        row.querySelector('[data-measure="recommendation"]').textContent = `${height} / ${row.dataset.weightMin}–${row.dataset.weightMax} kg`;
    });
}

function hideSizeGuideModal(modal) {
    modal.classList.remove('is-open');
    window.clearTimeout(Number(modal.dataset.closeTimer));
    modal.dataset.closeTimer = String(window.setTimeout(() => {
        if (!modal.classList.contains('is-open')) {
            modal.hidden = true;
        }
    }, 180));
}

document.querySelectorAll('[data-size-guide-modal]').forEach(() => updateSizeGuideUnits('cm'));

document.addEventListener('input', (event) => {
    if (event.target.matches('[data-live-search]')) {
        scheduleLiveSearch(event.target);
    }
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Enter' && event.target.matches('[data-coupon-input]')) {
        event.preventDefault();
        event.target.closest('[data-coupon-controls]')?.querySelector('[data-apply-coupon]')?.click();
    }

    if (event.key === 'Escape') {
        document.querySelectorAll('[data-live-search]').forEach(closeLiveSearch);
        const modal = document.querySelector('[data-size-guide-modal].is-open');
        if (modal) {
            hideSizeGuideModal(modal);
        }
    }
});

document.addEventListener('click', (event) => {
    if (!event.target.closest('[data-live-search], [data-live-search-results]')) {
        document.querySelectorAll('[data-live-search]').forEach(closeLiveSearch);
    }

    const applyCouponButton = event.target.closest('[data-apply-coupon]');
    if (applyCouponButton) {
        const controls = applyCouponButton.closest('[data-coupon-controls]');
        const input = controls?.querySelector('[data-coupon-input]');
        const code = input?.value.trim();
        if (!code) {
            showToast(uiMessages.enterCoupon, 'error');
            return;
        }

        applyCouponButton.disabled = true;
        requestJson(applyCouponButton.dataset.url, {
            method: 'POST',
            body: new URLSearchParams({ coupon_code: code }),
        }).then((payload) => {
            updateCouponSummary(payload);
            showToast(payload.message ?? uiMessages.couponApplied);
        }).catch((error) => {
            showToast(error.message, 'error');
        }).finally(() => {
            applyCouponButton.disabled = false;
        });
        return;
    }

    const removeCouponButton = event.target.closest('[data-remove-coupon]');
    if (removeCouponButton) {
        removeCouponButton.disabled = true;
        requestJson(removeCouponButton.dataset.url, { method: 'POST' })
            .then((payload) => {
                updateCouponSummary(payload);
                showToast(payload.message ?? uiMessages.couponRemoved);
            })
            .catch((error) => showToast(error.message, 'error'))
            .finally(() => {
                removeCouponButton.disabled = false;
            });
        return;
    }

    const toggleCouponButton = event.target.closest('[data-coupon-toggle]');
    if (toggleCouponButton) {
        toggleCouponButton.disabled = true;
        requestJson(toggleCouponButton.dataset.url, { method: 'PATCH' })
            .then((payload) => {
                const row = toggleCouponButton.closest('[data-coupon-row]');
                const status = row?.querySelector('[data-coupon-status]');
                const isActive = Boolean(payload.isActive);
                if (status) {
                    status.textContent = isActive ? uiMessages.couponActive : uiMessages.couponInactive;
                    status.classList.toggle('bg-emerald-50', isActive);
                    status.classList.toggle('text-emerald-700', isActive);
                    status.classList.toggle('bg-slate-100', !isActive);
                    status.classList.toggle('text-slate-500', !isActive);
                }
                toggleCouponButton.textContent = isActive ? uiMessages.couponDeactivate : uiMessages.couponActivate;
                showToast(payload.message ?? uiMessages.couponStatusUpdated);
            })
            .catch((error) => showToast(error.message, 'error'))
            .finally(() => {
                toggleCouponButton.disabled = false;
            });
        return;
    }

    const discountToggle = event.target.closest('[data-product-discount-toggle]');
    if (discountToggle) {
        const enabled = discountToggle.dataset.enabled !== 'true';
        discountToggle.disabled = true;
        requestJson(discountToggle.dataset.url, {
            method: 'PATCH',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ enabled }),
        })
            .then((payload) => {
                const isActive = Boolean(payload.isActive);
                const priceCell = discountToggle.closest('tr')?.querySelector('[data-product-price]');
                const currentPrice = priceCell?.querySelector('[data-effective-price]');
                const regularPrice = priceCell?.querySelector('[data-regular-price]');
                const track = discountToggle.querySelector('[data-discount-track]');
                const indicator = discountToggle.querySelector('[data-discount-indicator]');
                const label = discountToggle.querySelector('[data-discount-label]');
                discountToggle.dataset.enabled = String(isActive);
                discountToggle.setAttribute('aria-checked', String(isActive));
                discountToggle.setAttribute('aria-label', isActive ? discountToggle.dataset.ariaOn : discountToggle.dataset.ariaOff);
                label.textContent = isActive ? discountToggle.dataset.labelOn : discountToggle.dataset.labelOff;
                track.classList.toggle('bg-emerald-500', isActive);
                track.classList.toggle('bg-slate-300', !isActive);
                indicator.classList.toggle('translate-x-5', isActive);
                indicator.classList.toggle('translate-x-0', !isActive);
                currentPrice.textContent = `$${Number(payload.effectivePrice).toFixed(2)}`;
                currentPrice.classList.toggle('font-semibold', Boolean(payload.hasActiveDiscount));
                currentPrice.classList.toggle('text-rose-600', Boolean(payload.hasActiveDiscount));
                regularPrice.classList.toggle('hidden', !payload.hasActiveDiscount);
                showToast(payload.message ?? uiMessages.changesSaved);
            })
            .catch((error) => showToast(error.message, 'error'))
            .finally(() => {
                discountToggle.disabled = false;
            });
        return;
    }

    const openSizeGuide = event.target.closest('[data-size-guide-open]');
    if (openSizeGuide) {
        const modal = document.querySelector('[data-size-guide-modal]');
        if (modal) {
            window.clearTimeout(Number(modal.dataset.closeTimer));
            modal.hidden = false;
            window.requestAnimationFrame(() => modal.classList.add('is-open'));
            modal.querySelector('[data-size-guide-close]')?.focus();
        }
        return;
    }

    const closeSizeGuide = event.target.closest('[data-size-guide-close], [data-size-guide-overlay]');
    if (closeSizeGuide) {
        const modal = closeSizeGuide.closest('[data-size-guide-modal]');
        if (modal) {
            hideSizeGuideModal(modal);
        }
        return;
    }

    const sizeUnitButton = event.target.closest('[data-size-unit]');
    if (sizeUnitButton) {
        updateSizeGuideUnits(sizeUnitButton.dataset.sizeUnit);
        return;
    }

    if (event.target.closest('[data-print-invoice]')) {
        window.print();
        return;
    }

    const genderButton = event.target.closest('[data-ajax-gender]');
    if (genderButton) {
        const url = new URL(window.location.href);
        url.searchParams.delete('category');
        url.searchParams.delete('page');
        const gender = genderButton.dataset.ajaxGender;
        if (gender) {
            url.searchParams.set('gender', gender);
        } else {
            url.searchParams.delete('gender');
        }
        loadFilteredResults(url, true);
        return;
    }

    const filterLink = event.target.closest('a[data-ajax-filter-link], [data-ajax-filter-target] a[rel="next"], [data-ajax-filter-target] a[rel="prev"], [data-ajax-filter-target] a[aria-label^="Go to page"]');
    if (filterLink && !event.metaKey && !event.ctrlKey && !event.shiftKey && event.button === 0) {
        event.preventDefault();
        loadFilteredResults(filterLink.href, true);
        return;
    }

    const wishlistButton = event.target.closest('[data-wishlist-url]');
    if (wishlistButton) {
        event.preventDefault();
        const previousState = wishlistButton.getAttribute('aria-pressed') === 'true';
        const optimisticState = !previousState;
        setWishlistButtonState(wishlistButton, optimisticState);
        wishlistButton.disabled = true;

        requestJson(wishlistButton.dataset.wishlistUrl, { method: 'POST' })
            .then((payload) => {
                setWishlistButtonState(wishlistButton, payload.wishlisted);
                showToast(payload.message);
            })
            .catch((error) => {
                setWishlistButtonState(wishlistButton, previousState);
                if (error.status === 401) {
                    showToast(error.message, 'error');
                    window.location.assign(wishlistButton.dataset.loginUrl || '/login');
                    return;
                }
                if (error.status === 403) {
                    showToast(error.message || uiMessages.requestFailed, 'error');
                    return;
                }
                showToast(error.message, 'error');
            })
            .finally(() => {
                wishlistButton.disabled = false;
            });
    }
});

document.addEventListener('submit', (event) => {
    const filterForm = event.target.closest('form[data-ajax-filter-form]');
    if (filterForm) {
        event.preventDefault();
        const url = new URL(filterForm.action, window.location.origin);
        const params = new URLSearchParams();
        new FormData(filterForm).forEach((value, name) => {
            if (value !== '') {
                params.append(name, value);
            }
        });
        url.search = params.toString();
        loadFilteredResults(url, true);
        return;
    }

    const ajaxForm = event.target.closest('form[data-ajax-cart], form[data-ajax-cart-update], form[data-ajax-cart-remove], form[data-ajax-cart-clear], form[data-ajax-currency], form[data-ajax-review], form[data-ajax-status], form[data-ajax-return-status], form[data-ajax-review-approve], form[data-ajax-delete], form[data-ajax-coupon-save], form[data-ajax-delivery-settings]');
    if (!ajaxForm) {
        return;
    }

    event.preventDefault();
    submitAjaxForm(ajaxForm, event.submitter);
}, true);

document.addEventListener('change', (event) => {
    if (event.target.matches('form[data-ajax-filter-form] select[name="sort"]')) {
        event.target.form.requestSubmit();
    }

    if (event.target.matches('form[data-ajax-currency] select[name="currency"]')) {
        event.target.form.requestSubmit();
    }
});

window.addEventListener('popstate', () => loadFilteredResults(window.location.href, false));

window.AppAjax = {
    request: requestJson,
    showToast,
};

window.AppToast = {
    show: showToast,
};
