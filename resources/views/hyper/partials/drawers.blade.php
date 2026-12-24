@php
    $catalogJson = json_encode(\App\Support\HyperCatalog::products(), JSON_UNESCAPED_SLASHES);
    $lookbooksJson = json_encode(\App\Support\HyperCatalog::lookbooks(), JSON_UNESCAPED_SLASHES);
    $upsells = array_slice(\App\Support\HyperCatalog::products(), 0, 4, true);
@endphp

<!-- Backdrop Overlay -->
<div class="h-overlay" data-overlay></div>

<!-- Floating Right Special Offers Tab -->
<button type="button" class="h-offers-tab" data-open-drawer="offers-drawer" aria-label="4 Special Offers For You">
    <span class="h-offers-tab__count">4</span>
    <span>Special Offers For You</span>
</button>

<!-- Special Offers Drawer -->
<aside class="h-drawer" id="offers-drawer" aria-hidden="true" aria-label="Special Offers">
    <div class="h-drawer__topbar">🎁 Unlock Studio Savings &amp; Free Express Shipping</div>
    <div class="h-drawer__head">
        <h2>Special Offers (4)</h2>
        <button type="button" class="h-icon-close" data-close-all aria-label="Close offers">×</button>
    </div>
    <div class="h-drawer__body" style="display:grid;gap:1.6rem;align-content:start">
        @foreach([
            ['FLASH30', '30% OFF Flash Sale', 'Save 30% on Turn Chairs, tables, and studio essentials.', '#f4f691'],
            ['WELCOME10', '10% OFF First Order', 'New to Hyper Garace? Take 10% off any collection.', '#dbe1ff'],
            ['SOFA15', '15% OFF Living Seating', 'Applies to Ray Sofa, Loop Sofa, and Plush Long Bench.', '#e0efe4'],
            ['FREESHIP', 'Free Express Shipping', 'Automatic on all orders over $500 across the US.', '#f5e2e2'],
        ] as [$code, $title, $desc, $bg])
            <div style="background:{{ $bg }};padding:2rem;border-radius:1rem;display:grid;gap:0.8rem">
                <span style="font-size:1.2rem;font-weight:700;text-transform:uppercase;letter-spacing:0.06em">Code: {{ $code }}</span>
                <strong style="font-size:1.8rem">{{ $title }}</strong>
                <p style="font-size:1.4rem;color:#333">{{ $desc }}</p>
                <div>
                    <button type="button" class="h-btn h-btn--dark h-btn--sm" data-copy-code="{{ $code }}">Copy &amp; Apply {{ $code }}</button>
                </div>
            </div>
        @endforeach
    </div>
</aside>

<!-- Cart Drawer -->
<aside class="h-drawer" id="cart-drawer" aria-hidden="true" aria-label="Shopping Cart">
    <div class="h-drawer__topbar">✌🏼 Free Express Shipping on orders $500!</div>
    <div class="h-drawer__head">
        <h2>Your cart (<span data-cart-count>0</span>)</h2>
        <button type="button" class="h-icon-close" data-close-all aria-label="Close cart">×</button>
    </div>

    <div class="h-shipping-meter">
        <p data-shipping-text>Add $500.00 more for free express shipping.</p>
        <div class="h-shipping-meter__track">
            <div class="h-shipping-meter__bar" data-shipping-bar></div>
        </div>
    </div>

    <div class="h-drawer__body">
        <div data-cart-items></div>

        <div style="margin-top:2.8rem;padding-top:2rem;border-top:1px solid var(--color-border-subtle)">
            <h3 style="font-size:1.6rem;font-weight:700;margin-bottom:1.4rem">Pair Well With</h3>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.2rem;padding-bottom:1.2rem">
                @foreach(array_slice($upsells, 0, 2, true) as $up)
                    <div style="border:1px solid var(--color-border-subtle);border-radius:1rem;padding:1rem;display:grid;gap:0.8rem">
                        <a href="{{ route('hyper.product', $up['slug']) }}" style="display:block;aspect-ratio:1/1;border-radius:0.6rem;overflow:hidden;background:#f7f7f7">
                            <img src="{{ \App\Support\HyperCatalog::asset($up['images'][0]) }}" alt="{{ $up['title'] }}" style="width:100%;height:100%;object-fit:cover">
                        </a>
                        <a href="{{ route('hyper.product', $up['slug']) }}" style="font-size:1.35rem;font-weight:600">{{ $up['title'] }}</a>
                        <strong style="font-size:1.35rem" data-money="{{ $up['price'] }}">${{ number_format($up['price'], 2) }}</strong>
                        <button type="button" class="h-btn h-btn--dark h-btn--sm"
                            data-quick-add
                            data-slug="{{ $up['slug'] }}"
                            data-title="{{ $up['title'] }}"
                            data-price="{{ $up['price'] }}"
                            data-image="{{ \App\Support\HyperCatalog::asset($up['images'][0]) }}"
                            data-variant="{{ $up['colors'][0]['name'] ?? 'Default' }}">Add</button>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="h-drawer__foot">
        <label style="display:flex;align-items:center;gap:0.8rem;font-size:1.35rem;cursor:pointer">
            <input type="checkbox" data-gift-wrap>
            <span>For $1.00, please wrap the products in this order.</span>
        </label>

        <div class="h-drawer-tools">
            <button type="button" class="h-tool-pill" data-cart-tool="note">Order Note ›</button>
            <button type="button" class="h-tool-pill" data-cart-tool="shipping">Estimate Shipping ›</button>
            <button type="button" class="h-tool-pill" data-cart-tool="coupon">Coupon ›</button>
        </div>

        <div data-cart-tool-panel="note" hidden style="margin-bottom:1.2rem">
            <textarea rows="2" placeholder="Add delivery instructions or gift message..." data-order-note style="width:100%;padding:1rem 1.4rem;border-radius:1rem;border:1px solid var(--color-border)"></textarea>
        </div>
        <div data-cart-tool-panel="shipping" hidden style="margin-bottom:1.2rem;background:var(--color-bg-card);padding:1.2rem;border-radius:1rem;font-size:1.3rem">
            <strong>Estimated Delivery:</strong> 2–4 business days via Express Studio Freight (Free over $500, otherwise $25 flat rate).
        </div>
        <div data-cart-tool-panel="coupon" hidden style="margin-bottom:1.2rem;display:none;gap:0.8rem">
            <input type="text" placeholder="Enter code (e.g. FLASH30)" data-coupon-input style="flex:1;height:4rem;padding:0 1.4rem;border-radius:10rem;border:1px solid var(--color-border)">
            <button type="button" class="h-btn h-btn--dark h-btn--sm" data-apply-coupon>Apply</button>
        </div>

        <div class="h-cart-totals">
            <span>Estimated total</span>
            <span data-cart-subtotal>$0.00 USD</span>
        </div>
        <p style="font-size:1.25rem;color:var(--color-subtext)">Taxes and shipping calculated at checkout</p>

        <div class="h-cart-actions">
            <a class="h-btn h-btn--secondary" href="{{ route('hyper.cart') }}">View Cart</a>
            <a class="h-btn h-btn--dark" href="{{ route('hyper.checkout') }}">Check Out</a>
        </div>
    </div>
</aside>

<!-- Mobile Navigation Drawer -->
<aside class="h-drawer h-drawer--left" id="mobile-menu" aria-hidden="true" aria-label="Mobile menu">
    <div class="h-drawer__head">
        <span class="h-logo">HYPER</span>
        <button type="button" class="h-icon-close" data-close-all aria-label="Close mobile menu">×</button>
    </div>
    <div class="h-drawer__body" style="display:grid;gap:0.8rem;align-content:start">
        <a href="{{ route('hyper.collection', 'all') }}" style="padding:1.2rem 0;border-bottom:1px solid var(--color-border-subtle);font-weight:700">Shop By Categories</a>
        <a href="{{ route('hyper.collection', 'living-room') }}" style="padding:1.2rem 0;border-bottom:1px solid var(--color-border-subtle);font-weight:700">Shop By Room</a>
        <a href="{{ route('hyper.collection', 'tables') }}" style="padding:1.2rem 0;border-bottom:1px solid var(--color-border-subtle);font-weight:700">Tables &amp; Desks</a>
        <a href="{{ route('hyper.collection', 'chairs') }}" style="padding:1.2rem 0;border-bottom:1px solid var(--color-border-subtle);font-weight:700">Chairs &amp; Stools</a>
        <a href="{{ route('hyper.collection', 'sale-items-v2') }}" style="padding:1.2rem 0;border-bottom:1px solid var(--color-border-subtle);font-weight:700;color:var(--color-primary)">✦ On Sale</a>
        <a href="{{ route('hyper.collections') }}" style="padding:1.2rem 0;border-bottom:1px solid var(--color-border-subtle);font-weight:600">All Collections</a>
        <a href="{{ route('hyper.about') }}" style="padding:1.2rem 0;border-bottom:1px solid var(--color-border-subtle);font-weight:600">About Us</a>
        <a href="{{ route('hyper.blog') }}" style="padding:1.2rem 0;border-bottom:1px solid var(--color-border-subtle);font-weight:600">Blog</a>
        <a href="{{ route('hyper.faqs') }}" style="padding:1.2rem 0;border-bottom:1px solid var(--color-border-subtle);font-weight:600">FAQs</a>
        <a href="{{ route('hyper.stores') }}" style="padding:1.2rem 0;border-bottom:1px solid var(--color-border-subtle);font-weight:600">Find A Store</a>
        <a href="{{ route('hyper.contact') }}" style="padding:1.2rem 0;border-bottom:1px solid var(--color-border-subtle);font-weight:600">Contact</a>
        <a href="{{ route('hyper.wishlist') }}" style="padding:1.2rem 0;border-bottom:1px solid var(--color-border-subtle);font-weight:600">Wishlist</a>
        <div style="padding-top:1.4rem;display:grid;gap:1rem">
            <a class="h-btn h-btn--dark" href="{{ auth()->check() ? route('hyper.account') : route('hyper.login') }}">
                {{ auth()->check() ? 'Dashboard' : 'Sign in / Register' }}
            </a>
        </div>
    </div>
</aside>

<!-- Quick View Modal -->
<div class="h-modal" id="quick-view-modal" aria-hidden="true" role="dialog" aria-label="Quick view product">
    <button type="button" class="h-icon-close h-modal__close" data-close-all aria-label="Close quick view">×</button>
    <div data-quick-view-body style="padding:3.2rem"></div>
</div>

<!-- Lookbook Modal -->
<div class="h-modal" id="lookbook-modal" aria-hidden="true" role="dialog" aria-label="Shop the look">
    <button type="button" class="h-icon-close h-modal__close" data-close-all aria-label="Close lookbook">×</button>
    <div data-lookbook-body style="padding:3.2rem"></div>
</div>

<!-- Newsletter 10% OFF Popup Modal -->
<div class="h-modal" id="newsletter-modal" aria-hidden="true" role="dialog" aria-label="Newsletter discount offer">
    <button type="button" class="h-icon-close h-modal__close" data-dismiss-newsletter aria-label="Close newsletter popup">×</button>
    <div class="h-newsletter-modal">
        <img class="h-newsletter-modal__img" src="{{ \App\Support\HyperCatalog::asset('popup-red-table.webp') }}" alt="Minimalist red side table and lamp">
        <div class="h-newsletter-modal__body">
            <h2>Sign up to get 10% OFF your first order</h2>
            <p>Scandinavian lighting, seating, and studio pieces—delivered with early access.</p>
            <form data-newsletter-form style="display:grid;gap:1.2rem">
                <input type="email" required placeholder="Enter your email" aria-label="Email address">
                <button type="submit" class="h-btn h-btn--dark" style="width:100%">Get 10% OFF</button>
            </form>
            <div class="h-social-circles" style="justify-content:center;margin-top:0.8rem">
                <span class="h-social-circle">f</span>
                <span class="h-social-circle">𝕏</span>
                <span class="h-social-circle">◎</span>
                <span class="h-social-circle">♪</span>
                <span class="h-social-circle">▶</span>
            </div>
        </div>
    </div>
</div>

<!-- Toast -->
<div class="h-toast" data-toast role="status" aria-live="polite"></div>

<script>
    window.HYPER_CATALOG = {!! $catalogJson !!};
    window.HYPER_LOOKBOOKS = {!! $lookbooksJson !!};
</script>
