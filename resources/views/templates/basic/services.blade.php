@extends('Template::layouts.master')

@php
    $bgColor = $pageSections['background_color'] ?? '#a86e33';
    if (! preg_match('/^#[0-9A-Fa-f]{6}$/', $bgColor)) {
        $bgColor = '#a86e33';
    }
    $brandName = $pageSections['brand_name'] ?? 'KSHETRAM REALTY';
    $subtitle = $pageSections['subtitle'] ?? 'PROCESS & GUIDANCE';
    $tagline = $pageSections['tagline'] ?? 'Understanding Every Opportunity. Navigating Every Step.';
    $intro = $pageSections['intro'] ?? ($page->content ?? '');
    $closingHeading = $pageSections['closing_heading'] ?? 'BEYOND TRANSACTIONS. TOWARDS MEANINGFUL OPPORTUNITIES.';
    $closingText = $pageSections['closing_text'] ?? '';
    $closingTagline = $pageSections['closing_tagline'] ?? 'Every requirement has its own process. Every opportunity deserves the right guidance.';
    $noteHeading = $pageSections['note_heading'] ?? 'IMPORTANT NOTE';
    $noteText = $pageSections['note_text'] ?? '';
@endphp

@section('content')
    <div class="ks-services-page" style="--ks-bg: {{ $bgColor }};">
        {{-- Intro Header --}}
        <section class="ks-services-hero">
            <div class="container">
                <div class="ks-hero-inner text-center mx-auto">
                    @if ($brandName)
                        <p class="ks-eyebrow mb-2">{{ $brandName }}</p>
                    @endif
                    <h1 class="ks-hero-title mb-2">{{ $subtitle ?: $pageTitle }}</h1>
                    @if ($tagline)
                        <p class="ks-hero-tagline mb-4">{{ $tagline }}</p>
                    @endif
                    @if ($intro)
                        <p class="ks-hero-intro mb-0">{{ $intro }}</p>
                    @endif
                    @if ($services->isNotEmpty())
                        <div class="mt-4 pt-2">
                            <button type="button" id="ksToggleAllBtn" class="ks-outline-btn" onclick="ksToggleAllSteps()">
                                Expand All Process &amp; Guidance Details
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </section>

        {{-- Alternating Services Showcase (Screenshot 8 Format) --}}
        <section class="ks-services-showcase">
            <div class="container">
                @forelse ($services as $index => $service)
                    @php
                        $isEven = $index % 2 === 0;
                        $steps = is_array($service->process_steps) ? $service->process_steps : [];
                        $panelId = 'ks-service-steps-' . $service->id;
                    @endphp
                    <article class="ks-service-block" id="service-{{ $service->slug }}">
                        <div class="row align-items-center g-4 g-lg-5">
                            {{-- Photo Column: ALWAYS first on mobile (order-1), alternates Left/Right on md+ --}}
                            <div class="col-12 col-md-6 order-1 {{ $isEven ? 'order-md-1' : 'order-md-2' }}">
                                <div class="ks-service-media">
                                    @if ($service->imageUrl())
                                        <img src="{{ $service->imageUrl() }}"
                                             alt="{{ $service->title }}"
                                             loading="{{ $index < 2 ? 'eager' : 'lazy' }}">
                                    @else
                                        <div class="ks-media-placeholder">
                                            <span>{{ $service->title }}</span>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            {{-- Text Column: ALWAYS second on mobile (order-2), alternates Right/Left on md+ --}}
                            <div class="col-12 col-md-6 order-2 {{ $isEven ? 'order-md-2' : 'order-md-1' }}">
                                <div class="ks-service-copy text-center mx-auto">
                                    @if ($service->number_label)
                                        <span class="ks-service-number">{{ $service->number_label }}</span>
                                    @endif
                                    <h2 class="ks-service-title">{{ $service->title }}</h2>
                                    <p class="ks-service-desc">
                                        {{ $service->short_description ?: $service->nature_of_business }}
                                    </p>

                                    @if ($service->nature_of_business || count($steps) > 0)
                                        <button type="button"
                                                class="ks-step-toggle-btn"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#{{ $panelId }}"
                                                aria-expanded="false"
                                                aria-controls="{{ $panelId }}">
                                            <span>Process &amp; Guidance{{ count($steps) ? ' (' . count($steps) . ' Steps)' : '' }}</span>
                                            <i class="las la-angle-down ks-chevron" aria-hidden="true"></i>
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Expandable Full PDF Content (Nature of Business + Process & Guidance Steps) --}}
                        @if ($service->nature_of_business || count($steps) > 0)
                            <div class="collapse ks-steps-collapse" id="{{ $panelId }}">
                                <div class="ks-steps-card">
                                    @if ($service->nature_of_business)
                                        <div class="ks-nature-box">
                                            <h3 class="ks-sub-heading">Nature of Business</h3>
                                            <p class="mb-0">{{ $service->nature_of_business }}</p>
                                        </div>
                                    @endif

                                    @if (count($steps) > 0)
                                        <div class="ks-process-box {{ $service->nature_of_business ? 'mt-4 pt-4 ks-top-divider' : '' }}">
                                            <h3 class="ks-sub-heading mb-3">Process &amp; Guidance</h3>
                                            <div class="row g-3 g-md-4">
                                                @foreach ($steps as $stepIndex => $step)
                                                    <div class="col-12 col-md-6">
                                                        <div class="ks-step-item">
                                                            <div class="ks-step-num">{{ $stepIndex + 1 }}</div>
                                                            <div class="ks-step-content">
                                                                @if (! empty($step['title']))
                                                                    <h4 class="ks-step-title">{{ $step['title'] }}</h4>
                                                                @endif
                                                                @if (! empty($step['description']))
                                                                    <p class="ks-step-desc mb-0">{{ $step['description'] }}</p>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </article>
                @empty
                    <div class="text-center py-5">
                        <p class="ks-service-desc mb-0">Services information will be available soon.</p>
                    </div>
                @endforelse
            </div>
        </section>

        {{-- Closing Statement & Important Note --}}
        @if ($closingHeading || $closingText || $noteText)
            <section class="ks-services-closing">
                <div class="container">
                    <div class="ks-closing-inner text-center mx-auto">
                        @if ($closingHeading)
                            <h2 class="ks-closing-title mb-3">{{ $closingHeading }}</h2>
                        @endif
                        @if ($closingText)
                            <p class="ks-closing-text mb-3">{{ $closingText }}</p>
                        @endif
                        @if ($closingTagline)
                            <p class="ks-closing-tagline mb-0">{{ $closingTagline }}</p>
                        @endif
                    </div>

                    @if ($noteHeading || $noteText)
                        <div class="ks-note-box mx-auto mt-5">
                            @if ($noteHeading)
                                <h3 class="ks-note-title mb-2">{{ $noteHeading }}</h3>
                            @endif
                            @if ($noteText)
                                <p class="ks-note-text mb-0">{{ $noteText }}</p>
                            @endif
                        </div>
                    @endif
                </div>
            </section>
        @endif
    </div>
@endsection

@push('style')
    <style>
        .ks-services-page {
            background-color: var(--ks-bg, #a86e33);
            color: #ffffff;
            font-family: Georgia, "Times New Roman", "Cormorant Garamond", serif;
            overflow-x: hidden;
        }

        .ks-services-hero {
            padding: 64px 0 40px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.18);
        }

        .ks-hero-inner {
            max-width: 860px;
        }

        .ks-eyebrow {
            font-family: inherit;
            font-size: 0.85rem;
            letter-spacing: 0.24em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.88);
        }

        .ks-hero-title {
            font-family: inherit;
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 400;
            letter-spacing: 0.04em;
            color: #ffffff;
            line-height: 1.2;
        }

        .ks-hero-tagline {
            font-family: inherit;
            font-style: italic;
            font-size: clamp(1.05rem, 2vw, 1.25rem);
            color: rgba(255, 255, 255, 0.94);
        }

        .ks-hero-intro {
            font-family: inherit;
            font-size: 1.02rem;
            line-height: 1.8;
            color: rgba(255, 255, 255, 0.92);
        }

        .ks-outline-btn {
            background: transparent;
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.65);
            border-radius: 999px;
            padding: 9px 22px;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            font-size: 0.8rem;
            font-weight: 500;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            transition: background-color 0.2s ease, color 0.2s ease, border-color 0.2s ease;
            cursor: pointer;
        }

        .ks-outline-btn:hover {
            background: #ffffff;
            color: var(--ks-bg, #a86e33);
            border-color: #ffffff;
        }

        .ks-services-showcase {
            padding: 56px 0 64px;
        }

        .ks-service-block {
            padding: 40px 0;
        }

        .ks-service-block + .ks-service-block {
            border-top: 1px solid rgba(255, 255, 255, 0.14);
        }

        .ks-service-media {
            width: 100%;
            overflow: hidden;
            background: rgba(0, 0, 0, 0.12);
            box-shadow: 0 14px 34px rgba(0, 0, 0, 0.16);
        }

        .ks-service-media img {
            width: 100%;
            aspect-ratio: 16 / 9;
            object-fit: cover;
            display: block;
            transition: transform 0.55s ease;
        }

        .ks-service-block:hover .ks-service-media img {
            transform: scale(1.03);
        }

        .ks-media-placeholder {
            width: 100%;
            aspect-ratio: 16 / 9;
            display: flex;
            align-items: center;
            justify-content: center;
            color: rgba(255, 255, 255, 0.8);
            font-style: italic;
            font-size: 1.1rem;
            padding: 1rem;
            text-align: center;
        }

        .ks-service-copy {
            max-width: 480px;
            padding: 8px 12px;
        }

        .ks-service-number {
            display: inline-block;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.22em;
            color: rgba(255, 255, 255, 0.78);
            margin-bottom: 10px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.4);
            padding-bottom: 4px;
        }

        .ks-service-title {
            font-family: inherit;
            font-size: clamp(1.55rem, 2.6vw, 2rem);
            font-weight: 400;
            color: #ffffff;
            line-height: 1.28;
            margin-bottom: 16px;
        }

        .ks-service-desc {
            font-family: inherit;
            font-style: italic;
            font-size: clamp(0.98rem, 1.4vw, 1.1rem);
            line-height: 1.72;
            color: rgba(255, 255, 255, 0.94);
            margin-bottom: 22px;
        }

        .ks-step-toggle-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.12);
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.42);
            border-radius: 999px;
            padding: 8px 18px;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            font-size: 0.78rem;
            font-weight: 500;
            letter-spacing: 0.05em;
            cursor: pointer;
            transition: background-color 0.2s ease, border-color 0.2s ease;
        }

        .ks-step-toggle-btn:hover {
            background: rgba(255, 255, 255, 0.22);
            border-color: rgba(255, 255, 255, 0.75);
        }

        .ks-chevron {
            transition: transform 0.25s ease;
            font-size: 0.9rem;
        }

        .ks-step-toggle-btn[aria-expanded="true"] .ks-chevron {
            transform: rotate(180deg);
        }

        .ks-steps-collapse {
            margin-top: 28px;
        }

        .ks-steps-card {
            background: rgba(255, 255, 255, 0.09);
            border: 1px solid rgba(255, 255, 255, 0.22);
            border-radius: 8px;
            padding: 28px 30px;
            backdrop-filter: blur(2px);
        }

        .ks-sub-heading {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            font-size: 0.76rem;
            font-weight: 700;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 10px;
        }

        .ks-nature-box p {
            font-family: inherit;
            font-size: 0.98rem;
            line-height: 1.75;
            color: rgba(255, 255, 255, 0.95);
        }

        .ks-top-divider {
            border-top: 1px solid rgba(255, 255, 255, 0.18);
        }

        .ks-step-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            height: 100%;
        }

        .ks-step-num {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.55);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            font-size: 0.76rem;
            font-weight: 600;
            color: #ffffff;
            flex-shrink: 0;
            margin-top: 2px;
        }

        .ks-step-title {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            font-size: 0.92rem;
            font-weight: 600;
            color: #ffffff;
            margin-bottom: 4px;
            line-height: 1.4;
        }

        .ks-step-desc {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            font-size: 0.87rem;
            line-height: 1.6;
            color: rgba(255, 255, 255, 0.88);
        }

        .ks-services-closing {
            padding: 56px 0 72px;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
            background: rgba(0, 0, 0, 0.08);
        }

        .ks-closing-inner {
            max-width: 820px;
        }

        .ks-closing-title {
            font-family: inherit;
            font-size: clamp(1.35rem, 2.4vw, 1.85rem);
            font-weight: 400;
            letter-spacing: 0.05em;
            color: #ffffff;
            line-height: 1.35;
        }

        .ks-closing-text {
            font-family: inherit;
            font-size: 1rem;
            line-height: 1.8;
            color: rgba(255, 255, 255, 0.92);
        }

        .ks-closing-tagline {
            font-family: inherit;
            font-style: italic;
            font-size: 1.1rem;
            color: #ffffff;
        }

        .ks-note-box {
            max-width: 900px;
            border: 1px solid rgba(255, 255, 255, 0.28);
            background: rgba(0, 0, 0, 0.12);
            border-radius: 6px;
            padding: 20px 24px;
        }

        .ks-note-title {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            font-size: 0.74rem;
            font-weight: 700;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.92);
        }

        .ks-note-text {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            font-size: 0.84rem;
            line-height: 1.65;
            color: rgba(255, 255, 255, 0.86);
        }

        @media (max-width: 767.98px) {
            .ks-services-hero {
                padding: 44px 0 32px;
            }

            .ks-services-showcase {
                padding: 24px 0 40px;
            }

            .ks-service-block {
                padding: 28px 0;
            }

            .ks-service-copy {
                padding: 6px 4px 0;
            }

            .ks-service-desc {
                margin-bottom: 18px;
            }

            .ks-steps-card {
                padding: 20px 18px;
            }

            .ks-services-closing {
                padding: 40px 0 56px;
            }
        }
    </style>
@endpush

@push('script')
    <script>
        function ksToggleAllSteps() {
            const panels = Array.from(document.querySelectorAll('.ks-steps-collapse'));
            if (!panels.length) return;

            const btn = document.getElementById('ksToggleAllBtn');
            const anyClosed = panels.some(p => !p.classList.contains('show'));

            panels.forEach(panel => {
                if (window.bootstrap && window.bootstrap.Collapse) {
                    const instance = window.bootstrap.Collapse.getOrCreateInstance(panel, { toggle: false });
                    anyClosed ? instance.show() : instance.hide();
                } else {
                    panel.classList.toggle('show', anyClosed);
                }

                const trigger = document.querySelector(`[data-bs-target="#${panel.id}"]`);
                if (trigger) {
                    trigger.setAttribute('aria-expanded', anyClosed ? 'true' : 'false');
                }
            });

            if (btn) {
                btn.textContent = anyClosed
                    ? 'Collapse All Process & Guidance Details'
                    : 'Expand All Process & Guidance Details';
            }
        }
    </script>
@endpush
