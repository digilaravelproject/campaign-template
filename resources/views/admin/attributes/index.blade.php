@extends('layouts.admin')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-surface border border-border-subtle rounded-2xl overflow-hidden shadow-[0_4px_20px_-6px_rgba(120,5,31,0.06)]">
            <div class="px-6 py-4 border-b border-border-subtle flex items-center justify-between gap-4">
                <div>
                    <h2 class="font-serif text-lg font-semibold text-ink">Product Attributes</h2>
                    <p class="text-xs text-ink-muted mt-0.5">Click "Manage Values" on any attribute to add or edit its options.</p>
                </div>
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-gold-soft text-amber-900 border border-gold/30 tabular-nums">{{ $attributes->count() }} total</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-canvas/70 border-b border-border-subtle">
                        <tr>
                            <th class="px-6 py-3 text-[11px] font-semibold uppercase tracking-wider text-ink-muted">Attribute Name</th>
                            <th class="px-6 py-3 text-[11px] font-semibold uppercase tracking-wider text-ink-muted">Type</th>
                            <th class="px-6 py-3 text-[11px] font-semibold uppercase tracking-wider text-ink-muted">Elements</th>
                            <th class="px-6 py-3 text-[11px] font-semibold uppercase tracking-wider text-ink-muted text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-subtle">
                        @forelse ($attributes as $attribute)
                            <tr class="hover:bg-canvas/60 transition-colors">
                                <td class="px-6 py-4 font-semibold text-ink">
                                    <a href="{{ route('admin.attributes.values', $attribute->id) }}" class="hover:text-plum transition-colors">
                                        {{ $attribute->name }}
                                    </a>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold uppercase tracking-wide bg-plum-soft text-plum border border-plum/15">
                                        {{ $attribute->type }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-ink-muted font-medium">
                                    {{ $attribute->attribute_values_count }} value(s)
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        <a href="{{ route('admin.attributes.values', $attribute->id) }}"
                                           title="Manage Values" aria-label="Manage Values"
                                           class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-plum text-white hover:bg-plum-dark transition-colors">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                                        </a>
                                        <button type="button"
                                                title="Edit Attribute" aria-label="Edit Attribute"
                                                onclick="openEditAttr({{ $attribute->id }}, @js($attribute->name), @js($attribute->type))"
                                                class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-border-subtle bg-canvas text-ink hover:border-plum hover:text-plum cursor-pointer transition-colors">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </button>
                                        <form action="{{ route('admin.attributes.destroy', $attribute->id) }}" method="POST" class="inline"
                                              onsubmit="return confirm('Delete attribute {{ $attribute->name }} and all its values?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Delete Attribute" aria-label="Delete Attribute"
                                                    class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-rose-200 bg-rose-50 text-rose-700 hover:bg-rose-600 hover:text-white cursor-pointer transition-colors">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-14 text-center">
                                    <div class="max-w-xs mx-auto space-y-1.5">
                                        <p class="font-serif text-base font-semibold text-ink">No Attributes Yet</p>
                                        <p class="text-xs text-ink-muted">No attributes configured yet. Create your first attribute on the right.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Create Attribute Sidebar --}}
        <div class="bg-surface border border-border-subtle rounded-2xl p-6 h-fit space-y-4 shadow-[0_4px_20px_-6px_rgba(120,5,31,0.06)]">
            <div>
                <h2 class="font-serif text-lg font-semibold text-ink">Create New Attribute</h2>
                <p class="text-xs text-ink-muted mt-0.5">Add Size, Color, Cup Size, or Fabric once — reuse across all products.</p>
            </div>

            <form action="{{ route('admin.attributes.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Attribute Name</label>
                    <input type="text" name="name" placeholder="e.g. Size, Color" required
                           class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Display Type</label>
                    <select name="type" class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                        <option value="text">Text Buttons (e.g. S, M, L, XL)</option>
                        <option value="color">Color Swatches</option>
                        <option value="image">Image Swatches</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Quick Values (optional)</label>
                    <input type="text" name="values" placeholder="e.g. XS, S, M, L, XL"
                           class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                    <p class="text-xs text-ink-muted mt-1">Comma-separated, or add/edit individually in Manage Values.</p>
                </div>

                <button type="submit" class="w-full rounded-xl bg-plum hover:bg-plum-dark text-white text-sm font-semibold py-2.5 transition-colors cursor-pointer shadow-xs">
                    Create Attribute
                </button>
            </form>
        </div>
    </div>

    {{-- Edit Attribute Modal --}}
    <div id="edit-attr-modal" class="hidden fixed inset-0 z-50 bg-ink/40 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-surface border border-border-subtle rounded-2xl w-full max-w-md p-6 space-y-4 shadow-[0_12px_40px_-10px_rgba(35,24,28,0.25)]">
            <div class="flex items-center justify-between border-b border-border-subtle pb-3">
                <h3 class="font-serif text-lg font-semibold text-ink">Edit Attribute</h3>
                <button type="button" onclick="document.getElementById('edit-attr-modal').classList.add('hidden')" class="text-ink-muted hover:text-ink text-lg cursor-pointer">&times;</button>
            </div>
            <form id="edit-attr-form" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Name</label>
                    <input id="edit-attr-name" type="text" name="name" required class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Type</label>
                    <select id="edit-attr-type" name="type" class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                        <option value="text">Text</option>
                        <option value="color">Color Swatch</option>
                        <option value="image">Image Swatch</option>
                    </select>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="document.getElementById('edit-attr-modal').classList.add('hidden')" class="px-4 py-2 rounded-xl border border-border-subtle text-xs font-semibold text-ink-muted hover:bg-canvas cursor-pointer">Cancel</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-plum hover:bg-plum-dark text-white text-xs font-semibold cursor-pointer">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEditAttr(id, name, type) {
            document.getElementById('edit-attr-form').action = '/admin/attributes/' + id;
            document.getElementById('edit-attr-name').value = name;
            document.getElementById('edit-attr-type').value = type;
            document.getElementById('edit-attr-modal').classList.remove('hidden');
        }
    </script>
@endsection
