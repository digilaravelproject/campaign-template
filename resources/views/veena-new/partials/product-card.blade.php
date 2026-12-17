@php
    $imgMain = \App\Support\VeenaNewCatalog::img($product['images'][0] ?? '');
    $imgHover = \App\Support\VeenaNewCatalog::img($product['images'][1] ?? ($product['images'][0] ?? ''));
    $hideQuickLook = $hideQuickLook ?? false;
    $hideSwatches = $hideSwatches ?? false;
@endphp
<div class="vn-product-card">
    <div class="vn-product-card__media">
        <a href="{{ route('veena-new.product', $product['slug']) }}" aria-label="{{ $product['title'] }}">
            <img class="vn-product-card__img-main" src="{{ $imgMain }}" alt="{{ $product['title'] }}" loading="lazy">
            @if ($imgHover !== $imgMain)
                <img class="vn-product-card__img-hover" src="{{ $imgHover }}" alt="{{ $product['title'] }}" loading="lazy">
            @endif
        </a>

        @if (!$product['in_stock'])
            <span class="vn-badge vn-badge--soldout">Sold out</span>
        @elseif ($product['discount_pct'] > 0)
            <span class="vn-badge vn-badge--sale">{{ $product['discount_pct'] }}% off</span>
        @endif

        @if ($product['is_new'])
            <span class="vn-badge vn-badge--new" @if (!$product['in_stock'] && $product['discount_pct'] === 0) style="top:3.8rem" @endif>New</span>
        @endif

        @if (!$hideQuickLook)
            <button type="button" class="vn-quicklook-btn" data-quick-look="{{ $product['slug'] }}">Quick look</button>
        @endif
    </div>

    <div class="vn-product-card__info">
        @if (!$hideSwatches && !empty($product['colors']))
            <div class="vn-swatches">
                @foreach (array_slice($product['colors'], 0, 5) as $cIdx => $c)
                    @php
                        $cImg = \App\Support\VeenaNewCatalog::img($product['images'][$c['image_index']] ?? ($product['images'][0] ?? ''));
                    @endphp
                    <button
                        type="button"
                        class="vn-swatch {{ $cIdx === 0 ? 'is-active' : '' }}"
                        style="background: {{ $c['hex'] }};"
                        data-card-img="{{ $cImg }}"
                        title="{{ $c['name'] }}"
                        aria-label="Color {{ $c['name'] }}"
                    ></button>
                @endforeach
            </div>
        @endif

        <a class="vn-product-card__title" href="{{ route('veena-new.product', $product['slug']) }}">
            {{ $product['title'] }}
        </a>

        <div class="vn-product-card__price">
            <span class="vn-price-now">
                {{ $product['price_varies'] ? 'From ' : '' }}{{ \App\Support\VeenaNewCatalog::formatPrice($product['price']) }}
            </span>
            @if ($product['compare_at_price'])
                <span class="vn-price-compare">{{ \App\Support\VeenaNewCatalog::formatPrice($product['compare_at_price']) }}</span>
            @endif
        </div>
    </div>
</div>
