@extends('veena-new.layout')

@section('title', 'Collections — Outfit.')

@section('content')
<div class="page-width">
    <nav class="vn-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('veena-new.home') }}">Home</a>
        <span>&rsaquo;</span>
        <span>Collections</span>
    </nav>

    <div class="vn-page-head">
        <h1>Collections</h1>
    </div>

    <div class="vn-product-grid cols-4" style="grid-template-columns:repeat(5, minmax(0, 1fr));padding-bottom:6rem;">
        @foreach ($collections as $col)
            <a href="{{ route('veena-new.collection', $col['slug']) }}" style="display:block;">
                <div style="border-radius:8px;overflow:hidden;aspect-ratio:1/1.2;background:#f2f2f2;margin-bottom:1.2rem;">
                    <img src="{{ \App\Support\VeenaNewCatalog::img($col['image']) }}" alt="{{ $col['title'] }}" style="width:100%;height:100%;object-fit:cover;transition:transform 0.4s;" loading="lazy">
                </div>
                <h2 style="font-size:1.85rem;margin-bottom:0.5rem;">{{ $col['title'] }}</h2>
                <p style="font-size:1.35rem;color:#555;line-height:1.45;">{{ \Illuminate\Support\Str::limit($col['description'], 88) }}</p>
            </a>
        @endforeach
    </div>
</div>
@endsection
