@extends('precious.layout')

@section('title', 'Create Account — Adorn Precious')

@section('content')
    <section class="pr-section pr-account-sec">
        <div class="pr-container">
            <div class="pr-auth-box">
                <h1>Create Account</h1>
                <p class="pr-auth-sub">Join Adorn Precious for early access to new collections and faster checkout.</p>

                @if($errors->any())
                    <div class="pr-auth-alert is-error">{{ $errors->first() }}</div>
                @endif

                <form method="post" action="{{ route('precious.register.post') }}" class="pr-contact-form">
                    @csrf
                    <div class="pr-form-row-2">
                        <div class="pr-field">
                            <label for="prRegFirst">First Name</label>
                            <input type="text" name="first_name" id="prRegFirst" value="{{ old('first_name') }}" required placeholder="Elena">
                        </div>
                        <div class="pr-field">
                            <label for="prRegLast">Last Name</label>
                            <input type="text" name="last_name" id="prRegLast" value="{{ old('last_name') }}" required placeholder="Vance">
                        </div>
                    </div>
                    <div class="pr-field">
                        <label for="prRegEmail">Email</label>
                        <input type="email" name="email" id="prRegEmail" value="{{ old('email') }}" required placeholder="elena@example.com">
                    </div>
                    <div class="pr-field">
                        <label for="prRegPass">Password</label>
                        <input type="password" name="password" id="prRegPass" required minlength="6" placeholder="At least 6 characters">
                    </div>
                    <button type="submit" class="pr-btn pr-btn-primary pr-btn-full">Create</button>
                </form>

                <div class="pr-auth-foot">
                    <span>Already have an account?</span>
                    <a href="{{ route('precious.login') }}" class="pr-link-underline">Sign in</a>
                </div>
            </div>
        </div>
    </section>
@endsection
