@php
    $a = fn (string $file) => \App\Support\VeenaCatalog::asset($file);
@endphp
<footer class="veena-footer">
    <div class="page-width">
        <div class="veena-footer__top">
            <div class="veena-footer__socials" aria-label="Social media">
                <a href="#facebook" aria-label="Facebook">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5z"/></svg>
                </a>
                <a href="#twitter" aria-label="Twitter">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                </a>
                <a href="#instagram" aria-label="Instagram">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg>
                </a>
                <a href="#pinterest" aria-label="Pinterest">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 00-3.64 19.31c-.05-.83-.1-2.1.02-3 .11-.82.7-5.22.7-5.22s-.18-.36-.18-.89c0-.83.48-1.45 1.08-1.45.51 0 .76.38.76.84 0 .51-.33 1.28-.5 1.99-.14.6.3 1.09.89 1.09 1.07 0 1.89-1.13 1.89-2.76 0-1.44-1.04-2.45-2.52-2.45-1.72 0-2.73 1.29-2.73 2.62 0 .52.2 1.08.45 1.38.05.06.06.11.04.17l-.17.7c-.03.11-.09.13-.21.08-.77-.36-1.25-1.49-1.25-2.4 0-1.95 1.42-3.74 4.09-3.74 2.15 0 3.82 1.53 3.82 3.58 0 2.13-1.34 3.85-3.21 3.85-.63 0-1.22-.33-1.42-.71l-.39 1.47c-.14.54-.52 1.21-.77 1.62A10 10 0 1012 2z"/></svg>
                </a>
                <a href="#youtube" aria-label="YouTube">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M21.58 7.19a2.75 2.75 0 00-1.94-1.94C17.93 4.8 12 4.8 12 4.8s-5.93 0-7.64.45a2.75 2.75 0 00-1.94 1.94C2 8.9 2 12 2 12s0 3.1.42 4.81a2.75 2.75 0 001.94 1.94c1.71.45 7.64.45 7.64.45s5.93 0 7.64-.45a2.75 2.75 0 001.94-1.94C22 15.1 22 12 22 12s0-3.1-.42-4.81zM10 15.2V8.8L15.6 12 10 15.2z"/></svg>
                </a>
            </div>

            <a href="{{ route('veena.home') }}" class="veena-footer__logo" aria-label="Outfit.">
                <img src="{{ $a('8eaf5e89b503d026.svg') }}" alt="Outfit." width="108" height="24">
            </a>

            <div class="veena-footer__contact">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 16.92z"/></svg>
                <span>Call us:</span>
                <a href="tel:+0123456789">+0123-456-789</a>
            </div>
        </div>

        <div class="veena-footer__grid">
            <details class="veena-footer__col" open>
                <summary class="veena-footer__heading">
                    <span>Discover Brands</span>
                    <svg class="veena-footer__caret" width="12" height="12" viewBox="0 0 12 12" fill="none"><path d="M2.5 4.5L6 8l3.5-3.5" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
                </summary>
                <ul class="veena-footer__links">
                    <li><a href="{{ route('veena.about') }}">Our Story &amp; Ethos</a></li>
                    <li><a href="{{ route('veena.collection', 'best-selling') }}">Signature Best Sellers</a></li>
                    <li><a href="{{ route('veena.collection', 'latest-styles') }}">Seasonal Edit</a></li>
                    <li><a href="{{ route('veena.blog') }}">The Style Journal</a></li>
                    <li><a href="{{ route('veena.contact') }}">Store Locator</a></li>
                </ul>
            </details>

            <details class="veena-footer__col" open>
                <summary class="veena-footer__heading">
                    <span>Collection</span>
                    <svg class="veena-footer__caret" width="12" height="12" viewBox="0 0 12 12" fill="none"><path d="M2.5 4.5L6 8l3.5-3.5" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
                </summary>
                <ul class="veena-footer__links">
                    <li><a href="{{ route('veena.collection', 'jackets') }}">Casual Jackets</a></li>
                    <li><a href="{{ route('veena.collection', 'accessories') }}">Summer Hats</a></li>
                    <li><a href="{{ route('veena.collection', 'bags') }}">Leather Bags</a></li>
                    <li><a href="{{ route('veena.collection', 'shoes') }}">Formal Shoes</a></li>
                    <li><a href="{{ route('veena.collection', 'men') }}">Men's Clothing</a></li>
                    <li><a href="{{ route('veena.collection', 'women') }}">Women's Clothing</a></li>
                </ul>
            </details>

            <details class="veena-footer__col" open>
                <summary class="veena-footer__heading">
                    <span>About Us</span>
                    <svg class="veena-footer__caret" width="12" height="12" viewBox="0 0 12 12" fill="none"><path d="M2.5 4.5L6 8l3.5-3.5" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
                </summary>
                <ul class="veena-footer__links">
                    <li><a href="{{ route('veena.about') }}">About Outfit</a></li>
                    <li><a href="{{ route('veena.feature') }}">Theme Features</a></li>
                    <li><a href="{{ route('veena.collections') }}">Shop All Collections</a></li>
                    <li><a href="{{ route('veena.account') }}">Customer Account</a></li>
                    <li><a href="{{ route('veena.contact') }}">Contact Us</a></li>
                </ul>
            </details>

            <details class="veena-footer__col" open>
                <summary class="veena-footer__heading">
                    <span>Help &amp; Support</span>
                    <svg class="veena-footer__caret" width="12" height="12" viewBox="0 0 12 12" fill="none"><path d="M2.5 4.5L6 8l3.5-3.5" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
                </summary>
                <ul class="veena-footer__links">
                    <li><a href="{{ route('veena.faqs') }}">FAQs</a></li>
                    <li><a href="{{ route('veena.search') }}">Search Store</a></li>
                    <li><a href="{{ route('veena.cart') }}">Shopping Bag</a></li>
                    <li><a href="{{ route('veena.policy', 'refund-policy') }}">Shipping &amp; Returns</a></li>
                    <li><a href="{{ route('veena.policy', 'privacy-policy') }}">Privacy Policy</a></li>
                </ul>
            </details>

            <div class="veena-footer__newsletter">
                <h3 class="veena-footer__heading">Newsletter</h3>
                <p class="veena-footer__news-copy">Sign up for exclusive seasonal drops, styling notes, and 10% off your first order.</p>
                <form class="veena-newsletter-form" data-newsletter-form>
                    <label for="veena-footer-email" class="sr-only">Email address</label>
                    <input id="veena-footer-email" type="email" name="email" placeholder="Email address" required>
                    <button type="submit" aria-label="Subscribe">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                    </button>
                </form>
                <p class="veena-newsletter-status" data-newsletter-status aria-live="polite"></p>
            </div>
        </div>

        <div class="veena-footer__bottom">
            <div class="veena-footer__legal">
                <div class="veena-footer__locale">
                    <span class="veena-locale-pill">English</span>
                    <span class="veena-locale-pill">India ( &#8377; )</span>
                </div>
                <p class="veena-footer__copyright">
                    &copy; {{ date('Y') }} Outfit. Powered by Veena.
                    <span class="veena-footer__dot">&middot;</span>
                    <a href="{{ route('veena.policy', 'refund-policy') }}">Refund policy</a>
                    <span class="veena-footer__dot">&middot;</span>
                    <a href="{{ route('veena.policy', 'privacy-policy') }}">Privacy policy</a>
                    <span class="veena-footer__dot">&middot;</span>
                    <a href="{{ route('veena.policy', 'terms-of-service') }}">Terms of service</a>
                </p>
            </div>

            <div class="veena-footer__payments" aria-label="Accepted payment methods">
                <img src="{{ $a('bf5256fb44e6a17f.svg') }}" alt="Visa" width="38" height="24" loading="lazy">
                <img src="{{ $a('1ff74ea54090d241.svg') }}" alt="Mastercard" width="38" height="24" loading="lazy">
                <img src="{{ $a('c48b2af99b287452.svg') }}" alt="American Express" width="38" height="24" loading="lazy">
                <img src="{{ $a('c155bc01f112a782.svg') }}" alt="PayPal" width="38" height="24" loading="lazy">
                <img src="{{ $a('cecc5b13d76292ef.svg') }}" alt="Diners Club" width="38" height="24" loading="lazy">
                <img src="{{ $a('3648115d26be0060.svg') }}" alt="Discover" width="38" height="24" loading="lazy">
            </div>
        </div>
    </div>
</footer>

<button type="button" class="veena-scroll-top" id="veena-scroll-top" aria-label="Back to top">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="18 15 12 9 6 15"/></svg>
</button>
