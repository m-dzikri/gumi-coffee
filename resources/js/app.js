import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

/**
 * Determine whether a form submission should be handled in-place via fetch()
 * so the page does not full-reload and jump back to the top.
 */
function shouldHandleFormInPlace(form) {
    if (form.hasAttribute('data-no-ajax')) {
        return false;
    }

    const actionAttr = form.getAttribute('action') || window.location.href;
    let actionUrl;
    try {
        actionUrl = new URL(actionAttr, window.location.origin);
    } catch {
        return false;
    }

    if (actionUrl.origin !== window.location.origin) {
        return false;
    }

    const path = actionUrl.pathname;
    const methodInput = form.querySelector('input[name="_method"]');
    const effectiveMethod = (methodInput ? methodInput.value : form.method || 'GET').toUpperCase();

    // Cart actions (add item from /menus, update quantity/customization, remove item)
    if (path.startsWith('/cart')) {
        return true;
    }

    // Customer order actions (QRIS dummy pay & cancel on /orders/{order})
    if (/^\/orders\/[^/]+\/(pay|cancel)$/.test(path)) {
        return true;
    }

    // Admin order actions (search GET, mark-paid POST, status PATCH)
    if (path.startsWith('/admin/orders')) {
        return true;
    }

    // Admin menu quick-toggle availability & delete menu on /admin/menus
    if (/^\/admin\/menus\/[^/]+\/toggle-availability$/.test(path)) {
        return true;
    }
    if (/^\/admin\/menus\/[^/]+$/.test(path) && effectiveMethod === 'DELETE') {
        return true;
    }

    // Profile & password updates
    if (path === '/profile' || path === '/password') {
        return true;
    }

    return false;
}

/**
 * Determine whether a link click is a same-page filter/reset link that should
 * update in-place without jumping to the top of the page.
 */
function shouldHandleLinkInPlace(anchor, event) {
    if (
        event.defaultPrevented ||
        event.button !== 0 ||
        event.metaKey ||
        event.ctrlKey ||
        event.shiftKey ||
        event.altKey
    ) {
        return false;
    }

    if (anchor.hasAttribute('data-no-ajax') || anchor.hasAttribute('download') || anchor.target === '_blank') {
        return false;
    }

    const href = anchor.getAttribute('href');
    if (!href || href.startsWith('#') || href.startsWith('mailto:') || href.startsWith('tel:')) {
        return false;
    }

    let targetUrl;
    try {
        targetUrl = new URL(href, window.location.origin);
    } catch {
        return false;
    }

    if (targetUrl.origin !== window.location.origin || targetUrl.hash) {
        return false;
    }

    // Intercept same-pathname filter/search/reset navigation on /admin/orders
    if (targetUrl.pathname === window.location.pathname && targetUrl.pathname === '/admin/orders') {
        return true;
    }

    return false;
}

let toastTimeoutId = null;

/**
 * Show a floating toast notification so users scrolled down the page receive
 * immediate confirmation without needing to scroll to the top banner.
 */
function showFloatingToast(message, isError = false) {
    if (!message || !message.trim()) {
        return;
    }

    let container = document.getElementById('gumi-floating-toast');
    if (!container) {
        container = document.createElement('div');
        container.id = 'gumi-floating-toast';
        container.setAttribute('role', 'status');
        container.setAttribute('aria-live', 'polite');
        document.body.appendChild(container);
    }

    const isAdminShell = document.body.classList.contains('admin-shell');

    if (isAdminShell) {
        container.className = [
            'fixed bottom-5 right-5 z-50 max-w-sm px-4 py-3 rounded-xl shadow-lg border text-xs sm:text-sm font-semibold transition-opacity duration-200 flex items-center gap-3',
            isError
                ? 'bg-rose-900 text-white border-rose-700'
                : 'bg-zinc-900 text-white border-zinc-700',
        ].join(' ');
    } else {
        container.className = [
            'fixed bottom-20 sm:bottom-6 right-4 sm:right-6 z-50 max-w-sm px-4 py-3 border-2 border-[#202729] shadow-lg text-xs font-black uppercase tracking-wider transition-opacity duration-200 flex items-center gap-3',
            isError
                ? 'bg-[#b22e3b] text-[#fffaee]'
                : 'bg-[#e9bfd2] text-[#202729]',
        ].join(' ');
    }

    container.textContent = message.trim();
    container.style.opacity = '1';

    if (toastTimeoutId) {
        clearTimeout(toastTimeoutId);
    }

    toastTimeoutId = setTimeout(() => {
        if (container) {
            container.style.opacity = '0';
            setTimeout(() => {
                container?.remove();
            }, 220);
        }
    }, 3400);
}

/**
 * Swap the <header>, <main>, and sticky cart summary bar from the fetched HTML
 * while locking the exact scroll position.
 */
function applyInPlaceDomUpdate(htmlText, finalUrl) {
    const parser = new DOMParser();
    const newDoc = parser.parseFromString(htmlText, 'text/html');

    const currentMain = document.querySelector('main');
    const newMain = newDoc.querySelector('main');

    if (!currentMain || !newMain) {
        window.location.assign(finalUrl);
        return;
    }

    const savedScrollX = window.scrollX;
    const savedScrollY = window.scrollY;
    const htmlEl = document.documentElement;
    const previousScrollBehavior = htmlEl.style.scrollBehavior;

    // Disable smooth scroll temporarily so scroll restoration is instantaneous
    htmlEl.style.scrollBehavior = 'auto';
    currentMain.style.minHeight = `${currentMain.offsetHeight}px`;

    // 1. Update <header> (keeps cart count badge and active nav states in sync)
    const currentHeader = document.querySelector('header');
    const newHeader = newDoc.querySelector('header');
    if (currentHeader && newHeader) {
        currentHeader.innerHTML = newHeader.innerHTML;
    }

    // 2. Update <main> content (includes all page sections and sticky cart summary bar)
    currentMain.innerHTML = newMain.innerHTML;

    if (newDoc.title) {
        document.title = newDoc.title;
    }

    // Update URL bar if query parameters changed (e.g. ?status=preparing or ?search=0042)
    if (finalUrl && finalUrl !== window.location.href) {
        window.history.replaceState({}, '', finalUrl);
    }

    // Restore exact scroll coordinates immediately and on next animation frame
    window.scrollTo(savedScrollX, savedScrollY);
    requestAnimationFrame(() => {
        window.scrollTo(savedScrollX, savedScrollY);
        currentMain.style.minHeight = '';
        htmlEl.style.scrollBehavior = previousScrollBehavior;
    });

    // Surface any flash status or validation alert as a floating toast
    const alertEl = currentMain.querySelector('[role="alert"]');
    const statusEl = currentMain.querySelector('[role="status"]');
    if (alertEl) {
        showFloatingToast(alertEl.textContent, true);
    } else if (statusEl) {
        // Extract only the primary status text (excluding action button labels on /menus)
        const primarySpan = statusEl.querySelector('span');
        showFloatingToast(primarySpan ? primarySpan.textContent : statusEl.textContent, false);
    }
}

document.addEventListener('submit', async (event) => {
    const form = event.target;
    if (!(form instanceof HTMLFormElement) || !shouldHandleFormInPlace(form)) {
        return;
    }

    event.preventDefault();

    const method = (form.method || 'GET').toUpperCase();
    const actionAttr = form.getAttribute('action') || window.location.href;
    const formData = new FormData(form);

    let fetchUrl = actionAttr;
    const fetchOptions = {
        method,
        credentials: 'same-origin',
        redirect: 'follow',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            Accept: 'text/html, application/xhtml+xml',
        },
    };

    if (method === 'GET') {
        const urlObj = new URL(actionAttr, window.location.origin);
        urlObj.search = new URLSearchParams(formData).toString();
        fetchUrl = urlObj.toString();
    } else {
        fetchOptions.body = formData;
    }

    try {
        const response = await fetch(fetchUrl, fetchOptions);
        const contentType = response.headers.get('content-type') || '';

        if (!contentType.includes('text/html')) {
            window.location.reload();
            return;
        }

        const htmlText = await response.text();
        const finalUrl = response.url || fetchUrl;
        const finalPath = new URL(finalUrl, window.location.origin).pathname;

        // If the server redirected to a different page (e.g. /login), navigate normally
        if (finalPath !== window.location.pathname) {
            window.location.assign(finalUrl);
            return;
        }

        applyInPlaceDomUpdate(htmlText, finalUrl);
    } catch {
        form.setAttribute('data-no-ajax', 'true');
        form.submit();
    }
});

document.addEventListener('click', async (event) => {
    const anchor = event.target.closest('a[href]');
    if (!anchor || !shouldHandleLinkInPlace(anchor, event)) {
        return;
    }

    event.preventDefault();
    const targetHref = anchor.href;

    try {
        const response = await fetch(targetHref, {
            method: 'GET',
            credentials: 'same-origin',
            redirect: 'follow',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                Accept: 'text/html, application/xhtml+xml',
            },
        });

        const htmlText = await response.text();
        applyInPlaceDomUpdate(htmlText, response.url || targetHref);
    } catch {
        window.location.assign(targetHref);
    }
});
