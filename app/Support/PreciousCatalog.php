<?php

namespace App\Support;

class PreciousCatalog
{
    public static function img(string $path): string
    {
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }
        if (str_starts_with($path, '/') || str_starts_with($path, 'storage/')) {
            return asset(ltrim($path, '/'));
        }
        return asset('precious-assets/' . ltrim($path, '/'));
    }

    public static function products(): array
    {
        $products = [
            'rings' => [
                'slug' => 'rings',
                'title' => 'Sterling Silver Ring',
                'vendor' => 'adorn-preset3',
                'type' => 'Rings',
                'price' => 6.95,
                'compare_at_price' => 10.45,
                'discount_pct' => 33,
                'in_stock' => true,
                'stock_count' => 14,
                'short_desc' => 'Stunning golden ring featuring a magnificent cluster of brilliant diamonds arranged in an elegant floral pattern. This luxurious piece showcases exceptional craftsmanship with its intricate multi-band design and sparkling diamond accents throughout. Premium silver construction with rich silver finish Cluster of brilliant-cut diamonds in center Multiple decorative bands with diamond accents Sophisticated and eye-catching design Perfect for special occasions and celebrations Statement piece that commands attention',
                'body_html' => '<p>Stunning golden ring featuring a magnificent cluster of brilliant diamonds arranged in an elegant floral pattern. This luxurious piece showcases exceptional craftsmanship with its intricate multi-band design and sparkling diamond accents throughout.</p>
<ul>
<li>Premium silver construction with rich silver finish</li>
<li>Cluster of brilliant-cut diamonds in center</li>
<li>Multiple decorative bands with diamond accents</li>
<li>Sophisticated and eye-catching design</li>
<li>Perfect for special occasions and celebrations</li>
<li>Statement piece that commands attention</li>
</ul>',
                'images' => [
                    'files/Product3.png',
                    'files/ring-hoover.png',
                    'files/Product6_411e271d-03b6-4cea-8310-2fae8932f8ef.png',
                    'files/Product8.png',
                ],
                'hover_image' => 'files/ring-hoover.png',
                'colors' => [
                    [
                        'name' => 'Gold',
                        'hex' => '#d4af37',
                        'swatch' => 'files/sw1.png',
                    ],
                    [
                        'name' => 'Silver',
                        'hex' => '#c8ccd0',
                        'swatch' => 'files/sw2.png',
                    ],
                    [
                        'name' => 'Bronze',
                        'hex' => '#b07d4f',
                        'swatch' => 'files/sw3.png',
                    ],
                ],
                'sizes' => [],
                'collections' => [
                    'new-in',
                    'rings',
                    'engagements',
                    'weddings',
                    'birthday-gifts',
                    'anniversaries',
                ],
                'rating' => 4.9,
                'reviews_count' => 18,
            ],
            'bracletes' => [
                'slug' => 'bracletes',
                'title' => 'Elegant Crystal Charm Bracelet',
                'vendor' => 'adorn-preset3',
                'type' => 'Bracelets',
                'price' => 6.95,
                'compare_at_price' => null,
                'discount_pct' => 0,
                'in_stock' => true,
                'stock_count' => 14,
                'short_desc' => 'Enhance your jewelry collection with the Elegant Crystal Charm Bracelet, expertly crafted to combine sophistication with timeless appeal. Featuring carefully selected crystals, this bracelet offers a refined sparkle that complements both casual and formal attire. Its versatile design makes it an ideal accessory for elevating everyday looks or adding a subtle statement to special occasions. Durable and comfortable, it ensures both style and wearability throughout the day.',
                'body_html' => '<p>Enhance your jewelry collection with the Elegant Crystal Charm Bracelet, expertly crafted to combine sophistication with timeless appeal. Featuring carefully selected crystals, this bracelet offers a refined sparkle that complements both casual and formal attire. Its versatile design makes it an ideal accessory for elevating everyday looks or adding a subtle statement to special occasions. Durable and comfortable, it ensures both style and wearability throughout the day.</p>',
                'images' => [
                    'files/Product_9_e1baa9a2-3088-4b6b-b244-3795f1871714.png',
                    'files/bracelet_hover.png',
                ],
                'hover_image' => 'files/bracelet_hover.png',
                'colors' => [
                    [
                        'name' => 'Silver',
                        'hex' => '#c8ccd0',
                        'swatch' => 'files/sw2.png',
                    ],
                    [
                        'name' => 'Bronze',
                        'hex' => '#b07d4f',
                        'swatch' => 'files/sw3.png',
                    ],
                    [
                        'name' => 'Gold',
                        'hex' => '#d4af37',
                        'swatch' => 'files/sw1.png',
                    ],
                ],
                'sizes' => [],
                'collections' => [
                    'new-in',
                    'bracelets',
                    'birthday-gifts',
                    'anniversaries',
                ],
                'rating' => 4.9,
                'reviews_count' => 18,
            ],
            'classic-pearl-drop-earrings' => [
                'slug' => 'classic-pearl-drop-earrings',
                'title' => 'Classic Pearl Drop Earrings',
                'vendor' => 'Adorn',
                'type' => 'Earrings',
                'price' => 9.95,
                'compare_at_price' => 13.25,
                'discount_pct' => 25,
                'in_stock' => true,
                'stock_count' => 14,
                'short_desc' => 'Elegant classic pearl drop earrings featuring lustrous freshwater pearls in a sophisticated cascading design. These timeless earrings showcase three graduated pearls connected by delicate gold chains, creating a graceful movement that catches the light beautifully. Premium freshwater pearls with natural luster 14k gold-filled leverback closures for secure wear Graduated pearl sizes for elegant proportion Delicate chain links for graceful movement Perfect for both formal occasions and everyday elegance Hypoallergenic and comfortable for all-day wear',
                'body_html' => '<p>Elegant classic pearl drop earrings featuring lustrous freshwater pearls in a sophisticated cascading design. These timeless earrings showcase three graduated pearls connected by delicate gold chains, creating a graceful movement that catches the light beautifully.</p><ul>
<li>Premium freshwater pearls with natural luster</li>
<li>14k gold-filled leverback closures for secure wear</li>
<li>Graduated pearl sizes for elegant proportion</li>
<li>Delicate chain links for graceful movement</li>
<li>Perfect for both formal occasions and everyday elegance</li>
<li>Hypoallergenic and comfortable for all-day wear</li>
</ul>',
                'images' => [
                    'files/classicearing.png',
                    'files/earing-hover.png',
                ],
                'hover_image' => 'files/earing-hover.png',
                'colors' => [],
                'sizes' => [],
                'collections' => [
                    'new-in',
                    'earrings',
                    'weddings',
                    'birthday-gifts',
                ],
                'rating' => 4.9,
                'reviews_count' => 18,
            ],
            'aurora-pearl-necklaces' => [
                'slug' => 'aurora-pearl-necklaces',
                'title' => 'Aurora Pearl Necklaces',
                'vendor' => 'adorn-preset3',
                'type' => 'Necklaces',
                'price' => 61.95,
                'compare_at_price' => 92.95,
                'discount_pct' => 33,
                'in_stock' => true,
                'stock_count' => 14,
                'short_desc' => 'Crafted with timeless artistry and ethically sourced materials, designed to elevate both everyday moments and milestone celebrations.',
                'body_html' => '<p>Crafted with timeless artistry and ethically sourced materials, designed to elevate both everyday moments and milestone celebrations.</p>',
                'images' => [
                    'files/Product2_a9257397-504c-4eaf-9e80-8a27b1dd91e5.png',
                    'files/necklace_hover.png',
                    'files/Product4_7d10eace-e72f-4c6d-9e4c-d564f269965f.png',
                    'files/Product_23.png',
                ],
                'hover_image' => 'files/necklace_hover.png',
                'colors' => [
                    [
                        'name' => 'Gold',
                        'hex' => '#d4af37',
                        'swatch' => 'files/sw1.png',
                    ],
                    [
                        'name' => 'Silver',
                        'hex' => '#c8ccd0',
                        'swatch' => 'files/sw2.png',
                    ],
                    [
                        'name' => 'Bronze',
                        'hex' => '#b07d4f',
                        'swatch' => 'files/sw3.png',
                    ],
                ],
                'sizes' => [
                    'S',
                    'M',
                    'L',
                    'XL',
                ],
                'collections' => [
                    'new-in',
                    'necklaces',
                    'weddings',
                    'anniversaries',
                    'birthday-gifts',
                ],
                'rating' => 4.9,
                'reviews_count' => 48,
            ],
            'earings' => [
                'slug' => 'earings',
                'title' => 'Minimalist Open Circle Ring',
                'vendor' => 'adorn-preset3',
                'type' => 'Rings',
                'price' => 6.95,
                'compare_at_price' => null,
                'discount_pct' => 0,
                'in_stock' => true,
                'stock_count' => 14,
                'short_desc' => 'Crafted with timeless artistry and ethically sourced materials, designed to elevate both everyday moments and milestone celebrations.',
                'body_html' => '<p>Crafted with timeless artistry and ethically sourced materials, designed to elevate both everyday moments and milestone celebrations.</p>',
                'images' => [
                    'files/Product6.png',
                ],
                'hover_image' => 'files/Product6.png',
                'colors' => [
                    [
                        'name' => 'Gold',
                        'hex' => '#d4af37',
                        'swatch' => 'files/sw1.png',
                    ],
                    [
                        'name' => 'Silver',
                        'hex' => '#c8ccd0',
                        'swatch' => 'files/sw2.png',
                    ],
                    [
                        'name' => 'Bronze',
                        'hex' => '#b07d4f',
                        'swatch' => 'files/sw3.png',
                    ],
                ],
                'sizes' => [],
                'collections' => [
                    'new-in',
                    'rings',
                    'statement-rings',
                    'birthday-gifts',
                ],
                'rating' => 4.9,
                'reviews_count' => 18,
            ],
            'stylish-golden-diamond-cluster-ring' => [
                'slug' => 'stylish-golden-diamond-cluster-ring',
                'title' => 'Stylish Golden Diamond Cluster Ring',
                'vendor' => 'Adorn',
                'type' => 'Rings',
                'price' => 41.95,
                'compare_at_price' => 62.95,
                'discount_pct' => 33,
                'in_stock' => true,
                'stock_count' => 14,
                'short_desc' => 'Stunning golden ring featuring a magnificent cluster of brilliant diamonds arranged in an elegant floral pattern. This luxurious piece showcases exceptional craftsmanship with its intricate multi-band design and sparkling diamond accents throughout. Premium gold construction with rich golden finish Cluster of brilliant-cut diamonds in center Multiple decorative bands with diamond accents Sophisticated and eye-catching design Perfect for special occasions and celebrations Statement piece that commands attention',
                'body_html' => '<p>Stunning golden ring featuring a magnificent cluster of brilliant diamonds arranged in an elegant floral pattern. This luxurious piece showcases exceptional craftsmanship with its intricate multi-band design and sparkling diamond accents throughout.</p><ul>
<li>Premium gold construction with rich golden finish</li>
<li>Cluster of brilliant-cut diamonds in center</li>
<li>Multiple decorative bands with diamond accents</li>
<li>Sophisticated and eye-catching design</li>
<li>Perfect for special occasions and celebrations</li>
<li>Statement piece that commands attention</li>
</ul>',
                'images' => [
                    'files/stylist_golden_ring.png',
                ],
                'hover_image' => 'files/stylist_golden_ring.png',
                'colors' => [],
                'sizes' => [],
                'collections' => [
                    'new-in',
                    'rings',
                    'engagements',
                    'statement-rings',
                    'anniversaries',
                ],
                'rating' => 4.9,
                'reviews_count' => 18,
            ],
            'classic-diamond-engagement-ring' => [
                'slug' => 'classic-diamond-engagement-ring',
                'title' => 'Classic Diamond Engagement Ring',
                'vendor' => 'Adorn',
                'type' => 'Rings',
                'price' => 25.95,
                'compare_at_price' => 41.25,
                'discount_pct' => 37,
                'in_stock' => true,
                'stock_count' => 14,
                'short_desc' => 'Elegant classic engagement ring featuring a brilliant round-cut diamond center stone with delicate accent diamonds along the band. This timeless design showcases exceptional craftsmanship with its graceful curves and sophisticated setting that beautifully highlights the center stone\'s brilliance. Round brilliant-cut center diamond Accent diamonds on the band Premium white gold or platinum setting Classic and timeless design Perfect for engagements and special occasions',
                'body_html' => '<p>Elegant classic engagement ring featuring a brilliant round-cut diamond center stone with delicate accent diamonds along the band. This timeless design showcases exceptional craftsmanship with its graceful curves and sophisticated setting that beautifully highlights the center stone\'s brilliance.</p><ul>
<li>Round brilliant-cut center diamond</li>
<li>Accent diamonds on the band</li>
<li>Premium white gold or platinum setting</li>
<li>Classic and timeless design</li>
<li>Perfect for engagements and special occasions</li>
</ul>',
                'images' => [
                    'files/classicring.png',
                ],
                'hover_image' => 'files/classicring.png',
                'colors' => [],
                'sizes' => [],
                'collections' => [
                    'new-in',
                    'rings',
                    'engagements',
                    'weddings',
                ],
                'rating' => 4.9,
                'reviews_count' => 18,
            ],
            'silver-bracelet' => [
                'slug' => 'silver-bracelet',
                'title' => 'Silver Bracelet',
                'vendor' => 'Adorn',
                'type' => 'Bracelets',
                'price' => 41.95,
                'compare_at_price' => 47.15,
                'discount_pct' => 11,
                'in_stock' => true,
                'stock_count' => 14,
                'short_desc' => 'Elegant sterling silver cuff bracelet featuring a stunning row of brilliant white diamonds. This sophisticated piece combines classic design with modern luxury. Premium sterling silver construction Channel-set white diamonds Adjustable open cuff design Comfortable and secure fit Perfect for both casual and formal occasions This timeless bracelet adds a touch of sparkle and sophistication to any outfit. The sleek silver finish and diamond accents create a perfect balance of elegance and contemporary style.',
                'body_html' => '<p>Elegant sterling silver cuff bracelet featuring a stunning row of brilliant white diamonds. This sophisticated piece combines classic design with modern luxury.</p><ul>
<li>Premium sterling silver construction</li>
<li>Channel-set white diamonds</li>
<li>Adjustable open cuff design</li>
<li>Comfortable and secure fit</li>
<li>Perfect for both casual and formal occasions</li>
</ul><p>This timeless bracelet adds a touch of sparkle and sophistication to any outfit. The sleek silver finish and diamond accents create a perfect balance of elegance and contemporary style.</p>',
                'images' => [
                    'files/sliverbracelets_346538d7-bcdd-4aa6-af5b-1cc1322562ef.png',
                ],
                'hover_image' => 'files/sliverbracelets_346538d7-bcdd-4aa6-af5b-1cc1322562ef.png',
                'colors' => [],
                'sizes' => [],
                'collections' => [
                    'new-in',
                    'bracelets',
                    'birthday-gifts',
                ],
                'rating' => 4.9,
                'reviews_count' => 18,
            ],
            'diamond-bracelet' => [
                'slug' => 'diamond-bracelet',
                'title' => 'Diamond Bracelet',
                'vendor' => 'Adorn',
                'type' => 'Bracelets',
                'price' => 82.95,
                'compare_at_price' => 93.25,
                'discount_pct' => 11,
                'in_stock' => true,
                'stock_count' => 14,
                'short_desc' => 'Exquisite rose gold diamond bracelet featuring a stunning circular diamond cluster centerpiece. This elegant piece combines modern sophistication with timeless luxury design. Premium rose gold construction Brilliant white diamond cluster focal point Delicate diamond-studded band Secure clasp closure Perfect for special occasions or elegant everyday wear This beautiful bracelet catches the light from every angle, creating a dazzling display of brilliance. A perfect statement piece that adds glamour and sophistication to any outfit.',
                'body_html' => '<p>Exquisite rose gold diamond bracelet featuring a stunning circular diamond cluster centerpiece. This elegant piece combines modern sophistication with timeless luxury design.</p><ul>
<li>Premium rose gold construction</li>
<li>Brilliant white diamond cluster focal point</li>
<li>Delicate diamond-studded band</li>
<li>Secure clasp closure</li>
<li>Perfect for special occasions or elegant everyday wear</li>
</ul><p>This beautiful bracelet catches the light from every angle, creating a dazzling display of brilliance. A perfect statement piece that adds glamour and sophistication to any outfit.</p>',
                'images' => [
                    'files/diamondbracelets.png',
                ],
                'hover_image' => 'files/diamondbracelets.png',
                'colors' => [],
                'sizes' => [],
                'collections' => [
                    'new-in',
                    'bracelets',
                    'weddings',
                    'anniversaries',
                ],
                'rating' => 4.9,
                'reviews_count' => 18,
            ],
            'diamond-earrings' => [
                'slug' => 'diamond-earrings',
                'title' => 'Diamond Earrings',
                'vendor' => 'Adorn',
                'type' => 'Earrings',
                'price' => 51.95,
                'compare_at_price' => 72.15,
                'discount_pct' => 28,
                'in_stock' => true,
                'stock_count' => 14,
                'short_desc' => 'Stunning diamond earrings featuring brilliant blue sapphire centers surrounded by sparkling white diamonds. These elegant hoop-style earrings combine classic sophistication with modern luxury. Premium blue sapphire center stones Brilliant white diamond halo setting High-quality sterling silver construction Secure lever-back closure Perfect for special occasions or everyday elegance These exquisite earrings catch the light beautifully and add a touch of glamour to any outfit. The perfect combination of timeless design and contemporary style.',
                'body_html' => '<p>Stunning diamond earrings featuring brilliant blue sapphire centers surrounded by sparkling white diamonds. These elegant hoop-style earrings combine classic sophistication with modern luxury.</p><ul>
<li>Premium blue sapphire center stones</li>
<li>Brilliant white diamond halo setting</li>
<li>High-quality sterling silver construction</li>
<li>Secure lever-back closure</li>
<li>Perfect for special occasions or everyday elegance</li>
</ul><p>These exquisite earrings catch the light beautifully and add a touch of glamour to any outfit. The perfect combination of timeless design and contemporary style.</p>',
                'images' => [
                    'files/earings-diamond.png',
                ],
                'hover_image' => 'files/earings-diamond.png',
                'colors' => [],
                'sizes' => [],
                'collections' => [
                    'new-in',
                    'earrings',
                    'engagements',
                    'weddings',
                ],
                'rating' => 4.9,
                'reviews_count' => 18,
            ],
            'blue-diamond-necklaces' => [
                'slug' => 'blue-diamond-necklaces',
                'title' => 'Blue Diamond Necklaces',
                'vendor' => 'Adorn',
                'type' => 'Necklaces',
                'price' => 30.95,
                'compare_at_price' => 51.6,
                'discount_pct' => 40,
                'in_stock' => true,
                'stock_count' => 14,
                'short_desc' => 'Exquisite blue diamond necklaces featuring stunning teardrop-shaped sapphire blue stones set in elegant silver chains. These luxurious statement pieces combine the brilliance of crystal-clear diamonds with the deep, mesmerizing blue of premium gemstones. Premium quality blue gemstones in teardrop design Sparkling crystal accents throughout the chain Elegant silver-toned setting Perfect for special occasions and formal events Adjustable chain length for comfortable wear Make a stunning impression with these sophisticated necklaces that capture light beautifully and add a touch of royal elegance to any outfit.',
                'body_html' => '<p>Exquisite blue diamond necklaces featuring stunning teardrop-shaped sapphire blue stones set in elegant silver chains. These luxurious statement pieces combine the brilliance of crystal-clear diamonds with the deep, mesmerizing blue of premium gemstones.</p><ul>
<li>Premium quality blue gemstones in teardrop design</li>
<li>Sparkling crystal accents throughout the chain</li>
<li>Elegant silver-toned setting</li>
<li>Perfect for special occasions and formal events</li>
<li>Adjustable chain length for comfortable wear</li>
</ul><p>Make a stunning impression with these sophisticated necklaces that capture light beautifully and add a touch of royal elegance to any outfit.</p>',
                'images' => [
                    'files/blue-diamond-necklaces.png',
                ],
                'hover_image' => 'files/blue-diamond-necklaces.png',
                'colors' => [],
                'sizes' => [],
                'collections' => [
                    'new-in',
                    'necklaces',
                    'engagements',
                    'anniversaries',
                ],
                'rating' => 4.9,
                'reviews_count' => 18,
            ],
            'silver-crystal-bracelet' => [
                'slug' => 'silver-crystal-bracelet',
                'title' => 'Silver Crystal Bracelet',
                'vendor' => 'Adorn',
                'type' => 'Bracelets',
                'price' => 25.95,
                'compare_at_price' => null,
                'discount_pct' => 0,
                'in_stock' => true,
                'stock_count' => 14,
                'short_desc' => 'Elegant silver-toned bracelet featuring a stunning row of sparkling crystals. This sophisticated open cuff design offers a comfortable fit while adding a touch of glamour to any outfit. Perfect for both casual and formal occasions. Premium silver-toned metal construction Brilliant crystal embellishments Adjustable open cuff design Comfortable everyday wear Versatile styling for any occasion',
                'body_html' => '<p>Elegant silver-toned bracelet featuring a stunning row of sparkling crystals. This sophisticated open cuff design offers a comfortable fit while adding a touch of glamour to any outfit. Perfect for both casual and formal occasions.</p><ul>
<li>Premium silver-toned metal construction</li>
<li>Brilliant crystal embellishments</li>
<li>Adjustable open cuff design</li>
<li>Comfortable everyday wear</li>
<li>Versatile styling for any occasion</li>
</ul>',
                'images' => [
                    'files/sliverbracelets.png',
                ],
                'hover_image' => 'files/sliverbracelets.png',
                'colors' => [],
                'sizes' => [],
                'collections' => [
                    'new-in',
                    'bracelets',
                    'birthday-gifts',
                ],
                'rating' => 4.9,
                'reviews_count' => 18,
            ],
            'elegant-ruby-diamond-statement-necklace' => [
                'slug' => 'elegant-ruby-diamond-statement-necklace',
                'title' => 'Elegant Ruby Diamond Statement Necklace',
                'vendor' => 'Adorn Jewelry',
                'type' => 'Necklaces',
                'price' => 61.95,
                'compare_at_price' => null,
                'discount_pct' => 0,
                'in_stock' => true,
                'stock_count' => 14,
                'short_desc' => 'Make a stunning statement with this exquisite ruby and diamond necklace. This breathtaking piece features a dramatic design with cascading layers of sparkling diamonds and vibrant ruby accents. Premium oval-cut rubies with exceptional color and clarity Brilliant round-cut diamonds for maximum sparkle Multi-layered design with elegant pendant centerpiece High-quality gold chain with secure clasp Perfect for special occasions and formal events Expertly handcrafted with meticulous attention to detail This magnificent necklace combines timeless elegance with contemporary design, creating a piece that will be treasured for generations. The rich red rubies beautifully complement the brilliant diamonds, making this an unforgettable addition to any jewelry collection.',
                'body_html' => '<p>Make a stunning statement with this exquisite ruby and diamond necklace. This breathtaking piece features a dramatic design with cascading layers of sparkling diamonds and vibrant ruby accents.</p><ul>
<li>Premium oval-cut rubies with exceptional color and clarity</li>
<li>Brilliant round-cut diamonds for maximum sparkle</li>
<li>Multi-layered design with elegant pendant centerpiece</li>
<li>High-quality gold chain with secure clasp</li>
<li>Perfect for special occasions and formal events</li>
<li>Expertly handcrafted with meticulous attention to detail</li>
</ul><p>This magnificent necklace combines timeless elegance with contemporary design, creating a piece that will be treasured for generations. The rich red rubies beautifully complement the brilliant diamonds, making this an unforgettable addition to any jewelry collection.</p>',
                'images' => [
                    'files/neck_f08f00ae-cd77-469f-affb-c36d0ff9b5a5.png',
                ],
                'hover_image' => 'files/neck_f08f00ae-cd77-469f-affb-c36d0ff9b5a5.png',
                'colors' => [],
                'sizes' => [],
                'collections' => [
                    'new-in',
                    'necklaces',
                    'weddings',
                ],
                'rating' => 4.9,
                'reviews_count' => 18,
            ],
            'classic-solitaire-diamond-ring' => [
                'slug' => 'classic-solitaire-diamond-ring',
                'title' => 'Classic Solitaire Diamond Ring',
                'vendor' => 'Adorn Jewelry',
                'type' => 'Rings',
                'price' => 51.95,
                'compare_at_price' => null,
                'discount_pct' => 0,
                'in_stock' => false,
                'stock_count' => 0,
                'short_desc' => 'Discover timeless elegance with this stunning solitaire diamond ring. Featuring a brilliant round-cut diamond set in a classic four-prong setting on a sleek platinum band, this ring embodies sophistication and grace. Premium round-cut diamond with exceptional brilliance Classic four-prong setting for maximum light reflection High-quality platinum band for durability and shine Perfect for engagements, anniversaries, or special occasions Expertly crafted with attention to every detail This exquisite piece will be treasured for a lifetime, symbolizing your most precious moments with unmatched beauty and craftsmanship.',
                'body_html' => '<p>Discover timeless elegance with this stunning solitaire diamond ring. Featuring a brilliant round-cut diamond set in a classic four-prong setting on a sleek platinum band, this ring embodies sophistication and grace.</p><ul>
<li>Premium round-cut diamond with exceptional brilliance</li>
<li>Classic four-prong setting for maximum light reflection</li>
<li>High-quality platinum band for durability and shine</li>
<li>Perfect for engagements, anniversaries, or special occasions</li>
<li>Expertly crafted with attention to every detail</li>
</ul><p>This exquisite piece will be treasured for a lifetime, symbolizing your most precious moments with unmatched beauty and craftsmanship.</p>',
                'images' => [
                    'files/rig.png',
                ],
                'hover_image' => 'files/rig.png',
                'colors' => [],
                'sizes' => [],
                'collections' => [
                    'new-in',
                    'rings',
                    'engagements',
                    'statement-rings',
                ],
                'rating' => 4.9,
                'reviews_count' => 18,
            ],
            'blue-crystal-bracelet' => [
                'slug' => 'blue-crystal-bracelet',
                'title' => 'Blue Crystal Bracelet',
                'vendor' => 'Adorn',
                'type' => 'Bracelets',
                'price' => 6.95,
                'compare_at_price' => null,
                'discount_pct' => 0,
                'in_stock' => false,
                'stock_count' => 0,
                'short_desc' => 'Elegant blue crystal bracelet featuring stunning sapphire-colored stones set in a delicate silver-toned chain. This beautiful piece combines sparkling round and oval crystals with an intricate infinity design element, creating a sophisticated accessory perfect for both everyday wear and special occasions. Features: High-quality blue crystals with brilliant sparkle Adjustable chain with secure clasp Hypoallergenic silver-toned metal Elegant infinity design detail Perfect for gifting or personal collection',
                'body_html' => '<p>Elegant blue crystal bracelet featuring stunning sapphire-colored stones set in a delicate silver-toned chain. This beautiful piece combines sparkling round and oval crystals with an intricate infinity design element, creating a sophisticated accessory perfect for both everyday wear and special occasions.</p><p>Features:</p><ul>
<li>High-quality blue crystals with brilliant sparkle</li>
<li>Adjustable chain with secure clasp</li>
<li>Hypoallergenic silver-toned metal</li>
<li>Elegant infinity design detail</li>
<li>Perfect for gifting or personal collection</li>
</ul>',
                'images' => [
                    'files/braclet.png',
                ],
                'hover_image' => 'files/braclet.png',
                'colors' => [],
                'sizes' => [],
                'collections' => [
                    'new-in',
                    'bracelets',
                ],
                'rating' => 4.9,
                'reviews_count' => 18,
            ],
            'bracelets' => [
                'slug' => 'bracelets',
                'title' => 'Birthstone Crystal Bracelet',
                'vendor' => 'adorn-preset3',
                'type' => 'Bracelets',
                'price' => 6.95,
                'compare_at_price' => null,
                'discount_pct' => 0,
                'in_stock' => true,
                'stock_count' => 14,
                'short_desc' => 'The Birthstone Crystal Bracelet is meticulously crafted to showcase the unique energy and beauty of your chosen birthstone. Designed for both elegance and intention, this bracelet serves as a personal talisman, supporting well-being and balance through natural crystal properties. Perfect for everyday wear, it integrates seamlessly with any outfit while providing a meaningful connection to your birth month’s distinctive qualities.',
                'body_html' => '<p>The Birthstone Crystal Bracelet is meticulously crafted to showcase the unique energy and beauty of your chosen birthstone. Designed for both elegance and intention, this bracelet serves as a personal talisman, supporting well-being and balance through natural crystal properties. Perfect for everyday wear, it integrates seamlessly with any outfit while providing a meaningful connection to your birth month’s distinctive qualities.</p>',
                'images' => [
                    'files/Product_1.png',
                    'files/SingleImage.png',
                    'files/Product_2.png',
                    'files/Product_3.png',
                    'files/Product_4.png',
                    'files/Product_5.png',
                    'files/Product_6.png',
                    'files/Product_7.png',
                    'files/Product_8.png',
                    'files/Product_9.png',
                ],
                'hover_image' => 'files/SingleImage.png',
                'colors' => [
                    [
                        'name' => 'Gold',
                        'hex' => '#d4af37',
                        'swatch' => 'files/sw1.png',
                    ],
                    [
                        'name' => 'Silver',
                        'hex' => '#c8ccd0',
                        'swatch' => 'files/sw2.png',
                    ],
                    [
                        'name' => 'Bronze',
                        'hex' => '#b07d4f',
                        'swatch' => 'files/sw3.png',
                    ],
                ],
                'sizes' => [],
                'collections' => [
                    'new-in',
                    'bracelets',
                    'birthday-gifts',
                ],
                'rating' => 4.9,
                'reviews_count' => 18,
            ],
            'necklaces' => [
                'slug' => 'necklaces',
                'title' => 'Minimalist Gold Pendant Necklace',
                'vendor' => 'adorn-preset3',
                'type' => 'Necklaces',
                'price' => 6.95,
                'compare_at_price' => null,
                'discount_pct' => 0,
                'in_stock' => true,
                'stock_count' => 14,
                'short_desc' => 'This minimalist gold pendant necklace offers a refined and subtle elegance suitable for everyday wear or special occasions. Crafted with precision, its simple design enhances any outfit while providing a timeless accessory that complements diverse styles. The high-quality gold finish ensures durability and lasting shine, making it a versatile addition to your jewelry collection. Ideal for those who appreciate understated sophistication.',
                'body_html' => '<p>This minimalist gold pendant necklace offers a refined and subtle elegance suitable for everyday wear or special occasions. Crafted with precision, its simple design enhances any outfit while providing a timeless accessory that complements diverse styles. The high-quality gold finish ensures durability and lasting shine, making it a versatile addition to your jewelry collection. Ideal for those who appreciate understated sophistication.</p>',
                'images' => [
                    'files/Product2_1ed8a4fa-e2c5-4e30-947f-ba869bdb8756.png',
                    'files/Product4_7d10eace-e72f-4c6d-9e4c-d564f269965f.png',
                    'files/Product7_1d474c15-daea-411e-8675-e14566f537eb.png',
                ],
                'hover_image' => 'files/Product4_7d10eace-e72f-4c6d-9e4c-d564f269965f.png',
                'colors' => [
                    [
                        'name' => 'Gold',
                        'hex' => '#d4af37',
                        'swatch' => 'files/sw1.png',
                    ],
                    [
                        'name' => 'Bronze',
                        'hex' => '#b07d4f',
                        'swatch' => 'files/sw3.png',
                    ],
                    [
                        'name' => 'Silver',
                        'hex' => '#c8ccd0',
                        'swatch' => 'files/sw2.png',
                    ],
                ],
                'sizes' => [],
                'collections' => [
                    'new-in',
                    'necklaces',
                    'birthday-gifts',
                ],
                'rating' => 4.9,
                'reviews_count' => 18,
            ],
            'pearl-drop-hoop-earrings' => [
                'slug' => 'pearl-drop-hoop-earrings',
                'title' => 'Pearl Drop Hoop Earrings',
                'vendor' => 'Adorn',
                'type' => 'Earrings',
                'price' => 25.95,
                'compare_at_price' => null,
                'discount_pct' => 0,
                'in_stock' => true,
                'stock_count' => 14,
                'short_desc' => 'Elevate your style with these stunning pearl drop hoop earrings. Featuring lustrous white and champagne pearls delicately suspended on rose gold chains, these earrings culminate in elegant tri-color interlocking hoops. Three graduated pearls in white and champagne tones Rose gold chain links for a warm, luxurious finish Tri-color interlocking circular hoops (rose gold, yellow gold, and white gold) Perfect for both special occasions and everyday elegance Lightweight design for comfortable all-day wear These sophisticated earrings add a touch of timeless elegance to any outfit, whether you\'re dressing up for an evening event or adding polish to your daily look.',
                'body_html' => '<p>Elevate your style with these stunning pearl drop hoop earrings. Featuring lustrous white and champagne pearls delicately suspended on rose gold chains, these earrings culminate in elegant tri-color interlocking hoops.</p><ul>
<li>Three graduated pearls in white and champagne tones</li>
<li>Rose gold chain links for a warm, luxurious finish</li>
<li>Tri-color interlocking circular hoops (rose gold, yellow gold, and white gold)</li>
<li>Perfect for both special occasions and everyday elegance</li>
<li>Lightweight design for comfortable all-day wear</li>
</ul><p>These sophisticated earrings add a touch of timeless elegance to any outfit, whether you\'re dressing up for an evening event or adding polish to your daily look.</p>',
                'images' => [
                    'files/hoop2.png',
                ],
                'hover_image' => 'files/hoop2.png',
                'colors' => [],
                'sizes' => [],
                'collections' => [
                    'earrings',
                    'weddings',
                ],
                'rating' => 4.9,
                'reviews_count' => 18,
            ],
            'traditional-kundan-ruby-necklace' => [
                'slug' => 'traditional-kundan-ruby-necklace',
                'title' => 'Traditional Kundan Ruby Necklace',
                'vendor' => 'Adorn',
                'type' => 'Necklaces',
                'price' => 874.95,
                'compare_at_price' => null,
                'discount_pct' => 0,
                'in_stock' => true,
                'stock_count' => 14,
                'short_desc' => 'Embrace timeless elegance with this exquisite traditional Indian gold necklace. This stunning piece showcases the finest craftsmanship with intricate Kundan work, featuring lustrous white stones and vibrant ruby accents. Authentic Kundan setting with traditional craftsmanship Rich 22K gold plating with detailed textured work Central ruby gemstone surrounded by Kundan stones Ornate circular pendant with pearl drop Green and red enamel accents on the sides Perfect for weddings, festivals, and special occasions Traditional Indian design with regal appeal This magnificent necklace represents the rich heritage of Indian jewelry artistry. The combination of gold, Kundan stones, rubies, and pearl creates a harmonious blend of tradition and luxury, making it an ideal choice for brides and special celebrations.',
                'body_html' => '<p>Embrace timeless elegance with this exquisite traditional Indian gold necklace. This stunning piece showcases the finest craftsmanship with intricate Kundan work, featuring lustrous white stones and vibrant ruby accents.</p><ul>
<li>Authentic Kundan setting with traditional craftsmanship</li>
<li>Rich 22K gold plating with detailed textured work</li>
<li>Central ruby gemstone surrounded by Kundan stones</li>
<li>Ornate circular pendant with pearl drop</li>
<li>Green and red enamel accents on the sides</li>
<li>Perfect for weddings, festivals, and special occasions</li>
<li>Traditional Indian design with regal appeal</li>
</ul><p>This magnificent necklace represents the rich heritage of Indian jewelry artistry. The combination of gold, Kundan stones, rubies, and pearl creates a harmonious blend of tradition and luxury, making it an ideal choice for brides and special celebrations.</p>',
                'images' => [
                    'files/necklacesss.png',
                ],
                'hover_image' => 'files/necklacesss.png',
                'colors' => [],
                'sizes' => [],
                'collections' => [
                    'necklaces',
                    'weddings',
                    'anniversaries',
                ],
                'rating' => 4.9,
                'reviews_count' => 18,
            ],
            'sapphire-floral-cascade-necklace' => [
                'slug' => 'sapphire-floral-cascade-necklace',
                'title' => 'Sapphire Floral Cascade Necklace',
                'vendor' => 'Adorn',
                'type' => 'Necklaces',
                'price' => 3601.95,
                'compare_at_price' => null,
                'discount_pct' => 0,
                'in_stock' => true,
                'stock_count' => 14,
                'short_desc' => 'Experience unparalleled luxury with this magnificent sapphire and diamond necklace. This breathtaking piece features an exquisite floral design with vibrant blue sapphires and brilliant diamonds arranged in a dramatic cascading pattern. Stunning blue sapphire flowers in various sizes Brilliant-cut diamonds creating intricate floral and vine patterns Cascading design with pear-shaped and round sapphire drops Premium white gold or platinum setting Statement centerpiece perfect for galas, weddings, and red carpet events Exceptional craftsmanship with meticulous attention to detail This extraordinary necklace is a true masterpiece of fine jewelry. The rich royal blue sapphires contrast beautifully with the sparkling diamonds, creating a mesmerizing display of color and brilliance. The flowing, organic design captures the essence of a blooming garden in precious gemstones.',
                'body_html' => '<p>Experience unparalleled luxury with this magnificent sapphire and diamond necklace. This breathtaking piece features an exquisite floral design with vibrant blue sapphires and brilliant diamonds arranged in a dramatic cascading pattern.</p><ul>
<li>Stunning blue sapphire flowers in various sizes</li>
<li>Brilliant-cut diamonds creating intricate floral and vine patterns</li>
<li>Cascading design with pear-shaped and round sapphire drops</li>
<li>Premium white gold or platinum setting</li>
<li>Statement centerpiece perfect for galas, weddings, and red carpet events</li>
<li>Exceptional craftsmanship with meticulous attention to detail</li>
</ul><p>This extraordinary necklace is a true masterpiece of fine jewelry. The rich royal blue sapphires contrast beautifully with the sparkling diamonds, creating a mesmerizing display of color and brilliance. The flowing, organic design captures the essence of a blooming garden in precious gemstones.</p>',
                'images' => [
                    'files/neckalcess.png',
                ],
                'hover_image' => 'files/neckalcess.png',
                'colors' => [],
                'sizes' => [],
                'collections' => [
                    'necklaces',
                    'engagements',
                    'weddings',
                ],
                'rating' => 4.9,
                'reviews_count' => 18,
            ],
            'emerald-chandelier-earrings' => [
                'slug' => 'emerald-chandelier-earrings',
                'title' => 'Emerald Chandelier Earrings',
                'vendor' => 'Adorn',
                'type' => 'Earrings',
                'price' => 1286.95,
                'compare_at_price' => null,
                'discount_pct' => 0,
                'in_stock' => true,
                'stock_count' => 14,
                'short_desc' => 'Make a breathtaking statement with these magnificent emerald chandelier earrings. These show-stopping pieces feature an exquisite cascade of emerald-cut green gemstones in varying sizes, beautifully accented with sparkling diamonds. Stunning emerald-cut green gemstones in multiple sizes Brilliant diamond accents throughout the design Dramatic chandelier silhouette for maximum impact Luxurious white gold or platinum setting Perfect for galas, weddings, and special occasions Statement pieces that capture attention and admiration These extraordinary earrings embody timeless elegance and luxury. The cascading design creates beautiful movement, while the rich green emeralds paired with brilliant diamonds offer an unforgettable combination of color and sparkle.',
                'body_html' => '<p>Make a breathtaking statement with these magnificent emerald chandelier earrings. These show-stopping pieces feature an exquisite cascade of emerald-cut green gemstones in varying sizes, beautifully accented with sparkling diamonds.</p><ul>
<li>Stunning emerald-cut green gemstones in multiple sizes</li>
<li>Brilliant diamond accents throughout the design</li>
<li>Dramatic chandelier silhouette for maximum impact</li>
<li>Luxurious white gold or platinum setting</li>
<li>Perfect for galas, weddings, and special occasions</li>
<li>Statement pieces that capture attention and admiration</li>
</ul><p>These extraordinary earrings embody timeless elegance and luxury. The cascading design creates beautiful movement, while the rich green emeralds paired with brilliant diamonds offer an unforgettable combination of color and sparkle.</p>',
                'images' => [
                    'files/hoop3.png',
                ],
                'hover_image' => 'files/hoop3.png',
                'colors' => [],
                'sizes' => [],
                'collections' => [
                    'earrings',
                    'statement-rings',
                    'engagements',
                ],
                'rating' => 4.9,
                'reviews_count' => 18,
            ],
        ];

        return app(\App\Services\ThemeCatalogOverlay::class)->products('precious', $products);
    }

    public static function collections(): array
    {
        return app(\App\Services\ThemeCatalogOverlay::class)->collections('precious', [
            'all' => [
                'slug' => 'all',
                'title' => 'Products',
                'description' => 'Explore our complete fine jewelry collection—crafted with ethically sourced diamonds, luminous pearls, and timeless precious metals.',
                'image' => 'collections/IMG_0812.jpg',
            ],
            'anniversaries' => [
                'slug' => 'anniversaries',
                'title' => 'Anniversaries',
                'description' => 'Discover our curated Anniversaries collection featuring handcrafted necklaces, rings, earrings, and bracelets.',
                'image' => 'collections/beautiful-golden-jewelry-with-jem-red-velvet-background.jpg',
            ],
            'birthday-gifts' => [
                'slug' => 'birthday-gifts',
                'title' => 'Birthday Gifts',
                'description' => 'Discover our curated Birthday Gifts collection featuring handcrafted necklaces, rings, earrings, and bracelets.',
                'image' => 'collections/gold-ring-cute-with-diamonds-cubic-zirconia-emeralds-precious-stones-background-brown.jpg',
            ],
            'bracelets' => [
                'slug' => 'bracelets',
                'title' => 'Bracelets',
                'description' => 'Discover our curated Bracelets collection featuring handcrafted necklaces, rings, earrings, and bracelets.',
                'image' => 'collections/IMG_0718.png',
            ],
            'earrings' => [
                'slug' => 'earrings',
                'title' => 'Earrings',
                'description' => 'Discover our curated Earrings collection featuring handcrafted necklaces, rings, earrings, and bracelets.',
                'image' => 'collections/IMG_0503_4d44c1da-72e3-43f6-a1a2-7e41c93bb05a.png',
            ],
            'engagements' => [
                'slug' => 'engagements',
                'title' => 'Engagements',
                'description' => 'Discover our curated Engagements collection featuring handcrafted necklaces, rings, earrings, and bracelets.',
                'image' => 'collections/wedding-rings-box.jpg',
            ],
            'necklaces' => [
                'slug' => 'necklaces',
                'title' => 'Necklaces',
                'description' => 'Discover our curated Necklaces collection featuring handcrafted necklaces, rings, earrings, and bracelets.',
                'image' => 'collections/IMG_0812.jpg',
            ],
            'new-in' => [
                'slug' => 'new-in',
                'title' => 'New In',
                'description' => 'Discover our curated New In collection featuring handcrafted necklaces, rings, earrings, and bracelets.',
                'image' => 'files/Background_1.jpg',
            ],
            'rings' => [
                'slug' => 'rings',
                'title' => 'Rings',
                'description' => 'Discover our curated Rings collection featuring handcrafted necklaces, rings, earrings, and bracelets.',
                'image' => 'collections/IMG_0585.jpg',
            ],
            'statement-rings' => [
                'slug' => 'statement-rings',
                'title' => 'Statement Rings',
                'description' => 'Discover our curated Statement Rings collection featuring handcrafted necklaces, rings, earrings, and bracelets.',
                'image' => 'collections/Wedding_Bands.jpg',
            ],
            'weddings' => [
                'slug' => 'weddings',
                'title' => 'Weddings',
                'description' => 'Discover our curated Weddings collection featuring handcrafted necklaces, rings, earrings, and bracelets.',
                'image' => 'collections/weeding.jpg',
            ],
        ]);
    }

    public static function collection(string $slug): ?array
    {
        $cols = self::collections();
        return $cols[$slug] ?? null;
    }

    public static function collectionProducts(string $slug): array
    {
        $all = self::products();
        if ($slug === 'all') {
            return array_values($all);
        }
        return array_values(array_filter($all, fn (array $p) => in_array($slug, $p['collections'], true)));
    }

    public static function articles(): array
    {
        return [
            'how-to-layer-necklaces-like-a-pro' => [
                'slug' => 'how-to-layer-necklaces-like-a-pro',
                'title' => 'How to Layer Necklaces Like a Pro',
                'date' => '07 October 2025',
                'author' => 'Adorn Editorial',
                'category' => 'Jewelry Journal',
                'image' => 'articles/Blog_Image_11_a3e6bea4-6f73-420c-b2e8-2bffad9dd180.jpg',
                'excerpt' => 'Master the Art of Necklace Layering Layering necklaces is one of the most stylish ways to elevate any outfit, but it can feel intimidating if you don\'t know where to start. Wi...',
                'body_html' => '<h2>Master the Art of Necklace Layering</h2><p>Layering necklaces is one of the most stylish ways to elevate any outfit, but it can feel intimidating if you don\'t know where to start. With the right techniques and a few key pieces, you can create stunning layered looks that showcase your personal style.</p><h3>The Foundation: Start with Different Lengths</h3><p>The secret to successful necklace layering lies in varying the lengths. Here\'s your go-to guide:</p><ul>
<li>
<strong>Choker (14-16 inches):</strong> Sits close to the neck, perfect as your base layer</li>
<li>
<strong>Princess (18 inches):</strong> Falls just below the collarbone</li>
<li>
<strong>Matinee (20-24 inches):</strong> Hits at or just below the bust line</li>
<li>
<strong>Opera (28-36 inches):</strong> Falls below the bust, great for dramatic effect</li>
</ul><h3>Mix Textures and Styles</h3><p>Don\'t be afraid to combine different textures and styles:</p><ul>
<li>Pair a delicate chain with a chunky statement piece</li>
<li>Mix metals - gold, silver, and rose gold can work beautifully together</li>
<li>Combine smooth chains with textured or beaded necklaces</li>
<li>Add pendants of varying sizes for visual interest</li>
</ul><h3>The Rule of Odd Numbers</h3><p>When layering, stick to odd numbers - 3 or 5 necklaces typically look most balanced. Start with three pieces and add more as you get comfortable with the technique.</p><h3>Pro Tips for Perfect Layering</h3><p><strong>1. Start Simple:</strong> Begin with two necklaces of different lengths and gradually add more pieces.</p><p><strong>2. Consider Your Neckline:</strong> V-necks work well with longer pieces, while crew necks pair beautifully with shorter layers.</p><p><strong>3. Balance is Key:</strong> If one necklace has a large pendant, keep the others more delicate.</p><p><strong>4. Quality Matters:</strong> Invest in adjustable chains or necklace extenders to achieve perfect spacing.</p><h3>Styling for Different Occasions</h3><p><strong>Everyday Casual:</strong> Two to three delicate chains in similar metals</p><p><strong>Work Appropriate:</strong> Subtle layering with classic pieces - think pearl and gold combinations</p><p><strong>Evening Glam:</strong> Mix statement pieces with delicate chains for maximum impact</p><h3>Common Mistakes to Avoid</h3><ul>
<li>Layering necklaces that are too similar in length</li>
<li>Overcrowding your neck with too many pieces</li>
<li>Ignoring the proportions of your outfit and body type</li>
<li>Forgetting to consider the occasion</li>
</ul><p>Remember, layering necklaces is all about expressing your personal style. Start with these guidelines, but don\'t be afraid to experiment and create combinations that feel uniquely you. The most important rule? Wear what makes you feel confident and beautiful!</p>
        </div><div class="article_comment">
    <div class="article_additional_details">
      <div class="rte">
        <h4>The Importance Of Sun Protection:</h4><ul><li>Suspendisse laoreet massa nec risus pharetra, non consectetur mauris dictum.</li><li>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</li><li>Maecenas viverra quam a sapien lobortis, in rhoncus nunc rhoncus.</li><li>Morbi sed nisi consectetur, tempus metus a, euismod urna.</li><li>Vivamus convallis risus eu neque ullamcorper convallis.</li><li>Etiam consectetur augue eget enim faucibus, eu semper enim fringilla.</li><li>Nam efficitur sapien non nisi placerat, ac pellentesque diam posuere.</li><li>Nunc ornare massa sed massa commodo volutpat.</li><li>Maecenas vitae eros bibendum nunc pretium egestas.</li><li>Donec commodo lacus a quam molestie, ut sagittis nulla sagittis.</li><li>Suspendisse vitae urna eu metus facilisis hendrerit.</li><li>Vestibulum consectetur lectus efficitur molestie pretium.</li><li>Ut iaculis augue nec est tincidunt, at blandit purus malesuada.</li><li>Quisque at risus eu elit accumsan consectetur.</li><li>Sed mollis nulla vitae purus maximus malesuada.</li><li>Aliquam finibus urna tristique massa aliquam, vitae volutpat tellus convallis</li></ul>
      </div>',
            ],
            'caring-for-your-jewelry-dos-and-donts' => [
                'slug' => 'caring-for-your-jewelry-dos-and-donts',
                'title' => 'Caring for Your Jewelry: Do\'s and Don\'ts',
                'date' => '07 October 2025',
                'author' => 'Adorn Editorial',
                'category' => 'Jewelry Journal',
                'image' => 'articles/Blog_Image_9_dca77116-d610-44a0-b4ba-30e18b08dae2.jpg',
                'excerpt' => 'Your jewelry collection represents more than just beautiful accessories—it\'s an investment in pieces that hold sentimental value and can last for generations. Proper care and ...',
                'body_html' => '<p>Your jewelry collection represents more than just beautiful accessories—it\'s an investment in pieces that hold sentimental value and can last for generations. Proper care and maintenance are essential to preserve their beauty, luster, and longevity. Here\'s your comprehensive guide to keeping your precious pieces in pristine condition.</p><h2>The Essential Do\'s of Jewelry Care</h2><h3>DO Store Your Jewelry Properly</h3><p>Each piece deserves its own space to prevent scratching and tangling. Use individual pouches, lined jewelry boxes with compartments, or hang necklaces separately. Keep pieces away from direct sunlight and moisture, and consider using anti-tarnish strips for silver jewelry.</p><h3>DO Clean Your Jewelry Regularly</h3><p>Gentle, regular cleaning maintains your jewelry\'s sparkle. Use a soft-bristled toothbrush with mild soap and warm water for most pieces. For delicate items, a soft cloth is often sufficient. Professional cleaning once or twice a year can restore even the most treasured pieces to their original brilliance.</p><h3>DO Remove Jewelry Before Activities</h3><p>Take off your jewelry before swimming, exercising, cleaning, gardening, or applying beauty products. Chlorine, sweat, chemicals, and physical impact can damage both metals and gemstones. Make it a habit to put jewelry on last when getting ready and take it off first when coming home.</p><h3>DO Inspect Your Jewelry Regularly</h3><p>Check clasps, prongs, and settings monthly for signs of wear or loosening. Early detection of issues can prevent loss of stones or complete breakage. If you notice any problems, visit a professional jeweler promptly for repairs.</p><h3>DO Understand Your Gemstones</h3><p>Different gemstones require different care. While diamonds are extremely durable, pearls and opals are more delicate and require special attention. Research the specific needs of each type of stone in your collection.</p><h2>The Critical Don\'ts of Jewelry Care</h2><h3>DON\'T Use Harsh Chemicals</h3><p>Avoid bleach, ammonia, chlorine, and abrasive cleaners. These chemicals can damage metals, discolor stones, and weaken settings. Even household cleaners can be too harsh for delicate jewelry pieces.</p><h3>DON\'T Store Everything Together</h3><p>Throwing all your jewelry into one box is a recipe for disaster. Harder stones can scratch softer ones, chains can tangle, and metals can react with each other. Diamonds can scratch virtually any other material, so they need special care in storage.</p><h3>DON\'T Expose Jewelry to Extreme Temperatures</h3><p>Sudden temperature changes can cause metals to expand and contract, potentially loosening stones. Avoid leaving jewelry in hot cars, near heating vents, or in freezing conditions.</p><h3>DON\'T Wear Jewelry in Water</h3><p>Remove jewelry before showering, swimming, or doing dishes. Water can damage certain stones, cause metals to tarnish, and weaken adhesives used in some jewelry construction.</p><h3>DON\'T Ignore Professional Maintenance</h3><p>Skipping professional cleanings and inspections can lead to costly repairs or irreversible damage. Professional jewelers have specialized tools and expertise to properly maintain your pieces.</p><h2>Special Care for Different Types of Jewelry</h2><h3>Gold Jewelry</h3><p>Gold is relatively low-maintenance but can scratch easily. Clean with mild soap and water, and store separately to prevent scratching. Higher karat gold is softer and requires more careful handling.</p><h3>Silver Jewelry</h3><p>Silver tarnishes naturally when exposed to air and moisture. Use anti-tarnish cloths and strips, and clean regularly with silver-specific cleaners. Store in airtight containers when possible.</p><h3>Pearl Jewelry</h3><p>Pearls are organic and require special care. Wipe with a soft, damp cloth after wearing, store separately from other jewelry, and restring periodically. Avoid contact with perfumes, hairsprays, and cosmetics.</p><h3>Diamond Jewelry</h3><p>While diamonds are the hardest natural substance, their settings can be delicate. Clean regularly to maintain brilliance, and have prongs checked annually to ensure stones are secure.</p><h2>Creating a Jewelry Care Routine</h2><p>Establish daily habits that protect your investment:</p><ul>
<li>Put jewelry on after applying makeup, perfume, and hair products</li>
<li>Remove jewelry before bed and store properly</li>
<li>Wipe pieces with a soft cloth after wearing</li>
<li>Schedule annual professional cleanings and inspections</li>
<li>Keep a jewelry care kit with appropriate cleaning supplies</li>
</ul><p>Remember, proper jewelry care is an investment in preserving both the monetary and sentimental value of your pieces. With consistent care and attention, your jewelry can maintain its beauty and continue to bring you joy for years to come. When in doubt, consult with a professional jeweler who can provide specific guidance for your unique pieces.</p>
        </div><div class="article_comment">
    <div class="article_additional_details">
      <div class="rte">
        <h4>The Importance Of Sun Protection:</h4><ul><li>Suspendisse laoreet massa nec risus pharetra, non consectetur mauris dictum.</li><li>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</li><li>Maecenas viverra quam a sapien lobortis, in rhoncus nunc rhoncus.</li><li>Morbi sed nisi consectetur, tempus metus a, euismod urna.</li><li>Vivamus convallis risus eu neque ullamcorper convallis.</li><li>Etiam consectetur augue eget enim faucibus, eu semper enim fringilla.</li><li>Nam efficitur sapien non nisi placerat, ac pellentesque diam posuere.</li><li>Nunc ornare massa sed massa commodo volutpat.</li><li>Maecenas vitae eros bibendum nunc pretium egestas.</li><li>Donec commodo lacus a quam molestie, ut sagittis nulla sagittis.</li><li>Suspendisse vitae urna eu metus facilisis hendrerit.</li><li>Vestibulum consectetur lectus efficitur molestie pretium.</li><li>Ut iaculis augue nec est tincidunt, at blandit purus malesuada.</li><li>Quisque at risus eu elit accumsan consectetur.</li><li>Sed mollis nulla vitae purus maximus malesuada.</li><li>Aliquam finibus urna tristique massa aliquam, vitae volutpat tellus convallis</li></ul>
      </div>',
            ],
            'a-guide-to-choosing-the-perfect-jewelry-gift' => [
                'slug' => 'a-guide-to-choosing-the-perfect-jewelry-gift',
                'title' => 'A Guide to Choosing the Perfect Jewelry Gift',
                'date' => '07 October 2025',
                'author' => 'Adorn Editorial',
                'category' => 'Jewelry Journal',
                'image' => 'articles/Blog_Image_3_41c168fd-2385-4be2-a1b6-df4ef45dd5b3.jpg',
                'excerpt' => 'Selecting the perfect piece of jewelry as a gift can feel overwhelming, but with the right guidance, you can find something truly special that will be treasured for years to c...',
                'body_html' => '<p>Selecting the perfect piece of jewelry as a gift can feel overwhelming, but with the right guidance, you can find something truly special that will be treasured for years to come. Whether you\'re shopping for a birthday, anniversary, holiday, or just because, this comprehensive guide will help you navigate the world of jewelry gifting with confidence.</p><h2>Know Your Recipient</h2><p>The key to choosing the perfect jewelry gift lies in understanding the recipient\'s personal style and preferences. Pay attention to what they currently wear—do they prefer gold or silver? Bold statement pieces or delicate, minimalist designs? Classic styles or trendy pieces? Take note of their existing jewelry collection to ensure your gift will complement their taste.</p><h2>Consider the Occasion</h2><p>Different occasions call for different types of jewelry gifts:</p><ul>
<li>
<strong>Anniversaries:</strong> Classic pieces like diamond earrings, tennis bracelets, or eternity rings</li>
<li>
<strong>Birthdays:</strong> Birthstone jewelry or pieces featuring their favorite gemstone</li>
<li>
<strong>Graduations:</strong> Timeless pieces like pearl necklaces or elegant watches</li>
<li>
<strong>Holidays:</strong> Festive pieces or items from their wishlist</li>
<li>
<strong>Just Because:</strong> Something personal that reflects their unique style</li>
</ul><h2>Understanding Quality and Materials</h2><p>When investing in jewelry as a gift, quality matters. Look for pieces made from precious metals like gold, silver, or platinum. For gemstones, consider the four Cs: cut, color, clarity, and carat weight. Don\'t forget to check for proper hallmarks and certifications that guarantee authenticity and quality.</p><h2>Budget-Friendly Options That Don\'t Compromise Style</h2><p>Beautiful jewelry doesn\'t always require a large budget. Consider these options:</p><ul>
<li>Sterling silver pieces with cubic zirconia or semi-precious stones</li>
<li>Gold-plated or gold-filled jewelry for the look of gold at a fraction of the cost</li>
<li>Vintage or antique pieces that offer unique character</li>
<li>Personalized jewelry with engravings or birthstones</li>
</ul><h2>Popular Gift Categories</h2><h3>Necklaces</h3><p>From delicate chains to statement pendants, necklaces are versatile gifts that suit most personal styles. Consider layering pieces for the trendy recipient or classic solitaire pendants for timeless appeal.</p><h3>Earrings</h3><p>Earrings are often considered the safest jewelry gift since they don\'t require sizing. Studs are perfect for everyday wear, while hoops and drops add elegance for special occasions.</p><h3>Bracelets</h3><p>From tennis bracelets to charm bracelets, these pieces can be both meaningful and beautiful. Consider adjustable options to ensure the perfect fit.</p><h3>Rings</h3><p>While rings require careful sizing, they can be incredibly meaningful gifts. Consider stackable rings, cocktail rings, or pieces for fingers other than the ring finger to avoid sizing issues.</p><h2>Personalization Makes It Special</h2><p>Adding a personal touch can transform any piece of jewelry into a treasured keepsake. Consider engraving initials, dates, or meaningful messages. Birthstone jewelry, zodiac-inspired pieces, or custom designs can make your gift truly one-of-a-kind.</p><h2>Presentation Matters</h2><p>The way you present your jewelry gift is almost as important as the piece itself. Invest in beautiful packaging, include a heartfelt note explaining why you chose that particular piece, and consider the timing and setting of your gift-giving moment.</p><h2>Final Tips for Success</h2><ul>
<li>When in doubt, choose classic over trendy</li>
<li>Keep receipts and gift receipts for exchanges</li>
<li>Consider professional gift wrapping services</li>
<li>Don\'t be afraid to ask for help from jewelry professionals</li>
<li>Remember that the thought behind the gift matters most</li>
</ul><p>Choosing the perfect jewelry gift is an art that combines thoughtfulness, observation, and a touch of intuition. By considering your recipient\'s style, the occasion, and your budget, you can select a piece that will bring joy and create lasting memories. Remember, the most precious gift is one given with love and careful consideration.</p>
        </div><div class="article_comment">
    <div class="article_additional_details">
      <div class="rte">
        <h4>The Importance Of Sun Protection:</h4><ul><li>Suspendisse laoreet massa nec risus pharetra, non consectetur mauris dictum.</li><li>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</li><li>Maecenas viverra quam a sapien lobortis, in rhoncus nunc rhoncus.</li><li>Morbi sed nisi consectetur, tempus metus a, euismod urna.</li><li>Vivamus convallis risus eu neque ullamcorper convallis.</li><li>Etiam consectetur augue eget enim faucibus, eu semper enim fringilla.</li><li>Nam efficitur sapien non nisi placerat, ac pellentesque diam posuere.</li><li>Nunc ornare massa sed massa commodo volutpat.</li><li>Maecenas vitae eros bibendum nunc pretium egestas.</li><li>Donec commodo lacus a quam molestie, ut sagittis nulla sagittis.</li><li>Suspendisse vitae urna eu metus facilisis hendrerit.</li><li>Vestibulum consectetur lectus efficitur molestie pretium.</li><li>Ut iaculis augue nec est tincidunt, at blandit purus malesuada.</li><li>Quisque at risus eu elit accumsan consectetur.</li><li>Sed mollis nulla vitae purus maximus malesuada.</li><li>Aliquam finibus urna tristique massa aliquam, vitae volutpat tellus convallis</li></ul>
      </div>',
            ],
            'top-jewelry-trends-every-woman-should-know' => [
                'slug' => 'top-jewelry-trends-every-woman-should-know',
                'title' => 'Top Jewelry Trends Every Woman Should Know',
                'date' => '07 October 2025',
                'author' => 'Adorn Editorial',
                'category' => 'Jewelry Journal',
                'image' => 'articles/Blog_Image_7.jpg',
                'excerpt' => 'Jewelry has always been a powerful form of self-expression, and this season brings exciting new trends that every fashion-forward woman should embrace. From statement pieces t...',
                'body_html' => '<p>Jewelry has always been a powerful form of self-expression, and this season brings exciting new trends that every fashion-forward woman should embrace. From statement pieces to delicate everyday wear, here are the top jewelry trends that are defining modern style.</p>
<h2>1. Layered Necklaces</h2>
<p>The art of layering necklaces continues to dominate the jewelry scene. Mix different lengths, textures, and styles to create a personalized look that\'s uniquely yours. Start with a delicate chain close to your neck and add longer pieces with pendants or charms.</p>
<h2>2. Statement Chokers</h2>
<p>Bold chokers are making a major comeback, adding instant sophistication to any outfit. Whether adorned with diamonds, pearls, or intricate metalwork, a statement choker can transform a simple dress into an elegant ensemble.</p>
<h2>3. Vintage-Inspired Pieces</h2>
<p>Nostalgic designs from the Art Deco era and Victorian times are trending. Look for pieces with intricate filigree work, vintage cuts, and antique finishes that add timeless elegance to modern wardrobes.</p>
<h2>4. Colorful Gemstones</h2>
<p>Move beyond traditional diamonds and embrace vibrant gemstones. Emeralds, rubies, sapphires, and semi-precious stones like amethyst and citrine are adding pops of color to jewelry collections.</p>
<h2>5. Minimalist Gold Jewelry</h2>
<p>Clean lines and simple designs in gold continue to be popular. Thin gold bands, delicate hoops, and simple chain necklaces offer versatility and can be worn alone or layered for more impact.</p>
<h2>6. Pearl Renaissance</h2>
<p>Pearls are experiencing a modern revival. From classic strands to contemporary baroque shapes and colored varieties, pearls are being reimagined for the modern woman.</p>
<h2>7. Ear Stacking</h2>
<p>Multiple earrings in one ear create an edgy, personalized look. Mix studs, hoops, and climbers to create your own unique ear story.</p>
<p>These trends offer endless possibilities for expressing your personal style. Whether you prefer bold statement pieces or delicate everyday jewelry, there\'s a trend that will speak to your aesthetic. Remember, the best jewelry trend is the one that makes you feel confident and beautiful.</p>
        </div><div class="article_comment">
    <div class="article_additional_details">
      <div class="rte">
        <h4>The Importance Of Sun Protection:</h4><ul><li>Suspendisse laoreet massa nec risus pharetra, non consectetur mauris dictum.</li><li>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</li><li>Maecenas viverra quam a sapien lobortis, in rhoncus nunc rhoncus.</li><li>Morbi sed nisi consectetur, tempus metus a, euismod urna.</li><li>Vivamus convallis risus eu neque ullamcorper convallis.</li><li>Etiam consectetur augue eget enim faucibus, eu semper enim fringilla.</li><li>Nam efficitur sapien non nisi placerat, ac pellentesque diam posuere.</li><li>Nunc ornare massa sed massa commodo volutpat.</li><li>Maecenas vitae eros bibendum nunc pretium egestas.</li><li>Donec commodo lacus a quam molestie, ut sagittis nulla sagittis.</li><li>Suspendisse vitae urna eu metus facilisis hendrerit.</li><li>Vestibulum consectetur lectus efficitur molestie pretium.</li><li>Ut iaculis augue nec est tincidunt, at blandit purus malesuada.</li><li>Quisque at risus eu elit accumsan consectetur.</li><li>Sed mollis nulla vitae purus maximus malesuada.</li><li>Aliquam finibus urna tristique massa aliquam, vitae volutpat tellus convallis</li></ul>
      </div>',
            ],
        ];
    }

    public static function policies(): array
    {
        return [
            'privacy-policy' => [
                'slug' => 'privacy-policy',
                'title' => 'Privacy policy',
                'body_html' => '<div class="rte">
        <div>
<p>Last updated: October 10, 2025</p>
<p>Precious operates this store and website, including all related information, content, features, tools, products and services, in order to provide you, the customer, with a curated shopping experience (the "Services"). Precious is powered by Shopify, which enables us to provide the Services to you. This Privacy Policy describes how we collect, use, and disclose your personal information when you visit, use, or make a purchase or other transaction using the Services or otherwise communicate with us. If there is a conflict between our Terms of Service and this Privacy Policy, this Privacy Policy controls with respect to the collection, processing, and disclosure of your personal information.</p>
<p>Please read this Privacy Policy carefully. By using and accessing any of the Services, you acknowledge that you have read this Privacy Policy and understand the collection, use, and disclosure of your information as described in this Privacy Policy.</p>
<h2>Personal Information We Collect or Process</h2>
<p>When we use the term "personal information," we are referring to information that identifies or can reasonably be linked to you or another person. Personal information does not include information that is collected anonymously or that has been de-identified, so that it cannot identify or be reasonably linked to you. We may collect or process the following categories of personal information, including inferences drawn from this personal information, depending on how you interact with the Services, where you live, and as permitted or required by applicable law:</p>
<ul>
<li>
<strong>Contact details</strong> including your name, address, billing address, shipping address, phone number, and email address.</li>
<li>
<strong>Financial information</strong> including credit card, debit card, and financial account numbers, payment card information, financial account information, transaction details, form of payment, payment confirmation and other payment details.</li>
<li>
<strong>Account information</strong> including your username, password, security questions, preferences and settings.</li>
<li>
<strong>Transaction information</strong> including the items you view, put in your cart, add to your wishlist, or purchase, return, exchange or cancel and your past transactions.</li>
<li>
<strong>Communications with us</strong> including the information you include in communications with us, for example, when sending a customer support inquiry.</li>
<li>
<strong>Device information</strong> including information about your device, browser, or network connection, your IP address, and other unique identifiers.</li>
<li>
<strong>Usage information</strong> including information regarding your interaction with the Services, including how and when you interact with or navigate the Services.</li>
</ul>
<h2>Personal Information Sources</h2>
<p>We may collect personal information from the following sources:</p>
<ul>
<li>
<strong>Directly from you</strong> including when you create an account, visit or use the Services, communicate with us, or otherwise provide us with your personal information;</li>
<li>
<strong>Automatically through the Services</strong> including from your device when you use our products or services or visit our websites, and through the use of cookies and similar technologies;</li>
<li>
<strong>From our service providers</strong> including when we engage them to enable certain technology and when they collect or process your personal information on our behalf;</li>
<li><strong>From our partners or other third parties.</strong></li>
</ul>
<h2>How We Use Your Personal Information</h2>
<p>Depending on how you interact with us or which of the Services you use, we may use personal information for the following purposes:</p>
<ul>
<li>
<strong>Provide, Tailor, and Improve the Services.</strong> We use your personal information to provide you with the Services, including to perform our contract with you, to process your payments, to fulfill your orders, to remember your preferences and items you are interested in, to send notifications to you related to your account, to process purchases, returns, exchanges or other transactions, to create, maintain and otherwise manage your account, to arrange for shipping, to facilitate any returns and exchanges, to enable you to post reviews, and to create a customized shopping experience for you, such as recommending products related to your purchases. This may include using your personal information to better tailor and improve the Services.</li>
<li>
<strong>Marketing and Advertising.</strong> We use your personal information for marketing and promotional purposes, such as to send marketing, advertising and promotional communications by email, text message or postal mail, and to show you online advertisements for products or services on the Services or other websites, including based on items you previously have purchased or added to your cart and other activity on the Services.</li>
<li>
<strong>Security and Fraud Prevention.</strong> We use your personal information to authenticate your account, to provide a secure payment and shopping experience, detect, investigate or take action regarding possible fraudulent, illegal, unsafe, or malicious activity, protect public safety, and to secure our services. If you choose to use the Services and register an account, you are responsible for keeping your account credentials safe. We highly recommend that you do not share your username, password or other access details with anyone else.</li>
<li>
<strong>Communicating with You.</strong> We use your personal information to provide you with customer support, to be responsive to you, to provide effective services to you and to maintain our business relationship with you.</li>
<li>
<strong>Legal Reasons.</strong> We use your personal information to comply with applicable law or respond to valid legal process, including requests from law enforcement or government agencies, to investigate or participate in civil discovery, potential or actual litigation, or other adversarial legal proceedings, and to enforce or investigate potential violations of our terms or policies.</li>
</ul>
<h2>How We Disclose Personal Information</h2>
<p>In certain circumstances, we may disclose your personal information to third parties for legitimate purposes subject to this Privacy Policy. Such circumstances may include:</p>
<ul>
<li>With Shopify, vendors and other third parties who perform services on our behalf (e.g. IT management, payment processing, data analytics, customer support, cloud storage, fulfillment and shipping).</li>
<li>With business and marketing partners to provide marketing services and advertise to you. For example, we use Shopify to support personalized advertising with third-party services based on your online activity with different merchants and websites. Our business and marketing partners will use your information in accordance with their own privacy notices. Depending on where you reside, you may have a right to direct us not to share information about you to show you targeted advertisements and marketing based on your online activity with different merchants and websites. You can exercise your rights to opt-out of those uses <a href="https://adorn-preset3.myshopify.com/pages/data-sharing-opt-out"> here</a> .</li>
<li>When you direct, request us or otherwise consent to our disclosure of certain information to third parties, such as to ship you products or through your use of social media widgets or login integrations.</li>
<li>With our affiliates or otherwise within our corporate group.</li>
<li>In connection with a business transaction such as a merger or bankruptcy, to comply with any applicable legal obligations (including to respond to subpoenas, search warrants and similar requests), to enforce any applicable terms of service or policies, and to protect or defend the Services, our rights, and the rights of our users or others.</li>
</ul>
<h2>Relationship with Shopify</h2>
<p>The Services are hosted by Shopify, which collects and processes personal information about your access to and use of the Services in order to provide and improve the Services for you. Information you submit to the Services will be transmitted to and shared with Shopify as well as third parties that may be located in countries other than where you reside, in order to provide and improve the Services for you. In addition, to help protect, grow, and improve our business, we use certain Shopify enhanced features that incorporate data and information obtained from your interactions with our Store, along with other merchants and with Shopify. To provide these enhanced features, Shopify may make use of personal information collected about your interactions with our store, along with other merchants, and with Shopify. In these circumstances, Shopify is responsible for the processing of your personal information, including for responding to your requests to exercise your rights over use of your personal information for these purposes. To learn more about how Shopify uses your personal information and any rights you may have, you can visit the <a href="https://www.shopify.com/legal/privacy/app-users">Shopify Consumer Privacy Policy</a> . Depending on where you live, you may exercise certain rights with respect to your personal information here <a href="https://privacy.shopify.com/en">Shopify Privacy Portal Link</a>.</p>
<h2>Third Party Websites and Links</h2>
<p>The Services may provide links to websites or other online platforms operated by third parties. If you follow links to sites not affiliated or controlled by us, you should review their privacy and security policies and other terms and conditions. We do not guarantee and are not responsible for the privacy or security of such sites, including the accuracy, completeness, or reliability of information found on these sites. Information you provide on public or semi-public venues, including information you share on third-party social networking platforms may also be viewable by other users of the Services and/or users of those third-party platforms without limitation as to its use by us or by a third party. Our inclusion of such links does not, by itself, imply any endorsement of the content on such platforms or of their owners or operators, except as disclosed on the Services.</p>
<h2>Children\'s Data</h2>
<p>The Services are not intended to be used by children, and we do not knowingly collect any personal information about children under the age of majority in your jurisdiction. If you are the parent or guardian of a child who has provided us with their personal information, you may contact us using the contact details set out below to request that it be deleted.As of the Effective Date of this Privacy Policy, we do not have actual knowledge that we "share" or "sell" (as those terms are defined in applicable law) personal information of individuals under 16 years of age.</p>
<h2>Security and Retention of Your Information</h2>
<p>Please be aware that no security measures are perfect or impenetrable, and we cannot guarantee "perfect security." In addition, any information you send to us may not be secure while in transit. We recommend that you do not use unsecure channels to communicate sensitive or confidential information to us.</p>
<p>How long we retain your personal information depends on different factors, such as whether we need the information to maintain your account, to provide you with Services, comply with legal obligations, resolve disputes or enforce other applicable contracts and policies.</p>
<h2>Your Rights and Choices</h2>
<p>Depending on where you live, you may have some or all of the rights listed below in relation to your personal information. However, these rights are not absolute, may apply only in certain circumstances and, in certain cases, we may decline your request as permitted by law.</p>
<ul>
<li>
<strong>Right to Access / Know.</strong> You may have a right to request access to personal information that we hold about you.</li>
<li>
<strong>Right to Delete.</strong> You may have a right to request that we delete personal information we maintain about you.</li>
<li>
<strong>Right to Correct.</strong> You may have a right to request that we correct inaccurate personal information we maintain about you.</li>
<li>
<strong>Right of Portability.</strong> You may have a right to receive a copy of the personal information we hold about you and to request that we transfer it to a third party, in certain circumstances and with certain exceptions.</li>
<li>
<strong>Right to Opt out of Sale or Sharing for Targeted Advertising.</strong> Depending on where you reside, you may have a right to opt out of the "sale" or "share" of your personal information or to opt out of the processing of your personal information for purposes considered to be "targeted advertising", as defined in applicable privacy laws. You can exercise your rights to opt-out of those uses <a href="https://adorn-preset3.myshopify.com/pages/data-sharing-opt-out">here</a>. Please note that if you visit our website with the Global Privacy Control opt-out preference signal enabled, depending on where you are, we will automatically treat this as a request to opt-out for the device and browser that you use to visit the website. If we are able to associate the device sending the signal to a Shopify account, we will apply the opt out request to the account as well. To learn more about Global Privacy Control, you can visit https://globalprivacycontrol.org/. Other than the Global Privacy Control, we do not recognize other "Do Not Track" signals that may be sent from your web browser or device.</li>
<li>
<strong>Managing Communication Preferences.</strong> We may send you promotional emails, and you may opt out of receiving these at any time by using the unsubscribe option displayed in our emails to you. If you opt out, we may still send you non-promotional emails, such as those about your account or orders that you have made.</li>
</ul>
<div>
<p><strong>If you reside in the UK or European Economic Area,</strong> and subject to exceptions and limitations provided by local law, you may exercise the following rights in addition to the rights outlined above:</p>
<ul>
<li>
<strong>Objection to Processing and Restriction of Processing:</strong> You may have the right to ask us to stop or restrict our processing of personal information for certain purposes.</li>
<li>
<strong>Withdrawal of Consent:</strong> Where we rely on consent to process your personal information, you have the right to withdraw this consent. If you withdraw your consent, this will not affect the lawfulness of any processing based on your consent before its withdrawal.</li>
</ul>
</div>
<p>You may exercise any of these rights where indicated on the Services or by contacting us using the contact details provided below. To learn more about how Shopify uses your personal information and any rights you may have, including rights related to data processed by Shopify, you can visit https://privacy.shopify.com/en.</p>
<p>We will not discriminate against you for exercising any of these rights. We may need to verify your identity before we can process your requests, as permitted or required under applicable law. In accordance with applicable laws, you may designate an authorized agent to make requests on your behalf to exercise your rights. Before accepting such a request from an agent, we will require that the agent provide proof you have authorized them to act on your behalf, and we may need you to verify your identity directly with us. We will respond to your request in a timely manner as required under applicable law.</p>
<h2>Complaints</h2>
<p>If you have complaints about how we process your personal information, please contact us using the contact details provided below. Depending on where you live, you may have the right to appeal our decision by contacting us using the contact details set out below, or lodge your complaint with your local data protection authority. For the EEA, you can find a list of the responsible data protection supervisory authorities <a href="https://edpb.europa.eu/about-edpb/about-edpb/members">here</a>.</p>
<h2>International Transfers</h2>
<p>Please note that we may transfer, store and process your personal information outside the country you live in.</p>
<p>If we transfer your personal information out of the European Economic Area or the United Kingdom, we will rely on recognized transfer mechanisms like the European Commission\'s Standard Contractual Clauses, or any equivalent contracts issued by the relevant competent authority of the UK, as relevant, unless the data transfer is to a country that has been determined to provide an adequate level of protection.</p>
<h2>Changes to This Privacy Policy</h2>
<p>We may update this Privacy Policy from time to time, including to reflect changes to our practices or for other operational, legal, or regulatory reasons. We will post the revised Privacy Policy on this website, update the "Last updated" date and provide notice as required by applicable law.</p>
<h2>Contact</h2>
<p>Should you have any questions about our privacy practices or this Privacy Policy, or if you would like to exercise any of the rights available to you, please call or email us at <a href="mailto:demo@demo.com">demo@demo.com</a> For the purpose of applicable data protection laws, we are the data controller of your personal information.</p>
</div>
    </div>',
            ],
            'terms-of-service' => [
                'slug' => 'terms-of-service',
                'title' => 'Terms of service',
                'body_html' => '<div class="rte">
        <p><strong>OVERVIEW</strong> <br>Welcome to Precious! The terms “we”, “us” and “our” refer to Precious. Precious operates this store and website, including all related information, content, features, tools, products and services in order to provide you, the customer, with a curated shopping experience (the “Services”). Precious is powered by Shopify, which enables us to provide the Services to you. <br>The below terms and conditions, together with any policies referenced herein (these “Terms of Service” or “Terms”) describe your rights and responsibilities when you use the Services. <br>Please read these Terms of Service carefully, as they include important information about your legal rights and cover areas such as warranty disclaimers and limitations of liability. <br>By visiting, interacting with or using our Services, you agree to be bound by these Terms of Service and our Privacy Policy [LINK]. If you do not agree to these Terms of Service or Privacy Policy, you should not use or access our Services. <br><br><strong>SECTION 1 - ACCESS AND ACCOUNT</strong> <br>By agreeing to these Terms of Service, you represent that you are at least the age of majority in your state or province of residence, and you have given us your consent to allow any of your minor dependents to use the Services on devices you own, purchase or manage. <br>To use the Services, including accessing or browsing our online stores or purchasing any of the products or services we offer, you may be asked to provide certain information, such as your email address, billing, payment, and shipping information. You represent and warrant that all the information you provide in our stores is correct, current and complete and that you have all rights necessary to provide this information. <br>You are solely responsible for maintaining the security of your account credentials and for all of your account activity. You may not transfer, sell, assign, or license your account to any other person. <br><br><strong>SECTION 2 - OUR PRODUCTS</strong> <br>We have made every effort to provide an accurate representation of our products and services in our online stores. However, please note that colors or product appearance may differ from how they may appear on your screen due to the type of device you use to access the store and your device settings and configuration. <br>We do not warrant that the appearance or quality of any products or services purchased by you will meet your expectations or be the same as depicted or rendered in our online stores. <br>All descriptions of products are subject to change at any time without notice at our sole discretion. We reserve the right to discontinue any product at any time and may limit the quantities of any products that we offer to any person, geographic region or jurisdiction, on a case-by-case basis. <br><br><strong>SECTION 3 - ORDERS</strong> <br>When you place an order, you are making an offer to purchase. Precious reserves the right to accept or decline your order for any reason at its discretion. Your order is not accepted until Preciousconfirms acceptance. We must receive and process your payment before your order is accepted. Please review your order carefully before submitting, as Precious may be unable to accommodate cancellation requests after an order is accepted. In the event that we do not accept, make a change to, or cancel an order, we will attempt to notify you by contacting the e‑mail, billing address, and/or phone number provided at the time the order was made. <br>Your purchases are subject to return or exchange solely in accordance with our Refund Policy [LINK]. <br>You represent and warrant that your purchases are for your own personal or household use and not for commercial resale or export. <br><br><strong>SECTION 4 - PRICES AND BILLING</strong> <br>Prices, discounts and promotions are subject to change without notice. The price charged for a product or service will be the price in effect at the time the order is placed and will be set out in your order confirmation email. Unless otherwise expressly stated, posted prices do not include taxes, shipping, handling, customs or import charges. <br>Prices posted in our online stores may be different from prices offered in physical stores or in online or other stores operated by third parties. We may offer, from time to time, promotions on the Services that may affect pricing and that are governed by terms and conditions separate from these Terms. If there is a conflict between the terms for a promotion and these Terms, the promotion terms will govern. <br>You agree to provide current, complete and accurate purchase, payment and account information for all purchases made at our stores. You agree to promptly update your account and other information, including your email address, credit card numbers and expiration dates, so that we can complete your transactions and contact you as needed. <br>You represent and warrant that (i) the credit card information you provide is true, correct, and complete, (ii) you are duly authorized to use such credit card for the purchase, (iii) charges incurred by you will be honored by your credit card company, and (iv) you will pay charges incurred by you at the posted prices, including shipping and handling charges and all applicable taxes, if any. <br><br><strong>SECTION 5 - SHIPPING AND DELIVERY</strong> <br>We are not liable for shipping and delivery delays. All delivery times are estimates only and are not guaranteed. We are not responsible for delays caused by shipping carriers, customs processing, or events outside our control. Once we transfer products to the carrier, title and risk of loss passes to you. <br><br><strong>SECTION 6 - INTELLECTUAL PROPERTY</strong> <br>Our Services, including but not limited to all trademarks, brands, text, displays, images, graphics, product reviews, video, and audio, and the design, selection, and arrangement thereof, are owned by Precious, its affiliates or licensors and are protected by U.S. and foreign patent, copyright and other intellectual property laws. <br>These Terms permit you to use the Services for your personal, non-commercial use only. You must not reproduce, distribute, modify, create derivative works of, publicly display, publicly perform, republish, download, store, or transmit any of the material on the Services without our prior written consent. Except as expressly provided herein, nothing in these Terms grants or shall be construed as granting a license or other rights to you under any patent, trademark, copyright, or other intellectual property of Precious, Shopify or any third party. Unauthorized use of the Services may be a violation of federal and state intellectual property laws. All rights not expressly granted herein are reserved by Precious. <br>Precious names, logos, product and service names, designs, and slogans are trademarks of Precious or its affiliates or licensors. You must not use such trademarks without the prior written permission of Precious. Shopify’s name, logo, product and service names, designs and slogans are trademarks of Shopify. All other names, logos, product and service names, designs, and slogans on the Services are the trademarks of their respective owners. <br><br><strong>SECTION 7 - OPTIONAL TOOLS</strong> <br>You may be provided with access to customer tools offered by third parties as part of the Services, which we neither monitor nor have any control nor input. <br>You acknowledge and agree that we provide access to such tools “as is” and “as available” without any warranties, representations or conditions of any kind and without any endorsement. We shall have no liability whatsoever arising from or relating to your use of optional third-party tools. <br>Any use by you of the optional tools offered through the site is entirely at your own risk and discretion and you should ensure that you are familiar with and approve of the terms on which tools are provided by the relevant third-party provider(s). <br>We may also, in the future, offer new features through the Services (including the release of new tools and resources). Such new features shall also be deemed part of the Services and are subject to these Terms of Service. <br><br><strong>SECTION 8 - THIRD-PARTY LINKS</strong> <br>The Services may contain materials and hyperlinks to websites provided or operated by third parties (including any embedded third party functionality). We are not responsible for examining or evaluating the content or accuracy of any third-party materials or websites you choose to access. If you decide to leave the Services to access these materials or third party sites, you do so at your own risk. <br>We are not liable for any harm or damages related to your access of any third-party websites, or your purchase or use of any products, services, resources, or content on any third-party websites. Please review carefully the third-party\'s policies and practices and make sure you understand them before you engage in any transaction. Complaints, claims, concerns, or questions regarding third-party products and services should be directed to the third-party. <br><br><strong>SECTION 9 - RELATIONSHIP WITH SHOPIFY</strong> <br>[NOTE TO MERCHANT: This section accurately characterizes Shopify’s relationship with your store and should not be removed or modified.] <br>Precious is powered by Shopify, which enables us to provide the Services to you. However, any sales and purchases you make in our Store are made directly with Precious. By using the Services, you acknowledge and agree that Shopify is not responsible for any aspect of any sales between you and Precious, including any injury, damage, or loss resulting from purchased products and services. You hereby expressly release Shopify and its affiliates from all claims, damages, and liabilities arising from or related to your purchases and transactions with Precious. <br><br><strong>SECTION 10 - PRIVACY POLICY</strong> <br>All personal information we collect through the Services is subject to our Privacy Policy, which can be viewed here [LINK], and certain personal information may be subject to Shopify’s Privacy Policy, which can be viewed <a href="https://www.shopify.com/legal/privacy/app-users">here</a>. By using the Services, you acknowledge that you have read these privacy policies. <br>Because the Services are hosted by Shopify, Shopify collects and processes personal information about your access to and use of the Services in order to provide and improve the Services for you. Information you submit to the Services will be transmitted to and shared with Shopify as well as third parties that may be located in other countries than where you reside, in order to provide services to you. Review our privacy policy [LINK] for more details on how we, Shopify, and our partners use your personal information. <br><br><strong>SECTION 11 - FEEDBACK</strong> <br>If you submit, upload, post, email, or otherwise transmit any ideas, suggestions, feedback, reviews, proposals, plans, or other content (collectively, “Feedback”), you grant us a perpetual, worldwide, sublicensable, royalty-free license to use, reproduce, modify, publish, distribute and display such Feedback in any medium for any purpose, including for commercial use. We may, for example, use our rights under this license to operate, provide, evaluate, enhance, improve and promote the Services and to perform our obligations and exercise our rights under the Terms of Service. <br>You also represent and warrant that: (i) you own or have all necessary rights to all Feedback; (ii) you have disclosed any compensation or incentives received in connection with your submission of Feedback; and (iii) your Feedback will comply with these Terms. We are and shall be under no obligation (1) to maintain your Feedback in confidence; (2) to pay compensation for your Feedback; or (3) to respond to your Feedback. <br>We may, but have no obligation to, monitor, edit or remove Feedback that we determine in our sole discretion to be unlawful, offensive, threatening, libelous, defamatory, pornographic, obscene or otherwise objectionable or violates any party’s intellectual property or these Terms of Service. <br>You agree that your Feedback will not violate any right of any third-party, including copyright, trademark, privacy, personality or other personal or proprietary right. You further agree that your Feedback will not contain libelous or otherwise unlawful, abusive or obscene Feedback, or contain any computer virus or other malware that could in any way affect the operation of the Services or any related website. You may not use a false email address, pretend to be someone other than yourself, or otherwise mislead us or third-parties as to the origin of any Feedback. You are solely responsible for any Feedback you make and its accuracy. We take no responsibility and assume no liability for any Feedback posted by you or any third-party. <br><br><strong>SECTION 12 - ERRORS, INACCURACIES AND OMISSIONS</strong> <br>Occasionally there may be information on or in the Services that contain typographical errors, inaccuracies or omissions that may relate to product descriptions, pricing, promotions, offers, product shipping charges, transit times and availability. We reserve the right to correct any errors, inaccuracies or omissions, and to change or update information or cancel orders if any information is inaccurate at any time without prior notice (including after you have submitted your order). <br><br><strong>SECTION 13 - PROHIBITED USES</strong> <br>You may access and use the Services for lawful purposes only. You may not access or use the Services, directly or indirectly: (a) for any unlawful or malicious purpose; (b) to violate any international, federal, provincial or state regulations, rules, laws, or local ordinances; (c) to infringe upon or violate our intellectual property rights or the intellectual property rights of others; (d) to harass, abuse, insult, harm, defame, slander, disparage, intimidate, or harm any of our employees or any other person; (e) to transmit false or misleading information; (f) to send, knowingly receive, upload, download, use, or re-use any material that does not comply with the these Terms; (g) to transmit, or procure the sending of, any advertising or promotional material, including any “junk mail,” “chain letter,” “spam,” or any other similar solicitation; (h) to impersonate or attempt to impersonate any other person or entity; or (i) to engage in any other conduct that restricts or inhibits anyone\'s use or enjoyment of the Services, or which, as determined by us, may harm Precious, Shopify or users of the Services, or expose them to liability. <br>In addition, you agree not to: (a) upload or transmit viruses or any other type of malicious code that will or may be used in any way that will affect the functionality or operation of the Services; (b) reproduce, duplicate, copy, sell, resell or exploit any portion of the Services; (c) collect or track the personal information of others; (d) spam, phish, pharm, pretext, spider, crawl, or scrape; or (e) interfere with or circumvent the security features of the Services or any related website, other websites, or the Internet. We reserve the right to suspend, disable, or terminate your account at any time, without notice, if we determine that you have violated any part of these Terms. <br><br><strong>SECTION 14 - TERMINATION</strong> <br>We may terminate this agreement or your access to the Services (or any part thereof) in our sole discretion at any time without notice, and you will remain liable for all amounts due up to and including the date of termination. <br>The following sections will continue to apply following any termination: Intellectual Property, Feedback, Termination, Disclaimer of Warranties, Limitation of Liability, Indemnification, Severability, Waiver; Entire Agreement, Assignment, Governing Law, Privacy Policy, and any other provisions that by their nature should survive termination. <br><br><strong>SECTION 15 - DISCLAIMER OF WARRANTIES</strong> <br>The information presented on or through the Services is made available solely for general information purposes. We do not warrant the accuracy, completeness, or usefulness of this information. Any reliance you place on such information is strictly at your own risk. We disclaim all liability and responsibility arising from any reliance placed on such materials by you or any other visitor to the Services, or by anyone who may be informed of any of its contents. <br>EXCEPT AS EXPRESSLY STATED BY Precious, THE SERVICES AND ALL PRODUCTS OFFERED THROUGH THE SERVICES ARE PROVIDED \'AS IS\' AND \'AS AVAILABLE\' FOR YOUR USE, WITHOUT ANY REPRESENTATION, WARRANTIES OR CONDITIONS OF ANY KIND, EITHER EXPRESS OR IMPLIED, INCLUDING ALL IMPLIED WARRANTIES OR CONDITIONS OF MERCHANTABILITY, MERCHANTABLE QUALITY, FITNESS FOR A PARTICULAR PURPOSE, DURABILITY, TITLE, AND NON-INFRINGEMENT. WE DO NOT GUARANTEE, REPRESENT OR WARRANT THAT YOUR USE OF THE SERVICES WILL BE UNINTERRUPTED, TIMELY, SECURE OR ERROR-FREE. SOME JURISDICTIONS LIMIT OR DO NOT ALLOW THE DISCLAIMER OF IMPLIED OR OTHER WARRANTIES SO THE ABOVE DISCLAIMER MAY NOT APPLY TO YOU. <br><br><strong>SECTION 16 - LIMITATION OF LIABILITY</strong> <br>TO THE FULLEST EXTENT PROVIDED BY LAW, IN NO CASE SHALL Precious, OUR PARTNERS, DIRECTORS, OFFICERS, EMPLOYEES, AFFILIATES, AGENTS, CONTRACTORS, SERVICE PROVIDERS OR LICENSORS, OR THOSE OF SHOPIFY AND ITS AFFILIATES, BE LIABLE FOR ANY INJURY, LOSS, CLAIM, OR ANY DIRECT, INDIRECT, INCIDENTAL, PUNITIVE, SPECIAL, OR CONSEQUENTIAL DAMAGES OF ANY KIND, INCLUDING, WITHOUT LIMITATION, LOST PROFITS, LOST REVENUE, LOST SAVINGS, LOSS OF DATA, REPLACEMENT COSTS, OR ANY SIMILAR DAMAGES, WHETHER BASED IN CONTRACT, TORT (INCLUDING NEGLIGENCE), STRICT LIABILITY OR OTHERWISE, ARISING FROM YOUR USE OF ANY OF THE SERVICES OR ANY PRODUCTS PROCURED USING THE SERVICES, OR FOR ANY OTHER CLAIM RELATED IN ANY WAY TO YOUR USE OF THE SERVICES OR ANY PRODUCT, INCLUDING, BUT NOT LIMITED TO, ANY ERRORS OR OMISSIONS IN ANY CONTENT, OR ANY LOSS OR DAMAGE OF ANY KIND INCURRED AS A RESULT OF THE USE OF THE SERVICES OR ANY CONTENT (OR PRODUCT) POSTED, TRANSMITTED, OR OTHERWISE MADE AVAILABLE VIA THE SERVICES, EVEN IF ADVISED OF THEIR POSSIBILITY. <br><br><strong>SECTION 17 - INDEMNIFICATION</strong> <br>You agree to indemnify, defend and hold harmless Precious, Shopify, and our affiliates, partners, officers, directors, employees, agents, contractors, licensors, and service providers from any losses, damages, liabilities or claims, including reasonable attorneys’ fees, payable to any third party due to or arising out of (1) your breach of these Terms of Service or the documents they incorporate by reference, (2) your violation of any law or the rights of a third party, or (3) your access to and use of the Services. <br>We will notify you of any indemnifiable claim, provided that a failure to promptly notify will not relieve you of your obligations unless you are materially prejudiced. We may control the defense and settlement of such claim at your expense, including choice of counsel, but will not settle any claim requiring non-monetary obligations from you without your consent (not to be unreasonably withheld). You will cooperate in the defense of indemnified claims, including by providing relevant documents. <br><br><strong>SECTION 18 - SEVERABILITY</strong> <br>In the event that any provision of these Terms of Service is determined to be unlawful, void or unenforceable, such provision shall nonetheless be enforceable to the fullest extent permitted by applicable law, and the unenforceable portion shall be deemed to be severed from these Terms of Service, such determination shall not affect the validity and enforceability of any other remaining provisions. <br><br><strong>SECTION 19 - WAIVER; ENTIRE AGREEMENT</strong> <br>The failure of us to exercise or enforce any right or provision of these Terms of Service shall not constitute a waiver of such right or provision. <br>These Terms of Service and any policies or operating rules posted by us on this site or in respect to the Service constitutes the entire agreement and understanding between you and us and governs your use of the Service, superseding any prior or contemporaneous agreements, communications and proposals, whether oral or written, between you and us (including, but not limited to, any prior versions of the Terms of Service). <br>Any ambiguities in the interpretation of these Terms of Service shall not be construed against the drafting party. <br><br><strong>SECTION 20 - ASSIGNMENT</strong> <br>You may not delegate, transfer or assign this Agreement or any of your rights or obligations under these Terms without our prior written consent, and any such attempt will be null and void. We may transfer, assign, or delegate these Terms and our rights and obligations without consent or notice to you. <br><br><strong>SECTION 21 - GOVERNING LAW</strong> <br>These Terms of Service and any separate agreements whereby we provide you Services shall be governed by and construed in accordance with the federal and state or territorial courts in the jurisdiction where Precious is headquartered. You and Precious consent to venue and personal jurisdiction in such courts. <br><br><strong>SECTION 22 - HEADINGS</strong> <br>The headings used in this agreement are included for convenience only and will not limit or otherwise affect these Terms. <br><br><strong>SECTION 23 - CHANGES TO TERMS OF SERVICE</strong> <br>You can review the most current version of the Terms of Service at any time on this page. <br>We reserve the right, in our sole discretion, to update, change, or replace any part of these Terms of Service by posting updates and changes to our website. It is your responsibility to check our website periodically for changes. We will notify you of any material changes to these Terms in accordance with applicable law, and such changes will be effective on the date specified in the notice. Your continued use of or access to the Services following the posting of any changes to these Terms of Service constitutes acceptance of those changes. <br><br></p>
    </div>',
            ],
            'refund-policy' => [
                'slug' => 'refund-policy',
                'title' => 'Refund policy',
                'body_html' => '<div class="rte">
        <p>We have a 30-day return policy, which means you have 30 days after receiving your item to request a return. <br><br>To be eligible for a return, your item must be in the same condition that you received it, unworn or unused, with tags, and in its original packaging. You’ll also need the receipt or proof of purchase. <br><br>To start a return, you can contact us at <span> </span><a href="mailto:demo@demo.com">demo@demo.com</a>. Please note that returns will need to be sent to the following address:<br><br>If your return is accepted, we’ll send you a return shipping label, as well as instructions on how and where to send your package. Items sent back to us without first requesting a return will not be accepted. <br><br>You can always contact us for any return question at <span> </span><a href="mailto:demo@demo.com">demo@demo.com</a><br></p>
<p><br></p>
<p><strong>Damages and issues</strong> <br>Please inspect your order upon reception and contact us immediately if the item is defective, damaged or if you receive the wrong item, so that we can evaluate the issue and make it right.</p>
<p><br></p>
<p><strong>Exceptions / non-returnable items</strong> <br>Certain types of items cannot be returned, like perishable goods (such as food, flowers, or plants), custom products (such as special orders or personalized items), and personal care goods (such as beauty products). We also do not accept returns for hazardous materials, flammable liquids, or gases. Please get in touch if you have questions or concerns about your specific item. <br><br>Unfortunately, we cannot accept returns on sale items or gift cards.</p>
<p><br></p>
<p><strong>Exchanges</strong> <br>The fastest way to ensure you get what you want is to return the item you have, and once the return is accepted, make a separate purchase for the new item.</p>
<p><br></p>
<p><strong>European Union 14 day cooling off period</strong> <br>Notwithstanding the above, if the merchandise is being shipped into the European Union, you have the right to cancel or return your order within 14 days, for any reason and without a justification. As above, your item must be in the same condition that you received it, unworn or unused, with tags, and in its original packaging. You’ll also need the receipt or proof of purchase.</p>
<p><br></p>
<p><strong>Refunds</strong> <br>We will notify you once we’ve received and inspected your return, and let you know if the refund was approved or not. If approved, you’ll be automatically refunded on your original payment method within 10 business days. Please remember it can take some time for your bank or credit card company to process and post the refund too. <br>If more than 15 business days have passed since we’ve approved your return, please contact us at <span> </span><a href="mailto:demo@demo.com">demo@demo.com</a></p>
    </div>',
            ],
        ];
    }

    public static function policy(string $slug): ?array
    {
        $all = self::policies();
        return $all[$slug] ?? null;
    }

    public static function announcements(): array
    {
        return [
            'Free Shipping on Orders Above $99',
            'Easy 14-Day Returns',
        ];
    }

    public static function heroSlides(): array
    {
        return [
            [
                'heading' => 'Timeless Jewelry, Modern Elegance',
                'text' => 'Discover pieces that blend classic beauty with contemporary design.',
                'desktop_image' => 'files/Background.jpg',
                'mobile_image' => 'files/Mobile_Banner.png',
                'max_width' => '410px',
                'buttons' => [
                    ['label' => 'Shop New Arrivals', 'collection' => 'new-in', 'style' => 'primary'],
                    ['label' => 'Explore Collections', 'route' => 'collections', 'style' => 'outline'],
                ],
            ],
            [
                'heading' => 'Necklaces that Define Elegance',
                'text' => 'Adorn yourself with necklaces that capture timeless beauty and modern grace.',
                'desktop_image' => 'files/Background_1.jpg',
                'mobile_image' => 'files/Background_1_0a0040ba-eab5-41c1-b9e7-3e9ba9e74e5e.jpg',
                'max_width' => '410px',
                'buttons' => [
                    ['label' => 'Shop Necklaces', 'collection' => 'necklaces', 'style' => 'primary'],
                ],
            ],
            [
                'heading' => 'Earrings that Sparkle with Style',
                'text' => 'Elevate your look with earrings that combine timeless elegance and contemporary design.',
                'desktop_image' => 'files/Background_2.jpg',
                'mobile_image' => 'files/Background_2_4641e927-1719-4f07-8671-13d3c3528717.jpg',
                'max_width' => '440px',
                'buttons' => [
                    ['label' => 'Shop Earrings', 'collection' => 'earrings', 'style' => 'primary'],
                ],
            ],
        ];
    }

    public static function primaryCollections(): array
    {
        return [
            ['title' => 'Necklaces', 'slug' => 'necklaces', 'image' => 'files/IMG_0812.jpg'],
            ['title' => 'Rings', 'slug' => 'rings', 'image' => 'files/IMG_0585.jpg'],
            ['title' => 'Earrings', 'slug' => 'earrings', 'image' => 'files/IMG_0503.png'],
            ['title' => 'Bracelets', 'slug' => 'bracelets', 'image' => 'files/Image.jpg'],
        ];
    }

    public static function expandingCollections(): array
    {
        return [
            ['eyebrow' => 'Curated Sparkle', 'title' => 'Engagement', 'slug' => 'engagements', 'image' => 'files/wedding-rings-box.jpg'],
            ['eyebrow' => 'New Arrival', 'title' => 'Weddings', 'slug' => 'weddings', 'image' => 'files/weeding.jpg'],
            ['eyebrow' => 'Meaningful Treasures', 'title' => 'Birthday Gifts', 'slug' => 'birthday-gifts', 'image' => 'files/gold-ring-cute-with-diamonds-cubic-zirconia-emeralds-precious-stones-background-brown.jpg'],
            ['eyebrow' => 'Celebrate Milestones', 'title' => 'Anniversaries', 'slug' => 'anniversaries', 'image' => 'files/beautiful-golden-jewelry-with-jem-red-velvet-background.jpg'],
        ];
    }

    public static function collectionTabs(): array
    {
        return [
            'new-in' => [
                'label' => 'New In',
                'slugs' => [
                    'rings', 'bracletes', 'classic-pearl-drop-earrings', 'aurora-pearl-necklaces',
                    'earings', 'stylish-golden-diamond-cluster-ring', 'classic-diamond-engagement-ring',
                    'silver-bracelet', 'diamond-bracelet', 'diamond-earrings', 'blue-diamond-necklaces',
                    'silver-crystal-bracelet', 'elegant-ruby-diamond-statement-necklace',
                    'classic-solitaire-diamond-ring', 'blue-crystal-bracelet', 'bracelets', 'necklaces',
                ],
            ],
            'bracelets' => [
                'label' => 'Bracelets',
                'slugs' => ['bracletes', 'bracelets', 'silver-crystal-bracelet', 'blue-crystal-bracelet', 'diamond-bracelet'],
            ],
            'rings' => [
                'label' => 'Rings',
                'slugs' => ['rings', 'stylish-golden-diamond-cluster-ring', 'classic-diamond-engagement-ring', 'classic-solitaire-diamond-ring', 'earings'],
            ],
        ];
    }

    public static function subcollectionTabs(): array
    {
        return [
            'rings' => [
                'label' => 'Rings',
                'items' => [
                    ['title' => 'Engagement Rings', 'subtitle' => 'Celebrate Forever', 'slug' => 'engagements', 'image' => 'files/Rings_Subcollection_1.png'],
                    ['title' => 'Wedding Bands', 'subtitle' => 'Timeless Symbols of Love', 'slug' => 'weddings', 'image' => 'files/Rings_Subcollection_3.png'],
                    ['title' => 'Diamond Rings', 'subtitle' => 'Classic Brilliance', 'slug' => 'rings', 'image' => 'files/Rings_Subcollection_2.png'],
                    ['title' => 'Statement Rings', 'subtitle' => 'Bold & Beautiful', 'slug' => 'statement-rings', 'image' => 'files/Rings_Subcollection_4.png'],
                    ['title' => 'Gemstone Rings', 'subtitle' => 'Radiant Color', 'slug' => 'rings', 'image' => 'files/Gemstone_Rings.jpg'],
                    ['title' => 'Minimal Rings', 'subtitle' => 'Everyday Elegance', 'slug' => 'rings', 'image' => 'files/Minimal_-_Everyday_Rings.jpg'],
                ],
            ],
            'earrings' => [
                'label' => 'Earrings',
                'items' => [
                    ['title' => 'Ear Cuff', 'subtitle' => 'Sculptural Minimal', 'slug' => 'earrings', 'image' => 'files/Ear_Cuffs.jpg'],
                    ['title' => 'Minimal Earrings', 'subtitle' => 'Refined Simplicity', 'slug' => 'earrings', 'image' => 'files/Minimal_-_Everyday_Earrings.jpg'],
                    ['title' => 'Huggie Earrings', 'subtitle' => 'Effortless Shine', 'slug' => 'earrings', 'image' => 'files/Huggie_Earrings.png'],
                    ['title' => 'Drop / Dangle Earrings', 'subtitle' => 'Graceful Movement', 'slug' => 'earrings', 'image' => 'files/earing.jpg'],
                    ['title' => 'Statement Earring', 'subtitle' => 'Evening Glamour', 'slug' => 'earrings', 'image' => 'files/Statement_Earrings.png'],
                    ['title' => 'Gemstone Earrings', 'subtitle' => 'Vivid Brilliance', 'slug' => 'earrings', 'image' => 'files/Gemstone_Earrings.png'],
                ],
            ],
            'bracelets' => [
                'label' => 'Bracelets',
                'items' => [
                    ['title' => 'Bangles', 'subtitle' => 'Classic Silhouettes', 'slug' => 'bracelets', 'image' => 'files/Bangles.jpg'],
                    ['title' => 'Charm Bracelets', 'subtitle' => 'Personal Keepsakes', 'slug' => 'bracelets', 'image' => 'files/Charm_Bracelets.png'],
                    ['title' => 'Cuff Bracelets', 'subtitle' => 'Modern Boldness', 'slug' => 'bracelets', 'image' => 'files/Cuff_Bracelets.png'],
                    ['title' => 'Chain Bracelets', 'subtitle' => 'Layered Fine Links', 'slug' => 'bracelets', 'image' => 'files/Chain_Bracelets.png'],
                    ['title' => 'Beaded Bracelets', 'subtitle' => 'Delicate Texture', 'slug' => 'bracelets', 'image' => 'files/Beaded_Bracelets.png'],
                    ['title' => 'Gemstone Bracelets', 'subtitle' => 'Luminous Accents', 'slug' => 'bracelets', 'image' => 'files/Gemstone_Bracelets.png'],
                ],
            ],
            'necklaces' => [
                'label' => 'Necklaces',
                'items' => [
                    ['title' => 'Gemstone Necklaces', 'subtitle' => 'Signature Color', 'slug' => 'necklaces', 'image' => 'files/Gemstone_Necklaces_118de91a-b915-4bc8-ae28-1320a6a3e30d.png'],
                    ['title' => 'Chokers', 'subtitle' => 'Contemporary Poise', 'slug' => 'necklaces', 'image' => 'files/Chokers_638f0a64-1faa-4504-9e9f-64bd77b080c1.png'],
                    ['title' => 'Statement Necklaces', 'subtitle' => 'Red-Carpet Ready', 'slug' => 'necklaces', 'image' => 'files/Statement_Necklaces_a58f8d56-96ef-4b2c-aeb9-491af7c74a14.png'],
                    ['title' => 'Lockets', 'subtitle' => 'Timeless Keepsakes', 'slug' => 'necklaces', 'image' => 'files/Lockets_e7089506-872c-4479-849a-c5f1bd74cbaf.png'],
                    ['title' => 'Pendants', 'subtitle' => 'Delicate Daily Wear', 'slug' => 'necklaces', 'image' => 'files/Pendant.png'],
                    ['title' => 'Chains', 'subtitle' => 'Essential Layering', 'slug' => 'necklaces', 'image' => 'collections/IMG_0812.jpg'],
                ],
            ],
        ];
    }

    public static function diamondShapes(): array
    {
        return [
            ['name' => 'Asscher', 'slug' => 'earrings', 'image' => 'files/Asscher.png'],
            ['name' => 'Marquise', 'slug' => 'birthday-gifts', 'image' => 'files/Marquise.png'],
            ['name' => 'Radiant', 'slug' => 'bracelets', 'image' => 'files/Radiant.png'],
            ['name' => 'Cushion', 'slug' => 'earrings', 'image' => 'files/Cushion.png'],
            ['name' => 'Oval', 'slug' => 'engagements', 'image' => 'files/Oval.png'],
            ['name' => 'Round', 'slug' => 'rings', 'image' => 'files/Round.png'],
            ['name' => 'Emerald', 'slug' => 'weddings', 'image' => 'files/Emerald.png'],
            ['name' => 'Pear', 'slug' => 'necklaces', 'image' => 'files/Pear.png'],
            ['name' => 'Trillion', 'slug' => 'birthday-gifts', 'image' => 'files/Trilllion.png'],
            ['name' => 'Heart', 'slug' => 'weddings', 'image' => 'files/Heart.png'],
            ['name' => 'Princess', 'slug' => 'engagements', 'image' => 'files/Princess.png'],
        ];
    }

    public static function valueColumns(): array
    {
        return [
            ['title' => 'Ethically Sourced materials', 'icon' => 'files/Icon.svg'],
            ['title' => 'Handcrafted Design', 'icon' => 'files/Icon_1.svg'],
            ['title' => 'Premium Quality Guaranteed', 'icon' => 'files/Icon_2.svg'],
            ['title' => 'Easy 7 Day Returns', 'icon' => 'files/Icon_3.svg'],
        ];
    }

    public static function faqs(): array
    {
        return [
            [
                'q' => 'How Can i Choose The Colors in Your Shop?',
                'a' => "<p>There’s no single “better” color—it all depends on your style, skin tone, and the look you want to achieve.</p><ul><li><strong>Gold jewelry</strong> adds warmth and luxury, perfect for classic and elegant styles.</li><li><strong>Silver jewelry</strong> gives a sleek, modern feel and pairs well with most outfits.</li><li><strong>Rose gold jewelry</strong> brings a soft, romantic touch, ideal for a feminine and trendy look.</li></ul><p>The best color is the one that makes you feel confident and beautiful every time you wear it.</p>",
            ],
            [
                'q' => 'Do your products have warranty?',
                'a' => '<p>Yes! We stand by the quality of our jewelry. All our products come with a limited warranty that covers manufacturing defects. Please note that normal wear and tear, accidental damage, or misuse are not included.</p>',
            ],
            [
                'q' => 'When will my order ship, and how long will delivery take?',
                'a' => '<p>We pack orders within 24–48 hours on business days. You’ll receive a tracking email as soon as it ships.</p><ul><li>Domestic Standard: 3–7 business days</li><li>Domestic Express: 1–3 business days</li><li>International: 7–14 business days (timing varies by destination and customs)</li></ul>',
            ],
            [
                'q' => 'What is your return & exchange policy?',
                'a' => '<p>We accept returns or exchanges within 30 days of delivery for items that are unused, unwashed, and in original packaging. Non-returnable: final-sale items, gift cards, and personalized products. Refunds go back to your original payment method; exchanges ship once the return is scanned or received.</p>',
            ],
            [
                'q' => 'Can I change or cancel my order after placing it?',
                'a' => '<p>We move fast! If you need to cancel or update your address, email us within 1 hour of ordering. Once an order is processed or shipped, we can’t make changes. If it’s already on the way, please use the tracking link to manage delivery options with the carrier.</p>',
            ],
            [
                'q' => 'Do you ship internationally? Will I pay duties or taxes?',
                'a' => '<p>Yes—we ship internationally. Prices can be shown in your local currency; final charges are confirmed at checkout. Duties/Import taxes: In some countries, these may be collected at delivery (DDU). If we collect them at checkout (DDP), you’ll see them before paying.</p>',
            ],
        ];
    }

    public static function videoSlides(): array
    {
        return [
            [
                'video' => 'videos/c/vp/674d8d7eef56439d81ce33f94c13948a/674d8d7eef56439d81ce33f94c13948a.HD-1080p-7.2Mbps-58842288.mp4',
                'poster' => 'files/preview_images/674d8d7eef56439d81ce33f94c13948a.thumbnail.0000000000_1920x.jpg',
                'product_slug' => 'earings',
            ],
            [
                'video' => 'videos/c/vp/439cd9b8377e4346afabb81615852831/439cd9b8377e4346afabb81615852831.HD-1080p-7.2Mbps-58842293.mp4',
                'poster' => 'files/preview_images/439cd9b8377e4346afabb81615852831.thumbnail.0000000000_1920x.jpg',
                'product_slug' => 'classic-pearl-drop-earrings',
            ],
            [
                'video' => 'videos/c/vp/6d9b6733b394408ca9afafce809ce607/6d9b6733b394408ca9afafce809ce607.HD-1080p-7.2Mbps-58842284.mp4',
                'poster' => 'files/preview_images/6d9b6733b394408ca9afafce809ce607.thumbnail.0000000000_1920x.jpg',
                'product_slug' => 'blue-diamond-necklaces',
            ],
            [
                'video' => 'videos/c/vp/674d8d7eef56439d81ce33f94c13948a/674d8d7eef56439d81ce33f94c13948a.HD-1080p-7.2Mbps-58842288.mp4',
                'poster' => 'files/preview_images/674d8d7eef56439d81ce33f94c13948a.thumbnail.0000000000_1920x.jpg',
                'product_slug' => 'earings',
            ],
            [
                'video' => 'videos/c/vp/21f420540f674505a01f6febc097a9ed/21f420540f674505a01f6febc097a9ed.HD-1080p-7.2Mbps-58842282.mp4',
                'poster' => 'files/preview_images/21f420540f674505a01f6febc097a9ed.thumbnail.0000000000_1920x.jpg',
                'product_slug' => 'aurora-pearl-necklaces',
            ],
        ];
    }

    public static function brandLogos(): array
    {
        return [
            'files/Brand_Logo_1.svg',
            'files/Brand_Logo_2.svg',
            'files/Brand_Logo_3.svg',
            'files/Brand_Logo_4.svg',
            'files/Brand_Logo_5.svg',
        ];
    }

    public static function instagramGallery(): array
    {
        return [
            ['image' => 'files/Instagram_Post_1.jpg', 'alt' => 'Layered gold necklaces editorial'],
            ['image' => 'files/Instagram_Post_2.jpg', 'alt' => 'Pearl drop earrings close-up'],
            ['image' => 'files/Instagram_Post_3.jpg', 'alt' => 'Signature diamond solitaire ring'],
            ['image' => 'files/Instagram_Post_4.jpg', 'alt' => 'Handcrafted crystal charm bracelet'],
            ['image' => 'files/Instagram_Post_1.jpg', 'alt' => 'Fine jewelry styling inspiration'],
        ];
    }
}
