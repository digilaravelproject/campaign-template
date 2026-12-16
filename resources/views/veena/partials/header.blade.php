@if(request()->routeIs('veena.home'))
<div class="announcement">
    <button type="button" aria-label="Previous announcement">‹</button>
    <div class="announcement-track"><span>Free shipping on orders $50+.</span><span>Flash Sale: Save Big 24 Hours!</span></div>
    <button type="button" aria-label="Next announcement">›</button>
</div>
@endif

@php
    $groups = [
        'Best Selling' => [['accessories','Accessories'],['womens-shirt',"Women's Jacket"],['mens-jacket',"Men's Jacket"],['t-shirt','T shirt']],
        'Bags' => [['handbags','Handbags'],['leather-purse','Leather Purse'],['travel-bags','Travel Bags'],['belt-bags','Belt Bags']],
        'Jackets' => [['bomber','Bomber'],['casual','Casual'],['denim','Denim'],['leather','Leather']],
        'T-Shirts' => [['high-neck-t-shirt','High Neck T-Shirt'],['polo-t-shirt','Polo T-Shirt'],['stylish-v-neck','Stylish V-Neck'],['crew-neck','Crew Neck']],
    ];
    $mensProducts = [
        ['ce7f78aa2f19c8e4.webp','hoodie-01.webp','relaxed-fit-pullover-hoodie','Relaxed Fit Pullover Hoodie','Rs. 4,700.00','Rs. 5,200.00',true],
        ['72dc3c33c7b1c0d0.jpg','3c26d9bb4f968f2f.webp','classic-crew-neck-t-shirt','Classic Crew Neck T-Shirt','Rs. 2,700.00','',false],
        ['1980c125087ffa21.webp','76e4c79516d22cd5.webp','relaxed-fit-check-shirt','Relaxed Fit Check Shirt','Rs. 5,200.00','Rs. 6,100.00',true],
        ['b4318ae6abc0f51a.webp','b3f907af2d04fcea.webp','smart-leather-lace-shoes','Smart Leather Lace Shoes','Rs. 8,400.00','Rs. 9,400.00',true],
        ['cf30c4c193b14187.webp','6ab1a53858d2857a.webp','classic-denim-trucker-jacket','Classic Denim Trucker Jacket','Rs. 5,600.00','Rs. 6,500.00',true],
    ];
    $womensProducts = [
        ['9677c932c8a95434.webp','9158f1a24b1ef837.webp','ribbed-stretch-hair-band','Ribbed Stretch Hair Band','Rs. 900.00','Rs. 1,200.00',true],
        ['91937347f4ba392b.webp','8909b425dd8d8477.webp','modern-classic-bucket-hat','Modern Classic Bucket Hat','Rs. 2,600.00','Rs. 3,300.00',true],
        ['23c4352e26f2041a.webp','a1a4263c4e4507cf.webp','soft-touch-casual-tee','Soft Touch Casual Tee','Rs. 2,200.00','Rs. 2,400.00',true],
        ['4eef70d6c1c13f10.webp','554a9c56a7ce4b2e.webp','clean-cut-office-shirt','Clean Cut Office Shirt','Rs. 6,100.00','Rs. 7,500.00',true],
        ['5f72fba28fe3b396.webp','f3fb9f5aaecd07ab.webp','classic-long-hooded-coat','Classic Long Hooded Coat','Rs. 13,800.00','Rs. 14,100.00',true],
    ];
@endphp
<header class="site-header" id="top">
    <button class="mobile-toggle" type="button" aria-label="Open menu" aria-expanded="false">☰</button>
    <nav class="primary-nav" aria-label="Primary navigation">
        <div class="nav-dropdown nav-mega">
            <button type="button" aria-expanded="false">Trends @include('veena.partials.caret')</button>
            <div class="dropdown-panel mega-panel">
                <div class="mega-links">@foreach($groups as $heading => $links)<div><h3>{{ $heading }}</h3>@foreach($links as [$slug,$label])<a href="{{ route('veena.collection',$slug) }}">{{ $label }}</a>@endforeach</div>@endforeach</div>
                <div class="mega-gallery">
                    @foreach([['1119091995baf7c2.webp','accessories','Accessories'],['794360ccd1ed10de.webp','belt-bags','Belt Bags'],['a48b37478c15dabc.webp','mens-jacket','Jackets'],['23c4352e26f2041a.webp','t-shirt','T shirt']] as [$image,$slug,$label])
                        <a href="{{ route('veena.collection',$slug) }}"><span><img src="{{ asset('veena-assets/'.$image) }}" alt="{{ $label }}"></span><b>{{ $label }}</b></a>
                    @endforeach
                </div>
            </div>
        </div>
        @foreach([["Men's",'mens',$mensProducts],["Women's",'womens',$womensProducts]] as [$label,$collection,$products])
            <div class="nav-dropdown nav-products">
                <button type="button" aria-expanded="false">{{ $label }} @include('veena.partials.caret')</button>
                <div class="dropdown-panel product-menu"><div class="menu-title"><h3>{{ $label }} essentials</h3><a href="{{ route('veena.collection',$collection) }}">View all →</a></div><div class="menu-product-grid">
                    @foreach($products as [$image,$hover,$slug,$title,$price,$old,$sale])<a href="{{ route('veena.product',$slug) }}">@if($sale)<em class="menu-sale">Sale</em>@endif<span class="menu-product-media"><img src="{{ asset('veena-assets/'.$image) }}" data-primary="{{ asset('veena-assets/'.$image) }}" data-hover="{{ asset('veena-assets/'.$hover) }}" alt="{{ $title }}"></span><b>{{ $title }}</b><small>From {{ $price }} @if($old)<del>{{ $old }}</del>@endif</small></a>@endforeach
                </div></div>
            </div>
        @endforeach
        <div class="nav-dropdown nav-mega">
            <button type="button" aria-expanded="false">Latest Styles @include('veena.partials.caret')</button>
            <div class="dropdown-panel mega-panel latest-panel">
                <div class="mega-links">
                    @foreach(['Top Picks'=>[['accessories','Accessories'],['bomber','Bomber'],['puffer','Puffer'],['shoes','Shoes']], 'Carry Bags'=>[['belt-bags','Belt Bags'],['travel-bags','Travel Bags'],['leather-purse','Leather Purse'],['handbags','Handbags']], 'Layered Wear'=>[['puffer','Puffer'],['leather','Leather'],['denim','Denim'],['casual','Casual']], 'T shirt'=>[['crew-neck','Crew Neck'],['stylish-v-neck','Stylish V-Neck'],['polo-t-shirt','Polo T-Shirt'],['high-neck-t-shirt','High Neck T-Shirt']]] as $heading=>$links)
                        <div><h3>{{ $heading }}</h3>@foreach($links as [$slug,$name])<a href="{{ route('veena.collection',$slug) }}">{{ $name }}</a>@endforeach</div>
                    @endforeach
                </div>
            </div>
        </div>
        <a href="{{ route('veena.feature') }}">Theme Feature</a>
    </nav>
    <a class="logo" href="{{ route('veena.home') }}" aria-label="Outfit home"><img src="{{ asset('veena-assets/157d202b7a970628.svg') }}" alt="Outfit."></a>
    <div class="header-right">
        <nav class="utility-nav" aria-label="Utility navigation"><a href="{{ route('veena.about') }}">About Us</a><i></i><a href="{{ route('veena.faqs') }}">FAQ</a><i></i><a href="{{ route('veena.contact') }}">Contact</a></nav>
        <button class="icon-button header-search" type="button" data-open="search" aria-label="Search"><svg viewBox="0 0 24 24"><circle cx="10.5" cy="10.5" r="6.7"/><path d="m16 16 5 5"/></svg></button>
        <div class="account-control"><button class="icon-button account-toggle" type="button" aria-label="Account menu" aria-expanded="false"><svg viewBox="0 0 24 24"><circle cx="12" cy="7" r="3.8"/><path d="M4.5 21v-3.2c0-3 2.4-5.4 5.4-5.4h4.2c3 0 5.4 2.4 5.4 5.4V21z"/></svg></button><div class="account-popover" aria-hidden="true"><a href="{{ route('veena.account') }}">▣ <span>Sign In</span></a><a href="{{ route('veena.register') }}">♟ <span>Create Account</span></a></div></div>
        <button class="icon-button cart-button" type="button" data-open="cart" aria-label="Cart"><svg viewBox="0 0 24 24"><path d="M3 4h2l1.7 10.2a2 2 0 0 0 2 1.7h7.8a2 2 0 0 0 1.9-1.4L21 7H6"/><circle cx="9" cy="20" r="1.2"/><circle cx="17" cy="20" r="1.2"/></svg><span class="cart-count">0</span></button>
    </div>
    <div class="mobile-nav" aria-hidden="true">
        <a href="{{ route('veena.collection','trends') }}">Trends</a><a href="{{ route('veena.collection','mens') }}">Men's</a><a href="{{ route('veena.collection','womens') }}">Women's</a><a href="{{ route('veena.collection','latest-styles') }}">Latest Styles</a><a href="{{ route('veena.feature') }}">Theme Feature</a><a href="{{ route('veena.about') }}">About Us</a><a href="{{ route('veena.faqs') }}">FAQ</a><a href="{{ route('veena.contact') }}">Contact</a>
    </div>
</header>
