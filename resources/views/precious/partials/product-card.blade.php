@php
    $primaryImg = \App\Support\PreciousCatalog::img($product['images'][0] ?? 'files/Product3.png');
    $hoverImg = \App\Support\PreciousCatalog::img($product['hover_image'] ?? ($product['images'][0] ?? 'files/Product3.png'));
    $hasHover = $hoverImg !== $primaryImg;
@endphp
<article class="pr-product-card pr-scroll-trigger pr-animate-slide-in" data-cascade data-product-slug="{{ $product['slug'] }}">
    <div class="pr-card-media">
        <a href="{{ route('precious.product', $product['slug']) }}" class="pr-card-img-link">
            <img src="{{ $primaryImg }}" alt="{{ $product['title'] }}" class="pr-card-img-primary" loading="lazy">
            @if($hasHover)
                <img src="{{ $hoverImg }}" alt="{{ $product['title'] }} alternate view" class="pr-card-img-hover" loading="lazy">
            @endif
        </a>

        <div class="pr-card-badges">
            @if(!$product['in_stock'])
                <span class="pr-badge pr-badge-soldout">Sold out</span>
            @elseif($product['discount_pct'] > 0)
                <span class="pr-badge pr-badge-sale">{{ $product['discount_pct'] }}% OFF</span>
            @endif
        </div>

        @if($product['in_stock'])
            <button type="button"
                    class="pr-quick-add-btn"
                    data-quick-add="{{ $product['slug'] }}"
                    aria-label="Quick add {{ $product['title'] }}">
                <span class="pr-quick-atc-label" aria-hidden="true">{{ !empty($product['sizes']) || !empty($product['colors']) ? 'Choose options' : 'Add to cart' }}</span>
                <span class="pr-quick-atc-icon">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                        <path d="M8 3v10M3 8h10" stroke-linecap="round"/>
                    </svg>
                </span>
            </button>
        @endif
    </div>

    <div class="pr-card-info">
        <div class="pr-card-vendor">{{ strtoupper($product['vendor']) }}</div>
        <h3 class="pr-card-title">
            <a href="{{ route('precious.product', $product['slug']) }}">{{ $product['title'] }}</a>
        </h3>
        <div class="pr-card-price">
            <span class="pr-price-current" data-price-usd="{{ $product['price'] }}">${{ number_format($product['price'], 2) }}</span>
            @if($product['compare_at_price'])
                <s class="pr-price-compare" data-price-usd="{{ $product['compare_at_price'] }}">${{ number_format($product['compare_at_price'], 2) }}</s>
            @endif
        </div>

        @if(!empty($product['colors']))
            <div class="pr-card-swatches" aria-label="Color options">
                @foreach($product['colors'] as $cIdx => $color)
                    <button type="button"
                            class="pr-card-swatch {{ $cIdx === 0 ? 'is-active' : '' }}"
                            title="{{ $color['name'] }}"
                            aria-label="{{ $color['name'] }}"
                            data-swatch-name="{{ $color['name'] }}"
                            style="background-image:url('{{ \App\Support\PreciousCatalog::img($color['swatch']) }}'); background-color: {{ $color['hex'] }};">
                    </button>
                @endforeach
            </div>
        @endif
    </div>
</article>
