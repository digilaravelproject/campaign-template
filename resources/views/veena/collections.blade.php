@extends('veena.layout')

@section('title', 'All Collections — Outfit.')

@section('content')
@php
    $a = fn (string $file) => \App\Support\VeenaCatalog::asset($file);
    $collections = \App\Support\VeenaCatalog::collectionsMeta();
@endphp

<div class="page-width">
    @include('veena.partials.breadcrumb', ['items' => ['Collections' => null]])
</div>

<section class="veena-page-banner">
    <div class="page-width">
        <h1>All Collections</h1>
        <p>Explore seasonal apparel edits, tailored layers, structured footwear, and handcrafted accessories.</p>
    </div>
</section>

<section class="veena-section">
    <div class="page-width">
        <div class="veena-catalog-grid" data-cols="3">
            @foreach ($collections as $cSlug => [$cTitle, $cDesc, $cImg])
                <article class="veena-card">
                    <div class="veena-card__media">
                        <a href="{{ route('veena.collection', $cSlug) }}" class="veena-card__link">
                            <img src="{{ $a($cImg) }}" alt="{{ $cTitle }}" class="veena-card__img" loading="lazy">
                        </a>
                    </div>
                    <div class="veena-card__info">
                        <h2 class="veena-card__title" style="font-size:18px;">
                            <a href="{{ route('veena.collection', $cSlug) }}">{{ $cTitle }}</a>
                        </h2>
                        <p style="margin:6px 0 10px;font-size:14px;color:var(--veena-muted);">{{ $cDesc }}</p>
                        <a href="{{ route('veena.collection', $cSlug) }}" class="veena-link-underline">Explore collection</a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endsection
