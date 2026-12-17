@extends('veena.layout')

@php
    $a = fn (string $file) => \App\Support\VeenaCatalog::asset($file);
    $articles = \App\Support\VeenaCatalog::articles();
    $art = $articles[$slug] ?? reset($articles);
@endphp

@section('title', $art['title'] . ' — Outfit.')

@section('content')
<div class="page-width">
    @include('veena.partials.breadcrumb', [
        'items' => [
            'Style Journal' => route('veena.blog'),
            $art['title'] => null,
        ],
    ])
</div>

<article class="veena-section">
    <div class="page-width" style="max-width:860px;">
        <div style="text-align:center;margin-bottom:32px;">
            <span class="veena-journal-card__tag">{{ $art['category'] }}</span>
            <h1 style="font-size:38px;margin:10px 0 12px;">{{ $art['title'] }}</h1>
            <p style="margin:0;color:var(--veena-muted);font-size:14px;">By {{ $art['author'] }} &middot; {{ $art['date'] }}</p>
        </div>

        <div style="border-radius:var(--radius);overflow:hidden;margin-bottom:32px;aspect-ratio:16/9;">
            <img src="{{ $a($art['image']) }}" alt="{{ $art['title'] }}" style="width:100%;height:100%;object-fit:cover;">
        </div>

        <div class="veena-prose" style="margin-top:0;">
            <p style="font-size:18px;color:var(--veena-black);font-weight:500;">{{ $art['excerpt'] }}</p>
            @foreach ($art['body'] as $para)
                <p>{{ $para }}</p>
            @endforeach
            <div style="margin-top:32px;">
                <a href="{{ route('veena.blog') }}" class="veena-btn veena-btn--outline">&larr; Back to Style Journal</a>
            </div>
        </div>
    </div>
</article>
@endsection
