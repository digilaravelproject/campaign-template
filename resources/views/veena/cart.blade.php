@extends('veena.layout')
@section('title','Your cart — Veena Theme Fashion')
@section('content')
@include('veena.partials.breadcrumb',['title'=>'Your cart'])
<section class="cart-page page-width reveal"><h1>Your cart</h1><div class="cart-page-items" data-cart-page-items></div><div class="cart-page-total"><span>Estimated total</span><b data-cart-page-total>Rs. 0.00</b><a class="button checkout" href="{{ route('veena.checkout') }}">Check out</a></div></section>
@endsection
