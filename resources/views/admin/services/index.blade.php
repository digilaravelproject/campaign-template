@extends('layouts.admin')

@section('header-actions')
    <div class="flex items-center gap-2.5">
        <a href="{{ route('services') }}" target="_blank"
           class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full border border-gold/40 bg-gold-soft/70 text-xs font-semibold text-ink hover:bg-gold-soft transition-colors">
            View Live /our-services &nearr;
        </a>
        <button type="button" onclick="openServiceModal()"
                class="px-4 py-2 rounded-full bg-plum text-white text-xs font-semibold hover:bg-plum/90 transition-colors cursor-pointer">
            + Add Service
        </button>
    </div>
@endsection

@section('content')
    <div class="space-y-6">
        {{-- Page Header, Intro, Closing & Design Settings --}}
        <div class="bg-surface border border-border-subtle rounded-2xl shadow-[0_4px_20px_-6px_rgba(120,5,31,0.06)] overflow-hidden">
            <button type="button"
                    onclick="document.getElementById('pageSettingsBody').classList.toggle('hidden'); this.querySelector('.chevron-icon').classList.toggle('rotate-180');"
                    class="w-full px-6 py-4 flex items-center justify-between gap-4 text-left hover:bg-canvas/40 transition-colors cursor-pointer">
                <div>
                    <h2 class="text-base font-semibold text-ink">Page Content &amp; Appearance</h2>
                    <p class="text-xs text-ink-muted mt-0.5">Manage the page title, intro, closing note, disclaimer, background color, visibility, and SEO metadata for <code>/our-services</code>.</p>
                </div>
                <div class="flex items-center gap-3 shrink-0">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $page->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200/70' : 'bg-canvas text-ink-muted border border-border-subtle' }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $page->is_active ? 'bg-emerald-500' : 'bg-ink-muted/50' }}"></span>
                        {{ $page->is_active ? 'Published' : 'Hidden' }}
                    </span>
                    <svg class="chevron-icon w-4 h-4 text-ink-muted transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                    </svg>
                </div>
            </button>

            <form id="pageSettingsBody" action="{{ route('admin.services.page.update') }}" method="POST"
                  class="hidden border-t border-border-subtle p-6 space-y-5 bg-white/50">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label for="page_title" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Page Title</label>
                        <input id="page_title" type="text" name="title" value="{{ old('title', $page->title ?? 'Our Services') }}" required
                               class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                    </div>
                    <div>
                        <label for="brand_name" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Header Brand Label</label>
                        <input id="brand_name" type="text" name="brand_name" value="{{ old('brand_name', $pageSections['brand_name'] ?? 'KSHETRAM REALTY') }}"
                               class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                    </div>
                    <div>
                        <label for="subtitle" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Header Subtitle</label>
                        <input id="subtitle" type="text" name="subtitle" value="{{ old('subtitle', $pageSections['subtitle'] ?? 'PROCESS & GUIDANCE') }}"
                               class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                    <div class="md:col-span-2">
                        <label for="tagline" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Header Tagline</label>
                        <input id="tagline" type="text" name="tagline" value="{{ old('tagline', $pageSections['tagline'] ?? '') }}"
                               class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                    </div>
                    <div>
                        <label for="background_color" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Section Background Color</label>
                        <div class="flex items-center gap-2">
                            <input id="background_color_picker" type="color" value="{{ old('background_color', $pageSections['background_color'] ?? '#a86e33') }}"
                                   oninput="document.getElementById('background_color').value = this.value"
                                   class="h-10 w-12 rounded-lg border border-[#DEC8C3] cursor-pointer bg-white p-0.5">
                            <input id="background_color" type="text" name="background_color"
                                   value="{{ old('background_color', $pageSections['background_color'] ?? '#a86e33') }}"
                                   oninput="if(/^#[0-9A-Fa-f]{6}$/.test(this.value)) document.getElementById('background_color_picker').value = this.value"
                                   class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3 py-2 text-sm text-ink focus:border-plum focus:outline-none font-mono">
                        </div>
                    </div>
                </div>

                <div>
                    <label for="intro" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Introduction Paragraph</label>
                    <textarea id="intro" name="intro" rows="3"
                              class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">{{ old('intro', $pageSections['intro'] ?? $page->content) }}</textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="closing_heading" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Closing Section Heading</label>
                        <input id="closing_heading" type="text" name="closing_heading" value="{{ old('closing_heading', $pageSections['closing_heading'] ?? '') }}"
                               class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                    </div>
                    <div>
                        <label for="closing_tagline" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Closing Tagline</label>
                        <input id="closing_tagline" type="text" name="closing_tagline" value="{{ old('closing_tagline', $pageSections['closing_tagline'] ?? '') }}"
                               class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                    </div>
                </div>

                <div>
                    <label for="closing_text" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Closing Paragraph</label>
                    <textarea id="closing_text" name="closing_text" rows="2"
                              class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">{{ old('closing_text', $pageSections['closing_text'] ?? '') }}</textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label for="note_heading" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Important Note Heading</label>
                        <input id="note_heading" type="text" name="note_heading" value="{{ old('note_heading', $pageSections['note_heading'] ?? 'IMPORTANT NOTE') }}"
                               class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                    </div>
                    <div class="md:col-span-2">
                        <label for="note_text" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Important Note Disclaimer</label>
                        <textarea id="note_text" name="note_text" rows="3"
                                  class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">{{ old('note_text', $pageSections['note_text'] ?? '') }}</textarea>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="meta_title" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">SEO Meta Title</label>
                        <input id="meta_title" type="text" name="meta_title" value="{{ old('meta_title', $page->meta_title ?? '') }}"
                               class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                    </div>
                    <div>
                        <label for="meta_description" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">SEO Meta Description</label>
                        <input id="meta_description" type="text" name="meta_description" value="{{ old('meta_description', $page->meta_description ?? '') }}"
                               class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-border-subtle">
                    <label class="inline-flex items-center gap-2 text-sm text-ink cursor-pointer">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" @checked($page->is_active) class="rounded border-border-subtle text-plum">
                        <span>Publish <code>/our-services</code> page on storefront</span>
                    </label>
                    <button type="submit" class="px-5 py-2.5 rounded-full bg-plum text-white text-xs font-semibold hover:bg-plum/90 transition-colors cursor-pointer">
                        Save Page Settings
                    </button>
                </div>
            </form>
        </div>

        {{-- Services List --}}
        <div class="bg-surface border border-border-subtle rounded-2xl shadow-[0_4px_20px_-6px_rgba(120,5,31,0.06)] p-6 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-border-subtle pb-3">
                <div>
                    <h2 class="text-lg font-semibold text-ink">Service Sections</h2>
                    <p class="text-xs text-ink-muted mt-0.5">Sections alternate left/right on desktop (Screenshot 8 layout) and stack image-then-description on mobile.</p>
                </div>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-gold-soft text-ink border border-gold/30 shrink-0 tabular-nums">
                    {{ $services->count() }} service(s)
                </span>
            </div>

            <div class="divide-y divide-border-subtle">
                @forelse ($services as $idx => $service)
                    @php
                        $layoutHint = $idx % 2 === 0 ? 'Image Left · Text Right' : 'Text Left · Image Right';
                    @endphp
                    <div class="py-4 flex flex-wrap items-center justify-between gap-4">
                        <div class="flex items-center gap-4 min-w-0 flex-1">
                            @if ($service->imageUrl())
                                <img src="{{ $service->imageUrl() }}" alt="{{ $service->title }}"
                                     class="w-24 h-16 rounded-xl object-cover border border-border-subtle shadow-xs shrink-0">
                            @else
                                <div class="w-24 h-16 rounded-xl bg-plum-soft text-plum border border-plum/15 flex items-center justify-center text-xs font-semibold shrink-0">
                                    No Image
                                </div>
                            @endif

                            <div class="min-w-0">
                                <div class="flex items-center gap-2 flex-wrap">
                                    @if ($service->number_label)
                                        <span class="px-2 py-0.5 rounded-md bg-plum-soft text-plum text-[11px] font-bold tabular-nums">{{ $service->number_label }}</span>
                                    @endif
                                    <p class="font-semibold text-sm text-ink truncate">{{ $service->title }}</p>
                                </div>
                                <p class="text-xs text-ink-muted mt-1 line-clamp-1">
                                    {{ $service->short_description ?: $service->nature_of_business }}
                                </p>
                                <p class="text-[11px] text-ink-muted mt-1">
                                    Order: <span class="font-semibold text-ink tabular-nums">{{ $service->sort_order }}</span> &middot;
                                    Steps: <span class="font-semibold text-ink tabular-nums">{{ count($service->process_steps ?? []) }}</span> &middot;
                                    Desktop: {{ $layoutHint }}
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 shrink-0">
                            <form action="{{ route('admin.services.toggle', $service) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold cursor-pointer transition-colors {{ $service->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200/70 hover:bg-emerald-100' : 'bg-canvas text-ink-muted border border-border-subtle hover:bg-border-subtle/50' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $service->is_active ? 'bg-emerald-500' : 'bg-ink-muted/50' }}"></span>
                                    {{ $service->is_active ? 'Active' : 'Hidden' }}
                                </button>
                            </form>

                            <button type="button"
                                    onclick="openServiceModalById({{ $service->id }})"
                                    class="px-3.5 py-1.5 rounded-full border border-border-subtle bg-white text-xs font-semibold text-ink hover:border-plum hover:text-plum hover:bg-plum-soft/40 transition-colors cursor-pointer">
                                Edit
                            </button>

                            <form action="{{ route('admin.services.destroy', $service) }}" method="POST"
                                  data-title="{{ $service->title }}"
                                  onsubmit="return confirm('Delete service &quot;' + this.dataset.title + '&quot;?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="px-3.5 py-1.5 rounded-full border border-rose-200 bg-white text-xs font-semibold text-rose-700 hover:bg-rose-50 transition-colors cursor-pointer">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="py-12 text-center space-y-2">
                        <p class="text-base font-semibold text-ink">No services added yet</p>
                        <p class="text-xs text-ink-muted">Click <strong>+ Add Service</strong> above or run <code>php artisan db:seed --class=ServicePageSeeder</code> to load the Kshetram Realty PDF content.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Add / Edit Service Modal --}}
    <div id="serviceModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-ink/50 backdrop-blur-xs p-4 overflow-y-auto">
        <div class="bg-surface border border-border-subtle rounded-2xl shadow-xl w-full max-w-3xl my-8 overflow-hidden">
            <div class="px-6 py-4 border-b border-border-subtle flex items-center justify-between bg-plum-soft/30">
                <h3 id="serviceModalTitle" class="text-base font-semibold text-ink">Add New Service</h3>
                <button type="button" onclick="closeServiceModal()" class="p-1.5 rounded-lg text-ink-muted hover:text-ink hover:bg-canvas cursor-pointer" aria-label="Close">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <form id="serviceForm" action="{{ route('admin.services.store') }}" method="POST" enctype="multipart/form-data"
                  class="p-6 space-y-5 max-h-[78vh] overflow-y-auto">
                @csrf
                <input type="hidden" id="serviceFormMethod" name="_method" value="POST" disabled>

                <div class="grid grid-cols-1 sm:grid-cols-12 gap-4">
                    <div class="sm:col-span-2">
                        <label for="svc_number" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">No.</label>
                        <input id="svc_number" type="text" name="number_label" placeholder="01"
                               class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3 py-2 text-sm text-ink focus:border-plum focus:outline-none">
                    </div>
                    <div class="sm:col-span-7">
                        <label for="svc_title" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Service Title *</label>
                        <input id="svc_title" type="text" name="title" required placeholder="e.g. Agricultural Land"
                               class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3 py-2 text-sm text-ink focus:border-plum focus:outline-none">
                    </div>
                    <div class="sm:col-span-3">
                        <label for="svc_order" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Sort Order</label>
                        <input id="svc_order" type="number" name="sort_order" min="0" value="0"
                               class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3 py-2 text-sm text-ink focus:border-plum focus:outline-none">
                    </div>
                </div>

                <div>
                    <label for="svc_short_desc" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Short Description (Shown on Alternating Showcase)</label>
                    <textarea id="svc_short_desc" name="short_description" rows="2"
                              placeholder="Short italic tagline shown right below the title..."
                              class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2 text-sm text-ink focus:border-plum focus:outline-none"></textarea>
                </div>

                <div>
                    <label for="svc_nature" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Nature of Business (Full PDF Text)</label>
                    <textarea id="svc_nature" name="nature_of_business" rows="3"
                              placeholder="Full Nature of Business description from PDF..."
                              class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2 text-sm text-ink focus:border-plum focus:outline-none"></textarea>
                </div>

                {{-- Image Upload --}}
                <div class="grid grid-cols-1 sm:grid-cols-12 gap-4 items-center p-4 rounded-xl border border-border-subtle bg-canvas/40">
                    <div class="sm:col-span-4">
                        <img id="svc_image_preview" src="" alt="Preview" class="hidden w-full h-24 rounded-xl object-cover border border-border-subtle">
                        <div id="svc_image_placeholder" class="w-full h-24 rounded-xl bg-white border border-dashed border-[#DEC8C3] flex items-center justify-center text-xs text-ink-muted">
                            No Image Selected
                        </div>
                    </div>
                    <div class="sm:col-span-8 space-y-2">
                        <label for="svc_image_file" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted">Service Photo (JPG, PNG, WEBP · Max 5MB)</label>
                        <input id="svc_image_file" type="file" name="image_file" accept="image/jpeg,image/png,image/webp"
                               onchange="previewServiceImage(this)"
                               class="w-full text-xs text-ink file:mr-3 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-plum-soft file:text-plum hover:file:bg-plum/15 cursor-pointer">
                        <label id="svc_remove_image_wrap" class="hidden inline-flex items-center gap-2 text-xs text-rose-700 cursor-pointer">
                            <input type="checkbox" id="svc_remove_image" name="remove_image" value="1" class="rounded border-rose-300 text-rose-600">
                            Remove current image
                        </label>
                    </div>
                </div>

                {{-- Process & Guidance Steps --}}
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <div>
                            <h4 class="text-xs font-semibold uppercase tracking-wider text-ink">Process &amp; Guidance Steps</h4>
                            <p class="text-[11px] text-ink-muted">Add, edit, or remove the numbered guidance steps for this service.</p>
                        </div>
                        <button type="button" onclick="addStepRow()"
                                class="px-3 py-1 rounded-full border border-plum/30 bg-plum-soft/60 text-xs font-semibold text-plum hover:bg-plum-soft cursor-pointer">
                            + Add Step
                        </button>
                    </div>
                    <div id="stepsContainer" class="space-y-2.5"></div>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3 pt-4 border-t border-border-subtle">
                    <label class="inline-flex items-center gap-2 text-sm text-ink cursor-pointer">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" id="svc_active" name="is_active" value="1" checked class="rounded border-border-subtle text-plum">
                        <span>Active (Visible on <code>/our-services</code>)</span>
                    </label>

                    <div class="flex items-center gap-2">
                        <button type="button" onclick="closeServiceModal()"
                                class="px-4 py-2 rounded-full border border-border-subtle bg-white text-xs font-semibold text-ink hover:bg-canvas cursor-pointer">
                            Cancel
                        </button>
                        <button type="submit" id="serviceSubmitBtn"
                                class="px-5 py-2 rounded-full bg-plum text-white text-xs font-semibold hover:bg-plum/90 cursor-pointer">
                            Save Service
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @php
        $servicesJsonMap = $services->mapWithKeys(function ($s) {
            return [
                $s->id => [
                    'id' => $s->id,
                    'number_label' => $s->number_label,
                    'title' => $s->title,
                    'short_description' => $s->short_description,
                    'nature_of_business' => $s->nature_of_business,
                    'process_steps' => is_array($s->process_steps) ? $s->process_steps : [],
                    'sort_order' => $s->sort_order,
                    'is_active' => (bool) $s->is_active,
                    'image_url' => $s->imageUrl(),
                ],
            ];
        })->all();
    @endphp
    <script>
        const serviceStoreUrl = @json(route('admin.services.store'));
        const serviceUpdateUrlTemplate = @json(route('admin.services.update', ['service' => '__ID__']));
        const servicesDataMap = @json($servicesJsonMap);

        function openServiceModalById(id) {
            const service = servicesDataMap[id] || null;
            openServiceModal(service, service ? service.image_url : null);
        }

        function addStepRow(title = '', description = '') {
            const container = document.getElementById('stepsContainer');
            const row = document.createElement('div');
            row.className = 'step-row grid grid-cols-1 sm:grid-cols-12 gap-2 items-start p-3 rounded-xl border border-border-subtle bg-white';
            row.innerHTML = `
                <div class="sm:col-span-4">
                    <input type="text" name="step_titles[]" placeholder="Step title"
                           class="step-title-input w-full rounded-lg border border-[#DEC8C3] px-3 py-1.5 text-xs text-ink focus:border-plum focus:outline-none">
                </div>
                <div class="sm:col-span-7">
                    <textarea name="step_descriptions[]" rows="2" placeholder="Step description"
                              class="step-desc-input w-full rounded-lg border border-[#DEC8C3] px-3 py-1.5 text-xs text-ink focus:border-plum focus:outline-none"></textarea>
                </div>
                <div class="sm:col-span-1 flex sm:justify-center">
                    <button type="button" onclick="this.closest('.step-row').remove()" title="Remove step"
                            class="p-1.5 rounded-lg text-rose-600 hover:bg-rose-50 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </button>
                </div>
            `;
            row.querySelector('.step-title-input').value = title;
            row.querySelector('.step-desc-input').value = description;
            container.appendChild(row);
        }

        function previewServiceImage(input) {
            const preview = document.getElementById('svc_image_preview');
            const placeholder = document.getElementById('svc_image_placeholder');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                    placeholder.classList.add('hidden');
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        function openServiceModal(service = null, imageUrl = null) {
            const modal = document.getElementById('serviceModal');
            const form = document.getElementById('serviceForm');
            const methodInput = document.getElementById('serviceFormMethod');
            const modalTitle = document.getElementById('serviceModalTitle');
            const submitBtn = document.getElementById('serviceSubmitBtn');
            const stepsContainer = document.getElementById('stepsContainer');
            const preview = document.getElementById('svc_image_preview');
            const placeholder = document.getElementById('svc_image_placeholder');
            const removeWrap = document.getElementById('svc_remove_image_wrap');
            const removeCheck = document.getElementById('svc_remove_image');

            document.getElementById('svc_image_file').value = '';
            removeCheck.checked = false;
            stepsContainer.innerHTML = '';

            if (service) {
                modalTitle.textContent = 'Edit Service: ' + service.title;
                submitBtn.textContent = 'Update Service';
                form.action = serviceUpdateUrlTemplate.replace('__ID__', service.id);
                methodInput.value = 'PUT';
                methodInput.disabled = false;

                document.getElementById('svc_number').value = service.number_label || '';
                document.getElementById('svc_title').value = service.title || '';
                document.getElementById('svc_order').value = service.sort_order ?? 0;
                document.getElementById('svc_short_desc').value = service.short_description || '';
                document.getElementById('svc_nature').value = service.nature_of_business || '';
                document.getElementById('svc_active').checked = Boolean(service.is_active);

                if (imageUrl) {
                    preview.src = imageUrl;
                    preview.classList.remove('hidden');
                    placeholder.classList.add('hidden');
                    removeWrap.classList.remove('hidden');
                } else {
                    preview.src = '';
                    preview.classList.add('hidden');
                    placeholder.classList.remove('hidden');
                    removeWrap.classList.add('hidden');
                }

                const steps = Array.isArray(service.process_steps) ? service.process_steps : [];
                if (steps.length) {
                    steps.forEach(s => addStepRow(s.title || '', s.description || ''));
                } else {
                    addStepRow();
                }
            } else {
                modalTitle.textContent = 'Add New Service';
                submitBtn.textContent = 'Add Service';
                form.action = serviceStoreUrl;
                methodInput.disabled = true;

                document.getElementById('svc_number').value = '';
                document.getElementById('svc_title').value = '';
                document.getElementById('svc_order').value = {{ $services->count() + 1 }};
                document.getElementById('svc_short_desc').value = '';
                document.getElementById('svc_nature').value = '';
                document.getElementById('svc_active').checked = true;

                preview.src = '';
                preview.classList.add('hidden');
                placeholder.classList.remove('hidden');
                removeWrap.classList.add('hidden');

                addStepRow();
            }

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeServiceModal() {
            const modal = document.getElementById('serviceModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        document.getElementById('serviceModal').addEventListener('click', function (e) {
            if (e.target === this) {
                closeServiceModal();
            }
        });
    </script>
@endsection
