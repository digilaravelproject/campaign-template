@extends('hyper.layout')

@section('title', 'Create Account — Hyper Garace')

@section('content')
<div class="hyper-container" style="padding:5rem 1.6rem 8rem">
    <div style="max-width:46rem;margin:0 auto;background:var(--color-bg-card);padding:4rem;border-radius:1rem">
        <h1 style="font-size:var(--fs-h2);margin-bottom:0.8rem;text-align:center">Create Account</h1>
        <p style="color:var(--color-subtext);text-align:center;margin-bottom:2.8rem">Join Hyper Garace for faster checkout, order tracking, and member studio previews.</p>

        <form data-register-form style="display:grid;gap:1.4rem">
            <input type="text" name="name" required placeholder="Full name" style="height:4.8rem;border-radius:10rem;border:1px solid var(--color-border);padding:0 2rem;background:#fff">
            <input type="email" required placeholder="Email address" style="height:4.8rem;border-radius:10rem;border:1px solid var(--color-border);padding:0 2rem;background:#fff">
            <input type="password" required placeholder="Create password" style="height:4.8rem;border-radius:10rem;border:1px solid var(--color-border);padding:0 2rem;background:#fff">
            <button type="submit" class="h-btn h-btn--dark" style="width:100%">Create Account</button>
        </form>

        <p style="text-align:center;margin-top:2rem;font-size:1.4rem;color:var(--color-subtext)">
            Already have an account?
            <a href="{{ route('hyper.login') }}" style="color:#000;font-weight:700;text-decoration:underline">Sign in</a>
        </p>
    </div>
</div>
@endsection
