@extends('veena.layout')

@section('title', 'Sign In — Outfit.')

@section('content')
<div class="page-width">
    @include('veena.partials.breadcrumb', ['items' => ['Account Login' => null]])

    <div class="veena-auth-box">
        <h1 style="font-size:28px;margin-bottom:6px;text-align:center;">Sign In</h1>
        <p style="margin:0 0 24px;color:var(--veena-muted);text-align:center;font-size:14px;">Access saved addresses, orders, and wishlist items.</p>

        <form onsubmit="event.preventDefault(); document.getElementById('login-msg').style.display='block';">
            <div class="veena-field">
                <label for="login-email">Email</label>
                <input id="login-email" type="email" required placeholder="customer@outfit.store">
            </div>
            <div class="veena-field">
                <label for="login-pass">Password</label>
                <input id="login-pass" type="password" required placeholder="••••••••">
            </div>
            <button type="submit" class="veena-btn veena-btn--dark veena-btn--full">Sign In</button>
            <p id="login-msg" style="display:none;margin:12px 0 0;color:var(--veena-red);font-size:13px;text-align:center;">Demo sign-in verified for preview browsing.</p>
        </form>

        <p style="margin:20px 0 0;text-align:center;font-size:14px;color:var(--veena-muted);">
            New customer? <a href="{{ route('veena.register') }}" class="veena-link-underline">Create an account</a>
        </p>
    </div>
</div>
@endsection
