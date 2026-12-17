@extends('minimal.layout')

@section('title', 'Sign In — Voltix - Minimal')

@section('content')
    <section class="minimal-auth-section color-scheme-1">
        <div class="container">
            <div class="minimal-auth-card">
                <h1 class="h2">SIGN IN</h1>
                <p class="minimal-auth-sub">Access your Minimal order history, saved addresses, and profile.</p>

                @if (session('status'))
                    <div style="padding:1.2rem 1.4rem;background:#e8f5eb;border:1px solid #28af3d;border-radius:6px;margin-bottom:2rem;font-size:1.35rem;color:#145a22;">{{ session('status') }}</div>
                @endif

                @if ($errors->any())
                    <div style="padding:1.2rem 1.4rem;background:#fff0f0;border:1px solid #d93025;border-radius:6px;margin-bottom:2rem;font-size:1.35rem;color:#a51d14;">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="post" action="{{ route('minimal.login.post') }}">
                    @csrf
                    <div class="minimal-form-field">
                        <label for="login_email">Email *</label>
                        <input id="login_email" type="email" name="email" value="{{ old('email') }}" required placeholder="amelia@example.com">
                    </div>
                    <div class="minimal-form-field">
                        <label for="login_password">Password *</label>
                        <input id="login_password" type="password" name="password" required placeholder="••••••••">
                    </div>
                    <button type="submit" class="btn_a" style="width:100%;text-align:center;">SIGN IN</button>
                </form>

                <p style="margin-top:2.2rem;text-align:center;font-size:1.4rem;color:#4a4e54;">
                    New to Minimal?
                    <a href="{{ route('minimal.register') }}" style="color:#26292c;font-weight:700;text-decoration:underline;">Create an account</a>
                </p>
            </div>
        </div>
    </section>
@endsection
