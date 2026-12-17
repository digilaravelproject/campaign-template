@php
    $a = fn (string $file) => \App\Support\VeenaCatalog::asset($file);
@endphp
<div class="veena-announcement" role="region" aria-label="Promotions">
    <div class="page-width veena-announcement__inner">
        <button type="button" class="veena-announcement__arrow" data-announce-prev aria-label="Previous announcement">
            <svg width="12" height="12" viewBox="0 0 12 12" fill="none"><path d="M7.5 9.5L4 6l3.5-3.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
        <div class="veena-announcement__track" id="veena-announce-track">
            <p class="veena-announcement__slide is-active">Use Code 'GET30OFF' to get 30% discount</p>
            <p class="veena-announcement__slide">Free Express Shipping on orders over Rs. 2,999</p>
            <p class="veena-announcement__slide">Explore the New Signature Collection — Limited Seasonal Drop</p>
        </div>
        <button type="button" class="veena-announcement__arrow" data-announce-next aria-label="Next announcement">
            <svg width="12" height="12" viewBox="0 0 12 12" fill="none"><path d="M4.5 2.5L8 6 4.5 9.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
    </div>
</div>

<header class="veena-header" id="veena-header">
    <div class="page-width veena-header__inner">
        <div class="veena-header__mobile-left">
            <button type="button" class="veena-icon-btn" data-open-drawer="mobile-drawer" aria-label="Open menu">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round">
                    <line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/>
                </svg>
            </button>
        </div>

        <nav class="veena-nav" aria-label="Primary navigation">
            <ul class="veena-nav__list">
                <li class="veena-nav__item">
                    <a href="{{ route('veena.home') }}" class="veena-nav__link {{ request()->routeIs('veena.home') ? 'is-active' : '' }}">Home</a>
                </li>
                <li class="veena-nav__item has-dropdown">
                    <a href="{{ route('veena.collection', 'all') }}" class="veena-nav__link {{ request()->routeIs('veena.collection*') ? 'is-active' : '' }}">
                        Shop
                        <svg width="10" height="10" viewBox="0 0 10 10" fill="none"><path d="M2 3.5l3 3 3-3" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                    <div class="veena-dropdown">
                        <a href="{{ route('veena.collection', 'all') }}">All Products</a>
                        <a href="{{ route('veena.collection', 'mens') }}">Men's Clothing</a>
                        <a href="{{ route('veena.collection', 'womens') }}">Women's Clothing</a>
                        <a href="{{ route('veena.collection', 'best-selling') }}">Best Selling</a>
                        <a href="{{ route('veena.collection', 'jackets') }}">Jackets &amp; Coats</a>
                        <a href="{{ route('veena.collection', 't-shirt') }}">T-Shirts &amp; Tops</a>
                        <a href="{{ route('veena.collection', 'accessories') }}">Accessories &amp; Hats</a>
                        <a href="{{ route('veena.collection', 'bags') }}">Leather Bags</a>
                        <a href="{{ route('veena.collection', 'shoes') }}">Shoes &amp; Sandals</a>
                    </div>
                </li>
                <li class="veena-nav__item has-mega">
                    <a href="{{ route('veena.collection', 'latest-styles') }}" class="veena-nav__link">
                        Latest Styles
                        <svg width="10" height="10" viewBox="0 0 10 10" fill="none"><path d="M2 3.5l3 3 3-3" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                    <div class="veena-mega">
                        <div class="page-width veena-mega__inner">
                            <div class="veena-mega__col">
                                <span class="veena-mega__heading">Collections</span>
                                <a href="{{ route('veena.collection', 'latest-styles') }}">Latest Styles</a>
                                <a href="{{ route('veena.collection', 'trends') }}">Trending Drop</a>
                                <a href="{{ route('veena.collection', 'best-selling') }}">Best Sellers</a>
                                <a href="{{ route('veena.collections') }}">All Collections</a>
                            </div>
                            <div class="veena-mega__col">
                                <span class="veena-mega__heading">Apparel</span>
                                <a href="{{ route('veena.collection', 'jackets') }}">Casual Jackets</a>
                                <a href="{{ route('veena.collection', 't-shirt') }}">Classic Tees</a>
                                <a href="{{ route('veena.collection', 'mens') }}">Men's Wardrobe</a>
                                <a href="{{ route('veena.collection', 'womens') }}">Women's Edit</a>
                            </div>
                            <div class="veena-mega__col">
                                <span class="veena-mega__heading">Accessories</span>
                                <a href="{{ route('veena.collection', 'accessories') }}">Summer Hats</a>
                                <a href="{{ route('veena.collection', 'bags') }}">Leather Bags</a>
                                <a href="{{ route('veena.collection', 'shoes') }}">Formal Shoes</a>
                                <a href="{{ route('veena.collection', 'all') }}">Gift Ideas</a>
                            </div>
                            <div class="veena-mega__cards">
                                <a href="{{ route('veena.collection', 'jackets') }}" class="veena-mega__card">
                                    <img src="{{ $a('8162ae77329c10cf.webp') }}" alt="Casual Jackets" loading="lazy">
                                    <span>Casual Jackets</span>
                                </a>
                                <a href="{{ route('veena.collection', 'womens') }}" class="veena-mega__card">
                                    <img src="{{ $a('58c40aff2cc5232f.webp') }}" alt="Women's Apparel" loading="lazy">
                                    <span>Women's Apparel</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </li>
                <li class="veena-nav__item has-mega">
                    <a href="{{ route('veena.collection', 'trends') }}" class="veena-nav__link">
                        Trends
                        <svg width="10" height="10" viewBox="0 0 10 10" fill="none"><path d="M2 3.5l3 3 3-3" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                    <div class="veena-mega veena-mega--compact">
                        <div class="page-width veena-mega__inner">
                            <div class="veena-mega__col">
                                <span class="veena-mega__heading">Curated Edits</span>
                                <a href="{{ route('veena.collection', 'trends') }}">Season Trends 2026</a>
                                <a href="{{ route('veena.collection', 'best-selling') }}">Most Popular Styles</a>
                                <a href="{{ route('veena.collection', 'all') }}">Flash Sale Picks</a>
                                <a href="{{ route('veena.blog') }}">Style Journal</a>
                            </div>
                            <div class="veena-mega__col">
                                <span class="veena-mega__heading">Featured Products</span>
                                <a href="{{ route('veena.product', 'relaxed-fit-pullover-hoodie') }}">Relaxed Fit Pullover Hoodie</a>
                                <a href="{{ route('veena.product', 'classic-denim-trucker-jacket') }}">Classic Denim Trucker Jacket</a>
                                <a href="{{ route('veena.product', 'smart-leather-lace-shoes') }}">Smart Leather Lace Shoes</a>
                                <a href="{{ route('veena.product', 'signature-leather-shoulder-bag') }}">Signature Leather Shoulder Bag</a>
                            </div>
                            <div class="veena-mega__cards veena-mega__cards--wide">
                                <a href="{{ route('veena.collection', 'best-selling') }}" class="veena-mega__card">
                                    <img src="{{ $a('e293eb4df399a6c2.webp') }}" alt="Best Sellers" loading="lazy">
                                    <span>Best Sellers</span>
                                </a>
                                <a href="{{ route('veena.collection', 'latest-styles') }}" class="veena-mega__card">
                                    <img src="{{ $a('9e958a3b6fd0c3b7.webp') }}" alt="Featured Style" loading="lazy">
                                    <span>Featured Style</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </li>
                <li class="veena-nav__item">
                    <a href="{{ route('veena.feature') }}" class="veena-nav__link {{ request()->routeIs('veena.feature') ? 'is-active' : '' }}">Theme Feature</a>
                </li>
                <li class="veena-nav__item has-dropdown">
                    <a href="{{ route('veena.about') }}" class="veena-nav__link {{ request()->routeIs('veena.about','veena.contact','veena.faqs','veena.blog*') ? 'is-active' : '' }}">
                        More
                        <svg width="10" height="10" viewBox="0 0 10 10" fill="none"><path d="M2 3.5l3 3 3-3" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                    <div class="veena-dropdown">
                        <a href="{{ route('veena.about') }}">About Us</a>
                        <a href="{{ route('veena.blog') }}">Style Journal</a>
                        <a href="{{ route('veena.faqs') }}">FAQs</a>
                        <a href="{{ route('veena.contact') }}">Contact Us</a>
                    </div>
                </li>
            </ul>
        </nav>

        <div class="veena-header__logo">
            <a href="{{ route('veena.home') }}" aria-label="Outfit. Home">
                <img src="{{ $a('157d202b7a970628.svg') }}" alt="Outfit." width="100" height="22">
            </a>
        </div>

        <div class="veena-header__actions">
            <button type="button" class="veena-icon-btn" data-open-drawer="search-drawer" aria-label="Search store">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="7.5"/><line x1="20" y1="20" x2="16.4" y2="16.4"/>
                </svg>
            </button>

            <div class="veena-account-wrap">
                <a href="{{ route('veena.account') }}" class="veena-icon-btn" aria-label="Account">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="8" r="4"/><path d="M4.5 20a7.5 7.5 0 0115 0"/>
                    </svg>
                </a>
                <div class="veena-account-popover">
                    <p class="veena-account-popover__title">Account</p>
                    <p class="veena-account-popover__sub">Access orders, wishlist &amp; express checkout.</p>
                    <a href="{{ route('veena.account') }}" class="veena-btn veena-btn--dark veena-btn--full">Sign in</a>
                    <a href="{{ route('veena.register') }}" class="veena-account-popover__link">Create account</a>
                </div>
            </div>

            <button type="button" class="veena-icon-btn veena-cart-btn" data-open-drawer="cart-drawer" aria-label="Shopping bag">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 8h12l1 12H5L6 8z"/><path d="M9 8V6a3 3 0 016 0v2"/>
                </svg>
                <span class="cart-badge" id="header-cart-count">0</span>
            </button>
        </div>
    </div>
</header>
