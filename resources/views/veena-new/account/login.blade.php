@extends('veena-new.layout')

@section('title', 'Account Login — Outfit.')

@section('content')
<div class="page-width" style="padding:4rem 0 7rem;max-width:480px;">
    <h1 style="font-size:3.6rem;text-align:center;margin-bottom:2.8rem;">Login</h1>
    <form id="vnLoginForm">
        <input type="email" class="vn-input" placeholder="Email" required>
        <input type="password" class="vn-input" placeholder="Password" required>
        <button type="submit" class="vn-btn vn-btn--red vn-btn--full" style="margin-bottom:1.4rem;">Sign in</button>
    </form>
    <div id="vnLoginMsg" style="text-align:center;font-size:1.4rem;margin-bottom:1.4rem;"></div>
    <div style="text-align:center;font-size:1.45rem;">
        <a href="{{ route('veena-new.register') }}" style="text-decoration:underline;">Create account</a>
    </div>
</div>
@push('scripts')
<script>
document.getElementById('vnLoginForm')?.addEventListener('submit', e => {
    e.preventDefault();
    document.getElementById('vnLoginMsg').innerHTML = '<span style="color:#198754;">Signed in (demo session active). <a href="{{ route('veena-new.home') }}" style="text-decoration:underline;">Continue shopping</a></span>';
});
</script>
@endpush
@endsection
