<?php

namespace App\Support;

class VeenaNewCatalog
{
    private static ?array $compiled = null;

    private static function load(): array
    {
        if (self::$compiled === null) {
            $path = storage_path('app/veena-new/catalog.json');
            $raw = file_exists($path) ? file_get_contents($path) : '{}';
            self::$compiled = json_decode($raw, true) ?: [];
        }

        return self::$compiled;
    }

    public static function asset(string $path): string
    {
        return asset('veena-new-assets/' . ltrim($path, '/'));
    }

    public static function img(string $filename): string
    {
        if (!$filename) {
            return '';
        }

        if (str_starts_with($filename, '/') || str_starts_with($filename, 'storage/')) {
            return asset(ltrim($filename, '/'));
        }

        return asset('veena-new-assets/images/' . ltrim($filename, '/'));
    }

    public static function formatPrice(float $amount): string
    {
        return 'Rs. ' . number_format($amount, 2);
    }

    public static function products(): array
    {
        return app(\App\Services\ThemeCatalogOverlay::class)->products('veena-new', self::load()['products'] ?? []);
    }

    public static function product(string $slug): ?array
    {
        return self::products()[$slug] ?? null;
    }

    public static function collections(): array
    {
        return app(\App\Services\ThemeCatalogOverlay::class)->collections('veena-new', self::load()['collections'] ?? []);
    }

    public static function collection(string $slug): ?array
    {
        return self::collections()[$slug] ?? null;
    }

    public static function collectionProducts(string $slug): array
    {
        $col = self::collection($slug);
        if (!$col) {
            return [];
        }
        $all = self::products();
        $out = [];
        foreach ($col['product_slugs'] ?? [] as $pSlug) {
            if (isset($all[$pSlug])) {
                $out[$pSlug] = $all[$pSlug];
            }
        }

        return $out;
    }

    public static function policies(): array
    {
        return self::load()['policies'] ?? [];
    }

    public static function policy(string $slug): ?array
    {
        return self::policies()[$slug] ?? null;
    }

    public static function logos(): array
    {
        return [
            'dark' => '6a171209_Outfit._d4113b8b-10a5-4b55-bd7a-203e9e4c0091.svg',
            'light' => '6b43210a_Outfit_w_..svg',
        ];
    }

    public static function announcements(): array
    {
        return [
            'Free shipping on orders $50+.',
            'Flash Sale: Save Big 24 Hours!',
        ];
    }

    public static function megaMenus(): array
    {
        return [
            'trends' => [
                'columns' => [
                    [
                        'heading' => 'Best Selling',
                        'slug' => 'best-selling',
                        'links' => [
                            ['label' => 'Accessories', 'slug' => 'accessories'],
                            ['label' => "Women's Jacket", 'slug' => 'womens-shirt'],
                            ['label' => "Men's Jacket", 'slug' => 'mens-jacket'],
                            ['label' => 'T shirt', 'slug' => 't-shirt'],
                        ],
                    ],
                    [
                        'heading' => 'Bags',
                        'slug' => 'women-bags',
                        'links' => [
                            ['label' => 'Handbags', 'slug' => 'handbags'],
                            ['label' => 'Leather Purse', 'slug' => 'leather-purse'],
                            ['label' => 'Travel Bags', 'slug' => 'travel-bags'],
                            ['label' => 'Belt Bags', 'slug' => 'belt-bags'],
                        ],
                    ],
                    [
                        'heading' => 'Jackets',
                        'slug' => 'womens-shirt',
                        'links' => [
                            ['label' => 'Bomber', 'slug' => 'bomber'],
                            ['label' => 'Casual', 'slug' => 'casual'],
                            ['label' => 'Denim', 'slug' => 'denim'],
                            ['label' => 'Leather', 'slug' => 'leather'],
                        ],
                    ],
                    [
                        'heading' => 'T-Shirts',
                        'slug' => 't-shirt',
                        'links' => [
                            ['label' => 'High Neck T-Shirt', 'slug' => 'high-neck-t-shirt'],
                            ['label' => 'Polo T-Shirt', 'slug' => 'polo-t-shirt'],
                            ['label' => 'Stylish V-Neck', 'slug' => 'stylish-v-neck'],
                            ['label' => 'Crew Neck', 'slug' => 'crew-neck'],
                        ],
                    ],
                ],
                'cards' => [
                    ['label' => 'Accessories', 'slug' => 'accessories', 'image' => '4297002c_1-53.webp'],
                    ['label' => 'Belt Bags', 'slug' => 'belt-bags', 'image' => 'c9a17a21_3-38.webp'],
                    ['label' => 'Jackets', 'slug' => 'jackets', 'image' => 'e4c8ce0a_4-22.webp'],
                    ['label' => 'T shirt', 'slug' => 't-shirt', 'image' => 'a4bbc249_2-69.webp'],
                ],
            ],
            'mens' => [
                'relaxed-fit-pullover-hoodie',
                'classic-crew-neck-t-shirt',
                'relaxed-fit-check-shirt',
                'smart-leather-lace-shoes',
                'classic-denim-trucker-jacket',
            ],
            'womens' => [
                'ribbed-stretch-hair-band',
                'modern-classic-bucket-hat',
                'soft-touch-casual-tee',
                'clean-cut-office-shirt',
                'classic-long-hooded-coat',
            ],
            'latest' => [
                'columns' => [
                    [
                        'heading' => 'Top Picks',
                        'slug' => 'best-selling',
                        'links' => [
                            ['label' => 'Accessories', 'slug' => 'accessories'],
                            ['label' => 'Bomber', 'slug' => 'bomber'],
                            ['label' => 'Puffer', 'slug' => 'puffer'],
                            ['label' => 'Shoes', 'slug' => 'shoes'],
                        ],
                    ],
                    [
                        'heading' => 'Carry Bags',
                        'slug' => 'women-bags',
                        'links' => [
                            ['label' => 'Belt Bags', 'slug' => 'belt-bags'],
                            ['label' => 'Travel Bags', 'slug' => 'travel-bags'],
                            ['label' => 'Leather purse', 'slug' => 'leather-purse'],
                            ['label' => 'Handbags', 'slug' => 'handbags'],
                        ],
                    ],
                    [
                        'heading' => 'Layered Wear',
                        'slug' => 'jackets',
                        'links' => [
                            ['label' => 'Puffer', 'slug' => 'puffer'],
                            ['label' => 'Leather', 'slug' => 'leather'],
                            ['label' => 'Denim', 'slug' => 'denim'],
                            ['label' => 'Casual', 'slug' => 'casual'],
                        ],
                    ],
                    [
                        'heading' => 'T shirt',
                        'slug' => 't-shirt',
                        'links' => [
                            ['label' => 'Crew Neck', 'slug' => 'crew-neck'],
                            ['label' => 'Stylish V-Neck', 'slug' => 'stylish-v-neck'],
                            ['label' => 'Polo T-Shirt', 'slug' => 'polo-t-shirt'],
                            ['label' => 'High Neck T-Shirt', 'slug' => 'high-neck-t-shirt'],
                        ],
                    ],
                ],
            ],
        ];
    }

    public static function heroSlides(): array
    {
        return [
            [
                'heading' => 'Discover Signature Look',
                'description' => "Whether you're looking for casual wear or high-end styles, find inspiration to create your perfect look",
                'button_label' => 'Shop Now',
                'collection' => 'womens',
                'desktop_image' => '892366fb_2_c92dd33a-8876-4dfa-ae31-45be9250838e.jpg',
                'mobile_image' => 'b949b956_M1-3.webp',
            ],
            [
                'heading' => 'The World Of Style',
                'description' => 'Step into the world of style with fashion that blends confidence, elegance, and modern design trends',
                'button_label' => 'Explore now',
                'collection' => 't-shirt',
                'desktop_image' => 'a4342111_3_912bc53e-a720-46a2-afce-87ab83354b1f.jpg',
                'mobile_image' => 'a2cc5d18_M2-3.webp',
            ],
            [
                'heading' => 'The Latest Trends!',
                'description' => 'Discover the latest trends in fashion with fresh styles, modern essentials, and statement pieces design',
                'button_label' => 'Shop now',
                'collection' => 'stylish-v-neck',
                'desktop_image' => 'cf6f6a60_1_7a986e5b-a849-4fd5-84f7-a732b4c52a37.jpg',
                'mobile_image' => '3c4b8332_M3-4.webp',
            ],
        ];
    }

    public static function promoBannersTop(): array
    {
        return [
            [
                'eyebrow' => 'Up To 20% OFF',
                'heading' => 'Wear Your Vibe',
                'description' => 'Upgrade your wardrobe with the latest collection.',
                'button_label' => 'Explore Now',
                'collection' => 'mens-jacket',
                'image' => 'f7d6648f_4_1_2dad729b-4670-4eae-999b-b7b3d448e37c.webp',
            ],
            [
                'eyebrow' => 'New Arrivals',
                'heading' => 'Sustainable Style Hub',
                'description' => 'Conscious Choices For A Better Future.',
                'button_label' => 'Know More',
                'collection' => 'crew-neck',
                'image' => 'bb00fbdb_2-59.webp',
            ],
        ];
    }

    public static function signatureCollections(): array
    {
        return [
            ['title' => 'Casual Jackets', 'slug' => 'jackets', 'image' => 'e0077e1b_jacket.webp'],
            ['title' => 'Summer Hats', 'slug' => 'accessories', 'image' => 'a54a31d5_cap.webp'],
            ['title' => 'Leather Bags', 'slug' => 'women-bags', 'image' => 'bcdbb68a_handbag.webp'],
            ['title' => 'Formal Shoes', 'slug' => 'shoes', 'image' => '9333e6ac_shoes.webp'],
            ['title' => "Men's Jacket", 'slug' => 'mens-jacket', 'image' => '3a5f8c2c_men_jacket.webp'],
            ['title' => 'Casual Tees', 'slug' => 't-shirt', 'image' => '87301e9a_casual_tee.webp'],
        ];
    }

    public static function modernCollectionSlugs(): array
    {
        return [
            'relaxed-fit-pullover-hoodie',
            'classic-crew-neck-t-shirt',
            'relaxed-fit-check-shirt',
            'smart-leather-lace-shoes',
            'classic-denim-trucker-jacket',
            'classic-crewneck-sweatshirt',
        ];
    }

    public static function editorialBanners(): array
    {
        return [
            [
                'pill' => "Men's",
                'heading' => 'Introducing Our Timeless Style for Every Occasion',
                'button_label' => 'View Insights',
                'collection' => 'mens',
                'image' => '9fc1d3dc_1-52.webp',
            ],
            [
                'pill' => "Women's",
                'heading' => "Elevate Your Wardrobe With Our Women's Clothing Collection",
                'button_label' => 'Explore Trends',
                'collection' => 'womens',
                'image' => '7bfe2d11_2-67.webp',
            ],
        ];
    }

    public static function bestCollectionSlugs(): array
    {
        return [
            'relaxed-fit-pullover-hoodie',
            'modern-classic-bucket-hat',
            'casual-unisex-baseball-cap',
        ];
    }

    public static function newCollectionSlugs(): array
    {
        return [
            'classic-denim-trucker-jacket',
            'zip-front-denim-jacket',
            'long-casual-hooded-coat',
        ];
    }

    public static function serviceBenefits(): array
    {
        return [
            [
                'icon' => 'deals',
                'title' => 'Daily Deals',
                'desc' => 'That bring a touch of excitement to your everyday shopping experience.',
            ],
            [
                'icon' => 'shipping',
                'title' => 'Return Shipping',
                'desc' => 'Customer covers return shipping costs unless the item received is damaged, defective, or incorrect.',
            ],
            [
                'icon' => 'payment',
                'title' => 'Secure Payment',
                'desc' => 'We accept a variety of secure payment methods, including major credit cards.',
            ],
            [
                'icon' => 'help',
                'title' => 'Help Center',
                'desc' => 'Get help with orders, shipping, returns, and product information whenever you need it.',
            ],
        ];
    }

    public static function lookbooks(): array
    {
        return [
            [
                'heading' => 'Modern Street Style',
                'description' => 'Upgrade your wardrobe with clean, versatile pieces built for comfort and bold everyday looks.',
                'button_label' => "Shop Men's Wear",
                'collection' => 'mens',
                'image' => '4a262c22_5_f5b0769c-841a-48e5-9409-e1b7eebd8ca2.jpg',
                'dots' => [
                    ['top' => '45%', 'left' => '42%', 'slug' => 'mens-full-sleeve-t-shirt'],
                    ['top' => '88%', 'left' => '50%', 'slug' => 'women-shirt-beige-dress-copy', 'title_override' => 'Slim Fit Casual Men’s Pants'],
                ],
            ],
            [
                'heading' => 'Elegant Everyday Style',
                'description' => 'Refined silhouettes and timeless accessories crafted to elevate your daily fashion.',
                'button_label' => "Shop Women's Collection",
                'collection' => 'womens-shirt',
                'image' => 'f89781f0_4_4ab7a55a-f576-4fd1-a269-833172b3dff7.jpg',
                'dots' => [
                    ['top' => '18%', 'left' => '61%', 'slug' => 'casual-unisex-baseball-cap'],
                    ['top' => '83%', 'left' => '52%', 'slug' => 'full-sleeve-high-neck-t-shirt'],
                ],
            ],
        ];
    }

    public static function brandLogos(): array
    {
        return [
            ['name' => 'FSTUDIO', 'image' => '58582402_1_cd395017-1471-444b-a792-aee354390d67.png'],
            ['name' => 'Leeva', 'image' => 'c616fc5c_2_26caca81-ef1b-413a-b2e8-dacb4042a47f.png'],
            ['name' => 'Orchid Fashion', 'image' => 'd3e7a251_3_526ac6af-9bcf-4f5a-a1f0-3b004c6d93b3.png'],
            ['name' => 'Tulip Co.', 'image' => 'f25aceaf_4_97056f97-b5a0-46f5-aa2e-d315f39f0bde.png'],
            ['name' => 'PEARL Est 1990', 'image' => '3e90837e_5.png'],
            ['name' => 'Clothing Store', 'image' => '642621d0_6.png'],
            ['name' => 'FASHION', 'image' => 'c7048b6b_7.png'],
            ['name' => 'Massive Dynamic', 'image' => 'dba8de00_8.png'],
        ];
    }

    public static function testimonials(): array
    {
        return [
            [
                'name' => 'Aarav M.',
                'role' => 'Fashion Enthusiast',
                'quote' => "The quality exceeded my expectations. The fabric feels premium and comfortable, the fit is perfect, and delivery was fast. I'll definitely be ordering again.",
                'avatar' => '289043fa_1_2db38707-707e-4fd6-ab12-35397e8935de.jpg',
            ],
            [
                'name' => 'James H.',
                'role' => 'Verified Customer',
                'quote' => 'The styles look exactly like the photos, and the sizing guide was accurate. Shopping was simple, and everything arrived beautifully packaged.',
                'avatar' => 'f7d19f0c_2_0b300886-b49e-4ef1-a786-f0b7f7ab2f2d.jpg',
            ],
            [
                'name' => 'Sarah M.',
                'role' => 'Verified Customer',
                'quote' => 'Great selection, excellent quality, and responsive customer support. Every purchase has been a wonderful experience, and recommend this store.',
                'avatar' => '275db6d9_3_b85a25e7-eff6-49ab-9fc7-ecdf71bb4ef1.jpg',
            ],
            [
                'name' => 'Alex Rodriguez',
                'role' => 'Fashion Enthusiast',
                'quote' => "I'm always looking for unique styles, and this store never disappoints. The quality is excellent, the fit is great, and every order has arrived on time.",
                'avatar' => '70f47ef8_4_e6c9abf8-cab4-4c51-8b5c-b87f6878ea97.jpg',
            ],
            [
                'name' => 'Grace Turner',
                'role' => 'Content Creator',
                'quote' => "I love how easy it is to create stylish looks with these pieces. The quality is amazing, and I've received so many compliments every time I wear them.",
                'avatar' => 'b28efe3b_5_8692d143-4fac-48d0-9ba7-4bf86ec25a15.jpg',
            ],
        ];
    }

    public static function articles(): array
    {
        return [
            'the-fashion-pieces-for-womens-wardrobe' => [
                'slug' => 'the-fashion-pieces-for-womens-wardrobe',
                'title' => "The Fashion Pieces For Women's Wardrobe",
                'author' => 'Webibazaar Support',
                'date' => 'March 21, 2026',
                'tags' => ['Accessories', 'Fashion'],
                'image' => 'a5e793ce_1_a1c52fb3-0966-4883-95d8-cbfcc7b64e58.webp',
                'excerpt' => 'When it comes to building a versatile and stylish wardrobe, there are certain fashion pieces that every woman should have...',
                'content' => '<p>When it comes to building a versatile and stylish wardrobe, there are certain fashion pieces that every woman should have. These timeless classics can be mixed and matched to create a variety of stylish outfits for any occasion. Whether you\'re a fashion enthusiast or just looking to update your wardrobe, here are the must-have fashion pieces for women\'s wardrobe.</p>
<h3>1. Little Black Dress</h3><p>No wardrobe is complete without a little black dress. This classic piece is perfect for any formal or semi-formal occasion. It can be dressed up with heels and statement jewelry or dressed down with flats and a denim jacket. The little black dress is a timeless staple that will never go out of style.</p>
<h3>2. White Button-Down Shirt</h3><p>A white button-down shirt is a versatile piece that can be dressed up or down. It can be paired with jeans for a casual look or worn with a pencil skirt for a more professional outfit. The crisp and clean look of a white button-down shirt adds a touch of sophistication to any ensemble.</p>
<h3>3. Classic Trench Coat</h3><p>A classic trench coat is a must-have outerwear piece for every woman. It adds a polished and elegant touch to any outfit. Whether you\'re wearing it over a dress or jeans, a trench coat instantly elevates your look. Look for a trench coat in a neutral color like beige or black for maximum versatility.</p>
<h3>4. Tailored Blazer</h3><p>A tailored blazer is a wardrobe essential that can instantly make any outfit look more put-together. Whether you\'re wearing it with jeans and a t-shirt or over a dress, a blazer adds structure and sophistication to your look. Opt for a blazer in a neutral color like black or navy for maximum versatility.</p>
<h3>5. Classic Leather Handbag</h3><p>A classic leather handbag is not only a practical accessory but also a timeless fashion piece. Look for a handbag in a neutral color like black or brown that can be paired with a variety of outfits. A well-made leather handbag will last for years and never go out of style.</p>
<h3>6. Comfortable Pair of Jeans</h3><p>Every woman needs a comfortable pair of jeans in her wardrobe. Look for a pair that fits well and flatters your body type. Whether you prefer skinny jeans, straight-leg jeans, or bootcut jeans, a good pair of jeans can be dressed up or down for any occasion.</p>
<h3>7. Versatile Pair of Flats</h3><p>A versatile pair of flats is a must-have for any woman\'s wardrobe. They are comfortable and can be worn with a variety of outfits. Look for flats in a neutral color like black or nude that can be paired with both casual and dressy outfits.</p>
<h3>8. Statement Accessories</h3><p>To add a touch of personality to your outfits, invest in some statement accessories. This could be a bold statement necklace, a colorful scarf, or a statement belt. These accessories can instantly elevate a simple outfit and make it feel unique.</p>',
            ],
            'the-most-fashionable-accessories-of-the-season' => [
                'slug' => 'the-most-fashionable-accessories-of-the-season',
                'title' => 'The Most Fashionable Accessories Of The Season',
                'author' => 'Webibazaar Support',
                'date' => 'March 21, 2026',
                'tags' => ['Accessories', 'Fashion', 'Styles'],
                'image' => 'a1348579_3_74e1f765-399c-4f15-8a2e-4378e44eff0d.webp',
                'excerpt' => 'When it comes to fashion, accessories can make or break an outfit. They have the power to transform even the simplest look...',
                'content' => '<p>When it comes to fashion, accessories can make or break an outfit. They have the power to transform even the simplest silhouette into a statement look. This season is all about refined textures, functional carryalls, and thoughtful accents that complement your wardrobe effortlessly.</p>
<h3>Structured Crossbody Bags</h3><p>Compact leather crossbody bags and belt bags continue to dominate everyday street style. They balance clean geometry with hands-free practicality for busy mornings and weekend outings.</p>
<h3>Minimalist Headwear</h3><p>From washed cotton baseball caps to textured knit beanies and bucket hats, understated headwear adds an instant off-duty polish to tailored coats and casual tees alike.</p>
<h3>Sculptural Hardware & Layered Belts</h3><p>Brushed gold clasps, woven leather belts, and ribbed hair accessories bridge classic tailoring with modern ease.</p>',
            ],
            'most-stylish-womens-fashion-of-the-year' => [
                'slug' => 'most-stylish-womens-fashion-of-the-year',
                'title' => 'Most Stylish Womens Fashion Of The Year',
                'author' => 'Webibazaar Support',
                'date' => 'February 21, 2026',
                'tags' => ['Fashion', 'Styles'],
                'image' => 'c3275d0e_2_d8621707-9245-4634-ae68-c8d6d4cd6fda.webp',
                'excerpt' => 'When it comes to fashion, women have always been at the forefront of setting trends and redefining effortless elegance...',
                'content' => '<p>When it comes to fashion, women have always been at the forefront of setting trends. This year\'s defining silhouettes emphasize intentional layering, relaxed proportions, and tactile fabrics designed to transition seamlessly from weekday desk hours to evening plans.</p>
<h3>Relaxed Tailoring</h3><p>Soft-shouldered blazers paired with wide-leg trousers create an effortless sense of poise without sacrificing all-day comfort.</p>
<h3>Tonal Neutrals & Rich Earth Tones</h3><p>Warm sand, espresso, olive, and deep crimson palettes anchor seasonal collections, making mix-and-match dressing intuitive.</p>',
            ],
            'discover-the-best-womens-jacket-styles' => [
                'slug' => 'discover-the-best-womens-jacket-styles',
                'title' => 'Discover The Best Womens Jacket Styles',
                'author' => 'Webibazaar Support',
                'date' => 'January 20, 2026',
                'tags' => ['Fashion', 'Styles'],
                'image' => '061339bc_7_62347b42-1df6-4bba-844d-d1627ea9349a.jpg',
                'excerpt' => 'When it comes to finding the perfect jacket, women have a wide range of options that combine warmth, structure, and modern style...',
                'content' => '<p>When it comes to finding the perfect jacket, women have a wide range of options. From cropped bombers and washed denim trucker jackets to quilted hooded puffers, the right outer layer defines the character of every outfit.</p>
<h3>The Everyday Bomber</h3><p>Lightweight and versatile, a structured bomber elevates basic tees and joggers instantly.</p>
<h3>Long Hooded Outerwear</h3><p>For colder days, full-length hooded coats deliver thermal warmth while maintaining sleek vertical lines.</p>',
            ],
            'more-fashionable-cities-to-visit-in-the-world' => [
                'slug' => 'more-fashionable-cities-to-visit-in-the-world',
                'title' => 'More Fashionable Cities To Visit In The World',
                'author' => 'Webibazaar Support',
                'date' => 'January 20, 2026',
                'tags' => ['Fashion'],
                'image' => '852b398f_4_c9ee9f0f-dc68-4f9e-a7cf-fd8fbe0aaa16.webp',
                'excerpt' => 'When it comes to fashion, some cities stand out from the rest. These fashion-forward destinations inspire every seasonal drop...',
                'content' => '<p>When it comes to fashion, some cities stand out from the rest. From Paris and Milan to Tokyo, Seoul, and New York, global street style shapes how contemporary wardrobes balance heritage craftsmanship with bold urban utility.</p>',
            ],
            'unique-ways-to-style-your-womens-tshirt' => [
                'slug' => 'unique-ways-to-style-your-womens-tshirt',
                'title' => "Unique Ways To Style Your Women's T-Shirt",
                'author' => 'Webibazaar Support',
                'date' => 'January 20, 2026',
                'tags' => ['Style', 'Fashion'],
                'image' => 'c9549e08_3_e39c8a4e-a52f-403c-9e06-6c18a51a3fd1.webp',
                'excerpt' => 'A well-cut tee is the ultimate canvas for everyday dressing. Explore fresh ways to layer and accessorize your favorite cotton T-shirt...',
                'content' => '<p>A soft cotton T-shirt is one of the most adaptable pieces in any wardrobe. Tuck it into high-waisted tailored trousers, layer it under a crisp unbuttoned shirt, or pair it with relaxed denim and a structured leather crossbody bag for effortless polish.</p>',
            ],
        ];
    }

    public static function faqs(): array
    {
        return [
            [
                'q' => '1. How can I track my order?',
                'a' => "Once your order has been processed and shipped, you will receive a confirmation email with a tracking number. You can use this tracking number to monitor the status and location of your package through our shipping carrier's website.",
            ],
            [
                'q' => '2. What is your return policy?',
                'a' => "We offer a hassle-free return policy. If you're not completely satisfied with your purchase, you can return it within 30 days for a full refund or exchange. Please visit our Returns & Exchanges page for more details on the process and any eligibility criteria.",
            ],
            [
                'q' => '3. Are the product images accurate representations of the items?',
                'a' => 'Yes, we strive to provide accurate and high-quality images of our products. However, please note that colors may vary slightly due to differences in monitor settings. If you have any specific questions about a product, feel free to contact our customer support team.',
            ],
            [
                'q' => '4. How do I determine my size?',
                'a' => "To find the right size, please refer to our detailed size guide available on each product page. Measurements may vary by product, so it's essential to check the specific sizing information provided. If you have further questions or need assistance, our customer support team is here to help.",
            ],
            [
                'q' => '5. What payment methods do you accept?',
                'a' => 'We accept a variety of payment methods, including major credit cards (Visa, MasterCard, American Express), PayPal, and other secure payment options. During the checkout process, you can choose the payment method that suits you best.',
            ],
        ];
    }

    public static function featureCards(): array
    {
        return [
            [
                'title' => '20+ flexible sections, everywhere',
                'desc' => 'Say more with 20+ beautiful sections now available on all templates.',
                'image' => 'a7cd25f8_20_flexible_sections_everywhere.webp',
            ],
            [
                'title' => 'Color schemes®',
                'desc' => 'Efficiently manage the colors of your banners, blocks, buttons, sections, and elements with Veena Color Schemes®.',
                'image' => '466b0d4b_color.jpg',
            ],
            [
                'title' => 'Multiple header layouts',
                'desc' => 'With a single click, you can customize the header using three pre-defined layouts. Enhance their appearance with our Color Schemes®.',
                'image' => 'a417e5af_Multiple_header_layouts.webp',
            ],
            [
                'title' => 'Predictive default and live search',
                'desc' => "We've added a new feature that's turned on by default search. When you click on the search bar, you'll automatically see dynamic search results for products, pages and blog content.",
                'image' => '5ccc456f_Predictive_default_and_live_search.webp',
            ],
            [
                'title' => 'Exclusive product card design',
                'desc' => "The product card features badges, customizable card color schemes, high-resolution images with adjustable height, color swatches, hover image swap, quantity field, 'add to cart' button, and a quick view option.",
                'image' => 'b7af3d2e_card-2.jpg',
            ],
            [
                'title' => 'Custom badges',
                'desc' => 'No additional apps are required to provide your customers with the precise product information they require.',
                'image' => '41eeac1b_Custom_badges.webp',
            ],
            [
                'title' => 'Product 3D effect',
                'desc' => 'Through the incorporation of built-in 3D model support, our aim was to enhance the customer experience by creating a stronger connection to their products.',
                'image' => '934300ba_featured.jpg',
            ],
            [
                'title' => 'Expert guidance and available resources',
                'desc' => 'If you encounter any challenges while using our themes, rest assured that our support team is readily available.',
                'image' => '8c287ac2_dashboard.jpg',
            ],
        ];
    }
}
