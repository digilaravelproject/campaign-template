@extends('veena.layout')
@section('title','Account — Veena Theme Fashion')
@section('content')
@include('veena.partials.breadcrumb',['title'=>'Account'])
<section class="account-page reveal"><form><h2>Login</h2><label><span class="sr-only">Email</span><input type="email" placeholder="Email *" required></label><label><span class="sr-only">Password</span><input type="password" placeholder="Password *" required></label><a class="forgot-link" href="#">Forgot your password?</a><button class="button dark" type="submit">Sign In</button><div class="or"><span>Or</span></div><a class="create-link" href="{{ route('veena.register') }}">Create Account</a></form></section>
@endsection
