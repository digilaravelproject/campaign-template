@php
    $mainImg = $product['images'][0] ?? 'Rectangle_151016.png';
    $secImg = $product['images'][1] ?? null;
    $hasDiscount = !empty($product['discount_pct']) && $product['discount_pct'] > 0;
@endphp
<div class="product_card_wrapper" data-product-card="{{ $product['slug'] }}">
    <div class="product_card_img {{ $secImg ? 'has_secondary_img' : '' }} ratio has_quick_view" style="--aspect-ratio: 142.85714285714286%; background:#f3f3f6;">
        <a href="{{ route('minimal.product', $product['slug']) }}" class="product_card_img_link" aria-label="{{ $product['title'] }}">
            <img src="{{ \App\Support\MinimalCatalog::img($mainImg) }}" alt="{{ $product['title'] }}" class="main_pc_image" loading="lazy" data-card-main-img>
            @if ($secImg)
                <img src="{{ \App\Support\MinimalCatalog::img($secImg) }}" alt="{{ $product['title'] }} alternate view" class="secondary_pc_image" loading="lazy">
            @endif
        </a>

        <!-- Badges -->
        @if ($hasDiscount || $product['is_new'])
            <div class="product_badges_wrapper" style="position:absolute;top:1rem;left:1rem;z-index:3;display:flex;flex-direction:column;gap:0.4rem;">
                @if ($hasDiscount)
                    <span class="badge_inner badge_sale" style="--radius:0px;--bg_sold_color:#26292c;--bg_sold_colortxt:#ffffff;background:#26292c;color:#ffffff;padding:0.35rem 0.8rem;font-size:1.1rem;font-weight:700;letter-spacing:.04em;">
                        {{ $product['discount_pct'] }}% OFF
                    </span>
                @elseif ($product['is_new'])
                    <span class="custom_badge_inner" style="--radius:0px;--bg_sold_color:#D3DDEA;--bg_sold_colortxt:#26292C;background:#D3DDEA;color:#26292C;padding:0.35rem 0.8rem;font-size:1.1rem;font-weight:700;letter-spacing:.04em;">
                        NEW
                    </span>
                @endif
            </div>
        @endif

        <!-- Quick View overlay trigger on image hover (desktop) -->
        <div class="quick_view_wrapper" style="--qa_radius:0px;">
            <button type="button" class="quick_add_btn" data-quick-view="{{ $product['slug'] }}" aria-label="Quick View {{ $product['title'] }}">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="display:inline-block;vertical-align:middle;margin-right:0.5rem;"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg>
                <span>QUICK VIEW</span>
            </button>
        </div>
    </div>

    <div class="product_card_info besides_text pc_info--left button-style-square" style="--text-align:left;">
        <div class="card-info-pro">
            <h3 class="small-text" style="margin:0.8rem 0 0.3rem;font-weight:500;">
                <a href="{{ route('minimal.product', $product['slug']) }}" style="color:#26292c;text-decoration:none;">{{ $product['title'] }}</a>
            </h3>

            <div class="product_price_inner" style="display:flex;align-items:center;gap:0.8rem;flex-wrap:wrap;">
                <span class="small-text" style="font-weight:500;color:#26292c;" data-money="{{ $product['price'] }}">${{ number_format($product['price'], 2) }}</span>
                @if (!empty($product['compare_at_price']))
                    <span class="small-text" style="text-decoration:line-through;color:#82868c;" data-money="{{ $product['compare_at_price'] }}">${{ number_format($product['compare_at_price'], 2) }}</span>
                @endif
            </div>

            @if (!empty($product['colors']))
                <div class="pc_swatches" style="display:flex;gap:0.6rem;margin-top:0.8rem;">
                    @foreach ($product['colors'] as $cIdx => $swatch)
                        @php $swImg = $product['images'][$cIdx] ?? $mainImg; @endphp
                        <button
                            type="button"
                            class="pc_swatch {{ $cIdx === 0 ? 'pc_swatch--active' : '' }}"
                            title="{{ $swatch['name'] }}"
                            aria-label="{{ $swatch['name'] }}"
                            data-swatch-img="{{ \App\Support\MinimalCatalog::img($swImg) }}"
                            style="width:1.8rem;height:1.8rem;border-radius:4px;border:1px solid #d5d7dc;background:{{ $swatch['hex'] }};"
                        ></button>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
