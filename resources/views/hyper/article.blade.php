@extends('hyper.layout')

@section('title', $post['title'] . ' — Hyper Garace')
@section('description', $post['excerpt'])

@section('content')
<div class="hyper-container" style="padding-bottom:7rem">
    <nav class="h-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('hyper.home') }}">Home</a>
        <span>/</span>
        <a href="{{ route('hyper.blog') }}">Blog</a>
        <span>/</span>
        <span>{{ $post['title'] }}</span>
    </nav>

    <article style="max-width:84rem;margin:2rem auto 5rem">
        <div style="display:flex;gap:1.4rem;font-size:1.35rem;color:var(--color-indigo);font-weight:700;margin-bottom:1rem">
            <span>{{ $post['category'] }}</span>
            <span style="color:var(--color-subtext)">{{ $post['date'] }} · {{ $post['read_time'] }}</span>
        </div>
        <h1 style="font-size:var(--fs-h1);line-height:1.15;margin-bottom:1.6rem">{{ $post['title'] }}</h1>
        <p style="color:var(--color-subtext);font-size:1.7rem;margin-bottom:2.8rem">By {{ $post['author'] }}</p>

        <div style="border-radius:1rem;overflow:hidden;aspect-ratio:16/9;margin-bottom:3.2rem;background:var(--color-bg-card)">
            <img src="{{ \App\Support\HyperCatalog::asset($post['image']) }}" alt="{{ $post['title'] }}" style="width:100%;height:100%;object-fit:cover">
        </div>

        <div style="display:grid;gap:2rem;font-size:1.65rem;line-height:1.75;color:#222">
            @foreach($post['body'] as $para)
                <p>{{ $para }}</p>
            @endforeach
        </div>
    </article>

    <section style="border-top:1px solid var(--color-border-subtle);padding-top:4rem">
        <h2 style="font-size:2.4rem;margin-bottom:2.4rem">More From the Journal</h2>
        <div class="h-editorial-grid" style="grid-template-columns:repeat(auto-fill,minmax(26rem,1fr))">
            @foreach($related as $rel)
                <a class="h-editorial-card" href="{{ route('hyper.article', $rel['slug']) }}">
                    <div class="h-editorial-card__img" style="aspect-ratio:4/3">
                        <img src="{{ \App\Support\HyperCatalog::asset($rel['image']) }}" alt="{{ $rel['title'] }}" loading="lazy">
                    </div>
                    <h3>{{ $rel['title'] }}</h3>
                    <p>{{ $rel['excerpt'] }}</p>
                </a>
            @endforeach
        </div>
    </section>
</div>
@endsection
