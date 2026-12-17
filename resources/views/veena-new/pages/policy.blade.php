@extends('veena-new.layout')

@section('title', $policy['title'] . ' — Outfit.')

@section('content')
<div class="page-width">
    <nav class="vn-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('veena-new.home') }}">Home</a>
        <span>&rsaquo;</span>
        <span>{{ $policy['title'] }}</span>
    </nav>

    <div class="vn-policy-body">
        <h1 style="font-size:3.6rem;margin-bottom:2rem;">{{ $policy['title'] }}</h1>
        {!! $policy['body'] !!}
    </div>
</div>
@endsection
