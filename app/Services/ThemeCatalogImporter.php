<?php

namespace App\Services;

use App\Models\Attribute;
use App\Models\AttributeValue;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Theme;
use App\Support\HyperCatalog;
use App\Support\MinimalCatalog;
use App\Support\PreciousCatalog;
use App\Support\ThemeContext;
use App\Support\ThemeRegistry;
use App\Support\VeenaNewCatalog;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ThemeCatalogImporter
{
    public function importOnce(string $themeSlug): array
    {
        abort_unless(ThemeRegistry::exists($themeSlug), 404);

        $meta = ThemeRegistry::get($themeSlug);
        $theme = Theme::query()->updateOrCreate(
            ['slug' => $themeSlug],
            Arr::only($meta, ['name', 'category', 'version', 'description'])
        );

        if ($theme->catalog_imported_at) {
            return ['products' => 0, 'categories' => 0, 'brands' => 0, 'attributes' => 0];
        }

        app(ThemeContext::class)->activate($themeSlug);

        return DB::transaction(function () use ($theme, $themeSlug): array {
            $products = $this->catalogProducts($themeSlug);
            $counts = ['products' => 0, 'categories' => 0, 'brands' => 0, 'attributes' => 0];

            foreach ($products as $key => $source) {
                if (! is_array($source)) {
                    continue;
                }

                $slug = Str::slug((string) ($source['slug'] ?? $key));
                $name = trim((string) ($source['title'] ?? $source['name'] ?? $slug));
                if ($slug === '' || $name === '') {
                    continue;
                }

                $brand = $this->brand($themeSlug, (string) ($source['vendor'] ?? $source['brand'] ?? $this->defaultBrand($themeSlug)), $counts);
                $categoryNames = $this->categoryNames($source);
                $categoryIds = [];
                foreach ($categoryNames as $categoryName) {
                    $categoryIds[] = $this->category($themeSlug, $categoryName, $counts)->id;
                }

                $price = (float) ($source['price'] ?? $source['regular_price'] ?? 0);
                $compare = (float) ($source['compare_at_price'] ?? 0);
                $regularPrice = $compare > $price ? $compare : $price;
                $salePrice = $compare > $price ? $price : null;
                $images = $source['images'] ?? [];
                $mainImage = is_array($images) ? ($images[0] ?? null) : null;

                $product = Product::query()->updateOrCreate(
                    ['theme_slug' => $themeSlug, 'slug' => $slug],
                    [
                        'brand_id' => $brand?->id,
                        'name' => $name,
                        'sku' => $source['sku'] ?? strtoupper(Str::slug($themeSlug.'-'.$slug)),
                        'product_type' => 'simple',
                        'regular_price' => $regularPrice,
                        'sale_price' => $salePrice,
                        'track_inventory' => true,
                        'in_stock' => (int) ($source['stock_count'] ?? (($source['in_stock'] ?? true) ? 10 : 0)),
                        'summary' => $source['short_desc'] ?? $source['summary'] ?? null,
                        'description' => $source['description_html'] ?? $source['body_html'] ?? $source['description'] ?? null,
                        'main_image' => $this->imagePath($themeSlug, is_string($mainImage) ? $mainImage : null),
                        'is_published' => true,
                        'show_in_products_page' => true,
                        'is_featured' => (bool) ($source['is_featured'] ?? $source['is_new'] ?? false),
                    ]
                );
                $product->categories()->sync($categoryIds);
                $product->attributeValues()->sync($this->attributeValueIds($themeSlug, $source, $counts));
                $counts['products']++;
            }

            $theme->update(['catalog_imported_at' => now()]);

            return $counts;
        });
    }

    protected function catalogProducts(string $theme): array
    {
        return match ($theme) {
            'veena-new' => VeenaNewCatalog::products(),
            'hyper' => HyperCatalog::products(),
            'minimal' => MinimalCatalog::products(),
            'precious' => PreciousCatalog::products(),
        };
    }

    protected function categoryNames(array $source): array
    {
        $names = [];
        foreach ((array) ($source['collections'] ?? []) as $category) {
            if (is_string($category) && $category !== 'all') {
                $names[] = Str::headline($category);
            }
        }
        if (! empty($source['type'])) {
            $names[] = (string) $source['type'];
        }

        return array_values(array_unique(array_filter($names)));
    }

    protected function brand(string $theme, string $name, array &$counts): ?Brand
    {
        $name = trim($name);
        if ($name === '') {
            return null;
        }
        $slug = Str::slug($name);
        $brand = Brand::query()->firstOrCreate(
            ['theme_slug' => $theme, 'slug' => $slug],
            ['name' => $name, 'is_active' => true]
        );
        if ($brand->wasRecentlyCreated) {
            $counts['brands']++;
        }

        return $brand;
    }

    protected function category(string $theme, string $name, array &$counts): Category
    {
        $category = Category::query()->firstOrCreate(
            ['theme_slug' => $theme, 'slug' => Str::slug($name)],
            ['name' => $name, 'is_active' => true]
        );
        if ($category->wasRecentlyCreated) {
            $counts['categories']++;
        }

        return $category;
    }

    protected function attributeValueIds(string $theme, array $source, array &$counts): array
    {
        $ids = [];
        foreach (['colors' => ['Color', 'color'], 'sizes' => ['Size', 'text'], 'materials' => ['Material', 'text']] as $key => [$name, $type]) {
            $values = (array) ($source[$key] ?? []);
            if ($values === []) {
                continue;
            }
            $attribute = Attribute::query()->firstOrCreate(
                ['theme_slug' => $theme, 'name' => $name],
                ['type' => $type]
            );
            if ($attribute->wasRecentlyCreated) {
                $counts['attributes']++;
            }
            foreach ($values as $value) {
                $valueName = is_array($value) ? (string) ($value['name'] ?? $value['title'] ?? '') : (string) $value;
                if ($valueName === '') {
                    continue;
                }
                $storedValue = is_array($value) ? (string) ($value['hex'] ?? $value['value'] ?? $valueName) : $valueName;
                $ids[] = AttributeValue::query()->firstOrCreate(
                    ['attribute_id' => $attribute->id, 'name' => $valueName],
                    ['value' => $storedValue]
                )->id;
            }
        }

        return array_values(array_unique($ids));
    }

    protected function defaultBrand(string $theme): string
    {
        return ThemeRegistry::get($theme)['name'];
    }

    protected function imagePath(string $theme, ?string $image): ?string
    {
        if (! $image || Str::startsWith($image, ['http://', 'https://', '/'])) {
            return $image;
        }

        return match ($theme) {
            'veena-new' => 'veena-new-assets/images/'.$image,
            'hyper' => 'hyper-assets/'.$image,
            'minimal' => 'assets/minimal/images/'.$image,
            'precious' => 'precious-assets/'.$image,
        };
    }
}
