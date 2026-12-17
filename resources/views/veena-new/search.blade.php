@extends('veena-new.layout')

@section('title', 'Search — Outfit.')

@section('content')
<div class="page-width" style="padding-bottom:6rem;">
    <nav class="vn-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('veena-new.home') }}">Home</a>
        <span>&rsaquo;</span>
        <span>Search</span>
    </nav>

    <div class="vn-page-head" style="text-align:center;">
        <h1 style="margin-bottom:2rem;">Search Results</h1>
        <form action="{{ route('veena-new.search') }}" method="GET" style="max-width:620px;margin:0 auto;display:flex;gap:1rem;">
            <input type="search" name="q" value="{{ $query }}" class="vn-search-input" placeholder="Search For Products...">
            <button type="submit" class="vn-btn vn-btn--red">Search</button>
        </form>
    </div>

    @if ($query !== '')
        <p style="text-align:center;font-size:1.5rem;color:#555;margin-bottom:3rem;">
            Showing {{ count($products) }} product(s) and {{ count($articles) }} article(s) for "<strong>{{ $query }}</strong>"
        </p>
    @endif

    @if ($query !== '' && empty($products) && empty($articles))
        <div style="text-align:center;padding:5rem 2rem;background:#f7f7f7;border-radius:8px;">
            <h2 style="font-size:2.4rem;margin-bottom:1rem;">No results found for "{{ $query }}"</h2>
            <p style="color:#555;margin-bottom:2rem;">Check the spelling or try searching for terms like Jacket, T-Shirt, Hat, or Bag.</p>
            <a href="{{ route('veena-new.collection', 'all') }}" class="vn-btn vn-btn--primary">Browse All Products</a>
        </div>
    @else
        @if (!empty($products))
            <h2 style="font-size:2.4rem;margin-bottom:2rem;">Products</h2>
            <div class="vn-product-grid cols-4" style="margin-bottom:5rem;">
                @foreach ($products as $product)
                    @include('veena-new.partials.product-card', ['product' => $product])
                @endforeach
            </div>
        @endif

        @if (!empty($articles))
            <h2 style="font-size:2.4rem;margin-bottom:2rem;">Articles</h2>
            <div class="vn-blog-track">
                @foreach ($articles as $art)
                    <article class="vn-article-card">
                        <a href="{{ route('veena-new.article', $art['slug']) }}" class="vn-article-card__img">
                            <img src="{{ \App\Support\VeenaNewCatalog::img($art['image']) }}" alt="{{ $art['title'] }}">
                        </a>
                        <div class="vn-article-card__body">
                            <div>
                                <a href="{{ route('veena-new.article', $art['slug']) }}" class="vn-article-card__title">{{ $art['title'] }}</a>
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
        @endif
    @endif
</div>
@endsection
