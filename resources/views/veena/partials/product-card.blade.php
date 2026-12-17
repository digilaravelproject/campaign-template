@props([
    'product',
    'showFrom' => true,
])
@php
    $p = $product;
    $primaryImg = \App\Support\VeenaCatalog::asset($p['images'][0] ?? '');
    $hoverImg = !empty($p['images'][1]) ? \App\Support\VeenaCatalog::asset($p['images'][1]) : null;
    $hasDiscount = !empty($p['compare']) && $p['compare'] > $p['price'];
    $pct = $hasDiscount ? (int) round((($p['compare'] - $p['price']) / $p['compare']) * 100) : 0;
    $colorNames = collect($p['colors'] ?? [])->pluck('name')->map(fn ($n) => strtolower($n))->implode(',');
    $sizeNames = collect($p['sizes'] ?? [])->implode(',');
@endphp
<article class="veena-card"
    data-product="{{ $p['slug'] }}"
    data-title="{{ strtolower($p['title']) }}"
    data-type="{{ $p['type'] ?? '' }}"
    data-price="{{ $p['price'] }}"
    data-stock="{{ !empty($p['in_stock']) ? 'in-stock' : 'out-of-stock' }}"
    data-colors="{{ $colorNames }}"
    data-sizes="{{ $sizeNames }}">
    <div class="veena-card__media">
        <a href="{{ route('veena.product', $p['slug']) }}" class="veena-card__link" aria-label="{{ $p['title'] }}">
            <img src="{{ $primaryImg }}" alt="{{ $p['title'] }}" class="veena-card__img" data-card-img loading="lazy">
            @if ($hoverImg)
                <img src="{{ $hoverImg }}" alt="" class="veena-card__img-hover" aria-hidden="true" loading="lazy">
            @endif
        </a>

        @if (empty($p['in_stock']))
            <span class="veena-badge veena-badge--soldout">Sold out</span>
        @elseif (!empty($p['sale']) && $pct > 0)
            <span class="veena-badge veena-badge--sale">{{ $pct }}% off</span>
        @endif

        <button type="button" class="veena-quick-look" data-quick-view="{{ $p['slug'] }}" aria-label="Quick look {{ $p['title'] }}">
            Quick look
        </button>
    </div>

    <div class="veena-card__info">
        @if (!empty($p['colors']))
            <div class="veena-swatches" role="group" aria-label="Color options for {{ $p['title'] }}">
                @foreach ($p['colors'] as $idx => $color)
                    <button type="button"
                        class="veena-swatch {{ $idx === 0 ? 'is-active' : '' }}"
                        style="--swatch-color: {{ $color['hex'] }}"
                        title="{{ $color['name'] }}"
                        aria-label="{{ $color['name'] }}"
                        aria-pressed="{{ $idx === 0 ? 'true' : 'false' }}"
                        data-swatch-img="{{ \App\Support\VeenaCatalog::asset($color['img']) }}"
                        data-swatch-color="{{ $color['name'] }}"
                        data-swatch-price="{{ $color['price'] ?? $p['price'] }}"
                        data-swatch-compare="{{ $color['compare'] ?? ($p['compare'] ?? 0) }}"></button>
                @endforeach
            </div>
        @endif

        <h3 class="veena-card__title">
            <a href="{{ route('veena.product', $p['slug']) }}">{{ $p['title'] }}</a>
        </h3>

        <div class="veena-card__price">
            <span class="veena-price-current" data-card-price>
                {{ $showFrom && count($p['colors'] ?? []) > 1 ? 'From ' : '' }}Rs. {{ number_format($p['price'], 2) }}
            </span>
            @if ($hasDiscount)
                <del class="veena-price-compare" data-card-compare>Rs. {{ number_format($p['compare'], 2) }}</del>
            @endif
        </div>

        @if (!empty($p['description']))
            <p class="veena-card__excerpt">{{ \Illuminate\Support\Str::limit($p['description'], 135) }}</p>
        @endif
        <div class="veena-card__list-actions">
            <button type="button" class="veena-btn veena-btn--dark" data-quick-view="{{ $p['slug'] }}">Quick look</button>
            <a href="{{ route('veena.product', $p['slug']) }}" class="veena-btn veena-btn--outline">View details</a>
        </div>
    </div>
</article>
