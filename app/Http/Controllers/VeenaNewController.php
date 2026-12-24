<?php

namespace App\Http\Controllers;

use App\Support\VeenaNewCatalog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VeenaNewController extends Controller
{
    public function home(): View
    {
        $products = VeenaNewCatalog::products();
        $pick = function (array $slugs) use ($products): array {
            $out = [];
            foreach ($slugs as $slug) {
                if (isset($products[$slug])) {
                    $out[$slug] = $products[$slug];
                }
            }

            return $out;
        };

        return view('veena-new.home', [
            'isHome' => true,
            'heroSlides' => VeenaNewCatalog::heroSlides(),
            'promoBannersTop' => VeenaNewCatalog::promoBannersTop(),
            'signatureCollections' => VeenaNewCatalog::signatureCollections(),
            'modernProducts' => $pick(VeenaNewCatalog::modernCollectionSlugs()),
            'editorialBanners' => VeenaNewCatalog::editorialBanners(),
            'bestProducts' => $pick(VeenaNewCatalog::bestCollectionSlugs()),
            'newProducts' => $pick(VeenaNewCatalog::newCollectionSlugs()),
            'serviceBenefits' => VeenaNewCatalog::serviceBenefits(),
            'lookbooks' => VeenaNewCatalog::lookbooks(),
            'brandLogos' => VeenaNewCatalog::brandLogos(),
            'testimonials' => VeenaNewCatalog::testimonials(),
            'articles' => array_slice(array_values(VeenaNewCatalog::articles()), 0, 3),
            'faqs' => VeenaNewCatalog::faqs(),
        ]);
    }

    public function collections(): View
    {
        return view('veena-new.collections', [
            'collections' => VeenaNewCatalog::collections(),
        ]);
    }

    public function collection(Request $request, string $slug = 'all'): View
    {
        $collection = VeenaNewCatalog::collection($slug) ?? VeenaNewCatalog::collection('all');
        $actualSlug = $collection['slug'];
        $items = VeenaNewCatalog::collectionProducts($actualSlug);

        // Facet counts from unfiltered collection items
        $availabilityCounts = ['in_stock' => 0, 'out_of_stock' => 0];
        $colorCounts = [];
        $sizeCounts = [];
        $typeCounts = [];

        foreach ($items as $p) {
            if ($p['in_stock']) {
                $availabilityCounts['in_stock']++;
            } else {
                $availabilityCounts['out_of_stock']++;
            }
            foreach ($p['colors'] as $c) {
                $colorCounts[$c['name']] = ($colorCounts[$c['name']] ?? 0) + 1;
            }
            foreach ($p['sizes'] as $s) {
                $sizeCounts[$s] = ($sizeCounts[$s] ?? 0) + 1;
            }
            $typeCounts[$p['type']] = ($typeCounts[$p['type']] ?? 0) + 1;
        }

        // Apply filters
        $availFilter = $request->query('availability');
        $colorFilter = $request->query('color');
        $sizeFilter = $request->query('size');
        $typeFilter = $request->query('type');
        $minPrice = $request->query('min_price');
        $maxPrice = $request->query('max_price');

        $filtered = array_filter($items, function ($p) use ($availFilter, $colorFilter, $sizeFilter, $typeFilter, $minPrice, $maxPrice) {
            if ($availFilter === 'in_stock' && !$p['in_stock']) {
                return false;
            }
            if ($availFilter === 'out_of_stock' && $p['in_stock']) {
                return false;
            }
            if ($colorFilter) {
                $names = array_map(fn ($c) => strtolower($c['name']), $p['colors']);
                if (!in_array(strtolower($colorFilter), $names, true)) {
                    return false;
                }
            }
            if ($sizeFilter) {
                $sizes = array_map('strtolower', $p['sizes']);
                if (!in_array(strtolower($sizeFilter), $sizes, true)) {
                    return false;
                }
            }
            if ($typeFilter && strtolower($p['type']) !== strtolower($typeFilter)) {
                return false;
            }
            if ($minPrice !== null && $minPrice !== '' && $p['price'] < (float)$minPrice) {
                return false;
            }
            if ($maxPrice !== null && $maxPrice !== '' && $p['price'] > (float)$maxPrice) {
                return false;
            }

            return true;
        });

        $sort = $request->query('sort', 'featured');
        $list = array_values($filtered);
        usort($list, function ($a, $b) use ($sort) {
            return match ($sort) {
                'price-asc' => $a['price'] <=> $b['price'],
                'price-desc' => $b['price'] <=> $a['price'],
                'title-asc' => strcmp($a['title'], $b['title']),
                'title-desc' => strcmp($b['title'], $a['title']),
                'best-selling' => $b['discount_pct'] <=> $a['discount_pct'],
                default => 0,
            };
        });

        $perPage = 15;
        $total = count($list);
        $totalPages = max(1, (int)ceil($total / $perPage));
        $page = max(1, min($totalPages, (int)$request->query('page', 1)));
        $paged = array_slice($list, ($page - 1) * $perPage, $perPage);

        return view('veena-new.collection', [
            'collection' => $collection,
            'products' => $paged,
            'totalCount' => $total,
            'page' => $page,
            'totalPages' => $totalPages,
            'perPage' => $perPage,
            'sort' => $sort,
            'availabilityCounts' => $availabilityCounts,
            'colorCounts' => $colorCounts,
            'sizeCounts' => $sizeCounts,
            'typeCounts' => $typeCounts,
            'activeFilters' => [
                'availability' => $availFilter,
                'color' => $colorFilter,
                'size' => $sizeFilter,
                'type' => $typeFilter,
                'min_price' => $minPrice,
                'max_price' => $maxPrice,
            ],
        ]);
    }

    public function product(string $slug): View
    {
        $products = VeenaNewCatalog::products();
        $product = $products[$slug] ?? reset($products);

        $related = array_values(array_filter($products, fn ($p) => $p['slug'] !== $product['slug'] && $p['type'] === $product['type']));
        if (count($related) < 4) {
            $extra = array_values(array_filter($products, fn ($p) => $p['slug'] !== $product['slug']));
            $related = array_slice(array_merge($related, $extra), 0, 8);
        } else {
            $related = array_slice($related, 0, 8);
        }

        return view('veena-new.product', [
            'product' => $product,
            'related' => $related,
        ]);
    }

    public function blog(Request $request, ?string $tag = null): View
    {
        $all = VeenaNewCatalog::articles();
        $filtered = $tag
            ? array_filter($all, fn ($a) => in_array(strtolower($tag), array_map('strtolower', $a['tags']), true))
            : $all;

        $list = array_values($filtered);
        $perPage = 5;
        $total = count($list);
        $totalPages = max(1, (int)ceil($total / $perPage));
        $page = max(1, min($totalPages, (int)$request->query('page', 1)));
        $paged = array_slice($list, ($page - 1) * $perPage, $perPage);

        return view('veena-new.blog', [
            'articles' => $paged,
            'allArticles' => array_values($all),
            'activeTag' => $tag,
            'page' => $page,
            'totalPages' => $totalPages,
            'totalCount' => $total,
            'sidebarProducts' => array_slice(array_values(VeenaNewCatalog::products()), 0, 2),
        ]);
    }

    public function article(string $slug): View
    {
        $all = VeenaNewCatalog::articles();
        $keys = array_keys($all);
        $article = $all[$slug] ?? reset($all);
        $idx = array_search($article['slug'], $keys, true);
        $prev = $idx > 0 ? $all[$keys[$idx - 1]] : null;
        $next = ($idx !== false && $idx < count($keys) - 1) ? $all[$keys[$idx + 1]] : null;

        return view('veena-new.article', [
            'article' => $article,
            'allArticles' => array_values($all),
            'prevArticle' => $prev,
            'nextArticle' => $next,
            'sidebarProducts' => array_slice(array_values(VeenaNewCatalog::products()), 0, 2),
        ]);
    }

    public function search(Request $request): View
    {
        $q = trim((string)$request->query('q', ''));
        $products = VeenaNewCatalog::products();
        $articles = VeenaNewCatalog::articles();

        $matchedProducts = [];
        $matchedArticles = [];

        if ($q !== '') {
            $needle = strtolower($q);
            foreach ($products as $p) {
                if (str_contains(strtolower($p['title'] . ' ' . $p['type'] . ' ' . $p['short_desc']), $needle)) {
                    $matchedProducts[] = $p;
                }
            }
            foreach ($articles as $a) {
                if (str_contains(strtolower($a['title'] . ' ' . $a['excerpt']), $needle)) {
                    $matchedArticles[] = $a;
                }
            }
        }

        return view('veena-new.search', [
            'query' => $q,
            'products' => $matchedProducts,
            'articles' => $matchedArticles,
        ]);
    }

    public function searchSuggest(Request $request): JsonResponse
    {
        $q = strtolower(trim((string)$request->query('q', '')));
        $products = array_values(VeenaNewCatalog::products());
        $collections = array_values(VeenaNewCatalog::collections());
        $articles = array_values(VeenaNewCatalog::articles());

        if ($q !== '') {
            $products = array_values(array_filter($products, fn ($p) => str_contains(strtolower($p['title'] . ' ' . $p['type']), $q)));
            $collections = array_values(array_filter($collections, fn ($c) => str_contains(strtolower($c['title']), $q)));
            $articles = array_values(array_filter($articles, fn ($a) => str_contains(strtolower($a['title']), $q)));
        }

        return response()->json([
            'products' => array_map(fn ($p) => [
                'slug' => $p['slug'],
                'title' => $p['title'],
                'price' => $p['price'],
                'compare_at_price' => $p['compare_at_price'],
                'image' => VeenaNewCatalog::img($p['images'][0] ?? ''),
                'url' => route('veena-new.product', $p['slug']),
            ], array_slice($products, 0, 5)),
            'collections' => array_map(fn ($c) => [
                'slug' => $c['slug'],
                'title' => $c['title'],
                'image' => VeenaNewCatalog::img($c['image'] ?? ''),
                'url' => route('veena-new.collection', $c['slug']),
            ], array_slice($collections, 0, 6)),
            'articles' => array_map(fn ($a) => [
                'slug' => $a['slug'],
                'title' => $a['title'],
                'image' => VeenaNewCatalog::img($a['image'] ?? ''),
                'url' => route('veena-new.article', $a['slug']),
            ], array_slice($articles, 0, 5)),
        ]);
    }

    public function cart(): View
    {
        return view('veena-new.cart', [
            'upsellProducts' => array_slice(array_values(VeenaNewCatalog::products()), 0, 4),
        ]);
    }

    public function checkout(): View
    {
        return view('veena-new.checkout');
    }

    public function about(): View
    {
        return view('veena-new.pages.about', [
            'testimonials' => VeenaNewCatalog::testimonials(),
        ]);
    }

    public function contact(): View
    {
        return view('veena-new.pages.contact');
    }

    public function faqs(): View
    {
        return view('veena-new.pages.faqs', [
            'faqs' => VeenaNewCatalog::faqs(),
        ]);
    }

    public function feature(): View
    {
        return view('veena-new.pages.feature', [
            'features' => VeenaNewCatalog::featureCards(),
        ]);
    }

    public function policy(string $slug): View
    {
        $policy = VeenaNewCatalog::policy($slug) ?? VeenaNewCatalog::policy('privacy-policy');

        return view('veena-new.pages.policy', [
            'policy' => $policy,
            'slug' => $slug,
        ]);
    }

    public function account(): View|\Illuminate\Http\RedirectResponse
    {
        if (auth()->check()) {
            return redirect()->route('veena-new.account');
        }

        return view('veena-new.account.login');
    }

    public function register(): View|\Illuminate\Http\RedirectResponse
    {
        if (auth()->check()) {
            return redirect()->route('veena-new.account');
        }

        return view('veena-new.account.register');
    }

    public function newsletter(Request $request): JsonResponse
    {
        $email = trim((string)$request->input('email', ''));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return response()->json(['ok' => false, 'message' => 'Please enter a valid email address.'], 422);
        }

        return response()->json(['ok' => true, 'message' => 'Thanks for subscribing!']);
    }

    public function submitContact(Request $request): JsonResponse
    {
        $email = trim((string)$request->input('email', ''));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return response()->json(['ok' => false, 'message' => 'Please provide a valid email address.'], 422);
        }

        return response()->json(['ok' => true, 'message' => "Thanks for contacting us. We'll get back to you as soon as possible."]);
    }

    public function fallback(): View
    {
        return $this->home();
    }
}
