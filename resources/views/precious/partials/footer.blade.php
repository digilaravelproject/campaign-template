<footer class="pr-footer" data-theme-section-id="theme-footer">
    <div class="pr-footer-main">
        <div class="pr-footer-grid">
            <div class="pr-footer-col">
                <h2 class="pr-footer-heading">Menu Links</h2>
                <ul class="pr-footer-links">
                    <li><a href="{{ route('precious.collections') }}">Shop By Collection</a></li>
                    <li><a href="{{ route('precious.collection', 'new-in') }}">Shop By Brands</a></li>
                    <li><a href="{{ route('precious.collection', 'engagements') }}">Engagements</a></li>
                    <li><a href="{{ route('precious.collection', 'birthday-gifts') }}">Birthday Gifts</a></li>
                </ul>
            </div>

            <div class="pr-footer-col">
                <h2 class="pr-footer-heading">Information</h2>
                <ul class="pr-footer-links">
                    <li><a href="{{ route('precious.about') }}">About</a></li>
                    <li><a href="{{ route('precious.blog') }}">Blog</a></li>
                    <li><a href="{{ route('precious.contact') }}">Contact</a></li>
                </ul>
            </div>

            <div class="pr-footer-col">
                <h2 class="pr-footer-heading">Need Help?</h2>
                <ul class="pr-footer-links">
                    <li><a href="{{ route('precious.policy', 'privacy-policy') }}">Privacy policy</a></li>
                    <li><a href="{{ route('precious.policy', 'terms-of-service') }}">Terms &amp; Condition</a></li>
                    <li><a href="{{ route('precious.policy', 'refund-policy') }}">Refund Policy</a></li>
                </ul>
            </div>

            <div class="pr-footer-col pr-footer-newsletter-col">
                <div class="pr-footer-newsletter-inner">
                    <h2 class="pr-footer-heading">Save 10% on your first order</h2>
                    <p class="pr-footer-desc">Entice customers to sign up for your mailing list with discounts or exclusive offers.</p>

                    <form class="pr-footer-newsletter-form" data-newsletter-form novalidate>
                        <div class="pr-footer-input-row">
                            <span class="pr-mail-icon" aria-hidden="true">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                    <rect x="3" y="5" width="18" height="14" rx="1"/>
                                    <path d="M3 7l9 6 9-6"/>
                                </svg>
                            </span>
                            <div class="pr-floating-field">
                                <input type="email" name="email" id="prFooterEmail" placeholder="Enter Your Email Address" required>
                                <label for="prFooterEmail">Enter Your Email Address</label>
                            </div>
                            <button type="submit" aria-label="Subscribe">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                                    <path d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z" stroke-linejoin="round"/>
                                </svg>
                            </button>
                        </div>
                        <p class="pr-form-feedback" aria-live="polite"></p>
                    </form>

                    <div class="pr-footer-socials">
                        <a href="https://www.facebook.com" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M13.5 9H16V6h-2.5C11.57 6 10 7.57 10 9.5V11H8v3h2v7h3v-7h2.5l.5-3H13V9.5c0-.28.22-.5.5-.5z"/></svg>
                        </a>
                        <a href="https://x.com" target="_blank" rel="noopener noreferrer" aria-label="X">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                        </a>
                        <a href="https://www.instagram.com" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>
                        </a>
                        <a href="https://www.youtube.com" target="_blank" rel="noopener noreferrer" aria-label="YouTube">
                            <svg width="21" height="21" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21.58 7.19a2.75 2.75 0 0 0-1.94-1.94C17.93 4.8 12 4.8 12 4.8s-5.93 0-7.64.45A2.75 2.75 0 0 0 2.42 7.19C2 8.9 2 12 2 12s0 3.1.42 4.81a2.75 2.75 0 0 0 1.94 1.94c1.71.45 7.64.45 7.64.45s5.93 0 7.64-.45a2.75 2.75 0 0 0 1.94-1.94C22 15.1 22 12 22 12s0-3.1-.42-4.81zM10 15.2V8.8l5.5 3.2-5.5 3.2z"/></svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="pr-footer-bottom">
        <div class="pr-footer-bottom-inner">
            <div class="pr-footer-locale">
                <button type="button" class="pr-locale-trigger pr-footer-locale-btn" data-open-locale aria-label="Select currency and language">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <circle cx="12" cy="12" r="9.5"/>
                        <path d="M2.5 12h19M12 2.5a14.5 14.5 0 0 1 0 19M12 2.5a14.5 14.5 0 0 0 0 19"/>
                    </svg>
                    <span class="pr-active-currency-label">USD $</span>
                </button>
            </div>

            <div class="pr-footer-copyright">
                <small>&copy; {{ date('Y') }}, <a href="{{ route('precious.home') }}">Adorn Precious</a>. All rights reserved.</small>
            </div>

            <div class="pr-footer-payments" aria-label="Accepted payment methods">
                <ul>
                    <li title="Visa"><span>VISA</span></li>
                    <li title="Mastercard"><span>MC</span></li>
                    <li title="American Express"><span>AMEX</span></li>
                    <li title="PayPal"><span>PayPal</span></li>
                    <li title="Diners Club"><span>Diners</span></li>
                    <li title="Discover"><span>Discover</span></li>
                </ul>
            </div>
        </div>
    </div>
</footer>
