@extends('layouts.admin')

@section('main_class', 'tc-main-flush')

@push('styles')
<style>
    .tc-main-flush {
        padding: 0 !important;
        max-width: none !important;
    }
    .tc-shell {
        display: flex;
        flex-direction: column;
        min-height: calc(100vh - 64px);
        background: var(--color-canvas);
    }
    .tc-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 16px 24px;
        background: var(--color-surface);
        border-bottom: 1px solid var(--color-border-subtle);
    }
    .tc-eyebrow {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.16em;
        text-transform: uppercase;
        color: var(--color-gold-ink);
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .tc-title-row {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: 2px;
    }
    .tc-title-row h2 {
        font-size: 24px;
        font-weight: 700;
        color: var(--color-ink);
        margin: 0;
        line-height: 1.2;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .tc-unsaved-dot {
        display: none;
        width: 9px;
        height: 9px;
        border-radius: 999px;
        background: #D97706;
        box-shadow: 0 0 0 3px rgba(217, 119, 6, 0.22);
        flex-shrink: 0;
    }
    .tc-unsaved-dot.show {
        display: inline-block;
    }
    .tc-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
    }
    .tc-select {
        height: 38px;
        padding: 0 32px 0 12px;
        border-radius: 10px;
        border: 1px solid var(--color-border-subtle);
        background: var(--color-surface);
        color: var(--color-ink);
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
    }
    .tc-btn {
        height: 38px;
        padding: 0 16px;
        border-radius: 10px;
        font-size: 12.5px;
        font-weight: 600;
        letter-spacing: 0.03em;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        cursor: pointer;
        transition: all 0.16s ease;
        border: 1px solid transparent;
        white-space: nowrap;
    }
    .tc-btn-outline {
        background: var(--color-surface);
        border-color: var(--color-border-subtle);
        color: var(--color-ink);
    }
    .tc-btn-outline:hover {
        border-color: var(--color-plum);
        color: var(--color-plum);
    }
    .tc-btn-gold {
        background: var(--color-gold);
        color: #ffffff;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.08);
    }
    .tc-btn-gold:hover {
        background: var(--color-gold-ink);
    }
    .tc-btn-gold:disabled {
        opacity: 0.65;
        cursor: wait;
    }
    .tc-workspace {
        flex: 1;
        display: grid;
        grid-template-columns: 360px minmax(0, 1fr);
        min-height: 0;
        height: calc(100vh - 142px);
    }
    @media (max-width: 1024px) {
        .tc-workspace {
            grid-template-columns: 1fr;
            height: auto;
        }
    }
    .tc-sections-panel {
        background: var(--color-surface);
        border-right: 1px solid var(--color-border-subtle);
        display: flex;
        flex-direction: column;
        min-height: 0;
        overflow: hidden;
    }
    .tc-panel-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 18px;
        border-bottom: 1px solid var(--color-border-subtle);
    }
    .tc-panel-head-title {
        font-size: 18px;
        font-weight: 700;
        color: var(--color-ink);
        margin: 0;
    }
    .tc-add-btn {
        width: 34px;
        height: 34px;
        border-radius: 999px;
        background: var(--color-gold);
        color: #ffffff;
        border: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        line-height: 1;
        cursor: pointer;
        transition: background 0.15s ease, transform 0.15s ease;
    }
    .tc-add-btn:hover {
        background: var(--color-gold-ink);
        transform: scale(1.04);
    }
    .tc-sections-list {
        flex: 1;
        overflow-y: auto;
        padding: 8px 0;
    }
    .tc-section-row {
        position: relative;
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 11px 16px;
        border-bottom: 1px solid rgba(234, 216, 212, 0.5);
        border-left: 3px solid transparent;
        cursor: pointer;
        transition: background 0.15s ease, border-color 0.15s ease;
        background: var(--color-surface);
        user-select: none;
    }
    .tc-section-row:hover {
        background: var(--color-canvas);
    }
    .tc-section-row.active {
        background: var(--color-gold-soft);
        border-left-color: var(--color-gold);
    }
    .tc-section-row.dragging {
        opacity: 0.45;
    }
    .tc-section-row.drag-over {
        border-top: 2px solid var(--color-plum);
    }
    .tc-section-row.is-hidden-row .tc-section-name {
        opacity: 0.5;
        text-decoration: line-through;
    }
    .tc-drag-handle {
        width: 22px;
        height: 28px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: var(--color-ink-muted);
        flex-shrink: 0;
        font-size: 14px;
    }
    .tc-section-row[draggable="true"] .tc-drag-handle {
        cursor: grab;
    }
    .tc-section-meta {
        flex: 1;
        min-width: 0;
    }
    .tc-section-name {
        font-size: 13.5px;
        font-weight: 600;
        color: var(--color-ink);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        line-height: 1.3;
    }
    .tc-section-sub {
        font-size: 11px;
        color: var(--color-ink-muted);
        margin-top: 1px;
    }
    .tc-vis-btn {
        width: 36px;
        height: 20px;
        border-radius: 999px;
        background: #ddd1cd;
        border: 0;
        position: relative;
        cursor: pointer;
        flex-shrink: 0;
        transition: background 0.18s ease;
    }
    .tc-vis-btn::after {
        content: "";
        position: absolute;
        top: 2.5px;
        left: 2.5px;
        width: 15px;
        height: 15px;
        border-radius: 999px;
        background: #ffffff;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.25);
        transition: transform 0.18s ease;
    }
    .tc-vis-btn.on {
        background: var(--color-gold);
    }
    .tc-vis-btn.on::after {
        transform: translateX(16px);
    }
    .tc-more-wrap {
        position: relative;
        flex-shrink: 0;
    }
    .tc-more-btn {
        width: 28px;
        height: 28px;
        border-radius: 8px;
        border: 0;
        background: transparent;
        color: var(--color-ink-muted);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 15px;
        letter-spacing: 1px;
    }
    .tc-more-btn:hover {
        background: rgba(0, 0, 0, 0.06);
        color: var(--color-ink);
    }
    .tc-more-menu {
        position: absolute;
        right: 0;
        top: 100%;
        margin-top: 4px;
        width: 168px;
        background: #ffffff;
        border: 1px solid var(--color-border-subtle);
        border-radius: 12px;
        box-shadow: 0 12px 30px rgba(35, 24, 28, 0.15);
        padding: 5px;
        z-index: 40;
        display: none;
    }
    .tc-more-menu.open {
        display: block;
    }
    .tc-more-menu button {
        width: 100%;
        text-align: left;
        padding: 8px 10px;
        border: 0;
        background: transparent;
        border-radius: 8px;
        font-size: 12.5px;
        font-weight: 500;
        color: var(--color-ink);
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .tc-more-menu button:hover {
        background: var(--color-canvas);
    }
    .tc-more-menu button.danger {
        color: #be123c;
    }
    .tc-more-menu button.danger:hover {
        background: #fff1f2;
    }

    /* Preview Panel */
    .tc-preview-panel {
        display: flex;
        flex-direction: column;
        min-height: 0;
        background: #f2ece8;
    }
    .tc-preview-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 20px;
        background: var(--color-surface);
        border-bottom: 1px solid var(--color-border-subtle);
    }
    .tc-device-switch {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background: var(--color-canvas);
        padding: 4px;
        border-radius: 10px;
        border: 1px solid var(--color-border-subtle);
    }
    .tc-device-btn {
        padding: 5px 12px;
        border-radius: 7px;
        border: 0;
        background: transparent;
        font-size: 12px;
        font-weight: 600;
        color: var(--color-ink-muted);
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .tc-device-btn.active {
        background: var(--color-gold-soft);
        color: var(--color-gold-ink);
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.06);
    }
    .tc-preview-stage {
        flex: 1;
        padding: 20px;
        overflow: auto;
        display: flex;
        justify-content: center;
        align-items: flex-start;
        min-height: 540px;
    }
    .tc-device-frame {
        background: #ffffff;
        border-radius: 14px;
        border: 1px solid rgba(35, 24, 28, 0.12);
        box-shadow: 0 14px 36px rgba(35, 24, 28, 0.1);
        overflow: hidden;
        position: relative;
        transition: width 0.2s ease, height 0.2s ease;
    }
    .tc-device-frame iframe {
        border: 0;
        display: block;
        transform-origin: top left;
        background: #ffffff;
    }

    /* Slide-over Drawers */
    .tc-drawer-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(35, 24, 28, 0.35);
        z-index: 60;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.2s ease;
    }
    .tc-drawer-backdrop.open {
        opacity: 1;
        pointer-events: auto;
    }
    .tc-drawer {
        position: fixed;
        top: 0;
        right: 0;
        bottom: 0;
        width: min(440px, 100vw);
        background: #ffffff;
        border-left: 1px solid var(--color-border-subtle);
        box-shadow: -12px 0 40px rgba(35, 24, 28, 0.16);
        z-index: 70;
        display: flex;
        flex-direction: column;
        transform: translateX(100%);
        transition: transform 0.24s cubic-bezier(0.22, 1, 0.36, 1);
    }
    .tc-drawer.open {
        transform: translateX(0);
    }
    .tc-drawer-head {
        padding: 20px 22px 16px;
        border-bottom: 1px solid var(--color-border-subtle);
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        background: var(--color-surface);
    }
    .tc-drawer-head h3 {
        font-size: 20px;
        font-weight: 700;
        color: var(--color-ink);
        margin: 0;
    }
    .tc-drawer-head p {
        font-size: 12.5px;
        color: var(--color-ink-muted);
        margin: 4px 0 0;
    }
    .tc-drawer-close {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        border: 1px solid var(--color-border-subtle);
        background: #ffffff;
        color: var(--color-ink-muted);
        font-size: 18px;
        line-height: 1;
        cursor: pointer;
        flex-shrink: 0;
    }
    .tc-drawer-close:hover {
        color: var(--color-ink);
        border-color: var(--color-ink-muted);
    }
    .tc-drawer-body {
        flex: 1;
        overflow-y: auto;
        padding: 18px 22px;
        display: flex;
        flex-direction: column;
        gap: 20px;
    }
    .tc-drawer-foot {
        padding: 14px 22px;
        border-top: 1px solid var(--color-border-subtle);
        background: var(--color-surface);
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
    }
    .tc-form-section {
        border: 1px solid var(--color-border-subtle);
        border-radius: 14px;
        padding: 14px;
        background: var(--color-surface);
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    .tc-form-section-title {
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.12em;
        color: var(--color-gold-ink);
        margin: 0;
    }
    .tc-field {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }
    .tc-field label {
        font-size: 11.5px;
        font-weight: 600;
        color: var(--color-ink-muted);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .tc-field input,
    .tc-field textarea {
        width: 100%;
        border: 1px solid var(--color-border-subtle);
        border-radius: 9px;
        padding: 8px 11px;
        font-size: 13px;
        background: #ffffff;
        color: var(--color-ink);
    }
    .tc-field input:focus,
    .tc-field textarea:focus {
        outline: none;
        border-color: var(--color-gold);
        box-shadow: 0 0 0 3px rgba(212, 161, 62, 0.16);
    }
    .tc-link-group {
        padding: 10px;
        border-radius: 10px;
        border: 1px solid rgba(234, 216, 212, 0.8);
        background: #ffffff;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .tc-photo-card {
        position: relative;
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px;
        border-radius: 11px;
        border: 1px solid var(--color-border-subtle);
        background: #ffffff;
    }
    .tc-photo-thumb {
        width: 64px;
        height: 64px;
        border-radius: 8px;
        object-fit: cover;
        background: #f3f0ed;
        border: 1px solid var(--color-border-subtle);
        flex-shrink: 0;
    }
    .tc-photo-meta {
        flex: 1;
        min-width: 0;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .tc-photo-label {
        font-size: 12px;
        font-weight: 600;
        color: var(--color-ink);
    }
    .tc-remove-photo {
        position: absolute;
        top: 6px;
        right: 6px;
        width: 22px;
        height: 22px;
        border-radius: 999px;
        border: 1px solid var(--color-border-subtle);
        background: #ffffff;
        color: var(--color-ink-muted);
        font-size: 14px;
        line-height: 1;
        cursor: pointer;
    }
    .tc-remove-photo:hover {
        background: #fff1f2;
        color: #be123c;
        border-color: #fecdd3;
    }
    .tc-add-photo-card {
        width: 100%;
        padding: 12px;
        border-radius: 11px;
        border: 1.5px dashed #d6c2bc;
        background: #ffffff;
        color: var(--color-ink);
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .tc-add-photo-card:hover {
        border-color: var(--color-gold);
        color: var(--color-gold-ink);
        background: var(--color-gold-soft);
    }

    /* Create Section Type Cards */
    .tc-types-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }
    .tc-type-card {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 11px 12px;
        border-radius: 11px;
        border: 1.5px solid var(--color-border-subtle);
        background: var(--color-surface);
        text-align: left;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .tc-type-card:hover {
        border-color: var(--color-gold);
    }
    .tc-type-card.selected {
        border-color: var(--color-gold);
        background: var(--color-gold-soft);
        box-shadow: 0 0 0 2px rgba(212, 161, 62, 0.2);
    }
    .tc-type-icon {
        width: 30px;
        height: 30px;
        border-radius: 8px;
        background: #ffffff;
        border: 1px solid var(--color-border-subtle);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        flex-shrink: 0;
        color: var(--color-gold-ink);
    }
    .tc-type-label {
        font-size: 12.5px;
        font-weight: 600;
        color: var(--color-ink);
    }
    .tc-toast {
        position: fixed;
        bottom: 24px;
        left: 50%;
        transform: translateX(-50%) translateY(20px);
        background: #18181b;
        color: #ffffff;
        padding: 10px 18px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 500;
        box-shadow: 0 10px 28px rgba(0, 0, 0, 0.24);
        opacity: 0;
        pointer-events: none;
        transition: all 0.22s ease;
        z-index: 90;
    }
    .tc-toast.show {
        opacity: 1;
        transform: translateX(-50%) translateY(0);
    }
</style>
@endpush

@section('content')
<div class="tc-shell">
    {{-- Top Bar --}}
    <div class="tc-head">
        <div>
            <div class="tc-eyebrow">
                <a href="{{ route('admin.appearance.themes') }}" class="hover:underline text-ink-muted">← Themes</a>
                <span>·</span>
                <span>Theme Customizer</span>
                <span class="px-2 py-0.5 rounded-md bg-plum-soft text-plum font-semibold normal-case tracking-normal">{{ $themeMeta['name'] }}</span>
            </div>
            <div class="tc-title-row">
                <h2>
                    <span class="tc-unsaved-dot" id="unsavedDot" title="Unsaved changes"></span>
                    <span>{{ $pageMeta['label'] }}</span>
                </h2>
            </div>
        </div>

        <div class="tc-actions">
            <select id="themePicker" class="tc-select" aria-label="Choose theme" data-native-select>
                @foreach ($allThemes as $tSlug => $tMeta)
                    <option value="{{ $tSlug }}" {{ $tSlug === $theme ? 'selected' : '' }}>
                        Theme: {{ $tMeta['name'] }}
                    </option>
                @endforeach
            </select>

            <select id="pagePicker" class="tc-select" aria-label="Choose page" data-native-select>
                @foreach ($themeMeta['pages'] as $pSlug => $pMeta)
                    <option value="{{ $pSlug }}" {{ $pSlug === $pageSlug ? 'selected' : '' }}>
                        {{ $pMeta['label'] }}
                    </option>
                @endforeach
            </select>

            <button type="button" id="resetPageBtn" class="tc-btn tc-btn-outline" title="Reset this page to default template">
                Reset
            </button>

            <button type="button" id="previewButton" class="tc-btn tc-btn-outline">
                Full preview
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
            </button>

            <button type="button" id="saveButton" class="tc-btn tc-btn-gold">
                Publish changes
            </button>
        </div>
    </div>

    {{-- Split Workspace --}}
    <div class="tc-workspace">
        {{-- Left: Page Structure / Sections --}}
        <aside class="tc-sections-panel">
            <div class="tc-panel-head">
                <div>
                    <p class="text-[10px] uppercase tracking-[0.18em] text-ink-muted font-bold">Page structure</p>
                    <h3 class="tc-panel-head-title">Sections</h3>
                </div>
                <button type="button" id="addSection" class="tc-add-btn" title="Add content section" aria-label="Add content section">+</button>
            </div>

            <div class="tc-sections-list" id="sectionsList">
                <div class="p-6 text-center text-xs text-ink-muted">Loading page sections...</div>
            </div>
        </aside>

        {{-- Right: Live Preview --}}
        <section class="tc-preview-panel">
            <div class="tc-preview-head">
                <h3 class="text-base font-bold text-ink m-0">Live preview</h3>

                <div class="flex items-center gap-2">
                    <div class="tc-device-switch" role="group" aria-label="Preview device">
                        <button type="button" class="tc-device-btn active" data-device="desktop">Desktop</button>
                        <button type="button" class="tc-device-btn" data-device="tablet">Tablet</button>
                        <button type="button" class="tc-device-btn" data-device="mobile">Mobile</button>
                    </div>
                    <button type="button" id="refreshPreview" class="tc-btn tc-btn-outline" style="height:32px;padding:0 10px;" title="Reload preview">↻</button>
                </div>
            </div>

            <div class="tc-preview-stage" id="previewStage">
                <div class="tc-device-frame" id="deviceFrame">
                    <iframe
                        id="editorFrame"
                        src="{{ route('admin.appearance.document', ['theme' => $theme, 'page' => $pageSlug]) }}"
                        title="Live theme preview"
                        sandbox="allow-same-origin"
                    ></iframe>
                </div>
            </div>
        </section>
    </div>
</div>

{{-- Drawer Backdrop --}}
<div class="tc-drawer-backdrop" id="drawerBackdrop"></div>

{{-- Edit Section Drawer --}}
<aside class="tc-drawer" id="editorDrawer" aria-hidden="true">
    <div class="tc-drawer-head">
        <div class="min-w-0">
            <h3 id="drawerTitle" class="truncate">Edit Section</h3>
            <p>Update wording, links, and photographs using the fields below.</p>
        </div>
        <button type="button" class="tc-drawer-close" id="closeEditor" aria-label="Close editor">×</button>
    </div>
    <div class="tc-drawer-body" id="drawerBody"></div>
    <div class="tc-drawer-foot">
        <button type="button" class="tc-btn tc-btn-gold" id="doneEditing">Done</button>
    </div>
</aside>

{{-- Create Section Drawer --}}
<aside class="tc-drawer" id="createDrawer" aria-hidden="true">
    <div class="tc-drawer-head">
        <div class="min-w-0">
            <h3>Create section</h3>
            <p>Choose a ready-made layout. Every word and photo can be changed after adding it.</p>
        </div>
        <button type="button" class="tc-drawer-close" id="closeCreate" aria-label="Close create drawer">×</button>
    </div>
    <div class="tc-drawer-body">
        <div class="tc-types-grid" id="sectionTypes">
            @foreach ($customSectionTemplates as $tKey => $tInfo)
                <button type="button" class="tc-type-card {{ $loop->first ? 'selected' : '' }}" data-type="{{ $tKey }}">
                    <span class="tc-type-icon">{{ $tInfo['icon'] }}</span>
                    <span class="tc-type-label">{{ $tInfo['label'] }}</span>
                </button>
            @endforeach
        </div>

        <div class="tc-field">
            <label for="newSectionName">Section name</label>
            <input type="text" id="newSectionName" placeholder="Example: Why choose us">
        </div>
    </div>
    <div class="tc-drawer-foot">
        <button type="button" class="tc-btn tc-btn-outline" id="cancelCreate">Cancel</button>
        <button type="button" class="tc-btn tc-btn-gold" id="saveNewSection">Add section</button>
    </div>
</aside>

{{-- Hidden Single-File Upload Input --}}
<input type="file" id="tcFileInput" accept="image/*" class="hidden">

{{-- Toast --}}
<div class="tc-toast" id="tcToast"></div>
@endsection

@push('scripts')
<script>
(function () {
    const CONFIG = {
        theme: @json($theme),
        pageSlug: @json($pageSlug),
        csrfToken: @json(csrf_token()),
        customizeUrlBase: @json(url('/admin/appearance/themes')),
        publishUrl: @json(route('admin.appearance.publish', ['theme' => $theme, 'page' => $pageSlug])),
        previewDraftUrl: @json(route('admin.appearance.preview_draft', ['theme' => $theme, 'page' => $pageSlug])),
        resetUrl: @json(route('admin.appearance.reset', ['theme' => $theme, 'page' => $pageSlug])),
        uploadUrl: @json(route('admin.appearance.upload_image', ['theme' => $theme])),
        templates: @json($customSectionTemplates),
        initialGlobal: @json($globalPayload),
        initialPage: @json($pagePayload),
    };

    const state = {
        global: normalizeGlobal(CONFIG.initialGlobal),
        page: normalizePage(CONFIG.initialPage),
        dirty: false,
        activeSectionId: null,
        device: 'desktop',
        selectedNewType: Object.keys(CONFIG.templates)[0] || 'text',
        pendingUploadCallback: null,
    };

    function normalizeGlobal(raw) {
        const obj = (raw && typeof raw === 'object' && !Array.isArray(raw)) ? raw : {};
        return {
            'theme-header': normalizeSectionCfg('theme-header', 'builtin', 'Header', obj['theme-header']),
            'theme-footer': normalizeSectionCfg('theme-footer', 'builtin', 'Footer', obj['theme-footer']),
        };
    }

    function normalizePage(raw) {
        const obj = (raw && typeof raw === 'object' && !Array.isArray(raw)) ? raw : {};
        const order = Array.isArray(obj.order) ? [...obj.order] : [];
        const sectionsRaw = (obj.sections && typeof obj.sections === 'object' && !Array.isArray(obj.sections)) ? obj.sections : {};
        const sections = {};
        Object.keys(sectionsRaw).forEach(id => {
            const s = sectionsRaw[id] || {};
            sections[id] = normalizeSectionCfg(id, s.kind || 'builtin', s.name || id, s);
        });
        return { order, sections };
    }

    function normalizeSectionCfg(id, kind, defaultName, raw) {
        const r = (raw && typeof raw === 'object') ? raw : {};
        return {
            id,
            kind: r.kind || kind,
            type: r.type || null,
            source_id: r.source_id || null,
            name: r.name || defaultName,
            visible: r.visible !== false,
            deleted: Boolean(r.deleted),
            texts: (r.texts && typeof r.texts === 'object' && !Array.isArray(r.texts)) ? { ...r.texts } : {},
            links: (r.links && typeof r.links === 'object' && !Array.isArray(r.links)) ? JSON.parse(JSON.stringify(r.links)) : {},
            photos: (r.photos && typeof r.photos === 'object' && !Array.isArray(r.photos)) ? JSON.parse(JSON.stringify(r.photos)) : {},
            added_photos: Array.isArray(r.added_photos) ? JSON.parse(JSON.stringify(r.added_photos)) : [],
        };
    }

    // DOM refs
    const els = {
        unsavedDot: document.getElementById('unsavedDot'),
        themePicker: document.getElementById('themePicker'),
        pagePicker: document.getElementById('pagePicker'),
        resetPageBtn: document.getElementById('resetPageBtn'),
        previewButton: document.getElementById('previewButton'),
        saveButton: document.getElementById('saveButton'),
        addSection: document.getElementById('addSection'),
        sectionsList: document.getElementById('sectionsList'),
        previewStage: document.getElementById('previewStage'),
        deviceFrame: document.getElementById('deviceFrame'),
        editorFrame: document.getElementById('editorFrame'),
        refreshPreview: document.getElementById('refreshPreview'),
        drawerBackdrop: document.getElementById('drawerBackdrop'),
        editorDrawer: document.getElementById('editorDrawer'),
        drawerTitle: document.getElementById('drawerTitle'),
        drawerBody: document.getElementById('drawerBody'),
        closeEditor: document.getElementById('closeEditor'),
        doneEditing: document.getElementById('doneEditing'),
        createDrawer: document.getElementById('createDrawer'),
        sectionTypes: document.getElementById('sectionTypes'),
        newSectionName: document.getElementById('newSectionName'),
        closeCreate: document.getElementById('closeCreate'),
        cancelCreate: document.getElementById('cancelCreate'),
        saveNewSection: document.getElementById('saveNewSection'),
        fileInput: document.getElementById('tcFileInput'),
        toast: document.getElementById('tcToast'),
    };

    function showToast(msg) {
        els.toast.textContent = msg;
        els.toast.classList.add('show');
        clearTimeout(showToast._t);
        showToast._t = setTimeout(() => els.toast.classList.remove('show'), 2800);
    }

    function setDirty(flag) {
        state.dirty = Boolean(flag);
        els.unsavedDot.classList.toggle('show', state.dirty);
    }

    window.addEventListener('beforeunload', (e) => {
        if (state.dirty) {
            e.preventDefault();
            e.returnValue = '';
        }
    });

    // Navigation pickers with dirty guard
    els.themePicker.addEventListener('change', () => {
        if (state.dirty && !confirm('Leave this page without publishing your changes?')) {
            els.themePicker.value = CONFIG.theme;
            return;
        }
        state.dirty = false;
        window.location.href = `${CONFIG.customizeUrlBase}/${els.themePicker.value}/customize/home`;
    });

    els.pagePicker.addEventListener('change', () => {
        if (state.dirty && !confirm('Leave this page without publishing your changes?')) {
            els.pagePicker.value = CONFIG.pageSlug;
            return;
        }
        state.dirty = false;
        window.location.href = `${CONFIG.customizeUrlBase}/${CONFIG.theme}/customize/${els.pagePicker.value}`;
    });

    // Sidebar / iframe helpers
    function getIframeDoc() {
        return els.editorFrame.contentDocument || els.editorFrame.contentWindow?.document || null;
    }

    function getSectionRoots(sectionId) {
        const doc = getIframeDoc();
        if (!doc) return [];
        return Array.from(doc.querySelectorAll(`[data-theme-section-id="${sectionId}"]`));
    }

    function getSectionConfig(sectionId) {
        if (sectionId === 'theme-header' || sectionId === 'theme-footer') {
            return state.global[sectionId];
        }
        return state.page.sections[sectionId];
    }

    // Exact same DOM walkers as PHP ThemeCustomizerService
    const SKIP_TEXT_TAGS = new Set(['SCRIPT', 'STYLE', 'SVG', 'NOSCRIPT', 'TEXTAREA', 'SELECT', 'OPTION', 'A']);
    const SKIP_TEXT_CLASSES = ['visually-hidden', 'sr-only', 'vn-acc-icon', 'hs_pin_dot', 'pr-faq-plus'];
    const SKIP_SYMBOLS = new Set(['‹', '›', '«', '»', '×', '−', '+']);

    function collectEditableTextNodes(roots) {
        const out = [];
        function walk(node) {
            if (node.nodeType === 1) {
                if (SKIP_TEXT_TAGS.has(node.tagName)) return;
                if (node.getAttribute('aria-hidden') === 'true') return;
                const cls = ' ' + (node.getAttribute('class') || '') + ' ';
                for (const sc of SKIP_TEXT_CLASSES) {
                    if (cls.includes(' ' + sc + ' ')) return;
                }
            }
            if (node.nodeType === 3) {
                const trimmed = (node.nodeValue || '').trim();
                if (trimmed !== '' && !SKIP_SYMBOLS.has(trimmed)) {
                    out.push(node);
                }
                return;
            }
            for (const child of node.childNodes) {
                walk(child);
            }
        }
        roots.forEach(walk);
        return out;
    }

    function collectEditableLinks(roots) {
        const out = [];
        function walk(node) {
            if (node.nodeType !== 1) return;
            const tag = node.tagName;
            if (tag === 'SCRIPT' || tag === 'STYLE' || tag === 'SVG' || tag === 'NOSCRIPT') return;
            if (node.getAttribute('aria-hidden') === 'true') return;
            const cls = ' ' + (node.getAttribute('class') || '') + ' ';
            if (cls.includes(' visually-hidden ') || cls.includes(' skip-to-content-link ') || cls.includes(' hyper-skip-link ') || cls.includes(' pr-skip-link ')) {
                return;
            }
            if (tag === 'A') {
                out.push(node);
                return;
            }
            for (const child of node.childNodes) {
                walk(child);
            }
        }
        roots.forEach(walk);
        return out;
    }

    function collectLinkTextNodes(aEl) {
        const out = [];
        function walk(node) {
            if (node.nodeType === 1) {
                if (node.tagName === 'SCRIPT' || node.tagName === 'STYLE' || node.tagName === 'SVG') return;
                if (node.getAttribute('aria-hidden') === 'true') return;
            }
            if (node.nodeType === 3) {
                if ((node.nodeValue || '').trim() !== '') out.push(node);
                return;
            }
            for (const child of node.childNodes) walk(child);
        }
        walk(aEl);
        return out;
    }

    function updateLinkLabelInDom(aEl, newLabel) {
        const nodes = collectLinkTextNodes(aEl);
        if (nodes.length > 0) {
            nodes[0].nodeValue = newLabel;
            for (let i = 1; i < nodes.length; i++) {
                nodes[i].nodeValue = '';
            }
        } else if (newLabel !== '') {
            if (!aEl.querySelector('img, svg')) {
                aEl.appendChild(aEl.ownerDocument.createTextNode(newLabel));
            }
        }
    }

    function collectEditableImages(roots) {
        const out = [];
        function walk(node) {
            if (node.nodeType !== 1) return;
            const tag = node.tagName;
            if (tag === 'SCRIPT' || tag === 'STYLE' || tag === 'SVG' || tag === 'NOSCRIPT') return;
            if (node.getAttribute('aria-hidden') === 'true') return;
            const cls = ' ' + (node.getAttribute('class') || '') + ' ';
            if (cls.includes(' tc-added-photo ') || cls.includes(' tc-added-photos ')) return;
            if (tag === 'IMG') {
                out.push(node);
                return;
            }
            for (const child of node.childNodes) walk(child);
        }
        roots.forEach(walk);
        return out;
    }

    function applySectionPatchInDom(doc, roots, cfg) {
        roots.forEach(root => {
            if (cfg.visible === false) {
                root.setAttribute('data-theme-hidden', '1');
                root.style.setProperty('display', 'none', 'important');
            } else {
                root.removeAttribute('data-theme-hidden');
                if (root.style.getPropertyValue('display') === 'none') {
                    root.style.removeProperty('display');
                }
            }
        });

        if (cfg.texts && Object.keys(cfg.texts).length) {
            const textNodes = collectEditableTextNodes(roots);
            Object.entries(cfg.texts).forEach(([idx, val]) => {
                const i = Number(idx);
                if (textNodes[i] && typeof val === 'string') {
                    textNodes[i].nodeValue = val;
                }
            });
        }

        if (cfg.links && Object.keys(cfg.links).length) {
            const links = collectEditableLinks(roots);
            Object.entries(cfg.links).forEach(([idx, patch]) => {
                const i = Number(idx);
                if (!links[i] || !patch) return;
                if (typeof patch.url === 'string') links[i].setAttribute('href', patch.url);
                if (typeof patch.label === 'string') updateLinkLabelInDom(links[i], patch.label);
            });
        }

        if (cfg.photos && Object.keys(cfg.photos).length) {
            const imgs = collectEditableImages(roots);
            Object.entries(cfg.photos).forEach(([idx, patch]) => {
                const i = Number(idx);
                const img = imgs[i];
                if (!img || !patch) return;
                if (patch.removed) {
                    img.style.setProperty('display', 'none', 'important');
                    img.setAttribute('data-tc-removed', '1');
                    return;
                }
                if (patch.src) {
                    img.setAttribute('src', patch.src);
                    img.removeAttribute('srcset');
                    img.removeAttribute('data-src');
                    img.setAttribute('loading', 'eager');
                    if (img.parentElement && img.parentElement.tagName === 'PICTURE') {
                        img.parentElement.querySelectorAll('source').forEach(s => s.setAttribute('srcset', patch.src));
                    }
                }
                if (typeof patch.alt === 'string') img.setAttribute('alt', patch.alt);
            });
        }

        // Sync added photos
        if (Array.isArray(cfg.added_photos) && cfg.added_photos.length && roots[0]) {
            renderAddedPhotosInDom(doc, roots[0], cfg.added_photos);
        }
    }

    function renderAddedPhotosInDom(doc, primaryRoot, addedPhotos) {
        let target = primaryRoot.querySelector('.tc-gallery-grid') || primaryRoot.querySelector('.tc-added-photos');
        if (target && target.classList.contains('tc-added-photos')) {
            target.innerHTML = '';
        } else if (target && target.classList.contains('tc-gallery-grid')) {
            target.querySelectorAll('.tc-added-photo-item').forEach(n => n.remove());
        } else if (addedPhotos.length > 0) {
            const container = primaryRoot.querySelector('.page-width, .hyper-container, .container, .pr-container, .tc-sec-inner') || primaryRoot;
            target = doc.createElement('div');
            target.className = 'tc-added-photos';
            container.appendChild(target);
        }
        if (!target) return;
        addedPhotos.forEach(ap => {
            const src = typeof ap === 'string' ? ap : (ap?.src || '');
            const alt = typeof ap === 'object' ? (ap?.alt || 'Added photo') : 'Added photo';
            if (!src) return;
            const wrap = doc.createElement('div');
            wrap.className = 'tc-added-photo-item';
            const img = doc.createElement('img');
            img.className = 'tc-added-photo';
            img.src = src;
            img.alt = alt;
            wrap.appendChild(img);
            target.appendChild(wrap);
        });
    }

    // Initialize sections state from the loaded iframe document
    function syncFromIframe() {
        const doc = getIframeDoc();
        if (!doc) return;

        // Disable link navigation inside editor iframe and bind section click-to-edit
        doc.addEventListener('click', (e) => {
            const sec = e.target.closest('[data-theme-section-id]');
            const anchor = e.target.closest('a');
            if (anchor) e.preventDefault();
            if (sec) {
                e.stopPropagation();
                const secId = sec.getAttribute('data-theme-section-id');
                selectAndEditSection(secId, false);
            }
        }, true);

        const main = doc.querySelector('main');
        if (main) {
            const domSectionEls = Array.from(main.children).filter(el => el.hasAttribute('data-theme-section-id'));
            const domIds = [];
            domSectionEls.forEach(el => {
                const id = el.getAttribute('data-theme-section-id');
                const kind = el.getAttribute('data-theme-section-kind') || 'builtin';
                const name = el.getAttribute('data-theme-section-name') || id;
                domIds.push(id);
                if (!state.page.sections[id]) {
                    state.page.sections[id] = normalizeSectionCfg(id, kind, name, {});
                } else if (!state.page.sections[id].name) {
                    state.page.sections[id].name = name;
                }
            });

            if (state.page.order.length === 0) {
                state.page.order = domIds;
            } else {
                // Ensure any new builtin sections appear and sync DOM order if dirty draft was refreshed
                domIds.forEach(id => {
                    if (!state.page.order.includes(id)) state.page.order.push(id);
                });
            }

            // Re-apply in-memory patches if user refreshed preview while dirty
            if (state.dirty) {
                reconcileIframeWithState(doc, main);
            }
        }

        renderSectionsList();
        scalePreview();
    }

    function reconcileIframeWithState(doc, main) {
        // Re-apply global
        ['theme-header', 'theme-footer'].forEach(gid => {
            const roots = getSectionRoots(gid);
            if (roots.length) applySectionPatchInDom(doc, roots, state.global[gid]);
        });

        // Re-build main children in state.page.order
        const existingMap = {};
        Array.from(main.children).forEach(el => {
            const id = el.getAttribute('data-theme-section-id');
            if (id) existingMap[id] = el;
        });

        state.page.order.forEach(id => {
            const cfg = state.page.sections[id];
            if (!cfg || cfg.deleted) {
                if (existingMap[id]) existingMap[id].remove();
                return;
            }
            let el = existingMap[id];
            if (!el && cfg.kind === 'duplicate' && cfg.source_id && existingMap[cfg.source_id]) {
                el = existingMap[cfg.source_id].cloneNode(true);
                el.setAttribute('data-theme-section-id', id);
                el.setAttribute('data-theme-section-kind', 'duplicate');
                el.setAttribute('data-theme-source-id', cfg.source_id);
            } else if (!el && cfg.kind === 'custom' && CONFIG.templates[cfg.type]) {
                const tmp = doc.createElement('div');
                tmp.innerHTML = CONFIG.templates[cfg.type].html.replace(/__SEC_ID__/g, id);
                el = tmp.firstElementChild;
            }
            if (el) {
                main.appendChild(el);
                applySectionPatchInDom(doc, [el], cfg);
                existingMap[id] = el;
            }
        });
    }

    // Render left Sections list
    function renderSectionsList() {
        const list = els.sectionsList;
        list.innerHTML = '';

        // 1. Header (site-wide)
        if (getSectionRoots('theme-header').length) {
            list.appendChild(buildSectionRow(state.global['theme-header'], true));
        }

        // 2. Page sections
        state.page.order.forEach(id => {
            const cfg = state.page.sections[id];
            if (!cfg || cfg.deleted) return;
            list.appendChild(buildSectionRow(cfg, false));
        });

        // 3. Footer (site-wide)
        if (getSectionRoots('theme-footer').length) {
            list.appendChild(buildSectionRow(state.global['theme-footer'], true));
        }
    }

    let dragSourceId = null;

    function buildSectionRow(cfg, isGlobal) {
        const row = document.createElement('div');
        row.className = 'tc-section-row'
            + (state.activeSectionId === cfg.id ? ' active' : '')
            + (cfg.visible === false ? ' is-hidden-row' : '');
        row.dataset.id = cfg.id;
        row.draggable = !isGlobal;

        const handle = document.createElement('span');
        handle.className = 'tc-drag-handle';
        handle.textContent = isGlobal ? '◆' : '⠿';
        handle.title = isGlobal ? 'Site-wide content' : 'Drag to reorder';

        const meta = document.createElement('div');
        meta.className = 'tc-section-meta';
        const nameEl = document.createElement('div');
        nameEl.className = 'tc-section-name';
        nameEl.textContent = cfg.name || cfg.id;
        const subEl = document.createElement('div');
        subEl.className = 'tc-section-sub';
        subEl.textContent = isGlobal
            ? 'Site-wide content'
            : (cfg.kind === 'custom' ? 'Custom section' : (cfg.kind === 'duplicate' ? 'Duplicated section' : 'Page section'));
        meta.append(nameEl, subEl);

        const visBtn = document.createElement('button');
        visBtn.type = 'button';
        visBtn.className = 'tc-vis-btn' + (cfg.visible !== false ? ' on' : '');
        visBtn.title = cfg.visible !== false ? 'Hide section' : 'Show section';
        visBtn.setAttribute('aria-label', 'Toggle section visibility');
        visBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            toggleSectionVisibility(cfg.id);
        });

        const moreWrap = document.createElement('div');
        moreWrap.className = 'tc-more-wrap';
        const moreBtn = document.createElement('button');
        moreBtn.type = 'button';
        moreBtn.className = 'tc-more-btn';
        moreBtn.textContent = '•••';
        moreBtn.setAttribute('aria-label', 'Section actions');

        const menu = document.createElement('div');
        menu.className = 'tc-more-menu';

        const editBtn = document.createElement('button');
        editBtn.type = 'button';
        editBtn.textContent = 'Edit content';
        editBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            closeAllMenus();
            selectAndEditSection(cfg.id, true);
        });
        menu.appendChild(editBtn);

        if (!isGlobal) {
            const dupBtn = document.createElement('button');
            dupBtn.type = 'button';
            dupBtn.textContent = 'Duplicate section';
            dupBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                closeAllMenus();
                duplicateSection(cfg.id);
            });

            const delBtn = document.createElement('button');
            delBtn.type = 'button';
            delBtn.className = 'danger';
            delBtn.textContent = 'Delete section';
            delBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                closeAllMenus();
                deleteSection(cfg.id);
            });

            menu.append(dupBtn, delBtn);
        }

        moreBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            const wasOpen = menu.classList.contains('open');
            closeAllMenus();
            if (!wasOpen) menu.classList.add('open');
        });

        moreWrap.append(moreBtn, menu);
        row.append(handle, meta, visBtn, moreWrap);

        row.addEventListener('click', () => {
            selectAndEditSection(cfg.id, true);
        });

        // HTML5 Drag & Drop Reordering for page sections
        if (!isGlobal) {
            row.addEventListener('dragstart', (e) => {
                dragSourceId = cfg.id;
                row.classList.add('dragging');
                e.dataTransfer.effectAllowed = 'move';
                e.dataTransfer.setData('text/plain', cfg.id);
            });
            row.addEventListener('dragover', (e) => {
                if (!dragSourceId || dragSourceId === cfg.id) return;
                e.preventDefault();
                row.classList.add('drag-over');
            });
            row.addEventListener('dragleave', () => {
                row.classList.remove('drag-over');
            });
            row.addEventListener('drop', (e) => {
                e.preventDefault();
                row.classList.remove('drag-over');
                if (!dragSourceId || dragSourceId === cfg.id) return;
                reorderSection(dragSourceId, cfg.id);
            });
            row.addEventListener('dragend', () => {
                dragSourceId = null;
                document.querySelectorAll('.tc-section-row').forEach(r => r.classList.remove('dragging', 'drag-over'));
            });
        }

        return row;
    }

    function closeAllMenus() {
        document.querySelectorAll('.tc-more-menu.open').forEach(m => m.classList.remove('open'));
    }
    document.addEventListener('click', closeAllMenus);

    function reorderSection(fromId, toId) {
        const order = state.page.order;
        const fromIdx = order.indexOf(fromId);
        const toIdx = order.indexOf(toId);
        if (fromIdx === -1 || toIdx === -1) return;

        order.splice(fromIdx, 1);
        order.splice(toIdx, 0, fromId);

        const doc = getIframeDoc();
        const main = doc?.querySelector('main');
        if (main) {
            order.forEach(id => {
                const el = main.querySelector(`[data-theme-section-id="${id}"]`);
                if (el) main.appendChild(el);
            });
        }

        setDirty(true);
        renderSectionsList();
        showToast('Section order updated');
    }

    function toggleSectionVisibility(sectionId) {
        const cfg = getSectionConfig(sectionId);
        if (!cfg) return;
        cfg.visible = cfg.visible === false ? true : false;

        const roots = getSectionRoots(sectionId);
        roots.forEach(root => {
            if (cfg.visible) {
                root.removeAttribute('data-theme-hidden');
                if (root.style.getPropertyValue('display') === 'none') {
                    root.style.removeProperty('display');
                }
            } else {
                root.setAttribute('data-theme-hidden', '1');
                root.style.setProperty('display', 'none', 'important');
            }
        });

        setDirty(true);
        renderSectionsList();
    }

    function duplicateSection(sourceId) {
        const srcCfg = state.page.sections[sourceId];
        const srcEl = getSectionRoots(sourceId)[0];
        if (!srcCfg || !srcEl) return;

        const newId = 'theme-dup-' + Date.now();
        const clone = srcEl.cloneNode(true);
        clone.setAttribute('data-theme-section-id', newId);
        clone.classList.remove('tc-editor-selected');

        let kind = 'duplicate';
        let rootSourceId = srcCfg.kind === 'duplicate' ? srcCfg.source_id : sourceId;
        let type = null;

        if (srcCfg.kind === 'custom') {
            kind = 'custom';
            type = srcCfg.type;
            rootSourceId = null;
            clone.setAttribute('data-theme-section-kind', 'custom');
        } else {
            clone.setAttribute('data-theme-section-kind', 'duplicate');
            clone.setAttribute('data-theme-source-id', rootSourceId);
        }

        const newName = (srcCfg.name || 'Section') + ' (Copy)';
        clone.setAttribute('data-theme-section-name', newName);
        srcEl.parentNode.insertBefore(clone, srcEl.nextSibling);

        const idx = state.page.order.indexOf(sourceId);
        state.page.order.splice(idx + 1, 0, newId);

        state.page.sections[newId] = normalizeSectionCfg(newId, kind, newName, {
            kind,
            type,
            source_id: rootSourceId,
            name: newName,
            visible: true,
            texts: srcCfg.texts,
            links: srcCfg.links,
            photos: srcCfg.photos,
            added_photos: srcCfg.added_photos,
        });

        setDirty(true);
        renderSectionsList();
        selectAndEditSection(newId, true);
        showToast('Section duplicated');
    }

    function deleteSection(sectionId) {
        const cfg = state.page.sections[sectionId];
        if (!cfg) return;
        if (!confirm(`Delete section "${cfg.name}"?`)) return;

        getSectionRoots(sectionId).forEach(el => el.remove());

        if (cfg.kind === 'builtin') {
            cfg.deleted = true;
        } else {
            delete state.page.sections[sectionId];
            const idx = state.page.order.indexOf(sectionId);
            if (idx !== -1) state.page.order.splice(idx, 1);
        }

        if (state.activeSectionId === sectionId) {
            closeDrawers();
            state.activeSectionId = null;
        }

        setDirty(true);
        renderSectionsList();
        showToast('Section deleted');
    }

    // Highlight and open editor drawer
    function selectAndEditSection(sectionId, scrollIntoPreview) {
        state.activeSectionId = sectionId;
        renderSectionsList();

        const rowEl = els.sectionsList.querySelector(`.tc-section-row[data-id="${sectionId}"]`);
        if (rowEl) rowEl.scrollIntoView({ block: 'nearest', behavior: 'smooth' });

        const doc = getIframeDoc();
        if (doc) {
            doc.querySelectorAll('[data-theme-section-id].tc-editor-selected').forEach(el => el.classList.remove('tc-editor-selected'));
            const roots = getSectionRoots(sectionId);
            roots.forEach(r => r.classList.add('tc-editor-selected'));
            if (scrollIntoPreview && roots[0]) {
                roots[0].scrollIntoView({ block: 'center', behavior: 'smooth' });
            }
        }

        openEditorDrawer(sectionId);
    }

    function openEditorDrawer(sectionId) {
        const cfg = getSectionConfig(sectionId);
        const roots = getSectionRoots(sectionId);
        if (!cfg || !roots.length) return;

        closeCreateDrawerOnly();
        els.drawerTitle.textContent = cfg.name || 'Edit Section';
        els.drawerBody.innerHTML = '';

        // 1. Text content
        const textNodes = collectEditableTextNodes(roots);
        if (textNodes.length > 0) {
            const group = document.createElement('div');
            group.className = 'tc-form-section';
            group.innerHTML = '<h4 class="tc-form-section-title">Text content</h4>';

            textNodes.forEach((tNode, idx) => {
                const currentVal = (tNode.nodeValue || '').replace(/\s+/g, ' ').trim();
                const field = document.createElement('div');
                field.className = 'tc-field';

                const label = document.createElement('label');
                label.textContent = currentVal.length > 48 ? currentVal.slice(0, 48) + '...' : (currentVal || `Text ${idx + 1}`);

                const isLong = currentVal.length > 65 || (tNode.nodeValue || '').includes('\n');
                const input = document.createElement(isLong ? 'textarea' : 'input');
                if (!isLong) input.type = 'text';
                else input.rows = 3;
                input.value = tNode.nodeValue.trim();

                input.addEventListener('input', () => {
                    tNode.nodeValue = input.value;
                    cfg.texts[String(idx)] = input.value;
                    if (idx === 0 && input.value.trim() !== '') {
                        if (sectionId !== 'theme-header' && sectionId !== 'theme-footer') {
                            cfg.name = input.value.trim().slice(0, 42);
                            const rName = els.sectionsList.querySelector(`.tc-section-row[data-id="${sectionId}"] .tc-section-name`);
                            if (rName) rName.textContent = cfg.name;
                            els.drawerTitle.textContent = cfg.name;
                        }
                    }
                    setDirty(true);
                });

                field.append(label, input);
                group.appendChild(field);
            });

            els.drawerBody.appendChild(group);
        }

        // 2. Links and buttons
        const links = collectEditableLinks(roots);
        if (links.length > 0) {
            const group = document.createElement('div');
            group.className = 'tc-form-section';
            group.innerHTML = '<h4 class="tc-form-section-title">Links and buttons</h4>';

            links.forEach((aEl, idx) => {
                const currentText = (aEl.textContent || '').replace(/\s+/g, ' ').trim();
                const currentUrl = aEl.getAttribute('href') || '';
                const hasTextNodes = collectLinkTextNodes(aEl).length > 0 || !aEl.querySelector('img, svg');

                const wrap = document.createElement('div');
                wrap.className = 'tc-link-group';

                if (hasTextNodes) {
                    const fLabel = document.createElement('div');
                    fLabel.className = 'tc-field';
                    const lbl = document.createElement('label');
                    lbl.textContent = (currentText ? currentText.slice(0, 32) : `Link ${idx + 1}`) + ' — label';
                    const inpLabel = document.createElement('input');
                    inpLabel.type = 'text';
                    inpLabel.value = currentText;
                    inpLabel.addEventListener('input', () => {
                        updateLinkLabelInDom(aEl, inpLabel.value);
                        cfg.links[String(idx)] = {
                            ...(cfg.links[String(idx)] || {}),
                            label: inpLabel.value,
                            url: aEl.getAttribute('href') || '',
                        };
                        setDirty(true);
                    });
                    fLabel.append(lbl, inpLabel);
                    wrap.appendChild(fLabel);
                }

                const fUrl = document.createElement('div');
                fUrl.className = 'tc-field';
                const lblUrl = document.createElement('label');
                lblUrl.textContent = currentText ? `Link destination (${currentText.slice(0, 26)})` : `Link ${idx + 1} destination`;
                const inpUrl = document.createElement('input');
                inpUrl.type = 'text';
                inpUrl.value = currentUrl;
                inpUrl.addEventListener('input', () => {
                    aEl.setAttribute('href', inpUrl.value);
                    cfg.links[String(idx)] = {
                        ...(cfg.links[String(idx)] || {}),
                        url: inpUrl.value,
                    };
                    setDirty(true);
                });
                fUrl.append(lblUrl, inpUrl);
                wrap.appendChild(fUrl);

                group.appendChild(wrap);
            });

            els.drawerBody.appendChild(group);
        }

        // 3. Photos
        const imgs = collectEditableImages(roots);
        const photoGroup = document.createElement('div');
        photoGroup.className = 'tc-form-section';
        photoGroup.innerHTML = '<h4 class="tc-form-section-title">Photos</h4>';

        let photoIdxCounter = 0;
        imgs.forEach((imgEl, idx) => {
            const pCfg = cfg.photos[String(idx)] || {};
            if (pCfg.removed || imgEl.getAttribute('data-tc-removed') === '1') return;

            photoIdxCounter++;
            const card = document.createElement('div');
            card.className = 'tc-photo-card';

            const thumb = document.createElement('img');
            thumb.className = 'tc-photo-thumb';
            thumb.src = imgEl.getAttribute('src') || '';
            thumb.alt = imgEl.getAttribute('alt') || `Photo ${photoIdxCounter}`;

            const meta = document.createElement('div');
            meta.className = 'tc-photo-meta';
            const lbl = document.createElement('div');
            lbl.className = 'tc-photo-label';
            lbl.textContent = `Photo ${photoIdxCounter}` + (imgEl.getAttribute('alt') ? ` · ${imgEl.getAttribute('alt').slice(0, 24)}` : '');

            const changeBtn = document.createElement('button');
            changeBtn.type = 'button';
            changeBtn.className = 'tc-btn tc-btn-outline';
            changeBtn.style.height = '30px';
            changeBtn.style.padding = '0 10px';
            changeBtn.style.fontSize = '12px';
            changeBtn.style.width = 'fit-content';
            changeBtn.textContent = 'Change photo';
            changeBtn.addEventListener('click', () => {
                triggerPhotoUpload((uploadedUrl) => {
                    imgEl.setAttribute('src', uploadedUrl);
                    imgEl.removeAttribute('srcset');
                    imgEl.removeAttribute('data-src');
                    imgEl.setAttribute('loading', 'eager');
                    if (imgEl.parentElement && imgEl.parentElement.tagName === 'PICTURE') {
                        imgEl.parentElement.querySelectorAll('source').forEach(s => s.setAttribute('srcset', uploadedUrl));
                    }
                    thumb.src = uploadedUrl;
                    cfg.photos[String(idx)] = { ...(cfg.photos[String(idx)] || {}), src: uploadedUrl, removed: false };
                    setDirty(true);
                    showToast('Photo updated');
                });
            });

            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.className = 'tc-remove-photo';
            removeBtn.textContent = '×';
            removeBtn.title = 'Remove photo';
            removeBtn.addEventListener('click', () => {
                imgEl.style.setProperty('display', 'none', 'important');
                imgEl.setAttribute('data-tc-removed', '1');
                cfg.photos[String(idx)] = { ...(cfg.photos[String(idx)] || {}), removed: true };
                card.remove();
                setDirty(true);
            });

            meta.append(lbl, changeBtn);
            card.append(thumb, meta, removeBtn);
            photoGroup.appendChild(card);
        });

        // Added custom photos
        (cfg.added_photos || []).forEach((ap, aIdx) => {
            photoIdxCounter++;
            const src = typeof ap === 'string' ? ap : (ap?.src || '');
            const card = document.createElement('div');
            card.className = 'tc-photo-card';

            const thumb = document.createElement('img');
            thumb.className = 'tc-photo-thumb';
            thumb.src = src;

            const meta = document.createElement('div');
            meta.className = 'tc-photo-meta';
            const lbl = document.createElement('div');
            lbl.className = 'tc-photo-label';
            lbl.textContent = `Added photo ${aIdx + 1}`;

            const changeBtn = document.createElement('button');
            changeBtn.type = 'button';
            changeBtn.className = 'tc-btn tc-btn-outline';
            changeBtn.style.height = '30px';
            changeBtn.style.padding = '0 10px';
            changeBtn.style.fontSize = '12px';
            changeBtn.style.width = 'fit-content';
            changeBtn.textContent = 'Change photo';
            changeBtn.addEventListener('click', () => {
                triggerPhotoUpload((uploadedUrl) => {
                    cfg.added_photos[aIdx] = { src: uploadedUrl, alt: 'Added photo' };
                    renderAddedPhotosInDom(getIframeDoc(), roots[0], cfg.added_photos);
                    thumb.src = uploadedUrl;
                    setDirty(true);
                    showToast('Photo updated');
                });
            });

            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.className = 'tc-remove-photo';
            removeBtn.textContent = '×';
            removeBtn.title = 'Remove photo';
            removeBtn.addEventListener('click', () => {
                cfg.added_photos.splice(aIdx, 1);
                renderAddedPhotosInDom(getIframeDoc(), roots[0], cfg.added_photos);
                setDirty(true);
                openEditorDrawer(sectionId);
            });

            meta.append(lbl, changeBtn);
            card.append(thumb, meta, removeBtn);
            photoGroup.appendChild(card);
        });

        const addPhotoBtn = document.createElement('button');
        addPhotoBtn.type = 'button';
        addPhotoBtn.className = 'tc-add-photo-card';
        addPhotoBtn.textContent = '+ Add photo';
        addPhotoBtn.addEventListener('click', () => {
            triggerPhotoUpload((uploadedUrl) => {
                cfg.added_photos.push({ src: uploadedUrl, alt: cfg.name || 'Section photo' });
                renderAddedPhotosInDom(getIframeDoc(), roots[0], cfg.added_photos);
                setDirty(true);
                openEditorDrawer(sectionId);
                showToast('Photo added');
            });
        });
        photoGroup.appendChild(addPhotoBtn);

        els.drawerBody.appendChild(photoGroup);

        els.drawerBackdrop.classList.add('open');
        els.editorDrawer.classList.add('open');
        els.editorDrawer.setAttribute('aria-hidden', 'false');
    }

    function triggerPhotoUpload(callback) {
        state.pendingUploadCallback = callback;
        els.fileInput.value = '';
        els.fileInput.click();
    }

    els.fileInput.addEventListener('change', async () => {
        const file = els.fileInput.files?.[0];
        if (!file || !state.pendingUploadCallback) return;

        const cb = state.pendingUploadCallback;
        state.pendingUploadCallback = null;

        const fd = new FormData();
        fd.append('image', file);

        try {
            showToast('Uploading photo...');
            const res = await fetch(CONFIG.uploadUrl, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': CONFIG.csrfToken,
                    'Accept': 'application/json',
                },
                body: fd,
            });
            const data = await res.json();
            if (!res.ok || !data.url) {
                throw new Error(data.message || 'Image upload failed');
            }
            cb(data.url);
        } catch (err) {
            alert(err.message || 'Could not upload photo.');
        }
    });

    function closeEditorDrawerOnly() {
        els.editorDrawer.classList.remove('open');
        els.editorDrawer.setAttribute('aria-hidden', 'true');
    }

    function closeCreateDrawerOnly() {
        els.createDrawer.classList.remove('open');
        els.createDrawer.setAttribute('aria-hidden', 'true');
    }

    function closeDrawers() {
        closeEditorDrawerOnly();
        closeCreateDrawerOnly();
        els.drawerBackdrop.classList.remove('open');
    }

    els.closeEditor.addEventListener('click', closeDrawers);
    els.doneEditing.addEventListener('click', closeDrawers);
    els.drawerBackdrop.addEventListener('click', closeDrawers);
    els.closeCreate.addEventListener('click', closeDrawers);
    els.cancelCreate.addEventListener('click', closeDrawers);

    // Create section drawer
    els.addSection.addEventListener('click', () => {
        closeEditorDrawerOnly();
        els.newSectionName.value = '';
        els.drawerBackdrop.classList.add('open');
        els.createDrawer.classList.add('open');
        els.createDrawer.setAttribute('aria-hidden', 'false');
    });

    els.sectionTypes.querySelectorAll('.tc-type-card').forEach(btn => {
        btn.addEventListener('click', () => {
            els.sectionTypes.querySelectorAll('.tc-type-card').forEach(b => b.classList.remove('selected'));
            btn.classList.add('selected');
            state.selectedNewType = btn.dataset.type;
        });
    });

    els.saveNewSection.addEventListener('click', () => {
        const doc = getIframeDoc();
        const main = doc?.querySelector('main');
        const tpl = CONFIG.templates[state.selectedNewType];
        if (!doc || !main || !tpl) return;

        const newId = 'theme-custom-' + Date.now();
        const name = els.newSectionName.value.trim() || tpl.label;

        const tmp = doc.createElement('div');
        tmp.innerHTML = tpl.html.replace(/__SEC_ID__/g, newId);
        const newEl = tmp.firstElementChild;
        if (!newEl) return;

        newEl.setAttribute('data-theme-section-name', name);
        const headingEl = newEl.querySelector('.tc-title');
        if (headingEl && els.newSectionName.value.trim()) {
            headingEl.textContent = name;
        }

        main.appendChild(newEl);
        state.page.order.push(newId);
        state.page.sections[newId] = normalizeSectionCfg(newId, 'custom', name, {
            kind: 'custom',
            type: state.selectedNewType,
            name,
            visible: true,
        });

        setDirty(true);
        closeCreateDrawerOnly();
        renderSectionsList();
        selectAndEditSection(newId, true);
        showToast('Section added');
    });

    // Device preview scaling
    const DEVICE_DIMENSIONS = {
        desktop: { width: 1440, height: 920 },
        tablet: { width: 768, height: 920 },
        mobile: { width: 390, height: 844 },
    };

    function scalePreview() {
        const dims = DEVICE_DIMENSIONS[state.device] || DEVICE_DIMENSIONS.desktop;
        const stageW = Math.max(320, els.previewStage.clientWidth - 40);
        const scale = Math.min(1, stageW / dims.width);

        els.editorFrame.style.width = dims.width + 'px';
        els.editorFrame.style.height = dims.height + 'px';
        els.editorFrame.style.transform = `scale(${scale})`;

        els.deviceFrame.style.width = Math.round(dims.width * scale) + 'px';
        els.deviceFrame.style.height = Math.round(dims.height * scale) + 'px';
    }

    document.querySelectorAll('.tc-device-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.tc-device-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            state.device = btn.dataset.device;
            scalePreview();
        });
    });

    els.refreshPreview.addEventListener('click', () => {
        els.editorFrame.src = els.editorFrame.src;
    });

    window.addEventListener('resize', scalePreview);
    if (window.ResizeObserver) {
        new ResizeObserver(scalePreview).observe(els.previewStage);
    }

    els.editorFrame.addEventListener('load', syncFromIframe);

    // Full Preview (opens current draft in new tab)
    els.previewButton.addEventListener('click', async () => {
        try {
            const res = await fetch(CONFIG.previewDraftUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': CONFIG.csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    global: state.global,
                    page_data: state.page,
                }),
            });
            const data = await res.json();
            if (!res.ok || !data.url) throw new Error('Could not generate preview.');
            const win = window.open(data.url, '_blank');
            if (!win) {
                alert('Preview blocked — Allow popups and try again.');
            }
        } catch (err) {
            alert(err.message || 'Could not open full preview.');
        }
    });

    // Publish Changes
    els.saveButton.addEventListener('click', async () => {
        els.saveButton.disabled = true;
        const origText = els.saveButton.textContent;
        els.saveButton.textContent = 'Publishing...';

        try {
            const res = await fetch(CONFIG.publishUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': CONFIG.csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    global: state.global,
                    page_data: state.page,
                }),
            });
            const data = await res.json();
            if (!res.ok || !data.ok) {
                throw new Error(data.message || 'Publish failed');
            }
            setDirty(false);
            showToast('Changes published to live site!');
        } catch (err) {
            alert(err.message || 'Failed to publish changes.');
        } finally {
            els.saveButton.disabled = false;
            els.saveButton.textContent = origText;
        }
    });

    // Reset current page
    els.resetPageBtn.addEventListener('click', async () => {
        if (!confirm('Reset this page back to its original default content and photos?')) return;
        const resetGlobal = confirm('Also reset site-wide Header & Footer to defaults? Click Cancel to reset only this page.');

        try {
            const res = await fetch(CONFIG.resetUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': CONFIG.csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ reset_global: resetGlobal }),
            });
            const data = await res.json();
            if (!res.ok || !data.ok) throw new Error('Reset failed');
            state.dirty = false;
            window.location.reload();
        } catch (err) {
            alert(err.message || 'Could not reset page.');
        }
    });
})();
</script>
@endpush
