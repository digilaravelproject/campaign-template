@extends('precious.layout')

@section('title', 'Sign In — Adorn Precious')

@section('content')
    <section class="pr-section pr-account-sec">
        <div class="pr-container">
            <div class="pr-auth-box">
                <h1>Login</h1>
                <p class="pr-auth-sub">Sign in to access your saved addresses, order history, and wishlist.</p>

                @if(session('status'))
                    <div class="pr-auth-alert is-success">{{ session('status') }}</div>
                @endif

                @if($errors->any())
                    <div class="pr-auth-alert is-error">{{ $errors->first() }}</div>
                @endif

                <form method="post" action="{{ route('precious.login.post') }}" class="pr-contact-form">
                    @csrf
                    <div class="pr-field">
                        <label for="prLoginEmail">Email</label>
                        <input type="email" name="email" id="prLoginEmail" value="{{ old('email') }}" required placeholder="you@example.com">
                    </div>
                    <div class="pr-field">
                        <label for="prLoginPassword">Password</label>
                        <input type="password" name="password" id="prLoginPassword" required placeholder="••••••••">
                    </div>
                    <button type="submit" class="pr-btn pr-btn-primary pr-btn-full">Sign In</button>
                </form>

                <div class="pr-auth-foot">
                    <span>New to Adorn Precious?</span>
                    <a href="{{ route('precious.register') }}" class="pr-link-underline">Create account</a>
                </div>
            </div>
        </div>
    </section>
@endsection
