@extends('minimal.layout')

@section('title', $post['title'] . ' — Voltix - Minimal')

@section('content')
    <div class="main_article_wrapper color-scheme-1" style="padding:4rem 0 7rem;">
        <div class="container">
            <div class="breadcrumbs_wrapper breadcrumbs--left" role="navigation" aria-label="breadcrumbs" style="padding:0 0 3rem;">
                <ol class="breadcrumbs__list">
                    <li class="breadcrumbs__item"><a class="breadcrumbs__link" href="{{ route('minimal.home') }}">Home</a></li>
                    <li class="separator" aria-hidden="true">|</li>
                    <li class="breadcrumbs__item"><a class="breadcrumbs__link" href="{{ route('minimal.blog', $blogSlug) }}">News</a></li>
                    <li class="separator" aria-hidden="true">|</li>
                    <li class="breadcrumbs__item"><span class="breadcrumbs__link" aria-current="page">{{ $post['title'] }}</span></li>
                </ol>
            </div>

            <div class="main_article_inner ma_l2" style="--ma-l2-sticky-top: 100px;">
                <div class="ma_l2_content">
                    <div class="main_article_main_content ma_l2_body">
                        <div class="main_article_main_content_inner rte">
                            {!! $post['body_html'] !!}
                        </div>
                    </div>
                </div>

                <aside class="ma_l2_aside ma_l2_aside_sticky">
                    <div class="ma_l2_aside_inner">
                        <div class="ma_l2_img">
                            <img src="{{ \App\Support\MinimalCatalog::img($post['image']) }}" alt="{{ $post['title'] }}">
                        </div>
                        <div class="ma_l2_date">
                            <span>{{ $post['date_full'] }}</span>
                        </div>
                        <h1 class="ma_l2_title">{{ $post['title'] }}</h1>
                        @if (!empty($post['tags']))
                            <div class="ma_l2_tags">
                                @foreach ($post['tags'] as $tag)
                                    <span>{{ $tag }}</span>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </aside>
            </div>

            @if (!empty($related))
                <div style="margin-top:6rem;padding-top:4rem;border-top:1px solid #ececef;">
                    <h2 class="h3" style="margin-bottom:2.4rem;">MORE FROM THE STYLE JOURNAL</h2>
                    <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:2.4rem;" class="minimal-blog-grid">
                        @foreach ($related as $rel)
                            <a href="{{ route('minimal.article', ['slug' => $blogSlug, 'article' => $rel['slug']]) }}" style="display:flex;gap:1.8rem;align-items:center;padding:1.6rem;background:#f3f3f6;border-radius:8px;text-decoration:none;color:#26292c;">
                                <img src="{{ \App\Support\MinimalCatalog::img($rel['image']) }}" alt="{{ $rel['title'] }}" style="width:12rem;height:9rem;object-fit:cover;border-radius:6px;flex-shrink:0;">
                                <div>
                                    <div style="font-size:1.2rem;color:#61676d;margin-bottom:0.4rem;">{{ $rel['date_full'] }}</div>
                                    <div style="font-size:1.6rem;font-weight:700;line-height:1.3;">{{ $rel['title'] }}</div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
