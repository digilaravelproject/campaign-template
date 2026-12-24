@extends('layouts.admin')

@section('header-actions')
    <div class="flex items-center gap-2">
        <a href="{{ route('admin.products.bulk_import') }}"
           class="inline-flex items-center gap-1.5 rounded-xl border border-border-subtle bg-surface hover:border-plum/40 hover:bg-plum-soft/40 hover:text-plum text-ink text-xs font-semibold px-3.5 py-2 transition-colors">
            Bulk Import
        </a>
        <a href="{{ route('admin.products.bulk_export') }}"
           class="inline-flex items-center gap-1.5 rounded-xl border border-border-subtle bg-surface hover:border-plum/40 hover:bg-plum-soft/40 hover:text-plum text-ink text-xs font-semibold px-3.5 py-2 transition-colors">
            Bulk Export
        </a>
        <a href="{{ route('admin.products.create') }}"
           class="inline-flex items-center gap-1.5 rounded-xl bg-plum hover:bg-plum-dark text-white text-xs font-semibold px-4 py-2 transition-colors shadow-xs">
            + Add Product
        </a>
    </div>
@endsection

@section('content')
    <div class="bg-surface border border-border-subtle rounded-2xl overflow-hidden shadow-[0_4px_20px_-6px_rgba(120,5,31,0.06)]">
        <div class="px-6 py-4 border-b border-border-subtle flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <form method="GET" class="flex flex-wrap items-center gap-2.5">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name or SKU..."
                       class="w-56 rounded-xl border border-border-subtle bg-white px-3.5 py-2 text-xs text-ink placeholder:text-ink-muted focus:border-plum focus:outline-none">
                <select name="type" class="rounded-xl border border-border-subtle bg-white px-3 py-2 text-xs text-ink">
                    <option value="">All Types</option>
                    <option value="simple" @selected(request('type') === 'simple')>Simple</option>
                    <option value="variable" @selected(request('type') === 'variable')>Variable (Variants)</option>
                </select>
                <select name="status" class="rounded-xl border border-border-subtle bg-white px-3 py-2 text-xs text-ink">
                    <option value="">All Status</option>
                    <option value="published" @selected(request('status') === 'published')>Published</option>
                    <option value="draft" @selected(request('status') === 'draft')>Draft</option>
                </select>
                <button type="submit" class="px-4 py-2 rounded-xl bg-plum hover:bg-plum-dark text-white text-xs font-semibold transition-colors cursor-pointer">
                    Filter
                </button>
                @if (request()->hasAny(['search', 'type', 'status']))
                    <a href="{{ route('admin.products.index') }}" class="text-xs font-medium text-ink-muted hover:text-plum px-2 transition-colors">Reset</a>
                @endif
            </form>
            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-gold-soft text-amber-900 border border-gold/30 tabular-nums self-start lg:self-auto">
                Showing {{ $products->total() }} products
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-canvas/70 text-[11px] uppercase tracking-wider text-ink-muted border-b border-border-subtle">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Product</th>
                        <th class="px-5 py-3 font-semibold">Type</th>
                        <th class="px-5 py-3 font-semibold">Price</th>
                        <th class="px-5 py-3 font-semibold">Stock</th>
                        <th class="px-5 py-3 font-semibold">Status</th>
                        <th class="px-5 py-3 font-semibold text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border-subtle">
                    @forelse ($products as $product)
                        <tr class="hover:bg-canvas/50 transition-colors">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-12 rounded-lg bg-canvas border border-border-subtle overflow-hidden shrink-0">
                                        @if ($product->mainImage())
                                            <img src="{{ $product->mainImage() }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-medium text-ink truncate max-w-xs">{{ $product->name }}</p>
                                        <p class="text-[11px] text-ink-muted">
                                            {{ $product->brand->name ?? 'The Secret Boutique' }}
                                            @if ($product->sku)
                                                &middot; <span class="font-mono">{{ $product->sku }}</span>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3.5 text-xs">
                                @if ($product->product_type === 'variable')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-plum-soft text-plum border border-plum/15">
                                        Variable ({{ $product->productVariants->count() }})
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-canvas text-ink-muted border border-border-subtle">
                                        Simple
                                    </span>
                                @endif
                                @if ($product->is_lgbtq)
                                    <span class="ml-1 inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-gold-soft text-amber-900 border border-gold/30">Pride</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 font-medium tabular-nums">
                                &#8377;{{ number_format((float) ($product->sale_price ?? $product->regular_price ?? 0), 2) }}
                            </td>
                            <td class="px-5 py-3.5 tabular-nums text-xs">
                                {{ $product->in_stock ?? 0 }}
                            </td>
                            <td class="px-5 py-3.5">
                                <form action="{{ route('admin.products.toggle_publish', $product->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" title="Click to toggle publish status" class="cursor-pointer">
                                        @if ($product->is_published)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200 hover:bg-emerald-100 transition-colors">Published</span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-canvas text-ink-muted border border-border-subtle hover:bg-border-subtle/40 transition-colors">Draft</span>
                                        @endif
                                    </button>
                                </form>
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    @if (($listMode ?? null) === 'trashed')
                                        <form action="{{ route('admin.products.restore', $product->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" title="Restore Product" aria-label="Restore Product"
                                                    class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-emerald-200 bg-emerald-50 text-emerald-700 hover:bg-emerald-600 hover:text-white cursor-pointer transition-colors">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.products.force_delete', $product->id) }}" method="POST" class="inline" onsubmit="return confirm('Permanently delete this product? This cannot be undone.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Delete Forever" aria-label="Delete Forever"
                                                    class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-rose-200 bg-rose-50 text-rose-700 hover:bg-rose-600 hover:text-white cursor-pointer transition-colors">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    @else
                                        <a href="{{ route('admin.products.edit', $product->id) }}"
                                           title="Edit Product" aria-label="Edit Product"
                                           class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-border-subtle bg-canvas text-plum hover:bg-plum-soft transition-colors">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </a>
                                        <form action="{{ route('admin.products.duplicate', $product->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" title="Duplicate Product" aria-label="Duplicate Product"
                                                    class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-border-subtle bg-canvas text-ink-muted hover:text-ink cursor-pointer transition-colors">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="inline" onsubmit="return confirm('Move this product to trash?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Move to Trash" aria-label="Move to Trash"
                                                    class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-rose-200 bg-rose-50 text-rose-700 hover:bg-rose-600 hover:text-white cursor-pointer transition-colors">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-14 text-center">
                                <div class="max-w-xs mx-auto space-y-1.5">
                                    <p class="font-serif text-base font-semibold text-ink">No Products Found</p>
                                    <p class="text-xs text-ink-muted">Add your first boutique piece or adjust your filters to view products.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($products->hasPages())
            <div class="px-5 py-4 border-t border-border-subtle">
                {{ $products->links() }}
            </div>
        @endif
    </div>
@endsection
