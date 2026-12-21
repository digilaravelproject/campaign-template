<!-- Contact Icon Strip -->
<section class="h-contact-strip" aria-label="Store contact highlights" data-theme-section-id="theme-footer">
    <div class="hyper-container">
        <div class="h-contact-strip__grid">
            <div class="h-contact-strip__item">
                <span class="h-contact-strip__icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/><path d="M8 9h.01M12 9h.01M16 9h.01"/></svg>
                </span>
                <div>
                    <b>Customer Service</b>
                    <span>Mon–Sat, 9am–6pm EST.</span>
                </div>
            </div>

            <div class="h-contact-strip__item">
                <span class="h-contact-strip__icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                </span>
                <div>
                    <b>Call Us</b>
                    <a href="tel:+18882341234">+1 888-234-1234 (toll-free)</a>
                </div>
            </div>

            <div class="h-contact-strip__item">
                <span class="h-contact-strip__icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/></svg>
                </span>
                <div>
                    <b>Get in Touch</b>
                    <a href="mailto:touch@garacestore.com">touch@garacestore.com</a>
                </div>
            </div>

            <div class="h-contact-strip__item">
                <span class="h-contact-strip__icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 21s-7-6.2-7-11.5a7 7 0 1 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg>
                </span>
                <div>
                    <b>Address</b>
                    <a href="{{ route('hyper.stores') }}">382 NE 191st St # 87394 Miami</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Main Footer -->
<footer class="h-footer" data-theme-section-id="theme-footer">
    <div class="hyper-container">
        <div class="h-footer__top">
            <div class="h-footer__newsletter">
                <h3>Join Our Newsletter</h3>
                <p>Sign up to our newsletter &amp; receive 10% off your first order.</p>
                <form class="h-newsletter-form" data-newsletter-form>
                    <input type="email" required placeholder="Enter your email" aria-label="Email address for newsletter">
                    <button type="submit" class="h-btn h-btn--dark">Sign Up</button>
                </form>
                <p class="h-footer__legal-note">
                    By subscribing you agree to the
                    <a href="{{ route('hyper.policy', 'terms-of-service') }}">Terms of Services</a>
                    and
                    <a href="{{ route('hyper.policy', 'privacy-policy') }}">Privacy Policy</a>.
                </p>
            </div>

            <div class="h-footer__col">
                <h4>Company</h4>
                <ul>
                    <li><a href="{{ route('hyper.about') }}">About us</a></li>
                    <li><a href="{{ route('hyper.contact') }}">Contact</a></li>
                    <li><a href="{{ route('hyper.faqs') }}">FAQs</a></li>
                    <li><a href="{{ route('hyper.blog') }}">Blog</a></li>
                    <li><a href="{{ route('hyper.stores') }}">Find a Store</a></li>
                </ul>
            </div>

            <div class="h-footer__col">
                <h4>Collection</h4>
                <ul>
                    <li><a href="{{ route('hyper.collection', 'tables') }}">Tables</a></li>
                    <li><a href="{{ route('hyper.collection', 'bend-chairs') }}">Bow Chairs</a></li>
                    <li><a href="{{ route('hyper.collection', 'press-tables') }}">Turn Table</a></li>
                    <li><a href="{{ route('hyper.collection', 'turn-chairs') }}">Turn Chair</a></li>
                    <li><a href="{{ route('hyper.collection', 'bar-chairs') }}">Cross Bar Chair</a></li>
                </ul>
            </div>

            <div class="h-footer__col">
                <h4>Shop</h4>
                <ul>
                    <li><a href="{{ route('hyper.collection', 'sofas') }}">Sofas</a></li>
                    <li><a href="{{ route('hyper.collection', 'outdoor') }}">Outdoor</a></li>
                    <li><a href="{{ route('hyper.collection', 'seating') }}">Seating</a></li>
                    <li><a href="{{ route('hyper.collection', 'lighting') }}">Lighting</a></li>
                    <li><a href="{{ route('hyper.collection', 'accessories') }}">Accessories</a></li>
                </ul>
            </div>
        </div>

        <div class="h-footer__bottom">
            <div class="h-footer__bottom-left">
                <div class="h-currency-wrap">
                    <button type="button" class="h-currency-btn" style="color:#000;font-weight:600" data-currency-toggle>
                        <span data-currency-label>🇺🇸 United States (USD $)</span>
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m18 15-6-6-6 6"/></svg>
                    </button>
                </div>

                <div class="h-payment-badges" aria-label="Accepted payment methods">
                    <span class="h-payment-chip" style="color:#1a1f71">VISA</span>
                    <span class="h-payment-chip" style="color:#eb001b">●● MC</span>
                    <span class="h-payment-chip" style="color:#006fcf">AMEX</span>
                    <span class="h-payment-chip" style="color:#003087">PayPal</span>
                    <span class="h-payment-chip">DINERS</span>
                    <span class="h-payment-chip" style="color:#ff6000">DISCOVER</span>
                </div>
            </div>

            <div class="h-social-circles" aria-label="Follow Hyper Garace">
                <a class="h-social-circle" href="{{ route('hyper.blog') }}" aria-label="Facebook"><svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5z"/></svg></a>
                <a class="h-social-circle" href="{{ route('hyper.blog') }}" aria-label="X"><svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg></a>
                <a class="h-social-circle" href="{{ route('hyper.blog') }}" aria-label="Instagram"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/></svg></a>
                <a class="h-social-circle" href="{{ route('hyper.blog') }}" aria-label="TikTok"><svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.28 0 .54.04.79.1V9.01a6.33 6.33 0 0 0-.79-.05 6.34 6.34 0 0 0-6.34 6.34 6.34 6.34 0 0 0 6.34 6.34 6.34 6.34 0 0 0 6.33-6.34V8.69a8.18 8.18 0 0 0 4.78 1.52V6.76a4.85 4.85 0 0 1-1.01-.07z"/></svg></a>
                <a class="h-social-circle" href="{{ route('hyper.blog') }}" aria-label="YouTube"><svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor"><path d="M21.58 7.19a2.75 2.75 0 0 0-1.94-1.95C17.93 4.75 12 4.75 12 4.75s-5.93 0-7.64.49A2.75 2.75 0 0 0 2.42 7.19 28.7 28.7 0 0 0 2 12a28.7 28.7 0 0 0 .42 4.81 2.75 2.75 0 0 0 1.94 1.95c1.71.49 7.64.49 7.64.49s5.93 0 7.64-.49a2.75 2.75 0 0 0 1.94-1.95A28.7 28.7 0 0 0 22 12a28.7 28.7 0 0 0-.42-4.81zM10 15V9l5.2 3z"/></svg></a>
            </div>

            <div class="h-footer__copyright">
                <span>© {{ date('Y') }} Hyper Garace. All rights reserved.</span>
                <div class="h-footer__policies">
                    <a href="{{ route('hyper.policy', 'terms-of-service') }}">Terms of Service</a>
                    <a href="{{ route('hyper.policy', 'privacy-policy') }}">Privacy Policy</a>
                </div>
            </div>
        </div>
    </div>
</footer>
