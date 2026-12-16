@extends('hyper.layout')

@section('title', 'Inspirations Blog — Hyper Garace')
@section('description', 'Interior architecture notes, material care guides, and Scandinavian studio stories.')

@section('content')
<div class="hyper-container" style="padding-bottom:7rem">
    <nav class="h-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('hyper.home') }}">Home</a>
        <span>/</span>
        <span>Inspirations Blog</span>
    </nav>

    <header class="h-page-header">
        <h1>Studio Inspirations</h1>
        <p>Notes on Scandinavian joinery, calm material pairings, and designing warm rooms that breathe.</p>
    </header>

    <div class="h-editorial-grid" style="grid-template-columns:repeat(auto-fill,minmax(32rem,1fr));gap:3.2rem">
        @foreach($posts as $post)
            <article class="h-editorial-card">
                <a href="{{ route('hyper.article', $post['slug']) }}">
                    <div class="h-editorial-card__img" style="aspect-ratio:4/3">
                        <img src="{{ \App\Support\HyperCatalog::asset($post['image']) }}" alt="{{ $post['title'] }}">
                    </div>
                    <div style="display:flex;gap:1.2rem;font-size:1.25rem;color:var(--color-indigo);font-weight:700;margin-bottom:0.6rem">
                        <span>{{ $post['category'] }}</span>
                        <span style="color:var(--color-subtext)">{{ $post['read_time'] }}</span>
                    </div>
                    <h3>{{ $post['title'] }}</h3>
                    <p style="margin-bottom:1.2rem">{{ $post['excerpt'] }}</p>
                    <span class="h-text-link">Read Article ›</span>
                </a>
            </article>
        @endforeach
    </div>
</div>
@endsection
