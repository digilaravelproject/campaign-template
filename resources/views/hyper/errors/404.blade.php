@extends('hyper.layout')

@section('title', 'Page Not Found — Hyper Garace')

@section('content')
<div class="hyper-container" style="padding:8rem 1.6rem;text-align:center">
    <span class="h-badge h-badge--sale" style="margin-bottom:1.6rem">404 Error</span>
    <h1 style="font-size:var(--fs-hd1);line-height:1.05;margin-bottom:1.4rem">Space Not Found</h1>
    <p style="color:var(--color-subtext);max-width:48rem;margin:0 auto 3rem">The page you were looking for may have moved or is no longer available in our studio catalog.</p>
    <div style="display:flex;justify-content:center;gap:1.4rem;flex-wrap:wrap">
        <a class="h-btn h-btn--dark" href="{{ route('hyper.home') }}">Back to Homepage</a>
        <a class="h-btn h-btn--outline" href="{{ route('hyper.collection', 'all') }}">Shop All Products</a>
    </div>
</div>
@endsection
