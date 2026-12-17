@php
    $a = fn (string $file) => \App\Support\VeenaCatalog::asset($file);
    $allProducts = array_values(\App\Support\VeenaCatalog::products());
    $popular = array_slice($allProducts, 0, 4);
    $articles = array_slice(array_values(\App\Support\VeenaCatalog::articles()), 0, 3);
@endphp

<div class="veena-backdrop" id="veena-backdrop"></div>

{{-- Mobile Navigation Drawer with Nested Subpanels --}}
<aside class="veena-drawer veena-drawer--left" id="mobile-drawer" aria-label="Mobile menu" aria-hidden="true">
    <div class="veena-drawer__header">
        <span class="veena-drawer__title">Menu</span>
        <button type="button" class="veena-drawer__close" data-close-drawer aria-label="Close menu">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
    </div>

    <div class="veena-mobile-panels">
        <div class="veena-mobile-panel is-active" data-mobile-panel="root">
            <ul class="veena-mobile-menu">
                <li><a href="{{ route('veena.home') }}" class="veena-mobile-menu__link">Home</a></li>
                <li>
                    <button type="button" class="veena-mobile-menu__trigger" data-mobile-sub="shop">
                        <span>Shop</span>
                        <svg width="14" height="14" viewBox="0 0 12 12" fill="none"><path d="M4.5 2.5L8 6l-3.5 3.5" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
                    </button>
                </li>
                <li>
                    <button type="button" class="veena-mobile-menu__trigger" data-mobile-sub="latest">
                        <span>Latest Styles</span>
                        <svg width="14" height="14" viewBox="0 0 12 12" fill="none"><path d="M4.5 2.5L8 6l-3.5 3.5" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
                    </button>
                </li>
                <li>
                    <button type="button" class="veena-mobile-menu__trigger" data-mobile-sub="trends">
                        <span>Trends</span>
                        <svg width="14" height="14" viewBox="0 0 12 12" fill="none"><path d="M4.5 2.5L8 6l-3.5 3.5" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
                    </button>
                </li>
                <li><a href="{{ route('veena.feature') }}" class="veena-mobile-menu__link">Theme Feature</a></li>
                <li>
                    <button type="button" class="veena-mobile-menu__trigger" data-mobile-sub="more">
                        <span>More</span>
                        <svg width="14" height="14" viewBox="0 0 12 12" fill="none"><path d="M4.5 2.5L8 6l-3.5 3.5" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
                    </button>
                </li>
            </ul>
        </div>

        <div class="veena-mobile-panel" data-mobile-panel="shop">
            <button type="button" class="veena-mobile-back" data-mobile-back>
                <svg width="14" height="14" viewBox="0 0 12 12" fill="none"><path d="M7.5 9.5L4 6l3.5-3.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                <span>Shop</span>
            </button>
            <ul class="veena-mobile-menu">
                <li><a href="{{ route('veena.collection', 'all') }}" class="veena-mobile-menu__link">All Products</a></li>
                <li><a href="{{ route('veena.collection', 'men') }}" class="veena-mobile-menu__link">Men's Clothing</a></li>
                <li><a href="{{ route('veena.collection', 'women') }}" class="veena-mobile-menu__link">Women's Clothing</a></li>
                <li><a href="{{ route('veena.collection', 'best-selling') }}" class="veena-mobile-menu__link">Best Selling</a></li>
                <li><a href="{{ route('veena.collection', 'jackets') }}" class="veena-mobile-menu__link">Jackets &amp; Coats</a></li>
                <li><a href="{{ route('veena.collection', 't-shirts') }}" class="veena-mobile-menu__link">T-Shirts</a></li>
                <li><a href="{{ route('veena.collection', 'accessories') }}" class="veena-mobile-menu__link">Summer Hats</a></li>
                <li><a href="{{ route('veena.collection', 'bags') }}" class="veena-mobile-menu__link">Leather Bags</a></li>
                <li><a href="{{ route('veena.collection', 'shoes') }}" class="veena-mobile-menu__link">Formal Shoes</a></li>
            </ul>
        </div>

        <div class="veena-mobile-panel" data-mobile-panel="latest">
            <button type="button" class="veena-mobile-back" data-mobile-back>
                <svg width="14" height="14" viewBox="0 0 12 12" fill="none"><path d="M7.5 9.5L4 6l3.5-3.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                <span>Latest Styles</span>
            </button>
            <ul class="veena-mobile-menu">
                <li><a href="{{ route('veena.collection', 'latest-styles') }}" class="veena-mobile-menu__link">New Arrivals</a></li>
                <li><a href="{{ route('veena.collection', 'jackets') }}" class="veena-mobile-menu__link">Casual Jackets</a></li>
                <li><a href="{{ route('veena.collection', 't-shirts') }}" class="veena-mobile-menu__link">Everyday Tees</a></li>
                <li><a href="{{ route('veena.collections') }}" class="veena-mobile-menu__link">Browse All Collections</a></li>
            </ul>
        </div>

        <div class="veena-mobile-panel" data-mobile-panel="trends">
            <button type="button" class="veena-mobile-back" data-mobile-back>
                <svg width="14" height="14" viewBox="0 0 12 12" fill="none"><path d="M7.5 9.5L4 6l3.5-3.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                <span>Trends</span>
            </button>
            <ul class="veena-mobile-menu">
                <li><a href="{{ route('veena.collection', 'trends') }}" class="veena-mobile-menu__link">2026 Trends Edit</a></li>
                <li><a href="{{ route('veena.collection', 'best-selling') }}" class="veena-mobile-menu__link">Best Sellers</a></li>
            </ul>
            <div class="veena-mobile-cards">
                <a href="{{ route('veena.collection', 'best-selling') }}" class="veena-mobile-promo">
                    <img src="{{ $a('e293eb4df399a6c2.webp') }}" alt="Best Sellers">
                    <span>Best Sellers</span>
                </a>
                <a href="{{ route('veena.collection', 'latest-styles') }}" class="veena-mobile-promo">
                    <img src="{{ $a('9e958a3b6fd0c3b7.webp') }}" alt="Featured Style">
                    <span>Featured Style</span>
                </a>
            </div>
        </div>

        <div class="veena-mobile-panel" data-mobile-panel="more">
            <button type="button" class="veena-mobile-back" data-mobile-back>
                <svg width="14" height="14" viewBox="0 0 12 12" fill="none"><path d="M7.5 9.5L4 6l3.5-3.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                <span>More</span>
            </button>
            <ul class="veena-mobile-menu">
                <li><a href="{{ route('veena.about') }}" class="veena-mobile-menu__link">About Us</a></li>
                <li><a href="{{ route('veena.faqs') }}" class="veena-mobile-menu__link">FAQs</a></li>
                <li><a href="{{ route('veena.contact') }}" class="veena-mobile-menu__link">Contact Us</a></li>
                <li><a href="{{ route('veena.blog') }}" class="veena-mobile-menu__link">Style Journal</a></li>
            </ul>
        </div>
    </div>

    <div class="veena-mobile-footer">
        <div class="veena-mobile-footer__links">
            <a href="{{ route('veena.about') }}">About Us</a>
            <a href="{{ route('veena.faqs') }}">FAQs</a>
            <a href="{{ route('veena.contact') }}">Contact</a>
        </div>
        <div class="veena-mobile-footer__locale">
            <span class="veena-locale-pill">English</span>
            <span class="veena-locale-pill">India ( &#8377; )</span>
        </div>
    </div>
</aside>

{{-- Predictive Search Drawer --}}
<aside class="veena-drawer veena-drawer--top" id="search-drawer" aria-label="Search store" aria-hidden="true">
    <div class="page-width veena-search-drawer__inner">
        <div class="veena-search-bar">
            <form action="{{ route('veena.search') }}" method="GET" class="veena-search-form" id="veena-search-form">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7.5"/><line x1="20" y1="20" x2="16.4" y2="16.4"/></svg>
                <input type="search" name="q" id="veena-search-input" placeholder="Search hoodies, jackets, leather bags, shoes..." autocomplete="off">
                <button type="submit" class="veena-btn veena-btn--dark veena-search-submit">Search</button>
            </form>
            <button type="button" class="veena-drawer__close" data-close-drawer aria-label="Close search">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>

        <div class="veena-search-results-grid" id="veena-search-results">
            <div class="veena-search-col veena-search-col--main">
                <div class="veena-search-col__head">
                    <h3 id="veena-search-heading">Popular Products</h3>
                    <a href="{{ route('veena.search') }}" id="veena-search-view-all" class="veena-link-underline">View all</a>
                </div>
                <div class="veena-search-products" id="veena-search-product-list">
                    @foreach ($popular as $item)
                        <a href="{{ route('veena.product', $item['slug']) }}" class="veena-search-item">
                            <img src="{{ $a($item['images'][0]) }}" alt="{{ $item['title'] }}">
                            <div>
                                <div class="veena-search-item__title">{{ $item['title'] }}</div>
                                <div class="veena-search-item__price">
                                    Rs. {{ number_format($item['price'], 2) }}
                                    @if (!empty($item['compare']) && $item['compare'] > $item['price'])
                                        <del>Rs. {{ number_format($item['compare'], 2) }}</del>
                                    @endif
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="veena-search-col">
                <h3>Style Journal</h3>
                <div class="veena-search-blogs">
                    @foreach ($articles as $art)
                        <a href="{{ route('veena.article', $art['slug']) }}" class="veena-search-blog">
                            <img src="{{ $a($art['image']) }}" alt="{{ $art['title'] }}">
                            <span>{{ $art['title'] }}</span>
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="veena-search-col">
                <h3>Popular Categories</h3>
                <div class="veena-search-tags">
                    <a href="{{ route('veena.collection', 'jackets') }}" class="veena-pill-tag">Casual Jackets</a>
                    <a href="{{ route('veena.collection', 'accessories') }}" class="veena-pill-tag">Summer Hats</a>
                    <a href="{{ route('veena.collection', 'bags') }}" class="veena-pill-tag">Leather Bags</a>
                    <a href="{{ route('veena.collection', 'shoes') }}" class="veena-pill-tag">Formal Shoes</a>
                    <a href="{{ route('veena.collection', 'men') }}" class="veena-pill-tag">Men's Clothing</a>
                    <a href="{{ route('veena.collection', 'women') }}" class="veena-pill-tag">Women's Clothing</a>
                    <a href="{{ route('veena.collection', 't-shirts') }}" class="veena-pill-tag">T-Shirts</a>
                </div>
            </div>
        </div>
    </div>
</aside>

{{-- Slide-out Shopping Cart Drawer --}}
<aside class="veena-drawer veena-drawer--right" id="cart-drawer" aria-label="Shopping bag" aria-hidden="true">
    <div class="veena-drawer__header">
        <span class="veena-drawer__title">Your bag (<span id="drawer-cart-count">0</span>)</span>
        <button type="button" class="veena-drawer__close" data-close-drawer aria-label="Close bag">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
    </div>

    <div class="veena-shipping-bar">
        <p class="veena-shipping-bar__text" id="shipping-bar-text">Add Rs. 2,999.00 more for Free Express Shipping</p>
        <div class="veena-shipping-bar__track">
            <div class="veena-shipping-bar__fill" id="shipping-bar-fill" style="width: 0%"></div>
        </div>
    </div>

    <div class="veena-cart-drawer__body" id="cart-drawer-body">
        <div class="veena-cart-empty" id="cart-empty-state">
            <div class="veena-cart-empty__top">
                <p class="veena-cart-empty__title">Your bag is currently empty.</p>
                <a href="{{ route('veena.collection', 'all') }}" class="veena-btn veena-btn--dark veena-btn--full">Continue shopping</a>
            </div>
            <div class="veena-cart-empty__promo">
                <img src="{{ $a('554a9c56a7ce4b2e.webp') }}" alt="Signature Season Edit" loading="lazy">
                <div class="veena-cart-empty__promo-copy">
                    <span class="veena-cart-empty__eyebrow">New Arrivals</span>
                    <h4>Discover the Signature Style Edit</h4>
                    <a href="{{ route('veena.collection', 'best-selling') }}" class="veena-link-underline">Shop Best Sellers</a>
                </div>
            </div>
        </div>

        <div class="veena-cart-items" id="cart-drawer-items"></div>
    </div>

    <div class="veena-cart-drawer__footer" id="cart-drawer-footer" style="display: none;">
        <details class="veena-cart-note">
            <summary>
                <span>Order special instructions</span>
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none"><path d="M2.5 4.5L6 8l3.5-3.5" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
            </summary>
            <textarea id="veena-order-note" rows="2" placeholder="Add gift message or delivery instructions..."></textarea>
        </details>

        <div class="veena-cart-subtotal">
            <span>Estimated total</span>
            <strong id="cart-subtotal">Rs. 0.00</strong>
        </div>
        <p class="veena-cart-tax-note">Taxes, discounts and shipping calculated at checkout.</p>
        <a href="{{ route('veena.checkout') }}" class="veena-btn veena-btn--dark veena-btn--full">Check out</a>
        <a href="{{ route('veena.cart') }}" class="veena-cart-view-link">View shopping bag</a>
    </div>
</aside>

{{-- Quick Look Modal --}}
<div class="veena-modal" id="quick-look-modal" role="dialog" aria-modal="true" aria-labelledby="ql-title" aria-hidden="true">
    <div class="veena-modal__dialog">
        <button type="button" class="veena-modal__close" data-close-quick-view aria-label="Close quick look">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
        <div class="veena-modal__grid">
            <div class="veena-modal__media">
                <img src="" alt="" id="ql-main-img">
                <div class="veena-modal__thumbs" id="ql-thumbs"></div>
            </div>
            <div class="veena-modal__info">
                <span class="veena-badge veena-badge--sale" id="ql-badge" style="display:none;"></span>
                <h2 class="veena-modal__title" id="ql-title">Product Title</h2>
                <div class="veena-modal__price">
                    <span id="ql-price">Rs. 0.00</span>
                    <del id="ql-compare" style="display:none;"></del>
                </div>
                <p class="veena-modal__desc" id="ql-desc"></p>

                <div class="veena-modal__group" id="ql-color-group">
                    <label>Color: <strong id="ql-color-name"></strong></label>
                    <div class="veena-swatches" id="ql-swatches"></div>
                </div>

                <div class="veena-modal__group" id="ql-size-group">
                    <label>Size: <strong id="ql-size-name">M</strong></label>
                    <div class="veena-size-pills" id="ql-sizes"></div>
                </div>

                <div class="veena-modal__actions">
                    <div class="veena-qty" id="ql-qty">
                        <button type="button" data-ql-qty-dec aria-label="Decrease quantity">&minus;</button>
                        <input type="number" id="ql-qty-val" value="1" min="1" max="10" readonly>
                        <button type="button" data-ql-qty-inc aria-label="Increase quantity">+</button>
                    </div>
                    <button type="button" class="veena-btn veena-btn--dark veena-btn--full" id="ql-add-to-cart">Add to bag</button>
                </div>
                <a href="{{ route('veena.checkout') }}" class="veena-btn veena-btn--red veena-btn--full" id="ql-buy-now">Buy it now</a>
                <a href="#" class="veena-link-underline veena-modal__full-link" id="ql-full-link">View full details</a>
            </div>
        </div>
    </div>
</div>

<script id="veena-catalog-json" type="application/json">@json($allProducts)</script>
