<div class="drawer-overlay" hidden></div>
<section class="search-overlay" id="search-drawer" aria-hidden="true">
    <div class="search-top"><form class="search-form"><label><span>Search For Products...</span><input type="search" aria-label="Search products"><button class="search-clear" type="button" aria-label="Clear search">×</button></label><button class="search-submit" type="submit" aria-label="Submit search">⌕</button></form><button class="drawer-close search-close" aria-label="Close search">×</button></div>
    <div class="search-content">
        <div class="popular-searches"><h2>Most Searches</h2><a href="{{ route('veena.collection','womens') }}">Women</a><a href="{{ route('veena.collection','mens') }}">Men</a><a href="{{ route('veena.collection','accessories') }}">Accessories</a></div>
        <div class="search-columns">
            <section><header><h2>Most Popular Products</h2><a href="{{ route('veena.collection','all') }}">See All Products</a></header>@foreach([['ce7f78aa2f19c8e4.webp','relaxed-fit-pullover-hoodie','Relaxed Fit Pullover Hoodie','4,700.00','5,200.00'],['91937347f4ba392b.webp','modern-classic-bucket-hat','Modern Classic Bucket Hat','2,600.00','3,300.00'],['0c0a6929017785a4.webp','casual-unisex-baseball-cap','Casual Unisex Baseball Cap','2,100.00','2,400.00']] as [$image,$slug,$name,$price,$old])<a class="search-product" href="{{ route('veena.product',$slug) }}"><span><em>Sale</em><img src="{{ asset('veena-assets/'.$image) }}" alt="{{ $name }}"></span><div>{{ $name }}<b>From Rs. {{ $price }} <del>Rs. {{ $old }}</del></b></div></a>@endforeach</section>
            <section><header><h2>Most Popular Categories</h2><a href="{{ route('veena.collection','all') }}">See All Categories</a></header><div class="search-categories">@foreach([['1119091995baf7c2.webp','accessories','Accessories'],['794360ccd1ed10de.webp','bags','Bags'],['a48b37478c15dabc.webp','best-selling','Best Selling'],['6f8e02f8b8b46d16.webp','womens','Women'],['e77fcc34d0534b53.webp','mens','Men'],['23c4352e26f2041a.webp','t-shirt','T shirts']] as [$image,$slug,$label])<a href="{{ route('veena.collection',$slug) }}"><img src="{{ asset('veena-assets/'.$image) }}" alt="{{ $label }}"><b>{{ $label }}</b></a>@endforeach</div></section>
            <section><header><h2>Blog Posts</h2><a href="{{ route('veena.blog') }}">See All Blog Posts</a></header>@foreach([['03a9ddd4c426b136.jpg','fashion-pieces-womens-wardrobe',"The Fashion Pieces For Women's Wardrobe"],['053aa6eac49d82ca.jpg','fashionable-accessories','The Most Fashionable Accessories Of The Season'],['12dec4956e488c25.jpg','womens-fashion-year','Most Stylish Womens Fashion Of The Year']] as [$image,$slug,$title])<a class="search-blog" href="{{ route('veena.article',$slug) }}"><img src="{{ asset('veena-assets/'.$image) }}" alt="{{ $title }}"><span>{{ $title }}</span></a>@endforeach</section>
        </div>
    </div>
</section>

<aside class="drawer cart-drawer" id="cart-drawer" aria-hidden="true">
    <div class="cart-recommendations" aria-label="Recommended products">
        <div class="recommendation-heading"><h3>You might like</h3></div>
        @foreach([['91937347f4ba392b.webp','modern-classic-bucket-hat','Modern Classic Bucket Hat','2600'],['0c0a6929017785a4.webp','casual-unisex-baseball-cap','Casual Unisex Baseball Cap','2100']] as [$image,$slug,$name,$price])
            <article><a href="{{ route('veena.product',$slug) }}"><img src="{{ asset('veena-assets/'.$image) }}" alt="{{ $name }}"><h4>{{ $name }}</h4><p>Rs. {{ number_format((int)$price,2) }}</p></a><button type="button" class="recommend-add add-cart" data-product="{{ $name }}" data-slug="{{ $slug }}" data-image="{{ asset('veena-assets/'.$image) }}" data-price="{{ $price }}" data-color="Default">Add To Cart</button></article>
        @endforeach
    </div>
    <div class="cart-drawer-main">
        <header class="cart-drawer-head"><div><h2>Shopping cart (<span data-cart-heading-count>0</span>)</h2><p>Spent more <b data-free-shipping>Rs. 20,000.00</b> extra for free shipping!</p></div><button class="drawer-close" aria-label="Close cart">×</button><div class="shipping-bar"><i data-shipping-progress></i></div></header>
        <div class="cart-drawer-body">
            <div class="cart-timer" aria-label="Cart offer countdown"><span><b>00</b>Days</span><i>:</i><span><b>12</b>Hours</span><i>:</i><span><b>34</b>Mins</span><i>:</i><span><b>56</b>Sec</span></div>
            <div class="cart-items"><p class="empty-cart">Your cart is currently empty.</p></div>
        </div>
        <footer class="cart-drawer-footer"><button class="cart-note" type="button">Order special instructions <span>⌄</span></button><div class="cart-summary"><span>Subtotal (<b data-cart-summary-count>0</b>)</span><b data-cart-subtotal>Rs. 0.00</b></div><div class="cart-actions"><a class="button dark view-cart" href="{{ route('veena.cart') }}">View Cart</a><a class="button checkout" href="{{ route('veena.checkout') }}">Checkout</a></div><div class="payment-chips" aria-label="Accepted payment methods"><span>VISA</span><span>●●</span><span>AMEX</span><span>Pay</span><span>DISCOVER</span></div></footer>
    </div>
</aside>
<aside class="drawer store-drawer" id="store-drawer" aria-hidden="true"><button class="drawer-close" aria-label="Close">×</button><h2 data-store-product>Product availability</h2><hr><h3>Shop location</h3><p class="store-ready">✓ <span>Pickup available, usually ready in 2 hours</span></p><address>Winter Infotech<br>403 Amora Arcade<br>394105 Surat GJ<br>India</address></aside>
<div class="toast" role="status" aria-live="polite"></div>
<button class="scroll-progress" type="button" aria-label="Scroll to top"><span>⌃</span></button>
