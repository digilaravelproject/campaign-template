<?php

namespace Tests\Feature;

use Tests\TestCase;

class VeenaRoutesTest extends TestCase
{
    public function test_veena_routes_return_200_and_contain_no_jxl_assets(): void
    {
        $routes = [
            '/veena-theme',
            '/veena-theme/collections',
            '/veena-theme/collections/all',
            '/veena-theme/collections/mens',
            '/veena-theme/collections/womens',
            '/veena-theme/collections/jackets',
            '/veena-theme/collections/bags',
            '/veena-theme/collections/shoes',
            '/veena-theme/products/relaxed-fit-pullover-hoodie',
            '/veena-theme/products/classic-denim-trucker-jacket',
            '/veena-theme/products/smart-leather-lace-shoes',
            '/veena-theme/search',
            '/veena-theme/search?q=hoodie',
            '/veena-theme/blogs/news',
            '/veena-theme/blogs/news/the-fashion-pieces-for-womens-wardrobe',
            '/veena-theme/pages/about-us',
            '/veena-theme/pages/contact',
            '/veena-theme/pages/faqs',
            '/veena-theme/pages/feature',
            '/veena-theme/cart',
            '/veena-theme/checkout',
            '/veena-theme/account/login',
            '/veena-theme/account/register',
            '/veena-theme/policies/refund-policy',
            '/veena-theme/policies/privacy-policy',
            '/veena-theme/policies/terms-of-service',
        ];

        $brokenJxl = [
            '03a9ddd4c426b136.jpg',
            'b8e5a19a9d34ea50.webp',
            '8059c0b8057502db.png',
            '805b1e9c8e3f88d0.png',
            '91d00fb70573001e.png',
            '9c19120e03212b23.png',
            'e9e0e4bd9858af27.png',
        ];

        foreach ($routes as $url) {
            $response = $this->get($url);
            $response->assertStatus(200);
            $content = $response->getContent();
            foreach ($brokenJxl as $badAsset) {
                $this->assertStringNotContainsString($badAsset, $content, "Found broken JXL asset {$badAsset} on {$url}");
            }
        }
    }
}
