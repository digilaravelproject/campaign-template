@extends('veena.layout')

@section('title', 'Create Account — Outfit.')

@section('content')
<div class="page-width">
    @include('veena.partials.breadcrumb', ['items' => ['Create Account' => null]])

    <div class="veena-auth-box">
        <h1 style="font-size:28px;margin-bottom:6px;text-align:center;">Create Account</h1>
        <p style="margin:0 0 24px;color:var(--veena-muted);text-align:center;font-size:14px;">Join Outfit. for early seasonal access and streamlined checkout.</p>

        <form onsubmit="event.preventDefault(); document.getElementById('reg-msg').style.display='block';">
            <div class="veena-field"><label for="reg-first">First name</label><input id="reg-first" type="text" required></div>
            <div class="veena-field"><label for="reg-last">Last name</label><input id="reg-last" type="text" required></div>
            <div class="veena-field"><label for="reg-email">Email</label><input id="reg-email" type="email" required></div>
            <div class="veena-field"><label for="reg-pass">Password</label><input id="reg-pass" type="password" required></div>
            <button type="submit" class="veena-btn veena-btn--dark veena-btn--full">Create Account</button>
            <p id="reg-msg" style="display:none;margin:12px 0 0;color:var(--veena-red);font-size:13px;text-align:center;">Demo account created for preview browsing.</p>
        </form>

        <p style="margin:20px 0 0;text-align:center;font-size:14px;color:var(--veena-muted);">
            Already have an account? <a href="{{ route('veena.account') }}" class="veena-link-underline">Sign in</a>
        </p>
    </div>
</div>
@endsection
