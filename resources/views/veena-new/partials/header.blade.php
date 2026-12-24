@php
    $announcements = \App\Support\VeenaNewCatalog::announcements();
    $mega = \App\Support\VeenaNewCatalog::megaMenus();
    $allProducts = \App\Support\VeenaNewCatalog::products();
    $logos = \App\Support\VeenaNewCatalog::logos();
@endphp

{{-- Announcement Bar --}}
<div class="vn-announcement" role="region" aria-label="Announcement" data-theme-section-id="theme-header">
    <div class="page-width vn-announcement__inner">
        <button type="button" id="vnAnnPrev" class="vn-announcement__btn" aria-label="Previous announcement">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
        </button>
        <div class="vn-announcement__track">
            @foreach ($announcements as $idx => $msg)
                <div class="vn-announcement__slide {{ $idx === 0 ? 'is-active' : '' }}">{{ $msg }}</div>
            @endforeach
        </div>
        <button type="button" id="vnAnnNext" class="vn-announcement__btn" aria-label="Next announcement">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
        </button>
    </div>
</div>

{{-- Main Sticky Header --}}
<header id="vnHeaderWrap" class="vn-header-wrap" data-theme-section-id="theme-header">
    <div class="page-width">
        <div class="vn-header">
            {{-- Left Navigation --}}
            <div class="vn-header__left">
                <button type="button" id="vnOpenMobileMenu" class="vn-mobile-toggle" aria-label="Open menu">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                </button>

                <nav aria-label="Primary navigation">
                    <ul class="vn-header__nav-list">
                        {{-- 1. Trends Mega Menu --}}
                        <li class="vn-nav-item" data-has-mega>
                            <a href="{{ route('veena-new.collections') }}" class="vn-nav-link">
                                <span>Trends</span>
                                <svg class="vn-nav-caret" viewBox="0 0 10 6" fill="none"><path d="M1 1l4 4 4-4" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </a>
                            <div class="vn-megamenu">
                                <div class="page-width">
                                    <div class="vn-mega-cols">
                                        @foreach ($mega['trends']['columns'] as $col)
                                            <div>
                                                <a href="{{ route('veena-new.collection', $col['slug']) }}" class="vn-mega-col__title">{{ $col['heading'] }}</a>
                                                <ul class="vn-mega-col__links">
                                                    @foreach ($col['links'] as $link)
                                                        <li><a href="{{ route('veena-new.collection', $link['slug']) }}">{{ $link['label'] }}</a></li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endforeach
                                    </div>
                                    <div class="vn-mega-cards">
                                        @foreach ($mega['trends']['cards'] as $card)
                                            <a href="{{ route('veena-new.collection', $card['slug']) }}" class="vn-mega-card">
                                                <div class="vn-mega-card__img">
                                                    <img src="{{ \App\Support\VeenaNewCatalog::img($card['image']) }}" alt="{{ $card['label'] }}" loading="lazy">
                                                </div>
                                                <div class="vn-mega-card__label">{{ $card['label'] }}</div>
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </li>

                        {{-- 2. Men's Mega Menu --}}
                        <li class="vn-nav-item" data-has-mega>
                            <a href="{{ route('veena-new.collection', 'mens') }}" class="vn-nav-link">
                                <span>Men's</span>
                                <svg class="vn-nav-caret" viewBox="0 0 10 6" fill="none"><path d="M1 1l4 4 4-4" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </a>
                            <div class="vn-megamenu">
                                <div class="page-width">
                                    <div class="vn-mega-products">
                                        @foreach ($mega['mens'] as $pSlug)
                                            @if (isset($allProducts[$pSlug]))
                                                @include('veena-new.partials.product-card', ['product' => $allProducts[$pSlug], 'hideQuickLook' => true, 'hideSwatches' => true])
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </li>

                        {{-- 3. Women's Mega Menu --}}
                        <li class="vn-nav-item" data-has-mega>
                            <a href="{{ route('veena-new.collection', 'womens') }}" class="vn-nav-link">
                                <span>Women's</span>
                                <svg class="vn-nav-caret" viewBox="0 0 10 6" fill="none"><path d="M1 1l4 4 4-4" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </a>
                            <div class="vn-megamenu">
                                <div class="page-width">
                                    <div class="vn-mega-products">
                                        @foreach ($mega['womens'] as $pSlug)
                                            @if (isset($allProducts[$pSlug]))
                                                @include('veena-new.partials.product-card', ['product' => $allProducts[$pSlug], 'hideQuickLook' => true, 'hideSwatches' => true])
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </li>

                        {{-- 4. Latest Styles Mega Menu --}}
                        <li class="vn-nav-item" data-has-mega>
                            <a href="{{ route('veena-new.collection', 'best-selling') }}" class="vn-nav-link">
                                <span>Latest Styles</span>
                                <svg class="vn-nav-caret" viewBox="0 0 10 6" fill="none"><path d="M1 1l4 4 4-4" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </a>
                            <div class="vn-megamenu">
                                <div class="page-width">
                                    <div class="vn-mega-cols">
                                        @foreach ($mega['latest']['columns'] as $col)
                                            <div>
                                                <a href="{{ route('veena-new.collection', $col['slug']) }}" class="vn-mega-col__title">{{ $col['heading'] }}</a>
                                                <ul class="vn-mega-col__links">
                                                    @foreach ($col['links'] as $link)
                                                        <li><a href="{{ route('veena-new.collection', $link['slug']) }}">{{ $link['label'] }}</a></li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </li>

                        {{-- 5. Theme Feature --}}
                        <li class="vn-nav-item">
                            <a href="{{ route('veena-new.feature') }}" class="vn-nav-link">Theme Feature</a>
                        </li>
                    </ul>
                </nav>
            </div>

            {{-- Center Logo --}}
            <div class="vn-header__logo">
                <a href="{{ route('veena-new.home') }}" aria-label="Outfit. Home">
                    <img src="{{ \App\Support\VeenaNewCatalog::img($logos['dark']) }}" alt="Outfit.">
                </a>
            </div>

            {{-- Right Links + Icons --}}
            <div class="vn-header__right">
                <div class="vn-sec-nav" aria-label="Secondary links">
                    <a href="{{ route('veena-new.about') }}">About Us</a>
                    <span class="vn-sep">|</span>
                    <a href="{{ route('veena-new.faqs') }}">FAQ</a>
                    <span class="vn-sep">|</span>
                    <a href="{{ route('veena-new.contact') }}">Contact</a>
                </div>

                <div class="vn-header__icons">
                    <button type="button" id="vnOpenSearch" class="vn-icon-btn" aria-label="Search">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7"/><line x1="20" y1="20" x2="16" y2="16"/></svg>
                    </button>
                    <a href="{{ auth()->check() ? route('veena-new.account') : route('veena-new.login') }}" class="vn-icon-btn" aria-label="{{ auth()->check() ? 'Dashboard' : 'Account' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
                    </a>
                    <button type="button" id="vnOpenCart" class="vn-icon-btn" aria-label="Shopping cart">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M2 3h3l2.6 12h11.2l2.2-8H6.5"/></svg>
                        <span class="vn-cart-badge" data-cart-count>0</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</header>

{{-- Mobile Drawer Menu --}}
<aside id="vnMobileDrawer" class="vn-mobile-drawer" aria-label="Mobile navigation">
    <div class="vn-mobile-drawer__head">
        <img src="{{ \App\Support\VeenaNewCatalog::img($logos['dark']) }}" alt="Outfit." style="height:20px;width:auto;">
        <button type="button" id="vnMobileClose" class="vn-mobile-drawer__close" aria-label="Close menu">&times;</button>
    </div>
    <ul>
        <li class="vn-mobile-nav__item">
            <button type="button" class="vn-mobile-nav__trigger"><span>Trends</span><span>+</span></button>
            <div class="vn-mobile-nav__sub">
                @foreach ($mega['trends']['columns'] as $col)
                    <a href="{{ route('veena-new.collection', $col['slug']) }}" style="font-weight:600;margin-top:0.6rem;">{{ $col['heading'] }}</a>
                    @foreach ($col['links'] as $link)
                        <a href="{{ route('veena-new.collection', $link['slug']) }}">{{ $link['label'] }}</a>
                    @endforeach
                @endforeach
            </div>
        </li>
        <li class="vn-mobile-nav__item">
            <a href="{{ route('veena-new.collection', 'mens') }}" class="vn-mobile-nav__trigger">Men's</a>
        </li>
        <li class="vn-mobile-nav__item">
            <a href="{{ route('veena-new.collection', 'womens') }}" class="vn-mobile-nav__trigger">Women's</a>
        </li>
        <li class="vn-mobile-nav__item">
            <button type="button" class="vn-mobile-nav__trigger"><span>Latest Styles</span><span>+</span></button>
            <div class="vn-mobile-nav__sub">
                @foreach ($mega['latest']['columns'] as $col)
                    <a href="{{ route('veena-new.collection', $col['slug']) }}" style="font-weight:600;margin-top:0.6rem;">{{ $col['heading'] }}</a>
                    @foreach ($col['links'] as $link)
                        <a href="{{ route('veena-new.collection', $link['slug']) }}">{{ $link['label'] }}</a>
                    @endforeach
                @endforeach
            </div>
        </li>
        <li class="vn-mobile-nav__item"><a href="{{ route('veena-new.feature') }}" class="vn-mobile-nav__trigger">Theme Feature</a></li>
        <li class="vn-mobile-nav__item"><a href="{{ route('veena-new.about') }}" class="vn-mobile-nav__trigger">About Us</a></li>
        <li class="vn-mobile-nav__item"><a href="{{ route('veena-new.faqs') }}" class="vn-mobile-nav__trigger">FAQ</a></li>
        <li class="vn-mobile-nav__item"><a href="{{ route('veena-new.contact') }}" class="vn-mobile-nav__trigger">Contact</a></li>
        <li class="vn-mobile-nav__item"><a href="{{ route('veena-new.blog') }}" class="vn-mobile-nav__trigger">The Style Journal</a></li>
        <li class="vn-mobile-nav__item"><a href="{{ auth()->check() ? route('veena-new.account') : route('veena-new.login') }}" class="vn-mobile-nav__trigger">{{ auth()->check() ? 'Dashboard' : 'Account / Log in' }}</a></li>
    </ul>
</aside>
