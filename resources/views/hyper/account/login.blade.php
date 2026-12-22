@extends('hyper.layout')

@section('title', 'Sign In — Hyper Garace')

@section('content')
<div class="hyper-container" style="padding:5rem 1.6rem 8rem">
    <div style="max-width:46rem;margin:0 auto;background:var(--color-bg-card);padding:4rem;border-radius:1rem">
        <h1 style="font-size:var(--fs-h2);margin-bottom:0.8rem;text-align:center">Sign In</h1>
        <p style="color:var(--color-subtext);text-align:center;margin-bottom:2.8rem">Access your Hyper Garace orders, saved furniture, and swatch requests.</p>

        @if ($errors->any())<div style="color:#b42318;text-align:center;margin-bottom:1.4rem">{{ $errors->first() }}</div>@endif
        <form method="POST" action="{{ route('hyper.login.post') }}" style="display:grid;gap:1.4rem">
            @csrf
            <input type="email" name="email" value="{{ old('email') }}" required placeholder="Email address" style="height:4.8rem;border-radius:10rem;border:1px solid var(--color-border);padding:0 2rem;background:#fff">
            <input type="password" name="password" required placeholder="Password" style="height:4.8rem;border-radius:10rem;border:1px solid var(--color-border);padding:0 2rem;background:#fff">
            <button type="submit" class="h-btn h-btn--dark" style="width:100%">Sign In</button>
        </form>

        <p style="text-align:center;margin-top:2rem;font-size:1.4rem;color:var(--color-subtext)">
            New to Hyper Garace?
            <a href="{{ route('hyper.register') }}" style="color:#000;font-weight:700;text-decoration:underline">Create account</a>
        </p>
    </div>
</div>
@endsection
