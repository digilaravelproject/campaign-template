@extends('minimal.layout')

@section('title', $title . ' — Voltix - Minimal')

@section('content')
    <section class="page_hero_banner color-scheme-5" style="position:relative;min-height:32rem;display:flex;align-items:center;overflow:hidden;background:#2b547e;">
        <img src="{{ \App\Support\MinimalCatalog::img('Rectangle_607_14.png') }}" alt="{{ $title }}" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;">
        <div style="position:absolute;inset:0;background:rgba(0,0,0,0.22);"></div>
        <div class="container" style="position:relative;z-index:2;">
            <h1 class="h1" style="color:#ffffff;text-transform:uppercase;">{{ $title }}</h1>
        </div>
    </section>

    <div class="container" style="padding:4rem 0 7rem;max-width:96rem;">
        <div class="rte">
            <p>Welcome to Voltix Minimal. Explore our curated collections of modern wardrobe essentials crafted for comfort, versatility, and effortless everyday dressing.</p>
            <p><a href="{{ route('minimal.collection', 'all') }}" class="btn_a">SHOP ALL PRODUCTS</a></p>
        </div>
    </div>
@endsection
