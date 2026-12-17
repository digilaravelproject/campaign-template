@extends('minimal.layout')

@section('title', 'FAQs — Voltix - Minimal')

@section('content')
    <!-- Hero Banner -->
    <section class="page_hero_banner color-scheme-5" style="position:relative;min-height:36rem;display:flex;align-items:center;overflow:hidden;background:#2b547e;">
        <img src="{{ \App\Support\MinimalCatalog::img('Rectangle_607_14.png') }}" alt="FAQs" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:center;">
        <div style="position:absolute;inset:0;background:rgba(0,0,0,0.16);"></div>
        <div class="container" style="position:relative;z-index:2;padding-block:6rem;">
            <h1 class="h1" style="color:#ffffff;font-size:clamp(2.8rem,4vw,4.8rem);margin:0 0 0.8rem;">FAQS</h1>
            <p class="small-text" style="color:#ffffff;margin:0;">Frequently Asked Questions</p>
        </div>
    </section>

    <div class="container" style="padding-bottom:7rem;">
        <div class="breadcrumbs_wrapper breadcrumbs--center" role="navigation" aria-label="breadcrumbs" style="padding:2rem 0 4rem;">
            <ol class="breadcrumbs__list" style="justify-content:center;">
                <li class="breadcrumbs__item"><a class="breadcrumbs__link" href="{{ route('minimal.home') }}">Home</a></li>
                <li class="separator" aria-hidden="true">|</li>
                <li class="breadcrumbs__item"><span class="breadcrumbs__link" aria-current="page">FAQs</span></li>
            </ol>
        </div>

        @foreach ($groups as $gIdx => $group)
            <div class="minimal-faq-group">
                <h2 class="h2">{{ $group['title'] }}</h2>
                @foreach ($group['items'] as $iIdx => $item)
                    <div class="minimal-faq-item {{ $gIdx === 0 && $iIdx === 0 ? 'is-open' : '' }}" data-faq-item>
                        <button type="button" class="minimal-faq-btn" data-faq-toggle aria-expanded="{{ $gIdx === 0 && $iIdx === 0 ? 'true' : 'false' }}">
                            <span>{{ $item['q'] }}</span>
                            <span class="minimal-faq-icon">{{ $gIdx === 0 && $iIdx === 0 ? '−' : '+' }}</span>
                        </button>
                        <div class="minimal-faq-ans">
                            <p>{{ $item['a'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        @endforeach
    </div>
@endsection
