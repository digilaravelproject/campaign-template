/* ==========================================================================
   HYPER GARACE — INTERACTIVE STOREFRONT ENGINE
   ========================================================================== */
(() => {
    'use strict';

    const BASE_URL = document.body.dataset.baseUrl || '/hyper';
    const ASSETS_URL = document.body.dataset.assetsUrl || '/hyper-assets';
    const CATALOG = window.HYPER_CATALOG || {};
    const LOOKBOOKS = window.HYPER_LOOKBOOKS || [];

    const STORAGE = {
        CART: 'hyper_cart_v1',
        COUPON: 'hyper_coupon_v1',
        GIFT: 'hyper_gift_wrap_v1',
        NOTE: 'hyper_order_note_v1',
        WISHLIST: 'hyper_wishlist_v1',
        RECENT: 'hyper_recent_v1',
        COMPARE: 'hyper_compare_v1',
        CURRENCY: 'hyper_currency_v1',
        USER: 'hyper_user_v1',
        POPUP_DISMISSED: 'hyper_popup_dismissed_v1',
    };

    const COUPONS = {
        FLASH30: { rate: 0.30, label: '30% OFF (FLASH30)' },
        WELCOME10: { rate: 0.10, label: '10% OFF (WELCOME10)' },
        SOFA15: { rate: 0.15, label: '15% OFF (SOFA15)' },
    };

    const $ = (sel, root = document) => root.querySelector(sel);
    const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));

    const readJSON = (key, fallback) => {
        try {
            const raw = localStorage.getItem(key);
            return raw ? JSON.parse(raw) : fallback;
        } catch {
            return fallback;
        }
    };
    const writeJSON = (key, val) => {
        try { localStorage.setItem(key, JSON.stringify(val)); } catch {}
    };

    /* -------------------- Toast -------------------- */
    let toastTimer;
    const showToast = (msg) => {
        const el = $('[data-toast]');
        if (!el) return;
        el.textContent = msg;
        el.classList.add('is-visible');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => el.classList.remove('is-visible'), 2800);
    };

    /* -------------------- Currency -------------------- */
    let currency = readJSON(STORAGE.CURRENCY, { code: 'USD', rate: 1, symbol: '$', name: 'United States (USD $)' });

    const formatMoney = (usdAmount) => {
        const val = Number(usdAmount || 0) * Number(currency.rate || 1);
        return `${currency.symbol}${val.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
    };

    const refreshAllPrices = () => {
        $$('[data-money]').forEach((el) => {
            const base = parseFloat(el.dataset.money || '0');
            el.textContent = formatMoney(base);
        });
        $$('[data-currency-label]').forEach((el) => {
            el.textContent = currency.name;
        });
    };

    $$('[data-currency-toggle]').forEach((btn) => {
        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            const menu = $('[data-currency-menu]');
            if (menu) menu.classList.toggle('is-open');
        });
    });

    $$('[data-currency-menu] button').forEach((btn) => {
        btn.addEventListener('click', () => {
            currency = {
                code: btn.dataset.currency,
                rate: parseFloat(btn.dataset.rate || '1'),
                symbol: btn.dataset.symbol || '$',
                name: `${btn.dataset.flag || ''} ${btn.dataset.name || btn.dataset.currency}`.trim(),
            };
            writeJSON(STORAGE.CURRENCY, currency);
            $$('[data-currency-menu] button').forEach((b) => b.classList.remove('is-active'));
            btn.classList.add('is-active');
            $('[data-currency-menu]')?.classList.remove('is-open');
            refreshAllPrices();
            renderCartUI();
            showToast(`Currency updated to ${currency.code}`);
        });
    });

    /* -------------------- Sticky Header & Nav Mega Menus -------------------- */
    const header = $('[data-sticky-header]');
    window.addEventListener('scroll', () => {
        if (!header) return;
        header.classList.toggle('is-scrolled', window.scrollY > 18);
    }, { passive: true });

    const navItems = $$('[data-nav-dropdown]');
    let navCloseTimer = null;

    const closeAllNav = (except = null) => {
        navItems.forEach((item) => {
            if (item !== except) {
                item.classList.remove('is-open');
                item.querySelector('.h-nav-trigger')?.setAttribute('aria-expanded', 'false');
            }
        });
    };

    navItems.forEach((item) => {
        const trigger = item.querySelector('.h-nav-trigger');
        item.addEventListener('mouseenter', () => {
            if (window.innerWidth < 1024) return;
            clearTimeout(navCloseTimer);
            closeAllNav(item);
            item.classList.add('is-open');
            trigger?.setAttribute('aria-expanded', 'true');
        });
        item.addEventListener('mouseleave', () => {
            if (window.innerWidth < 1024) return;
            navCloseTimer = setTimeout(() => {
                item.classList.remove('is-open');
                trigger?.setAttribute('aria-expanded', 'false');
            }, 140);
        });
        trigger?.addEventListener('click', (e) => {
            e.preventDefault();
            const opening = !item.classList.contains('is-open');
            closeAllNav(item);
            item.classList.toggle('is-open', opening);
            trigger.setAttribute('aria-expanded', opening ? 'true' : 'false');
        });
    });

    // Shop By Room tab switcher inside mega menu
    $$('[data-room-switcher]').forEach((switcher) => {
        const tabs = $$('[data-room-tab]', switcher);
        const panels = $$('[data-room-panel]', switcher);
        const activate = (idx) => {
            tabs.forEach((t) => t.classList.toggle('is-active', t.dataset.roomTab === idx));
            panels.forEach((p) => p.classList.toggle('is-active', p.dataset.roomPanel === idx));
        };
        tabs.forEach((t) => {
            t.addEventListener('mouseenter', () => activate(t.dataset.roomTab));
            t.addEventListener('click', () => activate(t.dataset.roomTab));
        });
    });

    /* -------------------- Predictive Search -------------------- */
    const searchInput = $('[data-search-input]');
    const searchType = $('[data-search-type]');
    const searchDropdown = $('[data-search-dropdown]');
    const searchResults = $('[data-search-results]');
    let searchDebounce = null;

    const runPredictiveSearch = async () => {
        if (!searchInput || !searchDropdown || !searchResults) return;
        const q = searchInput.value.trim();
        const type = searchType?.value || 'all';
        if (q.length < 1) {
            searchDropdown.classList.remove('is-open');
            return;
        }
        try {
            const resp = await fetch(`${BASE_URL}/api/search?q=${encodeURIComponent(q)}&type=${encodeURIComponent(type)}`);
            const data = await resp.json();
            const items = data.items || [];
            if (items.length === 0) {
                searchResults.innerHTML = `<p style="grid-column:1/-1;color:#666;font-size:1.4rem">No matching products for "${q}". Press Enter for full search.</p>`;
            } else {
                searchResults.innerHTML = items.map((item) => `
                    <a class="h-search-item" href="${item.url}">
                        <img src="${item.image}" alt="${item.title}">
                        <div>
                            <div class="h-search-item__title">${item.title}</div>
                            <div class="h-search-item__price">${formatMoney(item.price)}</div>
                        </div>
                    </a>
                `).join('');
            }
            searchDropdown.classList.add('is-open');
        } catch {
            searchDropdown.classList.remove('is-open');
        }
    };

    searchInput?.addEventListener('input', () => {
        clearTimeout(searchDebounce);
        searchDebounce = setTimeout(runPredictiveSearch, 180);
    });
    searchInput?.addEventListener('focus', () => {
        if (searchInput.value.trim().length > 0) runPredictiveSearch();
    });

    /* -------------------- Drawers & Modals Management -------------------- */
    const overlay = $('[data-overlay]');
    const closeAllOverlays = () => {
        $$('.h-drawer, .h-modal').forEach((el) => {
            el.classList.remove('is-open');
            el.setAttribute('aria-hidden', 'true');
        });
        overlay?.classList.remove('is-open');
        document.body.style.overflow = '';
    };

    const openLayer = (id) => {
        closeAllOverlays();
        const target = document.getElementById(id);
        if (!target) return;
        target.classList.add('is-open');
        target.setAttribute('aria-hidden', 'false');
        overlay?.classList.add('is-open');
        document.body.style.overflow = 'hidden';
    };

    $$('[data-open-drawer]').forEach((btn) => {
        btn.addEventListener('click', () => openLayer(btn.dataset.openDrawer));
    });

    $$('[data-close-all]').forEach((btn) => btn.addEventListener('click', closeAllOverlays));
    overlay?.addEventListener('click', closeAllOverlays);

    document.addEventListener('click', (e) => {
        if (!e.target.closest('[data-nav-dropdown]')) closeAllNav();
        if (!e.target.closest('.h-currency-wrap')) $('[data-currency-menu]')?.classList.remove('is-open');
        if (!e.target.closest('.h-search-pill-wrap')) searchDropdown?.classList.remove('is-open');
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeAllOverlays();
            closeAllNav();
            searchDropdown?.classList.remove('is-open');
        }
    });

    /* -------------------- Cart State & UI -------------------- */
    let cart = readJSON(STORAGE.CART, []);
    let activeCoupon = readJSON(STORAGE.COUPON, '');
    let giftWrap = readJSON(STORAGE.GIFT, false);
    let orderNote = readJSON(STORAGE.NOTE, '');

    const saveCartState = () => {
        writeJSON(STORAGE.CART, cart);
        writeJSON(STORAGE.COUPON, activeCoupon);
        writeJSON(STORAGE.GIFT, giftWrap);
        writeJSON(STORAGE.NOTE, orderNote);
    };

    const addToCart = (item) => {
        const qty = Math.max(1, parseInt(item.qty || 1, 10));
        const key = `${item.slug}::${item.variant || 'Default'}`;
        const existing = cart.find((c) => `${c.slug}::${c.variant}` === key);
        if (existing) {
            existing.qty += qty;
        } else {
            cart.push({
                slug: item.slug,
                title: item.title,
                price: parseFloat(item.price),
                image: item.image,
                variant: item.variant || 'Default',
                qty,
            });
        }
        saveCartState();
        renderCartUI();
        openLayer('cart-drawer');
        showToast(`${item.title} added to cart`);
    };

    const updateCartQty = (idx, delta) => {
        if (!cart[idx]) return;
        cart[idx].qty += delta;
        if (cart[idx].qty <= 0) cart.splice(idx, 1);
        saveCartState();
        renderCartUI();
    };

    const removeCartItem = (idx) => {
        cart.splice(idx, 1);
        saveCartState();
        renderCartUI();
    };

    const computeCartTotals = () => {
        const totalQty = cart.reduce((s, i) => s + i.qty, 0);
        const subtotal = cart.reduce((s, i) => s + i.price * i.qty, 0);
        const couponInfo = COUPONS[activeCoupon] || null;
        const discount = couponInfo ? subtotal * couponInfo.rate : 0;
        const wrapFee = giftWrap && totalQty > 0 ? 1.0 : 0;
        const finalTotal = Math.max(0, subtotal - discount + wrapFee);
        return { totalQty, subtotal, discount, wrapFee, finalTotal, couponInfo };
    };

    function renderCartUI() {
        const { totalQty, subtotal, discount, wrapFee, finalTotal, couponInfo } = computeCartTotals();

        $$('[data-cart-count]').forEach((el) => { el.textContent = String(totalQty); });
        $$('[data-cart-subtotal]').forEach((el) => { el.textContent = `${formatMoney(finalTotal)} ${currency.code}`; });

        // Free Shipping Bar ($500 threshold)
        const threshold = 500;
        const remaining = Math.max(0, threshold - subtotal);
        const pct = Math.min(100, (subtotal / threshold) * 100);
        $$('[data-shipping-bar]').forEach((bar) => { bar.style.width = `${pct}%`; });
        $$('[data-shipping-text]').forEach((txt) => {
            txt.textContent = remaining === 0
                ? 'You are eligible for free shipping!'
                : `Add ${formatMoney(remaining)} more for free express shipping.`;
        });

        const drawerContainer = $('[data-cart-items]');
        if (drawerContainer) {
            if (cart.length === 0) {
                drawerContainer.innerHTML = `
                    <div style="text-align:center;padding:4rem 1rem">
                        <p style="font-size:1.7rem;font-weight:700;margin-bottom:0.8rem">Your cart is currently empty</p>
                        <p style="color:#666;margin-bottom:2rem">Explore Scandinavian sofas, Danish chairs, and studio objects.</p>
                        <a class="h-btn h-btn--dark" href="${BASE_URL}/collections/all">Continue Shopping</a>
                    </div>
                `;
            } else {
                drawerContainer.innerHTML = cart.map((item, idx) => `
                    <div class="h-cart-item">
                        <a href="${BASE_URL}/products/${item.slug}"><img src="${item.image}" alt="${item.title}" loading="eager" decoding="sync"></a>
                        <div>
                            <a class="h-cart-item__title" href="${BASE_URL}/products/${item.slug}">${item.title}</a>
                            <div class="h-cart-item__variant">${item.variant}</div>
                            <div class="h-qty">
                                <button type="button" data-cart-dec="${idx}" aria-label="Decrease quantity">−</button>
                                <input type="text" readonly value="${item.qty}" aria-label="Quantity">
                                <button type="button" data-cart-inc="${idx}" aria-label="Increase quantity">+</button>
                            </div>
                        </div>
                        <div style="text-align:right;display:grid;gap:0.8rem">
                            <button type="button" data-cart-rm="${idx}" style="border:0;background:transparent;cursor:pointer;font-size:1.6rem;color:#666" aria-label="Remove item">×</button>
                            <strong>${formatMoney(item.price * item.qty)}</strong>
                        </div>
                    </div>
                `).join('') + (couponInfo ? `<p style="font-size:1.3rem;color:#0d8756;font-weight:700">✓ Coupon ${couponInfo.label} applied (−${formatMoney(discount)})</p>` : '');
            }
        }

        // Full Cart Page rendering
        const pageContainer = $('[data-cart-page-items]');
        if (pageContainer) {
            if (cart.length === 0) {
                pageContainer.innerHTML = `
                    <div style="padding:5rem 2rem;text-align:center;background:#f7f7f7;border-radius:1rem">
                        <h2 style="font-size:2.4rem;margin-bottom:1rem">Your cart is empty</h2>
                        <p style="color:#666;margin-bottom:2.4rem">Discover our latest chairs, lighting, and solid oak tables.</p>
                        <a class="h-btn h-btn--dark" href="${BASE_URL}/collections/all">Browse Shop All</a>
                    </div>
                `;
            } else {
                pageContainer.innerHTML = cart.map((item, idx) => `
                    <div class="h-cart-item" style="grid-template-columns:10rem 1fr auto auto;align-items:center">
                        <a href="${BASE_URL}/products/${item.slug}" style="display:block"><img src="${item.image}" alt="${item.title}" loading="eager" decoding="sync" style="width:10rem;height:10rem;object-fit:cover"></a>
                        <div>
                            <a class="h-cart-item__title" style="font-size:1.7rem" href="${BASE_URL}/products/${item.slug}">${item.title}</a>
                            <div class="h-cart-item__variant">${item.variant} · ${formatMoney(item.price)} each</div>
                            <button type="button" data-cart-rm="${idx}" style="border:0;background:transparent;padding:0;color:#c4301c;font-size:1.3rem;font-weight:600;cursor:pointer;text-decoration:underline">Remove</button>
                        </div>
                        <div class="h-qty">
                            <button type="button" data-cart-dec="${idx}">−</button>
                            <input type="text" readonly value="${item.qty}">
                            <button type="button" data-cart-inc="${idx}">+</button>
                        </div>
                        <strong style="font-size:1.7rem;min-width:9rem;text-align:right">${formatMoney(item.price * item.qty)}</strong>
                    </div>
                `).join('');
            }
            $('[data-cart-page-discount]')?.replaceChildren(document.createTextNode(couponInfo ? `−${formatMoney(discount)}` : formatMoney(0)));
            $('[data-cart-page-shipping]')?.replaceChildren(document.createTextNode(subtotal >= 500 || subtotal === 0 ? 'Free' : formatMoney(25)));
        }

        // Checkout Summary rendering
        const checkoutItems = $('[data-checkout-items]');
        if (checkoutItems) {
            if (cart.length === 0) {
                checkoutItems.innerHTML = '<p style="color:#666">Your cart is empty. Add products before checking out.</p>';
            } else {
                checkoutItems.innerHTML = cart.map((item) => `
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:1.2rem;padding:1rem 0;border-bottom:1px solid #eee">
                        <div style="display:flex;align-items:center;gap:1.2rem">
                            <img src="${item.image}" alt="${item.title}" style="width:5.4rem;height:5.4rem;border-radius:0.6rem;object-fit:cover;background:#f7f7f7">
                            <div>
                                <div style="font-weight:700;font-size:1.4rem">${item.title} × ${item.qty}</div>
                                <div style="font-size:1.25rem;color:#666">${item.variant}</div>
                            </div>
                        </div>
                        <strong>${formatMoney(item.price * item.qty)}</strong>
                    </div>
                `).join('');
            }
        }
    }

    document.addEventListener('click', (e) => {
        const inc = e.target.closest('[data-cart-inc]');
        const dec = e.target.closest('[data-cart-dec]');
        const rm = e.target.closest('[data-cart-rm]');
        if (inc) updateCartQty(parseInt(inc.dataset.cartInc, 10), 1);
        if (dec) updateCartQty(parseInt(dec.dataset.cartDec, 10), -1);
        if (rm) removeCartItem(parseInt(rm.dataset.cartRm, 10));

        const quickAdd = e.target.closest('[data-quick-add]');
        if (quickAdd) {
            addToCart({
                slug: quickAdd.dataset.slug,
                title: quickAdd.dataset.title,
                price: quickAdd.dataset.price,
                image: quickAdd.dataset.image,
                variant: quickAdd.dataset.variant,
                qty: 1,
            });
        }
    });

    // Gift wrap, notes, and coupons
    const giftEl = $('[data-gift-wrap]');
    if (giftEl) {
        giftEl.checked = !!giftWrap;
        giftEl.addEventListener('change', () => {
            giftWrap = giftEl.checked;
            saveCartState();
            renderCartUI();
        });
    }

    const noteEl = $('[data-order-note]');
    if (noteEl) {
        noteEl.value = orderNote;
        noteEl.addEventListener('input', () => {
            orderNote = noteEl.value;
            saveCartState();
        });
    }

    $$('[data-cart-tool]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const name = btn.dataset.cartTool;
            $$('[data-cart-tool-panel]').forEach((panel) => {
                const match = panel.dataset.cartToolPanel === name;
                const show = match && panel.hidden;
                panel.hidden = !show;
                if (panel.dataset.cartToolPanel === 'coupon') {
                    panel.style.display = show ? 'flex' : 'none';
                }
            });
        });
    });

    const applyCouponCode = (raw) => {
        const code = String(raw || '').trim().toUpperCase();
        if (!COUPONS[code]) {
            showToast('Invalid code. Try FLASH30, WELCOME10, or SOFA15.');
            return;
        }
        activeCoupon = code;
        saveCartState();
        renderCartUI();
        showToast(`Coupon ${code} applied!`);
    };

    $('[data-apply-coupon]')?.addEventListener('click', () => {
        applyCouponCode($('[data-coupon-input]')?.value);
    });

    $$('[data-copy-code]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const code = btn.dataset.copyCode;
            navigator.clipboard?.writeText(code).catch(() => {});
            if (COUPONS[code]) {
                activeCoupon = code;
                saveCartState();
                renderCartUI();
            }
            showToast(`Discount code ${code} copied & applied!`);
        });
    });

    /* -------------------- Quick View & Lookbook Modals -------------------- */
    document.addEventListener('click', (e) => {
        const qvBtn = e.target.closest('[data-quick-view]');
        if (qvBtn) {
            const prod = CATALOG[qvBtn.dataset.quickView];
            const body = $('[data-quick-view-body]');
            if (!prod || !body) return;
            const firstColor = prod.colors?.[0]?.name || 'Default';
            const firstMat = prod.materials?.find((m) => m.available)?.name || '';
            body.innerHTML = `
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(26rem,1fr));gap:3rem;align-items:center">
                    <div style="aspect-ratio:1/1;border-radius:1rem;overflow:hidden;background:#f7f7f7">
                        <img id="qv-main-img" src="${ASSETS_URL}/${prod.images[0]}" alt="${prod.title}" style="width:100%;height:100%;object-fit:cover">
                    </div>
                    <div style="display:grid;gap:1.4rem">
                        <span style="font-size:1.2rem;font-weight:700;text-transform:uppercase;color:#666">${prod.type}</span>
                        <h2 style="font-size:2.8rem;line-height:1.15">${prod.title}</h2>
                        <div style="font-size:2.2rem;font-weight:700">${formatMoney(prod.price)} ${prod.compare_at_price ? `<del style="color:#666;font-size:1.6rem;font-weight:500">${formatMoney(prod.compare_at_price)}</del>` : ''}</div>
                        <p style="color:#666">${prod.short_desc}</p>
                        ${prod.colors?.length ? `<div><strong style="font-size:1.3rem">Color: <span id="qv-color-label">${firstColor}</span></strong><div class="h-swatches" style="margin-top:0.8rem">${prod.colors.map((c, i) => `<button type="button" class="h-swatch ${i === 0 ? 'is-active' : ''}" style="--swatch:${c.hex}" data-qv-color="${c.name}" data-qv-img="${ASSETS_URL}/${c.image}"></button>`).join('')}</div></div>` : ''}
                        <div style="display:flex;gap:1.2rem;margin-top:0.8rem">
                            <button type="button" class="h-btn h-btn--dark" id="qv-add-btn" style="flex:1">Add To Cart</button>
                            <a class="h-btn h-btn--outline" href="${BASE_URL}/products/${prod.slug}">Full Details</a>
                        </div>
                    </div>
                </div>
            `;
            let selectedColor = firstColor;
            $$('[data-qv-color]', body).forEach((sw) => {
                sw.addEventListener('click', () => {
                    $$('[data-qv-color]', body).forEach((s) => s.classList.remove('is-active'));
                    sw.classList.add('is-active');
                    selectedColor = sw.dataset.qvColor;
                    $('#qv-color-label', body).textContent = selectedColor;
                    $('#qv-main-img', body).src = sw.dataset.qvImg;
                });
            });
            $('#qv-add-btn', body)?.addEventListener('click', () => {
                addToCart({
                    slug: prod.slug,
                    title: prod.title,
                    price: prod.price,
                    image: $('#qv-main-img', body).src,
                    variant: firstMat ? `${selectedColor}, ${firstMat}` : selectedColor,
                    qty: 1,
                });
            });
            openLayer('quick-view-modal');
        }

        const lbBtn = e.target.closest('[data-open-lookbook]');
        if (lbBtn) {
            const lb = LOOKBOOKS[parseInt(lbBtn.dataset.openLookbook, 10)];
            const body = $('[data-lookbook-body]');
            if (!lb || !body) return;
            const prods = (lb.products || []).map((s) => CATALOG[s]).filter(Boolean);
            body.innerHTML = `
                <h2 style="font-size:2.4rem;margin-bottom:2rem">Shop the Look — ${lb.title}</h2>
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(20rem,1fr));gap:2rem">
                    ${prods.map((p) => `
                        <div style="border:1px solid #eee;border-radius:1rem;padding:1.4rem;display:grid;gap:1rem">
                            <a href="${BASE_URL}/products/${p.slug}" style="aspect-ratio:1/1;border-radius:0.6rem;overflow:hidden;background:#f7f7f7">
                                <img src="${ASSETS_URL}/${p.images[0]}" alt="${p.title}" style="width:100%;height:100%;object-fit:cover">
                            </a>
                            <a href="${BASE_URL}/products/${p.slug}" style="font-weight:700">${p.title}</a>
                            <strong>${formatMoney(p.price)}</strong>
                            <button type="button" class="h-btn h-btn--dark h-btn--sm" data-quick-add data-slug="${p.slug}" data-title="${p.title}" data-price="${p.price}" data-image="${ASSETS_URL}/${p.images[0]}" data-variant="${p.colors?.[0]?.name || 'Default'}">Add To Cart</button>
                        </div>
                    `).join('')}
                </div>
            `;
            openLayer('lookbook-modal');
        }
    });

    /* -------------------- Product Card Swatches -------------------- */
    document.addEventListener('click', (e) => {
        const sw = e.target.closest('[data-swatch-img]');
        if (!sw) return;
        const card = sw.closest('[data-product-card]');
        if (!card) return;
        const img = card.querySelector('[data-card-image]');
        if (img) img.src = sw.dataset.swatchImg;
        card.querySelectorAll('.h-swatch').forEach((b) => b.classList.remove('is-active'));
        sw.classList.add('is-active');
    });

    /* -------------------- Wishlist -------------------- */
    let wishlist = readJSON(STORAGE.WISHLIST, []);
    const syncWishlistButtons = () => {
        $$('[data-wishlist-toggle]').forEach((btn) => {
            const active = wishlist.includes(btn.dataset.wishlistToggle);
            btn.classList.toggle('is-wished', active);
            const svg = btn.querySelector('svg');
            if (svg) svg.setAttribute('fill', active ? 'currentColor' : 'none');
        });
    };
    document.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-wishlist-toggle]');
        if (!btn) return;
        const slug = btn.dataset.wishlistToggle;
        if (wishlist.includes(slug)) {
            wishlist = wishlist.filter((s) => s !== slug);
            showToast('Removed from wishlist');
        } else {
            wishlist.push(slug);
            showToast('Saved to wishlist');
        }
        writeJSON(STORAGE.WISHLIST, wishlist);
        syncWishlistButtons();
    });

    /* -------------------- Sliders & Carousels -------------------- */
    const initSimpleSlider = (rootAttr, slideAttr, dotAttr, prevAttr, nextAttr, autoMs = 6000) => {
        const root = $(`[${rootAttr}]`);
        if (!root) return;
        const slides = $$(`[${slideAttr}]`, root);
        const dots = $$(`[${dotAttr}]`, root);
        let idx = 0;
        const go = (n) => {
            idx = (n + slides.length) % slides.length;
            slides.forEach((s, i) => s.classList.toggle('is-active', i === idx));
            dots.forEach((d, i) => d.classList.toggle('is-active', i === idx));
        };
        $(`[${prevAttr}]`, root)?.addEventListener('click', () => go(idx - 1));
        $(`[${nextAttr}]`, root)?.addEventListener('click', () => go(idx + 1));
        dots.forEach((d, i) => d.addEventListener('click', () => go(i)));
        if (autoMs > 0) {
            let timer = setInterval(() => go(idx + 1), autoMs);
            root.addEventListener('mouseenter', () => clearInterval(timer));
            root.addEventListener('mouseleave', () => { timer = setInterval(() => go(idx + 1), autoMs); });
        }
    };
    initSimpleSlider('data-hero-slider', 'data-hero-slide', 'data-hero-dot', 'data-hero-prev', 'data-hero-next', 6500);
    initSimpleSlider('data-deals-slider', 'data-deals-slide', 'data-deals-dot', 'data-deals-prev', 'data-deals-next', 7000);

    // Tabbed Carousel (New Arrivals / Hot Items)
    $$('[data-tab-carousel]').forEach((section) => {
        const tabs = $$('[data-tab-switch]', section);
        const panels = $$('[data-tab-panel]', section);
        tabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                const key = tab.dataset.tabSwitch;
                tabs.forEach((t) => {
                    t.classList.toggle('is-active', t.dataset.tabSwitch === key);
                    t.setAttribute('aria-selected', t.dataset.tabSwitch === key ? 'true' : 'false');
                });
                panels.forEach((p) => { p.hidden = p.dataset.tabPanel !== key; });
            });
        });
    });

    // Horizontal Scroll Carousels + Progress Bar
    $$('[data-carousel-wrap]').forEach((wrap) => {
        const track = $('[data-carousel-track]', wrap);
        const fill = $('[data-carousel-progress]', wrap);
        const prev = $('[data-carousel-prev]', wrap);
        const next = $('[data-carousel-next]', wrap);
        if (!track) return;

        const updateBar = () => {
            if (!fill) return;
            const max = Math.max(1, track.scrollWidth - track.clientWidth);
            const ratio = Math.min(1, Math.max(0.24, (track.clientWidth + track.scrollLeft) / track.scrollWidth));
            fill.style.width = `${Math.round(ratio * 100)}%`;
            if (track.scrollLeft <= 2) fill.style.width = `${Math.round((track.clientWidth / Math.max(track.scrollWidth, 1)) * 100)}%`;
        };

        prev?.addEventListener('click', () => { track.scrollBy({ left: -track.clientWidth * 0.72, behavior: 'smooth' }); });
        next?.addEventListener('click', () => { track.scrollBy({ left: track.clientWidth * 0.72, behavior: 'smooth' }); });
        track.addEventListener('scroll', updateBar, { passive: true });
        window.addEventListener('resize', updateBar);
        setTimeout(updateBar, 80);
    });

    // Featured Collections Split Tabs
    $$('[data-collection-tabs]').forEach((sec) => {
        const btns = $$('[data-col-tab]', sec);
        const panels = $$('[data-col-panel]', sec);
        const hero = $('[data-col-hero]', sec);
        btns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const id = btn.dataset.colTab;
                btns.forEach((b) => b.classList.toggle('is-active', b.dataset.colTab === id));
                panels.forEach((p) => {
                    const active = p.dataset.colPanel === id;
                    p.classList.toggle('is-active', active);
                    if (active && hero && p.dataset.heroSrc) hero.src = p.dataset.heroSrc;
                });
            });
        });
    });

    // Our Favorite Products Slider
    const favSlider = $('[data-fav-slider]');
    if (favSlider) {
        const track = $('[data-fav-track]', favSlider);
        let favIdx = 0;
        const total = $$('.h-fav-slide', favSlider).length;
        const moveFav = (n) => {
            favIdx = (n + total) % total;
            if (track) track.style.transform = `translateX(-${favIdx * 100}%)`;
        };
        $$('[data-fav-prev]', favSlider).forEach((b) => b.addEventListener('click', () => moveFav(favIdx - 1)));
        $$('[data-fav-next]', favSlider).forEach((b) => b.addEventListener('click', () => moveFav(favIdx + 1)));
    }

    // Testimonials Stage Click Switch
    const testiWrap = $('[data-testimonials]');
    if (testiWrap) {
        const items = $$('[data-testi-item]', testiWrap);
        items.forEach((item) => {
            item.addEventListener('click', () => {
                items.forEach((i) => i.classList.remove('is-active'));
                item.classList.add('is-active');
            });
        });
    }

    /* -------------------- Flash Sale Countdown -------------------- */
    const cd = $('[data-countdown]');
    if (cd) {
        let totalSecs = (15 * 86400) + (11 * 3600) + (59 * 60) + 7;
        const dEl = $('[data-cd-days]', cd);
        const hEl = $('[data-cd-hours]', cd);
        const mEl = $('[data-cd-mins]', cd);
        const sEl = $('[data-cd-secs]', cd);
        const pad = (n) => String(n).padStart(2, '0');
        setInterval(() => {
            if (totalSecs > 0) totalSecs--;
            const d = Math.floor(totalSecs / 86400);
            const h = Math.floor((totalSecs % 86400) / 3600);
            const m = Math.floor((totalSecs % 3600) / 60);
            const s = totalSecs % 60;
            if (dEl) dEl.textContent = pad(d);
            if (hEl) hEl.textContent = pad(h);
            if (mEl) mEl.textContent = pad(m);
            if (sEl) sEl.textContent = pad(s);
        }, 1000);
    }

    /* -------------------- Newsletter Forms & 10% OFF Popup -------------------- */
    $$('[data-newsletter-form]').forEach((form) => {
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            writeJSON(STORAGE.POPUP_DISMISSED, true);
            closeAllOverlays();
            showToast('Welcome! Use code WELCOME10 for 10% off your first order.');
            form.reset();
        });
    });

    $$('[data-dismiss-newsletter]').forEach((btn) => {
        btn.addEventListener('click', () => {
            writeJSON(STORAGE.POPUP_DISMISSED, true);
            closeAllOverlays();
        });
    });

    if (document.body.classList.contains('hyper-home-page') && !readJSON(STORAGE.POPUP_DISMISSED, false)) {
        setTimeout(() => {
            if (!overlay?.classList.contains('is-open')) {
                openLayer('newsletter-modal');
            }
        }, 5500);
    }

    /* -------------------- Scroll Reveal -------------------- */
    const reveals = $$('.h-reveal');
    if ('IntersectionObserver' in window && reveals.length > 0) {
        const io = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    io.unobserve(entry.target);
                }
            });
        }, { threshold: 0.08 });
        reveals.forEach((r) => io.observe(r));
    } else {
        reveals.forEach((r) => r.classList.add('is-visible'));
    }

    /* -------------------- Collection Page Interactive Filters -------------------- */
    const colGrid = $('[data-catalog-grid]');
    if (colGrid) {
        const cards = $$('[data-product-card]', colGrid);
        const countEl = $('[data-collection-count]');
        const toggleFiltersBtn = $('[data-toggle-filters]');
        const sidebar = $('[data-filter-sidebar]');

        toggleFiltersBtn?.addEventListener('click', () => {
            sidebar?.classList.toggle('is-open');
        });

        $$('[data-view-mode]').forEach((btn) => {
            btn.addEventListener('click', () => {
                $$('[data-view-mode]').forEach((b) => b.classList.remove('is-active'));
                btn.classList.add('is-active');
                colGrid.classList.toggle('is-list', btn.dataset.viewMode === 'list');
            });
        });

        const applyClientFilters = () => {
            const avail = $$('[data-filter-avail]:checked').map((i) => i.value);
            const types = $$('[data-filter-type]:checked').map((i) => i.value);
            const colors = $$('[data-filter-color]:checked').map((i) => i.value);
            const minP = parseFloat($('[data-filter-min-price]')?.value || '0') || 0;
            const maxP = parseFloat($('[data-filter-max-price]')?.value || '99999') || 99999;

            let visible = 0;
            cards.forEach((card) => {
                const price = parseFloat(card.dataset.price || '0');
                const stock = card.dataset.inStock === '1' ? 'in-stock' : 'out-of-stock';
                const type = card.dataset.type || '';
                const pColors = (card.dataset.colors || '').split(',').filter(Boolean);

                const okAvail = avail.length === 0 || avail.includes(stock);
                const okType = types.length === 0 || types.includes(type);
                const okColor = colors.length === 0 || colors.some((c) => pColors.includes(c));
                const okPrice = price >= minP && price <= maxP;

                const show = okAvail && okType && okColor && okPrice;
                card.style.display = show ? '' : 'none';
                if (show) visible++;
            });

            if (countEl) countEl.textContent = `${visible} product${visible === 1 ? '' : 's'}`;
        };

        $$('[data-filter-avail], [data-filter-type], [data-filter-color], [data-filter-min-price], [data-filter-max-price], [data-price-range]').forEach((inp) => {
            inp.addEventListener('input', () => {
                if (inp.hasAttribute('data-price-range')) {
                    const maxInput = $('[data-filter-max-price]');
                    if (maxInput) maxInput.value = inp.value;
                } else if (inp.hasAttribute('data-filter-max-price')) {
                    const range = $('[data-price-range]');
                    if (range) range.value = inp.value || range.max;
                }
                applyClientFilters();
            });
        });

        $$('[data-reset-filters]').forEach((btn) => {
            btn.addEventListener('click', () => {
                $$('[data-filter-avail], [data-filter-type], [data-filter-color]').forEach((i) => { i.checked = false; });
                const maxR = $('[data-price-range]');
                const maxI = $('[data-filter-max-price]');
                const minI = $('[data-filter-min-price]');
                if (minI) minI.value = '0';
                const topVal = maxR ? maxR.max : (maxI?.getAttribute('value') || '99999');
                if (maxI) maxI.value = topVal;
                if (maxR) maxR.value = topVal;
                applyClientFilters();
            });
        });

        $('[data-collection-sort]')?.addEventListener('change', (e) => {
            const mode = e.target.value;
            const sorted = [...cards].sort((a, b) => {
                const pa = parseFloat(a.dataset.price || '0');
                const pb = parseFloat(b.dataset.price || '0');
                const ta = a.dataset.title || '';
                const tb = b.dataset.title || '';
                if (mode === 'price-asc') return pa - pb;
                if (mode === 'price-desc') return pb - pa;
                if (mode === 'title-asc') return ta.localeCompare(tb);
                return 0;
            });
            sorted.forEach((c) => colGrid.appendChild(c));
        });
    }

    /* -------------------- Product Detail Page Logic -------------------- */
    const pdpRoot = $('[data-pdp-root]');
    if (pdpRoot) {
        const slug = pdpRoot.dataset.slug;
        const prod = CATALOG[slug];
        if (prod) {
            // Track recently viewed
            let recent = readJSON(STORAGE.RECENT, []).filter((s) => s !== slug);
            recent.unshift(slug);
            writeJSON(STORAGE.RECENT, recent.slice(0, 4));
        }

        let selectedColor = pdpRoot.dataset.defaultColor || 'Default';
        let selectedMat = pdpRoot.dataset.defaultMaterial || '';
        const qtyInput = $('[data-pdp-qty]', pdpRoot);

        $$('[data-pdp-color]', pdpRoot).forEach((sw) => {
            sw.addEventListener('click', () => {
                $$('[data-pdp-color]', pdpRoot).forEach((s) => s.classList.remove('is-active'));
                sw.classList.add('is-active');
                selectedColor = sw.dataset.pdpColor;
                const lbl = $('[data-pdp-color-label]', pdpRoot);
                if (lbl) lbl.textContent = selectedColor;
                const firstImg = $('[data-pdp-first-img]', pdpRoot);
                if (firstImg && sw.dataset.pdpImg) firstImg.src = sw.dataset.pdpImg;
            });
        });

        $$('[data-pdp-material]', pdpRoot).forEach((btn) => {
            btn.addEventListener('click', () => {
                if (btn.disabled) return;
                $$('[data-pdp-material]', pdpRoot).forEach((b) => b.classList.remove('is-active'));
                btn.classList.add('is-active');
                selectedMat = btn.dataset.pdpMaterial;
                const lbl = $('[data-pdp-material-label]', pdpRoot);
                if (lbl) lbl.textContent = selectedMat;
            });
        });

        $('[data-pdp-qty-dec]', pdpRoot)?.addEventListener('click', () => {
            if (qtyInput) qtyInput.value = String(Math.max(1, parseInt(qtyInput.value || '1', 10) - 1));
        });
        $('[data-pdp-qty-inc]', pdpRoot)?.addEventListener('click', () => {
            if (qtyInput) qtyInput.value = String(parseInt(qtyInput.value || '1', 10) + 1);
        });

        $('[data-pdp-add]', pdpRoot)?.addEventListener('click', () => {
            if (!prod) return;
            const variant = selectedMat ? `${selectedColor}, ${selectedMat}` : selectedColor;
            addToCart({
                slug: prod.slug,
                title: prod.title,
                price: prod.price,
                image: $('[data-pdp-first-img]', pdpRoot)?.src || `${ASSETS_URL}/${prod.images[0]}`,
                variant,
                qty: parseInt(qtyInput?.value || '1', 10),
            });
        });

        $('[data-pdp-buy-now]', pdpRoot)?.addEventListener('click', () => {
            if (!prod) return;
            const variant = selectedMat ? `${selectedColor}, ${selectedMat}` : selectedColor;
            addToCart({
                slug: prod.slug,
                title: prod.title,
                price: prod.price,
                image: $('[data-pdp-first-img]', pdpRoot)?.src || `${ASSETS_URL}/${prod.images[0]}`,
                variant,
                qty: parseInt(qtyInput?.value || '1', 10),
            });
            window.location.href = `${BASE_URL}/checkout`;
        });
    }

    /* -------------------- Wishlist & Recently Viewed Containers -------------------- */
    const recentGrid = $('[data-recently-viewed]');
    if (recentGrid) {
        const recentSlugs = readJSON(STORAGE.RECENT, []).filter((s) => s !== recentGrid.dataset.exclude);
        const list = recentSlugs.map((s) => CATALOG[s]).filter(Boolean).slice(0, 4);
        if (list.length > 0) {
            recentGrid.innerHTML = list.map((p) => `
                <article class="h-pcard">
                    <div class="h-pcard__media">
                        <a href="${BASE_URL}/products/${p.slug}"><img src="${ASSETS_URL}/${p.images[0]}" alt="${p.title}"></a>
                    </div>
                    <div class="h-pcard__info">
                        <span class="h-pcard__type">${p.type}</span>
                        <a class="h-pcard__title" href="${BASE_URL}/products/${p.slug}">${p.title}</a>
                        <div class="h-pcard__price"><span>${formatMoney(p.price)}</span></div>
                    </div>
                </article>
            `).join('');
        } else {
            recentGrid.closest('section')?.setAttribute('hidden', 'true');
        }
    }

    const wishlistGrid = $('[data-wishlist-grid]');
    if (wishlistGrid) {
        const items = wishlist.map((s) => CATALOG[s]).filter(Boolean);
        if (items.length === 0) {
            wishlistGrid.innerHTML = `<div style="grid-column:1/-1;text-align:center;padding:5rem;background:#f7f7f7;border-radius:1rem"><h2>Your wishlist is empty</h2><p style="color:#666;margin:1rem 0 2rem">Tap the heart icon on any product card to save pieces for later.</p><a class="h-btn h-btn--dark" href="${BASE_URL}/collections/all">Explore Products</a></div>`;
        } else {
            wishlistGrid.innerHTML = items.map((p) => `
                <article class="h-pcard">
                    <div class="h-pcard__media">
                        <a href="${BASE_URL}/products/${p.slug}"><img src="${ASSETS_URL}/${p.images[0]}" alt="${p.title}"></a>
                    </div>
                    <div class="h-pcard__info">
                        <span class="h-pcard__type">${p.type}</span>
                        <a class="h-pcard__title" href="${BASE_URL}/products/${p.slug}">${p.title}</a>
                        <div class="h-pcard__price"><span>${formatMoney(p.price)}</span></div>
                        <div style="display:flex;gap:0.8rem;margin-top:0.8rem">
                            <button type="button" class="h-btn h-btn--dark h-btn--sm" data-quick-add data-slug="${p.slug}" data-title="${p.title}" data-price="${p.price}" data-image="${ASSETS_URL}/${p.images[0]}" data-variant="${p.colors?.[0]?.name || 'Default'}">Add To Cart</button>
                            <button type="button" class="h-btn h-btn--outline h-btn--sm" data-wishlist-toggle="${p.slug}" onclick="setTimeout(()=>location.reload(),150)">Remove</button>
                        </div>
                    </div>
                </article>
            `).join('');
        }
    }

    /* -------------------- Demo Account / Checkout Forms -------------------- */
    const user = readJSON(STORAGE.USER, null);
    if (user?.name) {
        $$('[data-account-label]').forEach((el) => { el.textContent = user.name; });
        $$('[data-account-name]').forEach((el) => { el.textContent = user.name; });
        $$('[data-account-email]').forEach((el) => { el.textContent = user.email; });
    }

    $('[data-login-form]')?.addEventListener('submit', (e) => {
        e.preventDefault();
        const email = e.target.querySelector('input[type="email"]')?.value || 'alex@garacestore.com';
        writeJSON(STORAGE.USER, { name: email.split('@')[0], email });
        showToast('Signed in successfully');
        setTimeout(() => { window.location.href = `${BASE_URL}/account`; }, 500);
    });

    $('[data-register-form]')?.addEventListener('submit', (e) => {
        e.preventDefault();
        const name = e.target.querySelector('input[name="name"]')?.value || 'Studio Member';
        const email = e.target.querySelector('input[type="email"]')?.value || 'member@garacestore.com';
        writeJSON(STORAGE.USER, { name, email });
        showToast('Account created!');
        setTimeout(() => { window.location.href = `${BASE_URL}/account`; }, 500);
    });

    $('[data-logout-btn]')?.addEventListener('click', () => {
        localStorage.removeItem(STORAGE.USER);
        window.location.href = `${BASE_URL}/account/login`;
    });

    $('[data-contact-form]')?.addEventListener('submit', (e) => {
        e.preventDefault();
        showToast('Message received! Our studio team will reply within 1 business day.');
        e.target.reset();
    });

    $('[data-checkout-form]')?.addEventListener('submit', (e) => {
        e.preventDefault();
        cart = [];
        saveCartState();
        renderCartUI();
        const box = $('[data-checkout-success]');
        if (box) {
            box.hidden = false;
            e.target.hidden = true;
        }
        showToast('Order placed! Confirmation sent.');
    });

    /* -------------------- Initialize -------------------- */
    refreshAllPrices();
    renderCartUI();
    syncWishlistButtons();
})();
