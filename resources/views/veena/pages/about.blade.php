@extends('veena.layout')
@section('title','About Us — Veena Theme Fashion')
@section('content')
@include('veena.partials.breadcrumb',['title'=>'About us'])
<section class="about-story page-width reveal">
    <div class="about-image"><img src="{{ asset('veena-assets/about-story.jpg') }}" alt="Our fashion story"></div>
    <div><p class="eyebrow">ABOUT OUTFIT</p><h2>Our Story</h2><p>Pair text with an image to focus on your chosen product, collection, or blog post. Add details on availability, style, or even provide a review.</p><div class="stylist-signoff"><img src="{{ asset('veena-assets/about-stylist.jpg') }}" alt="Emma Thompson"><div><h3>Emma Thompson</h3><span>Fashion Stylist</span></div></div></div>
</section>
<section class="about-counters reveal"><div><strong data-count="10">0</strong><span>Years of experience</span></div><div><strong data-count="25">0</strong><span>Happy customers</span></div><div><strong data-count="150">0</strong><span>Products in stock</span></div><div><strong data-count="99">0</strong><span>Score on ecommerce</span></div></section>
<section class="about-reviews page-width reveal"><div class="section-heading"><div><p class="eyebrow">REAL STORIES</p><h2>Our Customers Review</h2></div><div class="slider-controls"><button type="button" class="review-prev">←</button><button type="button" class="review-next">→</button></div></div><div class="review-grid">
@foreach([['Emma Watson','Fashion Blogger','Absolutely love the trendy collection! The quality is unmatched, and each piece tells a unique style story. My followers cannot get enough.'],['James Harper','Fashion Editor','A beautifully curated range with premium details and easy-to-wear silhouettes. Every new drop feels considered and fresh.'],['Sarah Mitchell','Stylist','The fit, fabric, and finish are consistently excellent. These are versatile pieces I confidently recommend to clients.'],['Alex Rodriguez','Fashion Enthusiast','Fast delivery, excellent support, and products that look just like the photographs. A genuinely enjoyable shopping experience.'],['Grace Turner','Influencer','Outfit makes everyday dressing feel exciting. The collections are current without losing their timeless appeal.']] as $i=>$review)
<blockquote class="{{ $i < 3 ? 'is-active' : '' }}"><div class="stars">★★★★★</div><p>“{{ $review[2] }}”</p><footer><img src="{{ asset('veena-assets/'.(['21e9cc86de7c8f4c.jpg','63ba07534b382334.jpg','5e73d9f28d9a6a4c.jpg'][$i%3])) }}" alt="{{ $review[0] }}"><span><b>{{ $review[0] }}</b>{{ $review[1] }}</span></footer></blockquote>
@endforeach
</div></section>
@endsection
