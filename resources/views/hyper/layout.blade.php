<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('description', 'Hyper Garace — Minimalist Scandinavian furniture, lighting, and home decor studio.')">
    <meta property="og:title" content="@yield('title', 'Hyper Garace — Scandinavian Furniture & Design Studio')">
    <meta property="og:description" content="@yield('description', 'Explore architectural sofas, Danish chairs, lighting, and studio decor at Hyper Garace.')">
    <meta property="og:type" content="website">
    <title>@yield('title', 'Hyper Garace — Scandinavian Furniture & Design Studio')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/hyper.css') }}?v={{ filemtime(public_path('css/hyper.css')) }}">
    @stack('head')
</head>
<body class="@yield('body_class', 'hyper-body')" data-base-url="{{ url('/hyper') }}" data-assets-url="{{ asset('hyper-assets') }}">
    <a class="hyper-skip-link" href="#MainContent">Skip to content</a>

    @include('hyper.partials.header')

    <main id="MainContent" class="hyper-main" role="main">
        @yield('content')
    </main>

    @include('hyper.partials.footer')
    @include('hyper.partials.drawers')

    @include('themes.commerce-bridge', ['cartStorageKey' => 'hyper_cart_v1', 'cartImportUrl' => route('hyper.cart.import')])
    <script src="{{ asset('js/hyper.js') }}?v={{ filemtime(public_path('js/hyper.js')) }}" defer></script>
    @stack('scripts')
</body>
</html>
