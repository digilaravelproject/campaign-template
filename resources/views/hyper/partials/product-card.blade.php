@php
    $p = $product;
    $firstImg = \App\Support\HyperCatalog::asset($p['images'][0]);
    $hasSale = $p['compare_at_price'] !== null && $p['compare_at_price'] > $p['price'];
@endphp
<article class="h-pcard"
    data-product-card
    data-slug="{{ $p['slug'] }}"
    data-title="{{ $p['title'] }}"
    data-type="{{ $p['type'] }}"
    data-price="{{ $p['price'] }}"
    data-in-stock="{{ $p['in_stock'] ? '1' : '0' }}"
    data-colors="{{ implode(',', array_map(fn($c) => $c['name'], $p['colors'])) }}">
    <div class="h-pcard__media">
        <a href="{{ route('hyper.product', $p['slug']) }}">
            <img src="{{ $firstImg }}" alt="{{ $p['title'] }}" decoding="async" data-card-image>
        </a>

        @if(count($p['badges']) > 0)
            <div class="h-pcard__badges">
                @foreach($p['badges'] as $badge)
                    <span class="h-badge h-badge--{{ $badge['tone'] }}">{{ $badge['text'] }}</span>
                @endforeach
            </div>
        @endif

        <button type="button" class="h-pcard__wish" data-wishlist-toggle="{{ $p['slug'] }}" aria-label="Save {{ $p['title'] }} to wishlist">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.6l-1-1a5.5 5.5 0 0 0-7.8 7.8l1 1L12 21l7.8-7.6 1-1a5.5 5.5 0 0 0 0-7.8z"/></svg>
        </button>

        @if(!empty($p['selling_fast']))
            <div class="h-pcard__ticker" aria-hidden="true">
                <div class="h-pcard__ticker-track">
                    <span>⚡ Selling Fast</span><span>⚡ Selling Fast</span><span>⚡ Selling Fast</span><span>⚡ Selling Fast</span>
                </div>
            </div>
        @endif

        <div class="h-pcard__quick">
            @if(!$p['in_stock'])
                <a class="h-btn h-btn--secondary" href="{{ route('hyper.product', $p['slug']) }}">
                    {{ !empty($p['coming_soon']) ? 'Coming Soon' : 'Out Of Stock' }}
                </a>
            @elseif(count($p['colors']) > 1 || count($p['materials']) > 1)
                <button type="button" class="h-btn h-btn--light" data-quick-view="{{ $p['slug'] }}">Choose Options</button>
            @else
                <button type="button" class="h-btn h-btn--light"
                    data-quick-add
                    data-slug="{{ $p['slug'] }}"
                    data-title="{{ $p['title'] }}"
                    data-price="{{ $p['price'] }}"
                    data-image="{{ $firstImg }}"
                    data-variant="{{ $p['colors'][0]['name'] ?? 'Default' }}">Add To Cart</button>
            @endif
        </div>
    </div>

    <div class="h-pcard__info">
        <a class="h-pcard__type" href="{{ route('hyper.collection', \Illuminate\Support\Str::slug($p['type'])) }}">{{ $p['type'] }}</a>
        <a class="h-pcard__title" href="{{ route('hyper.product', $p['slug']) }}">{{ $p['title'] }}</a>
        <div class="h-pcard__price">
            <span class="{{ $hasSale ? 'h-price-sale' : '' }}" data-money="{{ $p['price'] }}">${{ number_format($p['price'], 2) }}</span>
            @if($hasSale)
                <span class="h-price-old" data-money="{{ $p['compare_at_price'] }}">${{ number_format($p['compare_at_price'], 2) }}</span>
            @endif
        </div>
        @if(count($p['colors']) > 0)
            <div class="h-swatches" aria-label="Color options for {{ $p['title'] }}">
                @foreach($p['colors'] as $idx => $color)
                    <button type="button"
                        class="h-swatch {{ $idx === 0 ? 'is-active' : '' }}"
                        style="--swatch: {{ $color['hex'] }}"
                        title="{{ $color['name'] }}"
                        aria-label="{{ $color['name'] }}"
                        data-swatch-img="{{ \App\Support\HyperCatalog::asset($color['image']) }}"
                        data-swatch-name="{{ $color['name'] }}"></button>
                @endforeach
            </div>
        @endif
    </div>
</article>
