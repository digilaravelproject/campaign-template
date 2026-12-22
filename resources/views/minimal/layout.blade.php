@php
    $isHome = $isHome ?? false;
    $catalogJson = collect(\App\Support\MinimalCatalog::products())->map(function ($p) {
        return [
            'slug' => $p['slug'],
            'title' => $p['title'],
            'type' => $p['type'],
            'price' => $p['price'],
            'compare_at_price' => $p['compare_at_price'],
            'discount_pct' => $p['discount_pct'],
            'is_new' => $p['is_new'],
            'in_stock' => $p['in_stock'],
            'stock_count' => $p['stock_count'],
            'short_desc' => \Illuminate\Support\Str::limit($p['short_desc'], 200),
            'images' => array_map(fn ($img) => \App\Support\MinimalCatalog::img($img), $p['images']),
            'sizes' => $p['sizes'],
            'has_size_option' => $p['has_size_option'],
            'colors' => $p['colors'],
            'url' => route('minimal.product', $p['slug']),
        ];
    })->toArray();
@endphp
<!doctype html>
<html lang="en" announcement-bar-position="1">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('description', 'Voltix Minimal — Modern Wardrobe Essentials Designed For Effortless Everyday Dressing.')">
    <title>@yield('title', 'Voltix - Minimal')</title>
    <link rel="stylesheet" href="{{ asset('assets/minimal/css/minimal-theme.css') }}?v={{ filemtime(public_path('assets/minimal/css/minimal-theme.css')) }}">
    @stack('head')
</head>
<body class="color-scheme-1 @yield('body_class')" data-base-url="{{ url('/minimal') }}" data-assets-url="{{ asset('assets/minimal') }}" data-home="{{ $isHome ? '1' : '0' }}">
    <a class="visually-hidden skip-to-content-link btn_a" href="#MainContent">Skip to content</a>

    @include('minimal.partials.header', ['isHome' => $isHome])

    <main id="MainContent" class="content-for-layout focus-none" role="main" tabindex="-1">
        @yield('content')
    </main>

    @include('minimal.partials.footer')
    @include('minimal.partials.drawers')

    <script>
        window.MINIMAL_CATALOG = @json($catalogJson);
        window.MINIMAL_ROUTES = {
            base: @json(url('/minimal')),
            cart: @json(route('minimal.cart')),
            checkout: @json(route('minimal.checkout')),
            search: @json(route('minimal.search')),
            searchApi: @json(route('minimal.api.search')),
            newsletterApi: @json(route('minimal.api.newsletter')),
            contactApi: @json(route('minimal.api.contact'))
        };
    </script>
    @include('themes.commerce-bridge', ['cartStorageKey' => 'minimal_cart_v1', 'cartImportUrl' => route('minimal.cart.import')])
    <script src="{{ asset('assets/minimal/js/minimal-theme.js') }}?v={{ filemtime(public_path('assets/minimal/js/minimal-theme.js')) }}" defer></script>
    @stack('scripts')
</body>
</html>
