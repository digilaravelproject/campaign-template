@extends('veena.layout')
@php
$catalog = [
    'relaxed-fit-pullover-hoodie' => ['name'=>'Relaxed Fit Pullover Hoodie','price'=>'Rs. 4,700.00','old'=>'Rs. 5,200.00','sale'=>'9% off','type'=>'jackets','images'=>['hoodie-01.webp','hoodie-05.webp','hoodie-10.webp'],'colors'=>[['Navajo White','#ffdead'],['Maroon','#800000'],['Olive Green','#556b2f']]],
    'classic-crew-neck-t-shirt' => ['name'=>'Classic Crew Neck T-Shirt','price'=>'Rs. 2,700.00','old'=>'','sale'=>'','type'=>'shirts','images'=>['72dc3c33c7b1c0d0.jpg','3c26d9bb4f968f2f.webp','6eaabb296f0a1eaf.webp'],'colors'=>[['Chocolate','#6b3528'],['Sand','#c6ad8f'],['Black','#222']]],
    'relaxed-fit-check-shirt' => ['name'=>'Relaxed Fit Check Shirt','price'=>'Rs. 5,200.00','old'=>'Rs. 6,100.00','sale'=>'14% off','type'=>'shirts','images'=>['1980c125087ffa21.webp','76e4c79516d22cd5.webp'],'colors'=>[['Blue check','#416a86'],['Charcoal','#454545']]],
    'smart-leather-lace-shoes' => ['name'=>'Smart Leather Lace Shoes','price'=>'Rs. 8,400.00','old'=>'Rs. 9,400.00','sale'=>'10% off','type'=>'shoes','images'=>['b4318ae6abc0f51a.webp','b3f907af2d04fcea.webp'],'colors'=>[['Black','#171717'],['Tan','#9a6042']]],
    'classic-denim-trucker-jacket' => ['name'=>'Classic Denim Trucker Jacket','price'=>'Rs. 5,600.00','old'=>'Rs. 6,500.00','sale'=>'13% off','type'=>'jackets','images'=>['cf30c4c193b14187.webp','46754cac0e455d79.webp'],'colors'=>[['Mid blue','#477ba7'],['Dark blue','#294c68']]],
    'modern-classic-bucket-hat' => ['name'=>'Modern Classic Bucket Hat','price'=>'Rs. 2,600.00','old'=>'Rs. 3,300.00','sale'=>'21% off','type'=>'accessories','images'=>['91937347f4ba392b.webp','8909b425dd8d8477.webp'],'colors'=>[['Black','#222'],['Blue','#2769a8']]],
    'casual-unisex-baseball-cap' => ['name'=>'Casual Unisex Baseball Cap','price'=>'Rs. 2,100.00','old'=>'Rs. 2,300.00','sale'=>'8% off','type'=>'accessories','images'=>['0c0a6929017785a4.webp'],'colors'=>[['Black','#222'],['Blue','#2769a8'],['Brown','#9a6042']]],
    'zip-front-denim-jacket' => ['name'=>'Zip Front Denim Jacket','price'=>'Rs. 5,100.00','old'=>'Rs. 6,100.00','sale'=>'16% off','type'=>'jackets','images'=>['a53f85f24acaaf28.webp'],'colors'=>[['Blue','#477ba7'],['Indigo','#294c68']]],
    'long-casual-hooded-coat' => ['name'=>'Long Casual Hooded Coat','price'=>'Rs. 5,000.00','old'=>'','sale'=>'','type'=>'jackets','images'=>['5f72fba28fe3b396.webp','f3fb9f5aaecd07ab.webp'],'colors'=>[['Sage','#75866c'],['Black','#222']]],
    'classic-long-hooded-coat' => ['name'=>'Classic Long Hooded Coat','price'=>'Rs. 13,800.00','old'=>'Rs. 14,100.00','sale'=>'2% off','type'=>'jackets','images'=>['5f72fba28fe3b396.webp','f3fb9f5aaecd07ab.webp'],'colors'=>[['Sage','#75866c'],['Black','#222']]],
    'classic-crewneck-sweatshirt' => ['name'=>'Classic Crewneck Sweatshirt','price'=>'Rs. 3,200.00','old'=>'Rs. 3,700.00','sale'=>'13% off','type'=>'shirts','images'=>['fa318c8d768a3f84.webp'],'colors'=>[['Cream','#e8dcc8'],['Black','#222']]],
    'soft-touch-casual-tee' => ['name'=>'Soft Touch Casual Tee','price'=>'Rs. 2,200.00','old'=>'Rs. 2,400.00','sale'=>'8% off','type'=>'shirts','images'=>['23c4352e26f2041a.webp','a1a4263c4e4507cf.webp'],'colors'=>[['White','#eee'],['Green','#6a865c']]],
];

$all = array_keys($catalog);
$sets = [
    'all'=>$all, 'trends'=>$all, 'best-selling'=>array_slice($all,0,8), 'latest-styles'=>array_reverse(array_slice($all,2,8)),
    'mens'=>['relaxed-fit-pullover-hoodie','classic-crew-neck-t-shirt','relaxed-fit-check-shirt','smart-leather-lace-shoes','classic-denim-trucker-jacket','classic-crewneck-sweatshirt'],
    'mens-jacket'=>['relaxed-fit-pullover-hoodie','classic-denim-trucker-jacket','relaxed-fit-check-shirt'],
    'womens'=>['modern-classic-bucket-hat','casual-unisex-baseball-cap','zip-front-denim-jacket','long-casual-hooded-coat','classic-long-hooded-coat','soft-touch-casual-tee'],
    'womens-shirt'=>['soft-touch-casual-tee','zip-front-denim-jacket','classic-long-hooded-coat'],
    'accessories'=>['modern-classic-bucket-hat','casual-unisex-baseball-cap','zip-front-denim-jacket','soft-touch-casual-tee','classic-crewneck-sweatshirt','long-casual-hooded-coat','classic-denim-trucker-jacket','relaxed-fit-check-shirt'],
    'bags'=>['casual-unisex-baseball-cap','modern-classic-bucket-hat','soft-touch-casual-tee'],
    'handbags'=>['modern-classic-bucket-hat','soft-touch-casual-tee'], 'leather-purse'=>['soft-touch-casual-tee','modern-classic-bucket-hat'],
    'travel-bags'=>['casual-unisex-baseball-cap','zip-front-denim-jacket','modern-classic-bucket-hat','soft-touch-casual-tee','long-casual-hooded-coat','classic-denim-trucker-jacket'], 'belt-bags'=>['modern-classic-bucket-hat','casual-unisex-baseball-cap'],
    'shoes'=>['smart-leather-lace-shoes'], 'bomber'=>['classic-denim-trucker-jacket','relaxed-fit-pullover-hoodie'],
    'casual'=>['long-casual-hooded-coat','relaxed-fit-pullover-hoodie','zip-front-denim-jacket'], 'denim'=>['classic-denim-trucker-jacket','zip-front-denim-jacket'],
    'leather'=>['smart-leather-lace-shoes','classic-long-hooded-coat'], 'puffer'=>['long-casual-hooded-coat','classic-long-hooded-coat'],
    't-shirt'=>['classic-crew-neck-t-shirt','soft-touch-casual-tee','classic-crewneck-sweatshirt'],
    'high-neck-t-shirt'=>['classic-crewneck-sweatshirt','soft-touch-casual-tee'], 'polo-t-shirt'=>['classic-crew-neck-t-shirt','relaxed-fit-check-shirt'],
    'stylish-v-neck'=>['soft-touch-casual-tee','classic-crew-neck-t-shirt'], 'crew-neck'=>['classic-crew-neck-t-shirt','classic-crewneck-sweatshirt'],
];
$meta = [
    'mens'=>['Men’s','Modern layers, sharp tailoring and everyday essentials for him.','e77fcc34d0534b53.webp'],
    'womens'=>['Women’s','Confident silhouettes and effortless pieces for every occasion.','6f8e02f8b8b46d16.webp'],
    'accessories'=>['Accessories','The finishing touches that make every outfit feel personal.','2a7b40cbf02eaa2e.webp'],
    'bags'=>['Bags','Polished everyday carry, designed around modern life.','794360ccd1ed10de.webp'],
    'shoes'=>['Shoes','Ground every look in timeless, carefully finished footwear.','9158f1a24b1ef837.webp'],
    'denim'=>['Denim','Easy denim layers built for repeat wear.','a48b37478c15dabc.webp'],
    't-shirt'=>['T-Shirts','Soft, versatile tees in the fits and colors you reach for most.','23c4352e26f2041a.webp'],
    'best-selling'=>['Best Selling','The most-loved pieces from across the Veena collection.','bc9feb5511d5ef1a.webp'],
];
$fallbackTitle = ucwords(str_replace('-',' ',$slug));
[$title,$description,$banner] = $meta[$slug] ?? [$fallbackTitle,'A considered edit created for modern wardrobes and everyday confidence.','bc9feb5511d5ef1a.webp'];
$handles = $sets[$slug] ?? $all;
$products = array_intersect_key($catalog,array_flip($handles));
$ordered = []; foreach($handles as $handle) if(isset($products[$handle])) $ordered[$handle]=$products[$handle]; $products=$ordered;
@endphp
@section('title',$title.' Collection — Veena Theme Fashion')
@section('content')
<section class="collection-hero" style="--bg:url('{{ asset('veena-assets/'.$banner) }}')"><h1>{{ $title }}</h1><p class="sr-only">{{ $description }}</p></section>
<nav class="collection-breadcrumb page-width" aria-label="Breadcrumb"><a href="{{ route('veena.home') }}">Home</a><span>›</span><strong>{{ $title }}</strong></nav>
<section class="catalog collection-catalog page-width">
    <aside class="collection-nav reveal" aria-label="Shop collections">
        @foreach([
            'Trends'=>[['trends','All Trends'],['best-selling','Best Selling'],['accessories','Accessories']],
            "Men's"=>[['mens','Shop Men'],['mens-jacket',"Men's Jackets"],['shoes','Shoes']],
            "Women's"=>[['womens','Shop Women'],['womens-shirt',"Women's Shirts"],['bags','Bags']],
            'Latest Styles'=>[['latest-styles','New Arrivals'],['denim','Denim'],['leather','Leather']],
        ] as $heading=>$links)
            <details>
                <summary>{{ $heading }} <span>⌄</span></summary>
                <div>@foreach($links as [$linkSlug,$label])<a class="{{ $slug===$linkSlug?'active':'' }}" href="{{ route('veena.collection',$linkSlug) }}">{{ $label }}</a>@endforeach</div>
            </details>
        @endforeach
    </aside>
    <div class="catalog-main">
        <div class="catalog-toolbar reference-toolbar">
            <div class="catalog-view-options" aria-label="Product display options">
                <button type="button" data-grid-columns="4" aria-label="Four products per row"><i class="view-four"></i></button>
                <button type="button" class="active" data-grid-columns="3" aria-label="Three products per row"><i class="view-three"></i></button>
                <button type="button" data-grid-columns="1" aria-label="List view"><i class="view-list"></i></button>
            </div>
            <div class="catalog-sort"><label>Sort by: <select data-sort-products><option value="featured">Featured</option><option value="best">Best selling</option><option value="low">Price, low to high</option><option value="high">Price, high to low</option><option value="new">Newest</option></select></label><p><b data-product-count>{{ count($products) }}</b> products</p></div>
        </div>
        <div class="catalog-grid" data-catalog-grid>
        @foreach($products as $productSlug=>$product)
            @php preg_match('/[\d,]+(?:\.\d+)?/',$product['price'],$priceMatch); $numeric=(float)str_replace(',','',$priceMatch[0]??0); @endphp
            <article class="product-card reveal" data-price="{{ $numeric }}" data-type="{{ $product['type'] }}" data-stock="in-stock">
                <a class="product-image" href="{{ route('veena.product',$productSlug) }}"><img src="{{ asset('veena-assets/'.$product['images'][0]) }}" alt="{{ $product['name'] }}">@if($product['sale'])<span class="sale">{{ $product['sale'] }}</span>@endif<span class="quick-view">Quick look</span></a>
                <div class="swatches" aria-label="Available colors for {{ $product['name'] }}">
                    @foreach($product['colors'] as $si=>$color)
                        @php $variantImage=$product['images'][$si] ?? $product['images'][0]; @endphp
                        <button type="button" class="card-swatch {{ $si===0?'active':'' }}" style="--swatch:{{ $color[1] }}" data-image="{{ asset('veena-assets/'.$variantImage) }}" aria-label="Preview {{ $color[0] }}"></button>
                    @endforeach
                </div>
                <h3><a href="{{ route('veena.product',$productSlug) }}">{{ $product['name'] }}</a></h3><p>From {{ $product['price'] }} @if($product['old'])<del>{{ $product['old'] }}</del>@endif</p>
            </article>
        @endforeach
        </div>
    </div>
</section>
@endsection
