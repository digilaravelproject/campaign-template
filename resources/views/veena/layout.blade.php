<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('description', 'Outfit fashion storefront')">
    <title>@yield('title', 'Veena Theme Fashion')</title>
    <link rel="stylesheet" href="{{ asset('css/veena-theme.css') }}">
</head>
<body>
<a class="skip-link" href="#main">Skip to content</a>
@include('veena.partials.header')
<main id="main">@yield('content')</main>
@include('veena.partials.footer')
@include('veena.partials.drawers')
<script src="{{ asset('js/veena-theme.js') }}" defer></script>
</body>
</html>
