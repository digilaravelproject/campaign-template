(function () {
  'use strict';

  const STORAGE_CART = 'veena_new_cart_v1';
  const STORAGE_NOTE = 'veena_new_note_v1';
  const STORAGE_RECENT = 'veena_new_recent_v1';
  const STORAGE_CURRENCY = 'veena_new_currency_v1';
  const FREE_SHIPPING_THRESHOLD = 20000;

  const CURRENCIES = {
    INR: { symbol: 'Rs. ', rate: 1 },
    USD: { symbol: '$', rate: 0.012 },
    EUR: { symbol: '€', rate: 0.011 }
  };

  function getCurrency() {
    const code = localStorage.getItem(STORAGE_CURRENCY) || 'INR';
    return CURRENCIES[code] ? code : 'INR';
  }

  function formatMoney(inrAmount) {
    const code = getCurrency();
    const cfg = CURRENCIES[code];
    const val = (Number(inrAmount) || 0) * cfg.rate;
    return cfg.symbol + val.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
  }

  function getCatalog() {
    return window.VEENA_NEW_CATALOG || {};
  }

  function getCart() {
    try {
      const parsed = JSON.parse(localStorage.getItem(STORAGE_CART) || '[]');
      return Array.isArray(parsed) ? parsed : [];
    } catch {
      return [];
    }
  }

  function saveCart(cart) {
    localStorage.setItem(STORAGE_CART, JSON.stringify(cart));
    renderCartState();
  }

  const SPINNER_HTML = '<span class="vn-btn__spinner" aria-hidden="true"><svg class="vn-spinner" viewBox="0 0 66 66" xmlns="http://www.w3.org/2000/svg"><circle class="vn-spinner__path" fill="none" stroke-width="6" cx="33" cy="33" r="30"></circle></svg></span>';

  function setButtonLoading(btn, isLoading) {
    if (!btn) return;
    if (isLoading) {
      if (!btn.querySelector('.vn-btn__spinner')) {
        btn.insertAdjacentHTML('beforeend', SPINNER_HTML);
      }
      btn.classList.add('is-loading');
      btn.setAttribute('aria-disabled', 'true');
    } else {
      btn.classList.remove('is-loading');
      btn.removeAttribute('aria-disabled');
    }
  }

  function playFlyToCart(btn, imageUrl, onDone) {
    const finishEarly = () => { if (typeof onDone === 'function') onDone(); };
    const reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reduced || !btn || !imageUrl) {
      finishEarly();
      return;
    }

    const cartBtn = document.getElementById('vnOpenCart');
    if (!cartBtn) {
      finishEarly();
      return;
    }

    const btnRect = btn.getBoundingClientRect();
    const cartRect = cartBtn.getBoundingClientRect();
    if (!btnRect.width || !btnRect.height || !cartRect.width || !cartRect.height) {
      finishEarly();
      return;
    }

    const startX = btnRect.left + btnRect.width / 2;
    const startY = btnRect.top + btnRect.height / 2;
    const endX = cartRect.left + cartRect.width / 2;
    const endY = cartRect.top + cartRect.height / 2;
    const travelX = endX - startX;
    const travelY = endY - startY;
    const isSticky = document.getElementById('vnHeaderWrap')?.classList.contains('is-scrolled') || window.scrollY > 20;
    const durationMs = isSticky ? 900 : 750;

    const flyEl = document.createElement('div');
    flyEl.className = `vn-cart-fly ${isSticky ? 'vn-cart-fly--sticky' : 'vn-cart-fly--main'}`;
    flyEl.setAttribute('aria-hidden', 'true');
    flyEl.style.setProperty('--start-x', `${startX}px`);
    flyEl.style.setProperty('--start-y', `${startY}px`);
    flyEl.style.setProperty('--travel-x', `${travelX}px`);
    flyEl.style.setProperty('--travel-y', `${travelY}px`);

    const imgEl = document.createElement('img');
    imgEl.src = imageUrl;
    imgEl.alt = '';
    flyEl.appendChild(imgEl);
    document.body.appendChild(flyEl);

    let done = false;
    const finish = () => {
      if (done) return;
      done = true;
      flyEl.remove();
      finishEarly();
    };

    flyEl.addEventListener('animationend', e => {
      if (e.animationName === 'vnCartFlyScale') finish();
    });
    setTimeout(finish, durationMs + 80);
  }

  function commitCartItem(slug, options = {}) {
    const catalog = getCatalog();
    const prod = catalog[slug];
    if (!prod || !prod.in_stock) return null;
    const color = options.color || (prod.colors && prod.colors[0] ? prod.colors[0].name : '');
    const size = options.size || (prod.sizes && prod.sizes[0] ? prod.sizes[0] : '');
    const qty = Math.max(1, parseInt(options.qty || 1, 10));
    const variantLabel = [color, size].filter(Boolean).join(' / ') || 'Default';
    const image = options.image || (prod.images && prod.images[0]) || '';

    const cart = getCart();
    const existing = cart.find(i => i.slug === slug && i.variant === variantLabel);
    if (existing) {
      existing.qty += qty;
    } else {
      cart.push({
        slug,
        title: prod.title,
        price: Number(prod.price),
        variant: variantLabel,
        image,
        url: prod.url,
        qty
      });
    }
    saveCart(cart);
    return { prod, image };
  }

  function addToCart(slug, options = {}) {
    const prod = getCatalog()[slug];
    if (!prod || !prod.in_stock) return;

    if (options.immediate) {
      commitCartItem(slug, options);
      return;
    }

    const btn = options.buttonEl || null;
    if (btn && btn.classList.contains('is-loading')) return;

    const drawerAlreadyOpen = document.getElementById('vnCartDrawerWrap')?.classList.contains('is-open');
    const reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reduced || !btn) {
      commitCartItem(slug, options);
      if (!drawerAlreadyOpen) openCartDrawer();
      return;
    }

    const image = options.image || (prod.images && prod.images[0]) || '';
    setButtonLoading(btn, true);
    setTimeout(() => {
      setButtonLoading(btn, false);
      const res = commitCartItem(slug, options);
      if (!res || drawerAlreadyOpen) return;
      playFlyToCart(btn, res.image || image, () => {
        openCartDrawer();
      });
    }, 380);
  }

  function updateCartQty(idx, delta) {
    const cart = getCart();
    if (!cart[idx]) return;
    cart[idx].qty += delta;
    if (cart[idx].qty <= 0) cart.splice(idx, 1);
    saveCart(cart);
  }

  function removeCartItem(idx) {
    const cart = getCart();
    cart.splice(idx, 1);
    saveCart(cart);
  }

  function renderCartState() {
    const cart = getCart();
    const totalCount = cart.reduce((s, i) => s + i.qty, 0);
    const subtotal = cart.reduce((s, i) => s + i.price * i.qty, 0);

    document.querySelectorAll('[data-cart-count]').forEach(el => {
      el.textContent = totalCount;
    });

    const drawerTitleCount = document.getElementById('vnCartDrawerCount');
    if (drawerTitleCount) drawerTitleCount.textContent = totalCount;

    const shipMsg = document.getElementById('vnShippingMsg');
    const shipFill = document.getElementById('vnShippingFill');
    if (shipMsg && shipFill) {
      if (subtotal >= FREE_SHIPPING_THRESHOLD) {
        shipMsg.innerHTML = 'Congratulations! You have unlocked <strong>Free Shipping!</strong>';
        shipFill.style.width = '100%';
      } else {
        const diff = FREE_SHIPPING_THRESHOLD - subtotal;
        shipMsg.innerHTML = `Spent more <strong>${formatMoney(diff)}</strong> extra for free shipping!`;
        const pct = Math.min(100, Math.round((subtotal / FREE_SHIPPING_THRESHOLD) * 100));
        shipFill.style.width = `${pct}%`;
      }
    }

    const itemsContainer = document.getElementById('vnCartItems');
    const emptyBox = document.getElementById('vnCartEmpty');
    const footBox = document.getElementById('vnCartFoot');
    const subtotalEl = document.getElementById('vnCartSubtotal');

    if (itemsContainer) {
      if (cart.length === 0) {
        itemsContainer.innerHTML = '';
        if (emptyBox) emptyBox.style.display = 'block';
        if (footBox) footBox.style.display = 'none';
      } else {
        if (emptyBox) emptyBox.style.display = 'none';
        if (footBox) footBox.style.display = 'block';
        itemsContainer.innerHTML = cart.map((item, idx) => `
          <div class="vn-cart-item">
            <img class="vn-cart-item__img" src="${item.image}" alt="${escapeHtml(item.title)}">
            <div class="vn-cart-item__info">
              <a class="vn-cart-item__title" href="${item.url}">${escapeHtml(item.title)}</a>
              <div class="vn-cart-item__var">${escapeHtml(item.variant)}</div>
              <div class="vn-price-now">${formatMoney(item.price)}</div>
            </div>
            <div class="vn-cart-item__actions">
              <button type="button" class="vn-cart-del" data-cart-del="${idx}" aria-label="Remove item">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/></svg>
              </button>
              <div class="vn-qty-box">
                <button type="button" data-cart-dec="${idx}" aria-label="Decrease">−</button>
                <input type="text" value="${item.qty}" readonly aria-label="Quantity">
                <button type="button" data-cart-inc="${idx}" aria-label="Increase">+</button>
              </div>
            </div>
          </div>
        `).join('');
      }
    }
    if (subtotalEl) subtotalEl.textContent = formatMoney(subtotal);

    // Also update /cart page if present
    renderCartPage();
  }

  function renderCartPage() {
    const body = document.getElementById('vnCartPageBody');
    if (!body) return;
    const cart = getCart();
    const empty = document.getElementById('vnCartPageEmpty');
    const summary = document.getElementById('vnCartPageSummary');
    if (cart.length === 0) {
      body.innerHTML = '';
      if (empty) empty.style.display = 'block';
      if (summary) summary.style.display = 'none';
      return;
    }
    if (empty) empty.style.display = 'none';
    if (summary) summary.style.display = 'block';
    const subtotal = cart.reduce((s, i) => s + i.price * i.qty, 0);
    body.innerHTML = cart.map((item, idx) => `
      <div class="vn-cart-item" style="padding:1.8rem 0;">
        <img class="vn-cart-item__img" style="width:100px;height:120px;" src="${item.image}" alt="${escapeHtml(item.title)}">
        <div class="vn-cart-item__info">
          <a class="vn-cart-item__title" style="font-size:1.7rem;" href="${item.url}">${escapeHtml(item.title)}</a>
          <div class="vn-cart-item__var">${escapeHtml(item.variant)}</div>
          <div class="vn-price-now">${formatMoney(item.price)}</div>
        </div>
        <div class="vn-cart-item__actions">
          <button type="button" class="vn-cart-del" data-cart-del="${idx}" aria-label="Remove">×</button>
          <div class="vn-qty-box">
            <button type="button" data-cart-dec="${idx}">−</button>
            <input type="text" value="${item.qty}" readonly>
            <button type="button" data-cart-inc="${idx}">+</button>
          </div>
          <strong style="margin-top:0.8rem;">${formatMoney(item.price * item.qty)}</strong>
        </div>
      </div>
    `).join('');
    const totalEl = document.getElementById('vnCartPageTotal');
    if (totalEl) totalEl.textContent = formatMoney(subtotal);
  }

  function escapeHtml(str) {
    return String(str || '').replace(/[&<>"']/g, s => ({
      '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
    })[s]);
  }

  function closeAllDrawers() {
    document.body.classList.remove('vn-overflow-hidden');
    document.documentElement.style.removeProperty('--vn-scrollbar-width');
    document.getElementById('vnDrawerBackdrop')?.classList.remove('is-open');
    document.getElementById('vnCartDrawerWrap')?.classList.remove('is-open');
    document.getElementById('vnMobileDrawer')?.classList.remove('is-open');
    document.getElementById('vnSearchOverlay')?.classList.remove('is-open');
    document.getElementById('vnQuickLookModal')?.classList.remove('is-open');
    document.getElementById('vnSizeGuideModal')?.classList.remove('is-open');
    document.getElementById('vnLightboxModal')?.classList.remove('is-open');
  }

  function openCartDrawer() {
    closeAllDrawers();
    const sbw = Math.max(0, window.innerWidth - document.documentElement.clientWidth);
    document.documentElement.style.setProperty('--vn-scrollbar-width', `${sbw}px`);
    document.body.classList.add('vn-overflow-hidden');
    document.getElementById('vnDrawerBackdrop')?.classList.add('is-open');
    document.getElementById('vnCartDrawerWrap')?.classList.add('is-open');
  }

  function openSearchOverlay() {
    closeAllDrawers();
    document.getElementById('vnDrawerBackdrop')?.classList.add('is-open');
    document.getElementById('vnSearchOverlay')?.classList.add('is-open');
    setTimeout(() => document.getElementById('vnSearchInput')?.focus(), 80);
  }

  function openMobileDrawer() {
    closeAllDrawers();
    document.getElementById('vnDrawerBackdrop')?.classList.add('is-open');
    document.getElementById('vnMobileDrawer')?.classList.add('is-open');
  }

  function openQuickLook(slug) {
    const prod = getCatalog()[slug];
    if (!prod) return;
    const body = document.getElementById('vnQuickLookBody');
    const modal = document.getElementById('vnQuickLookModal');
    if (!body || !modal) return;

    const colorsHtml = (prod.colors && prod.colors.length) ? `
      <div style="margin-bottom:1.4rem;">
        <div style="font-size:1.4rem;margin-bottom:0.6rem;">Color: <strong id="vnQlColorName">${escapeHtml(prod.colors[0].name)}</strong></div>
        <div class="vn-swatches" style="justify-content:flex-start;">
          ${prod.colors.map((c, idx) => `
            <button type="button" class="vn-swatch ${idx === 0 ? 'is-active' : ''}" style="background:${c.hex};" data-ql-color="${escapeHtml(c.name)}" data-ql-img="${prod.images[c.image_index] || prod.images[0]}" title="${escapeHtml(c.name)}"></button>
          `).join('')}
        </div>
      </div>` : '';

    const sizesHtml = (prod.sizes && prod.sizes.length) ? `
      <div style="margin-bottom:1.4rem;">
        <div style="font-size:1.4rem;margin-bottom:0.4rem;">Size:</div>
        <div class="vn-size-pills">
          ${prod.sizes.map((s, idx) => `
            <button type="button" class="vn-size-pill ${idx === 0 ? 'is-active' : ''}" data-ql-size="${escapeHtml(s)}">${escapeHtml(s)}</button>
          `).join('')}
        </div>
      </div>` : '';

    body.innerHTML = `
      <div class="vn-quick-grid">
        <div style="border-radius:8px;overflow:hidden;background:#f6f6f6;">
          <img id="vnQlImg" src="${prod.images[0]}" alt="${escapeHtml(prod.title)}" style="width:100%;aspect-ratio:1/1.15;object-fit:cover;">
        </div>
        <div>
          <h2 style="font-size:2.6rem;margin-bottom:1rem;">${escapeHtml(prod.title)}</h2>
          <div style="display:flex;align-items:center;gap:1rem;font-size:1.8rem;margin-bottom:1.4rem;">
            <span class="vn-price-now">${formatMoney(prod.price)}</span>
            ${prod.compare_at_price ? `<span class="vn-price-compare">${formatMoney(prod.compare_at_price)}</span>` : ''}
          </div>
          <p style="font-size:1.45rem;color:#444;margin-bottom:1.6rem;">${escapeHtml(prod.short_desc)}</p>
          ${colorsHtml}
          ${sizesHtml}
          <div style="display:flex;gap:1.2rem;margin-bottom:1.6rem;">
            <div class="vn-qty-box">
              <button type="button" id="vnQlDec">−</button>
              <input type="text" id="vnQlQty" value="1" readonly>
              <button type="button" id="vnQlInc">+</button>
            </div>
            <button type="button" id="vnQlAdd" class="vn-btn vn-btn--primary vn-btn--full" ${!prod.in_stock ? 'disabled' : ''}>
              ${prod.in_stock ? 'Add To Cart' : 'Sold Out'}
              ${SPINNER_HTML}
            </button>
          </div>
          <a href="${prod.url}" style="text-decoration:underline;font-size:1.45rem;">View Full Details →</a>
        </div>
      </div>
    `;

    let selectedColor = prod.colors?.[0]?.name || '';
    let selectedSize = prod.sizes?.[0] || '';
    let selectedImg = prod.images[0];

    body.querySelectorAll('[data-ql-color]').forEach(btn => {
      btn.addEventListener('click', () => {
        body.querySelectorAll('[data-ql-color]').forEach(b => b.classList.remove('is-active'));
        btn.classList.add('is-active');
        selectedColor = btn.dataset.qlColor;
        selectedImg = btn.dataset.qlImg;
        document.getElementById('vnQlImg').src = selectedImg;
        const lbl = document.getElementById('vnQlColorName');
        if (lbl) lbl.textContent = selectedColor;
      });
    });

    body.querySelectorAll('[data-ql-size]').forEach(btn => {
      btn.addEventListener('click', () => {
        body.querySelectorAll('[data-ql-size]').forEach(b => b.classList.remove('is-active'));
        btn.classList.add('is-active');
        selectedSize = btn.dataset.qlSize;
      });
    });

    const qtyInput = document.getElementById('vnQlQty');
    document.getElementById('vnQlDec')?.addEventListener('click', () => {
      qtyInput.value = Math.max(1, parseInt(qtyInput.value, 10) - 1);
    });
    document.getElementById('vnQlInc')?.addEventListener('click', () => {
      qtyInput.value = parseInt(qtyInput.value, 10) + 1;
    });
    const qlAddBtn = document.getElementById('vnQlAdd');
    qlAddBtn?.addEventListener('click', () => {
      addToCart(slug, { color: selectedColor, size: selectedSize, qty: qtyInput.value, image: selectedImg, buttonEl: qlAddBtn });
    });

    modal.classList.add('is-open');
  }

  function initHeaderAndMenus() {
    const hdr = document.getElementById('vnHeaderWrap');
    window.addEventListener('scroll', () => {
      if (hdr) hdr.classList.toggle('is-scrolled', window.scrollY > 20);
      document.getElementById('vnScrollTop')?.classList.toggle('is-visible', window.scrollY > 360);
    }, { passive: true });

    // Mega menu hover & click
    const navItems = document.querySelectorAll('.vn-nav-item[data-has-mega]');
    navItems.forEach(item => {
      let closeTimer = null;
      item.addEventListener('mouseenter', () => {
        clearTimeout(closeTimer);
        navItems.forEach(other => { if (other !== item) other.classList.remove('is-open'); });
        item.classList.add('is-open');
      });
      item.addEventListener('mouseleave', () => {
        closeTimer = setTimeout(() => item.classList.remove('is-open'), 150);
      });
      const trigger = item.querySelector('.vn-nav-link');
      trigger?.addEventListener('click', e => {
        e.preventDefault();
        const wasOpen = item.classList.contains('is-open');
        navItems.forEach(other => other.classList.remove('is-open'));
        if (!wasOpen) item.classList.add('is-open');
      });
    });

    document.addEventListener('click', e => {
      if (!e.target.closest('.vn-nav-item')) {
        navItems.forEach(i => i.classList.remove('is-open'));
      }
    });

    // Announcement slider
    const annSlides = document.querySelectorAll('.vn-announcement__slide');
    let annIdx = 0;
    const showAnn = idx => {
      if (!annSlides.length) return;
      annIdx = (idx + annSlides.length) % annSlides.length;
      annSlides.forEach((s, i) => s.classList.toggle('is-active', i === annIdx));
    };
    document.getElementById('vnAnnPrev')?.addEventListener('click', () => showAnn(annIdx - 1));
    document.getElementById('vnAnnNext')?.addEventListener('click', () => showAnn(annIdx + 1));
    if (annSlides.length > 1) setInterval(() => showAnn(annIdx + 1), 5000);

    // Drawers & Modals triggers
    document.getElementById('vnOpenSearch')?.addEventListener('click', openSearchOverlay);
    document.getElementById('vnSearchClose')?.addEventListener('click', closeAllDrawers);
    document.getElementById('vnOpenCart')?.addEventListener('click', openCartDrawer);
    document.getElementById('vnCartClose')?.addEventListener('click', closeAllDrawers);
    document.getElementById('vnUpsellClose')?.addEventListener('click', () => {
      document.getElementById('vnCartUpsell')?.style.setProperty('display', 'none');
    });
    document.getElementById('vnOpenMobileMenu')?.addEventListener('click', openMobileDrawer);
    document.getElementById('vnMobileClose')?.addEventListener('click', closeAllDrawers);
    document.getElementById('vnDrawerBackdrop')?.addEventListener('click', closeAllDrawers);
    document.getElementById('vnQuickLookClose')?.addEventListener('click', closeAllDrawers);
    document.getElementById('vnSizeGuideClose')?.addEventListener('click', closeAllDrawers);
    document.getElementById('vnLightboxClose')?.addEventListener('click', closeAllDrawers);
    document.getElementById('vnScrollTop')?.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

    document.querySelectorAll('.vn-mobile-nav__trigger').forEach(btn => {
      btn.addEventListener('click', () => {
        btn.closest('.vn-mobile-nav__item')?.classList.toggle('is-expanded');
      });
    });

    document.addEventListener('keydown', e => {
      if (e.key === 'Escape') {
        closeAllDrawers();
        navItems.forEach(i => i.classList.remove('is-open'));
      }
    });
  }

  function initPredictiveSearch() {
    const input = document.getElementById('vnSearchInput');
    const clearBtn = document.getElementById('vnSearchClear');
    const prodList = document.getElementById('vnSearchProducts');
    const catList = document.getElementById('vnSearchCategories');
    const artList = document.getElementById('vnSearchArticles');
    if (!input || !window.VEENA_NEW_ROUTES) return;

    let timer = null;
    const runSearch = async q => {
      try {
        const res = await fetch(`${window.VEENA_NEW_ROUTES.searchApi}?q=${encodeURIComponent(q)}`);
        const data = await res.json();
        if (prodList) {
          prodList.innerHTML = data.products.length ? data.products.map(p => `
            <a class="vn-search-prod-row" href="${p.url}">
              <div class="vn-search-prod-row__img">
                <img src="${p.image}" alt="${escapeHtml(p.title)}">
                ${p.compare_at_price ? '<span class="vn-badge vn-badge--sale" style="top:4px;left:4px;font-size:1rem;padding:1px 6px;">Sale</span>' : ''}
              </div>
              <div>
                <div style="font-size:1.45rem;font-weight:500;">${escapeHtml(p.title)}</div>
                <div style="font-size:1.35rem;">
                  <span class="vn-price-now">${formatMoney(p.price)}</span>
                  ${p.compare_at_price ? `<span class="vn-price-compare">${formatMoney(p.compare_at_price)}</span>` : ''}
                </div>
              </div>
            </a>
          `).join('') : '<p style="font-size:1.4rem;color:#666;">No matching products found.</p>';
        }
        if (catList && data.collections.length) {
          catList.innerHTML = data.collections.map(c => `
            <a class="vn-search-cat-card" href="${c.url}">
              <div class="vn-search-cat-card__img"><img src="${c.image}" alt="${escapeHtml(c.title)}"></div>
              <span>${escapeHtml(c.title)}</span>
            </a>
          `).join('');
        }
        if (artList) {
          artList.innerHTML = data.articles.length ? data.articles.map(a => `
            <a class="vn-search-blog-row" href="${a.url}">
              <img src="${a.image}" alt="${escapeHtml(a.title)}">
              <span>${escapeHtml(a.title)}</span>
            </a>
          `).join('') : '<p style="font-size:1.4rem;color:#666;">No matching articles.</p>';
        }
      } catch {}
    };

    input.addEventListener('input', () => {
      clearTimeout(timer);
      timer = setTimeout(() => runSearch(input.value.trim()), 200);
    });
    clearBtn?.addEventListener('click', () => {
      input.value = '';
      runSearch('');
      input.focus();
    });
    document.querySelectorAll('.vn-search-tag[data-query]').forEach(tag => {
      tag.addEventListener('click', e => {
        e.preventDefault();
        input.value = tag.dataset.query;
        runSearch(input.value);
      });
    });
  }

  function initHeroAndCarousels() {
    // Hero
    const slides = document.querySelectorAll('.vn-hero__slide');
    const dots = document.querySelectorAll('.vn-hero__dot');
    let cur = 0;
    const goSlide = idx => {
      if (!slides.length) return;
      cur = (idx + slides.length) % slides.length;
      slides.forEach((s, i) => s.classList.toggle('is-active', i === cur));
      dots.forEach((d, i) => d.classList.toggle('is-active', i === cur));
    };
    document.getElementById('vnHeroPrev')?.addEventListener('click', () => goSlide(cur - 1));
    document.getElementById('vnHeroNext')?.addEventListener('click', () => goSlide(cur + 1));
    dots.forEach((d, i) => d.addEventListener('click', () => goSlide(i)));
    if (slides.length > 1) setInterval(() => goSlide(cur + 1), 6500);

    // Generic horizontal carousels
    document.querySelectorAll('[data-carousel-next]').forEach(btn => {
      const target = document.getElementById(btn.dataset.carouselNext);
      btn.addEventListener('click', () => {
        if (!target) return;
        const step = Math.max(300, target.clientWidth * 0.7);
        if (target.scrollLeft + target.clientWidth >= target.scrollWidth - 10) {
          target.scrollTo({ left: 0, behavior: 'smooth' });
        } else {
          target.scrollBy({ left: step, behavior: 'smooth' });
        }
      });
    });
    document.querySelectorAll('[data-carousel-prev]').forEach(btn => {
      const target = document.getElementById(btn.dataset.carouselPrev);
      btn.addEventListener('click', () => {
        if (!target) return;
        const step = Math.max(300, target.clientWidth * 0.7);
        target.scrollBy({ left: -step, behavior: 'smooth' });
      });
    });
  }

  function initCountdowns() {
    const targetDate = Date.now() + (8 * 86400 + 7 * 3600 + 36 * 60 + 11) * 1000;
    function tick() {
      const diff = Math.max(0, Math.floor((targetDate - Date.now()) / 1000));
      const d = Math.floor(diff / 86400);
      const h = Math.floor((diff % 86400) / 3600);
      const m = Math.floor((diff % 3600) / 60);
      const s = diff % 60;
      document.querySelectorAll('[data-cd-days]').forEach(el => el.textContent = d);
      document.querySelectorAll('[data-cd-hours]').forEach(el => el.textContent = h);
      document.querySelectorAll('[data-cd-mins]').forEach(el => el.textContent = m);
      document.querySelectorAll('[data-cd-secs]').forEach(el => el.textContent = s);
    }
    tick();
    setInterval(tick, 1000);
  }

  function initGlobalEvents() {
    // Delegate Add to cart, Quick look, Swatches, Cart quantity, Accordions
    document.addEventListener('click', e => {
      const addBtn = e.target.closest('[data-add-to-cart]');
      if (addBtn) {
        e.preventDefault();
        addToCart(addBtn.dataset.addToCart, { buttonEl: addBtn });
        return;
      }

      const qlBtn = e.target.closest('[data-quick-look]');
      if (qlBtn) {
        e.preventDefault();
        openQuickLook(qlBtn.dataset.quickLook);
        return;
      }

      const sw = e.target.closest('.vn-swatch[data-card-img]');
      if (sw) {
        e.preventDefault();
        const card = sw.closest('.vn-product-card');
        card?.querySelectorAll('.vn-swatch').forEach(b => b.classList.remove('is-active'));
        sw.classList.add('is-active');
        const mainImg = card?.querySelector('.vn-product-card__img-main');
        if (mainImg && sw.dataset.cardImg) mainImg.src = sw.dataset.cardImg;
        return;
      }

      const delBtn = e.target.closest('[data-cart-del]');
      if (delBtn) { removeCartItem(parseInt(delBtn.dataset.cartDel, 10)); return; }

      const incBtn = e.target.closest('[data-cart-inc]');
      if (incBtn) { updateCartQty(parseInt(incBtn.dataset.cartInc, 10), 1); return; }

      const decBtn = e.target.closest('[data-cart-dec]');
      if (decBtn) { updateCartQty(parseInt(decBtn.dataset.cartDec, 10), -1); return; }

      const accBtn = e.target.closest('.vn-accordion-btn');
      if (accBtn) {
        const item = accBtn.closest('.vn-accordion-item');
        const wasOpen = item?.classList.contains('is-open');
        const parent = item?.parentElement;
        parent?.querySelectorAll('.vn-accordion-item').forEach(i => {
          i.classList.remove('is-open');
          const icon = i.querySelector('.vn-acc-icon');
          if (icon) icon.textContent = '+';
        });
        if (!wasOpen && item) {
          item.classList.add('is-open');
          const icon = item.querySelector('.vn-acc-icon');
          if (icon) icon.textContent = '−';
        }
      }

      const dotBtn = e.target.closest('.vn-hotspot__dot');
      if (dotBtn) {
        const hs = dotBtn.closest('.vn-hotspot');
        const was = hs?.classList.contains('is-active');
        document.querySelectorAll('.vn-hotspot').forEach(h => h.classList.remove('is-active'));
        if (!was) hs?.classList.add('is-active');
      }
    });

    // Order note persistence
    const noteEl = document.getElementById('vnCartNote');
    if (noteEl) {
      noteEl.value = localStorage.getItem(STORAGE_NOTE) || '';
      noteEl.addEventListener('input', () => localStorage.setItem(STORAGE_NOTE, noteEl.value));
    }

    // Currency switcher
    const curSel = document.getElementById('vnCurrencySelect');
    if (curSel) {
      curSel.value = getCurrency();
      curSel.addEventListener('change', () => {
        localStorage.setItem(STORAGE_CURRENCY, curSel.value);
        renderCartState();
      });
    }

    // Newsletter form
    document.querySelectorAll('[data-newsletter-form]').forEach(form => {
      form.addEventListener('submit', async e => {
        e.preventDefault();
        const email = form.querySelector('input[type="email"]')?.value || '';
        const msg = form.querySelector('[data-newsletter-msg]');
        try {
          const res = await fetch(window.VEENA_NEW_ROUTES.newsletterApi, {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
            },
            body: JSON.stringify({ email })
          });
          const data = await res.json();
          if (msg) {
            msg.textContent = data.message;
            msg.style.color = data.ok ? '#00d964' : '#ff6b6b';
          }
          if (data.ok) form.reset();
        } catch {}
      });
    });
  }

  function initProductPage() {
    const pdp = document.getElementById('vnPdpRoot');
    if (!pdp) return;
    const slug = pdp.dataset.slug;
    const prod = getCatalog()[slug];
    if (!prod) return;

    // Track recently viewed
    try {
      let recent = JSON.parse(localStorage.getItem(STORAGE_RECENT) || '[]').filter(s => s !== slug);
      recent.unshift(slug);
      recent = recent.slice(0, 6);
      localStorage.setItem(STORAGE_RECENT, JSON.stringify(recent));
      const recentGrid = document.getElementById('vnRecentlyViewedGrid');
      const recentSec = document.getElementById('vnRecentlyViewedSection');
      const catalog = getCatalog();
      const others = recent.filter(s => s !== slug && catalog[s]).slice(0, 4);
      if (recentGrid && recentSec && others.length) {
        recentSec.style.display = 'block';
        recentGrid.innerHTML = others.map(s => {
          const p = catalog[s];
          return `
            <div class="vn-product-card">
              <div class="vn-product-card__media">
                <a href="${p.url}">
                  <img class="vn-product-card__img-main" src="${p.images[0]}" alt="${escapeHtml(p.title)}">
                </a>
                <button type="button" class="vn-quicklook-btn" data-quick-look="${p.slug}">Quick look</button>
              </div>
              <div class="vn-product-card__info">
                <a class="vn-product-card__title" href="${p.url}">${escapeHtml(p.title)}</a>
                <div class="vn-product-card__price"><span class="vn-price-now">${formatMoney(p.price)}</span></div>
              </div>
            </div>`;
        }).join('');
      }
    } catch {}

    let selectedColor = prod.colors?.[0]?.name || '';
    let selectedSize = prod.sizes?.[0] || '';
    let selectedImg = prod.images[0];

    pdp.querySelectorAll('[data-pdp-color]').forEach(btn => {
      btn.addEventListener('click', () => {
        pdp.querySelectorAll('[data-pdp-color]').forEach(b => b.classList.remove('is-active'));
        btn.classList.add('is-active');
        selectedColor = btn.dataset.pdpColor;
        selectedImg = btn.dataset.pdpImg || prod.images[0];
        const lbl = document.getElementById('vnPdpColorLabel');
        if (lbl) lbl.textContent = selectedColor;
        const heroImg = document.getElementById('vnPdpHeroImg');
        if (heroImg) heroImg.src = selectedImg;
      });
    });

    pdp.querySelectorAll('[data-pdp-size]').forEach(btn => {
      btn.addEventListener('click', () => {
        pdp.querySelectorAll('[data-pdp-size]').forEach(b => b.classList.remove('is-active'));
        btn.classList.add('is-active');
        selectedSize = btn.dataset.pdpSize;
        const lbl = document.getElementById('vnPdpSizeLabel');
        if (lbl) lbl.textContent = selectedSize;
      });
    });

    const qtyInput = document.getElementById('vnPdpQty');
    document.getElementById('vnPdpDec')?.addEventListener('click', () => {
      qtyInput.value = Math.max(1, parseInt(qtyInput.value, 10) - 1);
    });
    document.getElementById('vnPdpInc')?.addEventListener('click', () => {
      qtyInput.value = parseInt(qtyInput.value, 10) + 1;
    });

    const pdpAddBtn = document.getElementById('vnPdpAdd');
    pdpAddBtn?.addEventListener('click', () => {
      addToCart(slug, { color: selectedColor, size: selectedSize, qty: qtyInput.value, image: selectedImg, buttonEl: pdpAddBtn });
    });

    document.getElementById('vnPdpBuyNow')?.addEventListener('click', () => {
      addToCart(slug, { color: selectedColor, size: selectedSize, qty: qtyInput.value, image: selectedImg, immediate: true });
      window.location.href = window.VEENA_NEW_ROUTES.checkout;
    });

    document.getElementById('vnOpenSizeGuide')?.addEventListener('click', e => {
      e.preventDefault();
      document.getElementById('vnSizeGuideModal')?.classList.add('is-open');
    });

    // Lightbox zoom on gallery image click
    pdp.querySelectorAll('.vn-pdp-gallery__item img').forEach(img => {
      img.addEventListener('click', () => {
        const modal = document.getElementById('vnLightboxModal');
        const target = document.getElementById('vnLightboxImg');
        if (modal && target) {
          target.src = img.src;
          modal.classList.add('is-open');
        }
      });
    });
  }

  document.addEventListener('DOMContentLoaded', () => {
    initHeaderAndMenus();
    initPredictiveSearch();
    initHeroAndCarousels();
    initCountdowns();
    initGlobalEvents();
    initProductPage();
    renderCartState();
  });
})();
