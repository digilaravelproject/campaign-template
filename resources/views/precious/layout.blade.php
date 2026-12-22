@php
    $isHome = $isHome ?? false;
    $catalogJson = collect(\App\Support\PreciousCatalog::products())->map(function (array $p) {
        return [
            'slug' => $p['slug'],
            'title' => $p['title'],
            'vendor' => $p['vendor'],
            'type' => $p['type'],
            'price' => $p['price'],
            'compare_at_price' => $p['compare_at_price'],
            'discount_pct' => $p['discount_pct'],
            'in_stock' => $p['in_stock'],
            'short_desc' => \Illuminate\Support\Str::limit($p['short_desc'], 180),
            'images' => array_map(fn ($img) => \App\Support\PreciousCatalog::img($img), $p['images']),
            'hover_image' => \App\Support\PreciousCatalog::img($p['hover_image']),
            'sizes' => $p['sizes'],
            'colors' => array_map(function ($c) {
                $c['swatch_url'] = \App\Support\PreciousCatalog::img($c['swatch']);
                return $c;
            }, $p['colors']),
            'url' => route('precious.product', $p['slug']),
        ];
    })->toArray();
@endphp
<!doctype html>
<html lang="en" class="precious-root">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('description', 'Adorn Precious — Timeless jewelry and modern elegance. Explore handcrafted necklaces, rings, earrings, and bracelets.')">
    <link rel="canonical" href="{{ url()->current() }}">
    <title>@yield('title', 'Adorn Precious — Timeless Jewelry, Modern Elegance')</title>
    <link rel="stylesheet" href="{{ asset('precious-assets/css/precious.css') }}?v={{ file_exists(public_path('precious-assets/css/precious.css')) ? filemtime(public_path('precious-assets/css/precious.css')) : time() }}">
    <link rel="stylesheet" href="{{ asset('precious-assets/css/precious-responsive.css') }}?v={{ file_exists(public_path('precious-assets/css/precious-responsive.css')) ? filemtime(public_path('precious-assets/css/precious-responsive.css')) : time() }}">
    @stack('head')
</head>
<body class="precious-body" data-home="{{ $isHome ? '1' : '0' }}">
    <a class="pr-skip-link" href="#PreciousMainContent">Skip to content</a>

    @include('precious.partials.header')

    <main id="PreciousMainContent" class="pr-main" role="main" tabindex="-1">
        @yield('content')
    </main>

    @include('precious.partials.footer')
    @include('precious.partials.drawers')

    <button type="button" class="pr-scroll-top" id="prScrollTop" aria-label="Scroll to top">
        <span class="pr-scrolltop-fill" aria-hidden="true"></span>
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path d="M12 19V5M5 12l7-7 7 7" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </button>

    <script>
        window.PRECIOUS_CATALOG = @json($catalogJson);
        window.PRECIOUS_ROUTES = {
            base: @json(url('/precious')),
            cart: @json(route('precious.cart')),
            checkout: @json(route('precious.checkout')),
            search: @json(route('precious.search')),
            searchApi: @json(route('precious.api.search')),
            newsletterApi: @json(route('precious.api.newsletter')),
            contactApi: @json(route('precious.api.contact'))
        };
    </script>
    @include('themes.commerce-bridge', ['cartStorageKey' => 'precious_cart_v1', 'cartImportUrl' => route('precious.cart.import')])
    <script src="{{ asset('precious-assets/js/precious.js') }}?v={{ file_exists(public_path('precious-assets/js/precious.js')) ? filemtime(public_path('precious-assets/js/precious.js')) : time() }}" defer></script>
    @stack('scripts')
</body>
</html>
