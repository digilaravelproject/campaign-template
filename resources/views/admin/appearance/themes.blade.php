@extends('layouts.admin')

@section('header-actions')
    <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-gold-soft text-gold-ink border border-gold/30 text-xs font-semibold">
        4 Storefront Themes Available
    </span>
@endsection

@push('styles')
<style>
    .tc-themes-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 24px;
    }
    @media (min-width: 1024px) {
        .tc-themes-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    .tc-theme-preview {
        position: relative;
        height: 250px;
        overflow: hidden;
        background: #f5f2ef;
        border-bottom: 1px solid var(--color-border-subtle);
    }
    .tc-theme-preview iframe {
        width: 1440px;
        height: 980px;
        border: 0;
        transform-origin: top left;
        pointer-events: none;
        background: #ffffff;
    }
    .tc-btn-customize {
        background: var(--color-gold);
        color: #ffffff;
    }
    .tc-btn-customize:hover {
        background: var(--color-gold-ink);
    }
    .tc-status-pill--custom {
        background: #059669;
        color: #ffffff;
    }
    .tc-status-pill--ready {
        background: rgba(35, 24, 28, 0.86);
        color: #ffffff;
    }
</style>
@endpush

@section('content')
<div class="space-y-6">
    {{-- Page Intro --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <p class="text-[11px] uppercase tracking-[0.2em] text-gold-ink font-semibold mb-1">Appearance</p>
            <h2 class="text-2xl sm:text-3xl font-bold text-ink tracking-tight">Theme</h2>
            <p class="text-sm text-ink-muted mt-1">
                Customize content, links, and photos across your four storefront themes (<code class="text-xs px-1.5 py-0.5 rounded bg-plum-soft text-plum font-semibold">veena-new</code>, <code class="text-xs px-1.5 py-0.5 rounded bg-plum-soft text-plum font-semibold">hyper</code>, <code class="text-xs px-1.5 py-0.5 rounded bg-plum-soft text-plum font-semibold">minimal</code>, <code class="text-xs px-1.5 py-0.5 rounded bg-plum-soft text-plum font-semibold">precious</code>) without touching code.
            </p>
        </div>
    </div>

    {{-- My Themes Header --}}
    <div class="flex items-center gap-2.5 pt-2">
        <h3 class="text-lg font-bold text-ink">My themes</h3>
        <span class="inline-flex items-center justify-center min-w-6 h-6 px-2 rounded-full bg-plum-soft text-plum text-xs font-bold tabular-nums">
            {{ count($themes) }}
        </span>
    </div>

    {{-- 4 Theme Cards Grid --}}
    <div class="tc-themes-grid">
        @foreach ($themes as $slug => $themeItem)
            @php
                $isCustomized = ($customizedCounts[$slug] ?? 0) > 0;
            @endphp
            <article class="rounded-2xl border border-border-subtle bg-surface shadow-xs overflow-hidden flex flex-col transition-shadow hover:shadow-md">
                {{-- Live Embedded Preview --}}
                <div class="tc-theme-preview" data-preview-box>
                    <iframe
                        src="{{ route('admin.appearance.document', ['theme' => $slug, 'page' => 'home']) }}"
                        title="{{ $themeItem['name'] }} preview"
                        loading="lazy"
                        sandbox="allow-same-origin"
                    ></iframe>

                    <div class="absolute top-3 left-3 flex items-center gap-2 z-10">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold shadow-xs {{ $isCustomized ? 'tc-status-pill--custom' : 'tc-status-pill--ready' }}">
                            <span class="w-1.5 h-1.5 rounded-full" style="background: {{ $isCustomized ? '#a7f3d0' : '#D4A13E' }};"></span>
                            {{ $isCustomized ? 'Customized' : 'Ready to customize' }}
                        </span>
                    </div>

                    <div class="absolute top-3 right-3 z-10">
                        <span class="px-2.5 py-1 rounded-lg bg-surface/95 backdrop-blur-xs border border-border-subtle text-[11px] font-mono font-semibold text-ink shadow-xs">
                            /{{ $slug }}
                        </span>
                    </div>
                </div>

                {{-- Details & Actions --}}
                <div class="p-5 sm:p-6 flex-1 flex flex-col justify-between gap-5">
                    <div class="space-y-2.5">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <h4 class="text-xl font-bold text-ink leading-tight">{{ $themeItem['name'] }}</h4>
                                <p class="text-xs text-gold-ink font-medium mt-0.5">{{ $themeItem['category'] }} · Version {{ $themeItem['version'] }}</p>
                            </div>
                        </div>

                        <p class="text-sm text-ink-muted leading-relaxed">
                            {{ $themeItem['description'] }}
                        </p>

                        {{-- Quick Page Shortcuts --}}
                        <div class="pt-2">
                            <p class="text-[11px] uppercase tracking-wider text-ink-muted font-semibold mb-2">Quick page customize</p>
                            <div class="flex flex-wrap gap-1.5">
                                @foreach (array_slice($themeItem['pages'], 0, 5, true) as $pSlug => $pMeta)
                                    <a href="{{ route('admin.appearance.customize', ['theme' => $slug, 'page' => $pSlug]) }}"
                                       class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg border border-border-subtle bg-canvas/70 hover:bg-plum-soft hover:border-plum/30 hover:text-plum text-xs font-medium text-ink transition-colors">
                                        <span>{{ str_replace('Static · ', '', $pMeta['label']) }}</span>
                                        <span aria-hidden="true">→</span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-3 pt-4 border-t border-border-subtle">
                        <a href="{{ route('admin.appearance.customize', ['theme' => $slug, 'page' => 'home']) }}"
                           class="tc-btn-customize inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold shadow-xs transition-colors">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                            <span>Customize</span>
                        </a>

                        <a href="{{ $themeItem['live_url'] }}" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl border border-border-subtle bg-surface hover:bg-canvas text-ink text-sm font-medium transition-colors">
                            <span>Open website</span>
                            <svg class="w-3.5 h-3.5 text-ink-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        function scaleThemePreviews() {
            document.querySelectorAll('[data-preview-box]').forEach(box => {
                const iframe = box.querySelector('iframe');
                if (!iframe) return;
                const w = box.clientWidth || 500;
                const scale = w / 1440;
                iframe.style.transform = `scale(${scale})`;
            });
        }
        window.addEventListener('resize', scaleThemePreviews);
        document.addEventListener('DOMContentLoaded', scaleThemePreviews);
        setTimeout(scaleThemePreviews, 100);
    })();
</script>
@endpush
