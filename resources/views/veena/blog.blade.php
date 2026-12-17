@extends('veena.layout')

@section('title', 'Style Journal — Outfit.')

@section('content')
@php
    $a = fn (string $file) => \App\Support\VeenaCatalog::asset($file);
    $articles = array_values(\App\Support\VeenaCatalog::articles());
@endphp

<div class="page-width">
    @include('veena.partials.breadcrumb', ['items' => ['Style Journal' => null]])
</div>

<section class="veena-page-banner">
    <div class="page-width">
        <h1>The Style Journal</h1>
        <p>Stories on textile longevity, capsule wardrobing, and modern tailoring from our studio team.</p>
    </div>
</section>

<section class="veena-section">
    <div class="page-width">
        <div class="veena-journal__grid">
            @foreach ($articles as $art)
                <article class="veena-journal-card">
                    <a href="{{ route('veena.article', $art['slug']) }}" class="veena-journal-card__img">
                        <img src="{{ $a($art['image']) }}" alt="{{ $art['title'] }}" loading="lazy">
                    </a>
                    <div class="veena-journal-card__body">
                        <div>
                            <div class="veena-journal-card__meta">
                                <span class="veena-journal-card__tag">{{ $art['category'] }}</span>
                                <span class="veena-journal-card__date">{{ $art['date'] }}</span>
                            </div>
                            <h2 style="font-size:17px;margin-bottom:8px;"><a href="{{ route('veena.article', $art['slug']) }}">{{ $art['title'] }}</a></h2>
                            <p>{{ $art['excerpt'] }}</p>
                        </div>
                        <a href="{{ route('veena.article', $art['slug']) }}" class="veena-link-underline">Read More</a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endsection
