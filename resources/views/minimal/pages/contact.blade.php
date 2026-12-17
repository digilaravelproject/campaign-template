@extends('minimal.layout')

@section('title', 'Contact — Voltix - Minimal')

@section('content')
    <!-- Hero Banner -->
    <section class="page_hero_banner color-scheme-5" style="position:relative;min-height:36rem;display:flex;align-items:center;overflow:hidden;background:#2b547e;">
        <img src="{{ \App\Support\MinimalCatalog::img('Rectangle_607_14.png') }}" alt="Contact" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:center;">
        <div style="position:absolute;inset:0;background:rgba(0,0,0,0.16);"></div>
        <div class="container" style="position:relative;z-index:2;padding-block:6rem;">
            <h1 class="h1" style="color:#ffffff;font-size:clamp(2.8rem,4vw,4.8rem);margin:0 0 0.8rem;">Contact</h1>
            <p class="small-text" style="color:#ffffff;margin:0;">We're Here To Help With Questions, Support, And Product Guidance.</p>
        </div>
    </section>

    <div class="container" style="padding-bottom:7rem;">
        <div class="breadcrumbs_wrapper breadcrumbs--center" role="navigation" aria-label="breadcrumbs" style="padding:2rem 0 2rem;">
            <ol class="breadcrumbs__list" style="justify-content:center;">
                <li class="breadcrumbs__item"><a class="breadcrumbs__link" href="{{ route('minimal.home') }}">Home</a></li>
                <li class="separator" aria-hidden="true">|</li>
                <li class="breadcrumbs__item"><span class="breadcrumbs__link" aria-current="page">Contact</span></li>
            </ol>
        </div>

        <!-- Contact Info + Map -->
        <div class="minimal-contact-grid">
            <div class="minimal-contact-card">
                <div class="minimal-contact-row">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                    <div>
                        <div style="font-size:1.25rem;color:#61676d;">Phone</div>
                        <div style="font-size:1.7rem;font-weight:600;color:#26292c;">+1234567890</div>
                    </div>
                </div>
                <div class="minimal-contact-row">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                    <div>
                        <div style="font-size:1.25rem;color:#61676d;">Email</div>
                        <div style="font-size:1.7rem;font-weight:600;color:#26292c;">support@vowelweb.com</div>
                    </div>
                </div>
            </div>

            <div class="minimal-map-frame">
                <iframe
                    title="Minimal Flagship Location"
                    src="https://maps.google.com/maps?q=SoHo%20New%20York&t=&z=13&ie=UTF8&iwloc=&output=embed"
                    style="width:100%;height:100%;min-height:36rem;border:0;"
                    loading="lazy"
                ></iframe>
            </div>
        </div>

        <!-- SEND US A MESSAGE -->
        <div style="display:grid;grid-template-columns:1fr 1.2fr;gap:4rem;align-items:center;" class="minimal-contact-grid">
            <div style="border-radius:10px;overflow:hidden;">
                <img src="{{ \App\Support\MinimalCatalog::img('Cinematic_Countryside_Tailoring_Duo.png') }}" alt="Send Us A Message" style="width:100%;aspect-ratio:4/5;object-fit:cover;">
            </div>

            <div style="background:#f3f3f6;border-radius:10px;padding:3.6rem;">
                <h2 class="h2" style="margin-bottom:2.2rem;">SEND US A MESSAGE</h2>
                <form data-minimal-contact-form>
                    <div class="minimal-form-field">
                        <label for="c_name">Full name*</label>
                        <input id="c_name" name="name" type="text" required placeholder="Amelia Carter">
                    </div>
                    <div class="minimal-form-field">
                        <label for="c_email">Your Email Address *</label>
                        <input id="c_email" name="email" type="email" required placeholder="amelia@example.com">
                    </div>
                    <div class="minimal-form-field">
                        <label for="c_phone">Phone number*</label>
                        <input id="c_phone" name="phone" type="tel" required placeholder="+1 234 567 890">
                    </div>
                    <div class="minimal-form-field">
                        <label for="c_topic">Inquiry Type</label>
                        <select id="c_topic" name="topic">
                            <option value="Order Inquiry">Order Inquiry</option>
                            <option value="Product & Sizing">Product &amp; Sizing</option>
                            <option value="Shipping & Returns">Shipping &amp; Returns</option>
                            <option value="Press & Partnerships">Press &amp; Partnerships</option>
                        </select>
                    </div>
                    <div class="minimal-form-field">
                        <label for="c_msg">Message *</label>
                        <textarea id="c_msg" name="message" rows="4" required placeholder="How can we help you?"></textarea>
                    </div>
                    <button type="submit" class="btn_a" style="width:100%;text-align:center;">SEND MESSAGE</button>
                    <div class="hidden" data-contact-success style="margin-top:1.6rem;padding:1.2rem;background:#e8f5eb;border:1px solid #28af3d;border-radius:6px;color:#145a22;font-size:1.35rem;"></div>
                </form>
            </div>
        </div>
    </div>
@endsection
