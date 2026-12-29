<?php

use App\Mail\PasswordResetOtpMail;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Models\UserApiToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

uses(RefreshDatabase::class);

function apiCustomer(string $theme = 'veena-new'): array
{
    $user = User::create([
        'theme_slug' => $theme,
        'name' => 'API Customer',
        'email' => 'api.customer@example.com',
        'password' => Hash::make('old-password'),
    ]);

    return [$user, UserApiToken::issueForUser($user, $theme, 'test')];
}

test('logout revokes only the authenticated bearer token', function () {
    [$user, $token] = apiCustomer();
    $other = UserApiToken::issueForUser($user, 'veena-new', 'second-device');

    $this->withHeader('X-Theme-Name', 'veena-new');
    $this->postJson('/api/logout')->assertUnauthorized();
    $this->withToken($token)->postJson('/api/logout')->assertOk()->assertExactJson([
        'success' => true,
        'message' => 'Logged out successfully.',
    ]);
    $this->getJson('/api/profile')->assertUnauthorized();
    $this->postJson('/api/logout')->assertUnauthorized();
    $this->withToken($other)->getJson('/api/profile')->assertOk();
});

test('password reset uses a six digit email otp and one-time reset token', function () {
    Mail::fake();
    [$user] = apiCustomer();

    $this->postJson('/api/forgot-password', [
        'theme_name' => 'veena-new',
        'email' => $user->email,
    ])->assertOk()->assertJsonPath('data.expires_in_seconds', 600);

    $otp = null;
    Mail::assertSent(PasswordResetOtpMail::class, function (PasswordResetOtpMail $mail) use (&$otp): bool {
        $otp = $mail->otp;

        return strlen($mail->otp) === 6;
    });

    $verify = $this->postJson('/api/verify-otp', [
        'theme_name' => 'veena-new',
        'email' => $user->email,
        'otp' => $otp,
    ])->assertOk()->assertJsonPath('success', true);

    $this->postJson('/api/reset-password', [
        'theme_name' => 'veena-new',
        'email' => $user->email,
        'reset_token' => $verify->json('data.reset_token'),
        'password' => 'new-password',
        'password_confirmation' => 'new-password',
    ])->assertOk();

    expect(Hash::check('new-password', $user->fresh()->password))->toBeTrue();

    $this->postJson('/api/reset-password', [
        'theme_name' => 'veena-new',
        'email' => $user->email,
        'reset_token' => $verify->json('data.reset_token'),
        'password' => 'another-password',
        'password_confirmation' => 'another-password',
    ])->assertStatus(422);
});

test('catalog endpoints return banners categories filtered products and search results', function () {
    Banner::create([
        'placement' => 'home_hero',
        'title' => 'New season',
        'desktop_image' => 'images/banner.jpg',
        'is_active' => true,
    ]);
    $category = Category::create([
        'theme_slug' => 'veena-new',
        'name' => 'Jackets',
        'slug' => 'jackets',
        'is_active' => true,
    ]);
    $jacket = Product::create([
        'theme_slug' => 'veena-new',
        'name' => 'Classic Denim Jacket',
        'slug' => 'classic-denim-jacket',
        'regular_price' => 2500,
        'sale_price' => 2000,
        'in_stock' => 5,
        'is_published' => true,
        'show_in_products_page' => true,
    ]);
    $category->products()->attach($jacket);
    Product::create([
        'theme_slug' => 'veena-new',
        'name' => 'Bucket Hat',
        'slug' => 'bucket-hat',
        'regular_price' => 900,
        'in_stock' => 2,
        'is_published' => true,
        'show_in_products_page' => true,
    ]);

    $this->getJson('/api/banners?theme_name=veena-new')
        ->assertOk()->assertJsonPath('data.banners.0.title', 'New season');
    $this->getJson('/api/categories?theme_name=veena-new')
        ->assertOk()->assertJsonPath('data.categories.0.id', $category->id);
    $this->getJson("/api/categories/{$category->id}/products?theme_name=veena-new")
        ->assertOk()->assertJsonCount(1, 'data.products')
        ->assertJsonPath('data.products.0.id', $jacket->id);
    $this->getJson('/api/products/search?theme_name=veena-new&q=Denim')
        ->assertOk()->assertJsonCount(1, 'data.products');
    $this->getJson('/api/products?theme_name=veena-new&min_price=1500&availability=in_stock&sort_by=price_desc')
        ->assertOk()->assertJsonCount(1, 'data.products');
});

test('authenticated wishlist cart password and account APIs work together', function () {
    [$user, $token] = apiCustomer();
    $product = Product::create([
        'theme_slug' => 'veena-new',
        'name' => 'Classic Coat',
        'slug' => 'classic-coat',
        'regular_price' => 1700,
        'in_stock' => 10,
        'is_published' => true,
        'show_in_products_page' => true,
    ]);
    $headers = ['Authorization' => "Bearer {$token}"];

    $this->withHeaders($headers)->postJson('/api/wishlist/toggle', [
        'theme_name' => 'veena-new',
        'product_id' => $product->id,
    ])->assertOk()->assertJsonPath('data.is_wishlisted', true);
    $this->withHeaders($headers)->getJson('/api/wishlist?theme_name=veena-new')
        ->assertOk()->assertJsonPath('data.count', 1);
    $this->withHeaders($headers)->deleteJson("/api/wishlist/{$product->id}", ['theme_name' => 'veena-new'])
        ->assertOk();

    $added = $this->withHeaders($headers)->postJson('/api/cart', [
        'theme_name' => 'veena-new',
        'product_id' => $product->id,
        'quantity' => 2,
    ])->assertCreated()->assertJsonPath('data.total_quantity', 2);
    $cartId = $added->json('data.items.0.cart_id');

    $this->withHeaders($headers)->patchJson("/api/cart/{$cartId}", [
        'theme_name' => 'veena-new',
        'quantity' => 3,
    ])->assertOk()->assertJsonPath('data.price_details.total', 5100);
    $this->withHeaders($headers)->deleteJson("/api/cart/{$cartId}", ['theme_name' => 'veena-new'])
        ->assertOk()->assertJsonPath('data.item_count', 0);

    $this->withHeaders($headers)->postJson('/api/change-password', [
        'theme_name' => 'veena-new',
        'current_password' => 'old-password',
        'password' => 'changed-password',
        'password_confirmation' => 'changed-password',
    ])->assertOk();

    $this->withHeaders($headers)->deleteJson('/api/account', [
        'theme_name' => 'veena-new',
        'password' => 'changed-password',
    ])->assertOk();

    expect(User::withoutGlobalScope('theme')->find($user->id))->toBeNull();
});
