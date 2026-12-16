@extends('veena.layout')
@section('title', 'Veena Theme Fashion')
@section('content')
    <section class="hero" aria-label="Featured collection">
        <div class="hero-slide is-active" style="--hero:url('{{ asset('veena-assets/bfb3bf19cb4df620.jpg') }}')">
            <div class="hero-content"><h1>Discover Signature<br>Look</h1><p>Whether you're looking for casual wear or high-end styles, find<br>inspiration to create your perfect look</p><a class="button light" href="{{ route('veena.collection','womens') }}">Shop Now</a></div>
        </div>
        <div class="hero-slide" style="--hero:url('{{ asset('veena-assets/4577c344031c33c7.jpg') }}')">
            <div class="hero-content"><p class="eyebrow">MODERN ESSENTIALS</p><h1>Style That Moves<br>With You</h1><p>Versatile looks crafted for confident days and effortless evenings.</p><a class="button light" href="{{ route('veena.collection','best-selling') }}">Explore Collection</a></div>
        </div>
        <div class="hero-slide" style="--hero:url('{{ asset('veena-assets/d9d67f2557aafa4e.jpg') }}')">
            <div class="hero-content"><p class="eyebrow">NEW SEASON</p><h1>Find Your<br>Everyday Icon</h1><p>Refresh your wardrobe with considered silhouettes and timeless color.</p><a class="button light" href="{{ route('veena.collection','all') }}">Discover More</a></div>
        </div>
        <button class="hero-arrow prev" type="button" aria-label="Previous slide">‹</button>
        <button class="hero-arrow next" type="button" aria-label="Next slide">›</button>
        <div class="hero-dots" role="tablist"><button class="is-active" aria-label="Slide 1"></button><button aria-label="Slide 2"></button><button aria-label="Slide 3"></button></div>
    </section>

    <section class="manifesto reveal" id="about">
        <p class="eyebrow">Style In Every Wear</p>
        <h2>Fashion Emerges As A Universal <a href="#collections">L a n g u a g e</a></h2>
        <a class="text-link" href="#collections">Explore More <span>↗</span></a>
    </section>

    <section class="dual-banners reveal">
        <a class="promo-card" href="{{ route('veena.collection','mens') }}" style="--bg:url('{{ asset('veena-assets/bc9feb5511d5ef1a.webp') }}')"><div><span>Up To 20% OFF</span><h3>Wear Your Vibe</h3><p>Upgrade your wardrobe with the latest collection.</p><b>Explore Now →</b></div></a>
        <a class="promo-card" href="{{ route('veena.collection','womens') }}" style="--bg:url('{{ asset('veena-assets/f0a55f983c91f9a1.webp') }}')"><div><span>New Arrivals</span><h3>Sustainable Style Hub</h3><p>Conscious Choices For A Better Future.</p><b>Know More →</b></div></a>
    </section>

    <section class="section-space reveal" id="collections">
        <div class="section-heading"><h2>Signature Style Collection</h2><a href="{{ route('veena.collection','all') }}">View all <span>→</span></a></div>
        <div class="collection-row horizontal-scroll">
            @php
                $collections = [
                    ['1119091995baf7c2.webp','casual','Casual Jackets'],['2a7b40cbf02eaa2e.webp','accessories','Summer Hats'],['794360ccd1ed10de.webp','bags','Leather Bags'],
                    ['9158f1a24b1ef837.webp','shoes','Formal Shoes'],['a48b37478c15dabc.webp','mens-jacket',"Men's Jacket"],['6ab1a53858d2857a.webp','t-shirt','Casual Tees']
                ];
            @endphp
            @foreach($collections as [$image,$slug,$title])
                <a class="collection-card" href="{{ route('veena.collection',$slug) }}"><img src="{{ asset('veena-assets/'.$image) }}" alt="{{ $title }}"><h3>{{ $title }}</h3><span>Shop now ↗</span></a>
            @endforeach
        </div>
    </section>

    <section class="products-section reveal" id="products">
        <div class="section-heading"><h2>Modern Style Collection</h2><a href="{{ route('veena.collection','mens') }}">See all products <span>→</span></a></div>
        <div class="products-layout">
            <a class="product-feature" href="{{ route('veena.collection','womens-shirt') }}" style="--bg:url('{{ asset('veena-assets/3fe5b508946e4cfd.jpg') }}')"><div><span>• &nbsp; Women's Apparel</span><h3>Exclusive Best & New<br>Arrivals Collection</h3><b>Explore →</b></div></a>
            <div class="product-grid">
                @php
                    $products = [
                        ['ce7f78aa2f19c8e4.webp','relaxed-fit-pullover-hoodie','Relaxed Fit Pullover Hoodie','From Rs. 4,700.00','Rs. 5,200.00','9% off'],
                        ['72dc3c33c7b1c0d0.jpg','classic-crew-neck-t-shirt','Classic Crew Neck T-Shirt','From Rs. 2,700.00','',''],
                        ['1980c125087ffa21.webp','relaxed-fit-check-shirt','Relaxed Fit Check Shirt','From Rs. 5,200.00','Rs. 6,100.00','14% off'],
                        ['b4318ae6abc0f51a.webp','smart-leather-lace-shoes','Smart Leather Lace Shoes','From Rs. 8,400.00','Rs. 9,400.00','10% off'],
                        ['cf30c4c193b14187.webp','classic-denim-trucker-jacket','Classic Denim Trucker Jacket','From Rs. 5,600.00','Rs. 6,500.00','13% off']
                    ];
                @endphp
                @foreach($products as [$image,$slug,$title,$price,$old,$sale])
                    <article class="product-card">
                        <a class="product-image" href="{{ route('veena.product',$slug) }}"><img src="{{ asset('veena-assets/'.$image) }}" alt="{{ $title }}">@if($sale)<span class="sale">{{ $sale }}</span>@endif<button type="button" class="quick-view" data-product="{{ $title }}">Quick look</button></a>
                        @php $swatchImages=$slug==='relaxed-fit-pullover-hoodie'?['hoodie-01.webp','hoodie-05.webp','hoodie-10.webp']:[$image,$image,$image]; @endphp
                        <div class="swatches">@foreach($swatchImages as $si=>$swatchImage)<button type="button" class="card-swatch {{ $si===0?'active':'' }}" style="--swatch:{{ ['#ffdead','#800000','#556b2f'][$si] }}" data-image="{{ asset('veena-assets/'.$swatchImage) }}" aria-label="Preview color {{ $si+1 }}"></button>@endforeach</div><h3><a href="{{ route('veena.product',$slug) }}">{{ $title }}</a></h3><p>{{ $price }} @if($old)<del>{{ $old }}</del>@endif</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="marquee" aria-label="Shop categories"><div class="marquee-track"><span>WOMEN'S CLOTHING COLLECTION <b>EXPLORE ↗</b></span><span>NEW COLLECTION <b>GRAB THIS OFFER ↗</b></span><span>MEN'S CLOTHING COLLECTION <b>EXPLORE ↗</b></span><span>WOMEN'S CLOTHING COLLECTION <b>EXPLORE ↗</b></span><span>NEW COLLECTION <b>GRAB THIS OFFER ↗</b></span><span>MEN'S CLOTHING COLLECTION <b>EXPLORE ↗</b></span></div></section>

    <section class="split-editorial reveal" id="mens">
        <a href="{{ route('veena.collection','mens') }}" class="editorial-card" style="--bg:url('{{ asset('veena-assets/e77fcc34d0534b53.webp') }}')"><div><span>• &nbsp; Men's</span><h3>Introducing Our Timeless Style for Every Occasion</h3><b>View Insights →</b></div></a>
        <a href="{{ route('veena.collection','womens') }}" class="editorial-card" id="womens" style="--bg:url('{{ asset('veena-assets/6f8e02f8b8b46d16.webp') }}')"><div><span>• &nbsp; Women's</span><h3>Elevate Your Wardrobe With Our Women's Clothing Collection</h3><b>Explore Trends →</b></div></a>
    </section>

    <section class="countdown reveal"><div><h2>Our Women's Clothing Collection.</h2><p>Where fashion meets flair, and every outfit becomes a statement.</p><a class="text-link" href="{{ route('veena.collection','womens') }}">View All →</a></div><div class="timer" aria-label="Offer countdown"><div><strong data-time="days">15</strong><span>Days</span></div><b>:</b><div><strong data-time="hours">07</strong><span>Hours</span></div><b>:</b><div><strong data-time="minutes">15</strong><span>Mins</span></div><b>:</b><div><strong data-time="seconds">35</strong><span>Sec</span></div></div></section>

    <section class="collage reveal">
        <div class="collage-media"><video muted loop playsinline poster="{{ asset('veena-assets/b1c27d29296452fd.jpg') }}"><source src="{{ asset('veena-assets/7d7decc33f93ae64.mp4') }}" type="video/mp4"></video><button type="button" class="play-button" aria-label="Play video">▶</button></div>
        <a class="collage-main" href="#products" style="--bg:url('{{ asset('veena-assets/f3fb9f5aaecd07ab.webp') }}')"><div><h3>Elevate Your Everyday Style</h3><p>Discover premium essentials designed for comfort, confidence, and timeless appeal.</p><b>Shop Now →</b></div></a>
        <a class="collage-small" href="#products" style="--bg:url('{{ asset('veena-assets/9e958a3b6fd0c3b7.webp') }}')"><div><h3>Layered Comfort</h3><p>Lightweight outerwear designed for effortless style.</p><b>Explore Now →</b></div></a>
        <a class="collage-small" href="#collections" style="--bg:url('{{ asset('veena-assets/fc3fa9ee14bd62d5.jpg') }}')"><div><h3>Everyday Carry</h3><p>Timeless bags that blend everyday function.</p><b>View Collection →</b></div></a>
    </section>

    <section class="offer-products reveal" id="all-products">
        <div class="offer-column"><div class="section-heading"><h2>Best Collection</h2><a href="#products">View all →</a></div><div class="mini-products">
            <article><img src="{{ asset('veena-assets/4d3b7b4094aeb5bf.webp') }}" alt="Relaxed Fit Pullover Hoodie"><h3>Relaxed Fit Pullover Hoodie</h3><p>From Rs. 4,700.00 <del>Rs. 5,200.00</del></p><button class="add-cart" data-product="Relaxed Fit Pullover Hoodie">＋</button></article>
            <article><img src="{{ asset('veena-assets/91937347f4ba392b.webp') }}" alt="Modern Classic Bucket Hat"><h3>Modern Classic Bucket Hat</h3><p>From Rs. 2,600.00</p><button class="add-cart" data-product="Modern Classic Bucket Hat">＋</button></article>
            <article><img src="{{ asset('veena-assets/0c0a6929017785a4.webp') }}" alt="Casual Unisex Baseball Cap"><h3>Casual Unisex Baseball Cap</h3><p>From Rs. 2,100.00</p><button class="add-cart" data-product="Casual Unisex Baseball Cap">＋</button></article>
        </div></div>
        <div class="offer-column"><div class="section-heading"><h2>New Collection</h2><a href="#products">View all →</a></div><div class="mini-products">
            <article><img src="{{ asset('veena-assets/a53f85f24acaaf28.webp') }}" alt="Classic Denim Trucker Jacket"><h3>Classic Denim Trucker Jacket</h3><p>From Rs. 5,600.00 <del>Rs. 6,500.00</del></p><button class="add-cart" data-product="Classic Denim Trucker Jacket">＋</button></article>
            <article><img src="{{ asset('veena-assets/4eef70d6c1c13f10.webp') }}" alt="Zip Front Denim Jacket"><h3>Zip Front Denim Jacket</h3><p>From Rs. 5,100.00</p><button class="add-cart" data-product="Zip Front Denim Jacket">＋</button></article>
            <article><img src="{{ asset('veena-assets/5f72fba28fe3b396.webp') }}" alt="Long Casual Hooded Coat"><h3>Long Casual Hooded Coat</h3><p>Rs. 5,000.00</p><button class="add-cart" data-product="Long Casual Hooded Coat">＋</button></article>
        </div></div>
    </section>

    <section class="features reveal" id="features">
        <article><span>✦</span><div><h3>Daily Deals</h3><p>That bring a touch of excitement to your everyday shopping experience.</p></div></article>
        <article><span>↩</span><div><h3>Return Shipping</h3><p>Customer covers return shipping costs unless the item received is damaged.</p></div></article>
        <article><span>◇</span><div><h3>Secure Payment</h3><p>We accept a variety of secure payment methods, including major credit cards.</p></div></article>
        <article><span>?</span><div><h3>Help Center</h3><p>Get help with orders, shipping, returns, and product information.</p></div></article>
    </section>

    <section class="lookbook reveal" id="lookbook">
        <a href="{{ route('veena.collection','mens') }}" class="lookbook-card" style="--bg:url('{{ asset('veena-assets/ea5bd1b33ea94c82.jpg') }}')"><div><h3>Modern Street Style</h3><p>Upgrade your wardrobe with clean, versatile pieces built for comfort and bold everyday looks.</p><b>Shop Men's Wear →</b></div></a>
        <a href="{{ route('veena.collection','womens') }}" class="lookbook-card" style="--bg:url('{{ asset('veena-assets/16bf66cec4724936.jpg') }}')"><div><h3>Elegant Everyday Style</h3><p>Refined silhouettes and timeless accessories crafted to elevate your daily fashion.</p><b>Shop Women's Collection →</b></div></a>
    </section>

    <section class="brand-strip"><span>VEENA</span><span>OUTFIT</span><span>STYLE</span><span>FASHION</span><span>MODERN</span></section>

    <section class="belief reveal" style="--bg:url('{{ asset('veena-assets/e5c240b18908ec9a.webp') }}')"><div><span>Trending New Arrivals</span><h2>We Believe In The Power Of Fashion</h2><p>fashion emerges as the universal language that speaks volumes without words.</p><a class="button light" href="{{ route('veena.collection','latest-styles') }}">Show More</a></div></section>

    <section class="testimonials reveal"><div class="section-heading"><h2>Trusted By Customers</h2><div class="slider-controls"><button type="button" class="testimonial-prev">←</button><button type="button" class="testimonial-next">→</button></div></div><div class="testimonial-track">
        <blockquote class="is-active"><div class="stars">★★★★★</div><p>“The quality exceeded my expectations. The fabric feels premium and comfortable, the fit is perfect, and delivery was fast.”</p><footer><img src="{{ asset('veena-assets/21e9cc86de7c8f4c.jpg') }}" alt="Aarav M."><span><b>Aarav M.</b>Fashion Enthusiast</span></footer></blockquote>
        <blockquote><div class="stars">★★★★★</div><p>“The styles look exactly like the photos, and the sizing guide was accurate. Shopping was simple, and everything arrived beautifully packaged.”</p><footer><img src="{{ asset('veena-assets/63ba07534b382334.jpg') }}" alt="James H."><span><b>James H.</b>Verified Customer</span></footer></blockquote>
        <blockquote><div class="stars">★★★★★</div><p>“Great selection, excellent quality, and responsive customer support. Every purchase has been a wonderful experience.”</p><footer><img src="{{ asset('veena-assets/5e73d9f28d9a6a4c.jpg') }}" alt="Sarah M."><span><b>Sarah M.</b>Verified Customer</span></footer></blockquote>
    </div></section>

    <section class="journal section-space reveal" id="journal"><div class="section-heading"><h2>The Style Journal</h2><a href="{{ route('veena.blog') }}">Read all →</a></div><div class="journal-grid">
        @php
            $articles = [
                ['e0b52684668eb017.jpg','the-fashion-pieces-for-womens-wardrobe',"The Fashion Pieces For Women's Wardrobe",'March 21, 2026'],
                ['255e326f99c22e3f.jpg','most-fashionable-accessories','The Most Fashionable Accessories Of The Season','March 21, 2026'],
                ['f50294a71f000e83.jpg','most-stylish-womens-fashion','Most Stylish Womens Fashion Of The Year','February 21, 2026']
            ];
        @endphp
        @foreach($articles as [$image,$slug,$title,$date])<article><a href="{{ route('veena.article',$slug) }}"><img src="{{ asset('veena-assets/'.$image) }}" alt="{{ $title }}"></a><div class="tags">Accessories &nbsp; Fashion</div><h3><a href="{{ route('veena.article',$slug) }}">{{ $title }}</a></h3><p>Publish by: Webibazaar Support &nbsp; When it comes to building a versatile and stylish wardrobe...</p><div><a href="{{ route('veena.article',$slug) }}">Read More →</a><time>{{ $date }}</time></div></article>@endforeach
    </div></section>

    <section class="faq reveal" id="faq"><div class="faq-intro"><h2>Frequently Asked Questions</h2><p>Find answers to the most common questions about orders, shipping, returns, and more.</p></div><div class="accordion">
        @php
            $faqs = [
                ['How can I track my order?',"Once your order has been processed and shipped, you will receive a confirmation email with a tracking number. You can use this tracking number to monitor the status and location of your package."],
                ['What is your return policy?',"We offer a hassle-free return policy. If you're not completely satisfied with your purchase, you can return it within 30 days for a full refund or exchange."],
                ['Are the product images accurate representations of the items?','Yes, we strive to provide accurate and high-quality images of our products. Colors may vary slightly due to differences in monitor settings.'],
                ['How do I determine my size?','Please refer to our detailed size guide available on each product page. Measurements may vary by product.'],
                ['What payment methods do you accept?','We accept major credit cards, PayPal, and other secure payment options.']
            ];
        @endphp
        @foreach($faqs as $i => [$question,$answer])<details @if($i===0) open @endif><summary><span>{{ $i+1 }}. {{ $question }}</span><b></b></summary><p>{{ $answer }}</p></details>@endforeach
    </div></section>
@endsection
