<?php

namespace Tests\Feature;

use Tests\TestCase;

class HyperRoutesTest extends TestCase
{
    public function test_hyper_pages_render_successfully(): void
    {
        $routes = [
            '/hyper',
            '/hyper/collections',
            '/hyper/collections/all',
            '/hyper/collections/sale-items-v2',
            '/hyper/collections/chairs',
            '/hyper/products/arc-chair',
            '/hyper/products/cross-chair-heritage',
            '/hyper/products/turn-chair-vivid',
            '/hyper/products/rio-ottoman',
            '/hyper/products/cross-padding-copy-1',
            '/hyper/cart',
            '/hyper/checkout',
            '/hyper/search?q=chair',
            '/hyper/about',
            '/hyper/contact',
            '/hyper/faqs',
            '/hyper/find-a-store',
            '/hyper/customer-care',
            '/hyper/blog',
            '/hyper/blog/scandinavian-warmth-in-modern-interiors',
            '/hyper/account',
            '/hyper/account/login',
            '/hyper/account/register',
            '/hyper/wishlist',
            '/hyper/policies/terms-of-service',
            '/hyper/policies/privacy-policy',
        ];

        foreach ($routes as $uri) {
            $response = $this->get($uri);
            $response->assertStatus(200);
        }

        $this->get('/hyper/api/search?q=arc')
            ->assertStatus(200)
            ->assertJsonFragment(['slug' => 'arc-chair']);

        $this->get('/hyper/non-existent-page-xyz')
            ->assertStatus(404);
    }

    public function test_existing_routes_remain_intact(): void
    {
        $this->get('/')->assertStatus(200);
        $this->get('/veena-theme')->assertStatus(200);
    }
}
