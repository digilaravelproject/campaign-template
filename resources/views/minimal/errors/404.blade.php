@extends('minimal.layout')

@section('title', 'Page Not Found — Voltix - Minimal')

@section('content')
    <section style="padding:10rem 0;text-align:center;">
        <div class="container">
            <p style="font-size:1.3rem;letter-spacing:.12em;color:#61676d;margin-bottom:1rem;">404 ERROR</p>
            <h1 class="h1" style="margin-bottom:1.4rem;">PAGE NOT FOUND</h1>
            <p class="small-text" style="color:#5c6066;max-width:48rem;margin:0 auto 2.8rem;">The page you are looking for might have been moved or no longer exists inside the Minimal storefront.</p>
            <div style="display:flex;justify-content:center;gap:1.2rem;flex-wrap:wrap;">
                <a href="{{ route('minimal.home') }}" class="btn_a">BACK TO HOME</a>
                <a href="{{ route('minimal.collection', 'all') }}" class="btn_a btn--secondary">SHOP ALL</a>
            </div>
        </div>
    </section>
@endsection
