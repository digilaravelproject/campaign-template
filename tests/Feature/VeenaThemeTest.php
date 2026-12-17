<?php

namespace Tests\Feature;

use Tests\TestCase;

class VeenaThemeTest extends TestCase
{
    public function test_the_veena_theme_storefront_is_available(): void
    {
        $this->get('/veena-theme')
            ->assertOk()
            ->assertSee('Crafted For Modern Confidence')
            ->assertSee('Signature Style Collection')
            ->assertSee('Modern Style Collection')
            ->assertSee('Frequently Asked Questions');
    }

    public function test_the_veena_linked_pages_are_available(): void
    {
        $pages = [
            '/veena-theme/collections' => 'All Collections',
            '/veena-theme/pages/about-us' => 'Crafted With Purpose',
            '/veena-theme/pages/contact' => 'Contact Us',
            '/veena-theme/pages/faqs' => 'Frequently Asked Questions',
            '/veena-theme/pages/feature' => 'Veena Theme Architecture',
            '/veena-theme/collections/mens' => "Men's",
            '/veena-theme/collections/accessories' => 'Modern Classic Bucket Hat',
            '/veena-theme/products/relaxed-fit-pullover-hoodie' => 'Add to bag',
            '/veena-theme/blogs/news' => 'The Style Journal',
            '/veena-theme/blogs/news/the-fashion-pieces-for-womens-wardrobe' => 'Back to Style Journal',
            '/veena-theme/search?q=hoodie' => 'Relaxed Fit Pullover Hoodie',
            '/veena-theme/policies/refund-policy' => 'Refund Policy',
            '/veena-theme/policies/privacy-policy' => 'Privacy Policy',
            '/veena-theme/policies/terms-of-service' => 'Terms of Service',
            '/veena-theme/account/login' => 'Sign In',
            '/veena-theme/account/register' => 'Create Account',
            '/veena-theme/cart' => 'Your Shopping Bag',
            '/veena-theme/checkout' => 'Order Summary',
        ];

        foreach ($pages as $url => $copy) {
            $this->get($url)->assertOk()->assertSee($copy, false);
        }
    }

    public function test_navigation_contains_local_links_and_announcement_bar(): void
    {
        $this->get('/veena-theme')
            ->assertSee('/veena-theme/pages/about-us', false)
            ->assertSee('/veena-theme/pages/contact', false)
            ->assertSee('/veena-theme/collections/mens', false)
            ->assertSee("Use Code 'GET30OFF' to get 30% discount", false);

        $this->get('/veena-theme/pages/about-us')
            ->assertSee("Use Code 'GET30OFF' to get 30% discount", false);
    }

    public function test_product_variants_and_collections_render_correctly(): void
    {
        $this->get('/veena-theme/products/relaxed-fit-pullover-hoodie')
            ->assertOk()
            ->assertSee('hoodie-01.webp', false)
            ->assertSee('hoodie-16.webp', false)
            ->assertSee('data-pdp-swatch="Maroon"', false)
            ->assertSee('Buy it now');

        $this->get('/veena-theme/collections/mens')
            ->assertOk()
            ->assertSee('catalog-sort', false)
            ->assertSee('data-cols="3"', false)
            ->assertSee('6 products');
    }
}
