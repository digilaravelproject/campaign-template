<footer class="main_footer_wrapper social_position--newsletter color-scheme-4 fixed_reveal fixed_reveal_off fixed_reveal--mobile_false nav_f_p--bottom" data-theme-section-id="theme-footer">
    <div class="footer_flow">
        <div class="footer_newsletter_wrapper fn-true fn--top fn--logo_col">
            <div class="container">
                <div class="footer_newsletter_inner">
                    <div class="fn_logo_col">
                        <a href="{{ route('minimal.home') }}" class="fn_logo_link" aria-label="MINIMAL Home">
                            <img src="{{ \App\Support\MinimalCatalog::img('Minimal_24845241-5c10-4226-b6ee-a21a77a4a795.svg') }}" alt="MINIMAL" width="500" height="100" loading="lazy" class="fn_logo_img">
                        </a>
                    </div>

                    <div class="fn_content_col fn_content_col--active">
                        <div class="footer_block_head">
                            <h3 class="h2">JOIN THE FASHION COMMUNITY</h3>
                            <div class="footer_newsletter_text rte">
                                <p>Be The First To Discover New Collections, Exclusive Offers, Seasonal Trends, And Style Inspiration.</p>
                            </div>
                        </div>

                        <div class="footer_newsletter_form_wrapper">
                            <form class="footer_newsletter_form" data-minimal-newsletter-form novalidate>
                                <div class="footer_newsletter_field_wrapper">
                                    <div class="footer_newsletter_field_inner">
                                        <div class="input_field_wrapper">
                                            <div class="input_wrapper_inner">
                                                <input id="FooterNewsletterEmail" type="email" name="email" autocomplete="email" placeholder="Email address..." required>
                                                <label class="newsletter_field_label" for="FooterNewsletterEmail">Email address...</label>
                                            </div>
                                        </div>
                                        <button type="submit" class="footer_newsletter_form_btn btn_a" aria-label="SUBSCRIBE">SUBSCRIBE</button>
                                    </div>
                                    <p class="mini-text manual_form_error_msg hidden" data-newsletter-error>Please enter a valid email address.</p>
                                    <p class="mini-text form_success_message hidden" data-newsletter-success style="position:static;margin-top:0.8rem;"></p>
                                </div>
                            </form>

                            <div class="footer_social_media_icons_wrapper fn_social">
                                <ul class="social_icons_wrapper" role="list">
                                    <li class="social__item">
                                        <a href="{{ route('minimal.home') }}#facebook" class="social__link" aria-label="Facebook">
                                            <span class="icon_wrapper">
                                                <svg width="18" height="18" viewBox="0 0 18 18" fill="none"><path d="M9 0C4.02948 0 0 4.02948 0 9C0 13.2206 2.90592 16.7623 6.82596 17.735V11.7504H4.97016V9H6.82596V7.81488C6.82596 4.75164 8.21232 3.3318 11.2198 3.3318C11.79 3.3318 12.7739 3.44376 13.1764 3.55536V6.04836C12.964 6.02604 12.595 6.01488 12.1367 6.01488C10.661 6.01488 10.0908 6.57396 10.0908 8.02728V9H13.0306L12.5255 11.7504H10.0908V17.9341C14.5472 17.3959 18.0004 13.6015 18.0004 9C18 4.02948 13.9705 0 9 0Z" fill="white"/></svg>
                                            </span>
                                            <span>Facebook</span>
                                        </a>
                                    </li>
                                    <li class="social__item">
                                        <a href="{{ route('minimal.home') }}#instagram" class="social__link" aria-label="Instagram">
                                            <span class="icon_wrapper">
                                                <svg width="18" height="18" viewBox="0 0 18 18" fill="none"><path d="M9 1.6207C11.4047 1.6207 11.6895 1.63125 12.6352 1.67344C13.5141 1.71211 13.9887 1.85977 14.3051 1.98281C14.7234 2.14453 15.0258 2.34141 15.3387 2.6543C15.6551 2.9707 15.8484 3.26953 16.0102 3.68789C16.1332 4.0043 16.2809 4.48242 16.3195 5.35781C16.3617 6.30703 16.3723 6.5918 16.3723 8.99297C16.3723 11.3977 16.3617 11.6824 16.3195 12.6281C16.2809 13.507 16.1332 13.9816 16.0102 14.298C15.8484 14.7164 15.6516 15.0187 15.3387 15.3316C15.0223 15.648 14.7234 15.8414 14.3051 16.0031C13.9887 16.1262 13.5105 16.2738 12.6352 16.3125C11.6859 16.3547 11.4012 16.3652 9 16.3652C6.59531 16.3652 6.31055 16.3547 5.36484 16.3125C4.48594 16.2738 4.01133 16.1262 3.69492 16.0031C3.27656 15.8414 2.97422 15.6445 2.66133 15.3316C2.34492 15.0152 2.15156 14.7164 1.98984 14.298C1.8668 13.9816 1.71914 13.5035 1.68047 12.6281C1.63828 11.6789 1.62773 11.3941 1.62773 8.99297C1.62773 6.58828 1.63828 6.30351 1.68047 5.35781C1.71914 4.47891 1.8668 4.0043 1.98984 3.68789C2.15156 3.26953 2.34844 2.96719 2.66133 2.6543C2.97773 2.33789 3.27656 2.14453 3.69492 1.98281C4.01133 1.85977 4.48945 1.71211 5.36484 1.67344C6.31055 1.63125 6.59531 1.6207 9 1.6207ZM9 0C6.55664 0 6.25078 0.0105469 5.29102 0.0527344C4.33477 0.0949219 3.67734 0.249609 3.10781 0.471094C2.51367 0.703125 2.01094 1.00898 1.51172 1.51172C1.00898 2.01094 0.703125 2.51367 0.471094 3.1043C0.249609 3.67734 0.0949219 4.33125 0.0527344 5.2875C0.0105469 6.25078 0 6.55664 0 9C0 11.4434 0.0105469 11.7492 0.0527344 12.709C0.0949219 13.6652 0.249609 14.3227 0.471094 14.8922C0.703125 15.4863 1.00898 15.9891 1.51172 16.4883C2.01094 16.9875 2.51367 17.2969 3.1043 17.5254C3.67734 17.7469 4.33125 17.9016 5.2875 17.9437C6.24727 17.9859 6.55312 17.9965 8.99648 17.9965C11.4398 17.9965 11.7457 17.9859 12.7055 17.9437C13.6617 17.9016 14.3191 17.7469 14.8887 17.5254C15.4793 17.2969 15.982 16.9875 16.4813 16.4883C16.9805 15.9891 17.2898 15.4863 17.5184 14.8957C17.7398 14.3227 17.8945 13.6687 17.9367 12.7125C17.9789 11.7527 17.9895 11.4469 17.9895 9.00352C17.9895 6.56016 17.9789 6.2543 17.9367 5.29453C17.8945 4.33828 17.7398 3.68086 17.5184 3.11133C17.2969 2.51367 16.991 2.01094 16.4883 1.51172C15.9891 1.0125 15.4863 0.703125 14.8957 0.474609C14.3227 0.253125 13.6688 0.0984375 12.7125 0.05625C11.7492 0.0105469 11.4434 0 9 0Z" fill="white"/><path d="M9 4.37695C6.44766 4.37695 4.37695 6.44766 4.37695 9C4.37695 11.5523 6.44766 13.623 9 13.623C11.5523 13.623 13.623 11.5523 13.623 9C13.623 6.44766 11.5523 4.37695 9 4.37695ZM9 11.9988C7.34414 11.9988 6.00117 10.6559 6.00117 9C6.00117 7.34414 7.34414 6.00117 9 6.00117C10.6559 6.00117 11.9988 7.34414 11.9988 9C11.9988 10.6559 10.6559 11.9988 9 11.9988Z" fill="white"/><path d="M14.8852 4.19453C14.8852 4.79219 14.4 5.27383 13.8059 5.27383C13.2082 5.27383 12.7266 4.78867 12.7266 4.19453C12.7266 3.59688 13.2117 3.11523 13.8059 3.11523C14.4 3.11523 14.8852 3.60039 14.8852 4.19453Z" fill="white"/></svg>
                                            </span>
                                            <span>Instagram</span>
                                        </a>
                                    </li>
                                    <li class="social__item">
                                        <a href="{{ route('minimal.home') }}#x" class="social__link icon__twitter" aria-label="X (Twitter)">
                                            <span class="icon_wrapper">
                                                <svg width="18" height="18" viewBox="0 0 18 18" fill="none"><path d="M13.7447 1.42773H16.2748L10.7473 7.74535L17.25 16.3422H12.1584L8.17053 11.1283L3.60746 16.3422H1.07582L6.98808 9.58481L0.75 1.42773H5.97083L9.57555 6.19348L13.7447 1.42773ZM12.8567 14.8278H14.2587L5.20905 2.86258H3.7046L12.8567 14.8278Z" fill="white"/></svg>
                                            </span>
                                            <span>X (Twitter)</span>
                                        </a>
                                    </li>
                                    <li class="social__item">
                                        <a href="{{ route('minimal.home') }}#pinterest" class="social__link" aria-label="Pinterest">
                                            <span class="icon_wrapper">
                                                <svg width="18" height="18" viewBox="0 0 24 24" fill="white"><path d="M12 2C6.48 2 2 6.48 2 12c0 4.24 2.65 7.86 6.39 9.29-.09-.79-.17-2 .04-2.86.18-.78 1.18-5.02 1.18-5.02s-.3-.6-.3-1.49c0-1.4.81-2.44 1.82-2.44.86 0 1.27.64 1.27 1.41 0 .86-.55 2.15-.83 3.34-.24 1 .5 1.81 1.48 1.81 1.78 0 3.15-1.88 3.15-4.59 0-2.4-1.72-4.08-4.18-4.08-2.85 0-4.52 2.14-4.52 4.35 0 .86.33 1.78.75 2.28.08.1.09.19.07.29-.08.31-.25 1-.28 1.14-.04.19-.15.23-.34.14-1.25-.58-2.03-2.41-2.03-3.88 0-3.16 2.3-6.06 6.62-6.06 3.47 0 6.17 2.48 6.17 5.79 0 3.45-2.18 6.23-5.2 6.23-1.01 0-1.97-.53-2.29-1.15l-.62 2.37c-.23.87-.84 1.96-1.25 2.63.94.29 1.94.45 2.98.45 5.52 0 10-4.48 10-10S17.52 2 12 2z"/></svg>
                                            </span>
                                            <span>Pinterest</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-middle-footer">
        <div class="container">
            <div class="footer_center fn--top" style="--columns: 4; --gap: 20px;">
                <div class="footer_block footer_text_block" style="--width: 25%;">
                    <div class="footer_text_block_wrapper rte">
                        <p>Crafted With Quality Fabrics, Thoughtful Details, And Effortless Style, Our Pieces Are Designed To Elevate Your Everyday Wardrobe And Celebrate Your Unique Sense Of Fashion.</p>
                    </div>
                </div>

                <div class="footer_block footer_menu_block" style="--width: 25%;">
                    <div class="footer_block_head"><h3 class="h4">POPULAR COLLECTION</h3></div>
                    <div class="footer_menu_wrapper">
                        <ul>
                            <li><a href="{{ route('minimal.collection', 'shirt') }}">Shirts</a></li>
                            <li><a href="{{ route('minimal.collection', 'jeans') }}">Jeans</a></li>
                            <li><a href="{{ route('minimal.collection', 't-shirts') }}">T-Shirts</a></li>
                            <li><a href="{{ route('minimal.collection', 'coats') }}">Coats</a></li>
                            <li><a href="{{ route('minimal.collection', 'jackets') }}">Jackets</a></li>
                        </ul>
                    </div>
                </div>

                <div class="footer_block footer_menu_block" style="--width: 25%;">
                    <div class="footer_block_head"><h3 class="h4">HELP INFO</h3></div>
                    <div class="footer_menu_wrapper">
                        <ul>
                            <li><a href="{{ route('minimal.page', 'about-us') }}">About Us</a></li>
                            <li><a href="{{ route('minimal.page', 'fabric-and-size-guide') }}">Fabric And Size Guide</a></li>
                            <li><a href="{{ route('minimal.contact') }}">Contact Us</a></li>
                            <li><a href="{{ route('minimal.faq') }}">FAQs</a></li>
                            <li><a href="{{ route('minimal.blog', 'news') }}">Blogs</a></li>
                        </ul>
                    </div>
                </div>

                <div class="footer_block footer_menu_block" style="--width: 25%;">
                    <div class="footer_block_head"><h3 class="h4">POLICIES</h3></div>
                    <div class="footer_menu_wrapper">
                        <ul>
                            <li><a href="{{ route('minimal.policy', 'privacy-policy') }}">Privacy Policy</a></li>
                            <li><a href="{{ route('minimal.policy', 'shipping-policy') }}">Shipping Policy</a></li>
                            <li><a href="{{ route('minimal.policy', 'refund-policy') }}">Refund Policy</a></li>
                            <li><a href="{{ route('minimal.policy', 'terms-of-service') }}">Terms of Service</a></li>
                            <li><a href="{{ route('minimal.policy', 'contact-information') }}">Contact Information</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="footer_bottom bg_enabled" style="--copyright-text: #ffffff;">
        <div class="container">
            <div class="footer_copyright_wrapper" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1.6rem;">
                <!-- Localization Selectors -->
                <div class="minimal-loc-wrap">
                    <div style="position:relative;">
                        <button type="button" class="currency_selector_btn" data-currency-toggle aria-label="Currency">
                            <span data-currency-label>USD</span>
                            <svg width="10" height="6" viewBox="0 0 11 6" fill="none"><path d="M1 1l4.5 4L10 1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                        </button>
                        <div class="minimal-loc-menu" data-currency-menu>
                            <button type="button" data-currency="USD" data-rate="1" data-symbol="$" class="is-active">USD ($)</button>
                            <button type="button" data-currency="EUR" data-rate="0.92" data-symbol="€">EUR (€)</button>
                            <button type="button" data-currency="GBP" data-rate="0.79" data-symbol="£">GBP (£)</button>
                            <button type="button" data-currency="CAD" data-rate="1.36" data-symbol="CA$">CAD (CA$)</button>
                        </div>
                    </div>
                    <div style="position:relative;">
                        <button type="button" class="currency_selector_btn" data-lang-toggle aria-label="Language">
                            <span data-lang-label>English</span>
                            <svg width="10" height="6" viewBox="0 0 11 6" fill="none"><path d="M1 1l4.5 4L10 1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                        </button>
                        <div class="minimal-loc-menu" data-lang-menu>
                            <button type="button" data-lang="English" class="is-active">English</button>
                            <button type="button" data-lang="Français">Français</button>
                            <button type="button" data-lang="Deutsch">Deutsch</button>
                        </div>
                    </div>
                </div>

                <!-- Copyright -->
                <p class="mini-text" style="color:#ffffff;margin:0;text-align:center;">
                    Copyright &copy; {{ date('Y') }}, voltix-clothing-demo. Powered by Minimal.
                </p>

                <!-- 6 Payment Badges -->
                <div class="footer_payment_icons" style="display:flex;align-items:center;gap:0.8rem;flex-wrap:wrap;">
                    <svg width="38" height="24" viewBox="0 0 38 24" aria-label="Visa"><rect width="38" height="24" rx="4" fill="#1434CB"/><text x="19" y="15.5" text-anchor="middle" fill="#fff" font-size="9" font-weight="800" font-family="sans-serif">VISA</text></svg>
                    <svg width="38" height="24" viewBox="0 0 38 24" aria-label="Mastercard"><rect width="38" height="24" rx="4" fill="#222"/><circle cx="15" cy="12" r="6" fill="#EB001B"/><circle cx="23" cy="12" r="6" fill="#F79E1B" fill-opacity="0.88"/></svg>
                    <svg width="38" height="24" viewBox="0 0 38 24" aria-label="Amex"><rect width="38" height="24" rx="4" fill="#006FCF"/><text x="19" y="15" text-anchor="middle" fill="#fff" font-size="7.5" font-weight="800" font-family="sans-serif">AMEX</text></svg>
                    <svg width="38" height="24" viewBox="0 0 38 24" aria-label="PayPal"><rect width="38" height="24" rx="4" fill="#ffffff"/><text x="19" y="15" text-anchor="middle" fill="#003087" font-size="7.5" font-weight="800" font-family="sans-serif">PayPal</text></svg>
                    <svg width="38" height="24" viewBox="0 0 38 24" aria-label="Diners Club"><rect width="38" height="24" rx="4" fill="#ffffff"/><circle cx="19" cy="12" r="7" fill="none" stroke="#0079BE" stroke-width="2"/><path d="M17 7.5v9M21 7.5v9" stroke="#0079BE" stroke-width="1.6"/></svg>
                    <svg width="38" height="24" viewBox="0 0 38 24" aria-label="Discover"><rect width="38" height="24" rx="4" fill="#ffffff"/><text x="19" y="14.5" text-anchor="middle" fill="#FF6000" font-size="6.5" font-weight="800" font-family="sans-serif">DISCOVER</text></svg>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Floating Side Promotion Bar + Back to Top -->
<div class="spb spb--right" id="SidePromotionBar" data-spb>
    <div class="spb_dock" data-spb-dock>
        <div class="spb_rail spb_glass color-scheme-1" role="group" aria-label="Promotions bar">
            <button type="button" class="spb_trigger" data-spb-promo-open aria-label="Newsletter signup">
                <span class="spb_trigger_icon">
                    <svg viewBox="0 0 512 512" width="22" height="22" fill="currentColor"><path d="m497.344 202.183-47.934-39.935v-90.11c0-9.914-8.066-17.979-17.98-17.979h-111.76l-39.385-32.813c-14.071-11.723-34.498-11.723-48.569 0l-39.386 32.813h-45.097c-7.696 0-14.608 2.907-19.989 8.408l-56.681 57.952c-5.216 5.331-7.973 12.092-7.973 19.551v22.178l-47.934 39.935c-8.934 7.442-13.656 17.521-13.656 29.149v230.175c0 20.92 17.02 37.94 37.94 37.94h434.12c20.919 0 37.939-17.02 37.939-37.938l.001-230.177c0-11.627-4.722-21.707-13.656-29.149z"/></svg>
                </span>
                <span class="spb_trigger_tooltip" aria-hidden="true">Newsletter</span>
            </button>
        </div>
        <button type="button" class="spb_top spb_top--pill color-scheme-1" data-spb-top aria-label="Back to top">
            <svg width="14" height="14" viewBox="0 0 14 14" fill="none"><path d="M7 11V3M3 7l4-4 4 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
            <span style="font-size:1rem;font-weight:700;letter-spacing:.08em;">TOP</span>
        </button>
    </div>
</div>
