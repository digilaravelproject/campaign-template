@extends('veena-new.layout')

@section('title', 'Create Account — Outfit.')

@section('content')
<div class="page-width" style="padding:4rem 0 7rem;max-width:480px;">
    <h1 style="font-size:3.6rem;text-align:center;margin-bottom:2.8rem;">Create account</h1>
    <form id="vnRegForm">
        <input type="text" class="vn-input" placeholder="First name" required>
        <input type="text" class="vn-input" placeholder="Last name" required>
        <input type="email" class="vn-input" placeholder="Email" required>
        <input type="password" class="vn-input" placeholder="Password" required>
        <button type="submit" class="vn-btn vn-btn--red vn-btn--full" style="margin-bottom:1.4rem;">Create</button>
    </form>
    <div id="vnRegMsg" style="text-align:center;font-size:1.4rem;margin-bottom:1.4rem;"></div>
    <div style="text-align:center;font-size:1.45rem;">
        Already have an account? <a href="{{ route('veena-new.login') }}" style="text-decoration:underline;">Sign in</a>
    </div>
</div>
@push('scripts')
<script>
document.getElementById('vnRegForm')?.addEventListener('submit', e => {
    e.preventDefault();
    document.getElementById('vnRegMsg').innerHTML = '<span style="color:#198754;">Account created! <a href="{{ route('veena-new.home') }}" style="text-decoration:underline;">Start shopping</a></span>';
});
</script>
@endpush
@endsection
