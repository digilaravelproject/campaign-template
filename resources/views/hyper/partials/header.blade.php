@php
    $menus = \App\Support\HyperCatalog::megaMenus();
    $allProducts = \App\Support\HyperCatalog::products();
    $searchTypes = ['All Categories','Accessories','Bar Stools','Bedding','Benches','Bowls','Candles','Chairs','Decor','Lighting','Mirrors','Ottomans','Pillows','Planters','Plants','Rugs','Sample','Service','Shelves','Sofas','Stools','Storage','Tables','Vases','Wall Decor'];
@endphp

<!-- Top Announcement Bar (#1D349A) -->
<div class="h-topbar" data-theme-section-id="theme-header">
    <div class="hyper-container h-topbar__inner">
        <nav class="h-topbar__links" aria-label="Support links">
            <a href="{{ route('hyper.faqs') }}">Help Center</a>
            <a href="{{ route('hyper.stores') }}">Find a Store</a>
            <a href="{{ route('hyper.contact') }}">Contact</a>
        </nav>

        <div class="h-topbar__center">
            ✌🏼 Free Express Shipping on orders $500!
        </div>

        <div class="h-topbar__right">
            <div class="h-currency-wrap">
                <button type="button" class="h-currency-btn" data-currency-toggle aria-expanded="false">
                    <span data-currency-label>🇺🇸 United States (USD $)</span>
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m6 9 6 6 6-6"/></svg>
                </button>
                <div class="h-currency-menu" data-currency-menu>
                    <button type="button" class="is-active" data-currency="USD" data-rate="1" data-symbol="$" data-flag="🇺🇸" data-name="United States (USD $)"><span>🇺🇸 United States</span><span>USD $</span></button>
                    <button type="button" data-currency="EUR" data-rate="0.92" data-symbol="€" data-flag="🇪🇺" data-name="Europe (EUR €)"><span>🇪🇺 Europe</span><span>EUR €</span></button>
                    <button type="button" data-currency="GBP" data-rate="0.79" data-symbol="£" data-flag="🇬🇧" data-name="United Kingdom (GBP £)"><span>🇬🇧 United Kingdom</span><span>GBP £</span></button>
                    <button type="button" data-currency="CAD" data-rate="1.36" data-symbol="CA$" data-flag="🇨🇦" data-name="Canada (CAD $)"><span>🇨🇦 Canada</span><span>CAD $</span></button>
                </div>
            </div>

            <div class="h-topbar__social" aria-label="Social links">
                <a href="{{ route('hyper.blog') }}" aria-label="Facebook"><svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5z"/></svg></a>
                <a href="{{ route('hyper.blog') }}" aria-label="X"><svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg></a>
                <a href="{{ route('hyper.blog') }}" aria-label="Instagram"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg></a>
                <a href="{{ route('hyper.blog') }}" aria-label="TikTok"><svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.28 0 .54.04.79.1V9.01a6.33 6.33 0 0 0-.79-.05 6.34 6.34 0 0 0-6.34 6.34 6.34 6.34 0 0 0 6.34 6.34 6.34 6.34 0 0 0 6.33-6.34V8.69a8.18 8.18 0 0 0 4.78 1.52V6.76a4.85 4.85 0 0 1-1.01-.07z"/></svg></a>
            </div>
        </div>
    </div>
</div>

<!-- Sticky Main Header -->
<header class="h-header" data-sticky-header data-theme-section-id="theme-header">
    <div class="hyper-container">
        <div class="h-header__top">
            <div class="h-header__brand">
                <button type="button" class="h-mobile-menu-btn" data-open-drawer="mobile-menu" aria-label="Open navigation menu">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
                </button>
                <a class="h-logo" href="{{ route('hyper.home') }}" aria-label="HYPER Home">HYPER</a>
            </div>

            <div class="h-search-pill-wrap">
                <form class="h-search-pill" action="{{ route('hyper.search') }}" method="GET" data-predictive-form>
                    <select class="h-search-select" name="type" aria-label="Search category" data-search-type>
                        @foreach($searchTypes as $st)
                            <option value="{{ $st === 'All Categories' ? 'all' : $st }}" {{ request('type') === $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                    <input class="h-search-input" type="search" name="q" value="{{ request('q') }}" placeholder="What are you looking for?" autocomplete="off" data-search-input aria-label="Search products">
                    <button class="h-search-submit" type="submit" aria-label="Search">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="11" cy="11" r="7.5"/><path d="m20 20-3.5-3.5"/></svg>
                    </button>
                </form>

                <div class="h-search-dropdown" data-search-dropdown>
                    <div class="h-search-dropdown__head">
                        <span>Suggested Products</span>
                        <a href="{{ route('hyper.collection', 'all') }}">View all</a>
                    </div>
                    <div class="h-search-dropdown__grid" data-search-results></div>
                </div>
            </div>

            <div class="h-header__actions">
                <a class="h-action-link" href="{{ route('hyper.stores') }}">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M12 21s-7-6.2-7-11.5a7 7 0 1 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg>
                    <span>Find a store</span>
                </a>
                <a class="h-action-link" href="{{ auth()->check() ? route('hyper.account') : route('hyper.login') }}">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>
                    <span data-account-label>{{ auth()->check() ? 'Dashboard' : 'Sign in/ Register' }}</span>
                </a>
                <button type="button" class="h-cart-trigger" data-open-drawer="cart-drawer" aria-label="Shopping Cart">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 7h12l1.2 13H4.8L6 7z"/><path d="M9 7a3 3 0 0 1 6 0"/></svg>
                    <span class="h-cart-bubble" data-cart-count>0</span>
                </button>
            </div>
        </div>

        <!-- Primary Navigation Row -->
        <nav class="h-nav-bar" aria-label="Main navigation">
            <ul class="h-nav-list">
                <!-- 1. Shop By Categories -->
                <li class="h-nav-item" data-nav-dropdown>
                    <button type="button" class="h-nav-trigger" aria-expanded="false">
                        Shop By Categories
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="m6 9 6 6 6-6"/></svg>
                    </button>
                    <div class="h-mega">
                        <div class="hyper-container h-mega__categories">
                            @foreach($menus['categories']['columns'] as $col)
                                <div class="h-mega__col">
                                    <h4>{{ $col['heading'] }}</h4>
                                    <ul>
                                        @foreach($col['links'] as [$label, $slug])
                                            <li><a href="{{ route('hyper.collection', $slug) }}">{{ $label }}</a></li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endforeach
                            <a class="h-mega__promo" href="{{ route('hyper.collection', $menus['categories']['promo']['slug']) }}">
                                <img src="{{ \App\Support\HyperCatalog::asset($menus['categories']['promo']['image']) }}" alt="{{ $menus['categories']['promo']['title'] }}">
                                <div>
                                    <span>{{ $menus['categories']['promo']['tag'] }}</span>
                                    <h3>{{ $menus['categories']['promo']['title'] }}</h3>
                                </div>
                                <span class="h-btn h-btn--light h-btn--sm">{{ $menus['categories']['promo']['cta'] }}</span>
                            </a>
                        </div>
                    </div>
                </li>

                <!-- 2. Shop By Room -->
                <li class="h-nav-item" data-nav-dropdown>
                    <button type="button" class="h-nav-trigger" aria-expanded="false">
                        Shop By Room
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="m6 9 6 6 6-6"/></svg>
                    </button>
                    <div class="h-mega">
                        <div class="hyper-container h-mega__room" data-room-switcher>
                            <div class="h-room-tabs">
                                @foreach(array_keys($menus['rooms']) as $i => $roomName)
                                    <button type="button" class="h-room-tab {{ $i === 0 ? 'is-active' : '' }}" data-room-tab="{{ $i }}">
                                        <span>{{ $roomName }}</span>
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="m9 6 6 6-6 6"/></svg>
                                    </button>
                                @endforeach
                            </div>
                            <div>
                                @foreach(array_values($menus['rooms']) as $i => $cards)
                                    <div class="h-room-panel {{ $i === 0 ? 'is-active' : '' }}" data-room-panel="{{ $i }}">
                                        @foreach($cards as [$title, $slug, $img])
                                            <a class="h-room-card" href="{{ route('hyper.collection', $slug) }}">
                                                <div class="h-room-card__img">
                                                    <img src="{{ \App\Support\HyperCatalog::asset($img) }}" alt="{{ $title }}">
                                                </div>
                                                <span>{{ $title }}</span>
                                            </a>
                                        @endforeach
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </li>

                <!-- 3. Tables & Desks -->
                <li class="h-nav-item" data-nav-dropdown>
                    <button type="button" class="h-nav-trigger" aria-expanded="false">
                        Tables &amp; Desks
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="m6 9 6 6 6-6"/></svg>
                    </button>
                    <div class="h-mega">
                        <div class="hyper-container h-mega__products">
                            @foreach($menus['tables_desks']['columns'] as $col)
                                <div class="h-mega__col">
                                    <h4>{{ $col['heading'] }}</h4>
                                    <ul>
                                        @foreach($col['links'] as [$label, $slug])
                                            <li><a href="{{ route('hyper.collection', $slug) }}">{{ $label }}</a></li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endforeach
                            <div>
                                <div class="h-mega__trending-head">Trending Products</div>
                                <div class="h-mega__trending-grid">
                                    @foreach(array_slice($menus['tables_desks']['products'], 0, 3) as $pSlug)
                                        @if(isset($allProducts[$pSlug]))
                                            @include('hyper.partials.product-card', ['product' => $allProducts[$pSlug]])
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </li>

                <!-- 4. Chairs & Stools -->
                <li class="h-nav-item" data-nav-dropdown>
                    <button type="button" class="h-nav-trigger" aria-expanded="false">
                        Chairs &amp; Stools
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="m6 9 6 6 6-6"/></svg>
                    </button>
                    <div class="h-mega">
                        <div class="hyper-container h-mega__products">
                            @foreach($menus['chairs_stools']['columns'] as $col)
                                <div class="h-mega__col">
                                    <h4>{{ $col['heading'] }}</h4>
                                    <ul>
                                        @foreach($col['links'] as [$label, $slug])
                                            <li><a href="{{ route('hyper.collection', $slug) }}">{{ $label }}</a></li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endforeach
                            <div>
                                <div class="h-mega__trending-head">Trending Products</div>
                                <div class="h-mega__trending-grid">
                                    @foreach(array_slice($menus['chairs_stools']['products'], 0, 3) as $pSlug)
                                        @if(isset($allProducts[$pSlug]))
                                            @include('hyper.partials.product-card', ['product' => $allProducts[$pSlug]])
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </li>

                <!-- 5. Pages -->
                <li class="h-nav-item h-nav-item--relative" data-nav-dropdown>
                    <button type="button" class="h-nav-trigger" aria-expanded="false">
                        Pages
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="m6 9 6 6 6-6"/></svg>
                    </button>
                    <div class="h-dropdown">
                        <a href="{{ route('hyper.about') }}">About us</a>
                        <a href="{{ route('hyper.collections') }}">Collections</a>
                        <a href="{{ route('hyper.collection', 'all') }}">Product Gallery</a>
                        <a href="{{ route('hyper.care') }}">Customer Care</a>
                        <a href="{{ route('hyper.faqs') }}">FAQs</a>
                        <a href="{{ route('hyper.contact') }}">Contact</a>
                        <a href="{{ route('hyper.stores') }}">Find A Store</a>
                        <a href="{{ route('hyper.blog') }}">Blog</a>
                        <a href="{{ route('hyper.wishlist') }}">Wishlist</a>
                    </div>
                </li>

                <!-- 6. Theme Features -->
                <li class="h-nav-item h-nav-item--relative" data-nav-dropdown>
                    <button type="button" class="h-nav-trigger" aria-expanded="false">
                        Theme Features
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="m6 9 6 6 6-6"/></svg>
                    </button>
                    <div class="h-dropdown">
                        <a href="{{ route('hyper.product', 'hyper-gift-card') }}">Gift Card</a>
                        <a href="{{ route('hyper.collection', 'all') }}">Product Compare</a>
                        <a href="{{ route('hyper.product', 'kura-table-lamp') }}">Product Color Swatch</a>
                        <a href="{{ route('hyper.product', 'arc-chair') }}">Product Image Swatch</a>
                        <a href="{{ route('hyper.product', 'turn-chair-vivid') }}">Product Flash Sale</a>
                        <a href="{{ route('hyper.product', 'rio-ottoman') }}">Product Coming Soon</a>
                        <a href="{{ route('hyper.product', 'cross-padding-copy-1') }}">Product Out Of Stock</a>
                    </div>
                </li>

                <!-- 7. On Sale -->
                <li class="h-nav-item">
                    <a class="h-nav-sale" href="{{ route('hyper.collection', 'sale-items-v2') }}">On Sale</a>
                </li>
            </ul>
        </nav>
    </div>
</header>
