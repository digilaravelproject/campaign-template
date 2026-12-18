@extends('precious.layout')

@section('title', 'News & Journal — Adorn Precious')
@section('description', 'Explore jewelry styling guides, gifting inspiration, care tips, and fine jewelry trends from Adorn Precious.')

@section('content')
    <section class="pr-page-banner">
        <div class="pr-container">
            <nav class="pr-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('precious.home') }}">Home</a>
                <span>/</span>
                <span>News</span>
            </nav>
            <h1 class="pr-page-title">News</h1>
            <p class="pr-page-subtitle">Editorial guides on styling, layering, gifting, and caring for your treasured jewelry pieces.</p>
        </div>
    </section>

    <section class="pr-section pr-blog-sec">
        <div class="pr-container">
            <div class="pr-blog-grid">
                @foreach($articles as $art)
                    <article class="pr-blog-card">
                        <a href="{{ route('precious.article', $art['slug']) }}" class="pr-blog-img">
                            <img src="{{ \App\Support\PreciousCatalog::img($art['image']) }}" alt="{{ $art['title'] }}" loading="lazy">
                        </a>
                        <div class="pr-blog-meta">
                            <span>Date: {{ $art['date'] }}</span>
                            <span>&bull;</span>
                            <span>{{ $art['category'] }}</span>
                        </div>
                        <h2><a href="{{ route('precious.article', $art['slug']) }}">{{ $art['title'] }}</a></h2>
                        <p>{{ $art['excerpt'] }}</p>
                        <a href="{{ route('precious.article', $art['slug']) }}" class="pr-blog-more">Learn more &rarr;</a>
                    </article>
                @endforeach
            </div>

            @if($totalPages > 1)
                <nav class="pr-pagination" aria-label="Blog pagination">
                    @for($p = 1; $p <= $totalPages; $p++)
                        <a href="{{ request()->fullUrlWithQuery(['page' => $p]) }}"
                           class="pr-page-num {{ $p === $page ? 'is-active' : '' }}">{{ $p }}</a>
                    @endfor
                </nav>
            @endif
        </div>
    </section>
@endsection
