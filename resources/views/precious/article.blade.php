@extends('precious.layout')

@section('title', $article['title'] . ' — Adorn Precious')
@section('description', $article['excerpt'])

@section('content')
    <article class="pr-article-page">
        <section class="pr-article-header">
            <div class="pr-container pr-article-narrow">
                <nav class="pr-breadcrumb" aria-label="Breadcrumb">
                    <a href="{{ route('precious.home') }}">Home</a>
                    <span>/</span>
                    <a href="{{ route('precious.blog') }}">News</a>
                    <span>/</span>
                    <span>{{ $article['title'] }}</span>
                </nav>

                <div class="pr-article-meta">
                    <span>Date: {{ $article['date'] }}</span>
                    <span>&bull;</span>
                    <span>By {{ $article['author'] }}</span>
                </div>
                <h1 class="pr-article-title">{{ $article['title'] }}</h1>

                <div class="pr-article-share">
                    <span>Share:</span>
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" rel="noopener noreferrer">Facebook</a>
                    <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($article['title']) }}" target="_blank" rel="noopener noreferrer">X</a>
                    <a href="https://pinterest.com/pin/create/button/?url={{ urlencode(url()->current()) }}" target="_blank" rel="noopener noreferrer">Pinterest</a>
                </div>
            </div>
        </section>

        <section class="pr-article-hero-img">
            <div class="pr-container pr-article-narrow">
                <img src="{{ \App\Support\PreciousCatalog::img($article['image']) }}" alt="{{ $article['title'] }}">
            </div>
        </section>

        <section class="pr-article-body-sec">
            <div class="pr-container pr-article-narrow">
                <div class="pr-rte">
                    {!! $article['body_html'] !!}
                </div>

                <div class="pr-article-nav">
                    @if($prevArticle)
                        <a href="{{ route('precious.article', $prevArticle['slug']) }}" class="pr-art-nav-link">
                            <span>&larr; Previous Article</span>
                            <strong>{{ $prevArticle['title'] }}</strong>
                        </a>
                    @else
                        <span></span>
                    @endif

                    @if($nextArticle)
                        <a href="{{ route('precious.article', $nextArticle['slug']) }}" class="pr-art-nav-link is-right">
                            <span>Next Article &rarr;</span>
                            <strong>{{ $nextArticle['title'] }}</strong>
                        </a>
                    @endif
                </div>
            </div>
        </section>

        @if(!empty($relatedArticles))
            <section class="pr-section pr-related-sec">
                <div class="pr-container">
                    <h2 class="pr-sec-heading pr-text-center">Related Stories</h2>
                    <div class="pr-blog-grid">
                        @foreach($relatedArticles as $rel)
                            <article class="pr-blog-card">
                                <a href="{{ route('precious.article', $rel['slug']) }}" class="pr-blog-img">
                                    <img src="{{ \App\Support\PreciousCatalog::img($rel['image']) }}" alt="{{ $rel['title'] }}" loading="lazy">
                                </a>
                                <div class="pr-blog-meta"><span>{{ $rel['date'] }}</span></div>
                                <h3><a href="{{ route('precious.article', $rel['slug']) }}">{{ $rel['title'] }}</a></h3>
                                <a href="{{ route('precious.article', $rel['slug']) }}" class="pr-blog-more">Learn more &rarr;</a>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif
    </article>
@endsection
