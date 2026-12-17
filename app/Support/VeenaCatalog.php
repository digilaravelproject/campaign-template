<?php

namespace App\Support;

class VeenaCatalog
{
    public static function asset(string $file): string
    {
        return asset('veena-assets/' . ltrim($file, '/'));
    }

    public static function products(): array
    {
        return [
            'relaxed-fit-pullover-hoodie' => [
                'slug' => 'relaxed-fit-pullover-hoodie',
                'title' => 'Relaxed Fit Pullover Hoodie',
                'type' => 'jackets',
                'price' => 4600,
                'compare' => 5200,
                'sale' => '11% off',
                'in_stock' => true,
                'stock' => 44,
                'images' => [
                    'hoodie-01.webp', 'hoodie-02.webp', 'hoodie-03.webp', 'hoodie-04.webp',
                    'hoodie-05.webp', 'hoodie-06.webp', 'hoodie-07.webp', 'hoodie-08.webp',
                    'hoodie-09.webp', 'hoodie-10.webp', 'hoodie-11.webp', 'hoodie-12.webp',
                    'hoodie-13.webp', 'hoodie-14.webp', 'hoodie-15.webp', 'hoodie-16.webp',
                ],
                'colors' => [
                    ['name' => 'NavajoWhite', 'hex' => '#ffdead', 'img' => 'hoodie-01.webp', 'idx' => 0, 'price' => 4600, 'compare' => 5200, 'stock' => 44],
                    ['name' => 'Maroon', 'hex' => '#800000', 'img' => 'hoodie-05.webp', 'idx' => 4, 'price' => 4700, 'compare' => 5700, 'stock' => 25],
                    ['name' => 'DarkOliveGreen', 'hex' => '#556b2f', 'img' => 'hoodie-10.webp', 'idx' => 9, 'price' => 4700, 'compare' => 5200, 'stock' => 31],
                ],
                'sizes' => ['S', 'M', 'L', 'XL'],
                'collections' => ['all', 'trends', 'best-selling', 'mens', 'mens-jacket', 'jackets', 'casual', 'bomber'],
            ],
            'classic-crew-neck-t-shirt' => [
                'slug' => 'classic-crew-neck-t-shirt',
                'title' => 'Classic Crew Neck T-Shirt',
                'type' => 'shirts',
                'price' => 2700,
                'compare' => null,
                'sale' => '',
                'in_stock' => true,
                'stock' => 38,
                'images' => ['72dc3c33c7b1c0d0.jpg', '3c26d9bb4f968f2f.webp', '6eaabb296f0a1eaf.webp', '7280cd682fabb15c.webp'],
                'colors' => [
                    ['name' => 'Chocolate', 'hex' => '#6b3528', 'img' => '72dc3c33c7b1c0d0.jpg', 'idx' => 0, 'price' => 2700, 'compare' => null, 'stock' => 38],
                    ['name' => 'Sand', 'hex' => '#c6ad8f', 'img' => '3c26d9bb4f968f2f.webp', 'idx' => 1, 'price' => 2700, 'compare' => null, 'stock' => 22],
                    ['name' => 'Black', 'hex' => '#181818', 'img' => '6eaabb296f0a1eaf.webp', 'idx' => 2, 'price' => 2700, 'compare' => null, 'stock' => 19],
                ],
                'sizes' => ['S', 'M', 'L', 'XL'],
                'collections' => ['all', 'trends', 'best-selling', 'mens', 't-shirt', 'crew-neck', 'polo-t-shirt', 'latest-styles'],
            ],
            'relaxed-fit-check-shirt' => [
                'slug' => 'relaxed-fit-check-shirt',
                'title' => 'Relaxed Fit Check Shirt',
                'type' => 'shirts',
                'price' => 5200,
                'compare' => 6000,
                'sale' => '13% off',
                'in_stock' => true,
                'stock' => 29,
                'images' => ['1980c125087ffa21.webp', '76e4c79516d22cd5.webp', 'be31890ca005546d.webp'],
                'colors' => [
                    ['name' => 'Blue Stripe', 'hex' => '#95a9bc', 'img' => '1980c125087ffa21.webp', 'idx' => 0, 'price' => 5200, 'compare' => 6000, 'stock' => 29],
                    ['name' => 'Charcoal', 'hex' => '#454545', 'img' => '76e4c79516d22cd5.webp', 'idx' => 1, 'price' => 5200, 'compare' => 6000, 'stock' => 17],
                ],
                'sizes' => ['S', 'M', 'L', 'XL'],
                'collections' => ['all', 'trends', 'best-selling', 'mens', 'polo-t-shirt', 'latest-styles'],
            ],
            'smart-leather-lace-shoes' => [
                'slug' => 'smart-leather-lace-shoes',
                'title' => 'Smart Leather Lace Shoes',
                'type' => 'shoes',
                'price' => 8400,
                'compare' => 9300,
                'sale' => '10% off',
                'in_stock' => true,
                'stock' => 18,
                'images' => ['b4318ae6abc0f51a.webp', 'b3f907af2d04fcea.webp', 'c842cd6951d7ce0c.webp'],
                'colors' => [
                    ['name' => 'Black', 'hex' => '#171717', 'img' => 'b4318ae6abc0f51a.webp', 'idx' => 0, 'price' => 8400, 'compare' => 9300, 'stock' => 18],
                    ['name' => 'Tan', 'hex' => '#9a6042', 'img' => 'b3f907af2d04fcea.webp', 'idx' => 1, 'price' => 8400, 'compare' => 9300, 'stock' => 12],
                ],
                'sizes' => ['7', '8', '9', '10'],
                'collections' => ['all', 'trends', 'best-selling', 'mens', 'shoes', 'leather', 'latest-styles'],
            ],
            'classic-denim-trucker-jacket' => [
                'slug' => 'classic-denim-trucker-jacket',
                'title' => 'Classic Denim Trucker Jacket',
                'type' => 'jackets',
                'price' => 5600,
                'compare' => 6500,
                'sale' => '14% off',
                'in_stock' => true,
                'stock' => 24,
                'images' => ['cf30c4c193b14187.webp', '46754cac0e455d79.webp', 'fe160cb0c0550d72.webp'],
                'colors' => [
                    ['name' => 'Mid Blue', 'hex' => '#5b88b5', 'img' => 'cf30c4c193b14187.webp', 'idx' => 0, 'price' => 5600, 'compare' => 6500, 'stock' => 24],
                    ['name' => 'Indigo', 'hex' => '#2b4764', 'img' => '46754cac0e455d79.webp', 'idx' => 1, 'price' => 5600, 'compare' => 6500, 'stock' => 14],
                ],
                'sizes' => ['S', 'M', 'L', 'XL'],
                'collections' => ['all', 'trends', 'best-selling', 'mens', 'mens-jacket', 'jackets', 'denim', 'bomber', 'latest-styles'],
            ],
            'classic-crewneck-sweatshirt' => [
                'slug' => 'classic-crewneck-sweatshirt',
                'title' => 'Classic Crewneck Sweatshirt',
                'type' => 'shirts',
                'price' => 3200,
                'compare' => 3700,
                'sale' => '13% off',
                'in_stock' => true,
                'stock' => 34,
                'images' => ['fa318c8d768a3f84.webp', 'ce7f78aa2f19c8e4.webp'],
                'colors' => [
                    ['name' => 'Cream', 'hex' => '#e8dcc8', 'img' => 'fa318c8d768a3f84.webp', 'idx' => 0, 'price' => 3200, 'compare' => 3700, 'stock' => 34],
                    ['name' => 'Black', 'hex' => '#222222', 'img' => 'ce7f78aa2f19c8e4.webp', 'idx' => 1, 'price' => 3200, 'compare' => 3700, 'stock' => 20],
                ],
                'sizes' => ['S', 'M', 'L', 'XL'],
                'collections' => ['all', 'trends', 'mens', 't-shirt', 'crew-neck', 'high-neck-t-shirt', 'latest-styles'],
            ],
            'ribbed-stretch-hair-band' => [
                'slug' => 'ribbed-stretch-hair-band',
                'title' => 'Ribbed Stretch Hair Band',
                'type' => 'accessories',
                'price' => 900,
                'compare' => 1200,
                'sale' => '25% off',
                'in_stock' => true,
                'stock' => 62,
                'images' => ['9677c932c8a95434.webp', '9158f1a24b1ef837.webp'],
                'colors' => [
                    ['name' => 'Black', 'hex' => '#181818', 'img' => '9677c932c8a95434.webp', 'idx' => 0, 'price' => 900, 'compare' => 1200, 'stock' => 62],
                    ['name' => 'Oatmeal', 'hex' => '#d6cbbd', 'img' => '9158f1a24b1ef837.webp', 'idx' => 1, 'price' => 900, 'compare' => 1200, 'stock' => 30],
                ],
                'sizes' => ['One Size'],
                'collections' => ['all', 'trends', 'best-selling', 'womens', 'accessories'],
            ],
            'modern-classic-bucket-hat' => [
                'slug' => 'modern-classic-bucket-hat',
                'title' => 'Modern Classic Bucket Hat',
                'type' => 'accessories',
                'price' => 2600,
                'compare' => 3300,
                'sale' => '21% off',
                'in_stock' => true,
                'stock' => 41,
                'images' => ['91937347f4ba392b.webp', '8909b425dd8d8477.webp'],
                'colors' => [
                    ['name' => 'Taupe', 'hex' => '#8d8174', 'img' => '91937347f4ba392b.webp', 'idx' => 0, 'price' => 2600, 'compare' => 3300, 'stock' => 41],
                    ['name' => 'Slate Blue', 'hex' => '#38628c', 'img' => '8909b425dd8d8477.webp', 'idx' => 1, 'price' => 2600, 'compare' => 3300, 'stock' => 19],
                ],
                'sizes' => ['S', 'M', 'L'],
                'collections' => ['all', 'trends', 'best-selling', 'womens', 'accessories', 'bags', 'handbags', 'belt-bags'],
            ],
            'casual-unisex-baseball-cap' => [
                'slug' => 'casual-unisex-baseball-cap',
                'title' => 'Casual Unisex Baseball Cap',
                'type' => 'accessories',
                'price' => 2100,
                'compare' => 2300,
                'sale' => '8% off',
                'in_stock' => true,
                'stock' => 54,
                'images' => ['0c0a6929017785a4.webp', '1025fe7e5b7fa68d.webp'],
                'colors' => [
                    ['name' => 'Sage', 'hex' => '#8e9c93', 'img' => '0c0a6929017785a4.webp', 'idx' => 0, 'price' => 2100, 'compare' => 2300, 'stock' => 54],
                    ['name' => 'Chalk', 'hex' => '#e8e5de', 'img' => '1025fe7e5b7fa68d.webp', 'idx' => 1, 'price' => 2100, 'compare' => 2300, 'stock' => 32],
                ],
                'sizes' => ['One Size'],
                'collections' => ['all', 'trends', 'best-selling', 'womens', 'accessories', 'bags', 'travel-bags'],
            ],
            'zip-front-denim-jacket' => [
                'slug' => 'zip-front-denim-jacket',
                'title' => 'Zip Front Denim Jacket',
                'type' => 'jackets',
                'price' => 5100,
                'compare' => 6100,
                'sale' => '16% off',
                'in_stock' => true,
                'stock' => 27,
                'images' => ['a53f85f24acaaf28.webp', 'be0ebfc8809af98f.webp'],
                'colors' => [
                    ['name' => 'Deep Indigo', 'hex' => '#274667', 'img' => 'a53f85f24acaaf28.webp', 'idx' => 0, 'price' => 5100, 'compare' => 6100, 'stock' => 27],
                    ['name' => 'Washed Blue', 'hex' => '#4f7ca6', 'img' => 'be0ebfc8809af98f.webp', 'idx' => 1, 'price' => 5100, 'compare' => 6100, 'stock' => 15],
                ],
                'sizes' => ['S', 'M', 'L', 'XL'],
                'collections' => ['all', 'trends', 'womens', 'womens-shirt', 'jackets', 'denim', 'casual', 'latest-styles'],
            ],
            'long-casual-hooded-coat' => [
                'slug' => 'long-casual-hooded-coat',
                'title' => 'Long Casual Hooded Coat',
                'type' => 'jackets',
                'price' => 5000,
                'compare' => null,
                'sale' => '',
                'in_stock' => true,
                'stock' => 21,
                'images' => ['5f72fba28fe3b396.webp', 'f3fb9f5aaecd07ab.webp'],
                'colors' => [
                    ['name' => 'Navy', 'hex' => '#1e354d', 'img' => '5f72fba28fe3b396.webp', 'idx' => 0, 'price' => 5000, 'compare' => null, 'stock' => 21],
                    ['name' => 'Sage', 'hex' => '#75866c', 'img' => 'f3fb9f5aaecd07ab.webp', 'idx' => 1, 'price' => 5000, 'compare' => null, 'stock' => 12],
                ],
                'sizes' => ['S', 'M', 'L', 'XL'],
                'collections' => ['all', 'womens', 'jackets', 'puffer', 'casual', 'latest-styles'],
            ],
            'classic-long-hooded-coat' => [
                'slug' => 'classic-long-hooded-coat',
                'title' => 'Classic Long Hooded Coat',
                'type' => 'jackets',
                'price' => 13800,
                'compare' => 14100,
                'sale' => '2% off',
                'in_stock' => true,
                'stock' => 14,
                'images' => ['f3fb9f5aaecd07ab.webp', '5f72fba28fe3b396.webp'],
                'colors' => [
                    ['name' => 'Sage', 'hex' => '#75866c', 'img' => 'f3fb9f5aaecd07ab.webp', 'idx' => 0, 'price' => 13800, 'compare' => 14100, 'stock' => 14],
                    ['name' => 'Black', 'hex' => '#222222', 'img' => '5f72fba28fe3b396.webp', 'idx' => 1, 'price' => 13800, 'compare' => 14100, 'stock' => 8],
                ],
                'sizes' => ['S', 'M', 'L'],
                'collections' => ['all', 'womens', 'womens-shirt', 'jackets', 'puffer', 'leather', 'latest-styles'],
            ],
            'soft-touch-casual-tee' => [
                'slug' => 'soft-touch-casual-tee',
                'title' => 'Soft Touch Casual Tee',
                'type' => 'shirts',
                'price' => 2200,
                'compare' => 2400,
                'sale' => '8% off',
                'in_stock' => true,
                'stock' => 48,
                'images' => ['23c4352e26f2041a.webp', 'a1a4263c4e4507cf.webp'],
                'colors' => [
                    ['name' => 'Olive', 'hex' => '#6a865c', 'img' => '23c4352e26f2041a.webp', 'idx' => 0, 'price' => 2200, 'compare' => 2400, 'stock' => 48],
                    ['name' => 'White', 'hex' => '#efefef', 'img' => 'a1a4263c4e4507cf.webp', 'idx' => 1, 'price' => 2200, 'compare' => 2400, 'stock' => 30],
                ],
                'sizes' => ['S', 'M', 'L', 'XL'],
                'collections' => ['all', 'womens', 'womens-shirt', 't-shirt', 'stylish-v-neck', 'latest-styles'],
            ],
            'clean-cut-office-shirt' => [
                'slug' => 'clean-cut-office-shirt',
                'title' => 'Clean Cut Office Shirt',
                'type' => 'shirts',
                'price' => 6100,
                'compare' => 7500,
                'sale' => '18% off',
                'in_stock' => true,
                'stock' => 26,
                'images' => ['4eef70d6c1c13f10.webp', '554a9c56a7ce4b2e.webp'],
                'colors' => [
                    ['name' => 'Espresso', 'hex' => '#63412c', 'img' => '4eef70d6c1c13f10.webp', 'idx' => 0, 'price' => 6100, 'compare' => 7500, 'stock' => 26],
                    ['name' => 'Crimson', 'hex' => '#a51c20', 'img' => '554a9c56a7ce4b2e.webp', 'idx' => 1, 'price' => 6100, 'compare' => 7500, 'stock' => 16],
                ],
                'sizes' => ['S', 'M', 'L', 'XL'],
                'collections' => ['all', 'womens', 'womens-shirt', 'latest-styles'],
            ],
            'signature-leather-shoulder-bag' => [
                'slug' => 'signature-leather-shoulder-bag',
                'title' => 'Signature Leather Shoulder Bag',
                'type' => 'bags',
                'price' => 7800,
                'compare' => 9200,
                'sale' => '15% off',
                'in_stock' => true,
                'stock' => 15,
                'images' => ['a557002306ffd277.webp', '794360ccd1ed10de.webp'],
                'colors' => [
                    ['name' => 'Burgundy', 'hex' => '#6b2223', 'img' => 'a557002306ffd277.webp', 'idx' => 0, 'price' => 7800, 'compare' => 9200, 'stock' => 15],
                    ['name' => 'Cognac', 'hex' => '#8d5336', 'img' => '794360ccd1ed10de.webp', 'idx' => 1, 'price' => 7800, 'compare' => 9200, 'stock' => 10],
                ],
                'sizes' => ['One Size'],
                'collections' => ['all', 'trends', 'best-selling', 'womens', 'bags', 'women-bags', 'handbags', 'leather-purse', 'travel-bags', 'belt-bags'],
            ],
            'minimal-strap-leather-sandals' => [
                'slug' => 'minimal-strap-leather-sandals',
                'title' => 'Minimal Strap Leather Sandals',
                'type' => 'shoes',
                'price' => 6400,
                'compare' => null,
                'sale' => '',
                'in_stock' => false,
                'stock' => 0,
                'images' => ['077b0b76f5fa597b.webp', '9158f1a24b1ef837.webp'],
                'colors' => [
                    ['name' => 'Sand Tan', 'hex' => '#cfa78d', 'img' => '077b0b76f5fa597b.webp', 'idx' => 0, 'price' => 6400, 'compare' => null, 'stock' => 0],
                ],
                'sizes' => ['6', '7', '8', '9'],
                'collections' => ['all', 'womens', 'shoes', 'leather'],
            ],
        ];
    }

    public static function collectionsMeta(): array
    {
        return [
            'all' => ['All Products', 'Explore our complete collection of contemporary menswear, womenswear, footwear, and leather accessories.', 'bc9feb5511d5ef1a.webp'],
            'best-selling' => ['Best Selling', 'The most-loved pieces from across the Outfit collection.', 'bc9feb5511d5ef1a.webp'],
            'trends' => ['Trends', 'Seasonal silhouettes and standout layers curated by our studio.', 'f0a55f983c91f9a1.webp'],
            'latest-styles' => ['Latest Styles', 'Fresh arrivals balancing effortless tailoring and everyday comfort.', '6f8e02f8b8b46d16.webp'],
            'mens' => ["Men's", 'Modern layers, sharp tailoring and everyday essentials for him.', 'e77fcc34d0534b53.webp'],
            'mens-jacket' => ["Men's Jacket", 'Structured denim, fleece hoodies, and relaxed overshirts.', 'a48b37478c15dabc.webp'],
            'womens' => ["Women's", 'Confident silhouettes and effortless pieces for every occasion.', '6f8e02f8b8b46d16.webp'],
            'womens-shirt' => ["Women's Apparel", 'Tailored shirts, knit layers, and sculpted denim jackets.', '3fe5b508946e4cfd.jpg'],
            'accessories' => ['Accessories', 'The finishing touches that make every outfit feel personal.', '2a7b40cbf02eaa2e.webp'],
            'bags' => ['Leather Bags', 'Polished everyday carry, designed around modern life.', '794360ccd1ed10de.webp'],
            'women-bags' => ['Leather Bags', 'Polished everyday carry, designed around modern life.', '794360ccd1ed10de.webp'],
            'shoes' => ['Formal Shoes', 'Ground every look in timeless, carefully finished footwear.', '9158f1a24b1ef837.webp'],
            'jackets' => ['Casual Jackets', 'Outerwear built for transitional weather and clean layering.', '8162ae77329c10cf.webp'],
            't-shirt' => ['Casual Tees', 'Soft, versatile tees in the fits and colors you reach for most.', '6ab1a53858d2857a.webp'],
            'casual' => ['Casual Jackets', 'Relaxed outerwear crafted in organic cotton and brushed twill.', '8162ae77329c10cf.webp'],
            'denim' => ['Denim', 'Easy denim layers built for repeat wear.', 'cf30c4c193b14187.webp'],
            'leather' => ['Leather', 'Supple full-grain leather bags, coats, and footwear.', 'b4318ae6abc0f51a.webp'],
            'puffer' => ['Puffer', 'Insulated hooded coats with crisp matte shells.', '5f72fba28fe3b396.webp'],
            'bomber' => ['Bomber', 'Cropped and relaxed utility jackets for everyday layering.', 'cf30c4c193b14187.webp'],
            'handbags' => ['Handbags', 'Structured top-handle bags and everyday totes.', 'a557002306ffd277.webp'],
            'leather-purse' => ['Leather Purse', 'Compact leather silhouettes with brushed brass hardware.', 'a557002306ffd277.webp'],
            'travel-bags' => ['Travel Bags', 'Durable weekender bags and carry essentials.', '794360ccd1ed10de.webp'],
            'belt-bags' => ['Belt Bags', 'Hands-free crossbody and waist silhouettes.', '794360ccd1ed10de.webp'],
            'high-neck-t-shirt' => ['High Neck T-Shirt', 'Heavyweight cotton sweatshirts and mock-neck essentials.', 'fa318c8d768a3f84.webp'],
            'polo-t-shirt' => ['Polo & Collar Shirts', 'Crisp striped and solid collared styles.', '1980c125087ffa21.webp'],
            'stylish-v-neck' => ['Stylish V-Neck', 'Drape-cut tops and soft jersey tees.', '23c4352e26f2041a.webp'],
            'crew-neck' => ['Crew Neck', 'Classic crewneck tees and sustainable cotton staples.', '72dc3c33c7b1c0d0.jpg'],
        ];
    }

    public static function getCollectionProducts(string $slug): array
    {
        $aliases = ['men' => 'mens', 'women' => 'womens', 't-shirts' => 't-shirt'];
        $slug = $aliases[$slug] ?? $slug;
        $all = self::products();
        if ($slug === 'all') {
            return $all;
        }
        $filtered = array_filter($all, fn (array $p) => in_array($slug, $p['collections'], true));
        return count($filtered) ? $filtered : $all;
    }

    public static function articles(): array
    {
        return [
            'the-fashion-pieces-for-womens-wardrobe' => [
                'slug' => 'the-fashion-pieces-for-womens-wardrobe',
                'title' => "The Fashion Pieces For Women's Wardrobe",
                'category' => 'Accessories',
                'tags' => ['Accessories', 'Fashion', 'Women'],
                'image' => 'e0b52684668eb017.jpg',
                'date' => 'March 21, 2026',
                'author' => 'Webibazaar Support',
                'excerpt' => 'When it comes to building a versatile and stylish wardrobe, there are certain fashion pieces...',
                'body' => [
                    'Fashion is more than following a trend. It is the balance of useful essentials, expressive details, and pieces that make you feel confident every day.',
                    'Start with comfortable layers, a clean crisp shirt, structured denim, and accessories that tie the look together. A focused neutral palette makes every piece easier to pair while texture adds effortless depth.',
                    'Choose quality fabrics and silhouettes that transition cleanly from morning studio errands to evening dinners.',
                ],
            ],
            'most-fashionable-accessories' => [
                'slug' => 'most-fashionable-accessories',
                'title' => 'The Most Fashionable Accessories Of The Season',
                'category' => 'Fashion',
                'tags' => ['Accessories', 'Fashion', 'Styles'],
                'image' => '255e326f99c22e3f.jpg',
                'date' => 'March 21, 2026',
                'author' => 'Webibazaar Support',
                'excerpt' => 'When it comes to fashion, accessories can make or break an outfit. They have the...',
                'body' => [
                    'Accessories elevate even the simplest t-shirt and trouser pairing. From brushed gold timepieces to structured pebbled leather crossbody bags, small accents anchor a personal aesthetic.',
                    'Invest in tactile hardware and warm cognac or espresso leathers that build character over years of daily wear.',
                ],
            ],
            'most-stylish-womens-fashion' => [
                'slug' => 'most-stylish-womens-fashion',
                'title' => 'Most Stylish Womens Fashion Of The Year',
                'category' => 'Lifestyle',
                'tags' => ['Fashion', 'Women', 'Seasonal'],
                'image' => 'f50294a71f000e83.jpg',
                'date' => 'February 21, 2026',
                'author' => 'Webibazaar Support',
                'excerpt' => 'Explore sculpted coats, relaxed denim tailoring, and breathable seasonal palettes...',
                'body' => [
                    'This year celebrates unhurried tailoring: relaxed double-breasted blazers, cropped denim bombers, and breathable cotton knitwear.',
                    'Balancing oversized outerwear with streamlined footwear gives everyday silhouettes clean architectural poise.',
                ],
            ],
            'everyday-style-guide' => [
                'slug' => 'everyday-style-guide',
                'title' => 'An Effortless Guide To Everyday Style',
                'category' => 'Trends',
                'tags' => ['Style', 'Trends', 'Seasonal'],
                'image' => '16bf66cec4724936.jpg',
                'date' => 'February 10, 2026',
                'author' => 'Webibazaar Support',
                'excerpt' => 'Discover how three core wardrobe staples create a week of effortless outfits...',
                'body' => [
                    'Building an everyday uniform removes decision fatigue while sharpening personal identity. Pair a heavyweight cotton crewneck with relaxed pleated trousers and a classic cap.',
                ],
            ],
            'modern-street-style' => [
                'slug' => 'modern-street-style',
                'title' => 'Modern Street Style Essentials',
                'category' => 'Trends',
                'tags' => ['Fashion', 'Style', 'Trends'],
                'image' => 'ea5bd1b33ea94c82.jpg',
                'date' => 'January 29, 2026',
                'author' => 'Webibazaar Support',
                'excerpt' => 'Layered overshirts, knit sweaters, and braided leather belts define contemporary street layering...',
                'body' => [
                    'Modern street layering mixes utility workwear jackets with rich terracotta knitwear and clean monochrome sneakers.',
                ],
            ],
        ];
    }

    public static function faqs(): array
    {
        return [
            ['How can I track my order?', 'Once your order has been processed and shipped, you will receive a confirmation email with a tracking number. You can use this tracking number to monitor the status and location of your package through our shipping carrier\'s website.'],
            ['What is your return policy?', "We offer a hassle-free return policy. If you're not completely satisfied with your purchase, you can return it within 30 days for a full refund or exchange."],
            ['Are the product images accurate representations of the items?', 'Yes, we strive to provide accurate and high-quality images of our products. Colors may vary slightly due to differences in monitor settings.'],
            ['How do I determine my size?', 'Please refer to our detailed size guide available on each product page. Measurements may vary by product.'],
            ['What payment methods do you accept?', 'We accept major credit cards, PayPal, and other secure payment options.'],
        ];
    }
}
