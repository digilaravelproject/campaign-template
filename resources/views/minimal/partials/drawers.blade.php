<!-- Cart Drawer -->
<div class="drawer_wrapper color-scheme-1" id="cart_drawer" aria-hidden="true" role="dialog" aria-label="Shopping Cart">
    <div class="drawer_wrapper_inner" style="display:flex;flex-direction:column;">
        <div class="drawer_header" style="border-bottom:1px solid #ececef;">
            <div style="display:flex;align-items:baseline;gap:0.8rem;">
                <h2 class="h3" style="margin:0;">YOUR CART</h2>
                <sup style="font-size:1.4rem;font-weight:700;" data-drawer-cart-count>0</sup>
            </div>
            <button type="button" class="drawer_close_btn" data-drawer-close aria-label="Close cart">
                <svg width="14" height="14" viewBox="0 0 14 14" fill="none"><path d="M1 1L13 13M13 1L1 13" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            </button>
        </div>

        <div style="padding:1.8rem 3rem 1.4rem;border-bottom:1px solid #ececef;">
            <p class="small-text" style="margin-bottom:0.8rem;font-weight:600;" data-free-ship-msg>SPEND $399.00 MORE FOR FREE SHIPPING!</p>
            <div style="width:100%;height:5px;background:#e3e5eb;border-radius:999px;overflow:hidden;">
                <div data-free-ship-bar style="height:100%;width:0%;background:#26292c;border-radius:999px;transition:width .35s ease;"></div>
            </div>
        </div>

        <div style="flex:1;overflow-y:auto;padding:2rem 3rem;" data-cart-drawer-body>
            <!-- Populated by JS -->
        </div>

        <div style="padding:2rem 3rem;border-top:1px solid #ececef;background:#ffffff;" data-cart-drawer-footer>
            <div style="background:#f3f3f6;border-radius:8px;padding:1.6rem 2rem;margin-bottom:1.6rem;">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.4rem;">
                    <span style="font-weight:700;font-size:1.6rem;">TOTAL</span>
                    <span style="font-weight:700;font-size:1.8rem;" data-cart-subtotal>$0.00</span>
                </div>
                <p class="mini-text" style="color:#5c6066;margin:0;" data-cart-discount-line>Taxes included. Discounts and <a href="{{ route('minimal.policy', 'shipping-policy') }}" style="color:#26292c;text-decoration:underline;">shipping</a> calculated at checkout.</p>
            </div>
            <a href="{{ route('minimal.checkout') }}" class="btn_a" style="width:100%;text-align:center;display:block;margin-bottom:1.2rem;">CHECKOUT</a>
            <div style="display:flex;justify-content:center;gap:1.6rem;font-size:1.25rem;font-weight:600;letter-spacing:.05em;">
                <button type="button" data-drawer-close style="background:none;border:none;color:#26292c;">CONTINUE SHOPPING</button>
                <span style="color:#c5c7cf;">|</span>
                <a href="{{ route('minimal.cart') }}" style="color:#26292c;text-decoration:none;">VIEW CART</a>
            </div>
        </div>

        <!-- Drawer Order Note & Coupon Strip -->
        <div style="display:grid;grid-template-columns:1fr 1fr;border-top:1px solid #ececef;background:#f8f8fa;">
            <button type="button" data-toggle-cart-panel="note" style="padding:1.4rem;background:none;border:none;border-right:1px solid #ececef;font-size:1.35rem;font-weight:500;color:#26292c;">Order Note</button>
            <button type="button" data-toggle-cart-panel="coupon" style="padding:1.4rem;background:none;border:none;font-size:1.35rem;font-weight:500;color:#26292c;">Coupon</button>
        </div>
        <div class="hidden" data-cart-panel="note" style="padding:1.6rem 3rem;border-top:1px solid #ececef;background:#f3f3f6;">
            <label for="DrawerOrderNote" style="display:block;font-size:1.3rem;font-weight:600;margin-bottom:0.6rem;">Order Note</label>
            <textarea id="DrawerOrderNote" rows="2" placeholder="Add special delivery or gift instructions..." style="width:100%;padding:1rem;border:1px solid #d7d9df;border-radius:6px;background:#fff;font-size:1.35rem;"></textarea>
            <button type="button" class="btn_a" data-save-note style="margin-top:0.8rem;padding:0.9rem 2rem;">SAVE NOTE</button>
        </div>
        <div class="hidden" data-cart-panel="coupon" style="padding:1.6rem 3rem;border-top:1px solid #ececef;background:#f3f3f6;">
            <label for="DrawerCouponInput" style="display:block;font-size:1.3rem;font-weight:600;margin-bottom:0.6rem;">Discount Code (try SAVE15 or WELCOME10)</label>
            <div style="display:flex;gap:0.8rem;">
                <input id="DrawerCouponInput" type="text" placeholder="Enter code..." style="flex:1;padding:1rem;border:1px solid #d7d9df;border-radius:6px;background:#fff;font-size:1.35rem;">
                <button type="button" class="btn_a" data-apply-coupon style="padding:0.9rem 2rem;">APPLY</button>
            </div>
        </div>
    </div>
</div>

<!-- Search Drawer -->
<div class="drawer_wrapper color-scheme-1" id="search_drawer" aria-hidden="true" role="dialog" aria-label="Search">
    <div class="drawer_wrapper_inner" style="display:flex;flex-direction:column;">
        <div class="drawer_header" style="border-bottom:1px solid #ececef;">
            <h2 class="h4" style="margin:0;">SEARCH</h2>
            <button type="button" class="drawer_close_btn" data-drawer-close aria-label="Close search">
                <svg width="14" height="14" viewBox="0 0 14 14" fill="none"><path d="M1 1L13 13M13 1L1 13" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            </button>
        </div>

        <div style="padding:2rem 3rem;border-bottom:1px solid #ececef;">
            <form action="{{ route('minimal.search') }}" method="get" style="display:flex;gap:0.8rem;" data-search-drawer-form>
                <input type="search" name="q" placeholder="Search shirts, coats, sweaters..." autocomplete="off" data-predictive-input style="flex:1;height:4.4rem;padding:0 1.4rem;border:1px solid #26292c;border-radius:4px;font-size:1.4rem;background:#fff;color:#26292c;">
                <button type="submit" class="btn_a" style="padding:0 1.8rem;height:4.4rem;border-radius:4px;" aria-label="Submit search">
                    <svg width="18" height="18" viewBox="0 0 23 23" fill="none"><path d="M10.4825 1.85083C5.7304 1.85083 1.85938 5.72185 1.85938 10.474C1.85938 15.2261 5.7304 19.1046 10.4825 19.1046C12.5123 19.1046 14.379 18.3933 15.8544 17.2123L19.4463 20.8022C19.6276 20.976 19.8697 21.0719 20.1207 21.0693C20.3718 21.0667 20.6119 20.966 20.7896 20.7885C20.9672 20.6111 21.0684 20.3712 21.0713 20.1201C21.0742 19.8691 20.9787 19.6268 20.8052 19.4453L17.2133 15.8534C18.3953 14.3758 19.1075 12.5061 19.1075 10.474C19.1075 5.72185 15.2346 1.85083 10.4825 1.85083ZM10.4825 3.76753C14.1988 3.76753 17.189 6.75772 17.189 10.474C17.189 14.1902 14.1988 17.1879 10.4825 17.1879C6.76624 17.1879 3.77604 14.1902 3.77604 10.474C3.77604 6.75772 6.76624 3.76753 10.4825 3.76753Z" fill="white"/></svg>
                </button>
            </form>
        </div>

        <div style="flex:1;overflow-y:auto;padding:2rem 3rem;" data-search-drawer-results>
            <div style="margin-bottom:2.8rem;">
                <p style="font-size:1.25rem;font-weight:700;letter-spacing:.06em;margin-bottom:1.2rem;">POPULAR SEARCH</p>
                <div style="display:flex;flex-wrap:wrap;gap:0.8rem;">
                    @foreach (['T-Shirts', 'Shirts', 'Coats', 'Sweaters', 'Hoodies', 'Jackets', 'Jeans'] as $chip)
                        <button type="button" class="minimal-chip" data-popular-query="{{ $chip }}">{{ $chip }}</button>
                    @endforeach
                </div>
            </div>
            <div>
                <p style="font-size:1.25rem;font-weight:700;letter-spacing:.06em;margin-bottom:1.2rem;">EXPLORE COLLECTIONS</p>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.2rem;">
                    @foreach ([
                        ['slug' => 'shirt', 'title' => 'Shirts', 'count' => 5, 'img' => 'Rectangle_150865_4.png'],
                        ['slug' => 'jeans', 'title' => 'Jeans', 'count' => 6, 'img' => 'Rectangle_150865_5.png'],
                        ['slug' => 't-shirts', 'title' => 'T-Shirts', 'count' => 5, 'img' => 'Rectangle_150865_7.png'],
                        ['slug' => 'coats', 'title' => 'Coats', 'count' => 4, 'img' => 'Rectangle_150865_6.png'],
                    ] as $ec)
                        <a href="{{ route('minimal.collection', $ec['slug']) }}" style="display:flex;align-items:center;gap:1rem;padding:0.8rem;background:#f3f3f6;border-radius:6px;text-decoration:none;color:#26292c;">
                            <img src="{{ \App\Support\MinimalCatalog::img($ec['img']) }}" alt="{{ $ec['title'] }}" style="width:4.8rem;height:6rem;object-fit:cover;border-radius:4px;">
                            <div>
                                <div style="font-weight:600;font-size:1.4rem;">{{ $ec['title'] }}</div>
                                <div style="font-size:1.2rem;color:#61676d;">{{ $ec['count'] }} items</div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick View Drawer -->
<div class="drawer_wrapper color-scheme-1" id="quick_view_drawer" aria-hidden="true" role="dialog" aria-label="Product Quick View">
    <div class="drawer_wrapper_inner" style="position:relative;display:flex;flex-direction:column;">
        <div class="drawer_close_btn_wrapper" style="z-index:5;top:1.4rem;right:1.4rem;">
            <button type="button" class="drawer_close_btn" data-drawer-close aria-label="Close quick view">
                <svg width="14" height="14" viewBox="0 0 14 14" fill="none"><path d="M1 1L13 13M13 1L1 13" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            </button>
        </div>
        <div style="flex:1;overflow-y:auto;padding:2.4rem 3rem;" data-quick-view-body>
            <!-- Populated by JS -->
        </div>
    </div>
</div>

<!-- Newsletter Promo Modal -->
<div class="minimal-modal-backdrop" id="promo_newsletter_modal" aria-hidden="true">
    <div class="minimal-filter-modal" style="max-width:48rem;padding:3.6rem;text-align:center;position:relative;">
        <button type="button" class="drawer_close_btn" data-promo-close aria-label="Close promotion modal" style="position:absolute;top:1.4rem;right:1.4rem;">
            <svg width="14" height="14" viewBox="0 0 14 14" fill="none"><path d="M1 1L13 13M13 1L1 13" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
        </button>
        <p style="font-size:1.2rem;letter-spacing:.1em;text-transform:uppercase;color:#61676d;margin-bottom:0.8rem;">EXCLUSIVE ACCESS</p>
        <h2 class="h3" style="margin-bottom:1rem;">JOIN THE COMMUNITY</h2>
        <p style="font-size:1.4rem;color:#4a4e54;margin-bottom:2.2rem;">Subscribe to receive 15% off your first order, seasonal lookbooks, and early access to new arrivals.</p>
        <form data-minimal-newsletter-form style="display:flex;flex-direction:column;gap:1.2rem;">
            <input type="email" name="email" placeholder="Enter your email address" required style="width:100%;padding:1.2rem 1.4rem;border:1px solid #d7d9df;border-radius:6px;background:#f3f3f6;font-size:1.4rem;">
            <button type="submit" class="btn_a" style="width:100%;">SUBSCRIBE &amp; GET 15% OFF</button>
            <p class="mini-text form_success_message hidden" data-newsletter-success style="position:static;justify-content:center;"></p>
        </form>
    </div>
</div>

<!-- Lightbox Zoom -->
<div class="minimal-lightbox" id="minimal_lightbox" aria-hidden="true">
    <button type="button" class="minimal-lightbox-close" data-lightbox-close aria-label="Close zoom">&times;</button>
    <img src="" alt="Zoomed product preview" data-lightbox-img>
</div>

<!-- Toast -->
<div class="minimal-toast" data-minimal-toast role="status" aria-live="polite"></div>
