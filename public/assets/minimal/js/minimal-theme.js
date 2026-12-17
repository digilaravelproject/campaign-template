/* ==========================================================================
   VOLTIX MINIMAL THEME — INTERACTIVE STOREFRONT ENGINE
   ========================================================================== */
(() => {
    'use strict';

    const CATALOG = window.MINIMAL_CATALOG || {};
    const ROUTES = window.MINIMAL_ROUTES || {
        base: '/minimal',
        cart: '/minimal/cart',
        checkout: '/minimal/checkout',
        search: '/minimal/search',
        searchApi: '/minimal/api/search',
        newsletterApi: '/minimal/api/newsletter',
        contactApi: '/minimal/api/contact',
    };
    const CSRF = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const FREE_SHIP_THRESHOLD = 399;

    const KEYS = {
        CART: 'minimal_cart_v1',
        NOTE: 'minimal_note_v1',
        COUPON: 'minimal_coupon_v1',
        CURRENCY: 'minimal_currency_v1',
        RECENT: 'minimal_recent_v1',
        ORDERS: 'minimal_orders_v1',
    };

    const COUPONS = {
        SAVE15: { rate: 0.15, label: '15% OFF (SAVE15)' },
        WELCOME10: { rate: 0.10, label: '10% OFF (WELCOME10)' },
        VIP30: { rate: 0.30, label: '30% OFF (VIP30)' },
    };

    const $ = (sel, root = document) => root.querySelector(sel);
    const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));

    const readJSON = (key, fallback) => {
        try {
            const v = localStorage.getItem(key);
            return v ? JSON.parse(v) : fallback;
        } catch {
            return fallback;
        }
    };
    const writeJSON = (key, val) => {
        try { localStorage.setItem(key, JSON.stringify(val)); } catch {}
    };

    /* -------------------- Toast -------------------- */
    let toastTimer = null;
    const toast = (msg) => {
        const el = $('[data-minimal-toast]');
        if (!el) return;
        el.textContent = msg;
        el.classList.add('is-visible');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => el.classList.remove('is-visible'), 2600);
    };

    /* -------------------- Currency & Localization -------------------- */
    let currency = readJSON(KEYS.CURRENCY, { code: 'USD', rate: 1, symbol: '$' });

    const fmtMoney = (usd) => {
        const val = Number(usd || 0) * Number(currency.rate || 1);
        return `${currency.symbol}${val.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
    };

    const refreshPrices = () => {
        $$('[data-money]').forEach((el) => {
            const amt = parseFloat(el.dataset.money || '0');
            el.textContent = fmtMoney(amt);
        });
        $$('[data-currency-label]').forEach((el) => {
            el.textContent = currency.code;
        });
    };

    $('[data-currency-toggle]')?.addEventListener('click', (e) => {
        e.stopPropagation();
        $('[data-lang-menu]')?.classList.remove('is-open');
        $('[data-currency-menu]')?.classList.toggle('is-open');
    });
    $('[data-lang-toggle]')?.addEventListener('click', (e) => {
        e.stopPropagation();
        $('[data-currency-menu]')?.classList.remove('is-open');
        $('[data-lang-menu]')?.classList.toggle('is-open');
    });

    $$('[data-currency-menu] button').forEach((btn) => {
        btn.addEventListener('click', () => {
            currency = {
                code: btn.dataset.currency || 'USD',
                rate: parseFloat(btn.dataset.rate || '1'),
                symbol: btn.dataset.symbol || '$',
            };
            writeJSON(KEYS.CURRENCY, currency);
            $$('[data-currency-menu] button').forEach((b) => b.classList.remove('is-active'));
            btn.classList.add('is-active');
            $('[data-currency-menu]')?.classList.remove('is-open');
            refreshPrices();
            renderCartUI();
            toast(`Currency switched to ${currency.code}`);
        });
    });

    $$('[data-lang-menu] button').forEach((btn) => {
        btn.addEventListener('click', () => {
            const lang = btn.dataset.lang || 'English';
            $$('[data-lang-menu] button').forEach((b) => b.classList.remove('is-active'));
            btn.classList.add('is-active');
            $$('[data-lang-label]').forEach((el) => { el.textContent = lang; });
            $('[data-lang-menu]')?.classList.remove('is-open');
            toast(`Language set to ${lang}`);
        });
    });

    document.addEventListener('click', () => {
        $('[data-currency-menu]')?.classList.remove('is-open');
        $('[data-lang-menu]')?.classList.remove('is-open');
        $('[data-sort-menu]')?.classList.remove('is-open');
    });

    /* -------------------- Collection Sort Dropdown -------------------- */
    const sortDd = $('[data-sort-dropdown]');
    if (sortDd) {
        const sortBtn = $('[data-sort-toggle]', sortDd);
        const sortMenu = $('[data-sort-menu]', sortDd);
        const sortForm = sortDd.closest('[data-sort-form]');
        const sortInput = sortForm ? $('[data-sort-input]', sortForm) : null;

        sortBtn?.addEventListener('click', (e) => {
            e.stopPropagation();
            const open = sortMenu?.classList.toggle('is-open');
            sortBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
        $$('[data-sort-value]', sortDd).forEach((opt) => {
            opt.addEventListener('click', () => {
                if (sortInput) sortInput.value = opt.dataset.sortValue;
                sortForm?.submit();
            });
        });
    }

    /* -------------------- Sticky Header & Overlay -------------------- */
    const headerWrap = $('[data-minimal-header]');
    const isHome = document.body.dataset.home === '1';
    const syncHeader = () => {
        if (!headerWrap) return;
        if (!isHome || window.scrollY > 36) {
            headerWrap.classList.add('sticky_header');
        } else {
            headerWrap.classList.remove('sticky_header');
        }
        const spb = $('[data-spb]');
        if (spb) {
            spb.classList.toggle('is-scrolled', window.scrollY > 500);
            const topBtn = $('[data-spb-top]');
            if (topBtn) {
                topBtn.style.opacity = window.scrollY > 500 ? '1' : '0';
                topBtn.style.pointerEvents = window.scrollY > 500 ? 'auto' : 'none';
            }
        }
    };
    window.addEventListener('scroll', syncHeader, { passive: true });
    syncHeader();

    $('[data-spb-top]')?.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    /* -------------------- Drawers & Modals -------------------- */
    const closeAllDrawers = () => {
        $$('.drawer_wrapper.active').forEach((d) => {
            d.classList.remove('active');
            d.setAttribute('aria-hidden', 'true');
        });
        document.body.removeAttribute('scroll-lock');
    };

    const openDrawer = (id) => {
        const el = document.getElementById(id);
        if (!el) return;
        closeAllDrawers();
        el.classList.add('active');
        el.setAttribute('aria-hidden', 'false');
        document.body.setAttribute('scroll-lock', '');
        if (id === 'search_drawer') {
            setTimeout(() => $('[data-predictive-input]', el)?.focus(), 120);
        }
    };

    $$('[data-drawer]').forEach((trigger) => {
        trigger.addEventListener('click', (e) => {
            e.preventDefault();
            openDrawer(trigger.dataset.drawer);
        });
    });

    $$('[data-drawer-close]').forEach((btn) => {
        btn.addEventListener('click', closeAllDrawers);
    });

    $$('.drawer_wrapper').forEach((d) => {
        d.addEventListener('click', (e) => {
            if (e.target === d) closeAllDrawers();
        });
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeAllDrawers();
            $('#minimal_filter_modal')?.classList.remove('active');
            $('#promo_newsletter_modal')?.classList.remove('active');
            $('#size_chart_modal')?.classList.remove('active');
            $('#minimal_lightbox')?.classList.remove('active');
        }
    });

    // Mobile Menu Drill-down
    $$('[data-mm-open]').forEach((btn) => {
        btn.addEventListener('click', () => {
            document.getElementById(btn.dataset.mmOpen)?.setAttribute('open', '');
        });
    });
    $$('[data-mm-back]').forEach((btn) => {
        btn.addEventListener('click', () => {
            btn.closest('.mobile_menu_next_page')?.removeAttribute('open');
        });
    });

    /* -------------------- Hero Slider -------------------- */
    const hero = $('[data-hero-slider]');
    if (hero) {
        const slides = $$('[data-hero-slide]', hero);
        const thumbs = $$('[data-hero-thumb]', hero);
        let activeIdx = 0;
        let heroTimer = null;

        const goSlide = (idx) => {
            activeIdx = (idx + slides.length) % slides.length;
            slides.forEach((s, i) => s.classList.toggle('is-active', i === activeIdx));
            thumbs.forEach((t, i) => {
                t.classList.toggle('is-active', i === activeIdx);
                const btn = $('button', t);
                if (btn) btn.setAttribute('aria-selected', i === activeIdx ? 'true' : 'false');
            });
        };

        const startAuto = () => {
            clearInterval(heroTimer);
            if (slides.length > 1) {
                heroTimer = setInterval(() => goSlide(activeIdx + 1), 6000);
            }
        };

        thumbs.forEach((t, i) => {
            t.addEventListener('click', () => {
                goSlide(i);
                startAuto();
            });
        });

        hero.addEventListener('mouseenter', () => clearInterval(heroTimer));
        hero.addEventListener('mouseleave', startAuto);
        startAuto();
    }

    /* -------------------- Smooth Horizontal Tracks + Progress Bars -------------------- */
    const updateScrollBar = (track) => {
        const key = track.dataset.hscroll;
        const bar = $(`[data-hscroll-bar="${key}"] .minimal-progressbar-fill`);
        if (!bar) return;
        const maxScroll = track.scrollWidth - track.clientWidth;
        if (maxScroll <= 2) {
            bar.style.width = '100%';
            bar.style.left = '0%';
            return;
        }
        const ratio = track.clientWidth / track.scrollWidth;
        const pctWidth = Math.max(18, Math.min(85, ratio * 100));
        const leftPct = (track.scrollLeft / maxScroll) * (100 - pctWidth);
        bar.style.width = `${pctWidth}%`;
        bar.style.left = `${leftPct}%`;
    };

    $$('[data-hscroll]').forEach((track) => {
        let isDown = false;
        let startX = 0;
        let scrollLeft = 0;
        let moved = false;

        track.addEventListener('mousedown', (e) => {
            isDown = true;
            moved = false;
            startX = e.pageX - track.offsetLeft;
            scrollLeft = track.scrollLeft;
        });
        window.addEventListener('mouseup', () => {
            isDown = false;
            track.classList.remove('is-dragging');
        });
        track.addEventListener('mousemove', (e) => {
            if (!isDown) return;
            const x = e.pageX - track.offsetLeft;
            if (Math.abs(x - startX) > 6) {
                moved = true;
                track.classList.add('is-dragging');
            }
            if (moved) {
                e.preventDefault();
                track.scrollLeft = scrollLeft - (x - startX) * 1.25;
            }
        });
        track.addEventListener('scroll', () => updateScrollBar(track), { passive: true });
        window.addEventListener('resize', () => updateScrollBar(track), { passive: true });
        updateScrollBar(track);
    });

    /* -------------------- Tabbed Collections (THE STYLE EDIT) -------------------- */
    $$('[data-pts-tab]').forEach((tabBtn) => {
        tabBtn.addEventListener('click', () => {
            const section = tabBtn.closest('.pts_wrapper');
            const targetKey = tabBtn.dataset.ptsTab;
            if (!section) return;
            $$('[data-pts-tab]', section).forEach((b) => {
                const act = b === tabBtn;
                b.classList.toggle('is-active', act);
                b.setAttribute('aria-selected', act ? 'true' : 'false');
            });
            $$('[data-pts-panel]', section).forEach((panel) => {
                const show = panel.dataset.ptsPanel === targetKey;
                panel.hidden = !show;
                if (show) {
                    const tr = $('[data-hscroll]', panel);
                    if (tr) updateScrollBar(tr);
                }
            });
        });
    });

    /* -------------------- Seasonal Showcase -------------------- */
    const showcase = $('[data-seasonal-showcase]');
    if (showcase) {
        const slides = $$('[data-cts-slide]', showcase);
        const triggers = $$('[data-cts-trigger]', showcase);
        const panels = $$('[data-cts-panel]', showcase);
        const activateSeason = (idx) => {
            slides.forEach((s, i) => s.classList.toggle('is-revealed', i === idx));
            triggers.forEach((t, i) => t.classList.toggle('is-active', i === idx));
            panels.forEach((p, i) => {
                p.hidden = i !== idx;
                p.classList.toggle('is-animating', i === idx);
            });
        };
        triggers.forEach((tr) => {
            const idx = parseInt(tr.dataset.ctsTrigger || '0', 10);
            tr.addEventListener('mouseenter', () => activateSeason(idx));
            tr.addEventListener('focus', () => activateSeason(idx));
        });
    }

    /* -------------------- Product Card Swatch Switching -------------------- */
    document.addEventListener('click', (e) => {
        const sw = e.target.closest('[data-swatch-img]');
        if (!sw) return;
        const card = sw.closest('[data-product-card]');
        if (!card) return;
        const img = $('[data-card-main-img]', card);
        if (img && sw.dataset.swatchImg) img.src = sw.dataset.swatchImg;
        $$('[data-swatch-img]', card).forEach((b) => b.classList.remove('pc_swatch--active'));
        sw.classList.add('pc_swatch--active');
    });

    /* -------------------- Featured Product Widget (Homepage) -------------------- */
    const fpWidget = $('[data-fp-widget]');
    if (fpWidget) {
        const slug = fpWidget.dataset.fpWidget;
        let fpColor = $('[data-fp-color-label]', fpWidget)?.textContent?.trim() || '';
        const mainImg = $('[data-fp-main-img]', fpWidget);

        $$('[data-fp-swatch]', fpWidget).forEach((btn) => {
            btn.addEventListener('click', () => {
                fpColor = btn.dataset.fpSwatch;
                const lbl = $('[data-fp-color-label]', fpWidget);
                if (lbl) lbl.textContent = fpColor;
                $$('[data-fp-swatch]', fpWidget).forEach((b) => b.classList.remove('pc_swatch--active'));
                btn.classList.add('pc_swatch--active');
                if (mainImg && btn.dataset.fpSwatchImg) mainImg.src = btn.dataset.fpSwatchImg;
                const tIdx = btn.dataset.fpThumbIdx;
                $$('[data-fp-thumb]', fpWidget).forEach((t) => {
                    const match = t.dataset.fpThumb === tIdx;
                    t.setAttribute('aria-selected', match ? 'true' : 'false');
                    t.style.border = match ? '2px solid #26292c' : '1px solid #d7dce4';
                });
            });
        });

        $$('[data-fp-thumb]', fpWidget).forEach((btn) => {
            btn.addEventListener('click', () => {
                if (mainImg && btn.dataset.fpThumbSrc) mainImg.src = btn.dataset.fpThumbSrc;
                $$('[data-fp-thumb]', fpWidget).forEach((t) => {
                    const match = t === btn;
                    t.setAttribute('aria-selected', match ? 'true' : 'false');
                    t.style.border = match ? '2px solid #26292c' : '1px solid #d7dce4';
                });
            });
        });

        $('[data-fp-add]', fpWidget)?.addEventListener('click', () => {
            addToCart(slug, { color: fpColor, size: 'M', qty: 1 });
        });
    }

    /* -------------------- Build Your Own Bundle -------------------- */
    const bndRoot = $('[data-bundle-builder]');
    if (bndRoot) {
        let bundle = [];
        const renderBundle = () => {
            const countEl = $('[data-bnd-count]', bndRoot);
            const subEl = $('[data-bnd-subtotal]', bndRoot);
            const addBtn = $('[data-bnd-add-cart]', bndRoot);
            const slots = $$('[data-bnd-slot]', bndRoot);

            slots.forEach((slotEl, i) => {
                const item = bundle[i];
                if (item) {
                    slotEl.innerHTML = `
                        <div class="bnd_slot_media"><img src="${item.image}" alt="${item.title}"></div>
                        <button type="button" class="bnd_slot_remove" data-bnd-remove="${i}" aria-label="Remove ${item.title}">&times;</button>
                    `;
                } else {
                    slotEl.innerHTML = '<span class="bnd_slot_empty">+</span>';
                }
            });

            if (countEl) countEl.textContent = `${bundle.length}/4`;
            const total = bundle.reduce((sum, x) => sum + x.price, 0);
            if (subEl) {
                subEl.dataset.money = String(total);
                subEl.textContent = fmtMoney(total);
            }
            if (addBtn) {
                addBtn.disabled = bundle.length === 0;
                addBtn.classList.toggle('btn--disabled', bundle.length === 0);
            }
        };

        bndRoot.addEventListener('click', (e) => {
            const pick = e.target.closest('[data-bnd-pick]');
            if (pick) {
                if (bundle.length >= 4) {
                    toast('Bundle is full (4/4 items). Remove an item to swap.');
                    return;
                }
                const p = CATALOG[pick.dataset.bndPick];
                if (!p) return;
                bundle.push({
                    slug: p.slug,
                    title: p.title,
                    price: Number(p.price),
                    image: p.images[0] || '',
                    size: p.sizes?.[0] || 'M',
                    color: p.colors?.[0]?.name || '',
                });
                renderBundle();
                toast(`Added ${p.title} to bundle (${bundle.length}/4)`);
                return;
            }
            const rem = e.target.closest('[data-bnd-remove]');
            if (rem) {
                const idx = parseInt(rem.dataset.bndRemove, 10);
                bundle.splice(idx, 1);
                renderBundle();
            }
        });

        $('[data-bnd-add-cart]', bndRoot)?.addEventListener('click', () => {
            if (!bundle.length) return;
            bundle.forEach((b) => addToCart(b.slug, { size: b.size, color: b.color, qty: 1 }, false));
            bundle = [];
            renderBundle();
            openDrawer('cart_drawer');
            toast('Bundle added to your cart');
        });
    }

    /* -------------------- Hotspot Shop The Look -------------------- */
    const hsRoot = $('[data-hotspot-section]');
    if (hsRoot) {
        const pins = $$('[data-hs-pin]', hsRoot);
        const items = $$('[data-hs-item]', hsRoot);
        const setHotspot = (idx) => {
            pins.forEach((p) => p.classList.toggle('is-active', p.dataset.hsPin === String(idx)));
            items.forEach((it) => it.classList.toggle('is-active', it.dataset.hsItem === String(idx)));
        };
        pins.forEach((p) => p.addEventListener('click', () => setHotspot(p.dataset.hsPin)));
        items.forEach((it) => it.addEventListener('mouseenter', () => setHotspot(it.dataset.hsItem)));
    }

    /* -------------------- Style Journal Desktop Showcase -------------------- */
    const spjRoot = $('[data-journal-showcase]');
    if (spjRoot) {
        const triggers = $$('[data-spj-trigger]', spjRoot);
        const layers = $$('[data-spj-layer]', spjRoot);
        const panels = $$('[data-spj-panel]', spjRoot);
        triggers.forEach((btn) => {
            btn.addEventListener('click', () => {
                const idx = parseInt(btn.dataset.spjTrigger || '0', 10);
                triggers.forEach((t, i) => t.classList.toggle('is-active', i === idx));
                layers.forEach((l, i) => {
                    l.dataset.state = i === idx ? 'active' : (i < idx ? 'prev' : 'next');
                });
                panels.forEach((p, i) => {
                    const act = i === idx;
                    p.dataset.state = act ? 'active' : (i < idx ? 'prev' : 'next');
                    p.style.opacity = act ? '1' : '0';
                    p.style.pointerEvents = act ? 'auto' : 'none';
                });
            });
        });
    }

    /* -------------------- Quick View Drawer -------------------- */
    document.addEventListener('click', (e) => {
        const qvBtn = e.target.closest('[data-quick-view]');
        if (!qvBtn) return;
        e.preventDefault();
        const p = CATALOG[qvBtn.dataset.quickView];
        if (!p) return;

        const body = $('[data-quick-view-body]');
        if (!body) return;

        let imgIdx = 0;
        let selSize = p.sizes?.[0] || 'M';
        let selColor = p.colors?.[0]?.name || '';
        const imgs = p.images?.length ? p.images : [''];

        body.innerHTML = `
            <div style="position:relative;border-radius:8px;overflow:hidden;background:#f3f3f6;aspect-ratio:4/5;margin-bottom:2rem;">
                <img src="${imgs[0]}" alt="${p.title}" data-qv-img style="width:100%;height:100%;object-fit:cover;">
                ${imgs.length > 1 ? `
                    <button type="button" data-qv-prev aria-label="Previous" style="position:absolute;left:1.2rem;top:50%;transform:translateY(-50%);width:3.8rem;height:3.8rem;border-radius:50%;background:rgba(255,255,255,0.92);border:1px solid #d5d7dc;">&larr;</button>
                    <button type="button" data-qv-next aria-label="Next" style="position:absolute;right:1.2rem;top:50%;transform:translateY(-50%);width:3.8rem;height:3.8rem;border-radius:50%;background:rgba(255,255,255,0.92);border:1px solid #d5d7dc;">&rarr;</button>
                ` : ''}
            </div>
            <h2 class="h3" style="margin-bottom:0.8rem;">${p.title}</h2>
            <div style="display:flex;align-items:baseline;gap:1rem;margin-bottom:1.2rem;">
                <span style="font-size:1.8rem;font-weight:700;">${fmtMoney(p.price)}</span>
                ${p.compare_at_price ? `<s style="font-size:1.5rem;color:#82868c;">${fmtMoney(p.compare_at_price)}</s>` : ''}
            </div>
            <div style="display:inline-flex;align-items:center;gap:0.7rem;margin-bottom:1.4rem;font-size:1.3rem;font-weight:600;color:#28af3d;">
                <span style="width:0.9rem;height:0.9rem;border-radius:50%;background:#28af3d;"></span>
                Only ${p.stock_count} left in Stock
            </div>
            ${p.colors?.length ? `
                <div style="margin-bottom:1.6rem;">
                    <p style="font-size:1.3rem;margin-bottom:0.6rem;">Color: <strong data-qv-color-lbl>${selColor}</strong></p>
                    <div style="display:flex;gap:0.8rem;">
                        ${p.colors.map((c, i) => `
                            <button type="button" class="pc_swatch ${i === 0 ? 'pc_swatch--active' : ''}" data-qv-color="${c.name}" data-qv-color-img="${imgs[i] || imgs[0]}" style="width:2.8rem;height:2.8rem;border-radius:5px;border:1px solid #cfd3dc;background:${c.hex};"></button>
                        `).join('')}
                    </div>
                </div>
            ` : ''}
            ${p.sizes?.length ? `
                <div style="margin-bottom:1.6rem;">
                    <p style="font-size:1.3rem;margin-bottom:0.6rem;">Size: <strong data-qv-size-lbl>${selSize}</strong></p>
                    <div style="display:flex;gap:0.7rem;flex-wrap:wrap;">
                        ${p.sizes.map((s, i) => `
                            <button type="button" class="btn_a ${i === 0 ? '' : 'btn--secondary'}" data-qv-size="${s}" style="padding:0.6rem 1.4rem;font-size:1.25rem;">${s}</button>
                        `).join('')}
                    </div>
                </div>
            ` : ''}
            <p class="small-text" style="color:#4a4e54;margin-bottom:2rem;">${p.short_desc}</p>
            <div style="display:flex;flex-direction:column;gap:1rem;">
                <button type="button" class="btn_a" data-qv-add style="width:100%;text-align:center;">ADD TO CART</button>
                <a href="${p.url}" class="btn_a btn--secondary" style="width:100%;text-align:center;">VIEW FULL DETAILS</a>
            </div>
        `;

        const imgEl = $('[data-qv-img]', body);
        $('[data-qv-prev]', body)?.addEventListener('click', () => {
            imgIdx = (imgIdx - 1 + imgs.length) % imgs.length;
            imgEl.src = imgs[imgIdx];
        });
        $('[data-qv-next]', body)?.addEventListener('click', () => {
            imgIdx = (imgIdx + 1) % imgs.length;
            imgEl.src = imgs[imgIdx];
        });
        $$('[data-qv-color]', body).forEach((b) => {
            b.addEventListener('click', () => {
                selColor = b.dataset.qvColor;
                const lbl = $('[data-qv-color-lbl]', body);
                if (lbl) lbl.textContent = selColor;
                if (b.dataset.qvColorImg) imgEl.src = b.dataset.qvColorImg;
                $$('[data-qv-color]', body).forEach((x) => x.classList.remove('pc_swatch--active'));
                b.classList.add('pc_swatch--active');
            });
        });
        $$('[data-qv-size]', body).forEach((b) => {
            b.addEventListener('click', () => {
                selSize = b.dataset.qvSize;
                const lbl = $('[data-qv-size-lbl]', body);
                if (lbl) lbl.textContent = selSize;
                $$('[data-qv-size]', body).forEach((x) => x.classList.toggle('btn--secondary', x !== b));
            });
        });
        $('[data-qv-add]', body)?.addEventListener('click', () => {
            addToCart(p.slug, { size: selSize, color: selColor, qty: 1 });
        });

        openDrawer('quick_view_drawer');
    });

    /* -------------------- Shopping Cart Engine -------------------- */
    let cart = readJSON(KEYS.CART, []);
    let orderNote = readJSON(KEYS.NOTE, '');
    let activeCoupon = readJSON(KEYS.COUPON, '');

    const saveCart = () => writeJSON(KEYS.CART, cart);

    const addToCart = (slug, opts = {}, openCartDrawer = true) => {
        const p = CATALOG[slug];
        if (!p) return;
        const size = opts.size || p.sizes?.[0] || 'M';
        const color = opts.color || p.colors?.[0]?.name || '';
        const qty = Math.max(1, parseInt(opts.qty || 1, 10));

        const existing = cart.find((item) => item.slug === slug && item.size === size && item.color === color);
        if (existing) {
            existing.qty += qty;
        } else {
            cart.push({
                slug,
                title: p.title,
                price: Number(p.price),
                image: p.images?.[0] || '',
                url: p.url,
                size,
                color,
                qty,
            });
        }
        saveCart();
        renderCartUI();
        if (openCartDrawer) {
            openDrawer('cart_drawer');
        }
        toast(`Added ${p.title} to your bag`);
    };

    const getCartTotals = () => {
        const count = cart.reduce((s, it) => s + it.qty, 0);
        const subtotal = cart.reduce((s, it) => s + it.price * it.qty, 0);
        const couponObj = COUPONS[activeCoupon] || null;
        const discount = couponObj ? subtotal * couponObj.rate : 0;
        const finalTotal = Math.max(0, subtotal - discount);
        return { count, subtotal, discount, finalTotal, couponObj };
    };

    const renderCartUI = () => {
        const { count, subtotal, discount, finalTotal, couponObj } = getCartTotals();

        // Header & Drawer Counts
        $$('[data-cart-count-badge]').forEach((el) => {
            el.textContent = `(${count})`;
            el.dataset.count = `${count} items`;
        });
        $$('[data-drawer-cart-count]').forEach((el) => { el.textContent = count; });

        // Free shipping progress
        const remaining = Math.max(0, FREE_SHIP_THRESHOLD - finalTotal);
        const pct = Math.min(100, (finalTotal / FREE_SHIP_THRESHOLD) * 100);
        const shipText = remaining > 0
            ? `SPEND ${fmtMoney(remaining)} MORE FOR FREE SHIPPING!`
            : "CONGRATULATIONS! YOU'VE UNLOCKED FREE SHIPPING!";

        $$('[data-free-ship-msg], [data-page-free-ship-msg]').forEach((el) => { el.textContent = shipText; });
        $$('[data-free-ship-bar], [data-page-free-ship-bar]').forEach((el) => { el.style.width = `${pct}%`; });

        // Drawer Body
        const drawerBody = $('[data-cart-drawer-body]');
        const drawerFooter = $('[data-cart-drawer-footer]');
        if (drawerBody) {
            if (cart.length === 0) {
                drawerBody.innerHTML = `
                    <div style="text-align:center;padding:5rem 1rem;">
                        <p class="h4" style="margin-bottom:1rem;">Your cart is empty</p>
                        <p class="small-text" style="color:#61676d;margin-bottom:2.4rem;">Discover our latest wardrobe essentials and seasonal layers.</p>
                        <a href="${ROUTES.base}/collections/all" class="btn_a">SHOP COLLECTION</a>
                    </div>
                `;
                if (drawerFooter) drawerFooter.style.display = 'none';
            } else {
                if (drawerFooter) drawerFooter.style.display = 'block';
                drawerBody.innerHTML = cart.map((item, idx) => `
                    <div style="display:flex;gap:1.4rem;align-items:center;padding:1.6rem 0;border-bottom:1px solid #ececef;">
                        <a href="${item.url}" style="flex:0 0 7.6rem;height:9.2rem;border-radius:6px;overflow:hidden;background:#f3f3f6;">
                            <img src="${item.image}" alt="${item.title}" style="width:100%;height:100%;object-fit:cover;">
                        </a>
                        <div style="flex:1;min-width:0;">
                            <a href="${item.url}" style="font-size:1.45rem;font-weight:600;color:#26292c;text-decoration:none;display:block;margin-bottom:0.3rem;">${item.title}</a>
                            <div style="font-size:1.45rem;font-weight:700;margin-bottom:0.4rem;">${fmtMoney(item.price)}</div>
                            <div style="font-size:1.25rem;color:#5c6066;margin-bottom:0.6rem;">
                                ${item.color ? `Color: ${item.color}` : ''}${item.color && item.size ? ' &middot; ' : ''}${item.size ? `Size: ${item.size}` : ''}
                            </div>
                            <button type="button" data-cart-remove="${idx}" style="background:none;border:none;padding:0;text-decoration:underline;font-size:1.25rem;color:#26292c;">Remove</button>
                        </div>
                        <div style="display:flex;flex-direction:column;align-items:center;background:#f3f3f6;border-radius:6px;padding:0.4rem 0.6rem;min-width:3.8rem;">
                            <button type="button" data-cart-inc="${idx}" aria-label="Increase quantity" style="background:none;border:none;padding:0.2rem 0.6rem;font-size:1.3rem;">&#9650;</button>
                            <span style="font-weight:700;font-size:1.35rem;padding:0.2rem 0;">${item.qty}</span>
                            <button type="button" data-cart-dec="${idx}" aria-label="Decrease quantity" style="background:none;border:none;padding:0.2rem 0.6rem;font-size:1.3rem;">&#9660;</button>
                        </div>
                    </div>
                `).join('');
            }
        }

        $$('[data-cart-subtotal]').forEach((el) => { el.textContent = fmtMoney(finalTotal); });
        const discLine = $('[data-cart-discount-line]');
        if (discLine) {
            discLine.innerHTML = couponObj
                ? `Applied <strong>${couponObj.label}</strong> (-${fmtMoney(discount)}). Shipping calculated at checkout.`
                : `Taxes included. Discounts and <a href="${ROUTES.base}/policies/shipping-policy" style="color:#26292c;text-decoration:underline;">shipping</a> calculated at checkout.`;
        }

        // Full Cart Page (/minimal/cart)
        const cartPage = $('[data-cart-page-container]');
        if (cartPage) {
            if (cart.length === 0) {
                cartPage.innerHTML = `
                    <div style="grid-column:1 / -1;text-align:center;padding:6rem 2rem;background:#f3f3f6;border-radius:10px;">
                        <h2 class="h3" style="margin-bottom:1rem;">Your shopping bag is currently empty</h2>
                        <p class="small-text" style="color:#5c6066;margin-bottom:2.4rem;">Browse our latest collections to find your new essentials.</p>
                        <a href="${ROUTES.base}/collections/all" class="btn_a">CONTINUE SHOPPING</a>
                    </div>
                `;
            } else {
                cartPage.innerHTML = `
                    <div>
                        ${cart.map((item, idx) => `
                            <div style="display:flex;gap:2rem;align-items:center;padding:2rem 0;border-bottom:1px solid #ececef;">
                                <a href="${item.url}" style="flex:0 0 10rem;height:12.5rem;border-radius:6px;overflow:hidden;background:#f3f3f6;">
                                    <img src="${item.image}" alt="${item.title}" style="width:100%;height:100%;object-fit:cover;">
                                </a>
                                <div style="flex:1;min-width:0;">
                                    <a href="${item.url}" class="h5" style="color:#26292c;text-decoration:none;display:block;margin-bottom:0.5rem;">${item.title}</a>
                                    <div style="font-size:1.35rem;color:#5c6066;margin-bottom:0.8rem;">
                                        ${item.color ? `Color: ${item.color}` : ''}${item.color && item.size ? ' / ' : ''}${item.size ? `Size: ${item.size}` : ''}
                                    </div>
                                    <div style="font-size:1.5rem;font-weight:700;">${fmtMoney(item.price)}</div>
                                </div>
                                <div style="display:flex;align-items:center;gap:1.2rem;">
                                    <div style="display:flex;align-items:center;background:#f3f3f6;border-radius:6px;padding:0.4rem 0.8rem;">
                                        <button type="button" data-cart-dec="${idx}" style="width:2.8rem;height:3.2rem;background:none;border:none;font-size:1.6rem;">&minus;</button>
                                        <span style="min-width:2.6rem;text-align:center;font-weight:700;">${item.qty}</span>
                                        <button type="button" data-cart-inc="${idx}" style="width:2.8rem;height:3.2rem;background:none;border:none;font-size:1.6rem;">+</button>
                                    </div>
                                    <button type="button" data-cart-remove="${idx}" style="background:none;border:none;text-decoration:underline;font-size:1.3rem;color:#26292c;">Remove</button>
                                </div>
                            </div>
                        `).join('')}
                    </div>

                    <div class="minimal-account-panel">
                        <h2 class="h4" style="margin-bottom:1.8rem;">Order Summary</h2>
                        <div style="display:flex;justify-content:space-between;margin-bottom:1rem;font-size:1.45rem;">
                            <span>Subtotal</span>
                            <strong>${fmtMoney(subtotal)}</strong>
                        </div>
                        ${couponObj ? `
                            <div style="display:flex;justify-content:space-between;margin-bottom:1rem;font-size:1.4rem;color:#28af3d;">
                                <span>Discount (${activeCoupon})</span>
                                <strong>-${fmtMoney(discount)}</strong>
                            </div>
                        ` : ''}
                        <div style="display:flex;justify-content:space-between;padding-top:1.4rem;margin-top:1rem;border-top:1px solid #d9dce4;font-size:1.8rem;font-weight:700;margin-bottom:2rem;">
                            <span>Total</span>
                            <span>${fmtMoney(finalTotal)}</span>
                        </div>
                        <div class="minimal-form-field">
                            <label for="PageOrderNote">Order Note</label>
                            <textarea id="PageOrderNote" rows="2" placeholder="Delivery notes..." data-page-note>${orderNote}</textarea>
                        </div>
                        <div class="minimal-form-field">
                            <label for="PageCouponCode">Promo Code (try SAVE15)</label>
                            <div style="display:flex;gap:0.8rem;">
                                <input id="PageCouponCode" type="text" value="${activeCoupon}" placeholder="SAVE15" data-page-coupon>
                                <button type="button" class="btn_a btn--secondary" data-page-apply-coupon>APPLY</button>
                            </div>
                        </div>
                        <a href="${ROUTES.checkout}" class="btn_a" style="width:100%;text-align:center;display:block;">PROCEED TO CHECKOUT</a>
                    </div>
                `;
            }
        }

        // Checkout Page Summary
        const coItems = $('[data-checkout-items]');
        const coTotal = $('[data-checkout-total]');
        if (coItems && coTotal) {
            if (cart.length === 0) {
                coItems.innerHTML = '<p class="small-text" style="color:#5c6066;">No items in cart.</p>';
            } else {
                coItems.innerHTML = cart.map((item) => `
                    <div style="display:flex;align-items:center;gap:1.2rem;margin-bottom:1.2rem;">
                        <img src="${item.image}" alt="${item.title}" style="width:5.4rem;height:6.6rem;object-fit:cover;border-radius:4px;">
                        <div style="flex:1;min-width:0;">
                            <div style="font-size:1.35rem;font-weight:600;">${item.title}</div>
                            <div style="font-size:1.2rem;color:#5c6066;">Qty ${item.qty}${item.size ? ` · ${item.size}` : ''}</div>
                        </div>
                        <div style="font-weight:700;font-size:1.4rem;">${fmtMoney(item.price * item.qty)}</div>
                    </div>
                `).join('');
            }
            coTotal.textContent = fmtMoney(finalTotal);
        }
    };

    document.addEventListener('click', (e) => {
        const inc = e.target.closest('[data-cart-inc]');
        const dec = e.target.closest('[data-cart-dec]');
        const rem = e.target.closest('[data-cart-remove]');
        if (inc) {
            const idx = parseInt(inc.dataset.cartInc, 10);
            if (cart[idx]) cart[idx].qty += 1;
            saveCart(); renderCartUI();
        } else if (dec) {
            const idx = parseInt(dec.dataset.cartDec, 10);
            if (cart[idx]) {
                cart[idx].qty -= 1;
                if (cart[idx].qty <= 0) cart.splice(idx, 1);
            }
            saveCart(); renderCartUI();
        } else if (rem) {
            const idx = parseInt(rem.dataset.cartRemove, 10);
            cart.splice(idx, 1);
            saveCart(); renderCartUI();
        }
    });

    // Drawer Note & Coupon toggles
    $$('[data-toggle-cart-panel]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const key = btn.dataset.toggleCartPanel;
            $$('[data-cart-panel]').forEach((p) => {
                if (p.dataset.cartPanel === key) p.classList.toggle('hidden');
                else p.classList.add('hidden');
            });
        });
    });

    $('[data-save-note]')?.addEventListener('click', () => {
        orderNote = $('#DrawerOrderNote')?.value || '';
        writeJSON(KEYS.NOTE, orderNote);
        toast('Order note saved');
    });

    $('[data-apply-coupon]')?.addEventListener('click', () => {
        const code = ($('#DrawerCouponInput')?.value || '').trim().toUpperCase();
        if (COUPONS[code]) {
            activeCoupon = code;
            writeJSON(KEYS.COUPON, code);
            renderCartUI();
            toast(`Coupon ${code} applied!`);
        } else {
            toast('Invalid coupon code. Try SAVE15 or WELCOME10.');
        }
    });

    document.addEventListener('input', (e) => {
        if (e.target.matches('[data-page-note]')) {
            orderNote = e.target.value;
            writeJSON(KEYS.NOTE, orderNote);
        }
    });
    document.addEventListener('click', (e) => {
        if (e.target.matches('[data-page-apply-coupon]')) {
            const code = ($('[data-page-coupon]')?.value || '').trim().toUpperCase();
            if (COUPONS[code]) {
                activeCoupon = code;
                writeJSON(KEYS.COUPON, code);
                renderCartUI();
                toast(`Coupon ${code} applied!`);
            } else {
                toast('Invalid coupon code. Try SAVE15.');
            }
        }
    });

    /* -------------------- Checkout Submission -------------------- */
    $('[data-checkout-form]')?.addEventListener('submit', (e) => {
        e.preventDefault();
        if (cart.length === 0) {
            toast('Your cart is empty');
            return;
        }
        const { finalTotal } = getCartTotals();
        const orders = readJSON(KEYS.ORDERS, []);
        const orderId = `#MN-${Math.floor(1050 + Math.random() * 8900)}`;
        orders.unshift({
            id: orderId,
            date: new Date().toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' }),
            status: 'Confirmed',
            total: fmtMoney(finalTotal),
        });
        writeJSON(KEYS.ORDERS, orders);
        cart = [];
        saveCart();
        renderCartUI();
        const box = $('[data-checkout-success]');
        if (box) {
            box.textContent = `Order ${orderId} confirmed! Thank you for shopping with Minimal.`;
            box.classList.remove('hidden');
        }
        toast(`Order ${orderId} placed`);
    });

    // Account Orders Table hydration
    const ordersBody = $('[data-account-orders-body]');
    if (ordersBody) {
        const localOrders = readJSON(KEYS.ORDERS, []);
        if (localOrders.length) {
            ordersBody.innerHTML = localOrders.map((o) => `
                <tr><td>${o.id}</td><td>${o.date}</td><td>${o.status}</td><td>${o.total}</td></tr>
            `).join('') + ordersBody.innerHTML;
        }
    }

    /* -------------------- Predictive Search Drawer -------------------- */
    const searchInput = $('[data-predictive-input]');
    const searchContainer = $('[data-search-drawer-results]');
    const initialSearchHtml = searchContainer ? searchContainer.innerHTML : '';
    let searchTimer = null;

    const runPredictiveSearch = async (q) => {
        if (!searchContainer) return;
        const term = q.trim();
        if (!term) {
            searchContainer.innerHTML = initialSearchHtml;
            return;
        }
        try {
            const res = await fetch(`${ROUTES.searchApi}?q=${encodeURIComponent(term)}`);
            const data = await res.json();
            const colHtml = (data.collections || []).map((c) => `
                <a href="${c.url}" style="display:block;padding:0.5rem 0;color:#26292c;text-decoration:none;font-size:1.45rem;">${c.title}</a>
            `).join('');
            const prodHtml = (data.products || []).map((p) => `
                <a href="${p.url}" style="display:flex;align-items:center;gap:1.2rem;padding:1rem 0;border-bottom:1px solid #ececef;text-decoration:none;color:#26292c;">
                    <img src="${p.image}" alt="${p.title}" style="width:5.6rem;height:7rem;object-fit:cover;border-radius:4px;background:#f3f3f6;">
                    <div>
                        <div style="font-size:1.45rem;font-weight:600;margin-bottom:0.3rem;">${p.title}</div>
                        <div style="font-size:1.35rem;font-weight:700;">${fmtMoney(p.price)}</div>
                    </div>
                </a>
            `).join('');

            searchContainer.innerHTML = `
                <div style="margin-bottom:2rem;">
                    <p style="font-size:1.2rem;font-weight:700;letter-spacing:.06em;margin-bottom:0.8rem;">SUGGESTIONS</p>
                    <a href="${ROUTES.search}?q=${encodeURIComponent(term)}" style="display:inline-block;background:#fff36b;padding:0.2rem 0.6rem;color:#26292c;font-weight:600;text-decoration:none;">${term}</a>
                </div>
                ${colHtml ? `<div style="margin-bottom:2rem;"><p style="font-size:1.2rem;font-weight:700;letter-spacing:.06em;margin-bottom:0.8rem;">COLLECTIONS</p>${colHtml}</div>` : ''}
                <div>
                    <p style="font-size:1.2rem;font-weight:700;letter-spacing:.06em;margin-bottom:0.8rem;">PRODUCTS</p>
                    ${prodHtml || '<p class="small-text" style="color:#5c6066;">No matching products found.</p>'}
                </div>
            `;
        } catch {
            // silent fallback
        }
    };

    searchInput?.addEventListener('input', () => {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => runPredictiveSearch(searchInput.value), 180);
    });

    document.addEventListener('click', (e) => {
        const chip = e.target.closest('[data-popular-query]');
        if (!chip || !searchInput) return;
        searchInput.value = chip.dataset.popularQuery;
        runPredictiveSearch(searchInput.value);
    });

    /* -------------------- Collection Page Filter Modal & Load More -------------------- */
    const filterModal = $('#minimal_filter_modal');
    $('[data-open-filter-modal]')?.addEventListener('click', () => filterModal?.classList.add('active'));
    $('[data-close-filter-modal]')?.addEventListener('click', () => filterModal?.classList.remove('active'));
    filterModal?.addEventListener('click', (e) => {
        if (e.target === filterModal) filterModal.classList.remove('active');
    });

    const loadMoreBtn = $('[data-load-more-btn]');
    if (loadMoreBtn) {
        loadMoreBtn.addEventListener('click', () => {
            const hiddenItems = $$('[data-coll-item].hidden');
            hiddenItems.slice(0, 16).forEach((el) => el.classList.remove('hidden'));
            const left = $$('[data-coll-item].hidden').length;
            if (left === 0) {
                $('[data-load-more-wrap]')?.remove();
            } else {
                loadMoreBtn.textContent = `LOAD MORE (${left} remaining)`;
            }
        });
    }

    /* -------------------- Product Detail Page (Gallery, Variants, Zoom, Sticky, Recently Viewed) -------------------- */
    const pdpRoot = $('[data-pdp-root]');
    if (pdpRoot) {
        const slug = pdpRoot.dataset.pdpRoot;
        const p = CATALOG[slug];
        const thumbs = $$('[data-pdp-thumb]', pdpRoot);
        const mainImg = $('[data-pdp-main-img]', pdpRoot);
        let curIdx = 0;
        let selColor = $('[data-pdp-selected-color]', pdpRoot)?.textContent?.trim() || '';
        let selSize = $('[data-pdp-selected-size]', pdpRoot)?.textContent?.trim() || 'M';

        const selectThumb = (idx) => {
            if (!thumbs.length) return;
            curIdx = (idx + thumbs.length) % thumbs.length;
            const t = thumbs[curIdx];
            if (mainImg && t?.dataset.pdpThumbSrc) mainImg.src = t.dataset.pdpThumbSrc;
            thumbs.forEach((btn, i) => {
                const act = i === curIdx;
                btn.setAttribute('aria-selected', act ? 'true' : 'false');
                btn.style.border = act ? '2px solid #26292c' : '1px solid #d7dce4';
            });
        };

        thumbs.forEach((t, i) => t.addEventListener('click', () => selectThumb(i)));
        $('[data-pdp-prev]', pdpRoot)?.addEventListener('click', () => selectThumb(curIdx - 1));
        $('[data-pdp-next]', pdpRoot)?.addEventListener('click', () => selectThumb(curIdx + 1));

        $$('[data-pdp-color]', pdpRoot).forEach((btn) => {
            btn.addEventListener('click', () => {
                selColor = btn.dataset.pdpColor;
                const lbl = $('[data-pdp-selected-color]', pdpRoot);
                if (lbl) lbl.textContent = selColor;
                $$('[data-pdp-color]', pdpRoot).forEach((b) => b.classList.remove('pc_swatch--active'));
                btn.classList.add('pc_swatch--active');
                if (btn.dataset.pdpThumbTarget) selectThumb(parseInt(btn.dataset.pdpThumbTarget, 10));
            });
        });

        $$('[data-pdp-size]', pdpRoot).forEach((btn) => {
            btn.addEventListener('click', () => {
                selSize = btn.dataset.pdpSize;
                const lbl = $('[data-pdp-selected-size]', pdpRoot);
                if (lbl) lbl.textContent = selSize;
                $$('[data-pdp-size]', pdpRoot).forEach((b) => b.classList.toggle('btn--secondary', b !== btn));
            });
        });

        const qtyInput = $('[data-pdp-qty]', pdpRoot);
        $('[data-pdp-qty-minus]', pdpRoot)?.addEventListener('click', () => {
            if (qtyInput) qtyInput.value = String(Math.max(1, parseInt(qtyInput.value || '1', 10) - 1));
        });
        $('[data-pdp-qty-plus]', pdpRoot)?.addEventListener('click', () => {
            if (qtyInput) qtyInput.value = String(Math.min(20, parseInt(qtyInput.value || '1', 10) + 1));
        });

        $('[data-pdp-read-more]', pdpRoot)?.addEventListener('click', (e) => {
            const shortEl = $('[data-pdp-desc-short]', pdpRoot);
            const fullEl = $('[data-pdp-desc-full]', pdpRoot);
            if (!shortEl || !fullEl) return;
            const showingFull = !fullEl.classList.contains('hidden');
            fullEl.classList.toggle('hidden', showingFull);
            shortEl.classList.toggle('hidden', !showingFull);
            e.target.textContent = showingFull ? 'Read More' : 'Read Less';
        });

        $$(`[data-pdp-add="${slug}"]`).forEach((btn) => {
            btn.addEventListener('click', () => {
                const qty = parseInt(qtyInput?.value || '1', 10);
                addToCart(slug, { size: selSize, color: selColor, qty });
            });
        });

        $('[data-pdp-buy-now]', pdpRoot)?.addEventListener('click', () => {
            const qty = parseInt(qtyInput?.value || '1', 10);
            addToCart(slug, { size: selSize, color: selColor, qty }, false);
            window.location.href = ROUTES.checkout;
        });

        // Lightbox Zoom
        $('[data-zoom-trigger]', pdpRoot)?.addEventListener('click', () => {
            const lb = $('#minimal_lightbox');
            const lbImg = $('[data-lightbox-img]');
            if (lb && lbImg && mainImg) {
                lbImg.src = mainImg.src;
                lb.classList.add('active');
            }
        });

        // Sticky PDP Bar
        const stickyBar = $('[data-sticky-pdp]');
        if (stickyBar) {
            window.addEventListener('scroll', () => {
                stickyBar.classList.toggle('is-visible', window.scrollY > 620);
            }, { passive: true });
        }

        // Size Chart Modal
        $('[data-open-size-chart]')?.addEventListener('click', () => $('#size_chart_modal')?.classList.add('active'));
        $('[data-close-size-chart]')?.addEventListener('click', () => $('#size_chart_modal')?.classList.remove('active'));
        $('#size_chart_modal')?.addEventListener('click', (e) => {
            if (e.target.id === 'size_chart_modal') e.target.classList.remove('active');
        });

        // Recently Viewed
        if (p) {
            let recent = readJSON(KEYS.RECENT, []).filter((s) => s !== slug);
            recent.unshift(slug);
            recent = recent.slice(0, 5);
            writeJSON(KEYS.RECENT, recent);

            const others = recent.filter((s) => s !== slug && CATALOG[s]).slice(0, 4);
            const rvSection = $('[data-recently-viewed-section]');
            const rvGrid = $('[data-recently-viewed-grid]');
            if (rvSection && rvGrid && others.length > 0) {
                rvSection.classList.remove('hidden');
                rvGrid.innerHTML = others.map((rs) => {
                    const rp = CATALOG[rs];
                    return `
                        <div class="product_card_wrapper">
                            <div class="product_card_img ratio" style="--aspect-ratio:142.857%;background:#f3f3f6;">
                                <a href="${rp.url}" class="product_card_img_link"><img src="${rp.images[0]}" alt="${rp.title}" class="main_pc_image" loading="lazy"></a>
                            </div>
                            <div class="product_card_info pc_info--left">
                                <h3 class="small-text" style="margin:0.8rem 0 0.3rem;font-weight:500;"><a href="${rp.url}" style="color:#26292c;text-decoration:none;">${rp.title}</a></h3>
                                <span class="small-text">${fmtMoney(rp.price)}</span>
                            </div>
                        </div>
                    `;
                }).join('');
            }
        }
    }

    $('[data-lightbox-close]')?.addEventListener('click', () => $('#minimal_lightbox')?.classList.remove('active'));
    $('#minimal_lightbox')?.addEventListener('click', (e) => {
        if (e.target.id === 'minimal_lightbox') e.target.classList.remove('active');
    });

    /* -------------------- FAQs Accordion -------------------- */
    $$('[data-faq-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const item = btn.closest('[data-faq-item]');
            if (!item) return;
            const open = item.classList.toggle('is-open');
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
            const ic = $('.minimal-faq-icon', btn);
            if (ic) ic.textContent = open ? '−' : '+';
        });
    });

    /* -------------------- Promo Modal & Forms -------------------- */
    const promoModal = $('#promo_newsletter_modal');
    $('[data-spb-promo-open]')?.addEventListener('click', () => promoModal?.classList.add('active'));
    $('[data-promo-close]')?.addEventListener('click', () => promoModal?.classList.remove('active'));
    promoModal?.addEventListener('click', (e) => {
        if (e.target === promoModal) promoModal.classList.remove('active');
    });

    $$('[data-minimal-newsletter-form]').forEach((form) => {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const email = $('input[name="email"]', form)?.value.trim() || '';
            const errEl = $('[data-newsletter-error]', form);
            const okEl = $('[data-newsletter-success]', form);
            if (!email || !email.includes('@')) {
                errEl?.classList.remove('hidden');
                return;
            }
            errEl?.classList.add('hidden');
            try {
                const res = await fetch(ROUTES.newsletterApi, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
                    body: JSON.stringify({ email }),
                });
                const data = await res.json();
                if (okEl) {
                    okEl.textContent = data.message || 'Subscribed! Code SAVE15 unlocked.';
                    okEl.classList.remove('hidden');
                }
                form.reset();
                toast('Subscribed to Minimal');
            } catch {
                toast('Unable to subscribe right now.');
            }
        });
    });

    $('[data-minimal-contact-form]')?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const form = e.target;
        const payload = {
            name: $('input[name="name"]', form)?.value.trim() || '',
            email: $('input[name="email"]', form)?.value.trim() || '',
            phone: $('input[name="phone"]', form)?.value.trim() || '',
            topic: $('select[name="topic"]', form)?.value || 'General',
            message: $('textarea[name="message"]', form)?.value.trim() || '',
        };
        try {
            const res = await fetch(ROUTES.contactApi, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
                body: JSON.stringify(payload),
            });
            const data = await res.json();
            const box = $('[data-contact-success]', form);
            if (box) {
                box.textContent = data.message || 'Message sent successfully!';
                box.classList.remove('hidden');
            }
            form.reset();
            toast('Message sent');
        } catch {
            toast('Please check all required fields.');
        }
    });

    /* -------------------- Initial Render -------------------- */
    refreshPrices();
    renderCartUI();
})();
