@extends('minimal.layout')

@section('title', 'About Us — Voltix - Minimal')

@section('content')
    <!-- Hero Banner -->
    <section class="page_hero_banner color-scheme-5" style="position:relative;min-height:36rem;display:flex;align-items:center;overflow:hidden;background:#2b547e;">
        <img src="{{ \App\Support\MinimalCatalog::img('Rectangle_607_14.png') }}" alt="About Us" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:center;">
        <div style="position:absolute;inset:0;background:rgba(0,0,0,0.16);"></div>
        <div class="container" style="position:relative;z-index:2;padding-block:6rem;">
            <h1 class="h1" style="color:#ffffff;font-size:clamp(2.8rem,4vw,4.8rem);margin:0;">ABOUT US</h1>
        </div>
    </section>

    <div class="container">
        <div class="breadcrumbs_wrapper breadcrumbs--center" role="navigation" aria-label="breadcrumbs" style="padding:2rem 0 4rem;">
            <ol class="breadcrumbs__list" style="justify-content:center;">
                <li class="breadcrumbs__item"><a class="breadcrumbs__link" href="{{ route('minimal.home') }}">Home</a></li>
                <li class="separator" aria-hidden="true">|</li>
                <li class="breadcrumbs__item"><span class="breadcrumbs__link" aria-current="page">About Us</span></li>
            </ol>
        </div>

        <!-- Asymmetric 3-Column Our Story -->
        <section style="padding:2rem 0 7rem;">
            <div style="display:grid;grid-template-columns:1fr 1.2fr 0.8fr;gap:4.5rem;align-items:center;" class="minimal-about-grid">
                <div style="border-radius:6px;overflow:hidden;">
                    <img src="{{ \App\Support\MinimalCatalog::img('Cinematic_Countryside_Tailoring_Duo_81f9be3a-dfd4-4ad6-9d9e-ce3079045a2a.png') }}" alt="Our Story Editorial" style="width:100%;aspect-ratio:4/5;object-fit:cover;">
                </div>
                <div>
                    <p style="font-size:1.25rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:#61676d;margin-bottom:1.2rem;">OUR STORY</p>
                    <h2 class="h2" style="margin-bottom:2rem;line-height:1.15;">STYLE MADE FOR EVERYDAY MOMENTS</h2>
                    <p class="small-text" style="color:#3e4248;margin-bottom:1.4rem;">Stylera Was Created With A Simple Idea: Clothing Should Feel Effortless, Versatile, And True To The Way You Live. From Everyday Essentials To Standout Seasonal Pieces, Each Collection Is Thoughtfully Designed To Bring Together Comfort, Modern Style, And Easy Wearability.</p>
                    <p class="small-text" style="color:#3e4248;margin-bottom:1.4rem;">We Focus On Clean Silhouettes, Considered Details, And Pieces That Can Move Naturally From Workdays To Weekends And Everything In Between. Whether You Are Building A Timeless Wardrobe, Refreshing Your Seasonal Style, Or Finding Something For A Special Occasion, Every Stylera Piece Is Made To Feel Relevant, Wearable, And Distinctly Yours.</p>
                    <p class="small-text" style="color:#3e4248;">Our Goal Is To Make Getting Dressed Simpler While Giving You More Ways To Express Your Personal Style.</p>
                </div>
                <div style="border-radius:6px;overflow:hidden;">
                    <img src="{{ \App\Support\MinimalCatalog::img('Rectangle_150865_2.png') }}" alt="Tailored Menswear" style="width:100%;aspect-ratio:3/4;object-fit:cover;">
                </div>
            </div>
        </section>

        <!-- Image Gallery: WEAR WHAT MOVES YOU -->
        <section style="padding:2rem 0 7rem;">
            <h2 class="h1" style="text-align:center;margin-bottom:4rem;">WEAR WHAT MOVES YOU</h2>
            <div style="display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:1.8rem;" class="minimal-about-gallery">
                @foreach (['Rectangle_150865_1_3513ad31-2334-4e7b-9836-ece7bddb3401.png', 'Rectangle_150944.png', 'bg_3.png', 'Rectangle_150865.png', 'bg.png'] as $idx => $imgName)
                    <div style="border-radius:8px;overflow:hidden;margin-top:{{ $idx % 2 === 1 ? '3.2rem' : '0' }};">
                        <img src="{{ \App\Support\MinimalCatalog::img($imgName) }}" alt="Wear What Moves You {{ $idx + 1 }}" style="width:100%;aspect-ratio:3/4;object-fit:cover;" loading="lazy">
                    </div>
                @endforeach
            </div>
        </section>
    </div>
@endsection
