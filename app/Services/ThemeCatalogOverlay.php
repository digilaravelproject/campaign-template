<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Theme;
use App\Models\Category;
use Illuminate\Support\Str;

class ThemeCatalogOverlay
{
    public function collections(string $theme, array $source): array
    {
        if (! \Illuminate\Support\Facades\Schema::hasColumn('categories', 'theme_slug')
            || ! Theme::query()->where('slug', $theme)->whereNotNull('catalog_imported_at')->exists()) {
            return $source;
        }

        $categories = Category::withoutGlobalScope('theme')->where('theme_slug', $theme)
            ->with(['products' => fn ($query) => $query->withoutGlobalScope('theme')->where('products.is_published', true)])
            ->get();
        $isList = array_is_list($source);
        $prototype = reset($source) ?: [];

        foreach ($categories as $category) {
            $replacement = [
                'slug' => $category->slug,
                'title' => $category->name,
                'name' => $category->name,
                'label' => $category->name,
                'product_slugs' => $category->products->pluck('slug')->values()->all(),
            ];
            if ($category->description) {
                $replacement['description'] = $category->description;
            }
            if ($category->image) {
                $replacement['image'] = $category->image;
            }

            if ($isList) {
                $index = collect($source)->search(fn ($item) => is_array($item) && ($item['slug'] ?? null) === $category->slug);
                if ($index === false) {
                    $source[] = array_replace($prototype, $replacement);
                } else {
                    $source[$index] = array_replace($source[$index], $replacement);
                }
            } else {
                $source[$category->slug] = array_replace($prototype, $source[$category->slug] ?? [], $replacement);
            }
        }

        return $source;
    }

    public function products(string $theme, array $source): array
    {
        if (! \Illuminate\Support\Facades\Schema::hasColumn('products', 'theme_slug')) {
            return $source;
        }

        $isImported = Theme::query()->where('slug', $theme)->whereNotNull('catalog_imported_at')->exists();
        if (! $isImported) {
            return $source;
        }

        $records = Product::withoutGlobalScope('theme')
            ->where('theme_slug', $theme)
            ->with(['brand', 'categories', 'attributeValues.attribute', 'images'])
            ->get();

        if ($records->isEmpty()) {
            return $source;
        }

        $output = [];
        $prototype = reset($source) ?: [];
        foreach ($records as $record) {
            if (! $record->is_published) {
                continue;
            }

            $original = $source[$record->slug] ?? [];
            $colors = $record->attributeValues->filter(fn ($v) => $v->attribute?->name === 'Color')
                ->map(fn ($v) => [
                    'name' => $v->name,
                    'hex' => Str::startsWith($v->value, '#') ? $v->value : '#cccccc',
                    'swatch' => $v->value,
                    'image_index' => 0,
                    'available' => true,
                    'image' => $original['images'][0] ?? $prototype['images'][0] ?? '',
                ])
                ->values()->all();
            $sizes = $record->attributeValues->filter(fn ($v) => $v->attribute?->name === 'Size')->pluck('name')->values()->all();
            $images = collect([$record->main_image])->merge($record->images->pluck('path'))->filter()->unique()
                ->map(fn ($path) => $this->relativeImage($theme, (string) $path))->values()->all();
            $categorySlugs = $record->categories->pluck('slug')->values()->all();
            $price = (float) ($record->sale_price ?? $record->regular_price);
            $compare = $record->sale_price !== null ? (float) $record->regular_price : null;

            $output[$record->slug] = array_replace($prototype, $original, [
                'id' => $record->id,
                'slug' => $record->slug,
                'title' => $record->name,
                'name' => $record->name,
                'vendor' => $record->brand?->name ?? ($original['vendor'] ?? ''),
                'type' => $record->categories->first()?->name ?? ($original['type'] ?? 'Products'),
                'price' => $price,
                'compare_at_price' => $compare,
                'discount_pct' => $compare && $compare > 0 ? (int) round((($compare - $price) / $compare) * 100) : 0,
                'in_stock' => ! $record->track_inventory || $record->in_stock > 0,
                'stock_count' => $record->in_stock,
                'short_desc' => $record->summary ?? $original['short_desc'] ?? '',
                'description_html' => $record->description ?? $original['description_html'] ?? '',
                'body_html' => $record->description ?? $original['body_html'] ?? '',
                'images' => $images !== [] ? $images : ($original['images'] ?? $prototype['images'] ?? []),
                'hover_image' => $images[1] ?? $images[0] ?? ($original['hover_image'] ?? $prototype['hover_image'] ?? ''),
                'collections' => $categorySlugs !== [] ? array_values(array_unique(array_merge(['all'], $categorySlugs))) : ($original['collections'] ?? ['all']),
                'colors' => $colors !== [] ? $colors : ($original['colors'] ?? []),
                'sizes' => $sizes !== [] ? $sizes : ($original['sizes'] ?? []),
                'has_size_option' => $sizes !== [] || ($original['has_size_option'] ?? false),
                'is_new' => $record->is_featured,
            ]);
        }

        return $output;
    }

    protected function relativeImage(string $theme, string $path): string
    {
        $path = ltrim($path, '/');
        $prefix = match ($theme) {
            'veena-new' => 'veena-new-assets/images/',
            'hyper' => 'hyper-assets/',
            'minimal' => 'assets/minimal/images/',
            'precious' => 'precious-assets/',
        };

        return Str::startsWith($path, $prefix) ? Str::after($path, $prefix) : '/'.$path;
    }
}
