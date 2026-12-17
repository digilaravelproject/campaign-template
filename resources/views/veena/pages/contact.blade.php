@extends('veena.layout')

@section('title', 'Contact Us — Outfit.')

@section('content')
<div class="page-width">
    @include('veena.partials.breadcrumb', ['items' => ['Contact' => null]])
</div>

<section class="veena-page-banner">
    <div class="page-width">
        <h1>Contact Us</h1>
        <p>Questions about sizing, styling advice, or order status? Reach our studio concierge team below.</p>
    </div>
</section>

<section class="veena-section">
    <div class="page-width" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:44px;">
        <div>
            <h2 style="font-size:24px;margin-bottom:16px;">Send a Message</h2>
            <form onsubmit="event.preventDefault(); document.getElementById('contact-sent').style.display='block'; this.reset();">
                <div class="veena-field"><label for="c-name">Full Name</label><input id="c-name" type="text" required></div>
                <div class="veena-field"><label for="c-email">Email</label><input id="c-email" type="email" required></div>
                <div class="veena-field"><label for="c-msg">Message</label><textarea id="c-msg" rows="5" required></textarea></div>
                <button type="submit" class="veena-btn veena-btn--red">Send Message</button>
                <p id="contact-sent" style="display:none;margin-top:12px;color:#0e6232;font-size:14px;">Message received! Our client care team replies within one business day.</p>
            </form>
        </div>

        <div style="background:var(--veena-gray-bg);padding:32px;border-radius:var(--radius);">
            <h2 style="font-size:22px;margin-bottom:18px;">Flagship Studio &amp; Care Hours</h2>
            <p style="margin:0 0 12px;"><strong>Address:</strong> 42 Kala Ghoda Arts District, Fort, Mumbai 400001</p>
            <p style="margin:0 0 12px;"><strong>Phone:</strong> +0123-456-789</p>
            <p style="margin:0 0 12px;"><strong>Email:</strong> care@outfit-veena.example</p>
            <p style="margin:0;color:var(--veena-muted);">Open Monday to Saturday, 10:00 AM &ndash; 7:30 PM IST.</p>
        </div>
    </div>
</section>
@endsection
