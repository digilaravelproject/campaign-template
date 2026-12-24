<?php

namespace App\Http\Controllers;

use App\Support\HyperCatalog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HyperController extends Controller
{
    public function home(): View
    {
        $products = HyperCatalog::products();

        return view('hyper.home', [
            'categories' => HyperCatalog::categories(),
            'products' => $products,
            'newArrivals' => array_slice(array_filter($products, fn ($p) => in_array('new-arrivals', $p['collections'], true)), 0, 7, true),
            'hotItems' => array_slice(array_filter($products, fn ($p) => in_array('hot-items', $p['collections'], true) || $p['selling_fast']), 0, 7, true),
            'offerProducts' => array_slice(array_filter($products, fn ($p) => $p['compare_at_price'] !== null || count($p['badges']) > 0), 0, 8, true),
            'lookbooks' => HyperCatalog::lookbooks(),
            'blogs' => HyperCatalog::blogs(),
        ]);
    }

    public function collections(): View
    {
        return view('hyper.collections', [
            'collections' => HyperCatalog::collectionsMeta(),
            'categories' => HyperCatalog::categories(),
            'products' => HyperCatalog::products(),
        ]);
    }

    public function collection(Request $request, string $slug): View
    {
        $metaAll = HyperCatalog::collectionsMeta();
        $meta = $metaAll[$slug] ?? [
            'title' => ucwords(str_replace('-', ' ', $slug)),
            'description' => 'Curated minimalist furniture and studio objects crafted for modern spaces.',
            'banner' => 'hero-spoke-sofa.webp',
        ];

        $allProducts = HyperCatalog::getCollectionProducts($slug);

        // Collect facet counts before filtering
        $allColors = [];
        $allTypes = [];
        $maxCatalogPrice = 0;
        $inStockCount = 0;
        $outStockCount = 0;

        foreach ($allProducts as $p) {
            if ($p['in_stock']) {
                $inStockCount++;
            } else {
                $outStockCount++;
            }
            if ($p['price'] > $maxCatalogPrice) {
                $maxCatalogPrice = (int) ceil($p['price']);
            }
            $allTypes[$p['type']] = ($allTypes[$p['type']] ?? 0) + 1;
            foreach ($p['colors'] as $c) {
                $allColors[$c['name']] = $c['hex'];
            }
        }

        // Apply optional query filters for SSR + refreshability
        $filtered = $allProducts;

        if ($request->filled('availability')) {
            $avail = $request->input('availability');
            $filtered = array_filter($filtered, fn ($p) => $avail === 'in-stock' ? $p['in_stock'] : !$p['in_stock']);
        }
        if ($request->filled('type')) {
            $typeFilter = strtolower((string) $request->input('type'));
            $filtered = array_filter($filtered, fn ($p) => strtolower($p['type']) === $typeFilter);
        }
        if ($request->filled('min_price')) {
            $min = (float) $request->input('min_price');
            $filtered = array_filter($filtered, fn ($p) => $p['price'] >= $min);
        }
        if ($request->filled('max_price')) {
            $max = (float) $request->input('max_price');
            $filtered = array_filter($filtered, fn ($p) => $p['price'] <= $max);
        }

        $sort = (string) $request->input('sort', 'best-selling');
        if ($sort === 'price-asc') {
            uasort($filtered, fn ($a, $b) => $a['price'] <=> $b['price']);
        } elseif ($sort === 'price-desc') {
            uasort($filtered, fn ($a, $b) => $b['price'] <=> $a['price']);
        } elseif ($sort === 'title-asc') {
            uasort($filtered, fn ($a, $b) => strcmp($a['title'], $b['title']));
        } elseif ($sort === 'newest') {
            $filtered = array_reverse($filtered, true);
        }

        return view('hyper.collection', [
            'slug' => $slug,
            'meta' => $meta,
            'products' => $filtered,
            'totalBeforeFilter' => count($allProducts),
            'allColors' => $allColors,
            'allTypes' => $allTypes,
            'maxCatalogPrice' => max(500, $maxCatalogPrice),
            'inStockCount' => $inStockCount,
            'outStockCount' => $outStockCount,
            'activeSort' => $sort,
        ]);
    }

    public function product(string $slug): View
    {
        $products = HyperCatalog::products();
        if (!isset($products[$slug])) {
            abort(404);
        }

        $product = $products[$slug];
        $related = array_filter(
            $products,
            fn ($p) => $p['slug'] !== $slug && ($p['type'] === $product['type'] || count(array_intersect($p['collections'], $product['collections'])) > 1)
        );
        $related = array_slice($related, 0, 8, true);

        return view('hyper.product', [
            'product' => $product,
            'related' => $related,
            'upsells' => array_slice(array_filter($products, fn ($p) => $p['slug'] !== $slug && $p['in_stock']), 0, 4, true),
        ]);
    }

    public function cart(): View
    {
        return view('hyper.cart', [
            'recommendations' => array_slice(HyperCatalog::products(), 0, 4, true),
        ]);
    }

    public function checkout(): View
    {
        return view('hyper.checkout');
    }

    public function search(Request $request): View
    {
        $query = trim((string) $request->input('q', ''));
        $type = trim((string) $request->input('type', 'all'));
        $products = HyperCatalog::products();
        $blogs = HyperCatalog::blogs();

        $results = $products;
        if ($type !== '' && strtolower($type) !== 'all' && strtolower($type) !== 'all categories') {
            $results = array_filter($results, fn ($p) => strtolower($p['type']) === strtolower($type));
        }

        if ($query !== '') {
            $needle = mb_strtolower($query);
            $results = array_filter($results, function ($p) use ($needle) {
                return str_contains(mb_strtolower($p['title']), $needle)
                    || str_contains(mb_strtolower($p['type']), $needle)
                    || str_contains(mb_strtolower($p['short_desc']), $needle)
                    || str_contains(mb_strtolower($p['description']), $needle);
            });
            $blogResults = array_filter($blogs, fn ($b) => str_contains(mb_strtolower($b['title']), $needle) || str_contains(mb_strtolower($b['excerpt']), $needle));
        } else {
            $blogResults = $blogs;
        }

        return view('hyper.search', [
            'query' => $query,
            'selectedType' => $type,
            'results' => $results,
            'blogResults' => $blogResults,
            'categories' => HyperCatalog::categories(),
        ]);
    }

    public function searchSuggest(Request $request): JsonResponse
    {
        $query = trim((string) $request->input('q', ''));
        $type = trim((string) $request->input('type', 'all'));
        $products = HyperCatalog::products();

        if ($type !== '' && strtolower($type) !== 'all' && strtolower($type) !== 'all categories') {
            $products = array_filter($products, fn ($p) => strtolower($p['type']) === strtolower($type));
        }

        if ($query !== '') {
            $needle = mb_strtolower($query);
            $products = array_filter($products, fn ($p) => str_contains(mb_strtolower($p['title']), $needle) || str_contains(mb_strtolower($p['type']), $needle));
        }

        $items = array_map(fn ($p) => [
            'slug' => $p['slug'],
            'title' => $p['title'],
            'type' => $p['type'],
            'price' => $p['price'],
            'compare_at_price' => $p['compare_at_price'],
            'image' => HyperCatalog::asset($p['images'][0]),
            'url' => route('hyper.product', $p['slug']),
        ], array_slice($products, 0, 6));

        return response()->json(['items' => array_values($items)]);
    }

    public function about(): View
    {
        return view('hyper.pages.about', [
            'stores' => HyperCatalog::stores(),
        ]);
    }

    public function contact(): View
    {
        return view('hyper.pages.contact');
    }

    public function faqs(): View
    {
        return view('hyper.pages.faqs', [
            'faqs' => HyperCatalog::faqs(),
        ]);
    }

    public function stores(): View
    {
        return view('hyper.pages.stores', [
            'stores' => HyperCatalog::stores(),
        ]);
    }

    public function care(): View
    {
        return view('hyper.pages.care', [
            'faqs' => HyperCatalog::faqs(),
        ]);
    }

    public function blog(): View
    {
        return view('hyper.blog', [
            'posts' => HyperCatalog::blogs(),
        ]);
    }

    public function article(string $slug): View
    {
        $posts = HyperCatalog::blogs();
        if (!isset($posts[$slug])) {
            abort(404);
        }

        return view('hyper.article', [
            'post' => $posts[$slug],
            'related' => array_filter($posts, fn ($p) => $p['slug'] !== $slug),
        ]);
    }

    public function login(): View|\Illuminate\Http\RedirectResponse
    {
        if (auth()->check()) {
            return redirect()->route('hyper.account');
        }

        return view('hyper.account.login');
    }

    public function register(): View|\Illuminate\Http\RedirectResponse
    {
        if (auth()->check()) {
            return redirect()->route('hyper.account');
        }

        return view('hyper.account.register');
    }

    public function account(): View
    {
        return view('hyper.account.dashboard', [
            'products' => HyperCatalog::products(),
        ]);
    }

    public function wishlist(): View
    {
        return view('hyper.wishlist', [
            'products' => HyperCatalog::products(),
        ]);
    }

    public function policy(string $slug): View
    {
        $policies = [
            'terms-of-service' => [
                'title' => 'Terms of Service',
                'updated' => 'December 1, 2026',
                'sections' => [
                    ['Overview', 'Welcome to Hyper Garace. By accessing our storefront at /hyper, placing orders, or requesting material samples, you agree to the terms outlined below.'],
                    ['Pricing & Promotions', 'All listed prices are displayed in USD ($) unless another currency is selected in the site header. Promotional codes such as FLASH30 apply to qualifying items prior to taxes.'],
                    ['Orders & Dispatch', 'In-stock furniture dispatches within 24–48 business hours from our regional warehouses in Miami and New Jersey.'],
                ],
            ],
            'privacy-policy' => [
                'title' => 'Privacy Policy',
                'updated' => 'December 1, 2026',
                'sections' => [
                    ['Information We Collect', 'We collect contact details, shipping addresses, and order preferences strictly to fulfill purchases and send requested newsletter updates.'],
                    ['Data Protection', 'We never sell customer data to third parties. You may update or delete your customer profile at any time from your account dashboard.'],
                    ['Cookies & Cart State', 'Essential local storage and session cookies retain your shopping cart, wishlist, and currency preference across visits.'],
                ],
            ],
        ];

        $policy = $policies[$slug] ?? $policies['terms-of-service'];
        return view('hyper.pages.policy', ['policy' => $policy, 'slug' => $slug]);
    }

    public function fallback(): \Illuminate\Http\Response
    {
        return response()->view('hyper.errors.404', [], 404);
    }
}
