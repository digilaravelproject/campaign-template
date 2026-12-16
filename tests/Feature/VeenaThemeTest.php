<?php

namespace Tests\Feature;

use Tests\TestCase;

class VeenaThemeTest extends TestCase
{
    public function test_the_veena_theme_storefront_is_available(): void
    {
        $this->get('/veena-theme')
            ->assertOk()
            ->assertSee('Discover Signature')
            ->assertSee('Signature Style Collection')
            ->assertSee('Frequently Asked Questions');
    }

    public function test_the_veena_linked_pages_are_available(): void
    {
        $pages = [
            '/veena-theme/pages/about-us' => 'Our Story',
            '/veena-theme/pages/contact' => 'Got Questions?',
            '/veena-theme/pages/faqs' => 'How can I track my order?',
            '/veena-theme/pages/feature' => '20+ flexible sections',
            '/veena-theme/collections/mens' => 'Men’s',
            '/veena-theme/products/relaxed-fit-pullover-hoodie' => 'Add To Cart',
            '/veena-theme/blogs/news' => 'Categories',
            '/veena-theme/blogs/news/modern-street-style' => 'Back to all articles',
            '/veena-theme/account/login' => 'Login',
            '/veena-theme/account/register' => 'Create account',
            '/veena-theme/cart' => 'Your cart',
            '/veena-theme/checkout' => 'Delivery',
        ];

        foreach ($pages as $url => $copy) {
            $this->get($url)->assertOk()->assertSee($copy);
        }
    }

    public function test_navigation_contains_real_local_links_and_svg_carets(): void
    {
        $this->get('/veena-theme')
            ->assertSee('/veena-theme/pages/about-us', false)
            ->assertSee('/veena-theme/pages/contact', false)
            ->assertSee('/veena-theme/collections/mens', false)
            ->assertSee('class="menu-caret"', false);
    }

    public function test_product_variants_have_reference_media_and_live_preview_data(): void
    {
        $this->get('/veena-theme/products/relaxed-fit-pullover-hoodie')
            ->assertOk()
            ->assertSee('hoodie-01.webp', false)
            ->assertSee('hoodie-16.webp', false)
            ->assertSee('data-variant-color="Maroon"', false)
            ->assertSee('data-image-index="4"', false)
            ->assertSee('data-stock="25"', false);
    }

    public function test_announcement_only_appears_on_the_home_page(): void
    {
        $this->get('/veena-theme')->assertSee('Flash Sale: Save Big 24 Hours!');
        $this->get('/veena-theme/pages/about-us')->assertDontSee('Flash Sale: Save Big 24 Hours!');
    }

    public function test_commerce_and_store_interactions_are_rendered(): void
    {
        $this->get('/veena-theme/products/classic-crew-neck-t-shirt')
            ->assertOk()
            ->assertSee('data-open="store"', false)
            ->assertSee('data-slug="classic-crew-neck-t-shirt"', false)
            ->assertSee('Buy It Now');

        $this->get('/veena-theme/collections/mens')
            ->assertOk()
            ->assertSee('data-sort-products', false)
            ->assertSee('data-grid-columns="3"', false)
            ->assertSee('Shop collections', false);
    }

    public function test_collections_have_category_specific_catalogs(): void
    {
        $this->get('/veena-theme/collections/mens')
            ->assertOk()
            ->assertSee('Modern layers, sharp tailoring')
            ->assertSee('Relaxed Fit Pullover Hoodie')
            ->assertSee('data-product-count>6', false);

        $this->get('/veena-theme/collections/accessories')
            ->assertOk()
            ->assertSee('finishing touches that make every outfit')
            ->assertSee('Modern Classic Bucket Hat')
            ->assertSee('data-product-count>8', false)
            ->assertSee('8909b425dd8d8477.webp', false);
    }

    public function test_checkout_contains_reference_delivery_payment_and_summary_sections(): void
    {
        $this->get('/veena-theme/checkout')
            ->assertOk()
            ->assertSee('Email or mobile phone number')
            ->assertSee('Shipping method')
            ->assertSee('Testing instruction')
            ->assertSee('Pay now')
            ->assertSee('Estimated taxes')
            ->assertSee('data-checkout-items', false);
    }
}
