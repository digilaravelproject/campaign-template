document.addEventListener('DOMContentLoaded', () => {
    const $ = (selector, root = document) => root.querySelector(selector);
    const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];

    const announcement = $('.announcement-track');
    let announcementAlt = false;
    const switchAnnouncement = (direction = 1) => {
        if (!announcement) return;
        announcementAlt = direction > 0 ? !announcementAlt : !announcementAlt;
        announcement.classList.toggle('alt', announcementAlt);
    };
    $$('.announcement button').forEach((button) => button.addEventListener('click', () => switchAnnouncement()));
    if (announcement) setInterval(switchAnnouncement, 5000);

    const slides = $$('.hero-slide');
    const dots = $$('.hero-dots button');
    let activeSlide = 0;
    let heroTimer;
    const showSlide = (index) => {
        activeSlide = (index + slides.length) % slides.length;
        slides.forEach((slide, i) => slide.classList.toggle('is-active', i === activeSlide));
        dots.forEach((dot, i) => dot.classList.toggle('is-active', i === activeSlide));
    };
    const startHero = () => {
        clearInterval(heroTimer);
        heroTimer = setInterval(() => showSlide(activeSlide + 1), 6500);
    };
    $('.hero .prev')?.addEventListener('click', () => { showSlide(activeSlide - 1); startHero(); });
    $('.hero .next')?.addEventListener('click', () => { showSlide(activeSlide + 1); startHero(); });
    dots.forEach((dot, i) => dot.addEventListener('click', () => { showSlide(i); startHero(); }));
    if (slides.length) startHero();

    const mobileToggle = $('.mobile-toggle');
    const mobileNav = $('.mobile-nav');
    mobileToggle?.addEventListener('click', () => {
        const open = mobileNav.classList.toggle('open');
        mobileToggle.setAttribute('aria-expanded', String(open));
        mobileNav.setAttribute('aria-hidden', String(!open));
    });
    $$('.mobile-nav a').forEach((link) => link.addEventListener('click', () => {
        mobileNav.classList.remove('open');
        mobileToggle.setAttribute('aria-expanded', 'false');
    }));

    const overlay = $('.drawer-overlay');
    const drawers = $$('.drawer, .search-overlay');
    const closeDrawers = () => {
        drawers.forEach((drawer) => { drawer.classList.remove('is-open'); drawer.setAttribute('aria-hidden', 'true'); });
        overlay.hidden = true;
        document.body.style.overflow = '';
    };
    const openDrawer = (name) => {
        closeDrawers();
        const drawer = $(`#${name}-drawer`);
        if (!drawer) return;
        overlay.hidden = false;
        drawer.classList.add('is-open');
        drawer.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        setTimeout(() => $('input', drawer)?.focus(), 180);
    };
    $$('[data-open]').forEach((button) => button.addEventListener('click', () => {
        if (button.dataset.open === 'store') $('[data-store-product]').textContent = button.dataset.storeName || 'Product availability';
        openDrawer(button.dataset.open);
    }));
    $$('.drawer-close').forEach((button) => button.addEventListener('click', closeDrawers));
    overlay?.addEventListener('click', closeDrawers);
    document.addEventListener('keydown', (event) => { if (event.key === 'Escape') closeDrawers(); });
    $('.search-clear')?.addEventListener('click', () => { const input = $('.search-overlay input'); input.value = ''; input.focus(); });

    const accountToggle = $('.account-toggle');
    const accountPopover = $('.account-popover');
    const closeAccount = () => { accountPopover?.classList.remove('open'); accountPopover?.setAttribute('aria-hidden', 'true'); accountToggle?.setAttribute('aria-expanded', 'false'); };
    accountToggle?.addEventListener('click', (event) => { event.stopPropagation(); const open = accountPopover.classList.toggle('open'); accountPopover.setAttribute('aria-hidden', String(!open)); accountToggle.setAttribute('aria-expanded', String(open)); });
    document.addEventListener('click', (event) => { if (!event.target.closest('.account-control')) closeAccount(); });

    $$('.menu-product-media img').forEach((image) => {
        const link = image.closest('a');
        link.addEventListener('mouseenter', () => { image.src = image.dataset.hover; });
        link.addEventListener('mouseleave', () => { image.src = image.dataset.primary; });
    });

    const toast = $('.toast');
    let toastTimer;
    const showToast = (message) => {
        if (!toast) return;
        toast.textContent = message;
        toast.classList.add('show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toast.classList.remove('show'), 2600);
    };
    let cart;
    try { cart = JSON.parse(localStorage.getItem('veena-cart') || '[]'); } catch { cart = []; }
    if (!Array.isArray(cart)) cart = [];
    const fallbackPrices = {
        'relaxed-fit-pullover-hoodie': 4700, 'classic-crew-neck-t-shirt': 2700, 'relaxed-fit-check-shirt': 5200,
        'smart-leather-lace-shoes': 8400, 'classic-denim-trucker-jacket': 5600, 'modern-classic-bucket-hat': 2600,
        'casual-unisex-baseball-cap': 2100, 'zip-front-denim-jacket': 5100, 'long-casual-hooded-coat': 5000,
        'classic-long-hooded-coat': 13800, 'classic-crewneck-sweatshirt': 3200, 'soft-touch-casual-tee': 2200,
    };
    cart = cart.map((item) => ({ ...item, price: Number(item.price) || fallbackPrices[item.slug] || 0, quantity: Math.max(1, Number(item.quantity) || 1) }));
    const money = (value) => `Rs. ${Number(value || 0).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
    const saveCart = () => localStorage.setItem('veena-cart', JSON.stringify(cart));
    const updateCart = () => {
        const totalQuantity = cart.reduce((sum, item) => sum + item.quantity, 0);
        const subtotal = cart.reduce((sum, item) => sum + item.price * item.quantity, 0);
        $$('.cart-count').forEach((count) => { count.textContent = totalQuantity; });
        $$('[data-cart-heading-count],[data-cart-summary-count]').forEach((count) => { count.textContent = totalQuantity; });
        const remaining = Math.max(0, 20000 - subtotal);
        const freeShipping = $('[data-free-shipping]');
        if (freeShipping) freeShipping.textContent = remaining ? money(remaining) : 'nothing — you qualify!';
        const shippingProgress = $('[data-shipping-progress]');
        if (shippingProgress) shippingProgress.style.width = `${Math.min(100, (subtotal / 20000) * 100)}%`;
        const items = $('.cart-items');
        if (items) items.innerHTML = cart.length ? cart.map((item, index) => `<div class="cart-item"><img src="${item.image}" alt="${item.name}"><div class="cart-item-copy"><strong>${item.name}</strong><small>Color: ${item.color || 'Default'}</small><b>${money(item.price)}</b><div class="cart-qty"><button type="button" data-cart-minus="${index}" aria-label="Decrease ${item.name}">−</button><span>${item.quantity}</span><button type="button" data-cart-plus="${index}" aria-label="Increase ${item.name}">+</button></div></div><button class="cart-remove" type="button" data-remove="${index}" aria-label="Remove ${item.name}">♲</button></div>`).join('') : '<p class="empty-cart">Your cart is currently empty.<br><a href="/veena-theme/collections/all">Continue shopping</a></p>';
        $('[data-cart-subtotal]') && ($('[data-cart-subtotal]').textContent = money(subtotal));
        saveCart();
        const bindCartButton = (selector, callback) => $$(selector).forEach((button) => button.addEventListener('click', () => { callback(Number(button.dataset.remove ?? button.dataset.cartMinus ?? button.dataset.cartPlus)); updateCart(); renderCartPages(); }));
        bindCartButton('[data-remove]', (index) => cart.splice(index, 1));
        bindCartButton('[data-cart-minus]', (index) => { cart[index].quantity--; if (cart[index].quantity < 1) cart.splice(index, 1); });
        bindCartButton('[data-cart-plus]', (index) => { cart[index].quantity++; });
    };
    const renderCartPages = () => {
        const page = $('[data-cart-page-items]');
        const summary = $('[data-checkout-items]');
        const subtotal = cart.reduce((sum, item) => sum + item.price * item.quantity, 0);
        const tax = subtotal * 0.18;
        const total = subtotal + tax;
        const totalQuantity = cart.reduce((sum, item) => sum + item.quantity, 0);
        const rows = cart.map((item, index) => `<article class="cart-page-item"><img src="${item.image}" alt="${item.name}"><div><a href="${location.origin}/veena-theme/products/${item.slug}">${item.name}</a><small>Color: ${item.color || 'Default'}</small><div class="cart-qty"><button type="button" data-page-minus="${index}">−</button><span>${item.quantity}</span><button type="button" data-page-plus="${index}">+</button></div></div><b>${money(item.price * item.quantity)}</b><button data-page-remove="${index}" aria-label="Remove">×</button></article>`).join('');
        if (page) page.innerHTML = rows || '<p class="empty-cart-page">Your cart is empty. <a href="/veena-theme/collections/all">Continue shopping</a></p>';
        if (summary) summary.innerHTML = cart.map((item) => `<div class="checkout-item"><span class="checkout-item-image"><img src="${item.image}" alt="${item.name}"><i>${item.quantity}</i></span><span>${item.name}<small>${item.color || 'Default'}</small></span><b>${money(item.price * item.quantity)}</b></div>`).join('') || '<p class="checkout-empty">Your cart is empty. <a href="/veena-theme/collections/all">Continue shopping</a></p>';
        $('[data-cart-page-total]') && ($('[data-cart-page-total]').textContent = money(subtotal));
        $$('[data-checkout-total]').forEach((node) => { node.textContent = money(total); });
        $('[data-checkout-subtotal]') && ($('[data-checkout-subtotal]').textContent = money(subtotal));
        $('[data-checkout-tax]') && ($('[data-checkout-tax]').textContent = money(tax));
        $('[data-checkout-count]') && ($('[data-checkout-count]').textContent = `${totalQuantity} ${totalQuantity === 1 ? 'item' : 'items'}`);
        $$('[data-page-remove]').forEach((button) => button.addEventListener('click', () => { cart.splice(Number(button.dataset.pageRemove), 1); updateCart(); renderCartPages(); }));
        $$('[data-page-minus]').forEach((button) => button.addEventListener('click', () => { const i=Number(button.dataset.pageMinus); cart[i].quantity=Math.max(1,cart[i].quantity-1); updateCart(); renderCartPages(); }));
        $$('[data-page-plus]').forEach((button) => button.addEventListener('click', () => { cart[Number(button.dataset.pagePlus)].quantity++; updateCart(); renderCartPages(); }));
    };
    const slugify = (value) => String(value || 'product').toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, '');
    const cartPayload = (button) => {
        const container = button.closest('article, [data-product-page]') || document;
        const name = button.dataset.product || $('h3,h1', container)?.textContent.trim() || 'Product';
        const priceText = $('p,.product-price', container)?.textContent || '';
        const matchedPrice = priceText.match(/Rs\.\s*([\d,]+(?:\.\d+)?)/i);
        const image = button.dataset.image || $('img', container)?.currentSrc || $('img', container)?.src || '';
        return {
            name,
            slug: button.dataset.slug || slugify(name),
            image,
            price: Number(button.dataset.price || matchedPrice?.[1]?.replace(/,/g, '') || 0),
            color: button.dataset.color || $('[data-selected-color]', container)?.textContent.trim() || 'Default',
            quantity: Math.max(1, Number($('[data-quantity]', container)?.value || 1)),
        };
    };
    const putInCart = (payload) => {
        const existing = cart.find((item) => item.slug === payload.slug && (item.color || 'Default') === payload.color);
        if (existing) Object.assign(existing, { quantity: existing.quantity + payload.quantity, price: payload.price, image: payload.image });
        else cart.push(payload);
        updateCart(); renderCartPages();
    };
    $$('.add-cart').forEach((button) => button.addEventListener('click', () => {
        if (button.classList.contains('adding')) return;
        const payload = cartPayload(button);
        const defaultLabel = button.dataset.defaultLabel || button.textContent.trim() || 'Add To Cart';
        button.dataset.defaultLabel = defaultLabel;
        button.classList.add('adding');
        button.textContent = '';
        button.setAttribute('aria-busy', 'true');
        button.disabled = true;
        setTimeout(() => {
            putInCart(payload);
            button.classList.remove('adding');
            button.classList.add('added');
            button.textContent = 'Added ✓';
            button.removeAttribute('aria-busy');
            button.disabled = false;
            openDrawer('cart');
            setTimeout(() => { button.classList.remove('added'); button.textContent = defaultLabel; }, 1300);
        }, 900);
    }));
    $('.buy-now')?.addEventListener('click', () => {
        const button = $('.add-cart');
        if (!button) return;
        putInCart(cartPayload(button));
    });
    updateCart(); renderCartPages();
    $$('.quick-view').forEach((button) => button.addEventListener('click', (event) => {
        event.preventDefault();
        showToast(`${button.dataset.product} — choose your favorite color and size`);
    }));
    const checkoutForm = $('.checkout-form');
    if (checkoutForm) {
        $$('.checkout-control input', checkoutForm).forEach((input) => { if (!input.hasAttribute('placeholder')) input.placeholder = ' '; });
        const summaryToggle = $('.checkout-summary-toggle');
        summaryToggle?.addEventListener('click', () => {
            const open = document.body.classList.toggle('summary-open');
            summaryToggle.setAttribute('aria-expanded', String(open));
            $('span', summaryToggle).textContent = open ? 'Hide order summary' : 'Show order summary';
        });
        $$('[data-delivery-type]').forEach((button) => button.addEventListener('click', () => {
            const pickup = button.dataset.deliveryType === 'pickup';
            $$('[data-delivery-type]').forEach((item) => { item.classList.toggle('active', item === button); item.setAttribute('aria-pressed', String(item === button)); });
            $('[data-shipping-fields]').hidden = pickup;
            $('[data-pickup-panel]').hidden = !pickup;
            $$('[data-shipping-fields] input,[data-shipping-fields] select').forEach((field) => { field.disabled = pickup; });
            $('.save-info').hidden = pickup;
            $('.shipping-method').hidden = pickup;
        }));
        $$('input,select', checkoutForm).forEach((field) => field.addEventListener('input', () => field.closest('.checkout-control')?.classList.remove('invalid')));
        checkoutForm.addEventListener('submit', (event) => {
            event.preventDefault();
            const required = $$('[required]:not(:disabled)', checkoutForm);
            required.forEach((field) => field.closest('.checkout-control')?.classList.toggle('invalid', !field.checkValidity()));
            const firstInvalid = required.find((field) => !field.checkValidity());
            const status = $('.checkout-status');
            if (firstInvalid) {
                status.textContent = 'Please complete the highlighted fields.';
                firstInvalid.focus();
                firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                return;
            }
            if (!cart.length) { status.textContent = 'Your cart is empty. Add an item before testing payment.'; return; }
            const payButton = $('.checkout-pay');
            const testCode = checkoutForm.elements.card_number.value.trim().charAt(0);
            payButton.disabled = true; payButton.textContent = 'Processing…'; status.textContent = '';
            setTimeout(() => {
                payButton.disabled = false; payButton.textContent = 'Pay now';
                status.textContent = testCode === '2' ? 'Test result: transaction declined.' : testCode === '3' ? 'Test result: gateway failure.' : 'Test result: payment approved. No real charge was made.';
            }, 900);
        });
    }

    $('.newsletter-form')?.addEventListener('submit', (event) => {
        event.preventDefault();
        const input = $('input', event.currentTarget);
        showToast(`Thanks! Updates will be sent to ${input.value}`);
        event.currentTarget.reset();
    });
    $('.search-form')?.addEventListener('submit', (event) => {
        event.preventDefault();
        const value = $('input', event.currentTarget).value.trim();
        closeDrawers();
        showToast(value ? `Showing results for “${value}”` : 'Type a product to search');
        if (value) ($('#products') || $('.catalog'))?.scrollIntoView({ behavior: 'smooth' });
    });

    const scrollProgress = $('.scroll-progress');
    const updateScrollProgress = () => {
        if (!scrollProgress) return;
        const maximum = document.documentElement.scrollHeight - innerHeight;
        const progress = maximum > 0 ? Math.min(1, scrollY / maximum) : 0;
        scrollProgress.style.setProperty('--progress', `${progress * 360}deg`);
        scrollProgress.classList.toggle('visible', scrollY > 280);
    };
    addEventListener('scroll', updateScrollProgress, { passive: true });
    updateScrollProgress();
    scrollProgress?.addEventListener('click', () => scrollTo({ top: 0, behavior: 'smooth' }));

    const video = $('.collage-media video');
    const play = $('.play-button');
    play?.addEventListener('click', async () => {
        if (video.paused) {
            await video.play();
            play.textContent = 'Ⅱ';
            play.setAttribute('aria-label', 'Pause video');
        } else {
            video.pause();
            play.textContent = '▶';
            play.setAttribute('aria-label', 'Play video');
        }
    });

    let secondsLeft = 15 * 86400 + 7 * 3600 + 15 * 60 + 35;
    setInterval(() => {
        secondsLeft = Math.max(0, secondsLeft - 1);
        const values = {
            days: Math.floor(secondsLeft / 86400),
            hours: Math.floor((secondsLeft % 86400) / 3600),
            minutes: Math.floor((secondsLeft % 3600) / 60),
            seconds: secondsLeft % 60,
        };
        Object.entries(values).forEach(([key, value]) => { const node = $(`[data-time="${key}"]`); if (node) node.textContent = String(value).padStart(2, '0'); });
    }, 1000);

    const testimonials = $$('.testimonial-track blockquote');
    let testimonialIndex = 0;
    const showTestimonial = (index) => {
        testimonialIndex = (index + testimonials.length) % testimonials.length;
        testimonials.forEach((item, i) => item.classList.toggle('is-active', i === testimonialIndex));
    };
    $('.testimonial-prev')?.addEventListener('click', () => showTestimonial(testimonialIndex - 1));
    $('.testimonial-next')?.addEventListener('click', () => showTestimonial(testimonialIndex + 1));

    $$('.nav-dropdown > button').forEach((button) => button.addEventListener('click', () => {
        const menu = button.parentElement;
        const willOpen = !menu.classList.contains('menu-open');
        $$('.nav-dropdown.menu-open').forEach((item) => item.classList.remove('menu-open'));
        menu.classList.toggle('menu-open', willOpen);
        button.setAttribute('aria-expanded', String(willOpen));
    }));
    document.addEventListener('click', (event) => {
        if (!event.target.closest('.nav-dropdown')) $$('.nav-dropdown.menu-open').forEach((item) => item.classList.remove('menu-open'));
    });

    const counters = $$('[data-count]');
    if (counters.length) {
        const counterObserver = new IntersectionObserver((entries) => entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            const target = Number(entry.target.dataset.count);
            const started = performance.now();
            const tick = (now) => { const progress = Math.min(1, (now - started) / 1200); entry.target.textContent = `${Math.round(target * progress)}${target > 20 ? '+' : ''}`; if (progress < 1) requestAnimationFrame(tick); };
            requestAnimationFrame(tick); counterObserver.unobserve(entry.target);
        }), { threshold: .5 });
        counters.forEach((counter) => counterObserver.observe(counter));
    }

    $$('.contact-form,.account-page form').forEach((form) => form.addEventListener('submit', (event) => { event.preventDefault(); showToast('Thank you — your request has been received.'); form.reset(); }));

    const productPage = $('[data-product-page]');
    if (productPage) {
        const gallery = $('[data-gallery]', productPage);
        const images = JSON.parse(gallery.dataset.images || '[]');
        const mainImage = $('[data-main-product-image]', gallery);
        const thumbs = $$('[data-gallery-index]', gallery);
        const counter = $('.gallery-count b', gallery);
        let galleryIndex = 0;
        const showGalleryImage = (index) => {
            galleryIndex = (index + images.length) % images.length;
            mainImage.classList.add('switching');
            const preload = new Image();
            preload.onload = () => {
                mainImage.src = images[galleryIndex];
                requestAnimationFrame(() => mainImage.classList.remove('switching'));
            };
            preload.src = images[galleryIndex];
            thumbs.forEach((thumb, i) => thumb.classList.toggle('active', i === galleryIndex));
            counter.textContent = galleryIndex + 1;
        };
        $('.gallery-prev', gallery)?.addEventListener('click', () => showGalleryImage(galleryIndex - 1));
        $('.gallery-next', gallery)?.addEventListener('click', () => showGalleryImage(galleryIndex + 1));
        thumbs.forEach((thumb) => thumb.addEventListener('click', () => showGalleryImage(Number(thumb.dataset.galleryIndex))));
        const variantSwatches = $$('[data-variant-color]', productPage);
        variantSwatches.forEach((swatch) => swatch.addEventListener('click', () => {
            $$('[data-variant-color]', productPage).forEach((item) => item.classList.toggle('active', item === swatch));
            $('[data-selected-color]', productPage).textContent = swatch.dataset.variantColor;
            $('[data-product-price]', productPage).textContent = swatch.dataset.price;
            if ($('[data-product-compare]', productPage)) $('[data-product-compare]', productPage).textContent = swatch.dataset.compare;
            $('[data-stock-count]', productPage).textContent = swatch.dataset.stock;
            $('[data-stock-bar]', productPage).style.setProperty('--stock', `${Math.min(100, Number(swatch.dataset.stock) / 1.5)}%`);
            const imageIndex = Number(swatch.dataset.imageIndex);
            showGalleryImage(imageIndex);
            const cartButton = $('.add-cart', productPage);
            if (cartButton) {
                cartButton.dataset.color = swatch.dataset.variantColor;
                cartButton.dataset.image = images[imageIndex] || images[0];
                const variantPrice = String(swatch.dataset.price).match(/[\d,]+(?:\.\d+)?/)?.[0] || '0';
                cartButton.dataset.price = String(Number(variantPrice.replace(/,/g, '')) || 0);
            }
            history.replaceState(null, '', `${location.pathname}?color=${encodeURIComponent(swatch.dataset.variantColor)}`);
        }));
        const requestedColor = new URLSearchParams(location.search).get('color');
        if (requestedColor) variantSwatches.find((swatch) => swatch.dataset.variantColor === requestedColor)?.click();
        $('[data-qty-minus]', productPage)?.addEventListener('click', () => { const input = $('[data-quantity]', productPage); input.value = Math.max(1, Number(input.value) - 1); });
        $('[data-qty-plus]', productPage)?.addEventListener('click', () => { const input = $('[data-quantity]', productPage); input.value = Number(input.value) + 1; });
        const zoomDialog = $('.image-zoom-dialog');
        $('.gallery-zoom', gallery)?.addEventListener('click', () => { $('img', zoomDialog).src = mainImage.src; zoomDialog.showModal(); });
        $('.image-zoom-dialog > button')?.addEventListener('click', () => zoomDialog.close());
        const sizeDialog = $('.size-dialog');
        $('[data-open-size]')?.addEventListener('click', () => sizeDialog.showModal());
        $('.size-dialog > button')?.addEventListener('click', () => sizeDialog.close());
    }

    $$('.card-swatch').forEach((swatch) => swatch.addEventListener('click', (event) => {
        event.preventDefault(); event.stopPropagation();
        const card = swatch.closest('.product-card');
        const image = $('.product-image img', card);
        if (!image || !swatch.dataset.image) return;
        image.style.opacity = '0';
        setTimeout(() => { image.src = swatch.dataset.image; image.style.opacity = '1'; }, 150);
        $$('.card-swatch', card).forEach((item) => item.classList.toggle('active', item === swatch));
    }));

    const catalogGrid = $('[data-catalog-grid]');
    if (catalogGrid) {
        catalogGrid.dataset.gridView = '3';
        const cards = $$('.product-card', catalogGrid);
        const applyCatalogFilters = () => {
            const active = $$('[data-filter-value]:checked').map((input) => input.dataset.filterValue);
            cards.forEach((card) => {
                const typeFilters = active.filter((value) => ['jackets','shirts','shoes','accessories'].includes(value));
                const stockFilters = active.filter((value) => ['in-stock','out-of-stock'].includes(value));
                const visible = (!typeFilters.length || typeFilters.includes(card.dataset.type)) && (!stockFilters.length || stockFilters.includes(card.dataset.stock));
                card.hidden = !visible;
            });
            $('[data-product-count]').textContent = cards.filter((card) => !card.hidden).length;
        };
        $$('[data-filter-value]').forEach((input) => input.addEventListener('change', applyCatalogFilters));
        $('[data-sort-products]')?.addEventListener('change', (event) => {
            const direction = event.target.value === 'low' ? 1 : event.target.value === 'high' ? -1 : 0;
            const sorted = [...cards].sort((a,b) => direction ? (Number(a.dataset.price)-Number(b.dataset.price))*direction : 0);
            sorted.forEach((card) => catalogGrid.append(card));
        });
        $$('[data-grid-columns]').forEach((button) => button.addEventListener('click', () => {
            catalogGrid.dataset.gridView = button.dataset.gridColumns;
            $$('[data-grid-columns]').forEach((option) => option.classList.toggle('active', option === button));
        }));
        const filters = $('#collection-filters');
        $('.filter-toggle')?.addEventListener('click', () => filters.classList.add('mobile-open'));
        $('.filter-close')?.addEventListener('click', () => filters.classList.remove('mobile-open'));
        $('.filter-apply')?.addEventListener('click', () => { applyCatalogFilters(); filters.classList.remove('mobile-open'); });
    }

    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                revealObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.08, rootMargin: '0px 0px -40px' });
    $$('.reveal').forEach((element) => revealObserver.observe(element));
});
