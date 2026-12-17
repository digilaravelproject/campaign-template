@extends('minimal.layout')

@section('title', 'Collections — Voltix - Minimal')

@section('content')
    @php
        $perPage = 16;
        $page = max(1, (int) request('page', 1));
        $all = array_values($collections);
        $totalPages = max(1, (int) ceil(count($all) / $perPage));
        $page = min($page, $totalPages);
        $items = array_slice($all, ($page - 1) * $perPage, $perPage);
    @endphp

    <!-- Hero Banner -->
    <section class="page_hero_banner color-scheme-5" style="position:relative;min-height:36rem;display:flex;align-items:center;overflow:hidden;background:#2b547e;">
        <img src="{{ \App\Support\MinimalCatalog::img('Rectangle_151016.png') }}" alt="Style For Every Season" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:center;">
        <div style="position:absolute;inset:0;background:rgba(0,0,0,0.22);"></div>
        <div class="container" style="position:relative;z-index:2;padding-block:6rem;">
            <h1 class="h1" style="color:#ffffff;font-size:clamp(2.8rem,4vw,4.8rem);margin:0;">STYLE FOR EVERY SEASON</h1>
        </div>
    </section>

    <!-- Breadcrumb -->
    <div class="breadcrumbs_wrapper breadcrumbs--center" role="navigation" aria-label="breadcrumbs" style="padding:2rem 0 0;">
        <div class="container">
            <ol class="breadcrumbs__list" style="justify-content:center;">
                <li class="breadcrumbs__item"><a class="breadcrumbs__link" href="{{ route('minimal.home') }}">Home</a></li>
                <li class="separator" aria-hidden="true">|</li>
                <li class="breadcrumbs__item"><span class="breadcrumbs__link" aria-current="page">Collections</span></li>
            </ol>
        </div>
    </div>

    <!-- Collections Grid -->
    <section style="padding:4rem 0 7rem;">
        <div class="container">
            <div class="cl_grid" style="--cl-cols:4;--cl-cols-mobile:2;">
                @foreach ($items as $coll)
                    <div class="cl_card">
                        <a href="{{ route('minimal.collection', $coll['slug']) }}" class="cl_card_link">
                            <div class="cl_card_media cl_ratio--portrait" style="background:#f3f3f6;">
                                <img src="{{ \App\Support\MinimalCatalog::img($coll['image']) }}" alt="{{ $coll['title'] }}" loading="lazy">
                            </div>
                            <div class="cl_meta">
                                <span class="cl_meta_label">{{ $coll['title'] }}</span>
                                <span class="cl_meta_count">{{ $coll['count'] }}</span>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>

            @if ($totalPages > 1)
                <nav class="pagination_wrapper" aria-label="Pagination" style="margin-top:5rem;display:flex;justify-content:center;gap:0.8rem;">
                    @for ($p = 1; $p <= $totalPages; $p++)
                        <a
                            href="{{ route('minimal.collections', ['page' => $p]) }}"
                            class="btn_a {{ $p === $page ? '' : 'btn--secondary' }}"
                            style="padding:0.9rem 1.6rem;min-width:4.2rem;text-align:center;"
                        >{{ $p }}</a>
                    @endfor
                </nav>
            @endif
        </div>
    </section>
@endsection
