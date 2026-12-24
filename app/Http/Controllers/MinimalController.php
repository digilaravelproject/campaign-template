<?php

namespace App\Http\Controllers;

use App\Support\MinimalCatalog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class MinimalController extends Controller
{
    public function home(): View
    {
        $products = MinimalCatalog::products();
        $collections = MinimalCatalog::collections();
        $tabs = MinimalCatalog::homeTabs();

        $pickProducts = function (array $slugs) use ($products): array {
            $out = [];
            foreach ($slugs as $slug) {
                if (isset($products[$slug])) {
                    $out[$slug] = $products[$slug];
                }
            }
            return $out;
        };

        $heroSlides = [
            [
                'heading' => 'STYLE MADE SIMPLE',
                'subheading' => 'Modern Wardrobe Essentials Designed For Effortless Everyday Dressing.',
                'button_label' => 'DISCOVER THE COLLECTION',
                'button_url' => route('minimal.collection', 'all'),
                'desktop_image' => 'Rectangle_150897.png',
                'mobile_image' => '750x1050_4.png',
                'thumb_image' => 'Rectangle_150897.png',
                'alt' => 'Style Made Simple — woman in purple puffer jacket',
            ],
            [
                'heading' => 'MODERN TAILORING, MADE EASY',
                'subheading' => 'Clean Lines, Refined Layers, And Versatile Neutrals Made For Effortless Everyday Dressing.',
                'button_label' => 'DISCOVER THE COLLECTION',
                'button_url' => route('minimal.collection', 'coats'),
                'desktop_image' => 'Rectangle_150897_1.png',
                'mobile_image' => 'Rectangle_150897_1.png',
                'thumb_image' => 'Rectangle_150897_1.png',
                'alt' => 'Modern Tailoring, Made Easy',
            ],
            [
                'heading' => 'COLD-WEATHER CONFIDENCE',
                'subheading' => 'Layer Up In Bold Outerwear Designed For Warmth, Comfort, And Standout Seasonal Style.',
                'button_label' => 'DISCOVER THE COLLECTION',
                'button_url' => route('minimal.collection', 'sweaters'),
                'desktop_image' => 'Rectangle_150897_2.png',
                'mobile_image' => 'Rectangle_150897_2.png',
                'thumb_image' => 'Rectangle_150897_2.png',
                'alt' => 'Cold-Weather Confidence',
            ],
        ];

        $shopCategories = [
            ['slug' => 'shirt', 'label' => 'SHIRT', 'count' => 5, 'image' => 'Rectangle_150865_4.png'],
            ['slug' => 'jeans', 'label' => 'JEANS', 'count' => 6, 'image' => 'Rectangle_150865_5.png'],
            ['slug' => 'coats', 'label' => 'COATS', 'count' => 4, 'image' => 'Rectangle_150865_6.png'],
            ['slug' => 't-shirts', 'label' => 'T-SHIRTS', 'count' => 5, 'image' => 'Rectangle_150865_7.png'],
            ['slug' => 'sweaters', 'label' => 'SWEATERS', 'count' => 9, 'image' => 'Rectangle_150865_8.png'],
            ['slug' => 'jackets', 'label' => 'JACKETS', 'count' => 2, 'image' => 'Rectangle_727_2.png'],
        ];

        $seasonalShowcase = [
            [
                'slug' => 'winter-edit',
                'title' => 'WINTER EDIT',
                'description' => 'Layer Up In Refined Winter Essentials Designed For Warmth, Comfort, And Effortless Everyday Style.',
                'cta' => 'SHOP WINTER COLLECTION',
                'image' => 'Rectangle_150904_1.png',
            ],
            [
                'slug' => 'spring-summer',
                'title' => 'SPRING / SUMMER',
                'description' => 'Refresh Your Wardrobe With Lightweight Layers, Breathable Fabrics, And Easy Styles Made For Warmer Days.',
                'cta' => 'SHOP SPRING / SUMMER',
                'image' => 'Rectangle_150906.png',
            ],
            [
                'slug' => 'everyday-essentials',
                'title' => 'EVERYDAY ESSENTIALS',
                'description' => 'Build Your Daily Rotation With Versatile Wardrobe Staples Designed For Comfort, Simplicity, And Easy Styling.',
                'cta' => 'SHOP EVERYDAY ESSENTIALS',
                'image' => 'Rectangle_150907.png',
            ],
            [
                'slug' => 'occasion-wear',
                'title' => 'OCCASION WEAR',
                'description' => 'Discover Polished Statement Pieces Created For Dinners, Celebrations, Events, And Moments That Call For Something Special.',
                'cta' => 'SHOP OCCASION WEAR',
                'image' => 'Rectangle_150908.png',
            ],
        ];

        $saleEvents = [
            [
                'slug' => 'black-friday-sale',
                'tag' => 'UP TO 40% OFF',
                'title' => 'BLACK FRIDAY SALE',
                'subtitle' => 'Shop Your Favorite Styles At Our Biggest Sale Of The Year.',
                'cta' => 'SHOP BLACK FRIDAY',
                'image' => 'Rectangle_660_5.png',
            ],
            [
                'slug' => 'cyber-monday-sale',
                'tag' => 'UP TO 50% OFF',
                'title' => 'CYBER MONDAY SALE',
                'subtitle' => 'Discover Exclusive Online Deals On Your Favorite Fashion Styles.',
                'cta' => 'SHOP CYBER MONDAY',
                'image' => 'Rectangle_660_6.png',
            ],
            [
                'slug' => 'end-of-season-sale',
                'tag' => 'UP TO 50% OFF',
                'title' => 'END OF SEASON SALE',
                'subtitle' => 'Last Chance To Grab Seasonal Favorites Before They’re Gone.',
                'cta' => 'SHOP END OF SEASON',
                'image' => 'Rectangle_660_7.png',
            ],
        ];

        $bundleSlugs = [
            'rose-stripe-knit-sweater',
            'camel-wool-overcoat',
            'relaxed-utility-overshirt',
            'breton-stripe-knit-sweater',
            'wide-leg-pleated-trousers-1',
            'brown-stripe-knit-cardigan',
        ];

        $hotspots = [
            ['num' => 1, 'left' => '26%', 'top' => '50%', 'slug' => 'dark-chocolate-long-line-wool-coat'],
            ['num' => 2, 'left' => '50%', 'top' => '50%', 'slug' => 'oatmeal-long-line-wool-blend-coat'],
            ['num' => 3, 'left' => '38%', 'top' => '45%', 'slug' => 'camel-oversized-turtleneck-sweater'],
            ['num' => 4, 'left' => '28%', 'top' => '80%', 'slug' => 'chocolate-brown-high-waist-wide-leg-trousers'],
            ['num' => 5, 'left' => '60%', 'top' => '70%', 'slug' => 'sand-high-waist-wide-leg-trousers'],
        ];

        $testimonials = [
            [
                'quote' => '“I Absolutely Love This Outfit! The Fabric Feels Soft And Comfortable, While The Fit Is Flattering Without Feeling Restrictive. The Design Is Elegant And Easy To Style For Both Casual Days And Special Occasions. The Quality Is Even Better In Person, And I’ve Already Received So Many Compliments."',
                'customer' => 'Amelia Carter',
                'product_slug' => 'oversized-blue-linen-shirt',
                'lifestyle_image' => 'bg_2.png',
            ],
            [
                'quote' => '"Absolutely Love These Trousers! The Fit Is Flattering And Comfortable, While The Fabric Feels Premium And Lightweight."',
                'customer' => 'Amelia Carter',
                'product_slug' => 'sand-high-waist-wide-leg-trousers',
                'lifestyle_image' => 'Rectangle_560_5.png',
            ],
            [
                'quote' => '"Refined tailoring and warm wool-blend texture that elevates every winter outfit. Effortless drape, clean lines, and structured comfort from morning commute to evening dinner."',
                'customer' => 'Alex Morgan',
                'product_slug' => 'oatmeal-long-line-wool-blend-coat',
                'lifestyle_image' => 'Rectangle_150944.png',
            ],
        ];

        $ugcCards = [
            ['image' => 'Rectangle_724_7.png', 'slug' => 'breton-stripe-knit-sweater'],
            ['image' => 'Rectangle_725_19.png', 'slug' => 'relaxed-utility-overshirt'],
            ['image' => 'Rectangle_726_2.png', 'slug' => 'soft-knit-crewneck-sweater'],
            ['image' => 'Rectangle_727_2.png', 'slug' => 'shearling-aviator-jacket'],
            ['image' => 'Rectangle_728_1.png', 'slug' => 'camel-wool-overcoat'],
            ['image' => 'Rectangle_560_5.png', 'slug' => 'sand-high-waist-wide-leg-trousers'],
        ];

        return view('minimal.home', [
            'isHome' => true,
            'heroSlides' => $heroSlides,
            'shopCategories' => $shopCategories,
            'styleEditTabs' => [
                'BESTSELLERS' => $pickProducts($tabs['style_edit']['BESTSELLERS']),
                'JUST IN' => $pickProducts($tabs['style_edit']['JUST IN']),
                'SALE' => $pickProducts($tabs['style_edit']['SALE']),
            ],
            'seasonalShowcase' => $seasonalShowcase,
            'saleEvents' => $saleEvents,
            'featuredProduct' => $products['soft-knit-crewneck-sweater'],
            'priceEditTabs' => [
                'UNDER $299' => $pickProducts($tabs['price_edit']['UNDER $299']),
                'UNDER $399' => $pickProducts($tabs['price_edit']['UNDER $399']),
                'UNDER $599' => $pickProducts($tabs['price_edit']['UNDER $599']),
            ],
            'bundleProducts' => $pickProducts($bundleSlugs),
            'hotspots' => $hotspots,
            'products' => $products,
            'collections' => $collections,
            'testimonials' => $testimonials,
            'articles' => MinimalCatalog::articles(),
            'ugcCards' => $ugcCards,
        ]);
    }

    public function collections(): View
    {
        $collections = MinimalCatalog::collections();
        $products = MinimalCatalog::products();

        $enriched = [];
        foreach ($collections as $slug => $coll) {
            $count = count(MinimalCatalog::getCollectionProducts($slug));
            $coll['count'] = $count;
            $enriched[$slug] = $coll;
        }

        return view('minimal.collections', [
            'collections' => $enriched,
            'products' => $products,
        ]);
    }

    public function collection(Request $request, string $slug): View
    {
        $collections = MinimalCatalog::collections();
        $meta = $collections[$slug] ?? [
            'slug' => $slug,
            'title' => ucwords(str_replace('-', ' ', $slug)),
            'description' => 'Curated modern wardrobe essentials designed for effortless everyday dressing.',
            'image' => 'Rectangle_151016.png',
            'banner' => 'Rectangle_151016.png',
        ];

        $allProducts = MinimalCatalog::getCollectionProducts($slug);

        // Facets before filtering
        $facetColors = [];
        $facetSizes = [];
        $facetFabrics = [];
        $facetFits = [];
        $facetGenders = [];
        $facetTypes = [];
        $inStockCount = 0;
        $outStockCount = 0;
        $maxPrice = 0;

        foreach ($allProducts as $p) {
            $p['in_stock'] ? $inStockCount++ : $outStockCount++;
            if ($p['price'] > $maxPrice) {
                $maxPrice = (int) ceil($p['price']);
            }
            if (!empty($p['type'])) {
                $facetTypes[$p['type']] = ($facetTypes[$p['type']] ?? 0) + 1;
            }
            if (!empty($p['fabric'])) {
                $facetFabrics[$p['fabric']] = ($facetFabrics[$p['fabric']] ?? 0) + 1;
            }
            if (!empty($p['fit'])) {
                $facetFits[$p['fit']] = ($facetFits[$p['fit']] ?? 0) + 1;
            }
            if (!empty($p['gender']) && $p['gender'] !== 'Unisex') {
                $facetGenders[$p['gender']] = ($facetGenders[$p['gender']] ?? 0) + 1;
            }
            foreach ($p['sizes'] as $sz) {
                $facetSizes[$sz] = ($facetSizes[$sz] ?? 0) + 1;
            }
            foreach ($p['filter_colors'] as $fc) {
                $facetColors[$fc] = ($facetColors[$fc] ?? 0) + 1;
            }
        }

        $filtered = $allProducts;

        $availFilter = $request->input('availability', []);
        if (is_string($availFilter) && $availFilter !== '') {
            $availFilter = [$availFilter];
        }
        if (is_array($availFilter) && count($availFilter) > 0) {
            $filtered = array_filter($filtered, function ($p) use ($availFilter) {
                if (in_array('in-stock', $availFilter, true) && $p['in_stock']) return true;
                if (in_array('out-of-stock', $availFilter, true) && !$p['in_stock']) return true;
                return false;
            });
        }

        $colorFilter = array_filter((array) $request->input('color', []));
        if (count($colorFilter) > 0) {
            $needles = array_map('strtolower', $colorFilter);
            $filtered = array_filter($filtered, function ($p) use ($needles) {
                $prodColors = array_map('strtolower', $p['filter_colors']);
                return count(array_intersect($needles, $prodColors)) > 0;
            });
        }

        $sizeFilter = array_filter((array) $request->input('size', []));
        if (count($sizeFilter) > 0) {
            $filtered = array_filter($filtered, fn ($p) => count(array_intersect($sizeFilter, $p['sizes'])) > 0);
        }

        $fabricFilter = array_filter((array) $request->input('fabric', []));
        if (count($fabricFilter) > 0) {
            $needles = array_map('strtolower', $fabricFilter);
            $filtered = array_filter($filtered, fn ($p) => in_array(strtolower($p['fabric']), $needles, true));
        }

        $fitFilter = array_filter((array) $request->input('fit', []));
        if (count($fitFilter) > 0) {
            $needles = array_map('strtolower', $fitFilter);
            $filtered = array_filter($filtered, fn ($p) => in_array(strtolower($p['fit']), $needles, true));
        }

        $genderFilter = array_filter((array) $request->input('gender', []));
        if (count($genderFilter) > 0) {
            $needles = array_map('strtolower', $genderFilter);
            $filtered = array_filter($filtered, fn ($p) => in_array(strtolower($p['gender']), $needles, true));
        }

        $typeFilter = array_filter((array) $request->input('type', []));
        if (count($typeFilter) > 0) {
            $needles = array_map('strtolower', $typeFilter);
            $filtered = array_filter($filtered, fn ($p) => in_array(strtolower($p['type']), $needles, true));
        }

        if ($request->filled('min_price')) {
            $minP = (float) $request->input('min_price');
            $filtered = array_filter($filtered, fn ($p) => $p['price'] >= $minP);
        }
        if ($request->filled('max_price')) {
            $maxP = (float) $request->input('max_price');
            $filtered = array_filter($filtered, fn ($p) => $p['price'] <= $maxP);
        }

        $sort = (string) $request->input('sort', 'relevant');
        if ($sort === 'price-asc') {
            uasort($filtered, fn ($a, $b) => $a['price'] <=> $b['price']);
        } elseif ($sort === 'price-desc') {
            uasort($filtered, fn ($a, $b) => $b['price'] <=> $a['price']);
        } elseif ($sort === 'title-asc') {
            uasort($filtered, fn ($a, $b) => strcmp($a['title'], $b['title']));
        } elseif ($sort === 'title-desc') {
            uasort($filtered, fn ($a, $b) => strcmp($b['title'], $a['title']));
        } elseif ($sort === 'date-desc') {
            $filtered = array_reverse($filtered, true);
        }

        return view('minimal.collection', [
            'slug' => $slug,
            'meta' => $meta,
            'products' => $filtered,
            'totalBeforeFilter' => count($allProducts),
            'inStockCount' => $inStockCount,
            'outStockCount' => $outStockCount,
            'facetColors' => $facetColors,
            'facetSizes' => $facetSizes,
            'facetFabrics' => $facetFabrics,
            'facetFits' => $facetFits,
            'facetGenders' => $facetGenders,
            'facetTypes' => $facetTypes,
            'maxPrice' => max(800, $maxPrice),
            'activeSort' => $sort,
            'activeFilters' => [
                'availability' => (array) $availFilter,
                'color' => $colorFilter,
                'size' => $sizeFilter,
                'fabric' => $fabricFilter,
                'fit' => $fitFilter,
                'gender' => $genderFilter,
                'type' => $typeFilter,
                'min_price' => $request->input('min_price', ''),
                'max_price' => $request->input('max_price', ''),
            ],
        ]);
    }

    public function product(string $slug): View
    {
        $products = MinimalCatalog::products();
        if (!isset($products[$slug])) {
            abort(404);
        }

        $product = $products[$slug];
        $related = array_filter(
            $products,
            fn ($p) => $p['slug'] !== $slug && ($p['type'] === $product['type'] || count(array_intersect($p['collections'], $product['collections'])) > 1)
        );
        $related = array_slice($related, 0, 10, true);

        return view('minimal.product', [
            'product' => $product,
            'related' => $related,
            'allProducts' => $products,
        ]);
    }

    public function search(Request $request): View
    {
        $query = trim((string) $request->input('q', ''));
        $sort = (string) $request->input('sort', 'relevance');
        $type = trim((string) $request->input('type', ''));
        $products = MinimalCatalog::products();
        $results = $products;

        if ($type !== '' && strtolower($type) !== 'all') {
            $results = array_filter($results, fn ($p) => strtolower($p['type']) === strtolower($type));
        }

        if ($query !== '') {
            $needle = mb_strtolower($query);
            $results = array_filter($results, function ($p) use ($needle) {
                return str_contains(mb_strtolower($p['title']), $needle)
                    || str_contains(mb_strtolower($p['type']), $needle)
                    || str_contains(mb_strtolower($p['fabric']), $needle)
                    || str_contains(mb_strtolower($p['short_desc']), $needle)
                    || str_contains(mb_strtolower(implode(' ', $p['tags'])), $needle);
            });
        }

        if ($sort === 'price-asc') {
            uasort($results, fn ($a, $b) => $a['price'] <=> $b['price']);
        } elseif ($sort === 'price-desc') {
            uasort($results, fn ($a, $b) => $b['price'] <=> $a['price']);
        }

        $types = array_values(array_unique(array_filter(array_map(fn ($p) => $p['type'], $products))));

        return view('minimal.search', [
            'query' => $query,
            'selectedType' => $type,
            'activeSort' => $sort,
            'results' => $results,
            'types' => $types,
        ]);
    }

    public function searchSuggest(Request $request): JsonResponse
    {
        $query = trim((string) $request->input('q', ''));
        $products = MinimalCatalog::products();
        $collections = MinimalCatalog::collections();

        $matchedProducts = [];
        $matchedCollections = [];
        $suggestions = [];

        if ($query !== '') {
            $needle = mb_strtolower($query);
            foreach ($collections as $c) {
                if (str_contains(mb_strtolower($c['title']), $needle)) {
                    $matchedCollections[] = [
                        'title' => $c['title'],
                        'url' => route('minimal.collection', $c['slug']),
                    ];
                }
            }
            foreach ($products as $p) {
                if (
                    str_contains(mb_strtolower($p['title']), $needle)
                    || str_contains(mb_strtolower($p['type']), $needle)
                    || str_contains(mb_strtolower($p['fabric']), $needle)
                ) {
                    $matchedProducts[] = [
                        'slug' => $p['slug'],
                        'title' => $p['title'],
                        'price' => $p['price'],
                        'compare_at_price' => $p['compare_at_price'],
                        'image' => MinimalCatalog::img($p['images'][0] ?? 'Rectangle_151016.png'),
                        'url' => route('minimal.product', $p['slug']),
                    ];
                }
            }
            $suggestions[] = $query;
        }

        return response()->json([
            'suggestions' => array_slice($suggestions, 0, 4),
            'collections' => array_slice($matchedCollections, 0, 4),
            'products' => array_slice($matchedProducts, 0, 6),
        ]);
    }

    public function cart(): View
    {
        return view('minimal.cart', [
            'recommendations' => array_slice(MinimalCatalog::products(), 0, 4, true),
        ]);
    }

    public function checkout(): View
    {
        return view('minimal.checkout');
    }

    public function login(Request $request): View|RedirectResponse
    {
        if (auth()->check() || $request->session()->has('minimal_customer')) {
            return redirect()->route('minimal.account');
        }
        return view('minimal.account.login');
    }

    public function doLogin(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:4'],
        ]);

        $customers = $request->session()->get('minimal_registered_users', []);
        $emailKey = strtolower($data['email']);
        $name = $customers[$emailKey]['name'] ?? ucfirst(explode('@', $emailKey)[0]);

        $request->session()->put('minimal_customer', [
            'name' => $name,
            'email' => $emailKey,
            'joined' => $customers[$emailKey]['joined'] ?? date('F j, Y'),
            'address' => $customers[$emailKey]['address'] ?? '420 Mercer Street, Suite 4B, New York, NY 10013',
        ]);

        return redirect()->route('minimal.account')->with('status', 'Welcome back to Minimal.');
    }

    public function register(Request $request): View|RedirectResponse
    {
        if (auth()->check() || $request->session()->has('minimal_customer')) {
            return redirect()->route('minimal.account');
        }
        return view('minimal.account.register');
    }

    public function doRegister(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:80'],
            'last_name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:150'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        $emailKey = strtolower($data['email']);
        $fullName = trim($data['first_name'] . ' ' . $data['last_name']);
        $customers = $request->session()->get('minimal_registered_users', []);
        $customers[$emailKey] = [
            'name' => $fullName,
            'email' => $emailKey,
            'joined' => date('F j, Y'),
            'address' => 'New York, NY 10013',
        ];
        $request->session()->put('minimal_registered_users', $customers);
        $request->session()->put('minimal_customer', $customers[$emailKey]);

        return redirect()->route('minimal.account')->with('status', 'Your Minimal account has been created.');
    }

    public function account(Request $request): View
    {
        return view('minimal.account.dashboard', [
            'customer' => $request->session()->get('minimal_customer'),
            'products' => MinimalCatalog::products(),
        ]);
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget('minimal_customer');
        return redirect()->route('minimal.login')->with('status', 'You have been signed out.');
    }

    public function blog(string $slug = 'news'): View
    {
        return view('minimal.blog', [
            'blogSlug' => $slug,
            'posts' => MinimalCatalog::articles(),
        ]);
    }

    public function article(string $slug, string $article): View
    {
        $posts = MinimalCatalog::articles();
        if (!isset($posts[$article])) {
            abort(404);
        }

        return view('minimal.article', [
            'blogSlug' => $slug,
            'post' => $posts[$article],
            'related' => array_filter($posts, fn ($p) => $p['slug'] !== $article),
        ]);
    }

    public function page(string $slug): View
    {
        return match ($slug) {
            'about-us' => view('minimal.pages.about'),
            'contact' => view('minimal.pages.contact'),
            'faqs', 'faq' => $this->faqs(),
            'fabric-and-size-guide' => view('minimal.pages.fabric-guide'),
            default => view('minimal.pages.content', [
                'title' => ucwords(str_replace('-', ' ', $slug)),
                'slug' => $slug,
            ]),
        };
    }

    public function contact(): View
    {
        return view('minimal.pages.contact');
    }

    public function faqs(): View
    {
        $groups = [
            [
                'title' => 'Products & Clothing',
                'items' => [
                    ['q' => 'What types of clothing does Stylera offer?', 'a' => 'Stylera offers a curated range of modern wardrobe essentials, including tops, shirts, sweaters, trousers, dresses, jackets, coordinated sets, and seasonal styles designed for everyday wear and special occasions.'],
                    ['q' => 'How do I choose the right size?', 'a' => 'Use the size guide available on each product page and compare your measurements with the recommended sizing. If you are between sizes, consider the garment fit and whether you prefer a closer or more relaxed silhouette.'],
                    ['q' => 'How do I know how a garment will fit?', 'a' => 'Each product page includes fit details such as slim, regular, relaxed, or oversized. Product images and measurements help you understand the intended silhouette.'],
                    ['q' => 'Are the product colors accurate to the images?', 'a' => 'We aim to display colors as accurately as possible, but slight differences may occur depending on lighting, photography, and your screen settings.'],
                    ['q' => 'How should I care for my clothing?', 'a' => 'Always follow the care instructions provided on the garment label. Washing at the recommended temperature, using gentle detergents, and storing pieces correctly will help preserve their shape, color, and fabric quality.'],
                ],
            ],
            [
                'title' => 'Orders & Payments',
                'items' => [
                    ['q' => 'How do I place an order?', 'a' => 'Select your preferred color and size, add the item to your cart, and proceed to checkout. Enter your shipping and payment details to complete your purchase.'],
                    ['q' => 'Can I change or cancel my order after placing it?', 'a' => 'Contact customer support as soon as possible. Changes or cancellations may be possible before the order enters processing or dispatch.'],
                    ['q' => 'What payment methods do you accept?', 'a' => 'Available payment options are displayed securely during checkout and include Visa, Mastercard, American Express, PayPal, Diners Club, and Discover.'],
                    ['q' => 'How can I check my order status?', 'a' => 'Once your order is confirmed, you can use the order confirmation or tracking information sent to you, or check your customer account dashboard.'],
                ],
            ],
            [
                'title' => 'Shipping & Returns',
                'items' => [
                    ['q' => 'How long does delivery take?', 'a' => 'Delivery times vary depending on your location and selected shipping method. Orders over $399 qualify for complimentary standard shipping.'],
                    ['q' => 'Can I return or exchange clothing?', 'a' => 'Eligible items may be returned or exchanged within 30 days of delivery, provided they are unworn, unwashed, and returned with original tags attached.'],
                    ['q' => 'Can I exchange an item for a different size?', 'a' => 'If your preferred size is available, you may exchange the item according to our 30-day return and exchange policy.'],
                    ['q' => 'What if I receive the wrong or damaged item?', 'a' => 'Contact customer support with your order details and clear photos of the item so the issue can be reviewed and resolved promptly.'],
                ],
            ],
        ];

        return view('minimal.pages.faqs', ['groups' => $groups]);
    }

    public function policy(string $slug): View
    {
        $policies = MinimalCatalog::policies();
        $policy = $policies[$slug] ?? $policies['privacy-policy'];
        return view('minimal.pages.policy', ['policy' => $policy]);
    }

    public function newsletter(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:150'],
        ]);
        $subs = $request->session()->get('minimal_newsletter_emails', []);
        $subs[] = strtolower($data['email']);
        $request->session()->put('minimal_newsletter_emails', array_values(array_unique($subs)));

        return response()->json([
            'ok' => true,
            'message' => 'Thanks for subscribing! Enjoy 15% off with code SAVE15.',
        ]);
    }

    public function submitContact(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:40'],
            'topic' => ['required', 'string', 'max:120'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        return response()->json([
            'ok' => true,
            'message' => 'Thank you, ' . e($data['name']) . '. Your inquiry has been received and our team will respond shortly.',
        ]);
    }

    public function fallback(): Response
    {
        return response()->view('minimal.errors.404', [], 404);
    }
}
