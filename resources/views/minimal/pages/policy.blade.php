@extends('minimal.layout')

@section('title', $policy['title'] . ' — Voltix - Minimal')

@section('content')
    <div class="container" style="padding:4rem 0 7rem;">
        <div class="breadcrumbs_wrapper breadcrumbs--left" role="navigation" aria-label="breadcrumbs" style="padding:0 0 2.4rem;">
            <ol class="breadcrumbs__list">
                <li class="breadcrumbs__item"><a class="breadcrumbs__link" href="{{ route('minimal.home') }}">Home</a></li>
                <li class="separator" aria-hidden="true">|</li>
                <li class="breadcrumbs__item"><span class="breadcrumbs__link" aria-current="page">{{ $policy['title'] }}</span></li>
            </ol>
        </div>

        <div class="shopify-policy__container" style="max-width:90rem !important;padding:0 !important;">
            <h1 class="h1 shopify-policy__title">{{ $policy['title'] }}</h1>
            <div class="rte">
                {!! $policy['body_html'] !!}
            </div>
        </div>
    </div>
@endsection
