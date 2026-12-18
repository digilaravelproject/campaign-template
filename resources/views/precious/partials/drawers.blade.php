<!-- Backdrop -->
<div class="pr-drawer-backdrop" id="prDrawerBackdrop"></div>

<!-- Mobile Navigation Drawer -->
<aside class="pr-drawer pr-mobile-drawer" id="prMobileDrawer" aria-label="Mobile menu" aria-hidden="true">
    <div class="pr-drawer-head">
        <a href="{{ route('precious.home') }}" class="pr-mobile-drawer-logo">
            <img src="{{ \App\Support\PreciousCatalog::img('files/Precious_Logo_Black.svg') }}" alt="Adorn Precious" width="120" height="34">
        </a>
        <button type="button" class="pr-drawer-close" data-close-drawers aria-label="Close menu">&times;</button>
    </div>
    <nav class="pr-mobile-nav">
        <ul>
            <li><a href="{{ route('precious.home') }}">Home</a></li>
            <li class="pr-mob-acc">
                <button type="button" class="pr-mob-acc-btn" aria-expanded="false">
                    <span>Shop</span>
                    <span class="pr-mob-plus">+</span>
                </button>
                <div class="pr-mob-acc-panel">
                    <a href="{{ route('precious.collection', 'all') }}">All Jewelry</a>
                    <a href="{{ route('precious.collection', 'new-in') }}">New In</a>
                    <a href="{{ route('precious.collection', 'necklaces') }}">Necklaces</a>
                    <a href="{{ route('precious.collection', 'rings') }}">Rings</a>
                    <a href="{{ route('precious.collection', 'earrings') }}">Earrings</a>
                    <a href="{{ route('precious.collection', 'bracelets') }}">Bracelets</a>
                </div>
            </li>
            <li><a href="{{ route('precious.blog') }}">Blog</a></li>
            <li><a href="{{ route('precious.contact') }}">Contact</a></li>
            <li><a href="{{ route('precious.about') }}">About Us</a></li>
            <li><a href="{{ route('precious.collections') }}">Presets &amp; Collections</a></li>
            <li><a href="{{ route('precious.account') }}">Account</a></li>
        </ul>
    </nav>
    <div class="pr-mobile-drawer-foot">
        <button type="button" class="pr-btn pr-btn-outline-dark pr-btn-sm" data-open-locale>
            Currency &amp; Language (<span class="pr-active-currency-label">USD $</span>)
        </button>
    </div>
</aside>

<!-- Predictive Search Drawer -->
<aside class="pr-search-drawer" id="prSearchDrawer" aria-label="Search store" aria-hidden="true">
    <div class="pr-search-drawer-inner">
        <div class="pr-search-bar-row">
            <form action="{{ route('precious.search') }}" method="get" class="pr-search-form">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                    <circle cx="11" cy="11" r="7.5"/>
                    <path d="M20.5 20.5l-4.2-4.2" stroke-linecap="round"/>
                </svg>
                <input type="search" name="q" id="prSearchInput" placeholder="Search jewelry, rings, necklaces..." autocomplete="off">
                <button type="submit" class="pr-btn pr-btn-primary pr-btn-sm">Search</button>
            </form>
            <button type="button" class="pr-drawer-close" data-close-drawers aria-label="Close search">&times;</button>
        </div>
        <div class="pr-search-results-wrap" id="prSearchResults"></div>
    </div>
</aside>

<!-- Slide-Over Cart Drawer -->
<aside class="pr-drawer pr-cart-drawer" id="prCartDrawer" aria-label="Shopping bag" aria-hidden="true">
    <div class="pr-drawer-head">
        <h2>Your Bag (<span id="prDrawerCartCount">0</span>)</h2>
        <button type="button" class="pr-drawer-close" data-close-drawers aria-label="Close bag">&times;</button>
    </div>

    <div class="pr-free-shipping-bar" id="prFreeShippingBar">
        <p class="pr-shipping-msg" id="prShippingMsg">Spend $99.00 more to unlock Free Shipping</p>
        <div class="pr-shipping-track"><div class="pr-shipping-fill" id="prShippingFill" style="width:0%"></div></div>
    </div>

    <div class="pr-cart-drawer-body" id="prCartDrawerBody"></div>

    <div class="pr-cart-drawer-foot" id="prCartDrawerFoot">
        <div class="pr-cart-subtotal-row">
            <span>Estimated total</span>
            <strong id="prCartDrawerSubtotal">$0.00</strong>
        </div>
        <p class="pr-cart-tax-note">Taxes, discounts and shipping calculated at checkout.</p>
        <div class="pr-cart-drawer-actions">
            <a href="{{ route('precious.cart') }}" class="pr-btn pr-btn-outline-dark">View Cart</a>
            <a href="{{ route('precious.checkout') }}" class="pr-btn pr-btn-primary">Check Out</a>
        </div>
    </div>
</aside>

<!-- Quick Add / Variant Modal -->
<div class="pr-modal" id="prQuickAddModal" aria-hidden="true" role="dialog" aria-modal="true">
    <div class="pr-modal-dialog pr-quick-add-dialog">
        <button type="button" class="pr-drawer-close" data-close-modals aria-label="Close quick view">&times;</button>
        <div id="prQuickAddContent"></div>
    </div>
</div>

<!-- Localization (Currency & Language) Modal -->
<div class="pr-modal" id="prLocaleModal" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="prLocaleTitle">
    <div class="pr-modal-dialog pr-locale-dialog">
        <div class="pr-modal-head">
            <h3 id="prLocaleTitle">Country / Currency &amp; Language</h3>
            <button type="button" class="pr-drawer-close" data-close-modals aria-label="Close">&times;</button>
        </div>
        <div class="pr-locale-body">
            <label for="prCurrencySelect">Currency</label>
            <select id="prCurrencySelect">
                <option value="USD">United States (USD $)</option>
                <option value="INR">India (INR Rs.)</option>
                <option value="EUR">European Union (EUR &euro;)</option>
                <option value="GBP">United Kingdom (GBP &pound;)</option>
            </select>

            <label for="prLanguageSelect">Language</label>
            <select id="prLanguageSelect">
                <option value="en">English</option>
                <option value="fr">Fran&ccedil;ais</option>
            </select>

            <button type="button" class="pr-btn pr-btn-primary" id="prApplyLocaleBtn">Apply Preferences</button>
        </div>
    </div>
</div>
