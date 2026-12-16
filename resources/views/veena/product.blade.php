@extends('veena.layout')
@php
$catalog=[
'relaxed-fit-pullover-hoodie'=>['Relaxed Fit Pullover Hoodie','hoodie-01.webp','Rs. 4,800.00','Rs. 5,200.00'],
'classic-crew-neck-t-shirt'=>['Classic Crew Neck T-Shirt','72dc3c33c7b1c0d0.jpg','Rs. 2,800.00','Rs. 3,200.00'],
'relaxed-fit-check-shirt'=>['Relaxed Fit Check Shirt','1980c125087ffa21.webp','Rs. 5,200.00','Rs. 6,100.00'],
'smart-leather-lace-shoes'=>['Smart Leather Lace Shoes','b4318ae6abc0f51a.webp','Rs. 8,400.00','Rs. 9,400.00'],
'classic-denim-trucker-jacket'=>['Classic Denim Trucker Jacket','cf30c4c193b14187.webp','Rs. 5,600.00','Rs. 6,600.00'],
'modern-classic-bucket-hat'=>['Modern Classic Bucket Hat','91937347f4ba392b.webp','Rs. 2,600.00','Rs. 3,400.00'],
'casual-unisex-baseball-cap'=>['Casual Unisex Baseball Cap','0c0a6929017785a4.webp','Rs. 2,100.00','Rs. 2,400.00'],
'zip-front-denim-jacket'=>['Zip Front Denim Jacket','4eef70d6c1c13f10.webp','Rs. 5,100.00','Rs. 6,200.00'],
'long-casual-hooded-coat'=>['Long Casual Hooded Coat','5f72fba28fe3b396.webp','Rs. 5,000.00',''],
'classic-long-hooded-coat'=>['Classic Long Hooded Coat','5f72fba28fe3b396.webp','Rs. 13,800.00','Rs. 14,100.00'],
'classic-crewneck-sweatshirt'=>['Classic Crewneck Sweatshirt','fa318c8d768a3f84.webp','Rs. 3,200.00','Rs. 3,700.00'],
'soft-touch-casual-tee'=>['Soft Touch Casual Tee','23c4352e26f2041a.webp','Rs. 2,200.00','Rs. 2,400.00']];
$product=$catalog[$slug]??[ucwords(str_replace('-',' ',$slug)),'ce7f78aa2f19c8e4.webp','Rs. 4,700.00','Rs. 5,200.00'];
[$name,$primaryImage,$basePrice,$comparePrice]=$product;
$isHoodie=$slug==='relaxed-fit-pullover-hoodie';
$alternateImages=[
 'classic-crew-neck-t-shirt'=>['72dc3c33c7b1c0d0.jpg','3c26d9bb4f968f2f.webp','6eaabb296f0a1eaf.webp','7280cd682fabb15c.webp'],
 'relaxed-fit-check-shirt'=>['1980c125087ffa21.webp','76e4c79516d22cd5.webp','1980c125087ffa21.webp','76e4c79516d22cd5.webp'],
 'smart-leather-lace-shoes'=>['b4318ae6abc0f51a.webp','b3f907af2d04fcea.webp','b4318ae6abc0f51a.webp','b3f907af2d04fcea.webp'],
 'classic-denim-trucker-jacket'=>['cf30c4c193b14187.webp','46754cac0e455d79.webp','cf30c4c193b14187.webp','46754cac0e455d79.webp'],
 'modern-classic-bucket-hat'=>['91937347f4ba392b.webp','8909b425dd8d8477.webp','91937347f4ba392b.webp','8909b425dd8d8477.webp'],
 'soft-touch-casual-tee'=>['23c4352e26f2041a.webp','a1a4263c4e4507cf.webp','23c4352e26f2041a.webp','a1a4263c4e4507cf.webp'],
];
$gallery=$isHoodie ? collect(range(1,16))->map(fn($i)=>'hoodie-'.str_pad($i,2,'0',STR_PAD_LEFT).'.webp')->all() : ($alternateImages[$slug]??array_fill(0,4,$primaryImage));
@endphp
@section('title',$name.' — Veena Theme Fashion')
@section('content')
<div class="product-breadcrumb page-width"><a href="{{ route('veena.home') }}">Home</a><span>›</span>{{ $name }}</div>
<section class="product-page page-width" data-product-page>
    <div class="product-gallery" data-gallery data-images='@json(array_map(fn($image)=>asset("veena-assets/$image"),$gallery))'>
        <div class="gallery-stage"><img data-main-product-image src="{{ asset('veena-assets/'.$gallery[0]) }}" alt="{{ $name }}"><button class="gallery-arrow gallery-prev" type="button" aria-label="Previous product image">‹</button><button class="gallery-arrow gallery-next" type="button" aria-label="Next product image">›</button><span class="gallery-count"><b>1</b> / {{ count($gallery) }}</span><button class="gallery-zoom" type="button" aria-label="Zoom product image">⌕</button></div>
        <div class="gallery-thumbs" aria-label="Product images">@foreach($gallery as $image)<button type="button" class="{{ $loop->first?'active':'' }}" data-gallery-index="{{ $loop->index }}"><img src="{{ asset('veena-assets/'.$image) }}" alt="{{ $name }} thumbnail {{ $loop->iteration }}"></button>@endforeach</div>
    </div>
    <aside class="product-info">
        <h1>{{ $name }}</h1>
        <div class="product-price"><strong data-product-price>{{ $basePrice }}</strong>@if($comparePrice)<del data-product-compare>{{ $comparePrice }}</del><span>SALE</span>@endif</div>
        @if($isHoodie)
        <div class="option color-option"><div>Color : <b data-selected-color>NavajoWhite</b></div><div class="color-options">
            <button class="active" type="button" style="--swatch:#ffdead" aria-label="NavajoWhite" data-variant-color="NavajoWhite" data-image-index="0" data-price="Rs. 4,800.00" data-compare="Rs. 5,200.00" data-stock="44"></button>
            <button type="button" style="--swatch:#800000" aria-label="Maroon" data-variant-color="Maroon" data-image-index="4" data-price="Rs. 4,700.00" data-compare="Rs. 5,700.00" data-stock="25"></button>
            <button type="button" style="--swatch:#556b2f" aria-label="DarkOliveGreen" data-variant-color="DarkOliveGreen" data-image-index="9" data-price="Rs. 4,700.00" data-compare="Rs. 5,200.00" data-stock="31"></button>
        </div></div>
        @else
        <div class="option color-option"><div>Color : <b data-selected-color>Chocolate</b></div><div class="color-options">
            @foreach([['Chocolate','#d2691e',0,44],['Forest Green','#126b24',1,31],['Sky Blue','#a9d9e9',2,28],['Royal Blue','#1717df',3,22]] as [$color,$hex,$index,$stock])<button class="{{ $loop->first?'active':'' }}" type="button" style="--swatch:{{ $hex }}" aria-label="{{ $color }}" data-variant-color="{{ $color }}" data-image-index="{{ $index }}" data-price="{{ $basePrice }}" data-compare="{{ $comparePrice }}" data-stock="{{ $stock }}"></button>@endforeach
        </div></div>
        @endif
        <div class="stock-wrap"><p class="stock">● &nbsp;In stock (<b data-stock-count>44</b> units), ready to be shipped</p><i data-stock-bar style="--stock:29%"></i></div>
        <button class="size-guide-link" type="button" data-open-size>Size guide</button>
        <div class="quantity-label">Quantity</div><div class="buy-row"><div class="quantity-picker"><button type="button" data-qty-minus>−</button><input data-quantity type="number" min="1" value="1" aria-label="Quantity"><button type="button" data-qty-plus>＋</button></div><button class="add-to-cart button dark add-cart" data-product="{{ $name }}" data-slug="{{ $slug }}" data-image="{{ asset('veena-assets/'.$gallery[0]) }}" data-price="{{ ((int) preg_replace('/\D/','',$basePrice))/100 }}" data-color="{{ $isHoodie ? 'NavajoWhite' : 'Chocolate' }}">Add To Cart</button></div>
        <a class="buy-now" href="{{ route('veena.checkout',['buy'=>$slug]) }}">Buy It Now</a>
        <p class="pickup">✓ &nbsp;Pickup available at <b>Shop location</b><small>Usually ready in 2 hours</small><button type="button" data-open="store" data-store-name="{{ $name }}">View store information</button></p>
        <div class="product-perks"><span><b>％</b>Daily deals</span><span><b>↩</b>Return policy</span><span><b>♜</b>secure payment</span><span><b>☵</b>Help center 24/7</span></div>
        <section class="offer-box"><h2>Available Offers</h2><p><b>Instant 10% Discount</b> On Win Banks Credit/Debit Cards EMI and CreditCard</p><p><b>Fastest Delivery Tomorrow</b> With Vip DealOrder within 1 hr 8 mins.</p></section>
        <section class="about-product"><h2>About The Product</h2><p>Designed for everyday comfort, this relaxed fit pullover hoodie delivers a laid-back feel with effortless style. Perfect for casual wear or layering, it’s a go-to essential for any season.</p><ul><li>Relaxed fit for easy, comfortable wear</li><li>Soft fabric ideal for all-day comfort</li><li>Pullover design for a clean, casual look</li></ul><p class="demo-note">This is a demonstration store. This demo product is not available for purchase. The product images have been taken from: <a href="https://www2.hm.com" target="_blank" rel="noopener">www2.hm.com</a></p></section>
        <details class="product-accordion"><summary>Product details <b>+</b></summary><div><p><strong>Women's Floral Maxi Dress:</strong><br>Elevate your summer style with our exquisite Floral Maxi Dress. Crafted with lightweight, breathable fabric, this dress effortlessly combines comfort with elegance.</p><p><strong>Men's Classic Leather Sneakers:</strong><br>Step into style with our Classic Leather Sneakers for men. These timeless kicks are crafted from premium leather, providing durability and a polished look.</p><p><strong>Cozy Knit Oversized Sweater:</strong><br>Embrace the chill in style with our Cozy Knit Oversized Sweater.</p></div></details>
        <details class="product-accordion"><summary>Shipping And Return <b>+</b></summary><div><p>For all orders exceeding a value of 100USD shipping is offered for free.</p><p>Returns will be accepted for up to 10 days of Customer’s receipt or tracking number on unworn items.</p><p>Otherwise, standard shipping charges apply. Check out our delivery Terms & Conditions for more details.</p></div></details>
    </aside>
</section>
<section class="product-copy-grid page-width reveal"><article><h3>Elegance Redefined</h3><p>Discover timeless fashion that seamlessly blends sophistication and modern flair. Our curated collection reflects a commitment to style, quality, and individuality, ensuring you make a statement with every ensemble.</p><a href="{{ route('veena.collection','accessories') }}">Explore Now →</a></article><article><h3>Effortless Casual Couture</h3><p>Experience the perfect blend of comfort with collection. From laid-back essentials to effortlessly chic pieces, redefine casual wear with fashion that allows you to express yourself without compromising on comfort.</p><a href="{{ route('veena.collection','all') }}">Check It Now →</a></article></section>
<section class="split-editorial product-split reveal"><a href="{{ route('veena.collection','mens') }}" class="editorial-card" style="--bg:url('{{ asset('veena-assets/e77fcc34d0534b53.webp') }}')"><div><span>New Arrival Collection</span><h3>Everyday Style</h3><p>Discover premium menswear designed for comfort, confidence, and modern fashion trends.</p><b>Shop Men’s Looks →</b></div></a><a href="{{ route('veena.collection','womens') }}" class="editorial-card" style="--bg:url('{{ asset('veena-assets/6f8e02f8b8b46d16.webp') }}')"><div><span>Trending Fashion Edit</span><h3>Modern Style</h3><p>Explore chic and timeless women’s fashion crafted to elevate your daily wardrobe.</p><b>Women’s Collection →</b></div></a></section>
<dialog class="image-zoom-dialog"><button type="button" aria-label="Close zoom">×</button><img src="{{ asset('veena-assets/'.$gallery[0]) }}" alt="{{ $name }} zoomed"></dialog>
<dialog class="size-dialog"><button type="button" aria-label="Close size guide">×</button><h2>Size guide</h2><table><tr><th>Size</th><th>Chest</th><th>Length</th></tr><tr><td>S</td><td>36–38</td><td>27</td></tr><tr><td>M</td><td>39–41</td><td>28</td></tr><tr><td>L</td><td>42–44</td><td>29</td></tr><tr><td>XL</td><td>45–47</td><td>30</td></tr></table></dialog>
@endsection
