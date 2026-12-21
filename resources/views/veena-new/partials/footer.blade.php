@php
    $logos = \App\Support\VeenaNewCatalog::logos();
@endphp

<footer class="vn-footer" data-theme-section-id="theme-footer">
    {{-- Top Bar: Socials | Logo | Phone --}}
    <div class="vn-footer__top">
        <div class="page-width">
            <div class="vn-footer__top-grid">
                <div class="vn-footer__socials">
                    <a href="{{ route('veena-new.about') }}" aria-label="Facebook">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                    </a>
                    <a href="{{ route('veena-new.collections') }}" aria-label="Instagram">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                    </a>
                    <a href="{{ route('veena-new.blog') }}" aria-label="YouTube">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"/><polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02"/></svg>
                    </a>
                    <a href="{{ route('veena-new.collection', 'best-selling') }}" aria-label="TikTok">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5"/></svg>
                    </a>
                </div>

                <div class="vn-footer__logo">
                    <a href="{{ route('veena-new.home') }}">
                        <img src="{{ \App\Support\VeenaNewCatalog::img($logos['light']) }}" alt="Outfit.">
                    </a>
                </div>

                <div class="vn-footer__phone">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                    <span>Call us: <strong>+0123-456-789</strong></span>
                </div>
            </div>
        </div>
    </div>

    {{-- Main 5 Columns --}}
    <div class="vn-footer__main">
        <div class="page-width">
            <div class="vn-footer__cols">
                <div class="vn-footer__col">
                    <h2>Sign Up To Our Newsletter</h2>
                    <p>Stay updated with our latest collections and exclusive offers.</p>
                    <form class="vn-footer__newsletter-form" data-newsletter-form>
                        <input type="email" name="email" placeholder="Email" required aria-label="Newsletter email">
                        <button type="submit">Subscribe</button>
                    </form>
                    <div data-newsletter-msg style="font-size:1.3rem;margin-bottom:0.6rem;"></div>
                    <p style="font-size:1.3rem;">By subscribing, you agree to our <a href="{{ route('veena-new.policy', 'privacy-policy') }}" style="text-decoration:underline;">Privacy Policy</a>.</p>
                </div>

                <div class="vn-footer__col">
                    <h2>Quick links</h2>
                    <ul>
                        <li><a href="{{ route('veena-new.collections') }}">Trends</a></li>
                        <li><a href="{{ route('veena-new.collection', 'mens') }}">Men's</a></li>
                        <li><a href="{{ route('veena-new.collection', 'womens') }}">Women's</a></li>
                        <li><a href="{{ route('veena-new.collection', 'best-selling') }}">Latest Styles</a></li>
                        <li><a href="{{ route('veena-new.feature') }}">Theme Feature</a></li>
                    </ul>
                </div>

                <div class="vn-footer__col">
                    <h2>Information</h2>
                    <ul>
                        <li><a href="{{ route('veena-new.about') }}">About us</a></li>
                        <li><a href="{{ route('veena-new.contact') }}">Contact</a></li>
                        <li><a href="{{ route('veena-new.faqs') }}">FAQs</a></li>
                        <li><a href="{{ route('veena-new.blog') }}">The Style Journal</a></li>
                    </ul>
                </div>

                <div class="vn-footer__col">
                    <h2>Extra</h2>
                    <ul>
                        <li><a href="{{ route('veena-new.collection', 'accessories') }}">Accessories</a></li>
                        <li><a href="{{ route('veena-new.collection', 'women-bags') }}">Bags</a></li>
                        <li><a href="{{ route('veena-new.collection', 'best-selling') }}">Best Selling</a></li>
                        <li><a href="{{ route('veena-new.collection', 'mens-jacket') }}">Men's Jacket</a></li>
                        <li><a href="{{ route('veena-new.collection', 'womens-shirt') }}">Women's Jacket</a></li>
                        <li><a href="{{ route('veena-new.collection', 'shoes') }}">Shoes</a></li>
                    </ul>
                </div>

                <div class="vn-footer__col">
                    <h2>Contact Info</h2>
                    <p>Address: 4800 San Mateo Ln NE</p>
                    <p><a href="tel:0123-456-789">0123-456-789</a></p>
                    <p>Email: <a href="mailto:demo@demo.com">demo@demo.com</a></p>
                    <p><a href="{{ route('veena-new.contact') }}" style="text-decoration:underline;">Find a nearest Store location</a></p>
                </div>
            </div>
        </div>
    </div>

    {{-- Bottom Policies, Localization & Payments --}}
    <div class="vn-footer__bottom">
        <div class="page-width">
            <div class="vn-footer__bottom-row" style="margin-bottom:1.4rem;">
                <div class="vn-footer__policy-links">
                    <a href="{{ route('veena-new.policy', 'refund-policy') }}">Refund policy</a>
                    <span>|</span>
                    <a href="{{ route('veena-new.policy', 'privacy-policy') }}">Privacy policy</a>
                    <span>|</span>
                    <a href="{{ route('veena-new.policy', 'terms-of-service') }}">Terms of service</a>
                </div>

                <div class="vn-footer__locale">
                    <select aria-label="Language">
                        <option value="en">English</option>
                        <option value="bn">বাংলা</option>
                        <option value="fr">Français</option>
                    </select>
                    <select id="vnCurrencySelect" aria-label="Currency">
                        <option value="INR">India ( ₹ )</option>
                        <option value="USD">United States ( $ )</option>
                        <option value="EUR">France ( € )</option>
                    </select>
                </div>
            </div>

            <div class="vn-footer__bottom-row">
                <div>&copy; 2026, Veena Theme Fashion &nbsp; Powered by Outfit.</div>
                <div class="vn-footer__payments">
                    <span class="vn-pay-pill">VISA</span>
                    <span class="vn-pay-pill">MC</span>
                    <span class="vn-pay-pill">AMEX</span>
                    <span class="vn-pay-pill">PayPal</span>
                    <span class="vn-pay-pill">Diners</span>
                    <span class="vn-pay-pill">Discover</span>
                </div>
            </div>
        </div>
    </div>
</footer>
