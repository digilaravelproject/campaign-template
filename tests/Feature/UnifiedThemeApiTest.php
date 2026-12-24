<?php

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('get themes returns all available themes', function () {
    $response = $this->getJson('/api/themes');

    $response->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonCount(4, 'data.themes');

    $slugs = collect($response->json('data.themes'))->pluck('theme_name')->all();
    expect($slugs)->toBe(['veena-new', 'hyper', 'minimal', 'precious']);
});

test('theme_name is mandatory on theme-scoped endpoints', function () {
    $this->postJson('/api/register', [
        'name' => 'Amelia Carter',
        'email' => 'amelia@example.com',
        'password' => 'secret123',
    ])->assertStatus(422)->assertJsonValidationErrors(['theme_name']);

    $this->postJson('/api/login', [
        'theme_name' => 'invalid-theme',
        'email' => 'amelia@example.com',
        'password' => 'secret123',
    ])->assertStatus(422)->assertJsonValidationErrors(['theme_name']);

    $this->getJson('/api/products')
        ->assertStatus(422)
        ->assertJsonValidationErrors(['theme_name']);
});

test('register, login, profile, and update profile are isolated per theme_name', function () {
    $register = $this->postJson('/api/register', [
        'theme_name' => 'minimal',
        'first_name' => 'Amelia',
        'last_name' => 'Carter',
        'email' => 'amelia@example.com',
        'password' => 'secret123',
        'phone' => '9876543210',
    ]);

    $register->assertCreated()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.theme_name', 'minimal')
        ->assertJsonPath('data.token_type', 'Bearer')
        ->assertJsonPath('data.user.name', 'Amelia Carter')
        ->assertJsonPath('data.user.theme_name', 'minimal');

    $token = $register->json('data.access_token');
    expect($token)->not->toBeEmpty();

    // Same email can register independently in a different theme
    $this->postJson('/api/register', [
        'theme_name' => 'hyper',
        'name' => 'Amelia Hyper',
        'email' => 'amelia@example.com',
        'password' => 'secret123',
    ])->assertCreated()->assertJsonPath('data.theme_name', 'hyper');

    // Login in minimal
    $login = $this->postJson('/api/login', [
        'theme_name' => 'minimal',
        'email' => 'amelia@example.com',
        'password' => 'secret123',
    ]);

    $login->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.theme_name', 'minimal');

    $loginToken = $login->json('data.access_token');

    // Get profile in minimal
    $this->withToken($loginToken)
        ->getJson('/api/profile?theme_name=minimal')
        ->assertOk()
        ->assertJsonPath('data.user.email', 'amelia@example.com')
        ->assertJsonPath('data.theme_name', 'minimal');

    // Token from minimal is rejected when requesting hyper
    $this->withToken($loginToken)
        ->getJson('/api/profile?theme_name=hyper')
        ->assertStatus(401);

    // Update profile in minimal
    $this->withToken($loginToken)
        ->putJson('/api/profile', [
            'theme_name' => 'minimal',
            'name' => 'Amelia Updated',
            'phone' => '9999999999',
        ])
        ->assertOk()
        ->assertJsonPath('data.user.name', 'Amelia Updated')
        ->assertJsonPath('data.user.phone', '9999999999');

    expect(User::where('theme_slug', 'minimal')->where('email', 'amelia@example.com')->first()->name)
        ->toBe('Amelia Updated');
});

test('product listing and product details are scoped by theme_name', function () {
    $minimalProduct = Product::create([
        'theme_slug' => 'minimal',
        'name' => 'Minimal Linen Shirt',
        'slug' => 'minimal-linen-shirt',
        'sku' => 'MIN-001',
        'product_type' => 'simple',
        'regular_price' => 1200,
        'sale_price' => 999,
        'track_inventory' => true,
        'in_stock' => 10,
        'is_published' => true,
        'show_in_products_page' => true,
    ]);

    $hyperProduct = Product::create([
        'theme_slug' => 'hyper',
        'name' => 'Hyper Oak Chair',
        'slug' => 'hyper-oak-chair',
        'sku' => 'HYP-001',
        'product_type' => 'simple',
        'regular_price' => 5500,
        'track_inventory' => true,
        'in_stock' => 5,
        'is_published' => true,
        'show_in_products_page' => true,
    ]);

    // Listing for minimal only returns minimal products
    $list = $this->getJson('/api/products?theme_name=minimal');
    $list->assertOk()
        ->assertJsonPath('data.theme_name', 'minimal')
        ->assertJsonCount(1, 'data.products')
        ->assertJsonPath('data.products.0.id', $minimalProduct->id);

    // Detail for minimal product succeeds in minimal
    $this->getJson("/api/products/{$minimalProduct->id}?theme_name=minimal")
        ->assertOk()
        ->assertJsonPath('data.product.id', $minimalProduct->id)
        ->assertJsonPath('data.product.theme_name', 'minimal');

    // Detail for hyper product fails in minimal
    $this->getJson("/api/products/{$hyperProduct->id}?theme_name=minimal")
        ->assertStatus(404);
});
