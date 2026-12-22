<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\CartService;
use App\Services\ThemeCatalogImporter;
use App\Support\ThemeRegistry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ThemeCartController extends Controller
{
    public function import(Request $request, string $theme, ThemeCatalogImporter $importer, CartService $cart): JsonResponse
    {
        abort_unless(ThemeRegistry::exists($theme), 404);
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.slug' => ['required', 'string', 'max:255'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:99'],
            'items.*.variant' => ['nullable', 'string', 'max:255'],
            'items.*.variant_id' => ['nullable', 'integer'],
        ]);

        $importer->importOnce($theme);
        $cart->clear();
        foreach ($validated['items'] as $item) {
            $product = Product::published()->where('slug', $item['slug'])->firstOrFail();
            $variantId = null;
            if ($product->product_type === 'variable') {
                $variants = $product->productVariants()->where('is_published', true);
                if (! empty($item['variant_id'])) {
                    $variants->whereKey((int) $item['variant_id']);
                } elseif (! empty($item['variant'])) {
                    $variants->where('name', (string) $item['variant']);
                }

                $variant = $variants->where(function ($query) {
                    $query->where('track_inventory', false)->orWhere('in_stock', '>', 0);
                })->first();

                // Older theme carts only stored a display label. Fall back to the
                // first purchasable variant rather than blocking checkout.
                $variant ??= $product->productVariants()
                    ->where('is_published', true)
                    ->where(function ($query) {
                        $query->where('track_inventory', false)->orWhere('in_stock', '>', 0);
                    })->first();
                $variantId = $variant?->id;
            }

            $cart->add($product->id, $variantId, (int) $item['quantity']);
        }

        return response()->json([
            'ok' => true,
            'checkout_url' => route('checkout.index'),
        ]);
    }
}
