@extends('veena-new.layout')

@section('title', 'Create Account — Outfit.')

@section('content')
<div class="page-width" style="padding:4rem 0 7rem;max-width:480px;">
    <h1 style="font-size:3.6rem;text-align:center;margin-bottom:2.8rem;">Create account</h1>
    @if ($errors->any())<div style="color:#b42318;text-align:center;margin-bottom:1.4rem;">{{ $errors->first() }}</div>@endif
    <form method="POST" action="{{ route('veena-new.register.post') }}">
        @csrf
        <input type="text" name="first_name" value="{{ old('first_name') }}" class="vn-input" placeholder="First name" required>
        <input type="text" name="last_name" value="{{ old('last_name') }}" class="vn-input" placeholder="Last name" required>
        <input type="email" name="email" value="{{ old('email') }}" class="vn-input" placeholder="Email" required>
        <input type="password" name="password" class="vn-input" placeholder="Password" minlength="6" required>
        <button type="submit" class="vn-btn vn-btn--red vn-btn--full" style="margin-bottom:1.4rem;">Create</button>
    </form>
    <div id="vnRegMsg" style="text-align:center;font-size:1.4rem;margin-bottom:1.4rem;"></div>
    <div style="text-align:center;font-size:1.45rem;">
        Already have an account? <a href="{{ route('veena-new.login') }}" style="text-decoration:underline;">Sign in</a>
    </div>
</div>
@endsection
