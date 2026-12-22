<?php

use App\Models\Admin;
use App\Models\Order;
use App\Models\Product;
use App\Models\Theme;
use App\Models\User;
use App\Support\HyperCatalog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed();
});

test('the four theme customer accounts are seeded with the requested credentials', function () {
    $accounts = [
        ['veena-new', 'darshanveena@gmail.com', 'veena@123'],
        ['hyper', 'darshanhyper@gmail.com', 'hyper@123'],
        ['minimal', 'darshanminimal@gmail.com', 'minimal@123'],
        ['precious', 'darshanprecious@gmail.com', 'precious@123'],
    ];

    foreach ($accounts as [$theme, $email, $password]) {
        $user = User::withoutGlobalScope('theme')->where('theme_slug', $theme)->where('email', $email)->firstOrFail();
        expect(Hash::check($password, $user->password))->toBeTrue();
    }
});

test('admin product changes are rendered by the matching storefront catalog', function () {
    Theme::where('slug', 'hyper')->update(['catalog_imported_at' => now()]);
    Product::query()->create([
        'theme_slug' => 'hyper',
        'name' => 'Admin Renamed Lounge Chair',
        'slug' => 'admin-chair',
        'regular_price' => 499,
        'summary' => 'Changed from the admin database.',
        'main_image' => 'storage/products/admin-chair.jpg',
        'is_published' => true,
        'show_in_products_page' => true,
        'in_stock' => 8,
    ]);

    $catalog = HyperCatalog::products();
    expect($catalog['admin-chair']['title'])->toBe('Admin Renamed Lounge Chair')
        ->and($catalog['admin-chair']['short_desc'])->toBe('Changed from the admin database.')
        ->and($catalog['admin-chair']['images'][0])->toBe('/storage/products/admin-chair.jpg');
});

test('theme cart is imported into the real checkout cart', function () {
    Theme::where('slug', 'hyper')->update(['catalog_imported_at' => now()]);
    $product = Product::query()->create([
        'theme_slug' => 'hyper',
        'name' => 'Checkout Chair',
        'slug' => 'checkout-chair',
        'regular_price' => 250,
        'is_published' => true,
        'show_in_products_page' => true,
        'in_stock' => 5,
    ]);

    $customer = User::withoutGlobalScope('theme')->where('theme_slug', 'hyper')->firstOrFail();
    $this->actingAs($customer);
    $this->get('/hyper')->assertOk();
    $this->postJson('/hyper/commerce/cart/import', [
        'items' => [['slug' => 'checkout-chair', 'quantity' => 2]],
    ])->assertOk()->assertJson(['ok' => true]);

    $this->assertDatabaseHas('carts', [
        'theme_slug' => 'hyper',
        'product_id' => $product->id,
        'quantity' => 2,
    ]);
    $this->get('/checkout')->assertOk()->assertSee('Checkout Chair');
});

test('admin orders are filtered by selected theme', function () {
    foreach (['hyper', 'minimal'] as $theme) {
        Order::query()->create([
            'theme_slug' => $theme,
            'order_number' => strtoupper($theme).'-ORDER',
            'session_id' => 'session-'.$theme,
            'customer_name' => ucfirst($theme).' Customer',
            'customer_phone' => '9999999999',
            'shipping_address' => ['address' => 'Test'],
            'subtotal' => 100,
            'total_amount' => 100,
            'payment_method' => 'cod',
        ]);
    }

    $admin = Admin::query()->firstOrFail();
    $this->actingAs($admin, 'admin')->withSession(['admin_theme' => 'hyper']);
    $this->get('/admin/orders')
        ->assertOk()
        ->assertSee('HYPER-ORDER')
        ->assertDontSee('MINIMAL-ORDER');
});

test('a customer can register and login inside a theme', function () {
    $this->get('/precious')->assertOk();
    $this->post('/precious/account/register', [
        'first_name' => 'New',
        'last_name' => 'Customer',
        'email' => 'new.precious@example.com',
        'password' => 'secret123',
    ])->assertRedirect('/precious/account');

    $this->assertAuthenticated();
    $this->assertDatabaseHas('users', ['theme_slug' => 'precious', 'email' => 'new.precious@example.com']);
});

test('all imported storefronts render database products', function () {
    $admin = Admin::query()->firstOrFail();
    $this->actingAs($admin, 'admin');

    foreach (['veena-new', 'hyper', 'minimal', 'precious'] as $theme) {
        $this->post('/admin/theme-context', ['theme' => $theme])->assertRedirect();
        $slug = Product::withoutGlobalScope('theme')->where('theme_slug', $theme)->where('is_published', true)->value('slug');
        expect($slug)->not->toBeNull();
        $this->get('/'.$theme)->assertOk();
        $this->get('/'.$theme.'/products/'.$slug)->assertOk();
    }
});
