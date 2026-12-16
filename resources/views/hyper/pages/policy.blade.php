@extends('hyper.layout')

@section('title', $policy['title'] . ' — Hyper Garace')

@section('content')
<div class="hyper-container" style="padding-bottom:7rem">
    <nav class="h-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('hyper.home') }}">Home</a>
        <span>/</span>
        <span>{{ $policy['title'] }}</span>
    </nav>

    <header class="h-page-header">
        <h1>{{ $policy['title'] }}</h1>
        <p>Last updated: {{ $policy['updated'] }}</p>
    </header>

    <div style="max-width:78rem;display:grid;gap:2.8rem">
        @foreach($policy['sections'] as [$heading, $body])
            <section>
                <h2 style="font-size:2.2rem;margin-bottom:0.8rem">{{ $heading }}</h2>
                <p style="color:var(--color-subtext)">{{ $body }}</p>
            </section>
        @endforeach
    </div>
</div>
@endsection
