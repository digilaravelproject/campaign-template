@extends('hyper.layout')

@section('title', 'Wishlist — Hyper Garace')

@section('content')
<div class="hyper-container" style="padding-bottom:7rem">
    <nav class="h-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('hyper.home') }}">Home</a>
        <span>/</span>
        <span>Wishlist</span>
    </nav>

    <header class="h-page-header">
        <h1>Saved Pieces</h1>
        <p>Your curated shortlist of Hyper Garace furniture, lighting, and studio decor.</p>
    </header>

    <div class="h-catalog-grid" style="grid-template-columns:repeat(4,1fr)" data-wishlist-grid></div>
</div>
@endsection
