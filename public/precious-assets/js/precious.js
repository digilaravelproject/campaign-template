(function () {
    'use strict';

    const CATALOG = window.PRECIOUS_CATALOG || {};
    const ROUTES = window.PRECIOUS_ROUTES || {};
    const CART_KEY = 'precious_cart_v1';
    const LOCALE_KEY = 'precious_locale_v1';
    const RECENT_KEY = 'precious_recent_v1';

    const CURRENCIES = {
        USD: { symbol: '$', rate: 1, code: 'USD' },
        INR: { symbol: 'Rs. ', rate: 86, code: 'INR' },
        EUR: { symbol: '€', rate: 0.92, code: 'EUR' },
        GBP: { symbol: '£', rate: 0.79, code: 'GBP' }
    };

    function getLocale() {
        try {
            const raw = localStorage.getItem(LOCALE_KEY);
            if (raw) return JSON.parse(raw);
        } catch (e) {}
        return { currency: 'USD', language: 'en' };
    }

    function setLocale(loc) {
        try { localStorage.setItem(LOCALE_KEY, JSON.stringify(loc)); } catch (e) {}
        applyCurrencyPrices();
    }

    function formatMoney(usdAmount) {
        const loc = getLocale();
        const cfg = CURRENCIES[loc.currency] || CURRENCIES.USD;
        const val = Number(usdAmount || 0) * cfg.rate;
        return cfg.symbol + val.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function applyCurrencyPrices() {
        const loc = getLocale();
        const cfg = CURRENCIES[loc.currency] || CURRENCIES.USD;
        document.querySelectorAll('[data-price-usd]').forEach((el) => {
            el.textContent = formatMoney(el.getAttribute('data-price-usd'));
        });
        document.querySelectorAll('.pr-active-currency-label').forEach((el) => {
            el.textContent = cfg.code + ' ' + cfg.symbol.trim();
        });
        const sel = document.getElementById('prCurrencySelect');
        if (sel) sel.value = loc.currency;
    }

    function getCart() {
        try {
            const raw = localStorage.getItem(CART_KEY);
            return raw ? JSON.parse(raw) : [];
        } catch (e) {
            return [];
        }
    }

    function saveCart(cart) {
        try { localStorage.setItem(CART_KEY, JSON.stringify(cart)); } catch (e) {}
        renderCartUI();
    }

    function addToCart(slug, qty, size, color) {
        const prod = CATALOG[slug];
        if (!prod || !prod.in_stock) return;
        const chosenSize = size || (prod.sizes && prod.sizes[0]) || '';
        const chosenColor = color || (prod.colors && prod.colors[0] ? prod.colors[0].name : '');
        const variant = [chosenSize, chosenColor].filter(Boolean).join(' / ') || 'Default Title';
        const cart = getCart();
        const existing = cart.find((i) => i.slug === slug && i.variant === variant);
        if (existing) {
            existing.qty += Math.max(1, Number(qty) || 1);
        } else {
            cart.push({
                slug,
                title: prod.title,
                price: prod.price,
                image: prod.images[0] || '',
                url: prod.url,
                variant,
                qty: Math.max(1, Number(qty) || 1)
            });
        }
        saveCart(cart);
        openDrawer('prCartDrawer');
    }

    function updateCartQty(idx, deltaOrValue, absolute) {
        const cart = getCart();
        if (!cart[idx]) return;
        const next = absolute ? Number(deltaOrValue) : cart[idx].qty + Number(deltaOrValue);
        if (next <= 0) {
            cart.splice(idx, 1);
        } else {
            cart[idx].qty = next;
        }
        saveCart(cart);
    }

    function renderCartUI() {
        const cart = getCart();
        const count = cart.reduce((s, i) => s + i.qty, 0);
        const subtotal = cart.reduce((s, i) => s + i.price * i.qty, 0);

        const badge = document.getElementById('prCartCount');
        const dCount = document.getElementById('prDrawerCartCount');
        if (badge) badge.textContent = String(count);
        if (dCount) dCount.textContent = String(count);

        const msg = document.getElementById('prShippingMsg');
        const fill = document.getElementById('prShippingFill');
        if (msg && fill) {
            const pct = Math.min(100, (subtotal / 99) * 100);
            fill.style.width = pct + '%';
            msg.textContent = subtotal >= 99
                ? 'Congratulations! You have unlocked Free Shipping.'
                : 'Spend ' + formatMoney(99 - subtotal) + ' more to reach Free Shipping';
        }

        const body = document.getElementById('prCartDrawerBody');
        const foot = document.getElementById('prCartDrawerFoot');
        const subEl = document.getElementById('prCartDrawerSubtotal');
        if (body && foot) {
            if (!cart.length) {
                body.innerHTML = '<div class="pr-cart-empty-box"><h3>Your cart is empty</h3><a href="' + (ROUTES.base || '/precious') + '/collections/all" class="pr-btn pr-btn-primary">Continue shopping</a></div>';
                foot.style.display = 'none';
            } else {
                foot.style.display = 'block';
                if (subEl) subEl.textContent = formatMoney(subtotal);
                body.innerHTML = cart.map((item, idx) => `
                    <div class="pr-cart-item-row">
                        <a href="${item.url}"><img src="${item.image}" alt="${item.title}"></a>
                        <div>
                            <a href="${item.url}" class="pr-cart-item-title">${item.title}</a>
                            <div class="pr-cart-item-var">${item.variant}</div>
                            <div><strong>${formatMoney(item.price)}</strong></div>
                            <div class="pr-cart-item-controls">
                                <div class="pr-qty-stepper">
                                    <button type="button" data-cart-dec="${idx}">&minus;</button>
                                    <input type="number" value="${item.qty}" min="1" data-cart-set="${idx}" aria-label="Quantity">
                                    <button type="button" data-cart-inc="${idx}">+</button>
                                </div>
                                <button type="button" class="pr-cart-remove" data-cart-rm="${idx}">Remove</button>
                            </div>
                        </div>
                    </div>
                `).join('');
            }
        }

        // Cart page
        const cartPage = document.getElementById('prCartPageContainer');
        if (cartPage) {
            if (!cart.length) {
                cartPage.innerHTML = '<div class="pr-empty-state"><h2>Your cart is empty</h2><p>Discover timeless rings, necklaces, and earrings crafted for everyday radiance.</p><a href="' + (ROUTES.base || '/precious') + '/collections/all" class="pr-btn pr-btn-primary">Continue shopping</a></div>';
            } else {
                cartPage.innerHTML = `
                    <div class="pr-cart-page-grid">
                        <div>
                            <table class="pr-cart-table">
                                <thead><tr><th>Product</th><th>Price</th><th>Quantity</th><th>Total</th></tr></thead>
                                <tbody>
                                    ${cart.map((item, idx) => `
                                        <tr>
                                            <td>
                                                <div style="display:flex;gap:1.4rem;align-items:center;">
                                                    <img src="${item.image}" alt="${item.title}" style="width:7rem;height:7rem;object-fit:cover;background:#f5f5f5;">
                                                    <div>
                                                        <a href="${item.url}" style="font-weight:500;">${item.title}</a>
                                                        <div style="font-size:1.3rem;color:#666;">${item.variant}</div>
                                                        <button type="button" class="pr-cart-remove" data-cart-rm="${idx}">Remove</button>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>${formatMoney(item.price)}</td>
                                            <td>
                                                <div class="pr-qty-stepper">
                                                    <button type="button" data-cart-dec="${idx}">&minus;</button>
                                                    <input type="number" value="${item.qty}" min="1" data-cart-set="${idx}">
                                                    <button type="button" data-cart-inc="${idx}">+</button>
                                                </div>
                                            </td>
                                            <td><strong>${formatMoney(item.price * item.qty)}</strong></td>
                                        </tr>
                                    `).join('')}
                                </tbody>
                            </table>
                        </div>
                        <div class="pr-cart-summary-box">
                            <h2 style="margin-top:0;">Order Summary</h2>
                            <div class="pr-cart-subtotal-row"><span>Estimated total</span><strong>${formatMoney(subtotal)}</strong></div>
                            <p class="pr-cart-tax-note">Taxes, discounts and shipping calculated at checkout.</p>
                            <a href="${ROUTES.checkout || '/precious/checkout'}" class="pr-btn pr-btn-primary pr-btn-full">Check Out</a>
                        </div>
                    </div>
                `;
            }
        }

        // Checkout summary
        const coList = document.getElementById('prCheckoutSummaryItems');
        if (coList) {
            coList.innerHTML = cart.length
                ? cart.map((i) => `<div style="display:flex;justify-content:space-between;margin-bottom:1rem;"><span>${i.title} &times; ${i.qty}</span><strong>${formatMoney(i.price * i.qty)}</strong></div>`).join('')
                : '<p>Your bag is currently empty.</p>';
            const coSub = document.getElementById('prCoSubtotal');
            const coShip = document.getElementById('prCoShipping');
            const coTot = document.getElementById('prCoTotal');
            const shipUsd = subtotal >= 99 || subtotal === 0 ? 0 : 12;
            if (coSub) coSub.textContent = formatMoney(subtotal);
            if (coShip) coShip.textContent = shipUsd === 0 ? 'Free' : formatMoney(shipUsd);
            if (coTot) coTot.textContent = formatMoney(subtotal + shipUsd);
        }
    }

    // Drawers & Modals
    function closeAllOverlays() {
        document.querySelectorAll('.pr-drawer.is-open, .pr-search-drawer.is-open, .pr-modal.is-open, .pr-filter-sidebar.is-open').forEach((el) => {
            el.classList.remove('is-open');
            el.setAttribute('aria-hidden', 'true');
        });
        const bd = document.getElementById('prDrawerBackdrop');
        if (bd) bd.classList.remove('is-open');
    }

    function openDrawer(id) {
        closeAllOverlays();
        const el = document.getElementById(id);
        const bd = document.getElementById('prDrawerBackdrop');
        if (el) {
            el.classList.add('is-open');
            el.setAttribute('aria-hidden', 'false');
        }
        if (bd) bd.classList.add('is-open');
    }

    function openQuickAdd(slug) {
        const prod = CATALOG[slug];
        if (!prod) return;
        const container = document.getElementById('prQuickAddContent');
        const modal = document.getElementById('prQuickAddModal');
        if (!container || !modal) return;
        const sizesHtml = (prod.sizes && prod.sizes.length)
            ? `<div class="pr-fp-option-group"><div class="pr-option-label">Size</div><div class="pr-size-pills" data-size-group>${prod.sizes.map((s, i) => `<button type="button" class="pr-size-pill ${i === 0 ? 'is-active' : ''}" data-size-val="${s}">${s}</button>`).join('')}</div></div>`
            : '';
        const colorsHtml = (prod.colors && prod.colors.length)
            ? `<div class="pr-fp-option-group"><div class="pr-option-label">Color</div><div class="pr-color-swatches" data-color-group>${prod.colors.map((c, i) => `<button type="button" class="pr-swatch-circle ${i === 0 ? 'is-active' : ''}" data-color-val="${c.name}" style="background-image:url('${c.swatch_url}');background-color:${c.hex};"></button>`).join('')}</div></div>`
            : '';
        container.innerHTML = `
            <div class="pr-quick-add-grid">
                <img src="${prod.images[0] || ''}" alt="${prod.title}">
                <div>
                    <div class="pr-pdp-vendor">${prod.vendor.toUpperCase()}</div>
                    <h2 style="margin:0 0 1rem;font-size:2.6rem;">${prod.title}</h2>
                    <div class="pr-fp-price-row">
                        <span class="pr-fp-price">${formatMoney(prod.price)}</span>
                        ${prod.compare_at_price ? `<s class="pr-fp-compare">${formatMoney(prod.compare_at_price)}</s>` : ''}
                    </div>
                    <p style="color:#595959;margin-bottom:2rem;">${prod.short_desc}</p>
                    ${sizesHtml}
                    ${colorsHtml}
                    <button type="button" class="pr-btn pr-btn-primary pr-btn-full" id="prQaSubmit" ${prod.in_stock ? '' : 'disabled'}>
                        ${prod.in_stock ? 'ADD TO CART' : 'SOLD OUT'}
                    </button>
                    <a href="${prod.url}" class="pr-fp-full-link" style="display:inline-block;margin-top:1.4rem;">View full details &rarr;</a>
                </div>
            </div>
        `;
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        const qaBtn = document.getElementById('prQaSubmit');
        if (qaBtn) {
            qaBtn.addEventListener('click', () => {
                const sz = modal.querySelector('[data-size-group] .is-active')?.getAttribute('data-size-val') || '';
                const col = modal.querySelector('[data-color-group] .is-active')?.getAttribute('data-color-val') || '';
                modal.classList.remove('is-open');
                addToCart(slug, 1, sz, col);
            });
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        applyCurrencyPrices();
        renderCartUI();

        // Global Scroll-Trigger Reveal (matching Shopify Adorn scroll-animations.js)
        const scrollTriggers = Array.from(document.querySelectorAll('.pr-scroll-trigger'));
        if (scrollTriggers.length && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            const vh = window.innerHeight || 900;
            scrollTriggers.forEach((el) => {
                const rect = el.getBoundingClientRect();
                if (rect.top > vh * 0.95) {
                    el.classList.add('pr-scroll-trigger--offscreen');
                }
            });
            if ('IntersectionObserver' in window) {
                const io = new IntersectionObserver((entries) => {
                    let visibleIdx = 0;
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            const target = entry.target;
                            if (target.hasAttribute('data-cascade') && !target.style.getPropertyValue('--animation-order')) {
                                target.style.setProperty('--animation-order', String(visibleIdx++));
                            }
                            target.classList.remove('pr-scroll-trigger--offscreen');
                            io.unobserve(target);
                        }
                    });
                }, { rootMargin: '0px 0px -70px 0px', threshold: 0.05 });
                scrollTriggers.forEach((el) => {
                    if (el.classList.contains('pr-scroll-trigger--offscreen')) io.observe(el);
                });
            } else {
                scrollTriggers.forEach((el) => el.classList.remove('pr-scroll-trigger--offscreen'));
            }
        }

        // Sticky Header & Scroll To Top
        const header = document.getElementById('prHeader');
        const scrollTopBtn = document.getElementById('prScrollTop');
        window.addEventListener('scroll', () => {
            if (header) header.classList.toggle('is-sticky', window.scrollY > 40);
            if (scrollTopBtn) scrollTopBtn.classList.toggle('is-visible', window.scrollY > 420);
        }, { passive: true });
        if (scrollTopBtn) {
            scrollTopBtn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
        }

        // Announcement slider (3000ms autoplay matching live theme)
        const annSlides = document.querySelectorAll('[data-ann-index]');
        if (annSlides.length > 1) {
            let annIdx = 0;
            const showAnn = (n) => {
                annIdx = (n + annSlides.length) % annSlides.length;
                annSlides.forEach((s, i) => s.classList.toggle('is-active', i === annIdx));
            };
            let annTimer = setInterval(() => showAnn(annIdx + 1), 3000);
            const resetAnn = () => { clearInterval(annTimer); annTimer = setInterval(() => showAnn(annIdx + 1), 3000); };
            document.querySelector('.pr-ann-prev')?.addEventListener('click', () => { showAnn(annIdx - 1); resetAnn(); });
            document.querySelector('.pr-ann-next')?.addEventListener('click', () => { showAnn(annIdx + 1); resetAnn(); });
        }

        // Hero slideshow (autoplay + pause on hover)
        const heroSection = document.getElementById('prHeroSection');
        const heroSlides = document.querySelectorAll('[data-hero-slide]');
        const heroDots = document.querySelectorAll('[data-hero-goto]');
        if (heroSlides.length > 1) {
            let hIdx = 0;
            const showHero = (n) => {
                hIdx = (n + heroSlides.length) % heroSlides.length;
                heroSlides.forEach((s, i) => s.classList.toggle('is-active', i === hIdx));
                heroDots.forEach((d, i) => d.classList.toggle('is-active', i === hIdx));
            };
            let heroTimer = setInterval(() => showHero(hIdx + 1), 4000);
            const resetHero = () => { clearInterval(heroTimer); heroTimer = setInterval(() => showHero(hIdx + 1), 4000); };
            heroSection?.addEventListener('mouseenter', () => clearInterval(heroTimer));
            heroSection?.addEventListener('mouseleave', resetHero);
            document.getElementById('prHeroPrev')?.addEventListener('click', () => { showHero(hIdx - 1); resetHero(); });
            document.getElementById('prHeroNext')?.addEventListener('click', () => { showHero(hIdx + 1); resetHero(); });
            heroDots.forEach((d) => d.addEventListener('click', () => { showHero(Number(d.getAttribute('data-hero-goto'))); resetHero(); }));
        }

        // Expanding collection slider (click or hover)
        const expSlides = document.querySelectorAll('[data-exp-slide]');
        expSlides.forEach((slide) => {
            const activate = () => {
                expSlides.forEach((s) => s.classList.remove('is-expanded'));
                slide.classList.add('is-expanded');
            };
            slide.addEventListener('click', (e) => {
                if (e.target.closest('a')) return;
                activate();
            });
            slide.addEventListener('mouseenter', () => {
                if (window.innerWidth > 640) activate();
            });
        });

        // Collection tabs dropdown ("Your Are In [New In v]")
        const tabWrap = document.getElementById('prTabSelectWrap');
        const tabBtn = document.getElementById('prTabSelectBtn');
        const tabLabel = document.getElementById('prActiveTabLabel');
        if (tabWrap && tabBtn) {
            tabBtn.addEventListener('click', () => tabWrap.classList.toggle('is-open'));
            document.querySelectorAll('[data-col-tab]').forEach((opt) => {
                opt.addEventListener('click', () => {
                    const key = opt.getAttribute('data-col-tab');
                    if (tabLabel) tabLabel.textContent = opt.getAttribute('data-tab-label');
                    document.querySelectorAll('[data-col-tab]').forEach((b) => b.classList.toggle('is-active', b === opt));
                    document.querySelectorAll('[data-col-panel]').forEach((p) => p.classList.toggle('is-active', p.getAttribute('data-col-panel') === key));
                    tabWrap.classList.remove('is-open');
                });
            });
        }

        // Subcollection tabs
        document.querySelectorAll('[data-subcol-tab]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const key = btn.getAttribute('data-subcol-tab');
                document.querySelectorAll('[data-subcol-tab]').forEach((b) => {
                    b.classList.toggle('is-active', b === btn);
                    b.setAttribute('aria-selected', b === btn ? 'true' : 'false');
                });
                document.querySelectorAll('[data-subcol-panel]').forEach((p) => {
                    p.classList.toggle('is-active', p.getAttribute('data-subcol-panel') === key);
                });
            });
        });

        // Carousel prev/next buttons
        document.querySelectorAll('.pr-carousel-wrap').forEach((wrap) => {
            const track = wrap.querySelector('[data-carousel-track]');
            if (!track) return;
            wrap.querySelector('[data-carousel-prev]')?.addEventListener('click', () => {
                track.scrollBy({ left: -track.clientWidth * 0.78, behavior: 'smooth' });
            });
            wrap.querySelector('[data-carousel-next]')?.addEventListener('click', () => {
                track.scrollBy({ left: track.clientWidth * 0.78, behavior: 'smooth' });
            });
        });

        // Hotspots
        document.querySelectorAll('[data-hotspot-idx]').forEach((dot) => {
            dot.addEventListener('click', () => {
                const idx = dot.getAttribute('data-hotspot-idx');
                document.querySelectorAll('[data-hotspot-idx]').forEach((d) => d.classList.toggle('is-active', d === dot));
                document.querySelectorAll('[data-hotspot-card]').forEach((c) => c.classList.toggle('is-active', c.getAttribute('data-hotspot-card') === idx));
            });
        });

        // Countdown timer
        const cdEl = document.getElementById('prCountdownTimer');
        if (cdEl) {
            const target = new Date(cdEl.getAttribute('data-target')).getTime();
            const tick = () => {
                const diff = Math.max(0, target - Date.now());
                const pad = (n) => String(n).padStart(2, '0');
                const d = Math.floor(diff / 86400000);
                const h = Math.floor((diff % 86400000) / 3600000);
                const m = Math.floor((diff % 3600000) / 60000);
                const s = Math.floor((diff % 60000) / 1000);
                document.getElementById('prCdDays').textContent = pad(d);
                document.getElementById('prCdHrs').textContent = pad(h);
                document.getElementById('prCdMins').textContent = pad(m);
                document.getElementById('prCdSecs').textContent = pad(s);
            };
            tick();
            setInterval(tick, 1000);
        }

        // Accordions (FAQ & PDP with exact --faq-height calculation)
        const syncFaqHeights = () => {
            document.querySelectorAll('[data-accordion-group] .pr-faq-a').forEach((ans) => {
                const inner = ans.querySelector('.pr-faq-a-inner');
                if (inner) ans.style.setProperty('--faq-height', (inner.scrollHeight + 12) + 'px');
            });
        };
        syncFaqHeights();
        window.addEventListener('resize', syncFaqHeights);
        document.querySelectorAll('[data-accordion-group] .pr-faq-q').forEach((btn) => {
            btn.addEventListener('click', () => {
                syncFaqHeights();
                const item = btn.closest('.pr-faq-item');
                const wasOpen = item.classList.contains('is-open');
                item.closest('[data-accordion-group]').querySelectorAll('.pr-faq-item').forEach((it) => {
                    it.classList.remove('is-open');
                    it.querySelector('.pr-faq-q')?.setAttribute('aria-expanded', 'false');
                });
                if (!wasOpen) {
                    item.classList.add('is-open');
                    btn.setAttribute('aria-expanded', 'true');
                }
            });
        });

        // Gallery thumbnails (Featured Product & PDP)
        document.querySelectorAll('[data-fp-gallery]').forEach((gal) => {
            const mainImg = gal.querySelector('.pr-fp-main-img img, .pr-pdp-main-media img');
            gal.querySelectorAll('[data-fp-thumb]').forEach((th) => {
                th.addEventListener('click', () => {
                    const src = th.getAttribute('data-fp-thumb');
                    if (mainImg && src) mainImg.src = src;
                    const lb = document.getElementById('prLightboxImg');
                    if (lb && src) lb.src = src;
                    gal.querySelectorAll('[data-fp-thumb]').forEach((t) => t.classList.toggle('is-active', t === th));
                });
            });
        });

        // PDP Zoom lightbox
        document.getElementById('prZoomTrigger')?.addEventListener('click', () => {
            const lb = document.getElementById('prLightboxModal');
            const main = document.getElementById('prPdpMainImg');
            const lbImg = document.getElementById('prLightboxImg');
            if (lb && main && lbImg) {
                lbImg.src = main.src;
                lb.classList.add('is-open');
                lb.setAttribute('aria-hidden', 'false');
            }
        });

        // Featured Product & PDP Add to Cart / Buy Now
        function bindProductForm(addBtnId, buyBtnId, qtyId, scopeSelector) {
            const addBtn = document.getElementById(addBtnId);
            const buyBtn = document.getElementById(buyBtnId);
            const qtyEl = document.getElementById(qtyId);
            if (!addBtn) return;
            const scope = addBtn.closest(scopeSelector) || document;
            const readOpts = () => ({
                slug: addBtn.getAttribute('data-product-slug'),
                qty: qtyEl ? Number(qtyEl.value) || 1 : 1,
                size: scope.querySelector('[data-size-group] .is-active')?.getAttribute('data-size-val') || '',
                color: scope.querySelector('[data-color-group] .is-active')?.getAttribute('data-color-val') || ''
            });
            addBtn.addEventListener('click', () => {
                const o = readOpts();
                addToCart(o.slug, o.qty, o.size, o.color);
            });
            buyBtn?.addEventListener('click', () => {
                const o = readOpts();
                addToCart(o.slug, o.qty, o.size, o.color);
                window.location.href = ROUTES.checkout || '/precious/checkout';
            });
        }
        bindProductForm('prFpAddToCart', 'prFpBuyNow', 'prFpQty', '.pr-fp-details');
        bindProductForm('prPdpAddToCart', 'prPdpBuyNow', 'prPdpQty', '.pr-pdp-info');

        // Global delegated clicks (Quick Add, Swatches, Sizes, Qty Steppers, Cart Controls)
        document.addEventListener('click', (e) => {
            const qa = e.target.closest('[data-quick-add]');
            if (qa) {
                openQuickAdd(qa.getAttribute('data-quick-add'));
                return;
            }
            const szBtn = e.target.closest('[data-size-val]');
            if (szBtn) {
                szBtn.closest('[data-size-group]')?.querySelectorAll('[data-size-val]').forEach((b) => b.classList.toggle('is-active', b === szBtn));
                return;
            }
            const colBtn = e.target.closest('[data-color-val]');
            if (colBtn) {
                colBtn.closest('[data-color-group]')?.querySelectorAll('[data-color-val]').forEach((b) => b.classList.toggle('is-active', b === colBtn));
                const lbl = colBtn.closest('.pr-fp-option-group')?.querySelector('strong');
                if (lbl) lbl.textContent = colBtn.getAttribute('data-color-val');
                return;
            }
            const cardSwatch = e.target.closest('.pr-card-swatch');
            if (cardSwatch) {
                cardSwatch.closest('.pr-card-swatches')?.querySelectorAll('.pr-card-swatch').forEach((b) => b.classList.toggle('is-active', b === cardSwatch));
                return;
            }
            const qMinus = e.target.closest('[data-qty-minus]');
            if (qMinus) {
                const inp = qMinus.parentElement.querySelector('input');
                if (inp) inp.value = String(Math.max(1, Number(inp.value) - 1));
                return;
            }
            const qPlus = e.target.closest('[data-qty-plus]');
            if (qPlus) {
                const inp = qPlus.parentElement.querySelector('input');
                if (inp) inp.value = String(Math.min(20, Number(inp.value) + 1));
                return;
            }
            const cDec = e.target.closest('[data-cart-dec]');
            if (cDec) { updateCartQty(Number(cDec.getAttribute('data-cart-dec')), -1); return; }
            const cInc = e.target.closest('[data-cart-inc]');
            if (cInc) { updateCartQty(Number(cInc.getAttribute('data-cart-inc')), 1); return; }
            const cRm = e.target.closest('[data-cart-rm]');
            if (cRm) { updateCartQty(Number(cRm.getAttribute('data-cart-rm')), 0, true); return; }

            if (e.target.closest('[data-open-locale]')) {
                closeAllOverlays();
                document.getElementById('prLocaleModal')?.classList.add('is-open');
                return;
            }
            if (e.target.closest('[data-close-drawers]') || e.target.id === 'prDrawerBackdrop') {
                closeAllOverlays();
                return;
            }
            if (e.target.closest('[data-close-modals]') || e.target.classList.contains('pr-modal')) {
                closeAllOverlays();
            }
        });

        document.addEventListener('change', (e) => {
            const cSet = e.target.closest('[data-cart-set]');
            if (cSet) updateCartQty(Number(cSet.getAttribute('data-cart-set')), Number(cSet.value) || 1, true);
        });

        // Header Triggers
        document.getElementById('prCartTrigger')?.addEventListener('click', () => openDrawer('prCartDrawer'));
        document.getElementById('prMobileMenuBtn')?.addEventListener('click', () => openDrawer('prMobileDrawer'));
        document.getElementById('prSearchTrigger')?.addEventListener('click', () => {
            openDrawer('prSearchDrawer');
            setTimeout(() => document.getElementById('prSearchInput')?.focus(), 120);
        });
        document.querySelectorAll('.pr-mob-acc-btn').forEach((b) => {
            b.addEventListener('click', () => b.closest('.pr-mob-acc')?.classList.toggle('is-open'));
        });

        // Filter sidebar mobile + grid columns
        document.getElementById('prFilterToggleBtn')?.addEventListener('click', () => {
            document.getElementById('prFilterSidebar')?.classList.add('is-open');
            document.getElementById('prDrawerBackdrop')?.classList.add('is-open');
        });
        document.getElementById('prFilterCloseBtn')?.addEventListener('click', closeAllOverlays);
        document.querySelectorAll('[data-grid-cols]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const cols = btn.getAttribute('data-grid-cols');
                const grid = document.getElementById('prCollectionGrid');
                if (grid) {
                    grid.classList.remove('cols-2', 'cols-3', 'cols-4');
                    grid.classList.add('cols-' + cols);
                }
                document.querySelectorAll('[data-grid-cols]').forEach((b) => b.classList.toggle('is-active', b === btn));
            });
        });

        // Localization modal apply
        document.getElementById('prApplyLocaleBtn')?.addEventListener('click', () => {
            const cur = document.getElementById('prCurrencySelect')?.value || 'USD';
            const lang = document.getElementById('prLanguageSelect')?.value || 'en';
            setLocale({ currency: cur, language: lang });
            renderCartUI();
            closeAllOverlays();
        });

        // Predictive search
        const sInput = document.getElementById('prSearchInput');
        const sOut = document.getElementById('prSearchResults');
        let sTimer = null;
        if (sInput && sOut) {
            sInput.addEventListener('input', () => {
                clearTimeout(sTimer);
                const q = sInput.value.trim();
                if (!q) { sOut.innerHTML = ''; return; }
                sTimer = setTimeout(async () => {
                    try {
                        const res = await fetch((ROUTES.searchApi || '/precious/api/search') + '?q=' + encodeURIComponent(q));
                        const data = await res.json();
                        if (!data.products.length && !data.collections.length) {
                            sOut.innerHTML = '<p style="color:#666;">No matching pieces found.</p>';
                            return;
                        }
                        sOut.innerHTML = '<div class="pr-search-suggest-grid">' +
                            data.products.map((p) => `<a href="${p.url}" class="pr-suggest-item"><img src="${p.image}" alt="${p.title}"><div><div style="font-weight:500;">${p.title}</div><div style="font-size:1.35rem;color:#555;">${formatMoney(p.price)}</div></div></a>`).join('') +
                            '</div>';
                    } catch (err) {}
                }, 200);
            });
        }

        // Newsletter & Contact AJAX forms
        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        document.querySelectorAll('[data-newsletter-form]').forEach((form) => {
            form.addEventListener('submit', async (e) => {
                e.preventDefault();
                const email = form.querySelector('input[type="email"]')?.value.trim() || '';
                const fb = form.querySelector('.pr-form-feedback');
                try {
                    const res = await fetch(ROUTES.newsletterApi || '/precious/api/newsletter', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                        body: JSON.stringify({ email })
                    });
                    const data = await res.json();
                    if (fb) {
                        fb.textContent = data.message;
                        fb.className = 'pr-form-feedback ' + (res.ok ? 'is-ok' : 'is-err');
                    }
                    if (res.ok) form.reset();
                } catch (err) {}
            });
        });

        const contactForm = document.getElementById('prContactForm');
        if (contactForm) {
            contactForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                const fb = document.getElementById('prContactFeedback');
                const payload = {
                    name: document.getElementById('prContactName')?.value.trim() || '',
                    email: document.getElementById('prContactEmail')?.value.trim() || '',
                    phone: document.getElementById('prContactPhone')?.value.trim() || '',
                    message: document.getElementById('prContactMessage')?.value.trim() || ''
                };
                try {
                    const res = await fetch(ROUTES.contactApi || '/precious/api/contact', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                        body: JSON.stringify(payload)
                    });
                    const data = await res.json();
                    if (fb) {
                        fb.textContent = data.message;
                        fb.style.color = res.ok ? '#137333' : '#c5221f';
                    }
                    if (res.ok) contactForm.reset();
                } catch (err) {}
            });
        }

        const coForm = document.getElementById('prCheckoutForm');
        if (coForm) {
            coForm.addEventListener('submit', (e) => {
                e.preventDefault();
                const fb = document.getElementById('prCheckoutFeedback');
                const name = document.getElementById('prCoName')?.value.trim();
                const email = document.getElementById('prCoEmail')?.value.trim();
                if (!name || !email) {
                    if (fb) { fb.textContent = 'Please complete all required shipping fields.'; fb.style.color = '#c5221f'; }
                    return;
                }
                localStorage.removeItem(CART_KEY);
                renderCartUI();
                if (fb) {
                    fb.textContent = 'Demo order #PR-' + Math.floor(1000 + Math.random() * 9000) + ' recorded! (No payment was processed.)';
                    fb.style.color = '#137333';
                }
            });
        }

        // Recently viewed tracking on PDP
        const pdpSec = document.querySelector('[data-pdp-slug]');
        if (pdpSec) {
            const currentSlug = pdpSec.getAttribute('data-pdp-slug');
            let recent = [];
            try { recent = JSON.parse(localStorage.getItem(RECENT_KEY) || '[]'); } catch (e) {}
            const others = recent.filter((s) => s !== currentSlug && CATALOG[s]);
            if (others.length) {
                const sec = document.getElementById('prRecentSection');
                const grid = document.getElementById('prRecentGrid');
                if (sec && grid) {
                    sec.style.display = 'block';
                    grid.innerHTML = others.slice(0, 4).map((s) => {
                        const p = CATALOG[s];
                        return `<article class="pr-product-card"><div class="pr-card-media"><a href="${p.url}" class="pr-card-img-link"><img src="${p.images[0]}" alt="${p.title}" class="pr-card-img-primary"></a></div><div class="pr-card-info"><div class="pr-card-vendor">${p.vendor.toUpperCase()}</div><h3 class="pr-card-title"><a href="${p.url}">${p.title}</a></h3><div class="pr-card-price"><span class="pr-price-current">${formatMoney(p.price)}</span></div></div></article>`;
                    }).join('');
                }
            }
            recent = [currentSlug, ...recent.filter((s) => s !== currentSlug)].slice(0, 6);
            try { localStorage.setItem(RECENT_KEY, JSON.stringify(recent)); } catch (e) {}
        }
    });
})();
