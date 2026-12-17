@extends('minimal.layout')

@section('title', 'Create Account — Voltix - Minimal')

@section('content')
    <section class="minimal-auth-section color-scheme-1">
        <div class="container">
            <div class="minimal-auth-card">
                <h1 class="h2">CREATE ACCOUNT</h1>
                <p class="minimal-auth-sub">Join Minimal for faster checkout, order tracking, and exclusive early access.</p>

                @if ($errors->any())
                    <div style="padding:1.2rem 1.4rem;background:#fff0f0;border:1px solid #d93025;border-radius:6px;margin-bottom:2rem;font-size:1.35rem;color:#a51d14;">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="post" action="{{ route('minimal.register.post') }}">
                    @csrf
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.4rem;">
                        <div class="minimal-form-field">
                            <label for="reg_fname">First Name *</label>
                            <input id="reg_fname" type="text" name="first_name" value="{{ old('first_name') }}" required placeholder="Amelia">
                        </div>
                        <div class="minimal-form-field">
                            <label for="reg_lname">Last Name *</label>
                            <input id="reg_lname" type="text" name="last_name" value="{{ old('last_name') }}" required placeholder="Carter">
                        </div>
                    </div>
                    <div class="minimal-form-field">
                        <label for="reg_email">Email *</label>
                        <input id="reg_email" type="email" name="email" value="{{ old('email') }}" required placeholder="amelia@example.com">
                    </div>
                    <div class="minimal-form-field">
                        <label for="reg_pass">Password * (min 6 chars)</label>
                        <input id="reg_pass" type="password" name="password" required minlength="6" placeholder="••••••••">
                    </div>
                    <button type="submit" class="btn_a" style="width:100%;text-align:center;">CREATE ACCOUNT</button>
                </form>

                <p style="margin-top:2.2rem;text-align:center;font-size:1.4rem;color:#4a4e54;">
                    Already have an account?
                    <a href="{{ route('minimal.login') }}" style="color:#26292c;font-weight:700;text-decoration:underline;">Sign in</a>
                </p>
            </div>
        </div>
    </section>
@endsection
