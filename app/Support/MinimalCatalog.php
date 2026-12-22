<?php

namespace App\Support;

class MinimalCatalog
{
    public static function asset(string $path): string
    {
        return asset('assets/minimal/' . ltrim($path, '/'));
    }

    public static function img(string $filename): string
    {
        if (str_starts_with($filename, '/') || str_starts_with($filename, 'storage/')) {
            return asset(ltrim($filename, '/'));
        }

        return asset('assets/minimal/images/' . ltrim($filename, '/'));
    }

    public static function products(): array
    {
        $products = array (
  'oversized-blue-linen-shirt' => 
  array (
    'id' => 15421136765173,
    'slug' => 'oversized-blue-linen-shirt',
    'title' => 'Oversized Blue Linen Shirt',
    'vendor' => 'voltix-clothing-demo',
    'type' => 'Shirts',
    'price' => 255,
    'compare_at_price' => NULL,
    'discount_pct' => 0,
    'is_new' => false,
    'in_stock' => true,
    'stock_count' => 23,
    'short_desc' => 'Meet your new wardrobe staple — the Oversized Blue Linen Shirt. Crafted for the woman who moves through her day with ease and intention, this shirt brings together relaxed silhouette and refined simplicity in one versatile piece.
Layer it open over a white crop top and wide-leg denim for that perfectly undone look, or button it up as a lightweight top on warmer days. The soft sky-blue hue adds a breath of fresh air to any outfit, while the relaxed drape lets you move freely without compromising style.

Oversized, relaxed fit
Classic button-down with point collar
Roll-up sleeves with button tabs
Lightweight and breathable fabric
Versatile — wear as a top or layering piece

Style tip: Pair with a fitted white crop top and wide-leg jeans for an effortlessly editorial look.',
    'description_html' => '<p>Meet your new wardrobe staple — the <strong>Oversized Blue Linen Shirt</strong>. Crafted for the woman who moves through her day with ease and intention, this shirt brings together relaxed silhouette and refined simplicity in one versatile piece.</p>
<p>Layer it open over a white crop top and wide-leg denim for that perfectly undone look, or button it up as a lightweight top on warmer days. The soft sky-blue hue adds a breath of fresh air to any outfit, while the relaxed drape lets you move freely without compromising style.</p>
<ul>
<li>Oversized, relaxed fit</li>
<li>Classic button-down with point collar</li>
<li>Roll-up sleeves with button tabs</li>
<li>Lightweight and breathable fabric</li>
<li>Versatile — wear as a top or layering piece</li>
</ul>
<p><em>Style tip: Pair with a fitted white crop top and wide-leg jeans for an effortlessly editorial look.</em></p>',
    'images' => 
    array (
      0 => 'CasualConfidenceinBlueDenim.png',
    ),
    'sizes' => 
    array (
      0 => 'M',
      1 => 'S',
      2 => 'L',
    ),
    'has_size_option' => true,
    'colors' => 
    array (
    ),
    'filter_colors' => 
    array (
      0 => 'Blue',
    ),
    'fabric' => 'Linen',
    'fit' => 'Relaxed',
    'gender' => 'Female',
    'tags' => 
    array (
      0 => 'blue',
      1 => 'linen',
      2 => 'oversized',
      3 => 'shirt',
      4 => 'women',
    ),
    'collections' => 
    array (
      0 => 'all',
      1 => 'bestsellers',
      2 => 'shirt-women',
      3 => 'spring-summer',
      4 => 'women',
      5 => 'under-249',
      6 => 'under-299',
      7 => 'under-499',
      8 => 'everyday-essentials',
      9 => 'shirt',
    ),
  ),
  'sand-high-waist-wide-leg-trousers' => 
  array (
    'id' => 15420564504821,
    'slug' => 'sand-high-waist-wide-leg-trousers',
    'title' => 'Sand High-Waist Wide-Leg Trousers',
    'vendor' => 'voltix-clothing-demo',
    'type' => 'Trousers',
    'price' => 489,
    'compare_at_price' => NULL,
    'discount_pct' => 0,
    'is_new' => false,
    'in_stock' => true,
    'stock_count' => 17,
    'short_desc' => 'The Sand High-Waist Wide-Leg Trousers are built for that effortless, unforced elegance that makes getting dressed feel simple. Cut in a soft, structured fabric with a warm sand tone, they sit high at the waist with deep front pleats that fall into a full, sweeping wide leg — clean at the top, generous at the hem.
The neutral palette makes them endlessly versatile: pair with a crisp white shirt and loafers for a polished daytime look, layer under an oatmeal or cream coat for a tonal winter outfit, or style with a tucked knit for relaxed weekend dressing. This is the trouser that works with everything.
Details

High-rise waist with structured waistband
Front double-pleat detail
Full wide-leg silhouette
Hook-and-bar or button fastening at waist
Side slash pockets
Smooth structured fabric
Floor-grazing hem length
Color: Sand / Warm Stone

Care

Dry clean recommended
Do not machine wash
Hang to store — avoid folding at the leg
Steam to remove creases',
    'description_html' => '<p>The Sand High-Waist Wide-Leg Trousers are built for that effortless, unforced elegance that makes getting dressed feel simple. Cut in a soft, structured fabric with a warm sand tone, they sit high at the waist with deep front pleats that fall into a full, sweeping wide leg — clean at the top, generous at the hem.</p>
<p>The neutral palette makes them endlessly versatile: pair with a crisp white shirt and loafers for a polished daytime look, layer under an oatmeal or cream coat for a tonal winter outfit, or style with a tucked knit for relaxed weekend dressing. This is the trouser that works with everything.</p>
<h3>Details</h3>
<ul>
<li>High-rise waist with structured waistband</li>
<li>Front double-pleat detail</li>
<li>Full wide-leg silhouette</li>
<li>Hook-and-bar or button fastening at waist</li>
<li>Side slash pockets</li>
<li>Smooth structured fabric</li>
<li>Floor-grazing hem length</li>
<li>Color: Sand / Warm Stone</li>
</ul>
<h3>Care</h3>
<ul>
<li>Dry clean recommended</li>
<li>Do not machine wash</li>
<li>Hang to store — avoid folding at the leg</li>
<li>Steam to remove creases</li>
</ul>',
    'images' => 
    array (
      0 => 'MinimalBeigeWide-LegTrousers.png',
    ),
    'sizes' => 
    array (
      0 => 'S',
      1 => 'M',
      2 => 'L',
      3 => 'XL',
    ),
    'has_size_option' => false,
    'colors' => 
    array (
    ),
    'filter_colors' => 
    array (
      0 => 'Sand',
    ),
    'fabric' => 'Cotton',
    'fit' => 'Wide',
    'gender' => 'Female',
    'tags' => 
    array (
      0 => 'high-waist',
      1 => 'sand',
      2 => 'trousers',
      3 => 'wide-leg',
      4 => 'womens-bottoms',
    ),
    'collections' => 
    array (
      0 => 'all',
      1 => 'bestsellers',
      2 => 'cyber-monday-sale',
      3 => 'under-499',
      4 => 'trousers',
      5 => 'women',
      6 => 'occasion-wear',
    ),
  ),
  'oatmeal-long-line-wool-blend-coat' => 
  array (
    'id' => 15420563095797,
    'slug' => 'oatmeal-long-line-wool-blend-coat',
    'title' => 'Oatmeal Long-Line Wool-Blend Coat',
    'vendor' => 'voltix-clothing-demo',
    'type' => 'Coats',
    'price' => 520,
    'compare_at_price' => NULL,
    'discount_pct' => 0,
    'is_new' => false,
    'in_stock' => true,
    'stock_count' => 23,
    'short_desc' => 'Cream and oatmeal tones have a quiet power that no other colour quite replicates — and the Oatmeal Long-Line Wool-Blend Coat harnesses that effortlessly. Cut in a smooth, structured wool-blend fabric, this coat falls to a midi-maxi length with a clean open-front silhouette that drapes with natural elegance.
The wide notched lapel and single interior fastening keep the front line unbroken, while the subtle front vent at the hem allows for ease of movement without disrupting the sleek profile. Pair it over a cream or ivory outfit for a tonal winter moment, or use it as the statement piece over all-black.
Details

Long-line midi-maxi silhouette
Wide notched lapel collar
Open-front with internal fastening
Front centre vent at hem
Welt side pockets
Structured smooth wool-blend fabric
Fully lined interior
Color: Oatmeal / Warm Cream

Care

Dry clean recommended
Do not machine wash
Store on a wide-shoulder padded hanger
Steam to remove creases — do not iron directly',
    'description_html' => '<p>Cream and oatmeal tones have a quiet power that no other colour quite replicates — and the Oatmeal Long-Line Wool-Blend Coat harnesses that effortlessly. Cut in a smooth, structured wool-blend fabric, this coat falls to a midi-maxi length with a clean open-front silhouette that drapes with natural elegance.</p>
<p>The wide notched lapel and single interior fastening keep the front line unbroken, while the subtle front vent at the hem allows for ease of movement without disrupting the sleek profile. Pair it over a cream or ivory outfit for a tonal winter moment, or use it as the statement piece over all-black.</p>
<h3>Details</h3>
<ul>
<li>Long-line midi-maxi silhouette</li>
<li>Wide notched lapel collar</li>
<li>Open-front with internal fastening</li>
<li>Front centre vent at hem</li>
<li>Welt side pockets</li>
<li>Structured smooth wool-blend fabric</li>
<li>Fully lined interior</li>
<li>Color: Oatmeal / Warm Cream</li>
</ul>
<h3>Care</h3>
<ul>
<li>Dry clean recommended</li>
<li>Do not machine wash</li>
<li>Store on a wide-shoulder padded hanger</li>
<li>Steam to remove creases — do not iron directly</li>
</ul>',
    'images' => 
    array (
      0 => 'MinimalBeigeTailoredWoolOvercoat_05de1806-9b05-4715-8687-899f5978254c.png',
    ),
    'sizes' => 
    array (
      0 => 'S',
      1 => 'M',
      2 => 'L',
      3 => 'XL',
    ),
    'has_size_option' => false,
    'colors' => 
    array (
    ),
    'filter_colors' => 
    array (
      0 => 'Oatmeal',
    ),
    'fabric' => 'Wool',
    'fit' => '',
    'gender' => 'Female',
    'tags' => 
    array (
      0 => 'coat',
      1 => 'cream',
      2 => 'long-line',
      3 => 'oatmeal',
      4 => 'womens-outerwear',
    ),
    'collections' => 
    array (
      0 => 'all',
      1 => 'bestsellers',
      2 => 'cyber-monday-sale',
      3 => 'under-499',
      4 => 'women',
      5 => 'women-coats',
      6 => 'winter-edit',
      7 => 'occasion-wear',
    ),
  ),
  'chocolate-brown-high-waist-wide-leg-trousers' => 
  array (
    'id' => 15420561981685,
    'slug' => 'chocolate-brown-high-waist-wide-leg-trousers',
    'title' => 'Chocolate Brown High-Waist Wide-Leg Trousers',
    'vendor' => 'voltix-clothing-demo',
    'type' => 'Trousers',
    'price' => 399,
    'compare_at_price' => NULL,
    'discount_pct' => 0,
    'is_new' => false,
    'in_stock' => true,
    'stock_count' => 17,
    'short_desc' => 'Wide-leg trousers have earned their place as a wardrobe cornerstone — and the Chocolate Brown High-Waist Wide-Leg Trousers do it with particular authority. Cut in a structured, smooth fabric with a deep chocolate brown tone, they sit high at the waist with front pleats that create a clean, elongated line from hip to floor.
The full wide leg gives them a relaxed elegance that pairs effortlessly with a tucked-in blouse, a fitted knit, or a tailored blazer. Dressed up or dressed down, this trouser does the work for you.
Details

High-rise waist with waistband
Front double-pleat detail
Full wide-leg silhouette
Side zip or hook fastening
Side slash pockets
Smooth structured fabric
Straight hem, floor-grazing length
Color: Chocolate Brown / Dark Espresso

Care

Dry clean recommended
Do not machine wash
Hang to store — avoid folding at the leg
Steam to remove creases',
    'description_html' => '<p>Wide-leg trousers have earned their place as a wardrobe cornerstone — and the Chocolate Brown High-Waist Wide-Leg Trousers do it with particular authority. Cut in a structured, smooth fabric with a deep chocolate brown tone, they sit high at the waist with front pleats that create a clean, elongated line from hip to floor.</p>
<p>The full wide leg gives them a relaxed elegance that pairs effortlessly with a tucked-in blouse, a fitted knit, or a tailored blazer. Dressed up or dressed down, this trouser does the work for you.</p>
<h3>Details</h3>
<ul>
<li>High-rise waist with waistband</li>
<li>Front double-pleat detail</li>
<li>Full wide-leg silhouette</li>
<li>Side zip or hook fastening</li>
<li>Side slash pockets</li>
<li>Smooth structured fabric</li>
<li>Straight hem, floor-grazing length</li>
<li>Color: Chocolate Brown / Dark Espresso</li>
</ul>
<h3>Care</h3>
<ul>
<li>Dry clean recommended</li>
<li>Do not machine wash</li>
<li>Hang to store — avoid folding at the leg</li>
<li>Steam to remove creases</li>
</ul>',
    'images' => 
    array (
      0 => 'DeepBrownTailoredWide-LegTrousers.png',
    ),
    'sizes' => 
    array (
      0 => 'S',
      1 => 'M',
      2 => 'L',
      3 => 'XL',
    ),
    'has_size_option' => false,
    'colors' => 
    array (
    ),
    'filter_colors' => 
    array (
      0 => 'Chocolate Brown',
    ),
    'fabric' => 'Cotton',
    'fit' => 'Wide',
    'gender' => 'Female',
    'tags' => 
    array (
      0 => 'chocolate-brown',
      1 => 'high-waist',
      2 => 'trousers',
      3 => 'wide-leg',
      4 => 'womens-bottoms',
    ),
    'collections' => 
    array (
      0 => 'all',
      1 => 'bestsellers',
      2 => 'cyber-monday-sale',
      3 => 'under-299',
      4 => 'under-499',
      5 => 'trousers',
      6 => 'women',
      7 => 'occasion-wear',
      8 => 'everyday-essentials',
    ),
  ),
  'camel-oversized-turtleneck-sweater' => 
  array (
    'id' => 15420560048373,
    'slug' => 'camel-oversized-turtleneck-sweater',
    'title' => 'Camel Oversized Turtleneck Sweater',
    'vendor' => 'voltix-clothing-demo',
    'type' => 'Knitwear',
    'price' => 275,
    'compare_at_price' => NULL,
    'discount_pct' => 0,
    'is_new' => false,
    'in_stock' => true,
    'stock_count' => 21,
    'short_desc' => 'There is a reason the camel turtleneck never goes out of style. The Camel Oversized Turtleneck Sweater is cut in a soft, mid-weight knit with a generous roll neck and a relaxed boxy silhouette that feels as good as it looks. The warm camel tone works as a neutral anchor across every palette — equally at home over wide-leg trousers, tailored denim, or layered under a long coat.
Subtle vertical knit texture through the body adds quiet depth without competing with the clean, pared-back form. This is the sweater you reach for on repeat, all season long.
Details

Oversized boxy fit
Generous roll turtleneck collar
Long sleeves with ribbed cuffs
Ribbed hem band
Subtle vertical knit texture through body
Mid-weight soft knit fabric
Color: Camel / Warm Beige

Care

Hand wash cold or dry clean recommended
Lay flat to dry — do not tumble dry
Do not bleach
Cool iron on reverse if needed',
    'description_html' => '<p>There is a reason the camel turtleneck never goes out of style. The Camel Oversized Turtleneck Sweater is cut in a soft, mid-weight knit with a generous roll neck and a relaxed boxy silhouette that feels as good as it looks. The warm camel tone works as a neutral anchor across every palette — equally at home over wide-leg trousers, tailored denim, or layered under a long coat.</p>
<p>Subtle vertical knit texture through the body adds quiet depth without competing with the clean, pared-back form. This is the sweater you reach for on repeat, all season long.</p>
<h3>Details</h3>
<ul>
<li>Oversized boxy fit</li>
<li>Generous roll turtleneck collar</li>
<li>Long sleeves with ribbed cuffs</li>
<li>Ribbed hem band</li>
<li>Subtle vertical knit texture through body</li>
<li>Mid-weight soft knit fabric</li>
<li>Color: Camel / Warm Beige</li>
</ul>
<h3>Care</h3>
<ul>
<li>Hand wash cold or dry clean recommended</li>
<li>Lay flat to dry — do not tumble dry</li>
<li>Do not bleach</li>
<li>Cool iron on reverse if needed</li>
</ul>',
    'images' => 
    array (
      0 => 'CamelRibbedTurtleneckSweater.png',
    ),
    'sizes' => 
    array (
      0 => 'S',
      1 => 'M',
      2 => 'L',
      3 => 'XL',
    ),
    'has_size_option' => false,
    'colors' => 
    array (
    ),
    'filter_colors' => 
    array (
      0 => 'Camel',
    ),
    'fabric' => 'Cotton',
    'fit' => 'Relaxed',
    'gender' => 'Female',
    'tags' => 
    array (
      0 => 'camel',
      1 => 'oversized',
      2 => 'sweater',
      3 => 'turtleneck',
      4 => 'womens-knitwear',
    ),
    'collections' => 
    array (
      0 => 'all',
      1 => 'bestsellers',
      2 => 'cyber-monday-sale',
      3 => 'under-249',
      4 => 'under-299',
      5 => 'under-499',
      6 => 'women',
      7 => 'women-sweaters',
      8 => 'winter-edit',
      9 => 'everyday-essentials',
    ),
  ),
  'dark-chocolate-long-line-wool-coat' => 
  array (
    'id' => 15420558475509,
    'slug' => 'dark-chocolate-long-line-wool-coat',
    'title' => 'Dark Chocolate Long-Line Wool Coat',
    'vendor' => 'voltix-clothing-demo',
    'type' => 'Coats',
    'price' => 425,
    'compare_at_price' => NULL,
    'discount_pct' => 0,
    'is_new' => false,
    'in_stock' => true,
    'stock_count' => 15,
    'short_desc' => 'Understated but impossible to overlook. The Dark Chocolate Long-Line Wool Coat is cut in a rich, deep brown wool-blend that falls to a maxi length — commanding, elegant, and entirely effortless to wear.
The wide notched lapel and single-button fastening keep the silhouette clean and uninterrupted, while the straight-cut body with a subtle A-line flare offers a quietly refined structure. Wear it over everything from tailored separates to weekend basics — it elevates all of it.
Details

Long-line maxi length silhouette
Wide notched lapel collar
Single button fastening at front
Open-front relaxed drape below button
Straight cut with gentle A-line flare at hem
Welt side pockets
Smooth wool-blend fabric in deep chocolate brown
Fully lined interior
Color: Dark Chocolate / Deep Brown

Care

Dry clean recommended
Do not machine wash
Store on a wide-shoulder padded hanger
Steam to remove creases — do not iron directly',
    'description_html' => '<p>Understated but impossible to overlook. The Dark Chocolate Long-Line Wool Coat is cut in a rich, deep brown wool-blend that falls to a maxi length — commanding, elegant, and entirely effortless to wear.</p>
<p>The wide notched lapel and single-button fastening keep the silhouette clean and uninterrupted, while the straight-cut body with a subtle A-line flare offers a quietly refined structure. Wear it over everything from tailored separates to weekend basics — it elevates all of it.</p>
<h3>Details</h3>
<ul>
<li>Long-line maxi length silhouette</li>
<li>Wide notched lapel collar</li>
<li>Single button fastening at front</li>
<li>Open-front relaxed drape below button</li>
<li>Straight cut with gentle A-line flare at hem</li>
<li>Welt side pockets</li>
<li>Smooth wool-blend fabric in deep chocolate brown</li>
<li>Fully lined interior</li>
<li>Color: Dark Chocolate / Deep Brown</li>
</ul>
<h3>Care</h3>
<ul>
<li>Dry clean recommended</li>
<li>Do not machine wash</li>
<li>Store on a wide-shoulder padded hanger</li>
<li>Steam to remove creases — do not iron directly</li>
</ul>',
    'images' => 
    array (
      0 => 'MinimalistChocolateBrownWoolOvercoat.png',
    ),
    'sizes' => 
    array (
      0 => 'S',
      1 => 'M',
      2 => 'L',
      3 => 'XL',
    ),
    'has_size_option' => false,
    'colors' => 
    array (
    ),
    'filter_colors' => 
    array (
      0 => 'Chocolate Brown',
    ),
    'fabric' => 'Wool',
    'fit' => '',
    'gender' => 'Female',
    'tags' => 
    array (
      0 => 'chocolate-brown',
      1 => 'coat',
      2 => 'long-line',
      3 => 'maxi-coat',
      4 => 'womens-outerwear',
    ),
    'collections' => 
    array (
      0 => 'all',
      1 => 'bestsellers',
      2 => 'cyber-monday-sale',
      3 => 'under-499',
      4 => 'women',
      5 => 'women-coats',
      6 => 'winter-edit',
      7 => 'occasion-wear',
    ),
  ),
  'brooklyn-varsity-stripe-graphic-t-shirt' => 
  array (
    'id' => 15420555919605,
    'slug' => 'brooklyn-varsity-stripe-graphic-t-shirt',
    'title' => 'Brooklyn Varsity Stripe Graphic T-Shirt',
    'vendor' => 'voltix-clothing-demo',
    'type' => 'T-Shirts',
    'price' => 265,
    'compare_at_price' => 300,
    'discount_pct' => 12,
    'is_new' => true,
    'in_stock' => true,
    'stock_count' => 21,
    'short_desc' => 'The Brooklyn Varsity Stripe Graphic T-Shirt takes the classic American collegiate tee and gives it a downtown edge. Cut in a soft heathered slate blue cotton-blend, it features a white cursive "Brooklyn" script across the chest and a double white varsity stripe on each sleeve — the kind of detail that makes a simple tee feel considered.
Worn here with light-wash wide-leg jeans, it hits that effortless off-duty sweet spot — casual enough for a weekend, cool enough to dress up with a blazer or leather jacket. The slightly relaxed fit and heathered texture give it a worn-in feel right out of the box.
Details

Regular relaxed fit
Crew neckline
Short sleeves with double white varsity stripe at sleeve
"Brooklyn" script graphic print across chest in white
Heathered slate blue cotton-blend fabric
Soft, lightweight jersey
Color: Heather Slate Blue

Care

Machine wash cold, inside out to preserve print
Tumble dry low or hang to dry
Do not bleach
Do not iron directly on print',
    'description_html' => '<p>The Brooklyn Varsity Stripe Graphic T-Shirt takes the classic American collegiate tee and gives it a downtown edge. Cut in a soft heathered slate blue cotton-blend, it features a white cursive "Brooklyn" script across the chest and a double white varsity stripe on each sleeve — the kind of detail that makes a simple tee feel considered.</p>
<p>Worn here with light-wash wide-leg jeans, it hits that effortless off-duty sweet spot — casual enough for a weekend, cool enough to dress up with a blazer or leather jacket. The slightly relaxed fit and heathered texture give it a worn-in feel right out of the box.</p>
<h3>Details</h3>
<ul>
<li>Regular relaxed fit</li>
<li>Crew neckline</li>
<li>Short sleeves with double white varsity stripe at sleeve</li>
<li>"Brooklyn" script graphic print across chest in white</li>
<li>Heathered slate blue cotton-blend fabric</li>
<li>Soft, lightweight jersey</li>
<li>Color: Heather Slate Blue</li>
</ul>
<h3>Care</h3>
<ul>
<li>Machine wash cold, inside out to preserve print</li>
<li>Tumble dry low or hang to dry</li>
<li>Do not bleach</li>
<li>Do not iron directly on print</li>
</ul>',
    'images' => 
    array (
      0 => 'Rectangle_151295.png',
      1 => 'Rectangle_151299.png',
      2 => 'Rectangle_151296.png',
      3 => 'Rectangle_151298.png',
      4 => 'Rectangle_151297.png',
      5 => 'Rectangle_151300.png',
    ),
    'sizes' => 
    array (
      0 => 'S',
      1 => 'M',
      2 => 'L',
      3 => 'XL',
      4 => '2XL',
    ),
    'has_size_option' => true,
    'colors' => 
    array (
    ),
    'filter_colors' => 
    array (
      0 => 'Neutral',
    ),
    'fabric' => 'Cotton',
    'fit' => '',
    'gender' => 'Female',
    'tags' => 
    array (
      0 => 'badge_New',
      1 => 'brooklyn',
      2 => 'graphic-tee',
      3 => 't-shirt',
      4 => 'varsity',
      5 => 'womens-tops',
    ),
    'collections' => 
    array (
      0 => 'all',
      1 => 'bestsellers',
      2 => 'cyber-monday-sale',
      3 => 'spring-summer',
      4 => 'sale',
      5 => 'under-249',
      6 => 'under-299',
      7 => 'under-499',
      8 => 'women',
      9 => 'shirt-women',
      10 => 'women-t-shirts',
      11 => 'black-friday-sale',
      12 => 'end-of-season-sale',
      13 => 'everyday-essentials',
      14 => 't-shirts',
      15 => 'just-in',
    ),
  ),
  'mint-crew-neck-cotton-t-shirt' => 
  array (
    'id' => 15420550971637,
    'slug' => 'mint-crew-neck-cotton-t-shirt',
    'title' => 'Mint Crew-Neck Cotton T-Shirt',
    'vendor' => 'voltix-clothing-demo',
    'type' => 'T-Shirts',
    'price' => 299,
    'compare_at_price' => NULL,
    'discount_pct' => 0,
    'is_new' => false,
    'in_stock' => true,
    'stock_count' => 17,
    'short_desc' => 'Some pieces earn their place in your wardrobe by just being exactly right. The Mint Crew-Neck Cotton T-Shirt is clean, comfortable, and effortlessly wearable — cut in a soft cotton jersey with a relaxed but not oversized fit that works tucked in, half-tucked, or worn loose.
The cool mint tone sits beautifully against light denim, making this a natural pairing for wide-leg jeans, barrel-leg trousers, or shorts. It\'s the kind of top you stop noticing because it just works, every single time.
Details

Regular fit
Crew neckline
Short sleeves with clean-cut hem
Straight hem, slightly longer at the back
Soft cotton jersey fabric
No print, no logo — clean and minimal
Color: Mint / Aqua Blue

Care

Machine wash cold
Tumble dry low or hang to dry
Do not bleach
Cool iron if needed',
    'description_html' => '<p>Some pieces earn their place in your wardrobe by just being exactly right. The Mint Crew-Neck Cotton T-Shirt is clean, comfortable, and effortlessly wearable — cut in a soft cotton jersey with a relaxed but not oversized fit that works tucked in, half-tucked, or worn loose.</p>
<p>The cool mint tone sits beautifully against light denim, making this a natural pairing for wide-leg jeans, barrel-leg trousers, or shorts. It\'s the kind of top you stop noticing because it just works, every single time.</p>
<h3>Details</h3>
<ul>
<li>Regular fit</li>
<li>Crew neckline</li>
<li>Short sleeves with clean-cut hem</li>
<li>Straight hem, slightly longer at the back</li>
<li>Soft cotton jersey fabric</li>
<li>No print, no logo — clean and minimal</li>
<li>Color: Mint / Aqua Blue</li>
</ul>
<h3>Care</h3>
<ul>
<li>Machine wash cold</li>
<li>Tumble dry low or hang to dry</li>
<li>Do not bleach</li>
<li>Cool iron if needed</li>
</ul>',
    'images' => 
    array (
      0 => 'Rectangle_151252.png',
      1 => 'Rectangle_151284.png',
      2 => 'Rectangle_151285.png',
      3 => 'Rectangle_151286.png',
      4 => 'Rectangle_151288.png',
      5 => 'Rectangle_151287.png',
    ),
    'sizes' => 
    array (
      0 => 'S',
      1 => 'M',
      2 => 'L',
      3 => 'XL',
      4 => '2XL',
    ),
    'has_size_option' => true,
    'colors' => 
    array (
    ),
    'filter_colors' => 
    array (
      0 => 'Mint',
    ),
    'fabric' => 'Cotton',
    'fit' => '',
    'gender' => 'Female',
    'tags' => 
    array (
      0 => 'cotton',
      1 => 'crew-neck',
      2 => 'mint',
      3 => 't-shirt',
      4 => 'womens-tops',
    ),
    'collections' => 
    array (
      0 => 'all',
      1 => 'bestsellers',
      2 => 'spring-summer',
      3 => 'under-249',
      4 => 'under-299',
      5 => 'under-499',
      6 => 'women',
      7 => 'shirt-women',
      8 => 'women-t-shirts',
      9 => 'everyday-essentials',
      10 => 't-shirts',
    ),
  ),
  'abstract-colour-block-knit-cardigan' => 
  array (
    'id' => 15420542877941,
    'slug' => 'abstract-colour-block-knit-cardigan',
    'title' => 'Abstract Colour-Block Knit Cardigan',
    'vendor' => 'voltix-clothing-demo',
    'type' => 'Knitwear',
    'price' => 440,
    'compare_at_price' => NULL,
    'discount_pct' => 0,
    'is_new' => false,
    'in_stock' => true,
    'stock_count' => 15,
    'short_desc' => 'The Abstract Colour-Block Knit Cardigan isn\'t following a pattern — it\'s setting one. Cut in a relaxed, oversized silhouette, this cardigan features a bold intarsia-knit design that sweeps across the body in organic, fluid shapes of sage green, warm taupe, and cream. No two angles look quite the same.
Wear it open over a white shirt and dark tailored trousers for that effortless smart-casual balance, or layer it as a statement piece over a simple tee. The dark button fastening and ribbed cuffs and hem ground the design with clean, structured detail.
Details

Oversized relaxed fit
V-neckline with ribbed trim
Button-down front with dark tortoiseshell-tone buttons
Abstract intarsia colour-block knit pattern
Ribbed cuffs and hem
Colors: Cream, Sage Green, Warm Taupe
Knitted fabric — mid-weight

Care

Hand wash cold or dry clean recommended
Lay flat to dry — do not tumble dry
Do not bleach
Cool iron on reverse only',
    'description_html' => '<p>The Abstract Colour-Block Knit Cardigan isn\'t following a pattern — it\'s setting one. Cut in a relaxed, oversized silhouette, this cardigan features a bold intarsia-knit design that sweeps across the body in organic, fluid shapes of sage green, warm taupe, and cream. No two angles look quite the same.</p>
<p>Wear it open over a white shirt and dark tailored trousers for that effortless smart-casual balance, or layer it as a statement piece over a simple tee. The dark button fastening and ribbed cuffs and hem ground the design with clean, structured detail.</p>
<h3>Details</h3>
<ul>
<li>Oversized relaxed fit</li>
<li>V-neckline with ribbed trim</li>
<li>Button-down front with dark tortoiseshell-tone buttons</li>
<li>Abstract intarsia colour-block knit pattern</li>
<li>Ribbed cuffs and hem</li>
<li>Colors: Cream, Sage Green, Warm Taupe</li>
<li>Knitted fabric — mid-weight</li>
</ul>
<h3>Care</h3>
<ul>
<li>Hand wash cold or dry clean recommended</li>
<li>Lay flat to dry — do not tumble dry</li>
<li>Do not bleach</li>
<li>Cool iron on reverse only</li>
</ul>',
    'images' => 
    array (
      0 => 'Rectangle_151180.png',
      1 => 'Rectangle_151181.png',
      2 => 'Rectangle_151182.png',
      3 => 'Rectangle_151183.png',
      4 => 'Rectangle_151184.png',
      5 => 'Rectangle_151185.png',
    ),
    'sizes' => 
    array (
      0 => 'S',
      1 => 'M',
      2 => 'L',
    ),
    'has_size_option' => true,
    'colors' => 
    array (
    ),
    'filter_colors' => 
    array (
      0 => 'Neutral',
    ),
    'fabric' => 'Wool',
    'fit' => 'Relaxed',
    'gender' => 'Male',
    'tags' => 
    array (
      0 => 'cardigan',
      1 => 'colour-block',
      2 => 'knitwear',
      3 => 'mens-knitwear',
      4 => 'oversized',
    ),
    'collections' => 
    array (
      0 => 'all',
      1 => 'bestsellers',
      2 => 'cyber-monday-sale',
      3 => 'under-499',
      4 => 'men',
      5 => 'men-sweaters',
      6 => 'sweaters',
    ),
  ),
  'beige-plaid-double-breasted-overcoat' => 
  array (
    'id' => 15420540190965,
    'slug' => 'beige-plaid-double-breasted-overcoat',
    'title' => 'Beige Plaid Double-Breasted Overcoat',
    'vendor' => 'voltix-clothing-demo',
    'type' => 'Coats',
    'price' => 650,
    'compare_at_price' => 699,
    'discount_pct' => 7,
    'is_new' => false,
    'in_stock' => true,
    'stock_count' => 17,
    'short_desc' => 'Some coats are just coats. This one is a statement. The Beige Plaid Double-Breasted Overcoat is cut in a heritage-check wool-blend with a warm oatmeal base and rich brown windowpane plaid — the kind of pattern that looks better the closer you get.
Worn here with a cream turtleneck, dark trousers, and a mocha scarf, it embodies that effortlessly put-together winter aesthetic — sharp without trying too hard. Long enough to command a room, relaxed enough to feel entirely comfortable in it.
Details

Long-line silhouette, knee-length
Double-breasted front with dark button fastening
Wide notched lapel collar
Two-button sleeve cuffs
Welt side pockets
Centre back vent
Heritage windowpane plaid in beige and brown
Wool-blend fabric
Fully lined interior
Color: Beige / Brown Plaid

Care

Dry clean recommended
Do not machine wash
Store on a wide-shoulder hanger
Steam to remove creases',
    'description_html' => '<p>Some coats are just coats. This one is a statement. The Beige Plaid Double-Breasted Overcoat is cut in a heritage-check wool-blend with a warm oatmeal base and rich brown windowpane plaid — the kind of pattern that looks better the closer you get.</p>
<p>Worn here with a cream turtleneck, dark trousers, and a mocha scarf, it embodies that effortlessly put-together winter aesthetic — sharp without trying too hard. Long enough to command a room, relaxed enough to feel entirely comfortable in it.</p>
<h3>Details</h3>
<ul>
<li>Long-line silhouette, knee-length</li>
<li>Double-breasted front with dark button fastening</li>
<li>Wide notched lapel collar</li>
<li>Two-button sleeve cuffs</li>
<li>Welt side pockets</li>
<li>Centre back vent</li>
<li>Heritage windowpane plaid in beige and brown</li>
<li>Wool-blend fabric</li>
<li>Fully lined interior</li>
<li>Color: Beige / Brown Plaid</li>
</ul>
<h3>Care</h3>
<ul>
<li>Dry clean recommended</li>
<li>Do not machine wash</li>
<li>Store on a wide-shoulder hanger</li>
<li>Steam to remove creases</li>
</ul>',
    'images' => 
    array (
      0 => 'Rectangle_151090_1.png',
      1 => 'Rectangle_151137.png',
      2 => 'Rectangle_151138.png',
      3 => 'Rectangle_151139.png',
    ),
    'sizes' => 
    array (
      0 => 'S',
      1 => 'M',
      2 => 'L',
    ),
    'has_size_option' => true,
    'colors' => 
    array (
    ),
    'filter_colors' => 
    array (
      0 => 'Beige',
    ),
    'fabric' => 'Cotton',
    'fit' => '',
    'gender' => 'Male',
    'tags' => 
    array (
      0 => 'coat',
      1 => 'double-breasted',
      2 => 'mens-outerwear',
      3 => 'overcoat',
      4 => 'plaid',
    ),
    'collections' => 
    array (
      0 => 'all',
      1 => 'bestsellers',
      2 => 'sale',
      3 => 'men',
      4 => 'men-coats',
      5 => 'winter-edit',
      6 => 'black-friday-sale',
      7 => 'end-of-season-sale',
      8 => 'occasion-wear',
      9 => 'coats',
    ),
  ),
  'powder-blue-belted-wrap-coat' => 
  array (
    'id' => 15420539437301,
    'slug' => 'powder-blue-belted-wrap-coat',
    'title' => 'Powder Blue Belted Wrap Coat',
    'vendor' => 'voltix-clothing-demo',
    'type' => 'Coats',
    'price' => 574,
    'compare_at_price' => NULL,
    'discount_pct' => 0,
    'is_new' => false,
    'in_stock' => true,
    'stock_count' => 15,
    'short_desc' => 'Winter dressing doesn\'t have to be somber. The Powder Blue Belted Wrap Coat brings a breath of fresh air to cold-weather wardrobes — cut in a soft, luxurious wool-blend fabric in a serene sky blue that feels as light as it looks warm.
The oversized shawl collar with a subtle faux-fur trim lining adds a touch of tactile luxury, while the self-tie belt at the waist creates a flattering, cinched silhouette that transitions beautifully from day to evening. Pair it over a coordinating blue turtleneck for a tonal winter moment, or let it be the color pop over neutrals.
Details

Wrap silhouette with self-tie belt
Oversized shawl collar with faux-fur trim lining
No button fastening — secured by belt
Side slip pockets
Centre back seam with slight A-line flare
Soft wool-blend fabric
Fully lined interior
Color: Powder Blue / Sky

Care

Dry clean recommended
Do not machine wash
Store on a padded hanger
Steam to remove creases — do not iron directly',
    'description_html' => '<p>Winter dressing doesn\'t have to be somber. The Powder Blue Belted Wrap Coat brings a breath of fresh air to cold-weather wardrobes — cut in a soft, luxurious wool-blend fabric in a serene sky blue that feels as light as it looks warm.</p>
<p>The oversized shawl collar with a subtle faux-fur trim lining adds a touch of tactile luxury, while the self-tie belt at the waist creates a flattering, cinched silhouette that transitions beautifully from day to evening. Pair it over a coordinating blue turtleneck for a tonal winter moment, or let it be the color pop over neutrals.</p>
<h3>Details</h3>
<ul>
<li>Wrap silhouette with self-tie belt</li>
<li>Oversized shawl collar with faux-fur trim lining</li>
<li>No button fastening — secured by belt</li>
<li>Side slip pockets</li>
<li>Centre back seam with slight A-line flare</li>
<li>Soft wool-blend fabric</li>
<li>Fully lined interior</li>
<li>Color: Powder Blue / Sky</li>
</ul>
<h3>Care</h3>
<ul>
<li>Dry clean recommended</li>
<li>Do not machine wash</li>
<li>Store on a padded hanger</li>
<li>Steam to remove creases — do not iron directly</li>
</ul>',
    'images' => 
    array (
      0 => 'Rectangle_151272.png',
      1 => 'Rectangle_151273.png',
      2 => 'Rectangle_151277.png',
      3 => 'Rectangle_151274.png',
      4 => 'Rectangle_151276.png',
      5 => 'Rectangle_151275.png',
    ),
    'sizes' => 
    array (
      0 => 'S',
      1 => 'M',
      2 => 'L',
      3 => 'XL',
    ),
    'has_size_option' => true,
    'colors' => 
    array (
    ),
    'filter_colors' => 
    array (
      0 => 'Blue',
    ),
    'fabric' => 'Cotton',
    'fit' => '',
    'gender' => 'Female',
    'tags' => 
    array (
      0 => 'belted',
      1 => 'coat',
      2 => 'powder-blue',
      3 => 'womens-outerwear',
      4 => 'wrap-coat',
    ),
    'collections' => 
    array (
      0 => 'all',
      1 => 'bestsellers',
      2 => 'women-coats',
      3 => 'under-499',
      4 => 'women',
      5 => 'winter-edit',
      6 => 'occasion-wear',
      7 => 'coats',
    ),
  ),
  'grey-boucle-wool-blend-coat' => 
  array (
    'id' => 15420534423797,
    'slug' => 'grey-boucle-wool-blend-coat',
    'title' => 'Grey Bouclé Wool-Blend Coat',
    'vendor' => 'voltix-clothing-demo',
    'type' => 'Coats',
    'price' => 555,
    'compare_at_price' => 620,
    'discount_pct' => 10,
    'is_new' => true,
    'in_stock' => true,
    'stock_count' => 23,
    'short_desc' => 'There are coats you wear, and then there\'s the one you reach for without thinking. The Grey Bouclé Wool-Blend Coat is that coat. Cut in a rich, textured bouclé fabric with a warm grey tone, it carries the kind of effortless weight that makes a winter outfit feel complete the moment you put it on.
The slightly relaxed silhouette sits just below the hip, making it equally elegant over tailored trousers or casual cream wide-legs. Style it with a plaid scarf for that layered, cosy-chic look — or let the coat speak for itself.
Details

Relaxed fit, hip-length
Notched lapel collar
Single button fastening at front
Side welt pockets
Centre back seam with gentle A-line flare
Textured bouclé wool-blend fabric
Fully lined interior
Color: Heather Grey

Care

Dry clean recommended
Do not machine wash
Store on a padded hanger
Steam to remove creases',
    'description_html' => '<p>There are coats you wear, and then there\'s the one you reach for without thinking. The Grey Bouclé Wool-Blend Coat is that coat. Cut in a rich, textured bouclé fabric with a warm grey tone, it carries the kind of effortless weight that makes a winter outfit feel complete the moment you put it on.</p>
<p>The slightly relaxed silhouette sits just below the hip, making it equally elegant over tailored trousers or casual cream wide-legs. Style it with a plaid scarf for that layered, cosy-chic look — or let the coat speak for itself.</p>
<h3>Details</h3>
<ul>
<li>Relaxed fit, hip-length</li>
<li>Notched lapel collar</li>
<li>Single button fastening at front</li>
<li>Side welt pockets</li>
<li>Centre back seam with gentle A-line flare</li>
<li>Textured bouclé wool-blend fabric</li>
<li>Fully lined interior</li>
<li>Color: Heather Grey</li>
</ul>
<h3>Care</h3>
<ul>
<li>Dry clean recommended</li>
<li>Do not machine wash</li>
<li>Store on a padded hanger</li>
<li>Steam to remove creases</li>
</ul>',
    'images' => 
    array (
      0 => 'Rectangle_151266.png',
      1 => 'Rectangle_151270.png',
      2 => 'Rectangle_151268.png',
      3 => 'Rectangle_151269.png',
      4 => 'Rectangle_151271.png',
      5 => 'Rectangle_151267.png',
    ),
    'sizes' => 
    array (
      0 => 'S',
      1 => 'M',
      2 => 'L',
      3 => 'XL',
    ),
    'has_size_option' => true,
    'colors' => 
    array (
    ),
    'filter_colors' => 
    array (
      0 => 'Grey',
    ),
    'fabric' => 'Wool',
    'fit' => '',
    'gender' => 'Female',
    'tags' => 
    array (
      0 => 'badge_New',
      1 => 'boucle',
      2 => 'coat',
      3 => 'grey',
      4 => 'womens-outerwear',
      5 => 'wool',
    ),
    'collections' => 
    array (
      0 => 'all',
      1 => 'bestsellers',
      2 => 'women-coats',
      3 => 'sale',
      4 => 'under-499',
      5 => 'women',
      6 => 'winter-edit',
      7 => 'black-friday-sale',
      8 => 'end-of-season-sale',
      9 => 'occasion-wear',
      10 => 'coats',
      11 => 'just-in',
    ),
  ),
  'taupe-oversized-linen-shirt' => 
  array (
    'id' => 15420527247605,
    'slug' => 'taupe-oversized-linen-shirt',
    'title' => 'Taupe Oversized Linen Shirt',
    'vendor' => 'voltix-clothing-demo',
    'type' => 'Shirts',
    'price' => 325,
    'compare_at_price' => NULL,
    'discount_pct' => 0,
    'is_new' => false,
    'in_stock' => true,
    'stock_count' => 21,
    'short_desc' => 'The Taupe Oversized Linen Shirt is the kind of layering piece that makes every outfit feel more considered. Cut from a lightweight linen-blend in a warm taupe tone, it drapes with a natural ease that looks effortless whether worn open over a crop or buttoned up on its own.
Tonal snap buttons, roll-tab sleeves, and a curved hem that falls longer at the back give this shirt understated detail that rewards a closer look. Pair it with cream wide-leg trousers for a tonal summer look, or throw it over denim for contrast.
Details

Oversized relaxed fit
Classic point collar
Full-length button-down placket with tonal snap/press buttons
Long sleeves with roll-tab cuff detail
Back yoke with box pleat
Curved hem, longer at the back
Lightweight linen-blend fabric
Color: Taupe / Warm Mocha

Care

Machine wash cold on gentle cycle
Hang to dry or lay flat
Warm iron on reverse if needed
Do not tumble dry',
    'description_html' => '<p>The Taupe Oversized Linen Shirt is the kind of layering piece that makes every outfit feel more considered. Cut from a lightweight linen-blend in a warm taupe tone, it drapes with a natural ease that looks effortless whether worn open over a crop or buttoned up on its own.</p>
<p>Tonal snap buttons, roll-tab sleeves, and a curved hem that falls longer at the back give this shirt understated detail that rewards a closer look. Pair it with cream wide-leg trousers for a tonal summer look, or throw it over denim for contrast.</p>
<h3>Details</h3>
<ul>
<li>Oversized relaxed fit</li>
<li>Classic point collar</li>
<li>Full-length button-down placket with tonal snap/press buttons</li>
<li>Long sleeves with roll-tab cuff detail</li>
<li>Back yoke with box pleat</li>
<li>Curved hem, longer at the back</li>
<li>Lightweight linen-blend fabric</li>
<li>Color: Taupe / Warm Mocha</li>
</ul>
<h3>Care</h3>
<ul>
<li>Machine wash cold on gentle cycle</li>
<li>Hang to dry or lay flat</li>
<li>Warm iron on reverse if needed</li>
<li>Do not tumble dry</li>
</ul>',
    'images' => 
    array (
      0 => 'Rectangle_151245.png',
      1 => 'Rectangle_151249.png',
      2 => 'Rectangle_151251.png',
      3 => 'Rectangle_151248.png',
      4 => 'Rectangle_151250.png',
    ),
    'sizes' => 
    array (
      0 => 'S',
      1 => 'M',
      2 => 'L',
      3 => 'XL',
      4 => '2XL',
    ),
    'has_size_option' => true,
    'colors' => 
    array (
    ),
    'filter_colors' => 
    array (
      0 => 'Taupe',
    ),
    'fabric' => 'Linen',
    'fit' => 'Relaxed',
    'gender' => 'Female',
    'tags' => 
    array (
      0 => 'linen',
      1 => 'oversized',
      2 => 'shirt',
      3 => 'taupe',
      4 => 'womens-tops',
    ),
    'collections' => 
    array (
      0 => 'all',
      1 => 'bestsellers',
      2 => 'cyber-monday-sale',
      3 => 'shirt-women',
      4 => 'under-299',
      5 => 'under-499',
      6 => 'women',
      7 => 'everyday-essentials',
      8 => 'shirt',
    ),
  ),
  'blush-pink-oversized-linen-shirt' => 
  array (
    'id' => 15420521873653,
    'slug' => 'blush-pink-oversized-linen-shirt',
    'title' => 'Blush Pink Oversized Linen Shirt',
    'vendor' => 'voltix-clothing-demo',
    'type' => 'Shirts',
    'price' => 300,
    'compare_at_price' => 345,
    'discount_pct' => 13,
    'is_new' => false,
    'in_stock' => true,
    'stock_count' => 11,
    'short_desc' => 'The Blush Pink Oversized Linen Shirt is the kind of piece that makes a Saturday morning feel curated. Cut in a relaxed, slightly oversized silhouette from a lightweight linen-blend fabric, it drapes beautifully whether worn open over a white tank or buttoned up as a standalone top.
The warm blush tone is versatile enough to pair with neutrals, whites, and even denim — effortlessly bridging the gap between casual and polished. Roll the sleeves, tie the hem, or let it fall long. It works every way.
Details

Oversized relaxed fit
Classic point collar
Full-length button-down placket with white buttons
Long sleeves with roll-tab cuff detail
Back yoke with pleat for ease of movement
Curved hem, longer at the back
Lightweight linen-blend fabric
Color: Blush Pink

Care

Machine wash cold on gentle cycle
Hang to dry or lay flat
Warm iron on reverse if needed
Do not tumble dry',
    'description_html' => '<p>The Blush Pink Oversized Linen Shirt is the kind of piece that makes a Saturday morning feel curated. Cut in a relaxed, slightly oversized silhouette from a lightweight linen-blend fabric, it drapes beautifully whether worn open over a white tank or buttoned up as a standalone top.</p>
<p>The warm blush tone is versatile enough to pair with neutrals, whites, and even denim — effortlessly bridging the gap between casual and polished. Roll the sleeves, tie the hem, or let it fall long. It works every way.</p>
<h3>Details</h3>
<ul>
<li>Oversized relaxed fit</li>
<li>Classic point collar</li>
<li>Full-length button-down placket with white buttons</li>
<li>Long sleeves with roll-tab cuff detail</li>
<li>Back yoke with pleat for ease of movement</li>
<li>Curved hem, longer at the back</li>
<li>Lightweight linen-blend fabric</li>
<li>Color: Blush Pink</li>
</ul>
<h3>Care</h3>
<ul>
<li>Machine wash cold on gentle cycle</li>
<li>Hang to dry or lay flat</li>
<li>Warm iron on reverse if needed</li>
<li>Do not tumble dry</li>
</ul>',
    'images' => 
    array (
      0 => 'Rectangle_151192.png',
      1 => 'Rectangle_151198.png',
      2 => 'Rectangle_151242.png',
      3 => 'Rectangle_151244.png',
      4 => 'Rectangle_151243.png',
    ),
    'sizes' => 
    array (
      0 => 'S',
      1 => 'M',
      2 => 'L',
    ),
    'has_size_option' => true,
    'colors' => 
    array (
    ),
    'filter_colors' => 
    array (
      0 => 'Blush Pink',
    ),
    'fabric' => 'Linen',
    'fit' => 'Relaxed',
    'gender' => 'Female',
    'tags' => 
    array (
      0 => 'blush-pink',
      1 => 'linen',
      2 => 'oversized',
      3 => 'shirt',
      4 => 'womens-tops',
    ),
    'collections' => 
    array (
      0 => 'all',
      1 => 'bestsellers',
      2 => 'cyber-monday-sale',
      3 => 'shirt-women',
      4 => 'spring-summer',
      5 => 'sale',
      6 => 'under-299',
      7 => 'under-499',
      8 => 'women',
      9 => 'black-friday-sale',
      10 => 'end-of-season-sale',
      11 => 'everyday-essentials',
      12 => 'shirt',
    ),
  ),
  'medium-wash-straight-leg-jeans' => 
  array (
    'id' => 15420513452277,
    'slug' => 'medium-wash-straight-leg-jeans',
    'title' => 'Medium Wash Straight-Leg Jeans',
    'vendor' => 'voltix-clothing-demo',
    'type' => 'Jeans',
    'price' => 559,
    'compare_at_price' => NULL,
    'discount_pct' => 0,
    'is_new' => false,
    'in_stock' => true,
    'stock_count' => 13,
    'short_desc' => 'Clean lines, honest denim. The Medium Wash Straight-Leg Jeans are built around a classic mid-rise fit that sits just right — not too loose, never too tight. A medium indigo wash with subtle fading gives them that worn-in character without looking overdone, making them as comfortable paired with a linen shirt and loafers as they are with a hoodie and sneakers.
This is the kind of denim that becomes a default. The one you grab without thinking, and always feel right wearing.
Details

Classic straight-leg fit
Mid-rise waistband with zip fly and button closure
5-pocket construction
Medium indigo wash with subtle whiskering and fading
Blue contrast stitching at hem and seams
Full-length inseam
Color: Medium Wash Blue

Care

Machine wash cold, inside out
Tumble dry low or hang to dry
Do not bleach
Warm iron on reverse if needed',
    'description_html' => '<p>Clean lines, honest denim. The Medium Wash Straight-Leg Jeans are built around a classic mid-rise fit that sits just right — not too loose, never too tight. A medium indigo wash with subtle fading gives them that worn-in character without looking overdone, making them as comfortable paired with a linen shirt and loafers as they are with a hoodie and sneakers.</p>
<p>This is the kind of denim that becomes a default. The one you grab without thinking, and always feel right wearing.</p>
<h3>Details</h3>
<ul>
<li>Classic straight-leg fit</li>
<li>Mid-rise waistband with zip fly and button closure</li>
<li>5-pocket construction</li>
<li>Medium indigo wash with subtle whiskering and fading</li>
<li>Blue contrast stitching at hem and seams</li>
<li>Full-length inseam</li>
<li>Color: Medium Wash Blue</li>
</ul>
<h3>Care</h3>
<ul>
<li>Machine wash cold, inside out</li>
<li>Tumble dry low or hang to dry</li>
<li>Do not bleach</li>
<li>Warm iron on reverse if needed</li>
</ul>',
    'images' => 
    array (
      0 => 'Rectangle_151119.png',
      1 => 'Rectangle_151120.png',
      2 => 'Rectangle_151121.png',
      3 => 'Rectangle_151124.png',
      4 => 'Rectangle_151122.png',
      5 => 'Rectangle_151123.png',
    ),
    'sizes' => 
    array (
      0 => '28',
      1 => '30',
      2 => '32',
      3 => '34',
      4 => '36',
    ),
    'has_size_option' => true,
    'colors' => 
    array (
    ),
    'filter_colors' => 
    array (
      0 => 'Medium Wash',
    ),
    'fabric' => 'Denim',
    'fit' => 'Straight leg',
    'gender' => 'Male',
    'tags' => 
    array (
      0 => 'classic-denim',
      1 => 'jeans',
      2 => 'medium-wash',
      3 => 'mens-jeans',
      4 => 'straight-leg',
    ),
    'collections' => 
    array (
      0 => 'all',
      1 => 'bestsellers',
      2 => 'under-499',
      3 => 'men',
      4 => 'men-jeans',
      5 => 'jeans',
    ),
  ),
  'stone-relaxed-straight-leg-jeans' => 
  array (
    'id' => 15420510011637,
    'slug' => 'stone-relaxed-straight-leg-jeans',
    'title' => 'Stone Relaxed Straight-Leg Jeans',
    'vendor' => 'voltix-clothing-demo',
    'type' => 'Jeans',
    'price' => 467,
    'compare_at_price' => NULL,
    'discount_pct' => 0,
    'is_new' => false,
    'in_stock' => true,
    'stock_count' => 13,
    'short_desc' => 'Some jeans you save for the weekend. These you\'ll reach for every day. The Stone Relaxed Straight-Leg Jeans are cut in a warm stone-washed fabric that sits comfortably at the waist and flows straight through the leg — roomy enough to move freely, tailored enough to look intentional.
Paired here with a crisp white shirt and clean sneakers, they embody that effortless dressed-down-but-put-together energy. A true wardrobe cornerstone in a neutral that works with everything.
Details

Relaxed straight-leg fit
Mid-rise waistband with zip fly and button closure
5-pocket construction
Tonal contrast stitching throughout
Full-length inseam with slight stacking at hem
Color: Stone / Warm Beige

Care

Machine wash cold, inside out
Tumble dry low or hang to dry
Do not bleach
Warm iron if needed, avoid print areas',
    'description_html' => '<p>Some jeans you save for the weekend. These you\'ll reach for every day. The Stone Relaxed Straight-Leg Jeans are cut in a warm stone-washed fabric that sits comfortably at the waist and flows straight through the leg — roomy enough to move freely, tailored enough to look intentional.</p>
<p>Paired here with a crisp white shirt and clean sneakers, they embody that effortless dressed-down-but-put-together energy. A true wardrobe cornerstone in a neutral that works with everything.</p>
<h3>Details</h3>
<ul>
<li>Relaxed straight-leg fit</li>
<li>Mid-rise waistband with zip fly and button closure</li>
<li>5-pocket construction</li>
<li>Tonal contrast stitching throughout</li>
<li>Full-length inseam with slight stacking at hem</li>
<li>Color: Stone / Warm Beige</li>
</ul>
<h3>Care</h3>
<ul>
<li>Machine wash cold, inside out</li>
<li>Tumble dry low or hang to dry</li>
<li>Do not bleach</li>
<li>Warm iron if needed, avoid print areas</li>
</ul>',
    'images' => 
    array (
      0 => 'Rectangle_151107.png',
      1 => 'Rectangle_151108.png',
      2 => 'Rectangle_151109.png',
      3 => 'Rectangle_151111.png',
      4 => 'Rectangle_151112.png',
      5 => 'Rectangle_151110.png',
    ),
    'sizes' => 
    array (
      0 => '28',
      1 => '30',
      2 => '32',
      3 => '34',
      4 => '36',
    ),
    'has_size_option' => true,
    'colors' => 
    array (
    ),
    'filter_colors' => 
    array (
      0 => 'Stone',
    ),
    'fabric' => 'Denim',
    'fit' => 'Straight leg',
    'gender' => 'Male',
    'tags' => 
    array (
      0 => 'jeans',
      1 => 'mens-denim',
      2 => 'relaxed-fit',
      3 => 'stone',
      4 => 'straight-leg',
    ),
    'collections' => 
    array (
      0 => 'all',
      1 => 'bestsellers',
      2 => 'under-499',
      3 => 'men',
      4 => 'men-jeans',
      5 => 'jeans',
    ),
  ),
  'sand-oversized-blazer' => 
  array (
    'id' => 15420508668149,
    'slug' => 'sand-oversized-blazer',
    'title' => 'Sand Oversized Blazer',
    'vendor' => 'voltix-clothing-demo',
    'type' => 'Blazers',
    'price' => 755,
    'compare_at_price' => 799,
    'discount_pct' => 6,
    'is_new' => false,
    'in_stock' => true,
    'stock_count' => 21,
    'short_desc' => 'The Sand Oversized Blazer is the kind of piece that makes getting dressed feel effortless. Cut in a warm sand-toned fabric with a relaxed, slightly oversized silhouette, it strikes the perfect balance between structure and ease. Wear it open over a white tank and wide-leg trousers for a complete tonal look — or throw it over a slip dress when the evening calls for something more.
The ruched sleeve detail adds a subtle editorial touch, while the clean back vent and center seam keep the tailoring honest. A blazer that works as hard as you do, without ever looking like it\'s trying.
Details

Relaxed oversized fit
Notched lapel collar
Single button fastening
Chest patch pocket
Ruched long sleeves with button cuffs
Centre back vent
Lined interior
Color: Sand / Warm Beige

Care

Dry clean recommended
Or machine wash cold on delicate cycle
Hang to dry, do not tumble dry
Cool iron on reverse if needed',
    'description_html' => '<p>The Sand Oversized Blazer is the kind of piece that makes getting dressed feel effortless. Cut in a warm sand-toned fabric with a relaxed, slightly oversized silhouette, it strikes the perfect balance between structure and ease. Wear it open over a white tank and wide-leg trousers for a complete tonal look — or throw it over a slip dress when the evening calls for something more.</p>
<p>The ruched sleeve detail adds a subtle editorial touch, while the clean back vent and center seam keep the tailoring honest. A blazer that works as hard as you do, without ever looking like it\'s trying.</p>
<h3>Details</h3>
<ul>
<li>Relaxed oversized fit</li>
<li>Notched lapel collar</li>
<li>Single button fastening</li>
<li>Chest patch pocket</li>
<li>Ruched long sleeves with button cuffs</li>
<li>Centre back vent</li>
<li>Lined interior</li>
<li>Color: Sand / Warm Beige</li>
</ul>
<h3>Care</h3>
<ul>
<li>Dry clean recommended</li>
<li>Or machine wash cold on delicate cycle</li>
<li>Hang to dry, do not tumble dry</li>
<li>Cool iron on reverse if needed</li>
</ul>',
    'images' => 
    array (
      0 => 'Rectangle_151005.png',
      1 => 'Rectangle_151021.png',
      2 => 'Rectangle_151025.png',
      3 => 'Rectangle_151024.png',
      4 => 'Rectangle_151023.png',
      5 => 'Rectangle_151022.png',
    ),
    'sizes' => 
    array (
      0 => 'S',
      1 => 'M',
      2 => 'L',
      3 => 'XL',
    ),
    'has_size_option' => false,
    'colors' => 
    array (
    ),
    'filter_colors' => 
    array (
      0 => 'Sand',
    ),
    'fabric' => 'Cotton',
    'fit' => 'Relaxed',
    'gender' => 'Female',
    'tags' => 
    array (
      0 => 'blazer',
      1 => 'oversized',
      2 => 'sand',
      3 => 'tailored',
      4 => 'womens-outerwear',
    ),
    'collections' => 
    array (
      0 => 'all',
      1 => 'bestsellers',
      2 => 'sale',
      3 => 'women',
      4 => 'black-friday-sale',
      5 => 'end-of-season-sale',
      6 => 'occasion-wear',
    ),
  ),
  'black-wide-leg-pleated-trousers' => 
  array (
    'id' => 15420507619573,
    'slug' => 'black-wide-leg-pleated-trousers',
    'title' => 'Black Wide-Leg Pleated Trousers',
    'vendor' => 'voltix-clothing-demo',
    'type' => 'Trousers',
    'price' => 445,
    'compare_at_price' => NULL,
    'discount_pct' => 0,
    'is_new' => false,
    'in_stock' => true,
    'stock_count' => 17,
    'short_desc' => 'Wide, fluid, and quietly commanding — the Black Wide-Leg Pleated Trousers are the kind of piece that changes how you walk into a room. Double pleats at the front create a relaxed volume through the leg, while the clean black fabric keeps everything sharp and intentional.
Styled here with a collegiate knit and low-profile sneakers, they move just as naturally from weekend to weekday. Tuck in an oversized tee or layer beneath a structured coat — either way, the silhouette holds its own.
Details

Wide-leg silhouette with full-length inseam
Double pleat front detail
High-rise waistband with single button closure
Side slash pockets and rear welt pockets
Clean, unbranded finish
Color: Black

Care

Machine wash cold on delicate cycle
Hang to dry or lay flat
Cool iron on reverse if needed
Do not tumble dry',
    'description_html' => '<p>Wide, fluid, and quietly commanding — the Black Wide-Leg Pleated Trousers are the kind of piece that changes how you walk into a room. Double pleats at the front create a relaxed volume through the leg, while the clean black fabric keeps everything sharp and intentional.</p>
<p>Styled here with a collegiate knit and low-profile sneakers, they move just as naturally from weekend to weekday. Tuck in an oversized tee or layer beneath a structured coat — either way, the silhouette holds its own.</p>
<h3>Details</h3>
<ul>
<li>Wide-leg silhouette with full-length inseam</li>
<li>Double pleat front detail</li>
<li>High-rise waistband with single button closure</li>
<li>Side slash pockets and rear welt pockets</li>
<li>Clean, unbranded finish</li>
<li>Color: Black</li>
</ul>
<h3>Care</h3>
<ul>
<li>Machine wash cold on delicate cycle</li>
<li>Hang to dry or lay flat</li>
<li>Cool iron on reverse if needed</li>
<li>Do not tumble dry</li>
</ul>',
    'images' => 
    array (
      0 => 'Rectangle_151009_0238d1d3-46a7-448b-827c-b56c2202a714.png',
      1 => 'Rectangle_151027_3748cf1c-67ba-46f2-8d51-99b3160da30a.png',
      2 => 'Rectangle_151028_7b4e53ec-cc0b-47a4-935c-13ee95c69c2c.png',
      3 => 'Rectangle_151029_e575389a-e2d2-42e0-b88e-9eafbe0faf41.png',
      4 => 'Rectangle_151026_4d4d41de-1fa0-4309-8c6a-fdec17c8365d.png',
      5 => 'Rectangle_151030_ebedda75-01fd-40c0-a4fb-6a09fbc931bc.png',
    ),
    'sizes' => 
    array (
      0 => '28',
      1 => '30',
      2 => '32',
      3 => '34',
    ),
    'has_size_option' => true,
    'colors' => 
    array (
    ),
    'filter_colors' => 
    array (
      0 => 'Black',
    ),
    'fabric' => 'Cotton',
    'fit' => 'Wide',
    'gender' => 'Male',
    'tags' => 
    array (
      0 => 'black',
      1 => 'mens-bottoms',
      2 => 'pleated',
      3 => 'trousers',
      4 => 'wide-leg',
    ),
    'collections' => 
    array (
      0 => 'all',
      1 => 'bestsellers',
      2 => 'under-499',
      3 => 'trousers',
      4 => 'men',
      5 => 'occasion-wear',
      6 => 'jeans',
    ),
  ),
  'black-oversized-cotton-t-shirt' => 
  array (
    'id' => 15420506669301,
    'slug' => 'black-oversized-cotton-t-shirt',
    'title' => 'Black Oversized Cotton T-Shirt',
    'vendor' => 'voltix-clothing-demo',
    'type' => 'T-Shirts',
    'price' => 210,
    'compare_at_price' => NULL,
    'discount_pct' => 0,
    'is_new' => false,
    'in_stock' => true,
    'stock_count' => 23,
    'short_desc' => 'If the white one is your canvas, the black one is your armour. The Black Oversized Cotton T-Shirt carries the same boxy, relaxed cut and substantial cotton weight — but in jet black, it brings an effortless edge to everything it touches. Throw it on with wide-leg jeans and you\'re done. No thinking required.
Clean, unbranded, and built to last. A wardrobe essential that only gets better with time.
Details

100% cotton construction
Oversized, boxy fit
Crew neck with ribbed collar
Dropped shoulders
Short sleeves
Clean, unbranded design
Color: Jet Black

Care

Machine wash warm
Tumble dry low
Do not bleach
Cool iron if needed',
    'description_html' => '<p>If the white one is your canvas, the black one is your armour. The Black Oversized Cotton T-Shirt carries the same boxy, relaxed cut and substantial cotton weight — but in jet black, it brings an effortless edge to everything it touches. Throw it on with wide-leg jeans and you\'re done. No thinking required.</p>
<p>Clean, unbranded, and built to last. A wardrobe essential that only gets better with time.</p>
<h3>Details</h3>
<ul>
<li>100% cotton construction</li>
<li>Oversized, boxy fit</li>
<li>Crew neck with ribbed collar</li>
<li>Dropped shoulders</li>
<li>Short sleeves</li>
<li>Clean, unbranded design</li>
<li>Color: Jet Black</li>
</ul>
<h3>Care</h3>
<ul>
<li>Machine wash warm</li>
<li>Tumble dry low</li>
<li>Do not bleach</li>
<li>Cool iron if needed</li>
</ul>',
    'images' => 
    array (
      0 => 'Rectangle_151232.png',
      1 => 'Rectangle_151233.png',
      2 => 'Rectangle_151231.png',
      3 => 'Rectangle_151235.png',
      4 => 'Rectangle_151234.png',
    ),
    'sizes' => 
    array (
      0 => 'S',
      1 => 'M',
      2 => 'L',
      3 => 'XL',
      4 => '2XL',
    ),
    'has_size_option' => true,
    'colors' => 
    array (
    ),
    'filter_colors' => 
    array (
      0 => 'Black',
    ),
    'fabric' => 'Cotton',
    'fit' => 'Relaxed',
    'gender' => 'Male',
    'tags' => 
    array (
      0 => 'black',
      1 => 'cotton',
      2 => 'mens-tops',
      3 => 'oversized',
      4 => 't-shirt',
    ),
    'collections' => 
    array (
      0 => 'all',
      1 => 'bestsellers',
      2 => 'spring-summer',
      3 => 'under-249',
      4 => 'under-299',
      5 => 'under-499',
      6 => 'men',
      7 => 'men-shirt',
      8 => 'shirt-man',
      9 => 'men-t-shirt',
      10 => 'everyday-essentials',
      11 => 't-shirts',
    ),
  ),
  'white-oversized-cotton-t-shirt' => 
  array (
    'id' => 15420505751797,
    'slug' => 'white-oversized-cotton-t-shirt',
    'title' => 'White Oversized Cotton T-Shirt',
    'vendor' => 'voltix-clothing-demo',
    'type' => 'T-Shirts',
    'price' => 289,
    'compare_at_price' => NULL,
    'discount_pct' => 0,
    'is_new' => false,
    'in_stock' => true,
    'stock_count' => 23,
    'short_desc' => 'Some pieces don\'t need a reason — they just need to exist in your wardrobe. The White Oversized Cotton T-Shirt is one of them. Cut with a relaxed, boxy silhouette and a slightly dropped shoulder, it hits that sweet spot between effortless and intentional.
The fabric is substantial without being heavy — smooth, breathable cotton that holds its shape wash after wash. Wear it tucked into wide-leg jeans for a clean minimal look, or let it hang loose on its own. Either way, it works.
Details

100% cotton construction
Oversized, boxy fit
Crew neck with ribbed collar
Dropped shoulders
Short sleeves
Clean, unbranded design
Color: White

Care

Machine wash warm
Tumble dry low
Do not bleach
Cool iron if needed',
    'description_html' => '<p>Some pieces don\'t need a reason — they just need to exist in your wardrobe. The White Oversized Cotton T-Shirt is one of them. Cut with a relaxed, boxy silhouette and a slightly dropped shoulder, it hits that sweet spot between effortless and intentional.</p>
<p>The fabric is substantial without being heavy — smooth, breathable cotton that holds its shape wash after wash. Wear it tucked into wide-leg jeans for a clean minimal look, or let it hang loose on its own. Either way, it works.</p>
<h3>Details</h3>
<ul>
<li>100% cotton construction</li>
<li>Oversized, boxy fit</li>
<li>Crew neck with ribbed collar</li>
<li>Dropped shoulders</li>
<li>Short sleeves</li>
<li>Clean, unbranded design</li>
<li>Color: White</li>
</ul>
<h3>Care</h3>
<ul>
<li>Machine wash warm</li>
<li>Tumble dry low</li>
<li>Do not bleach</li>
<li>Cool iron if needed</li>
</ul>',
    'images' => 
    array (
      0 => 'Rectangle_151210.png',
      1 => 'Rectangle_151204.png',
      2 => 'Rectangle_151228.png',
      3 => 'Rectangle_151229.png',
      4 => 'Rectangle_151230.png',
    ),
    'sizes' => 
    array (
      0 => 'S',
      1 => 'M',
      2 => 'L',
      3 => 'XL',
      4 => '2XL',
    ),
    'has_size_option' => true,
    'colors' => 
    array (
    ),
    'filter_colors' => 
    array (
      0 => 'White',
    ),
    'fabric' => 'Cotton',
    'fit' => 'Relaxed',
    'gender' => 'Male',
    'tags' => 
    array (
      0 => 'cotton',
      1 => 'mens-tops',
      2 => 'oversized',
      3 => 't-shirt',
      4 => 'white',
    ),
    'collections' => 
    array (
      0 => 'all',
      1 => 'bestsellers',
      2 => 'cyber-monday-sale',
      3 => 'under-249',
      4 => 'under-299',
      5 => 'under-499',
      6 => 'men',
      7 => 'men-shirt',
      8 => 'shirt-man',
      9 => 'men-t-shirt',
      10 => 'everyday-essentials',
      11 => 't-shirts',
    ),
  ),
  'olive-puffer-jacket' => 
  array (
    'id' => 15420501524725,
    'slug' => 'olive-puffer-jacket',
    'title' => 'Olive Puffer Jacket',
    'vendor' => 'voltix-clothing-demo',
    'type' => 'Outerwear',
    'price' => 799,
    'compare_at_price' => 899,
    'discount_pct' => 11,
    'is_new' => false,
    'in_stock' => true,
    'stock_count' => 13,
    'short_desc' => 'When the temperature drops, the Olive Puffer Jacket steps up. Quilted in broad horizontal baffles and filled with insulating padding, it wraps you in warmth without the bulk you\'d expect — structured enough to look sharp, relaxed enough to move freely.
The deep olive tone works with virtually everything in your wardrobe: black trousers, cream knitwear, dark denim. A high stand collar with snap-button closure keeps the wind out when you need it, and the zip-through front gives you full control over warmth and look.
Details

Quilted puffer construction with horizontal baffle design
High stand collar with snap-button closure
Full-length zip-through front
Contrast black inner lining visible at collar
Two side zip pockets
Ribbed cuffs and hem
Relaxed fit
Color: Olive Green

Care

Machine wash cold on delicate cycle
Tumble dry low with dryer balls to restore loft
Do not iron
Do not dry clean',
    'description_html' => '<p>When the temperature drops, the Olive Puffer Jacket steps up. Quilted in broad horizontal baffles and filled with insulating padding, it wraps you in warmth without the bulk you\'d expect — structured enough to look sharp, relaxed enough to move freely.</p>
<p>The deep olive tone works with virtually everything in your wardrobe: black trousers, cream knitwear, dark denim. A high stand collar with snap-button closure keeps the wind out when you need it, and the zip-through front gives you full control over warmth and look.</p>
<h3>Details</h3>
<ul>
<li>Quilted puffer construction with horizontal baffle design</li>
<li>High stand collar with snap-button closure</li>
<li>Full-length zip-through front</li>
<li>Contrast black inner lining visible at collar</li>
<li>Two side zip pockets</li>
<li>Ribbed cuffs and hem</li>
<li>Relaxed fit</li>
<li>Color: Olive Green</li>
</ul>
<h3>Care</h3>
<ul>
<li>Machine wash cold on delicate cycle</li>
<li>Tumble dry low with dryer balls to restore loft</li>
<li>Do not iron</li>
<li>Do not dry clean</li>
</ul>',
    'images' => 
    array (
      0 => 'Rectangle_151189.png',
      1 => 'Rectangle_151191.png',
      2 => 'Rectangle_151187.png',
      3 => 'Rectangle_151186.png',
      4 => 'Rectangle_151188.png',
      5 => 'Rectangle_151190.png',
    ),
    'sizes' => 
    array (
      0 => 'S',
      1 => 'M',
      2 => 'L',
    ),
    'has_size_option' => true,
    'colors' => 
    array (
    ),
    'filter_colors' => 
    array (
      0 => 'Olive',
    ),
    'fabric' => 'Cotton',
    'fit' => '',
    'gender' => 'Male',
    'tags' => 
    array (
      0 => 'mens-jackets',
      1 => 'olive',
      2 => 'outerwear',
      3 => 'puffer-jacket',
      4 => 'quilted',
    ),
    'collections' => 
    array (
      0 => 'all',
      1 => 'bestsellers',
      2 => 'men-jackets',
      3 => 'sale',
      4 => 'men',
      5 => 'winter-edit',
      6 => 'black-friday-sale',
      7 => 'end-of-season-sale',
      8 => 'jackets',
    ),
  ),
  'charcoal-grey-straight-leg-jeans' => 
  array (
    'id' => 15420326969589,
    'slug' => 'charcoal-grey-straight-leg-jeans',
    'title' => 'Charcoal Grey Straight-Leg Jeans',
    'vendor' => 'voltix-clothing-demo',
    'type' => 'Jeans',
    'price' => 520,
    'compare_at_price' => 599,
    'discount_pct' => 13,
    'is_new' => false,
    'in_stock' => true,
    'stock_count' => 13,
    'short_desc' => 'There\'s a quiet confidence in knowing exactly what to wear. The Charcoal Grey Straight-Leg Jeans are that certainty made tangible — a pair that moves effortlessly from a weekend stroll to a Friday evening out, without a second thought.
Cut in a straight silhouette from hip to hem, these jeans are crafted in a mid-weight denim with just enough structure to hold their shape and just enough give to keep you comfortable all day. The washed charcoal tone is dark enough to dress up, relaxed enough to dress down.
Details

Mid-weight denim construction
Classic straight-leg cut
5-pocket design: two front, two back, one coin pocket
Zip fly with button closure
Belt loops
Subtle faded wash finish
Color: Charcoal Grey

Care

Machine wash cold, inside out
Tumble dry low or hang to dry
Do not bleach
Warm iron if needed',
    'description_html' => '<p>There\'s a quiet confidence in knowing exactly what to wear. The Charcoal Grey Straight-Leg Jeans are that certainty made tangible — a pair that moves effortlessly from a weekend stroll to a Friday evening out, without a second thought.</p>
<p>Cut in a straight silhouette from hip to hem, these jeans are crafted in a mid-weight denim with just enough structure to hold their shape and just enough give to keep you comfortable all day. The washed charcoal tone is dark enough to dress up, relaxed enough to dress down.</p>
<h3>Details</h3>
<ul>
<li>Mid-weight denim construction</li>
<li>Classic straight-leg cut</li>
<li>5-pocket design: two front, two back, one coin pocket</li>
<li>Zip fly with button closure</li>
<li>Belt loops</li>
<li>Subtle faded wash finish</li>
<li>Color: Charcoal Grey</li>
</ul>
<h3>Care</h3>
<ul>
<li>Machine wash cold, inside out</li>
<li>Tumble dry low or hang to dry</li>
<li>Do not bleach</li>
<li>Warm iron if needed</li>
</ul>',
    'images' => 
    array (
      0 => 'Rectangle_151049.png',
      1 => 'Rectangle_151105.png',
      2 => 'Rectangle_151104.png',
      3 => 'Rectangle_151102.png',
      4 => 'Rectangle_151106_1.png',
      5 => 'Rectangle_151106.png',
    ),
    'sizes' => 
    array (
      0 => '30',
      1 => '32',
      2 => '34',
    ),
    'has_size_option' => true,
    'colors' => 
    array (
    ),
    'filter_colors' => 
    array (
      0 => 'Grey',
    ),
    'fabric' => 'Denim',
    'fit' => 'Straight leg',
    'gender' => 'Male',
    'tags' => 
    array (
      0 => 'charcoal',
      1 => 'denim',
      2 => 'jeans',
      3 => 'mens-trousers',
      4 => 'straight-leg',
    ),
    'collections' => 
    array (
      0 => 'all',
      1 => 'bestsellers',
      2 => 'sale',
      3 => 'under-499',
      4 => 'men',
      5 => 'men-jeans',
      6 => 'black-friday-sale',
      7 => 'end-of-season-sale',
      8 => 'jeans',
    ),
  ),
  'colour-block-knit-cardigan' => 
  array (
    'id' => 15420337881333,
    'slug' => 'colour-block-knit-cardigan',
    'title' => 'Colour-Block Knit Cardigan',
    'vendor' => 'voltix-clothing-demo',
    'type' => 'Knitwear',
    'price' => 549,
    'compare_at_price' => NULL,
    'discount_pct' => 0,
    'is_new' => false,
    'in_stock' => true,
    'stock_count' => 17,
    'short_desc' => 'Autumn has a palette all its own — warm taupes, deep chocolates, soft creams. The Colour-Block Knit Cardigan captures it perfectly, weaving those tones into a bold geometric intarsia pattern that feels both nostalgic and entirely of the moment.
Cut in a relaxed, oversized silhouette, this cardigan is knitted in a chunky yarn with satisfying weight and texture. The V-neck and button-front closure keep it sharp. Wear it open over a white shirt for that effortless layered look, or button it up as a standalone statement piece.
Details

Chunky knit construction
Colour-block geometric intarsia pattern
Tones: cream, taupe, chocolate brown, and sage green (back)
V-neck collar with ribbed trim
Button-front closure with dark horn-effect buttons
Ribbed cuffs and hem
Relaxed, oversized fit
Long sleeves

Care

Hand wash or machine wash cold on delicate cycle
Dry flat away from direct sunlight
Do not tumble dry
Do not bleach',
    'description_html' => '<p>Autumn has a palette all its own — warm taupes, deep chocolates, soft creams. The Colour-Block Knit Cardigan captures it perfectly, weaving those tones into a bold geometric intarsia pattern that feels both nostalgic and entirely of the moment.</p>
<p>Cut in a relaxed, oversized silhouette, this cardigan is knitted in a chunky yarn with satisfying weight and texture. The V-neck and button-front closure keep it sharp. Wear it open over a white shirt for that effortless layered look, or button it up as a standalone statement piece.</p>
<h3>Details</h3>
<ul>
<li>Chunky knit construction</li>
<li>Colour-block geometric intarsia pattern</li>
<li>Tones: cream, taupe, chocolate brown, and sage green (back)</li>
<li>V-neck collar with ribbed trim</li>
<li>Button-front closure with dark horn-effect buttons</li>
<li>Ribbed cuffs and hem</li>
<li>Relaxed, oversized fit</li>
<li>Long sleeves</li>
</ul>
<h3>Care</h3>
<ul>
<li>Hand wash or machine wash cold on delicate cycle</li>
<li>Dry flat away from direct sunlight</li>
<li>Do not tumble dry</li>
<li>Do not bleach</li>
</ul>',
    'images' => 
    array (
      0 => 'Rectangle_151175.png',
      1 => 'Rectangle_151171.png',
      2 => 'Rectangle_151173.png',
      3 => 'Rectangle_151169.png',
      4 => 'Rectangle_151177_1.png',
      5 => 'Rectangle_151179_1.png',
    ),
    'sizes' => 
    array (
      0 => 'M',
      1 => 'L',
      2 => 'XL',
      3 => 'S',
    ),
    'has_size_option' => true,
    'colors' => 
    array (
    ),
    'filter_colors' => 
    array (
      0 => 'Neutral',
    ),
    'fabric' => 'Wool',
    'fit' => 'Relaxed',
    'gender' => 'Male',
    'tags' => 
    array (
      0 => 'cardigan',
      1 => 'colour-block',
      2 => 'knitwear',
      3 => 'mens-sweaters',
      4 => 'oversized',
    ),
    'collections' => 
    array (
      0 => 'all',
      1 => 'bestsellers',
      2 => 'under-499',
      3 => 'men',
      4 => 'men-sweaters',
    ),
  ),
  'black-merino-turtleneck-sweater' => 
  array (
    'id' => 15420176433397,
    'slug' => 'black-merino-turtleneck-sweater',
    'title' => 'Black Merino Turtleneck T-Shirt',
    'vendor' => 'voltix-clothing-demo',
    'type' => 'T-Shirts',
    'price' => 345,
    'compare_at_price' => 399,
    'discount_pct' => 14,
    'is_new' => true,
    'in_stock' => true,
    'stock_count' => 11,
    'short_desc' => 'Not all t-shirts are created equal. The Black Merino Turtleneck T-Shirt is cut from fine merino-blend fabric that sits beautifully against the skin — lightweight, breathable, and impossibly smooth. The high turtleneck collar elevates it beyond the ordinary, making it just as at home under a blazer as it is worn alone on a warm evening out.
In jet black, it pairs with everything. Worn once, it becomes a wardrobe essential you reach for without thinking.
Details

Fine merino-blend fabric
High turtleneck collar
Short sleeves
Slim to regular fit
Lightweight and breathable
Color: Jet Black

Care

Machine wash cold on delicate cycle
Dry flat away from direct sunlight
Do not tumble dry
Cool iron if needed',
    'description_html' => '<p>Not all t-shirts are created equal. The Black Merino Turtleneck T-Shirt is cut from fine merino-blend fabric that sits beautifully against the skin — lightweight, breathable, and impossibly smooth. The high turtleneck collar elevates it beyond the ordinary, making it just as at home under a blazer as it is worn alone on a warm evening out.</p>
<p>In jet black, it pairs with everything. Worn once, it becomes a wardrobe essential you reach for without thinking.</p>
<h3>Details</h3>
<ul>
<li>Fine merino-blend fabric</li>
<li>High turtleneck collar</li>
<li>Short sleeves</li>
<li>Slim to regular fit</li>
<li>Lightweight and breathable</li>
<li>Color: Jet Black</li>
</ul>
<h3>Care</h3>
<ul>
<li>Machine wash cold on delicate cycle</li>
<li>Dry flat away from direct sunlight</li>
<li>Do not tumble dry</li>
<li>Cool iron if needed</li>
</ul>',
    'images' => 
    array (
      0 => 'Rectangle_151163.png',
      1 => 'Rectangle_151167.png',
      2 => 'Rectangle_151161.png',
      3 => 'Rectangle_151159.png',
      4 => 'Rectangle_151157.png',
    ),
    'sizes' => 
    array (
      0 => 'M',
      1 => 'XL',
    ),
    'has_size_option' => true,
    'colors' => 
    array (
    ),
    'filter_colors' => 
    array (
      0 => 'Black',
    ),
    'fabric' => 'Merino',
    'fit' => '',
    'gender' => 'Male',
    'tags' => 
    array (
      0 => 'badge_New',
      1 => 'black',
      2 => 'knitwear',
      3 => 'mens-sweaters',
      4 => 'mens-tops',
      5 => 'merino',
      6 => 't-shirt',
      7 => 'turtleneck',
    ),
    'collections' => 
    array (
      0 => 'all',
      1 => 'bestsellers',
      2 => 'cyber-monday-sale',
      3 => 'sale',
      4 => 'under-299',
      5 => 'under-499',
      6 => 'men',
      7 => 'men-shirt',
      8 => 'shirt-man',
      9 => 'men-t-shirt',
      10 => 'winter-edit',
      11 => 'black-friday-sale',
      12 => 'end-of-season-sale',
      13 => 'everyday-essentials',
      14 => 't-shirts',
      15 => 'just-in',
    ),
  ),
  'white-linen-button-up-shirt' => 
  array (
    'id' => 15420168208629,
    'slug' => 'white-linen-button-up-shirt',
    'title' => 'White Linen Button-Up Shirt',
    'vendor' => 'voltix-clothing-demo',
    'type' => 'Shirts',
    'price' => 399,
    'compare_at_price' => NULL,
    'discount_pct' => 0,
    'is_new' => true,
    'in_stock' => true,
    'stock_count' => 19,
    'short_desc' => 'There\'s a version of you that moves through the world with quiet confidence — unhurried, impeccably dressed. The White Linen Button-Up Shirt is made for exactly that person.
Cut in a relaxed yet tailored silhouette, this shirt is crafted from premium linen that breathes beautifully and drapes with understated elegance. Whether tucked into tailored trousers for an editorial moment or worn open over a white tee on a sun-drenched afternoon, it adapts without effort.
Details

Premium linen construction for natural breathability
Classic point collar
Full button-front placket
Single chest patch pocket
Long sleeves with single-button cuffs
Relaxed, slightly oversized fit
Color: Ivory White

Care

Machine wash cold, gentle cycle
Lay flat to dry
Warm iron if needed',
    'description_html' => '<p>There\'s a version of you that moves through the world with quiet confidence — unhurried, impeccably dressed. The White Linen Button-Up Shirt is made for exactly that person.</p>
<p>Cut in a relaxed yet tailored silhouette, this shirt is crafted from premium linen that breathes beautifully and drapes with understated elegance. Whether tucked into tailored trousers for an editorial moment or worn open over a white tee on a sun-drenched afternoon, it adapts without effort.</p>
<h3>Details</h3>
<ul>
<li>Premium linen construction for natural breathability</li>
<li>Classic point collar</li>
<li>Full button-front placket</li>
<li>Single chest patch pocket</li>
<li>Long sleeves with single-button cuffs</li>
<li>Relaxed, slightly oversized fit</li>
<li>Color: Ivory White</li>
</ul>
<h3>Care</h3>
<ul>
<li>Machine wash cold, gentle cycle</li>
<li>Lay flat to dry</li>
<li>Warm iron if needed</li>
</ul>',
    'images' => 
    array (
      0 => 'Rectangle_151041.png',
      1 => 'Rectangle_151059.png',
      2 => 'Rectangle_151058.png',
      3 => 'Rectangle_151056.png',
      4 => 'Rectangle_151057_1.png',
      5 => 'Rectangle_151057.png',
    ),
    'sizes' => 
    array (
      0 => 'S',
      1 => 'M',
      2 => 'L',
      3 => 'XL',
    ),
    'has_size_option' => false,
    'colors' => 
    array (
    ),
    'filter_colors' => 
    array (
      0 => 'White',
    ),
    'fabric' => 'Linen',
    'fit' => '',
    'gender' => 'Male',
    'tags' => 
    array (
      0 => 'badge_New',
      1 => 'button-up',
      2 => 'linen',
      3 => 'mens-shirts',
      4 => 'smart-casual',
      5 => 'white',
    ),
    'collections' => 
    array (
      0 => 'all',
      1 => 'bestsellers',
      2 => 'men-shirt',
      3 => 'under-299',
      4 => 'under-499',
      5 => 'men',
      6 => 'shirt-man',
      7 => 'occasion-wear',
      8 => 'everyday-essentials',
      9 => 'shirt',
      10 => 'just-in',
    ),
  ),
  'wide-leg-pleated-denim-jeans' => 
  array (
    'id' => 15419975565557,
    'slug' => 'wide-leg-pleated-denim-jeans',
    'title' => 'Wide-Leg Pleated Denim Jeans',
    'vendor' => 'voltix-clothing-demo',
    'type' => 'Jeans',
    'price' => 380,
    'compare_at_price' => NULL,
    'discount_pct' => 0,
    'is_new' => false,
    'in_stock' => true,
    'stock_count' => 13,
    'short_desc' => 'Wide-Leg Pleated Denim JeansEffortlessly relaxed yet quietly refined, these wide-leg pleated jeans redefine everyday denim. Cut from a soft, lightweight denim in a washed mid-blue, they drape beautifully with each step — offering the ease of a wide silhouette with the polish of a tailored pleat.
High-rise waist with double pleats for a fluid, elongating silhouette
Extra-wide leg cut for unrestricted movement and a fashion-forward look
Five-pocket construction with classic back patch pockets
Washed light-blue denim with a subtle lived-in feel
Button and zip fastening at waist
Style with a striped knit tucked in at the front for a relaxed editorial look, or dress up with a fitted blazer for elevated occasions. A wardrobe essential built to last season after season.',
    'description_html' => '<h2>Wide-Leg Pleated Denim Jeans</h2><p>Effortlessly relaxed yet quietly refined, these wide-leg pleated jeans redefine everyday denim. Cut from a soft, lightweight denim in a washed mid-blue, they drape beautifully with each step — offering the ease of a wide silhouette with the polish of a tailored pleat.</p><ul>
<li>High-rise waist with double pleats for a fluid, elongating silhouette</li>
<li>Extra-wide leg cut for unrestricted movement and a fashion-forward look</li>
<li>Five-pocket construction with classic back patch pockets</li>
<li>Washed light-blue denim with a subtle lived-in feel</li>
<li>Button and zip fastening at waist</li>
</ul><p>Style with a striped knit tucked in at the front for a relaxed editorial look, or dress up with a fitted blazer for elevated occasions. A wardrobe essential built to last season after season.</p>',
    'images' => 
    array (
      0 => 'Rectangle_150948.png',
      1 => 'Rectangle_150980.png',
      2 => 'Rectangle_150979.png',
      3 => 'Rectangle_150978.png',
      4 => 'Rectangle_150977.png',
      5 => 'Rectangle_150976.png',
    ),
    'sizes' => 
    array (
      0 => '30',
      1 => '34',
      2 => '32',
    ),
    'has_size_option' => true,
    'colors' => 
    array (
    ),
    'filter_colors' => 
    array (
      0 => 'Neutral',
    ),
    'fabric' => 'Denim',
    'fit' => 'Wide',
    'gender' => 'Unisex',
    'tags' => 
    array (
    ),
    'collections' => 
    array (
      0 => 'all',
      1 => 'bestsellers',
      2 => 'under-299',
      3 => 'under-499',
      4 => 'everyday-essentials',
      5 => 'jeans',
    ),
  ),
  'sage-green-ribbed-knit-cardigan' => 
  array (
    'id' => 15417646121205,
    'slug' => 'sage-green-ribbed-knit-cardigan',
    'title' => 'Sage Green Ribbed Knit Cardigan',
    'vendor' => 'voltix-clothing-demo',
    'type' => 'Cardigan',
    'price' => 310,
    'compare_at_price' => 350,
    'discount_pct' => 11,
    'is_new' => false,
    'in_stock' => true,
    'stock_count' => 23,
    'short_desc' => 'Some pieces earn their place in a wardrobe quietly, without fanfare worn on a Tuesday over a blue stripe shirt, tucked loosely into navy trousers, paired with a belt pulled across the waist. The Sage Green Ribbed Knit Cardigan is one of those pieces. It\'s the kind of outer layer you reach for instinctively, because it makes whatever you\'re already wearing look more considered, more intentional, more put together.
The colour is the first thing you notice a softened, muted sage that sits somewhere between green and grey, warm without being earthy, cool without being cold. It\'s a colour that photographs beautifully, that complements virtually every skin tone, and that works as a neutral in any palette built around navy, cream, camel, or white.
Texture You Can Feel from Across the Room
The ribbed knit runs vertically from shoulder to hem, creating a visual texture that gives the cardigan depth and dimension. It\'s not a flat, featureless knit — it has weight and presence. The yarn itself has a slight softness to it, sitting comfortably against the skin without that scratchy quality that plagues lesser knitwear. Worn alone or layered, the hand feel is the kind that makes you want to keep wearing it long after the season ends.
Key Features

Soft sage green — a refined, versatile neutral that works season-round
Chunky vertical ribbed knit texture throughout
Deep V-neckline with a clean, structured edge
Button-front closure with tonal buttons
Relaxed, slightly oversized fit — ideal for layering
Balloon-style sleeves with ribbed cuffs for structure
Cropped-to-mid length — hits just below the waist

How to Style It
As shown, this cardigan is made for the layered shirt look — wear it open over a blue and white stripe Oxford or poplin shirt, with the collar peeking out above the V-neck. Add wide-leg navy or dark trousers and a tan leather belt for a polished daytime look that requires very little effort. The cardigan does all the styling heavy lifting.
For a more relaxed weekend look, wear it buttoned over a plain white tank with straight-leg jeans and trainers. Or throw it over a slip dress in the evening for an effortless smart-casual moment. The sage tone is chameleon enough to adapt to all of these contexts without missing a beat.
Care Instructions

Hand wash cold or gentle machine wash in a laundry bag
Lay flat to dry — reshaping while damp preserves the ribbed texture
Do not tumble dry, bleach, or iron directly on the knit
Store folded to retain shape and prevent pilling at the shoulders',
    'description_html' => '<p>Some pieces earn their place in a wardrobe quietly, without fanfare worn on a Tuesday over a blue stripe shirt, tucked loosely into navy trousers, paired with a belt pulled across the waist. The Sage Green Ribbed Knit Cardigan is one of those pieces. It\'s the kind of outer layer you reach for instinctively, because it makes whatever you\'re already wearing look more considered, more intentional, more put together.</p>
<p>The colour is the first thing you notice a softened, muted sage that sits somewhere between green and grey, warm without being earthy, cool without being cold. It\'s a colour that photographs beautifully, that complements virtually every skin tone, and that works as a neutral in any palette built around navy, cream, camel, or white.</p>
<h3>Texture You Can Feel from Across the Room</h3>
<p>The ribbed knit runs vertically from shoulder to hem, creating a visual texture that gives the cardigan depth and dimension. It\'s not a flat, featureless knit — it has weight and presence. The yarn itself has a slight softness to it, sitting comfortably against the skin without that scratchy quality that plagues lesser knitwear. Worn alone or layered, the hand feel is the kind that makes you want to keep wearing it long after the season ends.</p>
<h3>Key Features</h3>
<ul>
<li>Soft sage green — a refined, versatile neutral that works season-round</li>
<li>Chunky vertical ribbed knit texture throughout</li>
<li>Deep V-neckline with a clean, structured edge</li>
<li>Button-front closure with tonal buttons</li>
<li>Relaxed, slightly oversized fit — ideal for layering</li>
<li>Balloon-style sleeves with ribbed cuffs for structure</li>
<li>Cropped-to-mid length — hits just below the waist</li>
</ul>
<h3>How to Style It</h3>
<p>As shown, this cardigan is made for the layered shirt look — wear it open over a blue and white stripe Oxford or poplin shirt, with the collar peeking out above the V-neck. Add wide-leg navy or dark trousers and a tan leather belt for a polished daytime look that requires very little effort. The cardigan does all the styling heavy lifting.</p>
<p>For a more relaxed weekend look, wear it buttoned over a plain white tank with straight-leg jeans and trainers. Or throw it over a slip dress in the evening for an effortless smart-casual moment. The sage tone is chameleon enough to adapt to all of these contexts without missing a beat.</p>
<h3>Care Instructions</h3>
<ul>
<li>Hand wash cold or gentle machine wash in a laundry bag</li>
<li>Lay flat to dry — reshaping while damp preserves the ribbed texture</li>
<li>Do not tumble dry, bleach, or iron directly on the knit</li>
<li>Store folded to retain shape and prevent pilling at the shoulders</li>
</ul>',
    'images' => 
    array (
      0 => 'Rectangle_150930.png',
      1 => 'Rectangle_150973_1.png',
      2 => 'Rectangle_150971_1.png',
      3 => 'Rectangle_150972_1.png',
      4 => 'Rectangle_150975.png',
      5 => 'Rectangle_150974.png',
    ),
    'sizes' => 
    array (
      0 => 'S',
      1 => 'M',
      2 => 'L',
      3 => 'XL',
    ),
    'has_size_option' => true,
    'colors' => 
    array (
    ),
    'filter_colors' => 
    array (
      0 => 'Sage',
    ),
    'fabric' => 'Wool',
    'fit' => '',
    'gender' => 'Female',
    'tags' => 
    array (
      0 => 'cardigan',
      1 => 'green',
      2 => 'knitwear',
      3 => 'sage',
      4 => 'women',
    ),
    'collections' => 
    array (
      0 => 'all',
      1 => 'bestsellers',
      2 => 'cyber-monday-sale',
      3 => 'women',
      4 => 'sale',
      5 => 'under-299',
      6 => 'under-499',
      7 => 'women-sweaters',
      8 => 'black-friday-sale',
      9 => 'end-of-season-sale',
      10 => 'everyday-essentials',
      11 => 'sweaters',
    ),
  ),
  'brown-stripe-knit-cardigan' => 
  array (
    'id' => 15417636651253,
    'slug' => 'brown-stripe-knit-cardigan',
    'title' => 'Brown Stripe Knit Cardigan',
    'vendor' => 'voltix-clothing-demo',
    'type' => 'Cardigan',
    'price' => 230,
    'compare_at_price' => 245,
    'discount_pct' => 6,
    'is_new' => false,
    'in_stock' => true,
    'stock_count' => 21,
    'short_desc' => 'There\'s a version of the cardigan that belongs to another era — shapeless, forgettable, worn for warmth alone. And then there\'s this one. The Brown Stripe Knit Cardigan takes everything that made the original concept worth wearing and recalibrates it for the way men actually dress now: with intention, with proportion, and with an eye for the kind of quiet detail that turns heads without demanding attention.
Deep chocolate brown not quite dark, not quite warm — forms the base. Twin cream stripe panels wrap across the chest and extend onto the sleeves, cutting through the brown in a way that adds structure to what could otherwise read as flat. The result is a cardigan that looks like it was designed, not just made.
Built for Layering, Made to Stand Alone
The V-neckline is deep enough to reveal a collar underneath — a polo, a shirt, even a lightweight crew — making this cardigan a natural layering piece. Button it up fully for a cleaner look, leave it open over a white polo as shown, or let it hang loose over a plain tee. The proportions work every way.
The ribbed texture runs throughout the entire body and sleeves, adding visual depth and ensuring the knit holds its shape wash after wash. The ribbed hem and cuffs are wide and substantial — they anchor the silhouette and add a considered weight to the finish of the piece.
Key Features

Rich chocolate brown base with cream colourblock stripe detail
Deep V-neck — ideal for layering over collared shirts or polos
Button-front closure with tonal dark buttons
Full ribbed texture throughout body and sleeves
Wide ribbed cuffs and hem for structure and weight
Two front patch pockets — functional and balanced
Relaxed, slightly oversized fit — wears true to size

How to Style It
The easiest way to wear this cardigan is the way it\'s shown: open over a white or cream polo shirt, with wide-leg trousers in oat, ecru, or stone. The brown-cream palette does all the coordinating for you. Add a leather watch and clean sneakers and the look is complete — polished without being overdressed.
For a cooler-weather take, button it fully and layer a long wool coat over the top. The chunky ribbed knit sits naturally under outerwear without bunching or adding bulk through the shoulders. Alternatively, wear it over a fine-gauge turtleneck in cream or off-white for a tonal layered look that feels both current and timeless.
Care Instructions

Hand wash cold or machine wash on gentle cycle in a mesh bag
Lay flat to dry — do not tumble dry or hang
Do not bleach or iron directly on the knit
Store folded to maintain shape and prevent shoulder distortion',
    'description_html' => '<p>There\'s a version of the cardigan that belongs to another era — shapeless, forgettable, worn for warmth alone. And then there\'s this one. The Brown Stripe Knit Cardigan takes everything that made the original concept worth wearing and recalibrates it for the way men actually dress now: with intention, with proportion, and with an eye for the kind of quiet detail that turns heads without demanding attention.</p>
<p>Deep chocolate brown not quite dark, not quite warm — forms the base. Twin cream stripe panels wrap across the chest and extend onto the sleeves, cutting through the brown in a way that adds structure to what could otherwise read as flat. The result is a cardigan that looks like it was designed, not just made.</p>
<h3>Built for Layering, Made to Stand Alone</h3>
<p>The V-neckline is deep enough to reveal a collar underneath — a polo, a shirt, even a lightweight crew — making this cardigan a natural layering piece. Button it up fully for a cleaner look, leave it open over a white polo as shown, or let it hang loose over a plain tee. The proportions work every way.</p>
<p>The ribbed texture runs throughout the entire body and sleeves, adding visual depth and ensuring the knit holds its shape wash after wash. The ribbed hem and cuffs are wide and substantial — they anchor the silhouette and add a considered weight to the finish of the piece.</p>
<h3>Key Features</h3>
<ul>
<li>Rich chocolate brown base with cream colourblock stripe detail</li>
<li>Deep V-neck — ideal for layering over collared shirts or polos</li>
<li>Button-front closure with tonal dark buttons</li>
<li>Full ribbed texture throughout body and sleeves</li>
<li>Wide ribbed cuffs and hem for structure and weight</li>
<li>Two front patch pockets — functional and balanced</li>
<li>Relaxed, slightly oversized fit — wears true to size</li>
</ul>
<h3>How to Style It</h3>
<p>The easiest way to wear this cardigan is the way it\'s shown: open over a white or cream polo shirt, with wide-leg trousers in oat, ecru, or stone. The brown-cream palette does all the coordinating for you. Add a leather watch and clean sneakers and the look is complete — polished without being overdressed.</p>
<p>For a cooler-weather take, button it fully and layer a long wool coat over the top. The chunky ribbed knit sits naturally under outerwear without bunching or adding bulk through the shoulders. Alternatively, wear it over a fine-gauge turtleneck in cream or off-white for a tonal layered look that feels both current and timeless.</p>
<h3>Care Instructions</h3>
<ul>
<li>Hand wash cold or machine wash on gentle cycle in a mesh bag</li>
<li>Lay flat to dry — do not tumble dry or hang</li>
<li>Do not bleach or iron directly on the knit</li>
<li>Store folded to maintain shape and prevent shoulder distortion</li>
</ul>',
    'images' => 
    array (
      0 => 'Rectangle150949.png',
      1 => 'Rectangle150985.png',
      2 => 'Rectangle150984.png',
      3 => 'Rectangle150983.png',
      4 => 'Rectangle150982.png',
      5 => 'Rectangle150981_1.png',
    ),
    'sizes' => 
    array (
      0 => 'S',
      1 => 'M',
      2 => 'L',
    ),
    'has_size_option' => true,
    'colors' => 
    array (
    ),
    'filter_colors' => 
    array (
      0 => 'Brown',
    ),
    'fabric' => 'Wool',
    'fit' => '',
    'gender' => 'Male',
    'tags' => 
    array (
      0 => 'brown',
      1 => 'cardigan',
      2 => 'knitwear',
      3 => 'men',
      4 => 'stripe',
    ),
    'collections' => 
    array (
      0 => 'all',
      1 => 'bestsellers',
      2 => 'cyber-monday-sale',
      3 => 'sale',
      4 => 'under-249',
      5 => 'under-299',
      6 => 'under-499',
      7 => 'men',
      8 => 'men-sweaters',
      9 => 'black-friday-sale',
      10 => 'end-of-season-sale',
      11 => 'everyday-essentials',
      12 => 'sweaters',
    ),
  ),
  'wide-leg-pleated-trousers-1' => 
  array (
    'id' => 15417575080181,
    'slug' => 'wide-leg-pleated-trousers-1',
    'title' => 'Wide-Leg Pleated Trousers',
    'vendor' => 'voltix-clothing-demo',
    'type' => 'Trousers',
    'price' => 220,
    'compare_at_price' => 225,
    'discount_pct' => 2,
    'is_new' => false,
    'in_stock' => true,
    'stock_count' => 11,
    'short_desc' => 'The Trouser That Does the Work for You
There\'s a particular kind of bottom that makes everything above it look better. The Wide-Leg Pleated Trouser is that piece. The moment you put them on, your posture shifts, your silhouette lengthens, and the rest of the outfit whatever it is falls into place. That\'s the quiet power of a great wide-leg trouser cut in a deep, rich black.
These aren\'t your average black trousers. The double-pleat at the front adds volume through the thigh and creates a gentle drape that falls all the way to the floor clean, unbroken, and completely intentional. The high waist is fastened with a single button and sits just above the natural waistline, elongating the leg and anchoring the whole look.
The Detail That Elevates Everything
Look closely and you\'ll notice the fabric has a subtle texture not quite denim, not quite canvas that gives the trouser both structure and movement. It holds its shape without feeling stiff, drapes without looking limp, and wears in beautifully over time. The back features two clean welt pockets finished flush against the fabric, keeping the rear silhouette smooth and uninterrupted.
Key Features

Deep black colour — clean, versatile, season-proof
Double-pleat front — flattering volume through the hip and thigh
High-rise waist with single button fastening
Extremely wide leg — floor-grazing length for maximum impact
Structured yet drapey fabric with subtle texture
Two front slash pockets — functional and discreet
Two back welt pockets — flush finish for a clean silhouette

How to Style Them
Pair with a fitted ribbed turtleneck tucked in at the front for a sleek, elongated look. White or black trainers keep the vibe relaxed and contemporary as seen on the model. For evening, swap to a barely-there heel and a fine-knit fitted top. The trousers do all the heavy lifting; the top just needs to show up.
Layer a stripe knit or oversized sweater on top for a more casual, textured contrast. The width of the leg creates a natural balance with volume on top so don\'t be afraid to go bigger.
Available Sizes
XS – XL. We recommend sizing true to your waist measurement for the best pleat drape.
Care Instructions

Machine wash cold on gentle cycle
Line dry or lay flat avoid tumble drying to preserve shape
Warm iron on reverse side to refresh pleats
Do not bleach',
    'description_html' => '<h2>The Trouser That Does the Work for You</h2>
<p>There\'s a particular kind of bottom that makes everything above it look better. The Wide-Leg Pleated Trouser is that piece. The moment you put them on, your posture shifts, your silhouette lengthens, and the rest of the outfit whatever it is falls into place. That\'s the quiet power of a great wide-leg trouser cut in a deep, rich black.</p>
<p>These aren\'t your average black trousers. The double-pleat at the front adds volume through the thigh and creates a gentle drape that falls all the way to the floor clean, unbroken, and completely intentional. The high waist is fastened with a single button and sits just above the natural waistline, elongating the leg and anchoring the whole look.</p>
<h3>The Detail That Elevates Everything</h3>
<p>Look closely and you\'ll notice the fabric has a subtle texture not quite denim, not quite canvas that gives the trouser both structure and movement. It holds its shape without feeling stiff, drapes without looking limp, and wears in beautifully over time. The back features two clean welt pockets finished flush against the fabric, keeping the rear silhouette smooth and uninterrupted.</p>
<h3>Key Features</h3>
<ul>
<li>Deep black colour — clean, versatile, season-proof</li>
<li>Double-pleat front — flattering volume through the hip and thigh</li>
<li>High-rise waist with single button fastening</li>
<li>Extremely wide leg — floor-grazing length for maximum impact</li>
<li>Structured yet drapey fabric with subtle texture</li>
<li>Two front slash pockets — functional and discreet</li>
<li>Two back welt pockets — flush finish for a clean silhouette</li>
</ul>
<h3>How to Style Them</h3>
<p>Pair with a fitted ribbed turtleneck tucked in at the front for a sleek, elongated look. White or black trainers keep the vibe relaxed and contemporary as seen on the model. For evening, swap to a barely-there heel and a fine-knit fitted top. The trousers do all the heavy lifting; the top just needs to show up.</p>
<p>Layer a stripe knit or oversized sweater on top for a more casual, textured contrast. The width of the leg creates a natural balance with volume on top so don\'t be afraid to go bigger.</p>
<h3>Available Sizes</h3>
<p>XS – XL. We recommend sizing true to your waist measurement for the best pleat drape.</p>
<h3>Care Instructions</h3>
<ul>
<li>Machine wash cold on gentle cycle</li>
<li>Line dry or lay flat avoid tumble drying to preserve shape</li>
<li>Warm iron on reverse side to refresh pleats</li>
<li>Do not bleach</li>
</ul>',
    'images' => 
    array (
      0 => 'Rectangle_151009.png',
      1 => 'Rectangle_151026.png',
      2 => 'Rectangle_151027.png',
      3 => 'Rectangle_151030.png',
      4 => 'Rectangle_151029.png',
      5 => 'Rectangle_151028.png',
    ),
    'sizes' => 
    array (
      0 => 'L',
      1 => 'M',
      2 => 'S',
    ),
    'has_size_option' => true,
    'colors' => 
    array (
    ),
    'filter_colors' => 
    array (
      0 => 'Black',
    ),
    'fabric' => 'Cotton',
    'fit' => 'Wide',
    'gender' => 'Female',
    'tags' => 
    array (
      0 => 'black',
      1 => 'bottoms',
      2 => 'trousers',
      3 => 'wide-leg',
      4 => 'women',
    ),
    'collections' => 
    array (
      0 => 'all',
      1 => 'bestsellers',
      2 => 'women',
      3 => 'sale',
      4 => 'under-249',
      5 => 'under-299',
      6 => 'under-499',
      7 => 'trousers',
      8 => 'end-of-season-sale',
      9 => 'occasion-wear',
      10 => 'everyday-essentials',
    ),
  ),
  'camel-wool-overcoat' => 
  array (
    'id' => 15417571311861,
    'slug' => 'camel-wool-overcoat',
    'title' => 'Camel Wool Overcoat',
    'vendor' => 'voltix-clothing-demo',
    'type' => 'Coat',
    'price' => 400,
    'compare_at_price' => NULL,
    'discount_pct' => 0,
    'is_new' => false,
    'in_stock' => true,
    'stock_count' => 15,
    'short_desc' => 'A great overcoat is not an accessory it\'s a statement of character. The Camel Wool Overcoat is the kind of outer layer that transforms any outfit beneath it. Throw it over a white turtleneck and dark trousers and you\'re already dressed. Add a scarf. Put on a pair of aviators. Walk out the door. That\'s it. That\'s the whole formula.
Cut in a rich camel wool blend with a warm, slightly muted tone that sits perfectly between tan and sand, this coat carries a heritage that stretches back decades. The longline silhouette falls to just below the knee, creating the kind of proportions that make a man look taller, sharper, and more considered  all at once.
Tailoring That Speaks for Itself
The lapels are wide and structured, sitting flat against the chest with the quiet authority of a garment that knows it doesn\'t need to try. The single-breasted button front keeps the silhouette clean and uncluttered. The back vent allows full freedom of movement without compromising the line of the coat — a small detail that marks the difference between a coat that looks good standing still and one that looks equally good in motion.
The construction is precise throughout: shoulder seams that sit exactly where they should, sleeves that break cleanly at the wrist, side pockets positioned for both function and form. This is a coat built to last  not just in terms of durability, but in terms of style.
Key Features

Premium camel wool blend — warm, structured, and beautifully draped
Longline silhouette — falls below the knee for maximum impact
Wide notched lapels with clean, flat construction
Single-breasted button front with tonal buttons
Chest welt pocket + two side pockets
Back vent for ease of movement
Fully lined interior for comfort and structure
Available in sizes XS–XL

How to Wear It
The Camel Wool Overcoat is one of the most versatile pieces in menswear. For a sharp, editorial look, wear it over a cream roll-neck knit, dark brown tailored trousers, and Chelsea boots — the tonal palette lets the coat be the centrepiece. For a more relaxed approach, layer it over a plain grey crewneck and dark straight jeans. A wool scarf draped loosely adds warmth and texture without competing for attention.
This is a coat that photographs well and wears even better. The kind of piece that earns compliments on cold Tuesday mornings when you weren\'t expecting them.
Care Instructions

Dry clean only — do not machine wash
Steam lightly to remove creases — avoid direct iron contact
Store on a wide-shouldered wooden hanger to preserve shape
Brush gently with a wool brush after each wear to maintain texture
Keep away from prolonged moisture and direct sunlight',
    'description_html' => '<p>A great overcoat is not an accessory it\'s a statement of character. The Camel Wool Overcoat is the kind of outer layer that transforms any outfit beneath it. Throw it over a white turtleneck and dark trousers and you\'re already dressed. Add a scarf. Put on a pair of aviators. Walk out the door. That\'s it. That\'s the whole formula.</p>
<p>Cut in a rich camel wool blend with a warm, slightly muted tone that sits perfectly between tan and sand, this coat carries a heritage that stretches back decades. The longline silhouette falls to just below the knee, creating the kind of proportions that make a man look taller, sharper, and more considered  all at once.</p>
<h3>Tailoring That Speaks for Itself</h3>
<p>The lapels are wide and structured, sitting flat against the chest with the quiet authority of a garment that knows it doesn\'t need to try. The single-breasted button front keeps the silhouette clean and uncluttered. The back vent allows full freedom of movement without compromising the line of the coat — a small detail that marks the difference between a coat that looks good standing still and one that looks equally good in motion.</p>
<p>The construction is precise throughout: shoulder seams that sit exactly where they should, sleeves that break cleanly at the wrist, side pockets positioned for both function and form. This is a coat built to last  not just in terms of durability, but in terms of style.</p>
<h3>Key Features</h3>
<ul>
<li>Premium camel wool blend — warm, structured, and beautifully draped</li>
<li>Longline silhouette — falls below the knee for maximum impact</li>
<li>Wide notched lapels with clean, flat construction</li>
<li>Single-breasted button front with tonal buttons</li>
<li>Chest welt pocket + two side pockets</li>
<li>Back vent for ease of movement</li>
<li>Fully lined interior for comfort and structure</li>
<li>Available in sizes XS–XL</li>
</ul>
<h3>How to Wear It</h3>
<p>The Camel Wool Overcoat is one of the most versatile pieces in menswear. For a sharp, editorial look, wear it over a cream roll-neck knit, dark brown tailored trousers, and Chelsea boots — the tonal palette lets the coat be the centrepiece. For a more relaxed approach, layer it over a plain grey crewneck and dark straight jeans. A wool scarf draped loosely adds warmth and texture without competing for attention.</p>
<p>This is a coat that photographs well and wears even better. The kind of piece that earns compliments on cold Tuesday mornings when you weren\'t expecting them.</p>
<h3>Care Instructions</h3>
<ul>
<li>Dry clean only — do not machine wash</li>
<li>Steam lightly to remove creases — avoid direct iron contact</li>
<li>Store on a wide-shouldered wooden hanger to preserve shape</li>
<li>Brush gently with a wool brush after each wear to maintain texture</li>
<li>Keep away from prolonged moisture and direct sunlight</li>
</ul>',
    'images' => 
    array (
      0 => 'Rectangle_151003.png',
      1 => 'Rectangle_151017.png',
      2 => 'Rectangle_151020.png',
      3 => 'Rectangle_151019.png',
      4 => 'Rectangle_151018.png',
    ),
    'sizes' => 
    array (
      0 => 'S',
      1 => 'M',
      2 => 'L',
      3 => 'XL',
    ),
    'has_size_option' => true,
    'colors' => 
    array (
    ),
    'filter_colors' => 
    array (
      0 => 'Camel',
    ),
    'fabric' => 'Wool',
    'fit' => '',
    'gender' => 'Male',
    'tags' => 
    array (
      0 => 'camel',
      1 => 'coat',
      2 => 'men',
      3 => 'outerwear',
      4 => 'wool',
    ),
    'collections' => 
    array (
      0 => 'all',
      1 => 'bestsellers',
      2 => 'under-499',
      3 => 'men',
      4 => 'men-coats',
      5 => 'winter-edit',
      6 => 'occasion-wear',
      7 => 'coats',
    ),
  ),
  'half-zip-stripe-knit-sweater' => 
  array (
    'id' => 15417567543541,
    'slug' => 'half-zip-stripe-knit-sweater',
    'title' => 'Half-Zip Stripe Knit Sweater',
    'vendor' => 'voltix-clothing-demo',
    'type' => 'Sweater',
    'price' => 350,
    'compare_at_price' => 499,
    'discount_pct' => 30,
    'is_new' => true,
    'in_stock' => true,
    'stock_count' => 19,
    'short_desc' => 'There\'s a particular kind of sweater that doesn\'t need explaining  it just works. The Half-Zip Stripe Knit Sweater is that piece. Built on a foundation of deep black with bold cream block stripes across the chest and matching stripe details on the sleeves, this is a sweater that carries the quiet confidence of something that knows exactly what it is.
The half-zip collar is the detail that sets it apart. Zipped up, it adds structure and warmth around the neck. Opened low, it gives the piece a relaxed, effortless quality that sits somewhere between sportswear heritage and elevated everyday dressing. It\'s a detail that makes every outfit feel intentional.
Why It\'s a Wardrobe Essential
The colour palette does the heavy lifting here. Black and cream is a combination that works across every season, every occasion, and virtually every other piece in your wardrobe. Pair it with matching black trousers for a monochrome moment, or let the cream stripes anchor a lighter outfit built around neutrals and earth tones.
The knit weight is substantial enough to provide genuine warmth without adding unwanted bulk  perfect for the in-between months when a coat feels excessive but a light layer won\'t quite cut it.
Key Features

Bold black &amp; cream colourblock stripe  chest panel and sleeve details
Half-zip collar with ribbed trim wear open or closed
Relaxed, slightly oversized silhouette with dropped shoulders
Medium-weight knit  warm, structured, and shape-retaining
Ribbed cuffs and hem for a polished, refined finish
Versatile enough for casual days and smart-casual evenings

How to Style It
Wear it with wide-leg black trousers and clean white trainers for a sharp monochrome look. Alternatively, pair with straight-leg ecru denim and ankle boots for a softer contrast. Layer a longline wool coat over the top for autumn and winter — the clean lines of the knit sit perfectly beneath outerwear without adding bulk.
For a more relaxed take, wear the zip fully open with a plain white tee visible beneath — the layered look adds depth without effort.
Care Instructions

Machine wash cold on gentle cycle
Lay flat to dry  do not tumble dry
Do not bleach or iron directly on the knit surface
Store folded to maintain shape',
    'description_html' => '<p>There\'s a particular kind of sweater that doesn\'t need explaining  it just works. The Half-Zip Stripe Knit Sweater is that piece. Built on a foundation of deep black with bold cream block stripes across the chest and matching stripe details on the sleeves, this is a sweater that carries the quiet confidence of something that knows exactly what it is.</p>
<p>The half-zip collar is the detail that sets it apart. Zipped up, it adds structure and warmth around the neck. Opened low, it gives the piece a relaxed, effortless quality that sits somewhere between sportswear heritage and elevated everyday dressing. It\'s a detail that makes every outfit feel intentional.</p>
<h3>Why It\'s a Wardrobe Essential</h3>
<p>The colour palette does the heavy lifting here. Black and cream is a combination that works across every season, every occasion, and virtually every other piece in your wardrobe. Pair it with matching black trousers for a monochrome moment, or let the cream stripes anchor a lighter outfit built around neutrals and earth tones.</p>
<p>The knit weight is substantial enough to provide genuine warmth without adding unwanted bulk  perfect for the in-between months when a coat feels excessive but a light layer won\'t quite cut it.</p>
<h3>Key Features</h3>
<ul>
<li>Bold black &amp; cream colourblock stripe  chest panel and sleeve details</li>
<li>Half-zip collar with ribbed trim wear open or closed</li>
<li>Relaxed, slightly oversized silhouette with dropped shoulders</li>
<li>Medium-weight knit  warm, structured, and shape-retaining</li>
<li>Ribbed cuffs and hem for a polished, refined finish</li>
<li>Versatile enough for casual days and smart-casual evenings</li>
</ul>
<h3>How to Style It</h3>
<p>Wear it with wide-leg black trousers and clean white trainers for a sharp monochrome look. Alternatively, pair with straight-leg ecru denim and ankle boots for a softer contrast. Layer a longline wool coat over the top for autumn and winter — the clean lines of the knit sit perfectly beneath outerwear without adding bulk.</p>
<p>For a more relaxed take, wear the zip fully open with a plain white tee visible beneath — the layered look adds depth without effort.</p>
<h3>Care Instructions</h3>
<ul>
<li>Machine wash cold on gentle cycle</li>
<li>Lay flat to dry  do not tumble dry</li>
<li>Do not bleach or iron directly on the knit surface</li>
<li>Store folded to maintain shape</li>
</ul>',
    'images' => 
    array (
      0 => 'Rectangle_151035.png',
      1 => 'Rectangle_151033.png',
      2 => 'Rectangle_151032.png',
      3 => 'Rectangle_151010.png',
      4 => 'Rectangle_151031.png',
    ),
    'sizes' => 
    array (
      0 => 'S',
      1 => 'M',
      2 => 'L',
      3 => 'XL',
    ),
    'has_size_option' => false,
    'colors' => 
    array (
    ),
    'filter_colors' => 
    array (
      0 => 'Neutral',
    ),
    'fabric' => 'Wool',
    'fit' => '',
    'gender' => 'Female',
    'tags' => 
    array (
      0 => 'badge_New',
      1 => 'black-cream',
      2 => 'half-zip',
      3 => 'knitwear',
      4 => 'stripe',
      5 => 'women',
    ),
    'collections' => 
    array (
      0 => 'all',
      1 => 'bestsellers',
      2 => 'cyber-monday-sale',
      3 => 'women',
      4 => 'sale',
      5 => 'under-299',
      6 => 'under-499',
      7 => 'women-sweaters',
      8 => 'black-friday-sale',
      9 => 'end-of-season-sale',
      10 => 'everyday-essentials',
      11 => 'sweaters',
      12 => 'just-in',
    ),
  ),
  'rose-stripe-knit-sweater' => 
  array (
    'id' => 15417557582069,
    'slug' => 'rose-stripe-knit-sweater',
    'title' => 'Rose Stripe Knit Sweater',
    'vendor' => 'voltix-clothing-demo',
    'type' => 'Sweater',
    'price' => 240,
    'compare_at_price' => 260,
    'discount_pct' => 8,
    'is_new' => false,
    'in_stock' => true,
    'stock_count' => 23,
    'short_desc' => 'The Rose Stripe Knit Sweater arrives in a palette that feels like the last hour of golden light — warm pinks, soft blush, and cream stripes woven together in a multi-tonal stripe that\'s neither too sweet nor too bold. It\'s the kind of piece you put on and immediately feel a little more at ease.
Cut in a relaxed, slightly cropped silhouette with dropped shoulders and generous sleeves, this sweater is built for days when comfort and style aren\'t a compromise. The knit is soft against the skin with just enough weight to keep you warm without overheating exactly what you want from a piece you\'ll wear from October through April.
Details That Make It
The collar and cuffs are finished in a contrasting multi-stripe rib a small design detail that elevates the whole piece. Look closely and you\'ll notice the stripe pattern shifts subtly in weight and spacing, giving the sweater an artisanal, considered quality that sets it apart from ordinary knitwear.
Key Features

Multi-tonal rose, blush &amp; cream stripe pattern
Relaxed, slightly cropped silhouette with dropped shoulders
Contrast multi-stripe ribbed collar, cuffs, and hem
Soft, medium-weight knit warm without bulk
Crew neck  versatile for layering or wearing solo
Voluminous sleeves for a contemporary, editorial feel

How to Wear It
Pair with high-waisted cream or oat-coloured wide-leg trousers for a tonal, editorial look the contrast is in the texture, not the colour. Alternatively, ground the pink tones with dark denim and white trainers for an easy weekend outfit. Layer a fine camel coat over the top when temperatures drop.
The Rose Stripe Knit Sweater is one of those pieces that photographs beautifully but feels even better in person. A wardrobe addition worth making.
Care Instructions

Hand wash or machine wash cold on gentle cycle
Lay flat to dry do not tumble dry
Do not bleach or dry clean
Store folded to preserve shape',
    'description_html' => '<p>The Rose Stripe Knit Sweater arrives in a palette that feels like the last hour of golden light — warm pinks, soft blush, and cream stripes woven together in a multi-tonal stripe that\'s neither too sweet nor too bold. It\'s the kind of piece you put on and immediately feel a little more at ease.</p>
<p>Cut in a relaxed, slightly cropped silhouette with dropped shoulders and generous sleeves, this sweater is built for days when comfort and style aren\'t a compromise. The knit is soft against the skin with just enough weight to keep you warm without overheating exactly what you want from a piece you\'ll wear from October through April.</p>
<h3>Details That Make It</h3>
<p>The collar and cuffs are finished in a contrasting multi-stripe rib a small design detail that elevates the whole piece. Look closely and you\'ll notice the stripe pattern shifts subtly in weight and spacing, giving the sweater an artisanal, considered quality that sets it apart from ordinary knitwear.</p>
<h3>Key Features</h3>
<ul>
<li>Multi-tonal rose, blush &amp; cream stripe pattern</li>
<li>Relaxed, slightly cropped silhouette with dropped shoulders</li>
<li>Contrast multi-stripe ribbed collar, cuffs, and hem</li>
<li>Soft, medium-weight knit warm without bulk</li>
<li>Crew neck  versatile for layering or wearing solo</li>
<li>Voluminous sleeves for a contemporary, editorial feel</li>
</ul>
<h3>How to Wear It</h3>
<p>Pair with high-waisted cream or oat-coloured wide-leg trousers for a tonal, editorial look the contrast is in the texture, not the colour. Alternatively, ground the pink tones with dark denim and white trainers for an easy weekend outfit. Layer a fine camel coat over the top when temperatures drop.</p>
<p>The Rose Stripe Knit Sweater is one of those pieces that photographs beautifully but feels even better in person. A wardrobe addition worth making.</p>
<h3>Care Instructions</h3>
<ul>
<li>Hand wash or machine wash cold on gentle cycle</li>
<li>Lay flat to dry do not tumble dry</li>
<li>Do not bleach or dry clean</li>
<li>Store folded to preserve shape</li>
</ul>',
    'images' => 
    array (
      0 => 'Rectangle_151001.png',
      1 => 'Rectangle_151015.png',
      2 => 'Rectangle_151014.png',
      3 => 'Rectangle_151013.png',
      4 => 'Rectangle_151012.png',
      5 => 'Rectangle_151011.png',
    ),
    'sizes' => 
    array (
      0 => 'S',
      1 => 'M',
      2 => 'L',
      3 => 'XL',
    ),
    'has_size_option' => true,
    'colors' => 
    array (
    ),
    'filter_colors' => 
    array (
      0 => 'Rose',
    ),
    'fabric' => 'Wool',
    'fit' => '',
    'gender' => 'Female',
    'tags' => 
    array (
      0 => 'knitwear',
      1 => 'pink',
      2 => 'stripe',
      3 => 'sweater',
      4 => 'women',
    ),
    'collections' => 
    array (
      0 => 'all',
      1 => 'bestsellers',
      2 => 'women',
      3 => 'sale',
      4 => 'under-249',
      5 => 'under-299',
      6 => 'under-499',
      7 => 'women-sweaters',
      8 => 'black-friday-sale',
      9 => 'end-of-season-sale',
      10 => 'everyday-essentials',
      11 => 'sweaters',
    ),
  ),
  'breton-stripe-knit-sweater' => 
  array (
    'id' => 15417353371893,
    'slug' => 'breton-stripe-knit-sweater',
    'title' => 'Breton Stripe Knit Sweater',
    'vendor' => 'voltix-clothing-demo',
    'type' => 'Sweater',
    'price' => 349,
    'compare_at_price' => 360,
    'discount_pct' => 3,
    'is_new' => false,
    'in_stock' => true,
    'stock_count' => 21,
    'short_desc' => 'The sweater that does it all — effortlessly. Our Breton Stripe Knit Sweater channels the timeless nautical spirit with bold navy stripes on a cream base, rendered in a relaxed, cropped silhouette that feels modern without trying too hard.
Layer it over a crisp white shirt collar for that polished, borrowed-from-the-boys finish, or wear it solo with tailored trousers for an understated everyday look. Either way, it earns its place in your wardrobe rotation, season after season.

Relaxed cropped fit
Ribbed cuffs and hem
Fine knit construction
Breton stripe: cream &amp; navy
Pairs perfectly with wide-leg trousers or straight-cut denim',
    'description_html' => '<p>The sweater that does it all — effortlessly. Our Breton Stripe Knit Sweater channels the timeless nautical spirit with bold navy stripes on a cream base, rendered in a relaxed, cropped silhouette that feels modern without trying too hard.</p>
<p>Layer it over a crisp white shirt collar for that polished, borrowed-from-the-boys finish, or wear it solo with tailored trousers for an understated everyday look. Either way, it earns its place in your wardrobe rotation, season after season.</p>
<ul>
<li>Relaxed cropped fit</li>
<li>Ribbed cuffs and hem</li>
<li>Fine knit construction</li>
<li>Breton stripe: cream &amp; navy</li>
<li>Pairs perfectly with wide-leg trousers or straight-cut denim</li>
</ul>',
    'images' => 
    array (
      0 => 'Rectangle_150910.png',
      1 => 'Rectangle_150924.png',
      2 => 'Rectangle_150923.png',
      3 => 'Rectangle_150925.png',
      4 => 'Rectangle_150922.png',
      5 => 'Rectangle_150921.png',
    ),
    'sizes' => 
    array (
      0 => 'S',
      1 => 'M',
      2 => 'L',
    ),
    'has_size_option' => true,
    'colors' => 
    array (
    ),
    'filter_colors' => 
    array (
      0 => 'Neutral',
    ),
    'fabric' => 'Wool',
    'fit' => '',
    'gender' => 'Female',
    'tags' => 
    array (
      0 => 'casual-luxe',
      1 => 'knitwear',
      2 => 'stripe',
      3 => 'sweater',
      4 => 'women',
    ),
    'collections' => 
    array (
      0 => 'all',
      1 => 'bestsellers',
      2 => 'cyber-monday-sale',
      3 => 'women',
      4 => 'sale',
      5 => 'under-299',
      6 => 'under-499',
      7 => 'women-sweaters',
      8 => 'end-of-season-sale',
      9 => 'everyday-essentials',
      10 => 'sweaters',
    ),
  ),
  'oversized-pullover-hoodie' => 
  array (
    'id' => 15403494146293,
    'slug' => 'oversized-pullover-hoodie',
    'title' => 'Oversized Pullover Hoodie',
    'vendor' => 'voltix-clothing-demo',
    'type' => 'Hoodies',
    'price' => 499,
    'compare_at_price' => 520,
    'discount_pct' => 4,
    'is_new' => false,
    'in_stock' => true,
    'stock_count' => 11,
    'short_desc' => 'Your go-to layer for effortless off-duty dressing. This oversized pullover hoodie is crafted from a heavyweight fleece in a warm rose pink — soft against the skin, structured enough to hold its shape, and cosy enough for all-day wear.

Relaxed oversized fit with dropped shoulders for a laid-back silhouette
Adjustable drawstring hood with metal-tipped cords
Front kangaroo pocket for warmth and ease
Ribbed cuffs and hem for a comfortable, secure fit
Heavyweight brushed fleece — warm, soft, and pill-resistant
Warm rose pink — a versatile, season-spanning tone

Style with wide-leg trousers and trainers for an elevated casual look, or layer over a longline tee with joggers for weekend ease. A wardrobe essential that gets better with every wear.',
    'description_html' => '<p>Your go-to layer for effortless off-duty dressing. This oversized pullover hoodie is crafted from a heavyweight fleece in a warm rose pink — soft against the skin, structured enough to hold its shape, and cosy enough for all-day wear.</p>
<ul>
<li>Relaxed oversized fit with dropped shoulders for a laid-back silhouette</li>
<li>Adjustable drawstring hood with metal-tipped cords</li>
<li>Front kangaroo pocket for warmth and ease</li>
<li>Ribbed cuffs and hem for a comfortable, secure fit</li>
<li>Heavyweight brushed fleece — warm, soft, and pill-resistant</li>
<li>Warm rose pink — a versatile, season-spanning tone</li>
</ul>
<p>Style with wide-leg trousers and trainers for an elevated casual look, or layer over a longline tee with joggers for weekend ease. A wardrobe essential that gets better with every wear.</p>',
    'images' => 
    array (
      0 => 'Rectangle150951.png',
      1 => 'Rectangle150990.png',
      2 => 'Rectangle150989.png',
      3 => 'Rectangle150988.png',
      4 => 'Rectangle150987.png',
      5 => 'Rectangle150986.png',
    ),
    'sizes' => 
    array (
      0 => 'S',
      1 => 'M',
      2 => 'L',
      3 => 'XL',
    ),
    'has_size_option' => true,
    'colors' => 
    array (
    ),
    'filter_colors' => 
    array (
      0 => 'Neutral',
    ),
    'fabric' => 'Cotton',
    'fit' => 'Relaxed',
    'gender' => 'Female',
    'tags' => 
    array (
      0 => 'women',
      1 => 'women-hoodie',
    ),
    'collections' => 
    array (
      0 => 'all',
      1 => 'bestsellers',
      2 => 'women',
      3 => 'sale',
      4 => 'under-499',
      5 => 'hoodies',
      6 => 'women-sweaters',
      7 => 'end-of-season-sale',
    ),
  ),
  'wide-leg-pleated-trousers-beige' => 
  array (
    'id' => 15403491033333,
    'slug' => 'wide-leg-pleated-trousers-beige',
    'title' => 'Wide-Leg Pleated Trousers - Beige',
    'vendor' => 'voltix-clothing-demo',
    'type' => 'Trousers',
    'price' => 425,
    'compare_at_price' => 520,
    'discount_pct' => 18,
    'is_new' => false,
    'in_stock' => true,
    'stock_count' => 21,
    'short_desc' => 'Understated elegance meets modern ease. These wide-leg pleated trousers in a warm sand beige are cut for a fluid, generous silhouette that moves beautifully — structured enough for the office, relaxed enough for weekend dressing.

High-rise waist with double box pleats for a tailored, elongating effect
Extra-wide leg with a clean, pressed crease for a polished finish
Welt back pockets and side slip pockets for a smooth, minimalist front
Warm sand beige in a smooth, medium-weight fabric with subtle texture
Hook-and-bar fastening with a concealed zip

Wear with a tucked-in striped knit for a relaxed editorial look, or pair with a crisp white shirt and loafers for effortless smart-casual styling. The neutral tone makes it an endlessly versatile wardrobe foundation.',
    'description_html' => '<p>Understated elegance meets modern ease. These wide-leg pleated trousers in a warm sand beige are cut for a fluid, generous silhouette that moves beautifully — structured enough for the office, relaxed enough for weekend dressing.</p>
<ul>
<li>High-rise waist with double box pleats for a tailored, elongating effect</li>
<li>Extra-wide leg with a clean, pressed crease for a polished finish</li>
<li>Welt back pockets and side slip pockets for a smooth, minimalist front</li>
<li>Warm sand beige in a smooth, medium-weight fabric with subtle texture</li>
<li>Hook-and-bar fastening with a concealed zip</li>
</ul>
<p>Wear with a tucked-in striped knit for a relaxed editorial look, or pair with a crisp white shirt and loafers for effortless smart-casual styling. The neutral tone makes it an endlessly versatile wardrobe foundation.</p>',
    'images' => 
    array (
      0 => 'Rectangle150950.png',
      1 => 'Rectangle150995.png',
      2 => 'Rectangle150994_1.png',
      3 => 'Rectangle150994.png',
      4 => 'Rectangle150992.png',
      5 => 'Rectangle150991.png',
    ),
    'sizes' => 
    array (
      0 => '28',
      1 => '30',
      2 => '32',
      3 => '34',
    ),
    'has_size_option' => true,
    'colors' => 
    array (
    ),
    'filter_colors' => 
    array (
      0 => 'Beige',
    ),
    'fabric' => 'Cotton',
    'fit' => 'Wide',
    'gender' => 'Female',
    'tags' => 
    array (
      0 => 'women',
      1 => 'women-trousers',
    ),
    'collections' => 
    array (
      0 => 'all',
      1 => 'bestsellers',
      2 => 'women',
      3 => 'sale',
      4 => 'under-499',
      5 => 'trousers',
      6 => 'black-friday-sale',
      7 => 'end-of-season-sale',
      8 => 'occasion-wear',
      9 => 'jeans',
    ),
  ),
  'classic-stripe-cardigan' => 
  array (
    'id' => 15403488116981,
    'slug' => 'classic-stripe-cardigan',
    'title' => 'Classic Stripe Cardigan',
    'vendor' => 'voltix-clothing-demo',
    'type' => 'Cardigans',
    'price' => 425,
    'compare_at_price' => 499,
    'discount_pct' => 15,
    'is_new' => false,
    'in_stock' => true,
    'stock_count' => 23,
    'short_desc' => 'Refined vintage character meets modern tailoring. This classic stripe cardigan is knitted in a rich chocolate brown with bold ecru contrast stripes across the chest and sleeves — a collegiate-inspired piece that layers effortlessly and wears with quiet confidence.

Relaxed fit with a deep V-neckline for an open, layered look
Tonal button-through placket with dark horn-effect buttons
Contrast ecru stripe detail across chest and upper sleeves
Ribbed texture knit throughout for structure and warmth
Two patch pockets at the hem for casual functionality
Ribbed cuffs and hem for a clean, polished finish

Layer over a white polo or open-collar shirt with tailored trousers for a smart-casual finish. A timeless wardrobe piece that transcends seasons and dresses up or down with ease.',
    'description_html' => '<p>Refined vintage character meets modern tailoring. This classic stripe cardigan is knitted in a rich chocolate brown with bold ecru contrast stripes across the chest and sleeves — a collegiate-inspired piece that layers effortlessly and wears with quiet confidence.</p>
<ul>
<li>Relaxed fit with a deep V-neckline for an open, layered look</li>
<li>Tonal button-through placket with dark horn-effect buttons</li>
<li>Contrast ecru stripe detail across chest and upper sleeves</li>
<li>Ribbed texture knit throughout for structure and warmth</li>
<li>Two patch pockets at the hem for casual functionality</li>
<li>Ribbed cuffs and hem for a clean, polished finish</li>
</ul>
<p>Layer over a white polo or open-collar shirt with tailored trousers for a smart-casual finish. A timeless wardrobe piece that transcends seasons and dresses up or down with ease.</p>',
    'images' => 
    array (
      0 => 'Rectangle150949_2e6908a2-d97b-44f9-b110-2d0253c29ce0.png',
      1 => 'Rectangle150981_1_c48b2cbb-fc09-4524-93a1-987d598b6c98.png',
      2 => 'Rectangle150985_8ae886a5-bf09-4d77-93f3-61a6ba60282c.png',
      3 => 'Rectangle150984_6773f934-72d1-4b09-a1a9-81acbcefcf02.png',
      4 => 'Rectangle150983_509187c0-1d88-41b0-ae7d-228b7c71774d.png',
      5 => 'Rectangle150982_213f85c2-cdd8-41d4-97d3-dd65a15c12d5.png',
    ),
    'sizes' => 
    array (
      0 => 'S',
      1 => 'M',
      2 => 'L',
    ),
    'has_size_option' => true,
    'colors' => 
    array (
    ),
    'filter_colors' => 
    array (
      0 => 'Neutral',
    ),
    'fabric' => 'Cotton',
    'fit' => '',
    'gender' => 'Male',
    'tags' => 
    array (
      0 => 'men',
      1 => 'men-sweaters',
    ),
    'collections' => 
    array (
      0 => 'all',
      1 => 'bestsellers',
      2 => 'sale',
      3 => 'under-499',
      4 => 'men',
      5 => 'men-sweaters',
      6 => 'black-friday-sale',
      7 => 'end-of-season-sale',
      8 => 'sweaters',
    ),
  ),
  'classic-cotton-button-up-shirt' => 
  array (
    'id' => 15403485921525,
    'slug' => 'classic-cotton-button-up-shirt',
    'title' => 'Classic Cotton Button-Up Shirt',
    'vendor' => 'voltix-clothing-demo',
    'type' => 'Shirts',
    'price' => 449,
    'compare_at_price' => 460,
    'discount_pct' => 2,
    'is_new' => false,
    'in_stock' => true,
    'stock_count' => 19,
    'short_desc' => 'The foundation of a considered wardrobe. This classic cotton button-up shirt is cut with a clean, relaxed silhouette that moves from desk to weekend without missing a beat — refined in its simplicity, effortless in its versatility.

Relaxed straight fit with a spread collar for an open, polished look
Full button-through placket with tonal buttons
Soft, breathable 100% cotton fabric — lightweight and structured
Long sleeves with single-button cuffs for a clean finish
Chest pocket detail for subtle styling interest
Slightly longer back hem for a flattering, tucked or untucked silhouette

Wear open over a white tee with tailored trousers for a smart-casual look, or layer under a stripe cardigan for an elevated, collegiate-inspired outfit. A shirt that earns its place in every wardrobe.',
    'description_html' => '<p>The foundation of a considered wardrobe. This classic cotton button-up shirt is cut with a clean, relaxed silhouette that moves from desk to weekend without missing a beat — refined in its simplicity, effortless in its versatility.</p>
<ul>
<li>Relaxed straight fit with a spread collar for an open, polished look</li>
<li>Full button-through placket with tonal buttons</li>
<li>Soft, breathable 100% cotton fabric — lightweight and structured</li>
<li>Long sleeves with single-button cuffs for a clean finish</li>
<li>Chest pocket detail for subtle styling interest</li>
<li>Slightly longer back hem for a flattering, tucked or untucked silhouette</li>
</ul>
<p>Wear open over a white tee with tailored trousers for a smart-casual look, or layer under a stripe cardigan for an elevated, collegiate-inspired outfit. A shirt that earns its place in every wardrobe.</p>',
    'images' => 
    array (
      0 => 'Rectangle151090.png',
      1 => 'Rectangle151091.png',
      2 => 'Rectangle151095.png',
      3 => 'Rectangle151092.png',
      4 => 'Rectangle151094.png',
      5 => 'Rectangle151093.png',
    ),
    'sizes' => 
    array (
      0 => 'S',
      1 => 'M',
      2 => 'L',
    ),
    'has_size_option' => true,
    'colors' => 
    array (
    ),
    'filter_colors' => 
    array (
      0 => 'Neutral',
    ),
    'fabric' => 'Cotton',
    'fit' => '',
    'gender' => 'Male',
    'tags' => 
    array (
      0 => 'men',
      1 => 'shirt-men',
    ),
    'collections' => 
    array (
      0 => 'all',
      1 => 'bestsellers',
      2 => 'men-shirt',
      3 => 'spring-summer',
      4 => 'sale',
      5 => 'under-499',
      6 => 'men',
      7 => 'shirt-man',
      8 => 'end-of-season-sale',
      9 => 'occasion-wear',
      10 => 'shirt',
    ),
  ),
  'shearling-aviator-jacket' => 
  array (
    'id' => 15403481235701,
    'slug' => 'shearling-aviator-jacket',
    'title' => 'Shearling Aviator Jacket',
    'vendor' => 'voltix-clothing-demo',
    'type' => 'Jackets',
    'price' => 499,
    'compare_at_price' => NULL,
    'discount_pct' => 0,
    'is_new' => false,
    'in_stock' => true,
    'stock_count' => 23,
    'short_desc' => 'Built for the Bold. Worn by the Considered.The Shearling Aviator Jacket doesn\'t ask for attention — it commands it. Rooted in the heritage of high-altitude flight gear and refined for modern wear, this jacket carries the weight of history with the ease of everyday dressing. Whether you\'re navigating city streets or heading somewhere the wind bites harder, it\'s the outer layer that never lets you down.The exterior is crafted in a smooth, durable shell with a tonal finish that resists the seasons. The interior — the real story — is lined with plush shearling that wraps you in warmth without compromise. The collar is generous: worn up, it shields against the cold; folded down, it frames the face with an effortless confidence that\'s become synonymous with the aviator silhouette.A Jacket With ProvenanceThe aviator jacket earned its place in wardrobes because it worked — functionally, first. Designed to keep pilots warm at altitude, its construction has barely needed to change. Our version honours that legacy with a fit that\'s true to the original: slightly relaxed through the body, cropped at the hip, with ribbed cuffs and hem that seal in warmth and define the silhouette.Key Features
Premium shearling interior lining — natural warmth without bulk
Smooth outer shell — wind-resistant and durable season after season
Oversized shearling-lined collar — wear up or fold down
Ribbed cuffs and hem for a snug, tailored fit
Front zip closure with snap-button storm flap
Interior zip pocket for secure storage
Relaxed, slightly cropped silhouette — works over knitwear and hoodies
How to Wear ItLayer the Shearling Aviator Jacket over a heavyweight crew-neck knit and dark straight jeans for a look that\'s considered without being studied. Add Chelsea boots and a simple watch. Alternatively, wear it over a plain white tee and wide-leg cargo trousers for a more relaxed, off-duty feel — the jacket does enough that the rest of the outfit can afford to be quiet.Available in sizes XS–XL and a curated palette: Tan, Black, and Vintage Brown — each colourway lending a distinct personality to the same essential silhouette.Care Instructions
Spot clean exterior with a damp cloth
Shearling lining: brush gently with a soft-bristled brush to restore pile
Do not machine wash or tumble dry
Store on a wide-shouldered hanger in a cool, dry place
Avoid prolonged exposure to direct sunlight to preserve the shearling',
    'description_html' => '<h2>Built for the Bold. Worn by the Considered.</h2><p>The Shearling Aviator Jacket doesn\'t ask for attention — it commands it. Rooted in the heritage of high-altitude flight gear and refined for modern wear, this jacket carries the weight of history with the ease of everyday dressing. Whether you\'re navigating city streets or heading somewhere the wind bites harder, it\'s the outer layer that never lets you down.</p><p>The exterior is crafted in a smooth, durable shell with a tonal finish that resists the seasons. The interior — the real story — is lined with plush shearling that wraps you in warmth without compromise. The collar is generous: worn up, it shields against the cold; folded down, it frames the face with an effortless confidence that\'s become synonymous with the aviator silhouette.</p><h3>A Jacket With Provenance</h3><p>The aviator jacket earned its place in wardrobes because it worked — functionally, first. Designed to keep pilots warm at altitude, its construction has barely needed to change. Our version honours that legacy with a fit that\'s true to the original: slightly relaxed through the body, cropped at the hip, with ribbed cuffs and hem that seal in warmth and define the silhouette.</p><h3>Key Features</h3><ul>
<li>Premium shearling interior lining — natural warmth without bulk</li>
<li>Smooth outer shell — wind-resistant and durable season after season</li>
<li>Oversized shearling-lined collar — wear up or fold down</li>
<li>Ribbed cuffs and hem for a snug, tailored fit</li>
<li>Front zip closure with snap-button storm flap</li>
<li>Interior zip pocket for secure storage</li>
<li>Relaxed, slightly cropped silhouette — works over knitwear and hoodies</li>
</ul><h3>How to Wear It</h3><p>Layer the Shearling Aviator Jacket over a heavyweight crew-neck knit and dark straight jeans for a look that\'s considered without being studied. Add Chelsea boots and a simple watch. Alternatively, wear it over a plain white tee and wide-leg cargo trousers for a more relaxed, off-duty feel — the jacket does enough that the rest of the outfit can afford to be quiet.</p><p>Available in sizes XS–XL and a curated palette: Tan, Black, and Vintage Brown — each colourway lending a distinct personality to the same essential silhouette.</p><h3>Care Instructions</h3><ul>
<li>Spot clean exterior with a damp cloth</li>
<li>Shearling lining: brush gently with a soft-bristled brush to restore pile</li>
<li>Do not machine wash or tumble dry</li>
<li>Store on a wide-shouldered hanger in a cool, dry place</li>
<li>Avoid prolonged exposure to direct sunlight to preserve the shearling</li>
</ul>',
    'images' => 
    array (
      0 => 'Rectangle150928.png',
      1 => 'Rectangle150970_1.png',
      2 => 'Rectangle150969_1.png',
      3 => 'Rectangle150968.png',
      4 => 'Rectangle150967_1.png',
      5 => 'Rectangle150966_1.png',
    ),
    'sizes' => 
    array (
      0 => 'M',
      1 => 'L',
      2 => 'XL',
    ),
    'has_size_option' => true,
    'colors' => 
    array (
    ),
    'filter_colors' => 
    array (
      0 => 'Neutral',
    ),
    'fabric' => 'Cotton',
    'fit' => '',
    'gender' => 'Male',
    'tags' => 
    array (
      0 => 'men',
      1 => 'men-jackets',
    ),
    'collections' => 
    array (
      0 => 'all',
      1 => 'bestsellers',
      2 => 'men-jackets',
      3 => 'under-499',
      4 => 'men',
      5 => 'winter-edit',
      6 => 'jackets',
    ),
  ),
  'relaxed-utility-overshirt' => 
  array (
    'id' => 15403478876405,
    'slug' => 'relaxed-utility-overshirt',
    'title' => 'Relaxed Utility Overshirt',
    'vendor' => 'voltix-clothing-demo',
    'type' => 'Shirts',
    'price' => 350,
    'compare_at_price' => NULL,
    'discount_pct' => 0,
    'is_new' => false,
    'in_stock' => true,
    'stock_count' => 21,
    'short_desc' => 'Relaxed Utility Overshirt is neither jacket nor shirt  it\'s both, and it\'s better for it. Cut in a roomy, unfussy silhouette with just enough structure to hold its shape, this is the layer you\'ll throw on over everything: a fitted tee on a weekend run, a fine-knit pullover on a crisp morning, or even a shirt dress when the temperature can\'t make up its mind.
Designed with quiet utility in mind, the overshirt features functional chest and side pockets, a clean button-front placket, and long sleeves with a relaxed cuff. No unnecessary embellishment just thoughtful construction that lets the garment do the talking.
Built for the In-Between Moments
The overshirt lives in the space between seasons. It\'s the piece you grab when a jacket feels like too much and a jumper won\'t quite cut it. Worn open as a light layer or buttoned up as a standalone top, it adapts effortlessly to whatever the day asks of you.
Key Details

Relaxed, oversized silhouette  designed to layer comfortably
Classic button-front placket with clean finish
Functional chest patch pockets and side seam pockets
Long sleeves with relaxed cuffs
Structured yet lightweight fabric  ideal for transitional dressing
Versatile enough for casual weekends or relaxed workwear

How to Style It
Wear it open over a ribbed tank and straight-leg jeans for an easy off-duty look. Button it up and tuck the front into tailored trousers for a smart-casual feel. Layer it under a longline coat in autumn for added warmth without bulk. The Relaxed Utility Overshirt is the piece that makes every outfit feel considered — without the effort.
Available In
Choose your size (XS – XL) and colors  available in Olive, Stone, and Washed Black.
Care Instructions

Machine wash cold on gentle cycle
Line dry or lay flat
Warm iron if needed; avoid direct heat on fabric surface',
    'description_html' => '<p>Relaxed Utility Overshirt is neither jacket nor shirt  it\'s both, and it\'s better for it. Cut in a roomy, unfussy silhouette with just enough structure to hold its shape, this is the layer you\'ll throw on over everything: a fitted tee on a weekend run, a fine-knit pullover on a crisp morning, or even a shirt dress when the temperature can\'t make up its mind.</p>
<p>Designed with quiet utility in mind, the overshirt features functional chest and side pockets, a clean button-front placket, and long sleeves with a relaxed cuff. No unnecessary embellishment just thoughtful construction that lets the garment do the talking.</p>
<h3>Built for the In-Between Moments</h3>
<p>The overshirt lives in the space between seasons. It\'s the piece you grab when a jacket feels like too much and a jumper won\'t quite cut it. Worn open as a light layer or buttoned up as a standalone top, it adapts effortlessly to whatever the day asks of you.</p>
<h3>Key Details</h3>
<ul>
<li>Relaxed, oversized silhouette  designed to layer comfortably</li>
<li>Classic button-front placket with clean finish</li>
<li>Functional chest patch pockets and side seam pockets</li>
<li>Long sleeves with relaxed cuffs</li>
<li>Structured yet lightweight fabric  ideal for transitional dressing</li>
<li>Versatile enough for casual weekends or relaxed workwear</li>
</ul>
<h3>How to Style It</h3>
<p>Wear it open over a ribbed tank and straight-leg jeans for an easy off-duty look. Button it up and tuck the front into tailored trousers for a smart-casual feel. Layer it under a longline coat in autumn for added warmth without bulk. The Relaxed Utility Overshirt is the piece that makes every outfit feel considered — without the effort.</p>
<h3>Available In</h3>
<p>Choose your size (XS – XL) and colors  available in Olive, Stone, and Washed Black.</p>
<h3>Care Instructions</h3>
<ul>
<li>Machine wash cold on gentle cycle</li>
<li>Line dry or lay flat</li>
<li>Warm iron if needed; avoid direct heat on fabric surface</li>
</ul>',
    'images' => 
    array (
      0 => 'Rectangle150927.png',
      1 => 'Rectangle150953.png',
      2 => 'RelaxedUtilityOvershirt04_b5bab095-0c32-406b-a673-6df5260c57d1.png',
      3 => 'Rectangle150954_1.png',
    ),
    'sizes' => 
    array (
      0 => 'S',
      1 => 'M',
      2 => 'L',
      3 => 'XL',
    ),
    'has_size_option' => true,
    'colors' => 
    array (
      0 => 
      array (
        'name' => 'Muted Mocha',
        'hex' => '#be9a86',
      ),
      1 => 
      array (
        'name' => 'Soft Beige',
        'hex' => '#dccdb8',
      ),
      2 => 
      array (
        'name' => 'Warm Taupe',
        'hex' => '#b9a795',
      ),
    ),
    'filter_colors' => 
    array (
      0 => 'Muted Mocha',
      1 => 'Soft Beige',
      2 => 'Warm Taupe',
    ),
    'fabric' => 'Cotton',
    'fit' => '',
    'gender' => 'Female',
    'tags' => 
    array (
      0 => 'shirt-women',
      1 => 'women',
    ),
    'collections' => 
    array (
      0 => 'all',
      1 => 'bestsellers',
      2 => 'shirt-women',
      3 => 'women',
      4 => 'under-299',
      5 => 'under-499',
      6 => 'everyday-essentials',
    ),
  ),
  'ribbed-essential-pullover' => 
  array (
    'id' => 15403478286581,
    'slug' => 'ribbed-essential-pullover',
    'title' => 'Ribbed Essential Pullover',
    'vendor' => 'voltix-clothing-demo',
    'type' => 'Sweaters',
    'price' => 359,
    'compare_at_price' => NULL,
    'discount_pct' => 0,
    'is_new' => false,
    'in_stock' => true,
    'stock_count' => 17,
    'short_desc' => 'The Ribbed Essential Pullover is that piece  the one you reach for on an unhurried Sunday morning and somehow end up wearing to dinner. Crafted in a fine ribbed knit that moves with you and holds its shape wash after wash, this pullover is the quiet backbone of a well-considered wardrobe.
The silhouette is relaxed but intentional  not oversized, not fitted, just right. A clean crew neck keeps it versatile enough to layer beneath a blazer or wear alone with tailored trousers and minimal accessories. This is the kind of knit that doesn\'t demand attention but always gets it.
Why You\'ll Reach for It Daily

Soft, structured ribbed knit with excellent stretch recovery
Relaxed fit  flattering across sizes without sacrificing structure
Classic crew neck silhouette for effortless layering
Ribbed cuffs and hem for a polished, refined finish
Wrinkle-resistant  travel and desk-ready
Season-spanning weight: cool enough for spring, warm enough for early winter

How to Wear It
Tuck the front into high-waisted wide-leg trousers for a smart-casual daytime look. Layer it under a structured overcoat for cooler evenings. Or keep it simple with straight-cut denim and clean sneakers  this pullover does the work so you don\'t have to.
Care

Machine wash cold, gentle cycle
Lay flat to dry
Do not tumble dry',
    'description_html' => '<p>The Ribbed Essential Pullover is that piece  the one you reach for on an unhurried Sunday morning and somehow end up wearing to dinner. Crafted in a fine ribbed knit that moves with you and holds its shape wash after wash, this pullover is the quiet backbone of a well-considered wardrobe.</p>
<p>The silhouette is relaxed but intentional  not oversized, not fitted, just right. A clean crew neck keeps it versatile enough to layer beneath a blazer or wear alone with tailored trousers and minimal accessories. This is the kind of knit that doesn\'t demand attention but always gets it.</p>
<h3>Why You\'ll Reach for It Daily</h3>
<ul>
<li>Soft, structured ribbed knit with excellent stretch recovery</li>
<li>Relaxed fit  flattering across sizes without sacrificing structure</li>
<li>Classic crew neck silhouette for effortless layering</li>
<li>Ribbed cuffs and hem for a polished, refined finish</li>
<li>Wrinkle-resistant  travel and desk-ready</li>
<li>Season-spanning weight: cool enough for spring, warm enough for early winter</li>
</ul>
<h3>How to Wear It</h3>
<p>Tuck the front into high-waisted wide-leg trousers for a smart-casual daytime look. Layer it under a structured overcoat for cooler evenings. Or keep it simple with straight-cut denim and clean sneakers  this pullover does the work so you don\'t have to.</p>
<h3>Care</h3>
<ul>
<li>Machine wash cold, gentle cycle</li>
<li>Lay flat to dry</li>
<li>Do not tumble dry</li>
</ul>',
    'images' => 
    array (
      0 => 'Rectangle150926.png',
      1 => 'Rectangle150937.png',
      2 => 'Rectangle150938.png',
      3 => 'Rectangle150939.png',
    ),
    'sizes' => 
    array (
      0 => 'XL',
      1 => 'L',
      2 => 'M',
      3 => 'S',
      4 => '2XL',
    ),
    'has_size_option' => true,
    'colors' => 
    array (
    ),
    'filter_colors' => 
    array (
      0 => 'Neutral',
    ),
    'fabric' => 'Cotton',
    'fit' => '',
    'gender' => 'Unisex',
    'tags' => 
    array (
    ),
    'collections' => 
    array (
      0 => 'all',
      1 => 'bestsellers',
      2 => 'under-299',
      3 => 'under-499',
      4 => 'everyday-essentials',
      5 => 'sweaters',
    ),
  ),
  'soft-knit-crewneck-sweater' => 
  array (
    'id' => 15397808537845,
    'slug' => 'soft-knit-crewneck-sweater',
    'title' => 'Soft Knit Crewneck Sweater',
    'vendor' => 'voltix-clothing-demo',
    'type' => 'Sweaters',
    'price' => 245,
    'compare_at_price' => NULL,
    'discount_pct' => 0,
    'is_new' => false,
    'in_stock' => true,
    'stock_count' => 15,
    'short_desc' => 'Effortlessly Cozy, Endlessly Versatile
Wrap yourself in the understated luxury of our Soft Knit Crewneck Sweater — your go-to layer for every season. Crafted from a ultra-soft knit fabric, this sweater feels like a gentle hug the moment you slip it on.
Why You\'ll Love It


Dreamy softness — fine-knit fabric that feels gentle against your skin, all day long

Relaxed crewneck fit — flattering on every body, easy to dress up or down

Beautiful palette — available in Beige, Soft Sage, Mocha Taupe, and Dusty Rose to match any mood or wardrobe

Lightweight warmth — just the right amount of cozy without feeling bulky

Versatile styling — pairs perfectly with denim, trousers, or layered under a blazer

Whether you\'re curled up at home or heading out for a weekend brunch, this sweater moves with you effortlessly. Once you put it on, you\'ll wonder how you ever lived without it.',
    'description_html' => '<p><strong>Effortlessly Cozy, Endlessly Versatile</strong></p>
<p>Wrap yourself in the understated luxury of our <strong>Soft Knit Crewneck Sweater</strong> — your go-to layer for every season. Crafted from a ultra-soft knit fabric, this sweater feels like a gentle hug the moment you slip it on.</p>
<h3>Why You\'ll Love It</h3>
<ul>
<li>
<strong>Dreamy softness</strong> — fine-knit fabric that feels gentle against your skin, all day long</li>
<li>
<strong>Relaxed crewneck fit</strong> — flattering on every body, easy to dress up or down</li>
<li>
<strong>Beautiful palette</strong> — available in Beige, Soft Sage, Mocha Taupe, and Dusty Rose to match any mood or wardrobe</li>
<li>
<strong>Lightweight warmth</strong> — just the right amount of cozy without feeling bulky</li>
<li>
<strong>Versatile styling</strong> — pairs perfectly with denim, trousers, or layered under a blazer</li>
</ul>
<p>Whether you\'re curled up at home or heading out for a weekend brunch, this sweater moves with you effortlessly. Once you put it on, you\'ll wonder how you ever lived without it.</p>',
    'images' => 
    array (
      0 => 'Rectangle524_72.png',
      1 => 'soft_knit_crewneck_dusty_rose.png',
      2 => 'soft_knit_crewneck_mocha_taupe.png',
      3 => 'soft_knit_crewneck_soft_sage.png',
      4 => 'CreamSweaterandTailoredTrousers-5.png',
    ),
    'sizes' => 
    array (
      0 => 'S',
      1 => 'M',
      2 => 'L',
      3 => 'XL',
    ),
    'has_size_option' => false,
    'colors' => 
    array (
      0 => 
      array (
        'name' => 'Beige',
        'hex' => '#e8dcc4',
      ),
      1 => 
      array (
        'name' => 'Soft Sage',
        'hex' => '#a5b5a2',
      ),
      2 => 
      array (
        'name' => 'Mocha Taupe',
        'hex' => '#a69486',
      ),
      3 => 
      array (
        'name' => 'Dusty Rose',
        'hex' => '#c9a9b0',
      ),
    ),
    'filter_colors' => 
    array (
      0 => 'Beige',
      1 => 'Soft Sage',
      2 => 'Mocha Taupe',
      3 => 'Dusty Rose',
    ),
    'fabric' => 'Cotton',
    'fit' => '',
    'gender' => 'Female',
    'tags' => 
    array (
      0 => 'sweaters',
      1 => 'women',
      2 => 'women-sweaters',
    ),
    'collections' => 
    array (
      0 => 'all',
      1 => 'bestsellers',
      2 => 'women',
      3 => 'under-249',
      4 => 'under-299',
      5 => 'under-499',
      6 => 'women-sweaters',
      7 => 'everyday-essentials',
      8 => 'sweaters',
    ),
  ),
);

        return app(\App\Services\ThemeCatalogOverlay::class)->products('minimal', $products);
    }

    public static function collections(): array
    {
        $collections = array (
  'all' => 
  array (
    'slug' => 'all',
    'title' => 'All Products',
    'description' => 'Modern wardrobe essentials designed for effortless everyday dressing.',
    'image' => 'Rectangle_151016.png',
    'banner' => 'Rectangle_151016.png',
  ),
  'bestsellers' => 
  array (
    'slug' => 'bestsellers',
    'title' => 'Bestsellers',
    'description' => 'Modern wardrobe essentials designed for effortless everyday dressing.',
    'image' => 'Rectangle_150910.png',
    'banner' => 'Rectangle_151016.png',
  ),
  'black-friday-sale' => 
  array (
    'slug' => 'black-friday-sale',
    'title' => 'Black Friday Sale',
    'description' => 'Modern wardrobe essentials designed for effortless everyday dressing.',
    'image' => 'Rectangle_660_5.png',
    'banner' => 'Rectangle_151016.png',
  ),
  'coats' => 
  array (
    'slug' => 'coats',
    'title' => 'Coats',
    'description' => 'Modern wardrobe essentials designed for effortless everyday dressing.',
    'image' => 'Rectangle_150865_6.png',
    'banner' => 'Rectangle_150897_1.png',
  ),
  'cyber-monday-sale' => 
  array (
    'slug' => 'cyber-monday-sale',
    'title' => 'Cyber Monday Sale',
    'description' => 'Modern wardrobe essentials designed for effortless everyday dressing.',
    'image' => 'Rectangle_660_6.png',
    'banner' => 'Rectangle_151016.png',
  ),
  'end-of-season-sale' => 
  array (
    'slug' => 'end-of-season-sale',
    'title' => 'End Of Season Sale',
    'description' => 'Modern wardrobe essentials designed for effortless everyday dressing.',
    'image' => 'Rectangle_660_7.png',
    'banner' => 'Rectangle_151016.png',
  ),
  'everyday-essentials' => 
  array (
    'slug' => 'everyday-essentials',
    'title' => 'Everyday Essentials',
    'description' => 'Modern wardrobe essentials designed for effortless everyday dressing.',
    'image' => 'Rectangle_151163.png',
    'banner' => 'Rectangle_150907.png',
  ),
  'hoodies' => 
  array (
    'slug' => 'hoodies',
    'title' => 'Hoodies',
    'description' => 'Modern wardrobe essentials designed for effortless everyday dressing.',
    'image' => 'Rectangle150951.png',
    'banner' => 'Rectangle_151016.png',
  ),
  'jackets' => 
  array (
    'slug' => 'jackets',
    'title' => 'Jackets',
    'description' => 'Modern wardrobe essentials designed for effortless everyday dressing.',
    'image' => 'Rectangle_727_2.png',
    'banner' => 'Rectangle_151016.png',
  ),
  'jeans' => 
  array (
    'slug' => 'jeans',
    'title' => 'Jeans',
    'description' => 'Modern wardrobe essentials designed for effortless everyday dressing.',
    'image' => 'Rectangle_150865_5.png',
    'banner' => 'Rectangle_151016.png',
  ),
  'just-in' => 
  array (
    'slug' => 'just-in',
    'title' => 'Just In',
    'description' => 'Modern wardrobe essentials designed for effortless everyday dressing.',
    'image' => 'Rectangle_151295.png',
    'banner' => 'Rectangle_151016.png',
  ),
  'men' => 
  array (
    'slug' => 'men',
    'title' => 'Men',
    'description' => 'Modern wardrobe essentials designed for effortless everyday dressing.',
    'image' => 'Rectangle_150865_2.png',
    'banner' => 'Rectangle_151016.png',
  ),
  'men-coats' => 
  array (
    'slug' => 'men-coats',
    'title' => 'Men - Coats',
    'description' => 'Modern wardrobe essentials designed for effortless everyday dressing.',
    'image' => 'Rectangle_150865_3.png',
    'banner' => 'Rectangle_150897_1.png',
  ),
  'men-jackets' => 
  array (
    'slug' => 'men-jackets',
    'title' => 'Men - Jackets',
    'description' => 'Modern wardrobe essentials designed for effortless everyday dressing.',
    'image' => 'bg_5.png',
    'banner' => 'Rectangle_151016.png',
  ),
  'men-jeans' => 
  array (
    'slug' => 'men-jeans',
    'title' => 'Men - Jeans',
    'description' => 'Modern wardrobe essentials designed for effortless everyday dressing.',
    'image' => 'bg_1.png',
    'banner' => 'Rectangle_151016.png',
  ),
  'men-shirt' => 
  array (
    'slug' => 'men-shirt',
    'title' => 'Men - Shirt',
    'description' => 'Modern wardrobe essentials designed for effortless everyday dressing.',
    'image' => 'Rectangle_150865_2.png',
    'banner' => 'Rectangle_151016.png',
  ),
  'men-sweaters' => 
  array (
    'slug' => 'men-sweaters',
    'title' => 'Men - Sweaters',
    'description' => 'Modern wardrobe essentials designed for effortless everyday dressing.',
    'image' => 'bg_3.png',
    'banner' => 'Rectangle_150897_2.png',
  ),
  'men-t-shirt' => 
  array (
    'slug' => 'men-t-shirt',
    'title' => 'Men - T-shirt',
    'description' => 'Modern wardrobe essentials designed for effortless everyday dressing.',
    'image' => 'bg_2_ecd6557c-0670-478c-9e32-c96f7d31e928.png',
    'banner' => 'Rectangle_151016.png',
  ),
  'occasion-wear' => 
  array (
    'slug' => 'occasion-wear',
    'title' => 'Occasion Wear',
    'description' => 'Modern wardrobe essentials designed for effortless everyday dressing.',
    'image' => 'Rectangle_150908.png',
    'banner' => 'Rectangle_150908.png',
  ),
  'sale' => 
  array (
    'slug' => 'sale',
    'title' => 'Sale',
    'description' => 'Modern wardrobe essentials designed for effortless everyday dressing.',
    'image' => 'Rectangle_151041.png',
    'banner' => 'Rectangle_151016.png',
  ),
  'shirt-man' => 
  array (
    'slug' => 'shirt-man',
    'title' => 'Shirt - Men',
    'description' => 'Modern wardrobe essentials designed for effortless everyday dressing.',
    'image' => 'Rectangle_150865_2.png',
    'banner' => 'Rectangle_151016.png',
  ),
  'shirt' => 
  array (
    'slug' => 'shirt',
    'title' => 'Shirts',
    'description' => 'Modern wardrobe essentials designed for effortless everyday dressing.',
    'image' => 'Rectangle_150865_4.png',
    'banner' => 'Rectangle_151016.png',
  ),
  'spring-summer' => 
  array (
    'slug' => 'spring-summer',
    'title' => 'Spring / Summer',
    'description' => 'Modern wardrobe essentials designed for effortless everyday dressing.',
    'image' => 'Rectangle_150906.png',
    'banner' => 'Rectangle_150906.png',
  ),
  'sweaters' => 
  array (
    'slug' => 'sweaters',
    'title' => 'Sweaters',
    'description' => 'Modern wardrobe essentials designed for effortless everyday dressing.',
    'image' => 'Rectangle_150865_8.png',
    'banner' => 'Rectangle_150897_2.png',
  ),
  't-shirts' => 
  array (
    'slug' => 't-shirts',
    'title' => 'T-Shirts',
    'description' => 'Modern wardrobe essentials designed for effortless everyday dressing.',
    'image' => 'Rectangle_150865_7.png',
    'banner' => 'Rectangle_151016.png',
  ),
  'trousers' => 
  array (
    'slug' => 'trousers',
    'title' => 'Trousers',
    'description' => 'Modern wardrobe essentials designed for effortless everyday dressing.',
    'image' => 'MinimalBeigeWide-LegTrousers.png',
    'banner' => 'Rectangle_151016.png',
  ),
  'under-249' => 
  array (
    'slug' => 'under-249',
    'title' => 'UNDER $299',
    'description' => 'Modern wardrobe essentials designed for effortless everyday dressing.',
    'image' => 'Rectangle_151041.png',
    'banner' => 'Rectangle_151016.png',
  ),
  'under-299' => 
  array (
    'slug' => 'under-299',
    'title' => 'UNDER $399',
    'description' => 'Modern wardrobe essentials designed for effortless everyday dressing.',
    'image' => 'Rectangle_151119.png',
    'banner' => 'Rectangle_151016.png',
  ),
  'under-499' => 
  array (
    'slug' => 'under-499',
    'title' => 'UNDER $599',
    'description' => 'Modern wardrobe essentials designed for effortless everyday dressing.',
    'image' => 'Rectangle_151090_1.png',
    'banner' => 'Rectangle_151016.png',
  ),
  'winter-edit' => 
  array (
    'slug' => 'winter-edit',
    'title' => 'Winter Edit',
    'description' => 'Modern wardrobe essentials designed for effortless everyday dressing.',
    'image' => 'Rectangle_150904_1.png',
    'banner' => 'Rectangle_150904_1.png',
  ),
  'women' => 
  array (
    'slug' => 'women',
    'title' => 'Women',
    'description' => 'Modern wardrobe essentials designed for effortless everyday dressing.',
    'image' => 'bg_2.png',
    'banner' => 'Rectangle_151016.png',
  ),
  'women-coats' => 
  array (
    'slug' => 'women-coats',
    'title' => 'Women - Coats',
    'description' => 'Modern wardrobe essentials designed for effortless everyday dressing.',
    'image' => 'bg_4.png',
    'banner' => 'Rectangle_150897_1.png',
  ),
  'women-jackets' => 
  array (
    'slug' => 'women-jackets',
    'title' => 'Women - Jackets',
    'description' => 'Modern wardrobe essentials designed for effortless everyday dressing.',
    'image' => 'Rectangle_150865_1_3513ad31-2334-4e7b-9836-ece7bddb3401.png',
    'banner' => 'Rectangle_151016.png',
  ),
  'women-jeans' => 
  array (
    'slug' => 'women-jeans',
    'title' => 'Women - Jeans',
    'description' => 'Modern wardrobe essentials designed for effortless everyday dressing.',
    'image' => 'Rectangle_150865_11.png',
    'banner' => 'Rectangle_151016.png',
  ),
  'shirt-women' => 
  array (
    'slug' => 'shirt-women',
    'title' => 'Women - Shirt',
    'description' => 'Modern wardrobe essentials designed for effortless everyday dressing.',
    'image' => 'bg_2.png',
    'banner' => 'Rectangle_151016.png',
  ),
  'women-sweaters' => 
  array (
    'slug' => 'women-sweaters',
    'title' => 'Women - Sweaters',
    'description' => 'Modern wardrobe essentials designed for effortless everyday dressing.',
    'image' => 'Rectangle_150865_5e33ebdd-0dca-47e3-9c43-b9df0da3099c.png',
    'banner' => 'Rectangle_150897_2.png',
  ),
  'women-t-shirts' => 
  array (
    'slug' => 'women-t-shirts',
    'title' => 'Women - T-Shirts',
    'description' => 'Modern wardrobe essentials designed for effortless everyday dressing.',
    'image' => 'bg.png',
    'banner' => 'Rectangle_151016.png',
  ),
);

        return app(\App\Services\ThemeCatalogOverlay::class)->collections('minimal', $collections);
    }

    public static function getCollectionProducts(string $slug): array
    {
        $all = self::products();
        if ($slug === 'all' || $slug === 'bestsellers') {
            return $all;
        }
        return array_filter($all, fn ($p) => in_array($slug, $p['collections'], true));
    }

    public static function homeTabs(): array
    {
        return array (
  'style_edit' => 
  array (
    'BESTSELLERS' => 
    array (
      0 => 'breton-stripe-knit-sweater',
      1 => 'ribbed-essential-pullover',
      2 => 'relaxed-utility-overshirt',
      3 => 'shearling-aviator-jacket',
      4 => 'camel-wool-overcoat',
      5 => 'sage-green-ribbed-knit-cardigan',
    ),
    'JUST IN' => 
    array (
      0 => 'brooklyn-varsity-stripe-graphic-t-shirt',
      1 => 'black-merino-turtleneck-sweater',
      2 => 'white-linen-button-up-shirt',
      3 => 'grey-boucle-wool-blend-coat',
      4 => 'half-zip-stripe-knit-sweater',
    ),
    'SALE' => 
    array (
      0 => 'grey-boucle-wool-blend-coat',
      1 => 'black-merino-turtleneck-sweater',
      2 => 'olive-puffer-jacket',
      3 => 'classic-stripe-cardigan',
      4 => 'beige-plaid-double-breasted-overcoat',
      5 => 'sand-oversized-blazer',
    ),
  ),
  'price_edit' => 
  array (
    'UNDER $299' => 
    array (
      0 => 'oversized-blue-linen-shirt',
      1 => 'brooklyn-varsity-stripe-graphic-t-shirt',
      2 => 'mint-crew-neck-cotton-t-shirt',
      3 => 'black-oversized-cotton-t-shirt',
      4 => 'white-oversized-cotton-t-shirt',
      5 => 'wide-leg-pleated-denim-jeans',
    ),
    'UNDER $399' => 
    array (
      0 => 'black-merino-turtleneck-sweater',
      1 => 'wide-leg-pleated-denim-jeans',
      2 => 'white-linen-button-up-shirt',
      3 => 'chocolate-brown-high-waist-wide-leg-trousers',
      4 => 'taupe-oversized-linen-shirt',
      5 => 'sage-green-ribbed-knit-cardigan',
      6 => 'camel-wool-overcoat',
      7 => 'half-zip-stripe-knit-sweater',
    ),
    'UNDER $599' => 
    array (
      0 => 'charcoal-grey-straight-leg-jeans',
      1 => 'sand-high-waist-wide-leg-trousers',
      2 => 'oatmeal-long-line-wool-blend-coat',
      3 => 'dark-chocolate-long-line-wool-coat',
      4 => 'abstract-colour-block-knit-cardigan',
      5 => 'powder-blue-belted-wrap-coat',
      6 => 'grey-boucle-wool-blend-coat',
    ),
  ),
);
    }

    public static function articles(): array
    {
        return array (
  'elevate-your-style-with-timeless-fashion-essentials' => 
  array (
    'slug' => 'elevate-your-style-with-timeless-fashion-essentials',
    'title' => 'Elevate Your Style With Timeless Fashion Essentials',
    'home_title' => 'ELEVATE YOUR LIFESTYLE WITH PREMIUM SMART TECH LIFE',
    'date_short' => 'OCT 5, 2026',
    'date_full' => '01 Oct 2026',
    'day' => '01',
    'month_year' => 'Oct 2026',
    'image' => 'image_29_6.png',
    'excerpt' => 'In A World Of Fast Fashion And Fleeting Trends, There\'s Something Quietly Powerful About Building A Wardrobe Rooted In Timeless Essentials. These Are The Pieces That Never Go Out Of Style — The Ones You Reach For Again And Again, Season After Season, Because They Simply Work.',
    'tags' => 
    array (
      0 => 'fashion',
      1 => 'outfit ideas',
      2 => 'style tips',
      3 => 'timeless fashion',
      4 => 'wardrobe essentials',
    ),
    'author' => 'Minimal Editorial',
    'body_html' => '<h2>The Power of a Timeless Wardrobe</h2>
<p>In a world of fast fashion and fleeting trends, there\'s something quietly powerful about building a wardrobe rooted in timeless essentials. These are the pieces that never go out of style  the ones you reach for again and again, season after season, because they simply <em>work</em>.</p>
<p>Whether you\'re dressing for a busy workday, a weekend brunch, or an evening out, the right fashion fundamentals make getting dressed effortless, intentional, and always on point.</p>
<h2>1. The Classic White Tee</h2>
<p>No wardrobe is complete without a crisp, well-fitted white t-shirt. Layer it under a blazer for a polished look, tuck it into high-waisted trousers, or wear it solo with your favorite denim. The white tee is the ultimate blank canvas — endlessly versatile and eternally stylish.</p>
<h2>2. The Tailored Blazer</h2>
<p>A structured blazer instantly elevates any outfit. Throw it over a casual dress, pair it with straight-leg jeans, or layer it atop a turtleneck for a sophisticated, put-together look. Choose a neutral tone  black, camel, or navy — and you\'ll reach for it constantly.</p>
<h2>3. The Perfect Denim</h2>
<p>Great denim is a lifelong investment. Find a cut that flatters your silhouette  whether that\'s straight-leg, wide-leg, or a slim fit — and stick with it. A dark wash keeps things versatile and easily transitions from day to evening with a simple shoe swap.</p>
<h2>4. The Soft Knit Sweater</h2>
<p>A quality knit sweater offers the perfect balance of comfort and style. In a muted, earthy tone like sage, taupe, or blush, it pairs beautifully with everything from trousers to midi skirts. Look for fine-knit fabrics that drape well and feel luxurious against the skin.</p>
<h2>5. The Little Black Dress</h2>
<p>Timeless by definition. The LBD has earned its legendary status because it truly does it all. Dressed up with heels and a statement earring, or dressed down with sneakers and a denim jacket  it adapts to any occasion and makes you feel effortlessly chic every single time.</p>
<h2>6. Quality Footwear</h2>
<p>Shoes can make or break an outfit. Invest in a few key styles: a clean white sneaker, a classic leather loafer, and a versatile heel or ankle boot. These three cover nearly every occasion and pair seamlessly with the rest of your wardrobe essentials.</p>
<h2>Build With Intention</h2>
<p>The secret to a timeless wardrobe isn\'t owning more  it\'s owning <strong>better</strong>. Curate pieces that reflect your personal style, prioritize quality over quantity, and choose items that can be worn multiple ways. When every piece in your closet earns its place, getting dressed becomes a joy rather than a chore.</p>
<p>Ready to start building yours? Explore our curated collection of fashion essentials and discover the pieces that will anchor your wardrobe for years to come.</p>',
  ),
  'modern-tailoring-how-to-make-bold-color-feel-effortless' => 
  array (
    'slug' => 'modern-tailoring-how-to-make-bold-color-feel-effortless',
    'title' => 'Modern Tailoring: How to Make Bold Color Feel Effortless',
    'home_title' => 'MODERN TAILORING: HOW TO MAKE BOLD COLOR FEEL EFFORTLESS',
    'date_short' => 'SEPT 8, 2026',
    'date_full' => '08 Sep 2026',
    'day' => '08',
    'month_year' => 'Sep 2026',
    'image' => 'Cinematic_Countryside_Tailoring_Duo.png',
    'excerpt' => 'Bold color and sharp tailoring might seem like an unlikely pair, but when done right, it\'s one of the most powerful combinations in fashion. The secret? Letting structure do the heavy lifting.',
    'tags' => 
    array (
      0 => 'bold color',
      1 => 'modern tailoring',
      2 => 'editorial',
      3 => 'menswear',
      4 => 'styling',
    ),
    'author' => 'Minimal Editorial',
    'body_html' => '<h2>Color Without the Chaos</h2>
<p>Bold color and sharp tailoring might seem like an unlikely pair but when done right, it\'s one of the most powerful combinations in fashion. The secret? Letting structure do the heavy lifting. When a garment is beautifully cut and precisely tailored, even the most vivid hue feels controlled, intentional, and effortlessly chic.</p>
<p>This is modern tailoring at its best: confident, colorful, and completely in command.</p>
<h2>Why Tailoring Makes Color Work</h2>
<p>Unstructured pieces in bold colors can easily feel overwhelming. But a <strong>well-tailored silhouette</strong> acts as a frame  it gives the color boundaries, shape, and purpose. A cobalt blue blazer with clean lapels reads as sophisticated, not loud. A structured scarlet trouser suit commands attention without trying too hard.</p>
<p>Tailoring transforms color from a risk into a statement.</p>
<h2>The Art of Choosing Your Color</h2>
<p>Not all bold colors are created equal. Here\'s how to find the ones that work for you:</p>
<ul>
<li>
<strong>Consider your skin tone.</strong> Warm tones (golden, olive, deep brown) glow in earthy bolds terracotta, mustard, forest green. Cool tones (pink, blue, ebony) shine in jewel hues sapphire, emerald, burgundy.</li>
<li>
<strong>Start with one bold piece.</strong> If you\'re new to color, anchor your outfit with one statement item and build neutrals around it.</li>
<li>
<strong>Trust the tonal approach.</strong> Wearing different shades of the same bold color say, pale blush with deep rose creates a sophisticated, modern look that\'s easier to pull off than a full clash.</li>
</ul>
<h2>Key Pieces to Try</h2>
<h3>The Bold Blazer</h3>
<p>A tailored blazer in a rich, saturated color is the easiest entry point into bold dressing. Wear it over a white shirt and straight-leg trousers for a look that\'s polished and powerful. Try deep teal, rich burgundy, or a striking cobalt for maximum impact with minimal effort.</p>
<h3>The Color-Block Co-ord</h3>
<p>Matching sets in bold tones are having a major moment and for good reason. A co-ordinated blazer and trouser in the same statement color creates a sleek, elongated silhouette that looks deliberately considered. The monochrome effect makes even the boldest color feel refined.</p>
<h3>The Statement Trouser</h3>
<p>If you\'re not ready to commit to a full color look, start below the waist. A pair of wide-leg trousers in a bold hue  emerald, terracotta, electric blue  grounds the outfit from the bottom up. Keep the top neutral and let the trousers lead.</p>
<h3>The Structured Dress</h3>
<p>A well-cut dress in a bold color is perhaps the most elegant way to wear color. One piece, zero effort, maximum impact. Look for clean necklines, defined waists, and quality fabric that holds its shape. The structure does all the work — you just have to show up.</p>
<h2>Styling Tips for Wearing Bold Color with Confidence</h2>
<ul>
<li>
<strong>Keep accessories understated.</strong> When the color is the statement, let it breathe. Opt for minimal jewelry and clean-lined bags in neutral or metallic tones.</li>
<li>
<strong>Use neutrals as anchors.</strong> White, cream, black, and camel are your best friends when styling bold pieces — they balance without competing.</li>
<li>
<strong>Embrace contrast.</strong> Bold color against a crisp white shirt or a sharp black trouser creates a visual tension that reads as stylish and intentional.</li>
<li>
<strong>Fit first, always.</strong> No matter how striking the color, a poorly fitting garment will undermine the whole look. Tailoring is non-negotiable.</li>
</ul>
<h2>The Confidence Factor</h2>
<p>Here\'s the thing about wearing bold color: it asks something of you. It asks you to be seen. And that takes a certain kind of confidence the quiet kind that doesn\'t need to explain itself.</p>
<p>But confidence, like style, is a practice. The more you wear color, the more natural it feels. Start with one piece. See how it makes you feel. Then build from there.</p>
<p><em>Bold doesn\'t mean loud. It means deliberate. And deliberate, in fashion, is always in style.</em></p>
<p>Ready to add some color to your tailored wardrobe? Explore our latest collection of structured, beautifully cut pieces designed to make every shade feel effortless.</p>',
  ),
  'the-new-power-dressing-clean-lines-soft-neutrals-strong-style' => 
  array (
    'slug' => 'the-new-power-dressing-clean-lines-soft-neutrals-strong-style',
    'title' => 'The New Power Dressing: Clean Lines, Soft Neutrals, Strong Style',
    'home_title' => 'THE NEW POWER DRESSING: CLEAN LINES, SOFT NEUTRALS, STRONG STYLE',
    'date_short' => 'AUG 16, 2026',
    'date_full' => '16 Aug 2026',
    'day' => '16',
    'month_year' => 'Aug 2026',
    'image' => 'Triple_Power_Suits_in_Glass_Architecture_0d01eed0-ea20-4b69-aed1-94d8ac853d6c.png',
    'excerpt' => 'Power Dressing Has Always Been About Making A Statement, But The Rules Have Changed. Today\'s Power Dressing Is Quieter, More Intentional, And Infinitely More Wearable.',
    'tags' => 
    array (
      0 => 'power dressing',
      1 => 'neutrals',
      2 => 'tailoring',
      3 => 'minimalist wardrobe',
    ),
    'author' => 'Minimal Editorial',
    'body_html' => '<h2>Redefining Power Dressing for the Modern Era</h2>
<p>Power dressing has always been about making a statement but the rules have changed. Gone are the days of rigid shoulder pads and boardroom armor. Today\'s power dressing is quieter, more intentional, and infinitely more wearable. It\'s built on <strong>clean lines, soft neutrals, and a confidence that speaks for itself</strong>.</p>
<p>This is the new uniform of the modern woman: polished without being stiff, effortless without being careless, and always, unmistakably strong.</p>
<h2>The Philosophy: Less Is More</h2>
<p>The foundation of the new power dressing is restraint. Clean silhouettes. Minimal detail. Purposeful cuts. Every piece earns its place in the outfit nothing is accidental, nothing is excess. When you strip away the noise, what remains is pure, quiet authority.</p>
<p>Think wide-leg trousers in oatmeal, a perfectly draped blazer in camel, a sleek turtleneck in ivory. These are clothes that command a room without demanding attention.</p>
<h2>The Neutral Palette That Does the Talking</h2>
<p>Soft neutrals are the cornerstone of this aesthetic. Shades like <strong>sage, taupe, dusty rose, ecru, and warm white</strong> create a visual calm that reads as effortless confidence. They\'re easy to mix, easy to layer, and they never compete with your presence they amplify it.</p>
<p>Choose tones that complement your skin and build a cohesive palette across your wardrobe. The result? Every outfit feels considered, even when you threw it together in minutes.</p>
<h2>Key Pieces to Build Your Power Wardrobe</h2>
<h3>The Structured Blazer</h3>
<p>The blazer remains the cornerstone of power dressing but in its modern form, it\'s relaxed through the shoulders, slightly oversized, and worn with ease. Pair it with matching trousers for a monochromatic moment, or throw it over a slip dress for an unexpected combination that still reads polished.</p>
<h3>The Fluid Trouser</h3>
<p>Wide-leg and straight-cut trousers in neutral tones are your best investment. They elongate the silhouette, move beautifully, and project an air of calm authority. Tuck in a fine-knit top or let a shirt flow loose either way, it works.</p>
<h3>The Soft Knit</h3>
<p>A quality knit sweater in a muted tone bridges the gap between comfort and professionalism. Wear it tucked into tailored trousers or layered under a long coat. The softness of the fabric contrasts beautifully with the sharpness of the overall look and that tension is exactly where style lives.</p>
<h3>The Minimalist Dress</h3>
<p>A well-cut dress in a clean silhouette is one of the most powerful things you can wear. No pattern, no fuss  just form, fabric, and intention. Add a structured bag and understated footwear, and you have a complete, compelling look with minimal effort.</p>
<h2>Styling Principles to Live By</h2>
<ul>
<li>
<strong>Monochrome is your friend.</strong> Dressing head-to-toe in one neutral tone creates an unbroken line that\'s visually striking and effortlessly chic.</li>
<li>
<strong>Let fit do the work.</strong> A perfectly tailored piece in a simple fabric always outperforms an ill-fitting designer item.</li>
<li>
<strong>Invest in texture.</strong> When your palette is neutral, texture becomes your detail think bouclé, fine knit, crisp cotton, and fluid crepe.</li>
<li>
<strong>Accessories with intention.</strong> Choose one statement piece a sculptural ring, a structured bag, a bold earring — and let it anchor the look.</li>
</ul>
<h2>Confidence Is the Final Layer</h2>
<p>Here\'s the truth about power dressing: the clothes are only half the equation. The other half is how you carry them. Stand tall, move deliberately, and wear your choices with conviction. That\'s what turns an outfit into a statement.</p>
<p>The new power dressing isn\'t about projecting an image. It\'s about expressing exactly who you are with clarity, with calm, and with undeniable style.</p>
<p><em>Ready to build your power wardrobe? Explore our collection of clean, considered essentials designed for women who mean business in every sense of the word.</em></p>',
  ),
);
    }

    public static function policies(): array
    {
        return array (
  'privacy-policy' => 
  array (
    'slug' => 'privacy-policy',
    'title' => 'Privacy Policy',
    'body_html' => '<div class="shopify-policy__body">
    <div class="rte">
        <div>
<p>Last updated: October 1, 2026</p>
<p>voltix-clothing-demo operates this store and website, including all related information, content, features, tools, products and services, in order to provide you, the customer, with a curated shopping experience (the "Services"). voltix-clothing-demo is powered by Shopify, which enables us to provide the Services to you. This Privacy Policy describes how we collect, use, and disclose your personal information when you visit, use, or make a purchase or other transaction using the Services or otherwise communicate with us. If there is a conflict between our Terms of Service and this Privacy Policy, this Privacy Policy controls with respect to the collection, processing, and disclosure of your personal information.</p>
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
<li>With business and marketing partners to provide marketing services and advertise to you. For example, we use Shopify to support personalized advertising with third-party services based on your online activity with different merchants and websites. Our business and marketing partners will use your information in accordance with their own privacy notices. Depending on where you reside, you may have a right to direct us not to share information about you to show you targeted advertisements and marketing based on your online activity with different merchants and websites. You can exercise your rights to opt-out of those uses <a href="https://voltix-clothing-demo-04vxsnjr.myshopify.com/pages/data-sharing-opt-out"> here</a> .</li>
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
<strong>Right to Opt out of Sale or Sharing for Targeted Advertising.</strong> Depending on where you reside, you may have a right to opt out of the "sale" or "share" of your personal information or to opt out of the processing of your personal information for purposes considered to be "targeted advertising", as defined in applicable privacy laws. You can exercise your rights to opt-out of those uses <a href="https://voltix-clothing-demo-04vxsnjr.myshopify.com/pages/data-sharing-opt-out">here</a>. Please note that if you visit our website with the Global Privacy Control opt-out preference signal enabled, depending on where you are, we will automatically treat this as a request to opt-out for the device and browser that you use to visit the website. If we are able to associate the device sending the signal to a Shopify account, we will apply the opt out request to the account as well. To learn more about Global Privacy Control, you can visit https://globalprivacycontrol.org/. Other than the Global Privacy Control, we do not recognize other "Do Not Track" signals that may be sent from your web browser or device.</li>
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
<p>Should you have any questions about our privacy practices or this Privacy Policy, or if you would like to exercise any of the rights available to you, please call or email us at xyz@vowelweb.com. For the purpose of applicable data protection laws, we are the data controller of your personal information.</p>
</div>
    </div>
  </div>',
  ),
  'shipping-policy' => 
  array (
    'slug' => 'shipping-policy',
    'title' => 'Shipping Policy',
    'body_html' => '<div class="shopify-policy__body">
    <div class="rte">
        <p class="isSelectedEnd"><span>We want your order to reach you quickly, safely, and in perfect condition. Below you’ll find everything you need to know about our shipping process.</span></p>
<h3><span>Order Processing</span></h3>
<p class="isSelectedEnd"><span>Orders are typically processed within </span><strong><span>1–2 business days</span></strong><span> after your purchase is confirmed. Orders placed on weekends or holidays will be processed on the next business day.</span></p>
<p class="isSelectedEnd"><span>Once your order has shipped, you’ll receive a confirmation email with tracking information so you can follow your package.</span></p>
<h3><span>Shipping Times</span></h3>
<p class="isSelectedEnd"><span>Standard delivery typically takes </span><strong><span>3–7 business days</span></strong><span> after your order has been processed. Delivery times may vary depending on your location, carrier delays, weather, or other circumstances outside our control.</span></p>
<h3><span>Shipping Costs</span></h3>
<p class="isSelectedEnd"><span>Shipping costs are calculated at checkout based on your delivery location and selected shipping method. Any applicable shipping charges will be clearly displayed before you complete your purchase.</span></p>
<h3><span>Tracking Your Order</span></h3>
<p class="isSelectedEnd"><span>Once your order is dispatched, we’ll send you a tracking number by email. Please allow up to 24–48 hours for tracking information to become active.</span></p>
<h3><span>Delayed or Missing Orders</span></h3>
<p class="isSelectedEnd"><span>If your package is taking longer than expected, please check your tracking information first. If there has been no update for several business days, contact our support team and we’ll be happy to help.</span></p>
<h3><span>Incorrect Shipping Information</span></h3>
<p class="isSelectedEnd"><span>Please make sure your delivery address is correct before placing your order. If you notice an error, contact us as soon as possible. We’ll do our best to update the address before your order ships.</span></p>
<h3><span>Damaged Packages</span></h3>
<p class="isSelectedEnd"><span>If your order arrives damaged, please contact us promptly with your order details and photos of the damaged package or product. Our team will review the issue and help arrange a suitable solution.</span></p>
<h3><span>International Shipping</span></h3>
<p class="isSelectedEnd"><span>International shipping availability may vary by destination. Customers may be responsible for any customs duties, taxes, or additional fees charged by their local authorities.</span></p>
<h3><span>Need Help?</span></h3>
<p><span>Have a question about your shipment? Our customer support team is here to help. Simply get in touch with your order number and we’ll assist you as quickly as possible.</span></p>
    </div>
  </div>',
  ),
  'refund-policy' => 
  array (
    'slug' => 'refund-policy',
    'title' => 'Refund Policy',
    'body_html' => '<div class="shopify-policy__body">
    <div class="rte">
        <p>We have a 30-day return policy, which means you have 30 days after receiving your item to request a return. <br><br>To be eligible for a return, your item must be in the same condition that you received it, unworn or unused, with tags, and in its original packaging. You’ll also need the receipt or proof of purchase. <br><br>To start a return, you can contact us at <a href="mailto:mohammad.taher@vowelweb.com">xyz@vowelweb.com</a>. Please note that returns will need to be sent to the following address: [INSERT RETURN ADDRESS] <br><br>If your return is accepted, we’ll send you a return shipping label, as well as instructions on how and where to send your package. Items sent back to us without first requesting a return will not be accepted. <br><br>You can always contact us for any return question at <a href="mailto:mohammad.taher@vowelweb.com">xyz@vowelweb.com</a>. <br></p>
<p><br></p>
<p><strong>Damages and issues</strong> <br>Please inspect your order upon reception and contact us immediately if the item is defective, damaged or if you receive the wrong item, so that we can evaluate the issue and make it right.</p>
<p><br></p>
<p><strong>Exceptions / non-returnable items</strong> <br>Certain types of items cannot be returned, like perishable goods (such as food, flowers, or plants), custom products (such as special orders or personalized items), and personal care goods (such as beauty products). We also do not accept returns for hazardous materials, flammable liquids, or gases. Please get in touch if you have questions or concerns about your specific item. <br><br>Unfortunately, we cannot accept returns on sale items or gift cards.</p>
<p><br></p>
<p><strong>Exchanges</strong> <br>The fastest way to ensure you get what you want is to return the item you have, and once the return is accepted, make a separate purchase for the new item.</p>
<p><br></p>
<p><strong>European Union 14 day cooling off period</strong> <br>Notwithstanding the above, if the merchandise is being shipped into the European Union, you have the right to cancel or return your order within 14 days, for any reason and without a justification. As above, your item must be in the same condition that you received it, unworn or unused, with tags, and in its original packaging. You’ll also need the receipt or proof of purchase.</p>
<p><br></p>
<p><strong>Refunds</strong> <br>We will notify you once we’ve received and inspected your return, and let you know if the refund was approved or not. If approved, you’ll be automatically refunded on your original payment method within 10 business days. Please remember it can take some time for your bank or credit card company to process and post the refund too. <br>If more than 15 business days have passed since we’ve approved your return, please contact us at xyz@vowelweb.com.</p>
    </div>
  </div>',
  ),
  'terms-of-service' => 
  array (
    'slug' => 'terms-of-service',
    'title' => 'Terms of Service',
    'body_html' => '<div class="shopify-policy__body">
    <div class="rte">
        <p><strong>OVERVIEW</strong> <br>Welcome to voltix-clothing-demo! The terms "we", "us" and "our" refer to voltix-clothing-demo. voltix-clothing-demo operates this store and website, including all related information, content, features, tools, products and services in order to provide you, the customer, with a curated shopping experience (the "Services"). voltix-clothing-demo is powered by Shopify, which enables us to provide the Services to you. <br>The below terms and conditions, together with any policies referenced herein (these "Terms of Service" or "Terms") describe your rights and responsibilities when you use the Services. <br>Please read these Terms of Service carefully, as they include important information about your legal rights and cover areas such as warranty disclaimers and limitations of liability. <br>By visiting, interacting with or using our Services, you agree to be bound by these Terms of Service and our Privacy Policy [LINK]. If you do not agree to these Terms of Service or Privacy Policy, you should not use or access our Services. <br><br><strong>SECTION 1 - ACCESS AND ACCOUNT</strong> <br>By agreeing to these Terms of Service, you represent that you are at least the age of majority in your state or province of residence, and you have given us your consent to allow any of your minor dependents to use the Services on devices you own, purchase or manage. <br>To use the Services, including accessing or browsing our online stores or purchasing any of the products or services we offer, you may be asked to provide certain information, such as your email address, billing, payment, and shipping information. You represent and warrant that all the information you provide in our stores is correct, current and complete and that you have all rights necessary to provide this information. <br>You are solely responsible for maintaining the security of your account credentials and for all of your account activity. You may not transfer, sell, assign, or license your account to any other person. <br><br><strong>SECTION 2 - OUR PRODUCTS</strong> <br>We have made every effort to provide an accurate representation of our products and services in our online stores. However, please note that colors or product appearance may differ from how they may appear on your screen due to the type of device you use to access the store and your device settings and configuration. <br>We do not warrant that the appearance or quality of any products or services purchased by you will meet your expectations or be the same as depicted or rendered in our online stores. <br>All descriptions of products are subject to change at any time without notice at our sole discretion. We reserve the right to discontinue any product at any time and may limit the quantities of any products that we offer to any person, geographic region or jurisdiction, on a case-by-case basis. <br><br><strong>SECTION 3 - ORDERS</strong> <br>When you place an order, you are making an offer to purchase. voltix-clothing-demo reserves the right to accept or decline your order for any reason at its discretion. Your order is not accepted until voltix-clothing-demo confirms acceptance. We must receive and process your payment before your order is accepted. Please review your order carefully before submitting, as voltix-clothing-demo may be unable to accommodate cancellation requests after an order is accepted. In the event that we do not accept, make a change to, or cancel an order, we will attempt to notify you by contacting the e‑mail, billing address, and/or phone number provided at the time the order was made. <br>Your purchases are subject to return or exchange solely in accordance with our Refund Policy [LINK]. <br>You represent and warrant that your purchases are for your own personal or household use and not for commercial resale or export. <br><br><strong>SECTION 4 - PRICES AND BILLING</strong> <br>Prices, discounts and promotions are subject to change without notice. The price charged for a product or service will be the price in effect at the time the order is placed and will be set out in your order confirmation email. Unless otherwise expressly stated, posted prices do not include taxes, shipping, handling, customs or import charges. <br>Prices posted in our online stores may be different from prices offered in physical stores or in online or other stores operated by third parties. We may offer, from time to time, promotions on the Services that may affect pricing and that are governed by terms and conditions separate from these Terms. If there is a conflict between the terms for a promotion and these Terms, the promotion terms will govern. <br>You agree to provide current, complete and accurate purchase, payment and account information for all purchases made at our stores. You agree to promptly update your account and other information, including your email address, credit card numbers and expiration dates, so that we can complete your transactions and contact you as needed. <br>You represent and warrant that (i) the credit card information you provide is true, correct, and complete, (ii) you are duly authorized to use such credit card for the purchase, (iii) charges incurred by you will be honored by your credit card company, and (iv) you will pay charges incurred by you at the posted prices, including shipping and handling charges and all applicable taxes, if any. <br><br><strong>SECTION 5 - SHIPPING AND DELIVERY</strong> <br>We are not liable for shipping and delivery delays. All delivery times are estimates only and are not guaranteed. We are not responsible for delays caused by shipping carriers, customs processing, or events outside our control. Once we transfer products to the carrier, title and risk of loss passes to you. <br><br><strong>SECTION 6 - INTELLECTUAL PROPERTY</strong> <br>Our Services, including but not limited to all trademarks, brands, text, displays, images, graphics, product reviews, video, and audio, and the design, selection, and arrangement thereof, are owned by voltix-clothing-demo, its affiliates or licensors and are protected by U.S. and foreign patent, copyright and other intellectual property laws. <br>These Terms permit you to use the Services for your personal, non-commercial use only. You must not reproduce, distribute, modify, create derivative works of, publicly display, publicly perform, republish, download, store, or transmit any of the material on the Services without our prior written consent. Except as expressly provided herein, nothing in these Terms grants or shall be construed as granting a license or other rights to you under any patent, trademark, copyright, or other intellectual property of voltix-clothing-demo, Shopify or any third party. Unauthorized use of the Services may be a violation of federal and state intellectual property laws. All rights not expressly granted herein are reserved by voltix-clothing-demo. <br>voltix-clothing-demo\'s names, logos, product and service names, designs, and slogans are trademarks of voltix-clothing-demo or its affiliates or licensors. You must not use such trademarks without the prior written permission of voltix-clothing-demo. Shopify\'s name, logo, product and service names, designs and slogans are trademarks of Shopify. All other names, logos, product and service names, designs, and slogans on the Services are the trademarks of their respective owners. <br><br><strong>SECTION 7 - OPTIONAL TOOLS</strong> <br>You may be provided with access to customer tools offered by third parties as part of the Services, which we neither monitor nor have any control nor input. <br>You acknowledge and agree that we provide access to such tools "as is" and "as available" without any warranties, representations or conditions of any kind and without any endorsement. We shall have no liability whatsoever arising from or relating to your use of optional third-party tools. <br>Any use by you of the optional tools offered through the site is entirely at your own risk and discretion and you should ensure that you are familiar with and approve of the terms on which tools are provided by the relevant third-party provider(s). <br>We may also, in the future, offer new features through the Services (including the release of new tools and resources). Such new features shall also be deemed part of the Services and are subject to these Terms of Service. <br><br><strong>SECTION 8 - THIRD-PARTY LINKS</strong> <br>The Services may contain materials and hyperlinks to websites provided or operated by third parties (including any embedded third party functionality). We are not responsible for examining or evaluating the content or accuracy of any third-party materials or websites you choose to access. If you decide to leave the Services to access these materials or third party sites, you do so at your own risk. <br>We are not liable for any harm or damages related to your access of any third-party websites, or your purchase or use of any products, services, resources, or content on any third-party websites. Please review carefully the third-party\'s policies and practices and make sure you understand them before you engage in any transaction. Complaints, claims, concerns, or questions regarding third-party products and services should be directed to the third-party. <br><br><strong>SECTION 9 - RELATIONSHIP WITH SHOPIFY</strong> <br>[NOTE TO MERCHANT: This section accurately characterizes Shopify\'s relationship with your store and should not be removed or modified.] <br>voltix-clothing-demo is powered by Shopify, which enables us to provide the Services to you. However, any sales and purchases you make in our Store are made directly with voltix-clothing-demo. By using the Services, you acknowledge and agree that Shopify is not responsible for any aspect of any sales between you and voltix-clothing-demo, including any injury, damage, or loss resulting from purchased products and services. You hereby expressly release Shopify and its affiliates from all claims, damages, and liabilities arising from or related to your purchases and transactions with voltix-clothing-demo. <br><br><strong>SECTION 10 - PRIVACY POLICY</strong> <br>All personal information we collect through the Services is subject to our Privacy Policy, which can be viewed here [LINK], and certain personal information may be subject to Shopify\'s Privacy Policy, which can be viewed <a href="https://www.shopify.com/legal/privacy/app-users">here</a>. By using the Services, you acknowledge that you have read these privacy policies. <br>Because the Services are hosted by Shopify, Shopify collects and processes personal information about your access to and use of the Services in order to provide and improve the Services for you. Information you submit to the Services will be transmitted to and shared with Shopify as well as third parties that may be located in other countries than where you reside, in order to provide services to you. Review our privacy policy [LINK] for more details on how we, Shopify, and our partners use your personal information. <br><br><strong>SECTION 11 - FEEDBACK</strong> <br>If you submit, upload, post, email, or otherwise transmit any ideas, suggestions, feedback, reviews, proposals, plans, or other content (collectively, "Feedback"), you grant us a perpetual, worldwide, sublicensable, royalty-free license to use, reproduce, modify, publish, distribute and display such Feedback in any medium for any purpose, including for commercial use. We may, for example, use our rights under this license to operate, provide, evaluate, enhance, improve and promote the Services and to perform our obligations and exercise our rights under the Terms of Service. <br>You also represent and warrant that: (i) you own or have all necessary rights to all Feedback; (ii) you have disclosed any compensation or incentives received in connection with your submission of Feedback; and (iii) your Feedback will comply with these Terms. We are and shall be under no obligation (1) to maintain your Feedback in confidence; (2) to pay compensation for your Feedback; or (3) to respond to your Feedback. <br>We may, but have no obligation to, monitor, edit or remove Feedback that we determine in our sole discretion to be unlawful, offensive, threatening, libelous, defamatory, pornographic, obscene or otherwise objectionable or violates any party\'s intellectual property or these Terms of Service. <br>You agree that your Feedback will not violate any right of any third-party, including copyright, trademark, privacy, personality or other personal or proprietary right. You further agree that your Feedback will not contain libelous or otherwise unlawful, abusive or obscene Feedback, or contain any computer virus or other malware that could in any way affect the operation of the Services or any related website. You may not use a false email address, pretend to be someone other than yourself, or otherwise mislead us or third-parties as to the origin of any Feedback. You are solely responsible for any Feedback you make and its accuracy. We take no responsibility and assume no liability for any Feedback posted by you or any third-party. <br><br><strong>SECTION 12 - ERRORS, INACCURACIES AND OMISSIONS</strong> <br>Occasionally there may be information on or in the Services that contain typographical errors, inaccuracies or omissions that may relate to product descriptions, pricing, promotions, offers, product shipping charges, transit times and availability. We reserve the right to correct any errors, inaccuracies or omissions, and to change or update information or cancel orders if any information is inaccurate at any time without prior notice (including after you have submitted your order). <br><br><strong>SECTION 13 - PROHIBITED USES</strong> <br>You may access and use the Services for lawful purposes only. You may not access or use the Services, directly or indirectly: (a) for any unlawful or malicious purpose; (b) to violate any international, federal, provincial or state regulations, rules, laws, or local ordinances; (c) to infringe upon or violate our intellectual property rights or the intellectual property rights of others; (d) to harass, abuse, insult, harm, defame, slander, disparage, intimidate, or harm any of our employees or any other person; (e) to transmit false or misleading information; (f) to send, knowingly receive, upload, download, use, or re-use any material that does not comply with the these Terms; (g) to transmit, or procure the sending of, any advertising or promotional material, including any "junk mail," "chain letter," "spam," or any other similar solicitation; (h) to impersonate or attempt to impersonate any other person or entity; or (i) to engage in any other conduct that restricts or inhibits anyone\'s use or enjoyment of the Services, or which, as determined by us, may harm voltix-clothing-demo, Shopify or users of the Services, or expose them to liability. <br>In addition, you agree not to: (a) upload or transmit viruses or any other type of malicious code that will or may be used in any way that will affect the functionality or operation of the Services; (b) reproduce, duplicate, copy, extract, sell, resell or exploit any portion of the Services; (c) collect or track the personal information of others; (d) spam, phish, pharm, or pretext the services; (e) use any robot, spider, scraping, data gathering and extraction tools, automatic devices or processes, AI tools (such as agentic AI) or automated or manual means to access the Services; or (f) interfere with, bypass, or circumvent the security or authorization features, robot exclusion headers, or other measures we employ to restrict access to the Services. We reserve the right to suspend, disable, or terminate your account at any time, without notice, if we determine that you have violated any part of these Terms. <br><br><strong>SECTION 14 - AGENTS</strong> <br>14.1 This section ("Agent Terms") applies if you use, allow, enable, or cause the deployment of an Agent to access, use, or interact with any Services. "Agent" means any software or service that takes autonomous or semi-autonomous action on behalf of, or at the instruction of, any person or entity and that can be executed on behalf of or using persons device, without direct supervision. <br>14.2 No Agent may access, use, or interact with Services unless, at all times, it identifies itself and operates in strict accordance with the requirements in section 14.4 below. In addition, no Agent may access, use, or interact with Services if we have requested that the Agent refrain from accessing, using, or interacting with any service. <br>14.3 We may limit, including by technical measures, whether and how any Agent accesses, uses, and interacts with Services. <br>14.4 Agents must: (i) in all HTTP/HTTPS requests, identify that the request is from an Agent and disclose the name of the Agent by including the following in the request\'s user agent string: "Agent/[agent name]"; (ii) not conceal or obfuscate that any access, use, or interactions are from an Agent, such as by (a) mimicking human behavior and interaction patterns, or (b) completing or circumventing CAPTCHAs or measures intended to distinguish computer use from humans, (iii) respond truthfully to any question or prompt seeking to determine if interactions are coming from a human or a computer, (iv) not circumvent or otherwise avoid any measure intended to block, limit, modify, or control whether and how Agents access, use, or interact with the Services. <br><br><strong>SECTION 15 - TERMINATION</strong> <br>We may terminate this agreement or your access to the Services (or any part thereof) in our sole discretion at any time without notice, and you will remain liable for all amounts due up to and including the date of termination. <br>The following sections will continue to apply following any termination: Intellectual Property, Feedback, Termination, Disclaimer of Warranties, Limitation of Liability, Indemnification, Severability, Waiver; Entire Agreement, Assignment, Governing Law, Privacy Policy, and any other provisions that by their nature should survive termination. <br><br><strong>SECTION 16 - DISCLAIMER OF WARRANTIES</strong> <br>The information presented on or through the Services is made available solely for general information purposes. We do not warrant the accuracy, completeness, or usefulness of this information. Any reliance you place on such information is strictly at your own risk. We disclaim all liability and responsibility arising from any reliance placed on such materials by you or any other visitor to the Services, or by anyone who may be informed of any of its contents. <br>EXCEPT AS EXPRESSLY STATED BY voltix-clothing-demo, THE SERVICES AND ALL PRODUCTS OFFERED THROUGH THE SERVICES ARE PROVIDED \'AS IS\' AND \'AS AVAILABLE\' FOR YOUR USE, WITHOUT ANY REPRESENTATION, WARRANTIES OR CONDITIONS OF ANY KIND, EITHER EXPRESS OR IMPLIED, INCLUDING ALL IMPLIED WARRANTIES OR CONDITIONS OF MERCHANTABILITY, MERCHANTABLE QUALITY, FITNESS FOR A PARTICULAR PURPOSE, DURABILITY, TITLE, AND NON-INFRINGEMENT. WE DO NOT GUARANTEE, REPRESENT OR WARRANT THAT YOUR USE OF THE SERVICES WILL BE UNINTERRUPTED, TIMELY, SECURE OR ERROR-FREE. SOME JURISDICTIONS LIMIT OR DO NOT ALLOW THE DISCLAIMER OF IMPLIED OR OTHER WARRANTIES SO THE ABOVE DISCLAIMER MAY NOT APPLY TO YOU. <br><br><strong>SECTION 17 - LIMITATION OF LIABILITY</strong> <br>TO THE FULLEST EXTENT PROVIDED BY LAW, IN NO CASE SHALL voltix-clothing-demo, OUR PARTNERS, DIRECTORS, OFFICERS, EMPLOYEES, AFFILIATES, AGENTS, CONTRACTORS, SERVICE PROVIDERS OR LICENSORS, OR THOSE OF SHOPIFY AND ITS AFFILIATES, BE LIABLE FOR ANY INJURY, LOSS, CLAIM, OR ANY DIRECT, INDIRECT, INCIDENTAL, PUNITIVE, SPECIAL, OR CONSEQUENTIAL DAMAGES OF ANY KIND, INCLUDING, WITHOUT LIMITATION, LOST PROFITS, LOST REVENUE, LOST SAVINGS, LOSS OF DATA, REPLACEMENT COSTS, OR ANY SIMILAR DAMAGES, WHETHER BASED IN CONTRACT, TORT (INCLUDING NEGLIGENCE), STRICT LIABILITY OR OTHERWISE, ARISING FROM YOUR USE OF ANY OF THE SERVICES OR ANY PRODUCTS PROCURED USING THE SERVICES, OR FOR ANY OTHER CLAIM RELATED IN ANY WAY TO YOUR USE OF THE SERVICES OR ANY PRODUCT, INCLUDING, BUT NOT LIMITED TO, ANY ERRORS OR OMISSIONS IN ANY CONTENT, OR ANY LOSS OR DAMAGE OF ANY KIND INCURRED AS A RESULT OF THE USE OF THE SERVICES OR ANY CONTENT (OR PRODUCT) POSTED, TRANSMITTED, OR OTHERWISE MADE AVAILABLE VIA THE SERVICES, EVEN IF ADVISED OF THEIR POSSIBILITY. <br><br><strong>SECTION 18 - INDEMNIFICATION</strong> <br>You agree to indemnify, defend and hold harmless voltix-clothing-demo, Shopify, and our affiliates, partners, officers, directors, employees, agents, contractors, licensors, and service providers from any losses, damages, liabilities or claims, including reasonable attorneys\' fees, payable to any third party due to or arising out of (1) your breach of these Terms of Service or the documents they incorporate by reference, (2) your violation of any law or the rights of a third party, or (3) your access to and use of the Services. <br>We will notify you of any indemnifiable claim, provided that a failure to promptly notify will not relieve you of your obligations unless you are materially prejudiced. We may control the defense and settlement of such claim at your expense, including choice of counsel, but will not settle any claim requiring non-monetary obligations from you without your consent (not to be unreasonably withheld). You will cooperate in the defense of indemnified claims, including by providing relevant documents. <br><br><strong>SECTION 19 - SEVERABILITY</strong> <br>In the event that any provision of these Terms of Service is determined to be unlawful, void or unenforceable, such provision shall nonetheless be enforceable to the fullest extent permitted by applicable law, and the unenforceable portion shall be deemed to be severed from these Terms of Service, such determination shall not affect the validity and enforceability of any other remaining provisions. <br><br><strong>SECTION 20 - WAIVER; ENTIRE AGREEMENT</strong> <br>The failure of us to exercise or enforce any right or provision of these Terms of Service shall not constitute a waiver of such right or provision. <br>These Terms of Service and any policies or operating rules posted by us on this site or in respect to the Service constitutes the entire agreement and understanding between you and us and governs your use of the Service, superseding any prior or contemporaneous agreements, communications and proposals, whether oral or written, between you and us (including, but not limited to, any prior versions of the Terms of Service). <br>Any ambiguities in the interpretation of these Terms of Service shall not be construed against the drafting party. <br><br><strong>SECTION 21 - ASSIGNMENT</strong> <br>You may not delegate, transfer or assign this Agreement or any of your rights or obligations under these Terms without our prior written consent, and any such attempt will be null and void. We may transfer, assign, or delegate these Terms and our rights and obligations without consent or notice to you. <br><br><strong>SECTION 22 - GOVERNING LAW</strong> <br>These Terms of Service and any separate agreements whereby we provide you Services shall be governed by and construed in accordance with the federal and state or territorial courts in the jurisdiction where voltix-clothing-demo is headquartered. You and voltix-clothing-demo consent to venue and personal jurisdiction in such courts. <br><br><strong>SECTION 23 - HEADINGS</strong> <br>The headings used in this agreement are included for convenience only and will not limit or otherwise affect these Terms. <br><br><strong>SECTION 24 - CHANGES TO TERMS OF SERVICE</strong> <br>You can review the most current version of the Terms of Service at any time on this page. <br>We reserve the right, in our sole discretion, to update, change, or replace any part of these Terms of Service by posting updates and changes to our website. It is your responsibility to check our website periodically for changes. We will notify you of any material changes to these Terms in accordance with applicable law, and such changes will be effective on the date specified in the notice. Your continued use of or access to the Services following the posting of any changes to these Terms of Service constitutes acceptance of those changes. <br><br><strong>SECTION 25 - CONTACT INFORMATION</strong> <br>Questions about the Terms of Service should be sent to us at xyz@vowelweb.com. <br>Our contact information is posted below: <br>[INSERT TRADING NAME] <br>xyz@vowelweb.com <br>[INSERT BUSINESS ADDRESS] <br>[INSERT BUSINESS PHONE NUMBER] <br>[INSERT BUSINESS REGISTRATION NUMBER] <br>[INSERT VAT NUMBER]</p>
    </div>
  </div>',
  ),
  'contact-information' => 
  array (
    'slug' => 'contact-information',
    'title' => 'Contact Information',
    'body_html' => '<p><strong>Trade name:</strong> Minimal (Voltix Clothing Studio)</p><p><strong>Phone number:</strong> +1234567890</p><p><strong>Email:</strong> support@vowelweb.com</p><p><strong>Customer Care Hours:</strong> Monday – Friday, 9:00 AM – 6:00 PM EST</p>',
  ),
);
    }
}
