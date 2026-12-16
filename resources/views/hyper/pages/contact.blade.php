@extends('hyper.layout')

@section('title', 'Contact Us — Hyper Garace')

@section('content')
<div class="hyper-container" style="padding-bottom:7rem">
    <nav class="h-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('hyper.home') }}">Home</a>
        <span>/</span>
        <span>Contact</span>
    </nav>

    <header class="h-page-header">
        <h1>Get in Touch</h1>
        <p>Questions about upholstery swatches, trade orders, or white-glove delivery? Our studio specialists reply within one business day.</p>
    </header>

    <div style="display:grid;grid-template-columns:minmax(0,1.2fr) minmax(28rem,0.8fr);gap:4.8rem;align-items:start">
        <form data-contact-form style="background:var(--color-bg-card);padding:3.6rem;border-radius:1rem;display:grid;gap:1.6rem">
            <h2 style="font-size:2.4rem">Send a Message</h2>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.2rem">
                <input type="text" required placeholder="Your name" style="height:4.8rem;border-radius:10rem;border:1px solid var(--color-border);padding:0 1.8rem;background:#fff">
                <input type="email" required placeholder="Email address" style="height:4.8rem;border-radius:10rem;border:1px solid var(--color-border);padding:0 1.8rem;background:#fff">
            </div>
            <input type="text" placeholder="Subject (e.g. Material Swatch Request)" style="height:4.8rem;border-radius:10rem;border:1px solid var(--color-border);padding:0 1.8rem;background:#fff">
            <textarea rows="5" required placeholder="Tell us about your project or order..." style="border-radius:1rem;border:1px solid var(--color-border);padding:1.6rem 1.8rem;background:#fff"></textarea>
            <button type="submit" class="h-btn h-btn--dark" style="width:max-content">Send Message</button>
        </form>

        <aside style="display:grid;gap:2rem">
            <div style="background:var(--color-lavender);padding:2.8rem;border-radius:1rem;display:grid;gap:0.8rem">
                <h3 style="font-size:1.9rem">Customer Care Hours</h3>
                <p>Monday – Saturday: 9:00 AM – 6:00 PM EST</p>
                <p><strong>Phone:</strong> +1 888-234-1234 (tool-free)</p>
                <p><strong>Email:</strong> touch@garacestore.com</p>
            </div>
            <div style="background:var(--color-bg-card);padding:2.8rem;border-radius:1rem;display:grid;gap:0.8rem">
                <h3 style="font-size:1.9rem">Flagship Address</h3>
                <p>382 NE 191st St # 87394, Miami, FL 33179</p>
                <a class="h-text-link" href="{{ route('hyper.stores') }}">View All 3 Showrooms ›</a>
            </div>
        </aside>
    </div>
</div>
@endsection
