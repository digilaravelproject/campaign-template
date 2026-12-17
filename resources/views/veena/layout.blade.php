<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('description', 'Veena Theme Fashion — Discover signature apparel, accessories, and everyday essentials.')">
    <title>@yield('title', 'Veena Theme Fashion')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/veena-theme.css') }}?v={{ filemtime(public_path('css/veena-theme.css')) }}">
</head>
<body class="@yield('body_class', 'veena-body')" data-veena-base="{{ url('/veena-theme') }}" data-veena-assets="{{ asset('veena-assets') }}">
<a class="skip-link" href="#main">Skip to content</a>
@unless(View::hasSection('hide_chrome'))
@include('veena.partials.header')
@endunless
<main id="main">@yield('content')</main>
@unless(View::hasSection('hide_chrome'))
@include('veena.partials.footer')
@include('veena.partials.drawers')
@endunless
<script src="{{ asset('js/veena-theme.js') }}?v={{ filemtime(public_path('js/veena-theme.js')) }}" defer></script>
</body>
</html>
