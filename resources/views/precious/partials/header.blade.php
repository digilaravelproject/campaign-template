@php
    $isHome = $isHome ?? false;
    $announcements = \App\Support\PreciousCatalog::announcements();
    $megaCollections = [
        ['title' => 'Necklaces', 'slug' => 'necklaces', 'image' => 'collections/IMG_0812.jpg'],
        ['title' => 'Earrings', 'slug' => 'earrings', 'image' => 'collections/IMG_0503_4d44c1da-72e3-43f6-a1a2-7e41c93bb05a.png'],
        ['title' => 'Bracelets', 'slug' => 'bracelets', 'image' => 'collections/IMG_0718.png'],
        ['title' => 'Rings', 'slug' => 'rings', 'image' => 'collections/IMG_0585.jpg'],
    ];
@endphp

<div class="pr-announcement-bar" role="region" aria-label="Promotional announcements" data-theme-section-id="theme-header">
    <div class="pr-announcement-container">
        <div class="pr-announcement-slider" id="prAnnouncementSlider">
            <button type="button" class="pr-ann-btn pr-ann-prev" aria-label="Previous announcement">
                <svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                    <path d="M10 3L5 8l5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
            <div class="pr-ann-slides">
                @foreach($announcements as $idx => $text)
                    <div class="pr-ann-slide {{ $idx === 0 ? 'is-active' : '' }}" data-ann-index="{{ $idx }}">
                        <span>{{ $text }}</span>
                    </div>
                @endforeach
            </div>
            <button type="button" class="pr-ann-btn pr-ann-next" aria-label="Next announcement">
                <svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                    <path d="M6 3l5 5-5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>

        <div class="pr-announcement-locale">
            <button type="button" class="pr-locale-trigger" data-open-locale aria-label="Select currency and language">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                    <circle cx="12" cy="12" r="9.5"/>
                    <path d="M2.5 12h19M12 2.5a14.5 14.5 0 0 1 0 19M12 2.5a14.5 14.5 0 0 0 0 19"/>
                </svg>
            </button>
        </div>
    </div>
</div>

<header class="pr-section-header {{ $isHome ? 'is-overlay-home' : 'is-solid-header' }}" id="prHeader" data-theme-section-id="theme-header">
    <div class="pr-header-wrapper">
        <div class="pr-header-inner">
            <button type="button" class="pr-mobile-menu-btn" id="prMobileMenuBtn" aria-label="Open menu" aria-expanded="false">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path d="M3 6h18M3 12h18M3 18h18" stroke-linecap="round"/>
                </svg>
            </button>

            <nav class="pr-desktop-nav" aria-label="Primary navigation">
                <ul class="pr-nav-list">
                    <li class="pr-nav-item">
                        <a href="{{ route('precious.home') }}" class="pr-nav-link {{ request()->routeIs('precious.home') ? 'is-current' : '' }}">
                            <span class="pr-nav-text">Home</span>
                        </a>
                    </li>
                    <li class="pr-nav-item pr-has-megamenu">
                        <a href="{{ route('precious.collection', 'all') }}" class="pr-nav-link">
                            <span class="pr-nav-text">Shop</span>
                            <span class="pr-caret" aria-hidden="true">
                                <svg width="10" height="6" viewBox="0 0 10 6" fill="none">
                                    <path d="M1 1l4 4 4-4" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                        </a>
                        <div class="pr-megamenu-panel" aria-label="Shop categories">
                            <div class="pr-megamenu-grid">
                                @foreach($megaCollections as $mIdx => $mc)
                                    <a href="{{ route('precious.collection', $mc['slug']) }}" class="pr-megamenu-card" style="--m-delay: {{ ($mIdx + 1) * 0.06 }}s;">
                                        <div class="pr-megamenu-img">
                                            <img src="{{ \App\Support\PreciousCatalog::img($mc['image']) }}" alt="{{ $mc['title'] }}" loading="lazy">
                                        </div>
                                        <span class="pr-megamenu-title">{{ $mc['title'] }}</span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </li>
                    <li class="pr-nav-item">
                        <a href="{{ route('precious.blog') }}" class="pr-nav-link {{ request()->routeIs('precious.blog*') || request()->routeIs('precious.article') ? 'is-current' : '' }}">
                            <span class="pr-nav-text">Blog</span>
                        </a>
                    </li>
                    <li class="pr-nav-item">
                        <a href="{{ route('precious.contact') }}" class="pr-nav-link {{ request()->routeIs('precious.contact') ? 'is-current' : '' }}">
                            <span class="pr-nav-text">Contact</span>
                        </a>
                    </li>
                    <li class="pr-nav-item pr-has-dropdown">
                        <a href="{{ route('precious.collections') }}" class="pr-nav-link">
                            <span class="pr-nav-text">Presets</span>
                            <span class="pr-caret" aria-hidden="true">
                                <svg width="10" height="6" viewBox="0 0 10 6" fill="none">
                                    <path d="M1 1l4 4 4-4" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                        </a>
                        <ul class="pr-dropdown-menu">
                            <li style="--delay: 0.04s;"><a href="{{ route('precious.home') }}">Precious (Active)</a></li>
                            <li style="--delay: 0.08s;"><a href="{{ route('precious.collection', 'new-in') }}">New Arrivals</a></li>
                            <li style="--delay: 0.12s;"><a href="{{ route('precious.collection', 'engagements') }}">Engagement Edit</a></li>
                            <li style="--delay: 0.16s;"><a href="{{ route('precious.collection', 'weddings') }}">Bridal Suite</a></li>
                            <li style="--delay: 0.20s;"><a href="{{ route('precious.about') }}">Our Story</a></li>
                        </ul>
                    </li>
                </ul>
            </nav>

            <div class="pr-header-logo">
                <a href="{{ route('precious.home') }}" class="pr-logo-link" aria-label="Adorn Precious Home">
                    <img src="{{ \App\Support\PreciousCatalog::img('files/Precious_Logo_Black.svg') }}" alt="Adorn Precious" class="pr-logo-img" width="150" height="44">
                </a>
            </div>

            <div class="pr-header-icons">
                <button type="button" class="pr-icon-btn pr-search-trigger" id="prSearchTrigger" aria-label="Search">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                        <circle cx="11" cy="11" r="7.5"/>
                        <path d="M20.5 20.5l-4.2-4.2" stroke-linecap="round"/>
                    </svg>
                </button>
                <a href="{{ route('precious.account') }}" class="pr-icon-btn pr-account-link" aria-label="Account">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                        <circle cx="12" cy="8" r="4"/>
                        <path d="M4.5 20a7.5 7.5 0 0 1 15 0" stroke-linecap="round"/>
                    </svg>
                </a>
                <button type="button" class="pr-icon-btn pr-cart-trigger" id="prCartTrigger" aria-label="Open shopping bag">
                    <span class="pr-bag-wrap">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                            <path d="M6 7h12l1.2 13H4.8L6 7z" stroke-linejoin="round"/>
                            <path d="M9 7V5.5a3 3 0 0 1 6 0V7" stroke-linecap="round"/>
                        </svg>
                        <span class="pr-cart-badge" id="prCartCount">0</span>
                    </span>
                </button>
            </div>
        </div>
    </div>
</header>
