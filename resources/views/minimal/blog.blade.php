@extends('minimal.layout')

@section('title', 'Style Journal — Voltix - Minimal')

@section('content')
    <!-- Hero Banner -->
    <section class="page_hero_banner color-scheme-5" style="position:relative;min-height:36rem;display:flex;align-items:center;overflow:hidden;background:#2b547e;">
        <img src="{{ \App\Support\MinimalCatalog::img('Rectangle_151016.png') }}" alt="Style Journal" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:center;">
        <div style="position:absolute;inset:0;background:rgba(0,0,0,0.22);"></div>
        <div class="container" style="position:relative;z-index:2;padding-block:6rem;">
            <h1 class="h1" style="color:#ffffff;font-size:clamp(2.8rem,4vw,4.8rem);margin:0;">STYLE JOURNAL</h1>
        </div>
    </section>

    <div class="container" style="padding-bottom:7rem;">
        <div class="breadcrumbs_wrapper breadcrumbs--left" role="navigation" aria-label="breadcrumbs" style="padding:2rem 0 3.6rem;">
            <ol class="breadcrumbs__list">
                <li class="breadcrumbs__item"><a class="breadcrumbs__link" href="{{ route('minimal.home') }}">Home</a></li>
                <li class="separator" aria-hidden="true">|</li>
                <li class="breadcrumbs__item"><span class="breadcrumbs__link" aria-current="page">News</span></li>
            </ol>
        </div>

        <div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:3rem;" class="minimal-blog-grid">
            @foreach ($posts as $post)
                <article style="display:flex;flex-direction:column;background:#ffffff;border-radius:8px;overflow:hidden;border:1px solid #ececef;">
                    <a href="{{ route('minimal.article', ['slug' => $blogSlug, 'article' => $post['slug']]) }}" style="display:block;aspect-ratio:4/3;overflow:hidden;">
                        <img src="{{ \App\Support\MinimalCatalog::img($post['image']) }}" alt="{{ $post['title'] }}" style="width:100%;height:100%;object-fit:cover;transition:transform .5s ease;">
                    </a>
                    <div style="padding:2.4rem;display:flex;flex-direction:column;flex:1;">
                        <div style="display:flex;align-items:baseline;gap:1rem;margin-bottom:1.2rem;">
                            <span class="h3" style="margin:0;">{{ $post['day'] }}</span>
                            <span style="font-size:1.3rem;color:#61676d;">{{ $post['month_year'] }}</span>
                        </div>
                        <h2 class="h4" style="margin-bottom:1.2rem;">
                            <a href="{{ route('minimal.article', ['slug' => $blogSlug, 'article' => $post['slug']]) }}" style="color:#26292c;text-decoration:none;">{{ $post['title'] }}</a>
                        </h2>
                        <p class="small-text" style="color:#5c6066;margin-bottom:2rem;flex:1;">{{ \Illuminate\Support\Str::limit($post['excerpt'], 140) }}</p>
                        <a href="{{ route('minimal.article', ['slug' => $blogSlug, 'article' => $post['slug']]) }}" class="btn_a" style="width:max-content;">READ ARTICLE</a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
@endsection
