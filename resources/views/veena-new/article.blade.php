@extends('veena-new.layout')

@section('title', $article['title'] . ' — Outfit.')

@section('content')
@php $img = fn (string $f) => \App\Support\VeenaNewCatalog::img($f); @endphp

<div class="page-width">
    <nav class="vn-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('veena-new.home') }}">Home</a>
        <span>&rsaquo;</span>
        <a href="{{ route('veena-new.blog') }}">News</a>
        <span>&rsaquo;</span>
        <span>{{ $article['title'] }}</span>
    </nav>

    <div class="vn-col-layout">
        <aside aria-label="Article sidebar">
            <div class="vn-filter-group">
                <h4>Recent Posts</h4>
                @foreach (array_slice($allArticles, 0, 4) as $ra)
                    <a href="{{ route('veena-new.article', $ra['slug']) }}" style="display:flex;gap:1rem;align-items:center;padding:0.7rem 0;">
                        <img src="{{ $img($ra['image']) }}" alt="{{ $ra['title'] }}" style="width:54px;height:54px;object-fit:cover;border-radius:6px;">
                        <div>
                            <div style="font-size:1.35rem;font-weight:500;line-height:1.3;">{{ $ra['title'] }}</div>
                            <div style="font-size:1.2rem;color:#666;">{{ $ra['date'] }}</div>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="vn-filter-group">
                <h4>Featured Products</h4>
                @foreach ($sidebarProducts as $sp)
                    <a href="{{ route('veena-new.product', $sp['slug']) }}" style="display:flex;gap:1.2rem;align-items:center;padding:0.8rem 0;">
                        <img src="{{ $img($sp['images'][0] ?? '') }}" alt="{{ $sp['title'] }}" style="width:60px;height:70px;object-fit:cover;border-radius:6px;background:#f5f5f5;">
                        <div>
                            <div style="font-size:1.4rem;font-weight:500;">{{ $sp['title'] }}</div>
                            <div style="font-size:1.35rem;">{{ \App\Support\VeenaNewCatalog::formatPrice($sp['price']) }}</div>
                        </div>
                    </a>
                @endforeach
            </div>
        </aside>

        <article>
            <div style="border-radius:8px;overflow:hidden;max-height:520px;margin-bottom:2.4rem;">
                <img src="{{ $img($article['image']) }}" alt="{{ $article['title'] }}" style="width:100%;height:100%;object-fit:cover;">
            </div>

            <div class="vn-article-tags">
                @foreach ($article['tags'] as $tag)
                    <a href="{{ route('veena-new.blog.tag', strtolower($tag)) }}">{{ $tag }}</a>
                @endforeach
            </div>

            <h1 style="font-size:3.6rem;margin-bottom:1rem;">{{ $article['title'] }}</h1>
            <div style="font-size:1.4rem;color:#555;margin-bottom:2.4rem;">{{ $article['author'] }} &nbsp;|&nbsp; {{ $article['date'] }}</div>

            <div class="vn-policy-body" style="max-width:none;margin-bottom:3.6rem;">
                {!! $article['content'] !!}
            </div>

            <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1.6rem;padding:2.2rem 0;border-top:1px solid var(--vn-border);border-bottom:1px solid var(--vn-border);margin-bottom:3.2rem;">
                @if ($prevArticle)
                    <a href="{{ route('veena-new.article', $prevArticle['slug']) }}" style="font-size:1.45rem;">&larr; {{ $prevArticle['title'] }}</a>
                @else
                    <span></span>
                @endif
                @if ($nextArticle)
                    <a href="{{ route('veena-new.article', $nextArticle['slug']) }}" style="font-size:1.45rem;">{{ $nextArticle['title'] }} &rarr;</a>
                @endif
            </div>

            <div style="text-align:center;">
                <a href="{{ route('veena-new.blog') }}" class="vn-btn vn-btn--primary">Back to blog</a>
            </div>
        </article>
    </div>
</div>
@endsection
