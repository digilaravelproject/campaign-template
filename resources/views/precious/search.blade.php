@extends('precious.layout')

@section('title', ($query !== '' ? 'Search: ' . $query : 'Search') . ' — Adorn Precious')
@section('description', 'Search Adorn Precious fine jewelry products, collections, and journal articles.')

@section('content')
    <section class="pr-page-banner">
        <div class="pr-container">
            <h1 class="pr-page-title">Search Results</h1>
            <form action="{{ route('precious.search') }}" method="get" class="pr-page-search-form">
                <input type="search" name="q" value="{{ $query }}" placeholder="Search jewelry, rings, necklaces, pearls..." aria-label="Search store">
                <button type="submit" class="pr-btn pr-btn-primary">Search</button>
            </form>
        </div>
    </section>

    <section class="pr-section">
        <div class="pr-container">
            @if($query === '')
                <div class="pr-search-intro">
                    <h2 class="pr-sec-heading pr-text-center">Popular Pieces</h2>
                    <div class="pr-products-grid cols-4">
                        @foreach($popularProducts as $pp)
                            @include('precious.partials.product-card', ['product' => $pp])
                        @endforeach
                    </div>
                </div>
            @elseif(empty($products) && empty($collections) && empty($articles))
                <div class="pr-empty-state">
                    <h2>No results found for &ldquo;{{ $query }}&rdquo;</h2>
                    <p>Check the spelling or try searching for &ldquo;ring&rdquo;, &ldquo;pearl&rdquo;, &ldquo;bracelet&rdquo;, or &ldquo;necklace&rdquo;.</p>
                    <a href="{{ route('precious.collection', 'all') }}" class="pr-btn pr-btn-primary">Browse All Jewelry</a>
                </div>
            @else
                @if(!empty($products))
                    <div class="pr-search-group">
                        <h2 class="pr-sec-heading">Products ({{ count($products) }})</h2>
                        <div class="pr-products-grid cols-4">
                            @foreach($products as $product)
                                @include('precious.partials.product-card', ['product' => $product])
                            @endforeach
                        </div>
                    </div>
                @endif

                @if(!empty($collections))
                    <div class="pr-search-group">
                        <h2 class="pr-sec-heading">Collections ({{ count($collections) }})</h2>
                        <div class="pr-collections-grid">
                            @foreach($collections as $col)
                                <a href="{{ route('precious.collection', $col['slug']) }}" class="pr-col-index-card">
                                    <div class="pr-col-index-img">
                                        <img src="{{ \App\Support\PreciousCatalog::img($col['image']) }}" alt="{{ $col['title'] }}" loading="lazy">
                                    </div>
                                    <div class="pr-col-index-meta">
                                        <h3>{{ $col['title'] }}</h3>
                                        <span class="pr-col-index-link">Explore &rarr;</span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if(!empty($articles))
                    <div class="pr-search-group">
                        <h2 class="pr-sec-heading">Journal Articles ({{ count($articles) }})</h2>
                        <div class="pr-blog-grid">
                            @foreach($articles as $art)
                                <article class="pr-blog-card">
                                    <a href="{{ route('precious.article', $art['slug']) }}" class="pr-blog-img">
                                        <img src="{{ \App\Support\PreciousCatalog::img($art['image']) }}" alt="{{ $art['title'] }}" loading="lazy">
                                    </a>
                                    <div class="pr-blog-meta">
                                        <span>{{ $art['date'] }}</span>
                                    </div>
                                    <h3><a href="{{ route('precious.article', $art['slug']) }}">{{ $art['title'] }}</a></h3>
                                    <p>{{ $art['excerpt'] }}</p>
                                    <a href="{{ route('precious.article', $art['slug']) }}" class="pr-blog-more">Learn more &rarr;</a>
                                </article>
                            @endforeach
                        </div>
                    </div>
                @endif
            @endif
        </div>
    </section>
@endsection
