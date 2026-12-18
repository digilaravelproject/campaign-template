@extends('precious.layout')

@section('title', 'Contact Us — Adorn Precious')
@section('description', 'Get in touch with Adorn Precious customer support, jewelry specialists, order inquiries, or brand partnerships.')

@section('content')
    <section class="pr-page-banner">
        <div class="pr-container">
            <nav class="pr-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('precious.home') }}">Home</a>
                <span>/</span>
                <span>Contact</span>
            </nav>
            <h1 class="pr-page-title">Get in Touch with Us</h1>
            <p class="pr-page-subtitle">We love hearing from our customers! Whether you have a question about our jewelry, need assistance with your order, or simply want to share how you styled your favorite pieces, we’re here for you.</p>
        </div>
    </section>

    <section class="pr-section pr-contact-sec">
        <div class="pr-container">
            <div class="pr-contact-grid">
                <div class="pr-contact-info-col">
                    <h2>Contact Us</h2>

                    <div class="pr-contact-card">
                        <h3>Customer Support</h3>
                        <p>Email: <a href="mailto:support@adornprecious.com">support@adornprecious.com</a></p>
                        <p>Phone: 1-800-123-4567</p>
                        <p>Live Chat: Available Monday to Friday, 9 AM - 5 PM EST.</p>
                    </div>

                    <div class="pr-contact-card">
                        <h3>Product Inquiries</h3>
                        <p>Have questions about our materials, how to care for your jewelry, or need help choosing the perfect piece? Our jewelry experts are here to assist you.</p>
                        <p>Email: <a href="mailto:products@adornprecious.com">products@adornprecious.com</a></p>
                    </div>

                    <div class="pr-contact-card">
                        <h3>Order &amp; Shipping Questions</h3>
                        <p>If you have any questions about your order, shipping updates, or returns, our team will be happy to assist you.</p>
                        <p>Email: <a href="mailto:orders@adornprecious.com">orders@adornprecious.com</a></p>
                    </div>

                    <div class="pr-contact-card">
                        <h3>Become a Partner</h3>
                        <p>Are you an influencer, boutique, or brand interested in collaborating with us? We’d love to hear from you!</p>
                        <p>Email: <a href="mailto:partnerships@adornprecious.com">partnerships@adornprecious.com</a></p>
                    </div>
                </div>

                <div class="pr-contact-form-col">
                    <h2>Send us a message</h2>
                    <p class="pr-contact-form-sub">Have a specific question or request? Use the form below to send us a message, and we’ll respond as soon as possible.</p>

                    <form class="pr-contact-form" id="prContactForm" novalidate>
                        <div class="pr-field">
                            <label for="prContactName">Full Name*</label>
                            <input type="text" name="name" id="prContactName" required placeholder="Your full name">
                        </div>
                        <div class="pr-field">
                            <label for="prContactEmail">Your Email Address*</label>
                            <input type="email" name="email" id="prContactEmail" required placeholder="you@example.com">
                        </div>
                        <div class="pr-field">
                            <label for="prContactPhone">Phone Number*</label>
                            <input type="tel" name="phone" id="prContactPhone" required placeholder="+1 (555) 000-0000">
                        </div>
                        <div class="pr-field">
                            <label for="prContactMessage">Your Message*</label>
                            <textarea name="message" id="prContactMessage" rows="5" required placeholder="How can our specialists help?"></textarea>
                        </div>
                        <button type="submit" class="pr-btn pr-btn-primary">Submit Now</button>
                        <p class="pr-form-feedback" id="prContactFeedback" aria-live="polite"></p>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <section class="pr-newsletter-banner-sec">
        <div class="pr-newsletter-bg">
            <img src="{{ \App\Support\PreciousCatalog::img('files/Background_3.jpg') }}" alt="Join Our Inner Circle" loading="lazy">
            <div class="pr-newsletter-overlay"></div>
        </div>
        <div class="pr-container pr-newsletter-content">
            <div class="pr-newsletter-box">
                <h2>Join Our Inner Circle</h2>
                <p>Get exclusive offers &amp; early access to new collections.</p>
                <form class="pr-inner-circle-form" data-newsletter-form novalidate>
                    <input type="text" name="name" placeholder="Enter Your Full Name" aria-label="Full Name">
                    <input type="email" name="email" placeholder="Enter Your Email Address" aria-label="Email Address" required>
                    <button type="submit" class="pr-btn pr-btn-primary">Subscribe Now</button>
                    <p class="pr-form-feedback" aria-live="polite"></p>
                </form>
            </div>
        </div>
    </section>
@endsection
