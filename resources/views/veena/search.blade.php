@extends('veena.layout')

@php
    $q = trim((string) request('q', ''));
    $all = array_values(\App\Support\VeenaCatalog::products());
    $results = $q !== ''
        ? array_values(array_filter($all, function ($p) use ($q) {
            $needle = strtolower($q);
            return str_contains(strtolower($p['title']), $needle)
                || str_contains(strtolower($p['type'] ?? ''), $needle)
                || str_contains(strtolower($p['description'] ?? ''), $needle);
        }))
        : $all;
@endphp

@section('title', ($q !== '' ? "Search: {$q}" : 'Search') . ' — Outfit.')

@section('content')
<div class="page-width">
    @include('veena.partials.breadcrumb', ['items' => ['Search' => null]])
</div>

<section class="veena-page-banner">
    <div class="page-width">
        <h1>{{ $q !== '' ? 'Search Results' : 'Search Our Store' }}</h1>
        <form action="{{ route('veena.search') }}" method="GET" style="max-width:560px;margin:20px auto 0;display:flex;gap:10px;">
            <input type="search" name="q" value="{{ $q }}" placeholder="Search hoodies, leather bags, denim..." class="veena-select" style="flex:1;padding:12px 16px;">
            <button type="submit" class="veena-btn veena-btn--red">Search</button>
        </form>
    </div>
</section>

<section class="veena-section">
    <div class="page-width">
        <p style="margin:0 0 24px;color:var(--veena-muted);">
            Showing {{ count($results) }} {{ count($results) === 1 ? 'result' : 'results' }}{{ $q !== '' ? " for \"{$q}\"" : '' }}
        </p>

        @if (count($results) > 0)
            <div class="veena-catalog-grid" data-cols="4">
                @foreach ($results as $product)
                    @include('veena.partials.product-card', ['product' => $product])
                @endforeach
            </div>
        @else
            <div style="text-align:center;padding:48px 20px;background:var(--veena-gray-bg);border-radius:var(--radius);">
                <h2>No products matched &ldquo;{{ $q }}&rdquo;</h2>
                <p style="color:var(--veena-muted);margin:10px 0 22px;">Try searching for &ldquo;hoodie&rdquo;, &ldquo;jacket&rdquo;, &ldquo;shirt&rdquo;, or browse all collections.</p>
                <a href="{{ route('veena.collection', 'all') }}" class="veena-btn veena-btn--dark">Browse All Products</a>
            </div>
        @endif
    </div>
</section>
@endsection
