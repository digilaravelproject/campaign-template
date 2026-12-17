@extends('veena-new.layout')

@section('title', 'News — The Style Journal — Outfit.')

@section('content')
@php $img = fn (string $f) => \App\Support\VeenaNewCatalog::img($f); @endphp

<div class="page-width">
    <nav class="vn-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('veena-new.home') }}">Home</a>
        <span>&rsaquo;</span>
        <a href="{{ route('veena-new.blog') }}">News</a>
        @if ($activeTag)
            <span>&rsaquo;</span>
            <span style="text-transform:capitalize;">{{ $activeTag }}</span>
        @endif
    </nav>

    <div class="vn-page-head">
        <h1>News @if ($activeTag) &mdash; {{ ucfirst($activeTag) }} @endif</h1>
    </div>

    <div class="vn-col-layout">
        <aside aria-label="Blog sidebar">
            <div class="vn-filter-group">
                <h4>Blog Categories</h4>
                <a href="{{ route('veena-new.blog') }}" class="vn-filter-opt {{ !$activeTag ? 'is-active' : '' }}">All Articles</a>
                <a href="{{ route('veena-new.blog.tag', 'fashion') }}" class="vn-filter-opt {{ $activeTag === 'fashion' ? 'is-active' : '' }}">Fashion</a>
                <a href="{{ route('veena-new.blog.tag', 'accessories') }}" class="vn-filter-opt {{ $activeTag === 'accessories' ? 'is-active' : '' }}">Accessories</a>
                <a href="{{ route('veena-new.blog.tag', 'styles') }}" class="vn-filter-opt {{ $activeTag === 'styles' ? 'is-active' : '' }}">Styles</a>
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

            <div class="vn-filter-group">
                <h4>Recent Posts</h4>
                @foreach (array_slice($allArticles, 0, 3) as $ra)
                    <a href="{{ route('veena-new.article', $ra['slug']) }}" style="display:flex;gap:1rem;align-items:center;padding:0.7rem 0;">
                        <img src="{{ $img($ra['image']) }}" alt="{{ $ra['title'] }}" style="width:54px;height:54px;object-fit:cover;border-radius:6px;">
                        <div>
                            <div style="font-size:1.35rem;font-weight:500;line-height:1.3;">{{ $ra['title'] }}</div>
                            <div style="font-size:1.2rem;color:#666;">{{ $ra['date'] }}</div>
                        </div>
                    </a>
                @endforeach
            </div>
        </aside>

        <div>
            <div class="vn-blog-track">
                @foreach ($articles as $art)
                    <article class="vn-article-card">
                        <a href="{{ route('veena-new.article', $art['slug']) }}" class="vn-article-card__img">
                            <img src="{{ $img($art['image']) }}" alt="{{ $art['title'] }}" loading="lazy">
                        </a>
                        <div class="vn-article-card__body">
                            <div>
                                <div class="vn-article-tags">
                                    @foreach ($art['tags'] as $tag)
                                        <a href="{{ route('veena-new.blog.tag', strtolower($tag)) }}">{{ $tag }}</a>
                                    @endforeach
                                </div>
                                <a href="{{ route('veena-new.article', $art['slug']) }}" class="vn-article-card__title">{{ $art['title'] }}</a>
                                <div class="vn-article-card__author">Publish by: {{ $art['author'] }}</div>
                                <p class="vn-article-card__excerpt">{{ $art['excerpt'] }}</p>
                            </div>
                            <div class="vn-article-card__foot">
                                <a href="{{ route('veena-new.article', $art['slug']) }}">Read More</a>
                                <span>{{ $art['date'] }}</span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="vn-pagination">
                <span style="font-size:1.4rem;color:#555;">Showing {{ count($articles) }} Of {{ $totalCount }}</span>
                @if ($totalPages > 1)
                    <div class="vn-pagination__pages">
                        @for ($i = 1; $i <= $totalPages; $i++)
                            <a href="{{ url()->current() . '?page=' . $i }}" class="vn-page-link {{ $i === $page ? 'is-active' : '' }}">{{ $i }}</a>
                        @endfor
                        @if ($page < $totalPages)
                            <a href="{{ url()->current() . '?page=' . ($page + 1) }}" class="vn-page-link">Next</a>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
