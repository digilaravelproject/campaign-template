@php
    $isHome = $isHome ?? false;
    $catalogJson = collect(\App\Support\VeenaNewCatalog::products())->map(function ($p) {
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
            'images' => array_map(fn ($img) => \App\Support\VeenaNewCatalog::img($img), $p['images']),
            'sizes' => $p['sizes'],
            'has_size_option' => $p['has_size_option'],
            'colors' => $p['colors'],
            'url' => route('veena-new.product', $p['slug']),
        ];
    })->toArray();
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('description', 'Veena Theme Fashion — Outfit. Modern wardrobe essentials, streetwear layers, bags, shoes, and timeless accessories.')">
    <title>@yield('title', 'Veena Theme Fashion — Outfit.')</title>
    <link rel="stylesheet" href="{{ asset('veena-new-assets/css/veena-new.css') }}?v={{ filemtime(public_path('veena-new-assets/css/veena-new.css')) }}">
    @stack('head')
</head>
<body data-home="{{ $isHome ? '1' : '0' }}">
    <a class="visually-hidden" href="#MainContent">Skip to content</a>

    @include('veena-new.partials.header')

    <main id="MainContent" role="main" tabindex="-1">
        @yield('content')
    </main>

    @include('veena-new.partials.footer')
    @include('veena-new.partials.drawers')

    <script>
        window.VEENA_NEW_CATALOG = @json($catalogJson);
        window.VEENA_NEW_ROUTES = {
            base: @json(url('/veena-new')),
            cart: @json(route('veena-new.cart')),
            checkout: @json(route('veena-new.checkout')),
            search: @json(route('veena-new.search')),
            searchApi: @json(route('veena-new.api.search')),
            newsletterApi: @json(route('veena-new.api.newsletter')),
            contactApi: @json(route('veena-new.api.contact'))
        };
    </script>
    @include('themes.commerce-bridge', ['cartStorageKey' => 'veena_new_cart_v1', 'cartImportUrl' => route('veena-new.cart.import')])
    <script src="{{ asset('veena-new-assets/js/veena-new.js') }}?v={{ filemtime(public_path('veena-new-assets/js/veena-new.js')) }}" defer></script>
    @stack('scripts')
</body>
</html>
