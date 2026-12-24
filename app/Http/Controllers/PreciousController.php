<?php

namespace App\Http\Controllers;

use App\Support\PreciousCatalog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PreciousController extends Controller
{
    public function home(): View
    {
        $products = PreciousCatalog::products();
        $pick = function (array $slugs) use ($products): array {
            $out = [];
            foreach ($slugs as $slug) {
                if (isset($products[$slug])) {
                    $out[] = $products[$slug];
                }
            }
            return $out;
        };

        $collectionTabs = [];
        foreach (PreciousCatalog::collectionTabs() as $key => $tab) {
            $collectionTabs[$key] = [
                'label' => $tab['label'],
                'products' => $pick($tab['slugs']),
            ];
        }

        $videoSlides = array_map(function (array $slide) use ($products) {
            $slide['product'] = $products[$slide['product_slug']] ?? reset($products);
            return $slide;
        }, PreciousCatalog::videoSlides());

        return view('precious.home', [
            'isHome' => true,
            'heroSlides' => PreciousCatalog::heroSlides(),
            'primaryCollections' => PreciousCatalog::primaryCollections(),
            'expandingCollections' => PreciousCatalog::expandingCollections(),
            'collectionTabs' => $collectionTabs,
            'subcollectionTabs' => PreciousCatalog::subcollectionTabs(),
            'featuredProduct' => $products['aurora-pearl-necklaces'] ?? reset($products),
            'hotspotProducts' => $pick(['classic-pearl-drop-earrings', 'pearl-drop-hoop-earrings']),
            'lovedProducts' => $pick(['bracletes', 'bracelets', 'silver-crystal-bracelet', 'blue-crystal-bracelet']),
            'diamondShapes' => PreciousCatalog::diamondShapes(),
            'valueColumns' => PreciousCatalog::valueColumns(),
            'faqs' => PreciousCatalog::faqs(),
            'brandLogos' => PreciousCatalog::brandLogos(),
            'videoSlides' => $videoSlides,
            'instagramGallery' => PreciousCatalog::instagramGallery(),
        ]);
    }

    public function collections(): View
    {
        $collections = array_filter(
            PreciousCatalog::collections(),
            fn (array $c) => $c['slug'] !== 'all'
        );

        return view('precious.collections', [
            'collections' => array_values($collections),
        ]);
    }

    public function collection(Request $request, string $slug = 'all'): View
    {
        $collection = PreciousCatalog::collection($slug) ?? PreciousCatalog::collection('all');
        $actualSlug = $collection['slug'];
        $items = PreciousCatalog::collectionProducts($actualSlug);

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

        $availFilter = $request->query('availability');
        $colorFilter = $request->query('color');
        $sizeFilter = $request->query('size');
        $typeFilter = $request->query('type');
        $minPrice = $request->query('min_price');
        $maxPrice = $request->query('max_price');

        $filtered = array_filter($items, function (array $p) use ($availFilter, $colorFilter, $sizeFilter, $typeFilter, $minPrice, $maxPrice) {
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
            if ($minPrice !== null && $minPrice !== '' && $p['price'] < (float) $minPrice) {
                return false;
            }
            if ($maxPrice !== null && $maxPrice !== '' && $p['price'] > (float) $maxPrice) {
                return false;
            }
            return true;
        });

        $sort = $request->query('sort', 'featured');
        $list = array_values($filtered);
        usort($list, function (array $a, array $b) use ($sort) {
            return match ($sort) {
                'price-asc' => $a['price'] <=> $b['price'],
                'price-desc' => $b['price'] <=> $a['price'],
                'title-asc' => strcmp($a['title'], $b['title']),
                'title-desc' => strcmp($b['title'], $a['title']),
                'best-selling' => $b['discount_pct'] <=> $a['discount_pct'],
                default => 0,
            };
        });

        $perPage = 12;
        $total = count($list);
        $totalPages = max(1, (int) ceil($total / $perPage));
        $page = max(1, min($totalPages, (int) $request->query('page', 1)));
        $paged = array_slice($list, ($page - 1) * $perPage, $perPage);

        return view('precious.collection', [
            'collection' => $collection,
            'allCollections' => array_values(PreciousCatalog::collections()),
            'products' => $paged,
            'totalCount' => $total,
            'page' => $page,
            'totalPages' => $totalPages,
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
        $products = PreciousCatalog::products();
        $product = $products[$slug] ?? reset($products);

        $related = array_values(array_filter(
            $products,
            fn (array $p) => $p['slug'] !== $product['slug'] && $p['type'] === $product['type']
        ));
        if (count($related) < 4) {
            $seen = array_column($related, 'slug');
            foreach ($products as $p) {
                if ($p['slug'] !== $product['slug'] && !in_array($p['slug'], $seen, true)) {
                    $related[] = $p;
                }
                if (count($related) >= 8) {
                    break;
                }
            }
        } else {
            $related = array_slice($related, 0, 8);
        }

        return view('precious.product', [
            'product' => $product,
            'related' => $related,
        ]);
    }

    public function blog(Request $request): View
    {
        $all = array_values(PreciousCatalog::articles());
        $perPage = 6;
        $total = count($all);
        $totalPages = max(1, (int) ceil($total / $perPage));
        $page = max(1, min($totalPages, (int) $request->query('page', 1)));
        $paged = array_slice($all, ($page - 1) * $perPage, $perPage);

        return view('precious.blog', [
            'articles' => $paged,
            'page' => $page,
            'totalPages' => $totalPages,
            'totalCount' => $total,
        ]);
    }

    public function article(string $slug): View
    {
        $all = PreciousCatalog::articles();
        $keys = array_keys($all);
        $article = $all[$slug] ?? reset($all);
        $idx = array_search($article['slug'], $keys, true);
        $prev = ($idx !== false && $idx > 0) ? $all[$keys[$idx - 1]] : null;
        $next = ($idx !== false && $idx < count($keys) - 1) ? $all[$keys[$idx + 1]] : null;
        $related = array_values(array_filter($all, fn (array $a) => $a['slug'] !== $article['slug']));

        return view('precious.article', [
            'article' => $article,
            'prevArticle' => $prev,
            'nextArticle' => $next,
            'relatedArticles' => array_slice($related, 0, 3),
        ]);
    }

    public function about(): View
    {
        return view('precious.pages.about', [
            'valueColumns' => PreciousCatalog::valueColumns(),
            'instagramGallery' => PreciousCatalog::instagramGallery(),
        ]);
    }

    public function contact(): View
    {
        return view('precious.pages.contact', [
            'instagramGallery' => PreciousCatalog::instagramGallery(),
        ]);
    }

    public function policy(string $slug): View
    {
        $policy = PreciousCatalog::policy($slug) ?? PreciousCatalog::policy('privacy-policy');

        return view('precious.pages.policy', [
            'policy' => $policy,
        ]);
    }

    public function search(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $products = PreciousCatalog::products();
        $articles = PreciousCatalog::articles();
        $collections = PreciousCatalog::collections();

        $matchedProducts = [];
        $matchedArticles = [];
        $matchedCollections = [];

        if ($q !== '') {
            $needle = strtolower($q);
            foreach ($products as $p) {
                if (str_contains(strtolower($p['title'] . ' ' . $p['type'] . ' ' . $p['short_desc'] . ' ' . $p['vendor']), $needle)) {
                    $matchedProducts[] = $p;
                }
            }
            foreach ($articles as $a) {
                if (str_contains(strtolower($a['title'] . ' ' . $a['excerpt']), $needle)) {
                    $matchedArticles[] = $a;
                }
            }
            foreach ($collections as $c) {
                if ($c['slug'] !== 'all' && str_contains(strtolower($c['title']), $needle)) {
                    $matchedCollections[] = $c;
                }
            }
        }

        return view('precious.search', [
            'query' => $q,
            'products' => $matchedProducts,
            'articles' => $matchedArticles,
            'collections' => $matchedCollections,
            'popularProducts' => array_slice(array_values($products), 0, 4),
        ]);
    }

    public function searchSuggest(Request $request): JsonResponse
    {
        $q = strtolower(trim((string) $request->query('q', '')));
        $products = array_values(PreciousCatalog::products());
        $collections = array_values(array_filter(PreciousCatalog::collections(), fn ($c) => $c['slug'] !== 'all'));
        $articles = array_values(PreciousCatalog::articles());

        if ($q !== '') {
            $products = array_values(array_filter($products, fn ($p) => str_contains(strtolower($p['title'] . ' ' . $p['type']), $q)));
            $collections = array_values(array_filter($collections, fn ($c) => str_contains(strtolower($c['title']), $q)));
            $articles = array_values(array_filter($articles, fn ($a) => str_contains(strtolower($a['title']), $q)));
        }

        return response()->json([
            'products' => array_map(fn ($p) => [
                'slug' => $p['slug'],
                'title' => $p['title'],
                'vendor' => $p['vendor'],
                'price' => $p['price'],
                'compare_at_price' => $p['compare_at_price'],
                'image' => PreciousCatalog::img($p['images'][0] ?? ''),
                'url' => route('precious.product', $p['slug']),
            ], array_slice($products, 0, 6)),
            'collections' => array_map(fn ($c) => [
                'slug' => $c['slug'],
                'title' => $c['title'],
                'image' => PreciousCatalog::img($c['image'] ?? ''),
                'url' => route('precious.collection', $c['slug']),
            ], array_slice($collections, 0, 4)),
            'articles' => array_map(fn ($a) => [
                'slug' => $a['slug'],
                'title' => $a['title'],
                'image' => PreciousCatalog::img($a['image'] ?? ''),
                'url' => route('precious.article', $a['slug']),
            ], array_slice($articles, 0, 3)),
        ]);
    }

    public function cart(): View
    {
        $upsells = array_slice(array_values(PreciousCatalog::products()), 0, 4);

        return view('precious.cart', [
            'upsellProducts' => $upsells,
        ]);
    }

    public function checkout(): View
    {
        return view('precious.checkout');
    }

    public function account(Request $request): View
    {
        $user = $request->session()->get('precious_user');
        if ($user) {
            return view('precious.account.index', [
                'user' => $user,
                'orders' => $request->session()->get('precious_orders', [
                    [
                        'number' => '#PR-1042',
                        'date' => 'October 14, 2025',
                        'payment_status' => 'Paid',
                        'fulfillment_status' => 'Fulfilled',
                        'total' => 71.90,
                        'items' => ['Aurora Pearl Necklaces (S / Gold)', 'Classic Pearl Drop Earrings'],
                    ],
                ]),
            ]);
        }

        return view('precious.account.login');
    }

    public function login(Request $request): View|RedirectResponse
    {
        if (auth()->check() || $request->session()->has('precious_user')) {
            return redirect()->route('precious.account');
        }
        return view('precious.account.login');
    }

    public function doLogin(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:4'],
        ]);

        $name = ucwords(str_replace(['.', '_', '-'], ' ', strstr($data['email'], '@', true) ?: 'Valued Member'));
        $request->session()->put('precious_user', [
            'name' => $name,
            'email' => $data['email'],
            'address' => '418 Fifth Avenue, Suite 900, New York, NY 10018',
        ]);

        return redirect()->route('precious.account')->with('status', 'Welcome back to Precious.');
    }

    public function register(Request $request): View|RedirectResponse
    {
        if (auth()->check() || $request->session()->has('precious_user')) {
            return redirect()->route('precious.account');
        }
        return view('precious.account.register');
    }

    public function doRegister(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:80'],
            'last_name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        $request->session()->put('precious_user', [
            'name' => trim($data['first_name'] . ' ' . $data['last_name']),
            'email' => $data['email'],
            'address' => 'No default address saved yet.',
        ]);

        return redirect()->route('precious.account')->with('status', 'Your Precious account has been created.');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget('precious_user');
        return redirect()->route('precious.login')->with('status', 'You have been signed out.');
    }

    public function newsletter(Request $request): JsonResponse
    {
        $email = trim((string) $request->input('email', ''));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return response()->json(['ok' => false, 'message' => 'Please enter a valid email address.'], 422);
        }

        return response()->json(['ok' => true, 'message' => 'Thanks for subscribing to Precious!']);
    }

    public function submitContact(Request $request): JsonResponse
    {
        $name = trim((string) $request->input('name', ''));
        $email = trim((string) $request->input('email', ''));
        $message = trim((string) $request->input('message', ''));

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $message === '') {
            return response()->json([
                'ok' => false,
                'message' => 'Please enter your name, a valid email address, and your message.',
            ], 422);
        }

        return response()->json([
            'ok' => true,
            'message' => "Thanks for contacting us. We'll get back to you as soon as possible.",
        ]);
    }

    public function fallback(): View
    {
        return $this->home();
    }
}
