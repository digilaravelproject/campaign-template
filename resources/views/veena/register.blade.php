@extends('veena.layout')
@section('title','Create account — Veena Theme Fashion')
@section('content')
@include('veena.partials.breadcrumb',['title'=>'Create account'])
<section class="account-page register-page reveal"><form><h2>Create account</h2><label>First name<input type="text" placeholder="First name"></label><label>Last name<input type="text" placeholder="Last name"></label><label>Email<input type="email" placeholder="Email *" required></label><label>Password<input type="password" placeholder="Password *" required></label><button class="button dark" type="submit">Create</button><p>Have an account? <a href="{{ route('veena.account') }}">Log in</a> to checkout faster.</p></form></section>
@endsection
