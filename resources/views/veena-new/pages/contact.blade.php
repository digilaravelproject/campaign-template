@extends('veena-new.layout')

@section('title', 'Contact — Outfit.')

@section('content')
<div class="page-width">
    <nav class="vn-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('veena-new.home') }}">Home</a>
        <span>&rsaquo;</span>
        <span>Contact</span>
    </nav>

    <div class="vn-page-head">
        <h1>Contact</h1>
    </div>

    <div class="vn-contact-grid">
        <form id="vnContactForm">
            <input type="text" name="name" class="vn-input" placeholder="Name">
            <input type="email" name="email" class="vn-input" placeholder="Email *" required>
            <input type="tel" name="phone" class="vn-input" placeholder="Phone *">
            <textarea name="message" class="vn-textarea" placeholder="Message"></textarea>
            <button type="submit" class="vn-btn vn-btn--red">Send</button>
            <div id="vnContactMsg" style="margin-top:1.4rem;font-size:1.5rem;"></div>
        </form>

        <div style="background:#f6f6f6;border-radius:8px;padding:3rem;">
            <h2 style="font-size:2.6rem;margin-bottom:1.2rem;">Got Questions?</h2>
            <p style="font-size:1.5rem;color:#444;margin-bottom:2.4rem;">If you'd like to learn more about us and our products, contact us!</p>

            <h3 style="font-size:1.8rem;margin-bottom:1rem;">Contact Info</h3>
            <p style="font-size:1.5rem;margin-bottom:0.6rem;">123 456 7890</p>
            <p style="font-size:1.5rem;margin-bottom:2.4rem;"><a href="mailto:demo@demo.com">demo@demo.com</a></p>

            <h3 style="font-size:1.8rem;margin-bottom:1rem;">Follow us</h3>
            <div style="display:flex;gap:1.4rem;">
                <a href="{{ route('veena-new.about') }}">Facebook</a>
                <a href="{{ route('veena-new.collections') }}">Instagram</a>
                <a href="{{ route('veena-new.blog') }}">YouTube</a>
                <a href="{{ route('veena-new.collection', 'best-selling') }}">TikTok</a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('vnContactForm')?.addEventListener('submit', async e => {
    e.preventDefault();
    const form = e.target;
    const msg = document.getElementById('vnContactMsg');
    const res = await fetch(window.VEENA_NEW_ROUTES.contactApi, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
        },
        body: JSON.stringify({
            name: form.name.value,
            email: form.email.value,
            phone: form.phone.value,
            message: form.message.value
        })
    });
    const data = await res.json();
    msg.textContent = data.message;
    msg.style.color = data.ok ? '#198754' : '#c31418';
    if (data.ok) form.reset();
});
</script>
@endpush
@endsection
