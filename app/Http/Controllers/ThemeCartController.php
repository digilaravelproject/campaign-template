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
        ]);

        $importer->importOnce($theme);
        $cart->clear();
        foreach ($validated['items'] as $item) {
            $product = Product::published()->where('slug', $item['slug'])->firstOrFail();
            $cart->add($product->id, null, (int) $item['quantity']);
        }

        return response()->json([
            'ok' => true,
            'checkout_url' => route('checkout.index'),
        ]);
    }
}
