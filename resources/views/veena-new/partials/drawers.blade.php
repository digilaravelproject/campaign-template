@php
    $allProducts = \App\Support\VeenaNewCatalog::products();
    $upsells = array_slice(array_values($allProducts), 0, 4);
    $popProds = array_slice(array_values($allProducts), 0, 5);
    $popCats = [
        'accessories' => \App\Support\VeenaNewCatalog::collection('accessories'),
        'women-bags' => \App\Support\VeenaNewCatalog::collection('women-bags'),
        'best-selling' => \App\Support\VeenaNewCatalog::collection('best-selling'),
        't-shirt' => \App\Support\VeenaNewCatalog::collection('t-shirt'),
        'womens-shirt' => \App\Support\VeenaNewCatalog::collection('womens-shirt'),
        'mens-jacket' => \App\Support\VeenaNewCatalog::collection('mens-jacket'),
        'shoes' => \App\Support\VeenaNewCatalog::collection('shoes'),
    ];
    $blogPosts = array_slice(array_values(\App\Support\VeenaNewCatalog::articles()), 0, 5);
@endphp

<div id="vnDrawerBackdrop" class="vn-drawer-backdrop"></div>

{{-- Predictive Search Overlay --}}
<div id="vnSearchOverlay" class="vn-search-overlay" role="dialog" aria-label="Search store">
    <div class="page-width">
        <form action="{{ route('veena-new.search') }}" method="GET" class="vn-search-bar-row">
            <div class="vn-search-input-wrap">
                <input id="vnSearchInput" type="search" name="q" class="vn-search-input" placeholder="Search For Products..." autocomplete="off">
                <button type="button" id="vnSearchClear" class="vn-search-clear" aria-label="Clear search">&times;</button>
            </div>
            <button type="submit" class="vn-search-submit" aria-label="Search">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><line x1="20" y1="20" x2="16" y2="16"/></svg>
            </button>
            <button type="button" id="vnSearchClose" class="vn-search-close" aria-label="Close search">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </form>

        <div class="vn-search-panel">
            <div class="vn-search-tags">
                <span class="vn-search-tags__label">Most Searches</span>
                <a href="{{ route('veena-new.search', ['q' => 'Women']) }}" class="vn-search-tag" data-query="Women">Women</a>
                <a href="{{ route('veena-new.search', ['q' => 'Men']) }}" class="vn-search-tag" data-query="Men">Men</a>
                <a href="{{ route('veena-new.search', ['q' => 'Accessories']) }}" class="vn-search-tag" data-query="Accessories">Accessories</a>
                <a href="{{ route('veena-new.search', ['q' => 'Jacket']) }}" class="vn-search-tag" data-query="Jacket">Jacket</a>
                <a href="{{ route('veena-new.search', ['q' => 'T-Shirt']) }}" class="vn-search-tag" data-query="T-Shirt">T-Shirt</a>
            </div>

            <div class="vn-search-cols">
                <div class="vn-search-col">
                    <div class="vn-search-col__head">
                        <h3>Most Popular Products</h3>
                        <a href="{{ route('veena-new.collection', 'best-selling') }}">See All Products</a>
                    </div>
                    <div id="vnSearchProducts">
                        @foreach ($popProds as $p)
                            <a class="vn-search-prod-row" href="{{ route('veena-new.product', $p['slug']) }}">
                                <div class="vn-search-prod-row__img">
                                    <img src="{{ \App\Support\VeenaNewCatalog::img($p['images'][0] ?? '') }}" alt="{{ $p['title'] }}">
                                    @if ($p['compare_at_price'])
                                        <span class="vn-badge vn-badge--sale" style="top:4px;left:4px;font-size:1rem;padding:1px 6px;">Sale</span>
                                    @endif
                                </div>
                                <div>
                                    <div style="font-size:1.45rem;font-weight:500;">{{ $p['title'] }}</div>
                                    <div style="font-size:1.35rem;">
                                        <span class="vn-price-now">{{ \App\Support\VeenaNewCatalog::formatPrice($p['price']) }}</span>
                                        @if ($p['compare_at_price'])
                                            <span class="vn-price-compare">{{ \App\Support\VeenaNewCatalog::formatPrice($p['compare_at_price']) }}</span>
                                        @endif
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="vn-search-col">
                    <div class="vn-search-col__head">
                        <h3>Most Popular Categories</h3>
                        <a href="{{ route('veena-new.collections') }}">See All Categories</a>
                    </div>
                    <div id="vnSearchCategories" class="vn-search-cat-grid">
                        @foreach ($popCats as $slug => $cat)
                            @if ($cat)
                                <a class="vn-search-cat-card" href="{{ route('veena-new.collection', $slug) }}">
                                    <div class="vn-search-cat-card__img">
                                        <img src="{{ \App\Support\VeenaNewCatalog::img($cat['image']) }}" alt="{{ $cat['title'] }}">
                                    </div>
                                    <span>{{ $cat['title'] }}</span>
                                </a>
                            @endif
                        @endforeach
                    </div>
                </div>

                <div class="vn-search-col">
                    <div class="vn-search-col__head">
                        <h3>Blog Posts</h3>
                        <a href="{{ route('veena-new.blog') }}">See All Blog Posts</a>
                    </div>
                    <div id="vnSearchArticles">
                        @foreach ($blogPosts as $art)
                            <a class="vn-search-blog-row" href="{{ route('veena-new.article', $art['slug']) }}">
                                <img src="{{ \App\Support\VeenaNewCatalog::img($art['image']) }}" alt="{{ $art['title'] }}">
                                <span>{{ $art['title'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Slide-Over Cart Drawer + "You might like" Sidebar --}}
<div id="vnCartDrawerWrap" class="vn-cart-drawer-wrap" role="dialog" aria-label="Shopping cart">
    <div id="vnCartUpsell" class="vn-cart-upsell">
        <div class="vn-cart-upsell__head">
            <h3>You might like</h3>
            <button type="button" id="vnUpsellClose" style="background:none;border:0;font-size:2rem;" aria-label="Hide recommendations">&times;</button>
        </div>
        @foreach ($upsells as $up)
            <div class="vn-cart-upsell__card">
                <a href="{{ route('veena-new.product', $up['slug']) }}">
                    <img src="{{ \App\Support\VeenaNewCatalog::img($up['images'][0] ?? '') }}" alt="{{ $up['title'] }}">
                </a>
                <a href="{{ route('veena-new.product', $up['slug']) }}" style="display:block;font-size:1.4rem;font-weight:500;margin-bottom:0.3rem;">{{ $up['title'] }}</a>
                <div style="font-size:1.35rem;margin-bottom:0.8rem;">
                    <span class="vn-price-now">{{ \App\Support\VeenaNewCatalog::formatPrice($up['price']) }}</span>
                    @if ($up['compare_at_price'])
                        <span class="vn-price-compare">{{ \App\Support\VeenaNewCatalog::formatPrice($up['compare_at_price']) }}</span>
                    @endif
                </div>
                @if ($up['in_stock'])
                    <button type="button" class="vn-btn vn-btn--red vn-btn--sm vn-btn--full" data-add-to-cart="{{ $up['slug'] }}">
                        <span>Add To Cart</span>
                        <span class="vn-btn__spinner" aria-hidden="true">
                            <svg class="vn-spinner" viewBox="0 0 66 66" xmlns="http://www.w3.org/2000/svg"><circle class="vn-spinner__path" fill="none" stroke-width="6" cx="33" cy="33" r="30"></circle></svg>
                        </span>
                    </button>
                @else
                    <button type="button" class="vn-btn vn-btn--red vn-btn--sm vn-btn--full is-disabled" disabled>Sold Out</button>
                @endif
            </div>
        @endforeach
    </div>

    <div class="vn-cart-drawer">
        <div class="vn-cart-drawer__top">
            <div class="vn-cart-drawer__head">
                <h2>Shopping cart (<span id="vnCartDrawerCount">0</span>)</h2>
                <button type="button" id="vnCartClose" class="vn-cart-drawer__close" aria-label="Close cart">&times;</button>
            </div>
            <div id="vnShippingMsg" class="vn-shipping-msg">Spent more <strong>Rs. 20,000.00</strong> extra for free shipping!</div>
            <div class="vn-shipping-track">
                <div id="vnShippingFill" class="vn-shipping-fill" style="width:0%;"></div>
            </div>
        </div>

        <div class="vn-cart-drawer__body">
            <div class="vn-cart-urgency">
                <div><strong data-cd-days>8</strong><span>Days</span></div>
                <div><strong data-cd-hours>7</strong><span>Hours</span></div>
                <div><strong data-cd-mins>36</strong><span>Mins</span></div>
                <div><strong data-cd-secs>11</strong><span>Sec</span></div>
            </div>

            <div id="vnCartEmpty" style="text-align:center;padding:4rem 1rem;">
                <h3 style="font-size:2.2rem;margin-bottom:1.2rem;">Your cart is empty</h3>
                <a href="{{ route('veena-new.collection', 'all') }}" class="vn-btn vn-btn--primary" style="margin-bottom:2rem;">Continue shopping</a>
                <p style="font-size:1.4rem;color:#555;">Have an account? <a href="{{ route('veena-new.login') }}" style="text-decoration:underline;color:var(--vn-red);">Log in</a> to checkout faster.</p>
            </div>

            <div id="vnCartItems"></div>
        </div>

        <div id="vnCartFoot" class="vn-cart-drawer__foot" style="display:none;">
            <details style="margin-bottom:1.2rem;">
                <summary style="cursor:pointer;font-size:1.4rem;padding:0.4rem 0;">Order special instructions</summary>
                <textarea id="vnCartNote" class="vn-textarea" style="min-height:70px;margin-top:0.8rem;margin-bottom:0;" placeholder="Add delivery instructions or gift note..."></textarea>
            </details>

            <div class="vn-cart-subtotal">
                <span>Subtotal</span>
                <span id="vnCartSubtotal">Rs. 0.00</span>
            </div>

            <div class="vn-cart-cta-row">
                <a href="{{ route('veena-new.cart') }}" class="vn-btn vn-btn--red">View Cart</a>
                <a href="{{ route('veena-new.checkout') }}" class="vn-btn vn-btn--red">Checkout</a>
            </div>

            <div class="vn-footer__payments" style="justify-content:center;">
                <span class="vn-pay-pill" style="border:1px solid #ddd;">VISA</span>
                <span class="vn-pay-pill" style="border:1px solid #ddd;">MC</span>
                <span class="vn-pay-pill" style="border:1px solid #ddd;">AMEX</span>
                <span class="vn-pay-pill" style="border:1px solid #ddd;">PayPal</span>
                <span class="vn-pay-pill" style="border:1px solid #ddd;">Diners</span>
                <span class="vn-pay-pill" style="border:1px solid #ddd;">Discover</span>
            </div>
        </div>
    </div>
</div>

{{-- Quick Look Modal --}}
<div id="vnQuickLookModal" class="vn-modal" role="dialog" aria-label="Product Quick Look">
    <div class="vn-modal__dialog">
        <button type="button" id="vnQuickLookClose" class="vn-modal__close" aria-label="Close modal">&times;</button>
        <div id="vnQuickLookBody"></div>
    </div>
</div>

{{-- Size Guide Modal --}}
<div id="vnSizeGuideModal" class="vn-modal" role="dialog" aria-label="Size Guide">
    <div class="vn-modal__dialog" style="max-width:640px;">
        <button type="button" id="vnSizeGuideClose" class="vn-modal__close" aria-label="Close size guide">&times;</button>
        <h2 style="font-size:2.6rem;margin-bottom:1.6rem;">Size Chart</h2>
        <table style="width:100%;border-collapse:collapse;font-size:1.45rem;">
            <thead>
                <tr style="background:#f2f2f2;text-align:left;">
                    <th style="padding:1rem;">Size</th>
                    <th style="padding:1rem;">Bust (inches)</th>
                    <th style="padding:1rem;">Waist (inches)</th>
                    <th style="padding:1rem;">Hip (inches)</th>
                    <th style="padding:1rem;">Length (inches)</th>
                </tr>
            </thead>
            <tbody>
                <tr style="border-bottom:1px solid #eee;"><td style="padding:0.9rem;">Small (S)</td><td style="padding:0.9rem;">34 - 35</td><td style="padding:0.9rem;">26 - 27</td><td style="padding:0.9rem;">36 - 37</td><td style="padding:0.9rem;">25</td></tr>
                <tr style="border-bottom:1px solid #eee;"><td style="padding:0.9rem;">Medium (M)</td><td style="padding:0.9rem;">36 - 37</td><td style="padding:0.9rem;">28 - 29</td><td style="padding:0.9rem;">38 - 39</td><td style="padding:0.9rem;">26</td></tr>
                <tr style="border-bottom:1px solid #eee;"><td style="padding:0.9rem;">Large (L)</td><td style="padding:0.9rem;">38 - 39</td><td style="padding:0.9rem;">30 - 31</td><td style="padding:0.9rem;">40 - 41</td><td style="padding:0.9rem;">27</td></tr>
                <tr style="border-bottom:1px solid #eee;"><td style="padding:0.9rem;">X-Large (XL)</td><td style="padding:0.9rem;">40 - 41</td><td style="padding:0.9rem;">32 - 33</td><td style="padding:0.9rem;">42 - 43</td><td style="padding:0.9rem;">28</td></tr>
                <tr><td style="padding:0.9rem;">XX-Large (XXL)</td><td style="padding:0.9rem;">42 - 43</td><td style="padding:0.9rem;">34 - 35</td><td style="padding:0.9rem;">44 - 45</td><td style="padding:0.9rem;">29</td></tr>
            </tbody>
        </table>
    </div>
</div>

{{-- Gallery Zoom Lightbox Modal --}}
<div id="vnLightboxModal" class="vn-modal" role="dialog" aria-label="Image Zoom">
    <div class="vn-modal__dialog" style="max-width:780px;padding:1.2rem;text-align:center;">
        <button type="button" id="vnLightboxClose" class="vn-modal__close" aria-label="Close zoom">&times;</button>
        <img id="vnLightboxImg" src="" alt="Zoomed product image" style="max-height:80vh;margin:0 auto;border-radius:8px;">
    </div>
</div>

{{-- Scroll-To-Top Floating Button --}}
<button type="button" id="vnScrollTop" class="vn-scroll-top" aria-label="Scroll to top">
    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><polyline points="17 11 12 6 7 11"/><polyline points="17 18 12 13 7 18"/></svg>
</button>
