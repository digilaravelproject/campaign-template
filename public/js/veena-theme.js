/**
 * Veena Shopify Fashion Theme - Interactive Storefront JS
 */
(function () {
    'use strict';

    const CART_KEY = 'veena-cart';
    const NOTE_KEY = 'veena-cart-note';
    const FREE_SHIPPING_THRESHOLD = 2999;

    const catalogEl = document.getElementById('veena-catalog-json');
    let catalog = [];
    try {
        catalog = catalogEl ? JSON.parse(catalogEl.textContent || '[]') : [];
    } catch (e) {
        catalog = [];
    }
    const catalogMap = Object.fromEntries(catalog.map((p) => [p.slug, p]));
    const assetsBase = document.body.getAttribute('data-veena-assets') || '/veena-assets';
    const themeBase = document.body.getAttribute('data-veena-base') || '/veena-theme';

    function formatRs(amount) {
        const num = Number(amount || 0);
        return 'Rs. ' + num.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function readCart() {
        try {
            const raw = localStorage.getItem(CART_KEY);
            return raw ? JSON.parse(raw) : [];
        } catch (e) {
            return [];
        }
    }

    function saveCart(cart) {
        try {
            localStorage.setItem(CART_KEY, JSON.stringify(cart));
        } catch (e) {}
        renderCart();
    }

    function addToCart(item) {
        const cart = readCart();
        const key = `${item.slug}__${item.color || ''}__${item.size || ''}`;
        const existing = cart.find((c) => c.key === key);
        if (existing) {
            existing.qty += item.qty || 1;
        } else {
            cart.push({
                key,
                slug: item.slug,
                title: item.title,
                price: Number(item.price),
                image: item.image,
                color: item.color || 'Default',
                size: item.size || 'M',
                qty: item.qty || 1,
            });
        }
        saveCart(cart);
        openDrawer('cart-drawer');
    }

    function renderCart() {
        const cart = readCart();
        const totalQty = cart.reduce((acc, i) => acc + i.qty, 0);
        const subtotal = cart.reduce((acc, i) => acc + i.price * i.qty, 0);

        document.querySelectorAll('#header-cart-count, #drawer-cart-count').forEach((el) => {
            el.textContent = String(totalQty);
        });

        const barText = document.getElementById('shipping-bar-text');
        const barFill = document.getElementById('shipping-bar-fill');
        if (barText && barFill) {
            if (subtotal >= FREE_SHIPPING_THRESHOLD) {
                barText.textContent = "You've unlocked Free Express Shipping!";
                barFill.style.width = '100%';
            } else {
                const remaining = Math.max(0, FREE_SHIPPING_THRESHOLD - subtotal);
                const pct = Math.min(100, Math.round((subtotal / FREE_SHIPPING_THRESHOLD) * 100));
                barText.textContent = `Add ${formatRs(remaining)} more for Free Express Shipping`;
                barFill.style.width = `${pct}%`;
            }
        }

        const emptyEl = document.getElementById('cart-empty-state');
        const itemsEl = document.getElementById('cart-drawer-items');
        const footerEl = document.getElementById('cart-drawer-footer');
        const subtotalEl = document.getElementById('cart-subtotal');

        if (emptyEl && itemsEl && footerEl) {
            if (cart.length === 0) {
                emptyEl.style.display = 'flex';
                itemsEl.innerHTML = '';
                footerEl.style.display = 'none';
            } else {
                emptyEl.style.display = 'none';
                footerEl.style.display = 'block';
                if (subtotalEl) subtotalEl.textContent = formatRs(subtotal);

                itemsEl.innerHTML = cart
                    .map(
                        (item, idx) => `
                    <div class="veena-cart-row">
                        <a href="${themeBase}/products/${item.slug}">
                            <img src="${item.image}" alt="${item.title}">
                        </a>
                        <div>
                            <a href="${themeBase}/products/${item.slug}" class="veena-cart-row__title">${item.title}</a>
                            <div class="veena-cart-row__variant">${item.color} / ${item.size}</div>
                            <div class="veena-cart-row__price">${formatRs(item.price)}</div>
                            <div class="veena-cart-row__bottom">
                                <div class="veena-qty">
                                    <button type="button" data-cart-dec="${idx}" aria-label="Decrease">&minus;</button>
                                    <input type="text" value="${item.qty}" readonly aria-label="Quantity">
                                    <button type="button" data-cart-inc="${idx}" aria-label="Increase">+</button>
                                </div>
                                <button type="button" class="veena-cart-row__remove" data-cart-remove="${idx}">Remove</button>
                            </div>
                        </div>
                    </div>`
                    )
                    .join('');
            }
        }

        // Full Cart Page Sync (if present)
        const pageTable = document.getElementById('veena-cart-page-body');
        if (pageTable) {
            const pageEmpty = document.getElementById('veena-cart-page-empty');
            const pageFilled = document.getElementById('veena-cart-page-filled');
            const pageSubtotal = document.getElementById('veena-cart-page-subtotal');
            if (cart.length === 0) {
                if (pageEmpty) pageEmpty.style.display = 'block';
                if (pageFilled) pageFilled.style.display = 'none';
            } else {
                if (pageEmpty) pageEmpty.style.display = 'none';
                if (pageFilled) pageFilled.style.display = 'grid';
                if (pageSubtotal) pageSubtotal.textContent = formatRs(subtotal);
                pageTable.innerHTML = cart
                    .map(
                        (item, idx) => `
                    <div class="veena-cart-row">
                        <a href="${themeBase}/products/${item.slug}"><img src="${item.image}" alt="${item.title}"></a>
                        <div>
                            <a href="${themeBase}/products/${item.slug}" class="veena-cart-row__title">${item.title}</a>
                            <div class="veena-cart-row__variant">${item.color} / ${item.size}</div>
                            <div class="veena-cart-row__price">${formatRs(item.price * item.qty)}</div>
                            <div class="veena-cart-row__bottom">
                                <div class="veena-qty">
                                    <button type="button" data-cart-dec="${idx}">&minus;</button>
                                    <input type="text" value="${item.qty}" readonly>
                                    <button type="button" data-cart-inc="${idx}">+</button>
                                </div>
                                <button type="button" class="veena-cart-row__remove" data-cart-remove="${idx}">Remove</button>
                            </div>
                        </div>
                    </div>`
                    )
                    .join('');
            }
        }

        // Checkout Summary Sync (if present)
        const checkoutItems = document.getElementById('veena-checkout-items');
        if (checkoutItems) {
            const checkoutSub = document.getElementById('veena-checkout-subtotal');
            const checkoutTotal = document.getElementById('veena-checkout-total');
            if (cart.length === 0) {
                checkoutItems.innerHTML = '<p style="color:#666;font-size:14px;">Your bag is empty.</p>';
                if (checkoutSub) checkoutSub.textContent = formatRs(0);
                if (checkoutTotal) checkoutTotal.textContent = formatRs(0);
            } else {
                checkoutItems.innerHTML = cart
                    .map(
                        (i) => `
                    <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px;">
                        <img src="${i.image}" alt="${i.title}" style="width:52px;height:62px;object-fit:cover;border-radius:6px;">
                        <div style="flex:1;">
                            <div style="font-size:14px;font-weight:500;">${i.title}</div>
                            <div style="font-size:12px;color:#666;">${i.color} / ${i.size} &times; ${i.qty}</div>
                        </div>
                        <div style="font-size:14px;font-weight:500;">${formatRs(i.price * i.qty)}</div>
                    </div>`
                    )
                    .join('');
                if (checkoutSub) checkoutSub.textContent = formatRs(subtotal);
                if (checkoutTotal) checkoutTotal.textContent = formatRs(subtotal);
            }
        }
    }

    // Drawer helpers
    const backdrop = document.getElementById('veena-backdrop');
    function closeAllOverlays() {
        document.querySelectorAll('.veena-drawer.is-open, .veena-modal.is-open, .veena-col-sidebar.is-open').forEach((el) => {
            el.classList.remove('is-open');
            el.setAttribute('aria-hidden', 'true');
        });
        if (backdrop) backdrop.classList.remove('is-open');
        document.body.style.overflow = '';
    }

    function openDrawer(id) {
        closeAllOverlays();
        const drawer = document.getElementById(id);
        if (!drawer) return;
        drawer.classList.add('is-open');
        drawer.setAttribute('aria-hidden', 'false');
        if (backdrop) backdrop.classList.add('is-open');
        document.body.style.overflow = 'hidden';
        if (id === 'search-drawer') {
            setTimeout(() => document.getElementById('veena-search-input')?.focus(), 120);
        }
    }

    // Quick Look Modal
    let activeQlProduct = null;
    let qlColor = '';
    let qlSize = 'M';
    let qlImg = '';
    let qlPrice = 0;

    function openQuickLook(slug) {
        const p = catalogMap[slug];
        if (!p) return;
        closeAllOverlays();
        activeQlProduct = p;
        const firstColor = (p.colors && p.colors[0]) || { name: 'Default', img: p.images[0], price: p.price };
        qlColor = firstColor.name;
        qlSize = (p.sizes && p.sizes[0]) || 'M';
        qlImg = `${assetsBase}/${firstColor.img || p.images[0]}`;
        qlPrice = firstColor.price || p.price;

        document.getElementById('ql-title').textContent = p.title;
        document.getElementById('ql-desc').textContent = p.description || '';
        document.getElementById('ql-main-img').src = qlImg;
        document.getElementById('ql-main-img').alt = p.title;
        document.getElementById('ql-price').textContent = formatRs(qlPrice);
        document.getElementById('ql-full-link').href = `${themeBase}/products/${p.slug}`;
        document.getElementById('ql-qty-val').value = 1;

        const compareEl = document.getElementById('ql-compare');
        const badgeEl = document.getElementById('ql-badge');
        if (p.compare && p.compare > qlPrice) {
            compareEl.textContent = formatRs(p.compare);
            compareEl.style.display = 'inline';
            const pct = Math.round(((p.compare - qlPrice) / p.compare) * 100);
            badgeEl.textContent = `${pct}% off`;
            badgeEl.style.display = 'inline-block';
        } else {
            compareEl.style.display = 'none';
            badgeEl.style.display = 'none';
        }

        const thumbsEl = document.getElementById('ql-thumbs');
        thumbsEl.innerHTML = (p.images || [])
            .slice(0, 8)
            .map(
                (img, idx) =>
                    `<img src="${assetsBase}/${img}" alt="" class="${idx === 0 ? 'is-active' : ''}" data-ql-thumb="${assetsBase}/${img}">`
            )
            .join('');

        document.getElementById('ql-color-name').textContent = qlColor;
        document.getElementById('ql-swatches').innerHTML = (p.colors || [])
            .map(
                (c, i) =>
                    `<button type="button" class="veena-swatch ${i === 0 ? 'is-active' : ''}" style="--swatch-color:${c.hex}" data-ql-color="${c.name}" data-ql-cimg="${assetsBase}/${c.img}" data-ql-cprice="${c.price || p.price}" title="${c.name}"></button>`
            )
            .join('');

        document.getElementById('ql-size-name').textContent = qlSize;
        document.getElementById('ql-sizes').innerHTML = (p.sizes || ['M'])
            .map(
                (s, i) =>
                    `<button type="button" class="veena-size-pill ${i === 0 ? 'is-active' : ''}" data-ql-size="${s}">${s}</button>`
            )
            .join('');

        const modal = document.getElementById('quick-look-modal');
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        if (backdrop) backdrop.classList.add('is-open');
        document.body.style.overflow = 'hidden';
    }

    // Event delegation
    document.addEventListener('click', (e) => {
        const openBtn = e.target.closest('[data-open-drawer]');
        if (openBtn) {
            e.preventDefault();
            openDrawer(openBtn.getAttribute('data-open-drawer'));
            return;
        }

        if (e.target.closest('[data-close-drawer]') || e.target.closest('[data-close-quick-view]') || e.target === backdrop) {
            closeAllOverlays();
            return;
        }

        const quickBtn = e.target.closest('[data-quick-view]');
        if (quickBtn) {
            e.preventDefault();
            openQuickLook(quickBtn.getAttribute('data-quick-view'));
            return;
        }

        const quickAddMini = e.target.closest('[data-quick-add]');
        if (quickAddMini) {
            const slug = quickAddMini.getAttribute('data-quick-add');
            const p = catalogMap[slug];
            if (p) {
                addToCart({
                    slug: p.slug,
                    title: p.title,
                    price: p.price,
                    image: `${assetsBase}/${p.images[0]}`,
                    color: (p.colors && p.colors[0] && p.colors[0].name) || 'Default',
                    size: (p.sizes && p.sizes[0]) || 'M',
                    qty: 1,
                });
            }
            return;
        }

        // Card Color Swatch
        const swatch = e.target.closest('.veena-card .veena-swatch');
        if (swatch) {
            const card = swatch.closest('.veena-card');
            card.querySelectorAll('.veena-swatch').forEach((s) => {
                s.classList.remove('is-active');
                s.setAttribute('aria-pressed', 'false');
            });
            swatch.classList.add('is-active');
            swatch.setAttribute('aria-pressed', 'true');
            const mainImg = card.querySelector('[data-card-img]');
            const nextSrc = swatch.getAttribute('data-swatch-img');
            if (mainImg && nextSrc) mainImg.src = nextSrc;
            return;
        }

        // Quick Look Interactions
        const qlThumb = e.target.closest('[data-ql-thumb]');
        if (qlThumb) {
            qlImg = qlThumb.getAttribute('data-ql-thumb');
            document.getElementById('ql-main-img').src = qlImg;
            document.querySelectorAll('#ql-thumbs img').forEach((im) => im.classList.remove('is-active'));
            qlThumb.classList.add('is-active');
            return;
        }

        const qlColorBtn = e.target.closest('[data-ql-color]');
        if (qlColorBtn) {
            qlColor = qlColorBtn.getAttribute('data-ql-color');
            qlImg = qlColorBtn.getAttribute('data-ql-cimg');
            qlPrice = Number(qlColorBtn.getAttribute('data-ql-cprice'));
            document.getElementById('ql-color-name').textContent = qlColor;
            document.getElementById('ql-main-img').src = qlImg;
            document.getElementById('ql-price').textContent = formatRs(qlPrice);
            document.querySelectorAll('#ql-swatches .veena-swatch').forEach((b) => b.classList.remove('is-active'));
            qlColorBtn.classList.add('is-active');
            return;
        }

        const qlSizeBtn = e.target.closest('[data-ql-size]');
        if (qlSizeBtn) {
            qlSize = qlSizeBtn.getAttribute('data-ql-size');
            document.getElementById('ql-size-name').textContent = qlSize;
            document.querySelectorAll('#ql-sizes .veena-size-pill').forEach((b) => b.classList.remove('is-active'));
            qlSizeBtn.classList.add('is-active');
            return;
        }

        if (e.target.closest('[data-ql-qty-inc]')) {
            const inp = document.getElementById('ql-qty-val');
            inp.value = Math.min(10, Number(inp.value) + 1);
            return;
        }
        if (e.target.closest('[data-ql-qty-dec]')) {
            const inp = document.getElementById('ql-qty-val');
            inp.value = Math.max(1, Number(inp.value) - 1);
            return;
        }
        if (e.target.id === 'ql-add-to-cart' && activeQlProduct) {
            addToCart({
                slug: activeQlProduct.slug,
                title: activeQlProduct.title,
                price: qlPrice,
                image: qlImg,
                color: qlColor,
                size: qlSize,
                qty: Number(document.getElementById('ql-qty-val').value || 1),
            });
            return;
        }

        // Cart Quantity & Remove
        const incBtn = e.target.closest('[data-cart-inc]');
        if (incBtn) {
            const idx = Number(incBtn.getAttribute('data-cart-inc'));
            const cart = readCart();
            if (cart[idx]) cart[idx].qty += 1;
            saveCart(cart);
            return;
        }
        const decBtn = e.target.closest('[data-cart-dec]');
        if (decBtn) {
            const idx = Number(decBtn.getAttribute('data-cart-dec'));
            const cart = readCart();
            if (cart[idx]) {
                if (cart[idx].qty > 1) cart[idx].qty -= 1;
                else cart.splice(idx, 1);
            }
            saveCart(cart);
            return;
        }
        const remBtn = e.target.closest('[data-cart-remove]');
        if (remBtn) {
            const idx = Number(remBtn.getAttribute('data-cart-remove'));
            const cart = readCart();
            cart.splice(idx, 1);
            saveCart(cart);
            return;
        }

        // Mobile Drawer Nested Panels
        const subBtn = e.target.closest('[data-mobile-sub]');
        if (subBtn) {
            const target = subBtn.getAttribute('data-mobile-sub');
            document.querySelectorAll('.veena-mobile-panel').forEach((p) => p.classList.remove('is-active'));
            document.querySelector(`.veena-mobile-panel[data-mobile-panel="${target}"]`)?.classList.add('is-active');
            return;
        }
        if (e.target.closest('[data-mobile-back]')) {
            document.querySelectorAll('.veena-mobile-panel').forEach((p) => p.classList.remove('is-active'));
            document.querySelector('.veena-mobile-panel[data-mobile-panel="root"]')?.classList.add('is-active');
            return;
        }

        // Lookbook Hotspots
        const hotspot = e.target.closest('[data-hotspot]');
        if (hotspot) {
            const card = hotspot.closest('.veena-lookbook__card');
            const pop = card.querySelector('.veena-hotspot-pop');
            const slug = hotspot.getAttribute('data-hotspot');
            const p = catalogMap[slug];
            card.querySelectorAll('.veena-hotspot').forEach((h) => h.classList.remove('is-active'));
            hotspot.classList.add('is-active');
            if (pop && p) {
                pop.querySelector('img').src = `${assetsBase}/${p.images[0]}`;
                pop.querySelector('h4').textContent = p.title;
                pop.querySelector('span').textContent = formatRs(p.price);
                pop.querySelector('a').href = `${themeBase}/products/${p.slug}`;
                pop.classList.add('is-open');
            }
            return;
        }

        // Carousel Track Arrows
        const trackArrow = e.target.closest('[data-track-next], [data-track-prev]');
        if (trackArrow) {
            const isNext = trackArrow.hasAttribute('data-track-next');
            const trackId = trackArrow.getAttribute(isNext ? 'data-track-next' : 'data-track-prev');
            const track = document.getElementById(trackId);
            if (track) {
                const delta = Math.max(280, Math.round(track.clientWidth * 0.72));
                track.scrollBy({ left: isNext ? delta : -delta, behavior: 'smooth' });
            }
            return;
        }

        // Grid Switcher (2 / 3 / 4 / list)
        const gridBtn = e.target.closest('[data-grid-cols]');
        if (gridBtn) {
            const mode = gridBtn.getAttribute('data-grid-cols');
            const grid = document.getElementById('catalog-grid');
            document.querySelectorAll('[data-grid-cols]').forEach((b) => b.classList.remove('is-active'));
            gridBtn.classList.add('is-active');
            if (grid) {
                if (mode === 'list') {
                    grid.classList.add('is-list-view');
                    grid.removeAttribute('data-cols');
                } else {
                    grid.classList.remove('is-list-view');
                    grid.setAttribute('data-cols', mode);
                }
            }
            return;
        }

        // Mobile Sidebar Filter Drawer Toggle
        if (e.target.closest('[data-open-filter]')) {
            document.getElementById('col-sidebar')?.classList.add('is-open');
            if (backdrop) backdrop.classList.add('is-open');
        }
    });

    // ESC closes drawers & modal
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeAllOverlays();
    });

    // Announcement & Hero Sliders
    const annSlides = document.querySelectorAll('.veena-announcement__slide');
    let annIdx = 0;
    function setAnn(idx) {
        if (!annSlides.length) return;
        annIdx = (idx + annSlides.length) % annSlides.length;
        annSlides.forEach((s, i) => s.classList.toggle('is-active', i === annIdx));
    }
    document.querySelector('[data-announce-prev]')?.addEventListener('click', () => setAnn(annIdx - 1));
    document.querySelector('[data-announce-next]')?.addEventListener('click', () => setAnn(annIdx + 1));

    const heroSlides = document.querySelectorAll('.veena-hero__slide');
    const heroDots = document.querySelectorAll('.veena-hero__dot');
    let heroIdx = 0;
    function setHero(idx) {
        if (!heroSlides.length) return;
        heroIdx = (idx + heroSlides.length) % heroSlides.length;
        heroSlides.forEach((s, i) => s.classList.toggle('is-active', i === heroIdx));
        heroDots.forEach((d, i) => d.classList.toggle('is-active', i === heroIdx));
    }
    document.querySelector('[data-hero-prev]')?.addEventListener('click', () => setHero(heroIdx - 1));
    document.querySelector('[data-hero-next]')?.addEventListener('click', () => setHero(heroIdx + 1));
    heroDots.forEach((d, i) => d.addEventListener('click', () => setHero(i)));
    if (heroSlides.length > 1) {
        setInterval(() => setHero(heroIdx + 1), 6500);
    }

    // Countdown Timer
    const cdDays = document.getElementById('cd-days');
    if (cdDays) {
        let endTs = Number(localStorage.getItem('veena-cd-end') || 0);
        if (!endTs || endTs < Date.now()) {
            endTs = Date.now() + (14 * 86400 + 8 * 3600 + 34 * 60 + 50) * 1000;
            try { localStorage.setItem('veena-cd-end', String(endTs)); } catch (e) {}
        }
        const updateCd = () => {
            const diff = Math.max(0, Math.floor((endTs - Date.now()) / 1000));
            const d = Math.floor(diff / 86400);
            const h = Math.floor((diff % 86400) / 3600);
            const m = Math.floor((diff % 3600) / 60);
            const s = diff % 60;
            document.getElementById('cd-days').textContent = String(d).padStart(2, '0');
            document.getElementById('cd-hours').textContent = String(h).padStart(2, '0');
            document.getElementById('cd-mins').textContent = String(m).padStart(2, '0');
            document.getElementById('cd-secs').textContent = String(s).padStart(2, '0');
        };
        updateCd();
        setInterval(updateCd, 1000);
    }

    // Predictive Search Drawer Live Filter
    const searchInput = document.getElementById('veena-search-input');
    const searchList = document.getElementById('veena-search-product-list');
    const searchHeading = document.getElementById('veena-search-heading');
    const searchViewAll = document.getElementById('veena-search-view-all');
    if (searchInput && searchList) {
        searchInput.addEventListener('input', () => {
            const q = searchInput.value.trim().toLowerCase();
            if (searchViewAll) searchViewAll.href = q ? `${themeBase}/search?q=${encodeURIComponent(q)}` : `${themeBase}/search`;
            const matches = q
                ? catalog.filter((p) => p.title.toLowerCase().includes(q) || (p.type || '').toLowerCase().includes(q) || (p.description || '').toLowerCase().includes(q))
                : catalog.slice(0, 4);
            if (searchHeading) searchHeading.textContent = q ? `Results (${matches.length})` : 'Popular Products';
            searchList.innerHTML = matches.length
                ? matches.slice(0, 6).map((item) => `
                    <a href="${themeBase}/products/${item.slug}" class="veena-search-item">
                        <img src="${assetsBase}/${item.images[0]}" alt="${item.title}">
                        <div>
                            <div class="veena-search-item__title">${item.title}</div>
                            <div class="veena-search-item__price">${formatRs(item.price)}</div>
                        </div>
                    </a>`).join('')
                : '<p style="color:#666;font-size:14px;">No matching products found. Try searching "hoodie", "jacket", or "shoes".</p>';
        });
    }

    // Collection Facet Filtering & Sorting
    const colGrid = document.getElementById('catalog-grid');
    const sortSelect = document.getElementById('catalog-sort');
    function applyCatalogFilters() {
        if (!colGrid) return;
        const cards = Array.from(colGrid.querySelectorAll('.veena-card'));
        const checkedStock = Array.from(document.querySelectorAll('input[data-filter-stock]:checked')).map((i) => i.value);
        const checkedTypes = Array.from(document.querySelectorAll('input[data-filter-type]:checked')).map((i) => i.value);
        const activeColors = Array.from(document.querySelectorAll('[data-filter-color].is-active')).map((b) => b.getAttribute('data-filter-color').toLowerCase());
        const maxPriceInput = document.getElementById('filter-max-price');
        const maxPrice = maxPriceInput && maxPriceInput.value ? Number(maxPriceInput.value) : Infinity;

        let visibleCount = 0;
        cards.forEach((card) => {
            const price = Number(card.getAttribute('data-price') || 0);
            const stock = card.getAttribute('data-stock');
            const type = card.getAttribute('data-type');
            const colors = (card.getAttribute('data-colors') || '').split(',');
            let show = price <= maxPrice;
            if (checkedStock.length && !checkedStock.includes(stock)) show = false;
            if (checkedTypes.length && !checkedTypes.includes(type)) show = false;
            if (activeColors.length && !activeColors.some((c) => colors.includes(c))) show = false;
            card.style.display = show ? '' : 'none';
            if (show) visibleCount += 1;
        });

        const countEl = document.getElementById('catalog-count');
        if (countEl) countEl.textContent = `${visibleCount} products`;
    }

    document.querySelectorAll('input[data-filter-stock], input[data-filter-type], #filter-max-price').forEach((el) => {
        el.addEventListener('change', applyCatalogFilters);
    });
    document.querySelectorAll('[data-filter-color]').forEach((btn) => {
        btn.addEventListener('click', () => {
            btn.classList.toggle('is-active');
            applyCatalogFilters();
        });
    });

    if (sortSelect && colGrid) {
        sortSelect.addEventListener('change', () => {
            const cards = Array.from(colGrid.querySelectorAll('.veena-card'));
            const val = sortSelect.value;
            cards.sort((a, b) => {
                const pa = Number(a.getAttribute('data-price'));
                const pb = Number(b.getAttribute('data-price'));
                const ta = a.getAttribute('data-title') || '';
                const tb = b.getAttribute('data-title') || '';
                if (val === 'price-asc') return pa - pb;
                if (val === 'price-desc') return pb - pa;
                if (val === 'alpha-asc') return ta.localeCompare(tb);
                if (val === 'alpha-desc') return tb.localeCompare(ta);
                return 0;
            });
            cards.forEach((c) => colGrid.appendChild(c));
        });
    }

    // PDP Interactions
    const pdpMainImg = document.getElementById('pdp-main-img');
    if (pdpMainImg) {
        let pdpColor = document.getElementById('pdp-selected-color')?.textContent || 'Default';
        let pdpSize = 'M';
        let pdpPrice = Number(pdpMainImg.getAttribute('data-base-price') || 0);

        document.querySelectorAll('[data-pdp-thumb]').forEach((btn) => {
            btn.addEventListener('click', () => {
                pdpMainImg.src = btn.getAttribute('data-pdp-thumb');
                document.querySelectorAll('[data-pdp-thumb]').forEach((b) => b.classList.remove('is-active'));
                btn.classList.add('is-active');
            });
        });

        document.querySelectorAll('[data-pdp-swatch]').forEach((btn) => {
            btn.addEventListener('click', () => {
                pdpColor = btn.getAttribute('data-pdp-swatch');
                pdpMainImg.src = btn.getAttribute('data-pdp-img');
                pdpPrice = Number(btn.getAttribute('data-pdp-price') || pdpPrice);
                document.getElementById('pdp-selected-color').textContent = pdpColor;
                const priceEl = document.getElementById('pdp-price');
                if (priceEl) priceEl.textContent = formatRs(pdpPrice);
                document.querySelectorAll('[data-pdp-swatch]').forEach((b) => b.classList.remove('is-active'));
                btn.classList.add('is-active');
            });
        });

        document.querySelectorAll('[data-pdp-size]').forEach((btn) => {
            btn.addEventListener('click', () => {
                pdpSize = btn.getAttribute('data-pdp-size');
                document.getElementById('pdp-selected-size').textContent = pdpSize;
                document.querySelectorAll('[data-pdp-size]').forEach((b) => b.classList.remove('is-active'));
                btn.classList.add('is-active');
            });
        });

        document.getElementById('pdp-qty-inc')?.addEventListener('click', () => {
            const el = document.getElementById('pdp-qty-val');
            el.value = Math.min(10, Number(el.value) + 1);
        });
        document.getElementById('pdp-qty-dec')?.addEventListener('click', () => {
            const el = document.getElementById('pdp-qty-val');
            el.value = Math.max(1, Number(el.value) - 1);
        });

        document.getElementById('pdp-add-btn')?.addEventListener('click', (e) => {
            addToCart({
                slug: e.currentTarget.getAttribute('data-slug'),
                title: e.currentTarget.getAttribute('data-title'),
                price: pdpPrice,
                image: pdpMainImg.src,
                color: pdpColor,
                size: pdpSize,
                qty: Number(document.getElementById('pdp-qty-val')?.value || 1),
            });
        });
    }

    // Order Note Persistence & Newsletters
    const noteEl = document.getElementById('veena-order-note');
    if (noteEl) {
        try { noteEl.value = localStorage.getItem(NOTE_KEY) || ''; } catch (e) {}
        noteEl.addEventListener('input', () => {
            try { localStorage.setItem(NOTE_KEY, noteEl.value); } catch (e) {}
        });
    }

    document.querySelectorAll('[data-newsletter-form]').forEach((form) => {
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            const status = form.parentElement.querySelector('[data-newsletter-status]');
            if (status) status.textContent = 'Thank you for subscribing to Outfit. updates.';
            form.reset();
        });
    });

    // Sticky Header & Scroll-to-Top
    const header = document.getElementById('veena-header');
    const scrollTopBtn = document.getElementById('veena-scroll-top');
    window.addEventListener('scroll', () => {
        const y = window.scrollY;
        header?.classList.toggle('is-scrolled', y > 24);
        scrollTopBtn?.classList.toggle('is-visible', y > 420);
    }, { passive: true });
    scrollTopBtn?.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

    // Reveal Observer (fast eager reveal for programmatic & user scrolling)
    const revealEls = document.querySelectorAll('[data-reveal]');
    function revealVisible() {
        revealEls.forEach((el) => {
            if (el.classList.contains('is-revealed')) return;
            const rect = el.getBoundingClientRect();
            if (rect.top < window.innerHeight + 180) {
                el.classList.add('is-revealed');
            }
        });
    }
    if ('IntersectionObserver' in window && revealEls.length) {
        const obs = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-revealed');
                        obs.unobserve(entry.target);
                    }
                });
            },
            { rootMargin: '180px 0px', threshold: 0.01 }
        );
        revealEls.forEach((el) => obs.observe(el));
        window.addEventListener('scroll', revealVisible, { passive: true });
        revealVisible();
    } else {
        revealEls.forEach((el) => el.classList.add('is-revealed'));
    }

    // Mobile footer accordions
    const footerCols = document.querySelectorAll('details.veena-footer__col');
    function syncFooterAccordions() {
        const isMobile = window.innerWidth <= 760;
        footerCols.forEach((d, idx) => {
            if (!isMobile) d.setAttribute('open', '');
            else if (idx > 0) d.removeAttribute('open');
        });
    }
    syncFooterAccordions();
    window.addEventListener('resize', () => {
        if (window.innerWidth > 760) footerCols.forEach((d) => d.setAttribute('open', ''));
    });

    // Init
    renderCart();
})();
