@extends('precious.layout')

@section('title', 'Our Promise & Story — Adorn Precious')
@section('description', 'Learn about Adorn Precious’s commitment to ethically sourced materials, sustainability, and timeless jewelry craftsmanship.')

@section('content')
    <section class="pr-about-hero">
        <img src="{{ \App\Support\PreciousCatalog::img('files/0_Woman_Portrait_3840x2160_4.jpg') }}" alt="Our Promise at Adorn Precious" class="pr-about-hero-bg">
        <div class="pr-about-hero-overlay"></div>
        <div class="pr-container pr-about-hero-content">
            <span class="pr-countdown-eyebrow">OUR STORY</span>
            <h1>Our Promise</h1>
            <p>We are committed to quality products that are manufactured ethically and sustainably. All of our pieces are traceable throughout the supply chain.</p>
        </div>
    </section>

    <section class="pr-section pr-about-commitments">
        <div class="pr-container">
            <h2 class="pr-sec-heading pr-text-center">Our Commitments</h2>
            <div class="pr-commitments-grid">
                <div class="pr-commitment-card">
                    <img src="{{ \App\Support\PreciousCatalog::img('files/Rectangle_42372.jpg') }}" alt="Ethically sourced jewelry" loading="lazy">
                    <h3>Ethically Sourced</h3>
                    <p>Our jewelry is crafted with integrity and respect for both people and the planet. Every gemstone and metal we use is ethically sourced from trusted suppliers who uphold fair labor practices and sustainable mining methods.</p>
                </div>
                <div class="pr-commitment-card">
                    <img src="{{ \App\Support\PreciousCatalog::img('files/Image_1_f0c27a50-a60d-48b8-84d1-cf2a3e933f32.jpg') }}" alt="Sustainability" loading="lazy">
                    <h3>Sustainability</h3>
                    <p>Sustainability is at the heart of everything we create. From the materials we choose to the methods we use, our goal is to craft jewelry that’s as kind to the Earth as it is beautiful to wear.</p>
                </div>
                <div class="pr-commitment-card">
                    <img src="{{ \App\Support\PreciousCatalog::img('files/Image_2_2f48177b-8e44-4821-9f93-c9ee9366fa56.jpg') }}" alt="Craftsmanship" loading="lazy">
                    <h3>Craftsmanship</h3>
                    <p>Every piece of our jewelry is a testament to timeless artistry and meticulous attention to detail. Our skilled artisans blend traditional techniques with modern design, ensuring each creation is as enduring as it is beautiful.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="pr-multicolumn-sec">
        <div class="pr-container">
            <div class="pr-multicolumn-grid">
                @foreach($valueColumns as $vc)
                    <div class="pr-multicolumn-item">
                        <div class="pr-multicolumn-icon">
                            <img src="{{ \App\Support\PreciousCatalog::img($vc['icon']) }}" alt="{{ $vc['title'] }}" loading="lazy">
                        </div>
                        <h3>{{ $vc['title'] }}</h3>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="pr-section pr-founder-sec">
        <div class="pr-container">
            <div class="pr-founder-grid">
                <div class="pr-founder-img">
                    <img src="{{ \App\Support\PreciousCatalog::img('files/two-sexy-beautiful-woman-friends-brunette_1_1_031c9e60-6ce8-45ce-9ed1-db4bb7675a53.jpg') }}" alt="From the Founder" loading="lazy">
                </div>
                <div class="pr-founder-text">
                    <span class="pr-faq-eyebrow">FROM THE FOUNDER</span>
                    <h2 class="pr-sec-heading">Handcrafted With Heart</h2>
                    <p>&ldquo;Fine jewelry has always been more than an adornment to me &mdash; it’s a way to express stories, emotions, and timeless beauty. I founded Adorn Precious to create pieces that celebrate individuality while honoring craftsmanship and integrity.&rdquo;</p>
                    <a href="{{ route('precious.collection', 'all') }}" class="pr-btn pr-btn-primary">Explore All Jewelry</a>
                </div>
            </div>
        </div>
    </section>
@endsection
