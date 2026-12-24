<?php

use App\Mail\ThemeWelcomeMail;
use App\Models\Admin;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

uses(RefreshDatabase::class);

test('welcome email is sent with theme styling when registering via api or web', function () {
    Mail::fake();

    $this->postJson('/api/register', [
        'theme_name' => 'minimal',
        'name' => 'API User',
        'email' => 'apiuser@example.com',
        'password' => 'secret123',
    ])->assertCreated();

    Mail::assertSent(ThemeWelcomeMail::class, function (ThemeWelcomeMail $mail) {
        return $mail->hasTo('apiuser@example.com')
            && $mail->themeSlug === 'minimal'
            && $mail->palette['accent'] === '#15181a';
    });

    $this->post('/precious/account/register', [
        'first_name' => 'Web',
        'last_name' => 'User',
        'email' => 'webuser@example.com',
        'password' => 'secret123',
    ])->assertRedirect('/precious/account');

    Mail::assertSent(ThemeWelcomeMail::class, function (ThemeWelcomeMail $mail) {
        return $mail->hasTo('webuser@example.com')
            && $mail->themeSlug === 'precious'
            && $mail->palette['accent'] === '#75562c';
    });
});

test('frontend account page displays sidebar and allows profile update across themes', function () {
    Mail::fake();

    $user = User::create([
        'theme_slug' => 'hyper',
        'name' => 'Hyper Customer',
        'email' => 'hyper@example.com',
        'password' => Hash::make('secret123'),
    ]);

    $this->post('/hyper/account/login', [
        'email' => 'hyper@example.com',
        'password' => 'secret123',
    ])->assertRedirect('/hyper/account');

    $this->get('/hyper/account')
        ->assertOk()
        ->assertSee('Dashboard')
        ->assertSee('Orders')
        ->assertSee('My Profile')
        ->assertSee('Hyper Customer');

    $this->post('/hyper/account/profile', [
        'name' => 'Hyper Updated',
        'email' => 'hyper@example.com',
        'phone' => '9876543210',
        'city' => 'Pune',
    ])->assertRedirect('/hyper/account?tab=profile');

    $user->refresh();
    expect($user->name)->toBe('Hyper Updated')
        ->and($user->phone)->toBe('9876543210')
        ->and($user->default_shipping_address['city'] ?? null)->toBe('Pune');
});

test('admin users menu lists, views, updates, and deletes users within selected theme only', function () {
    $admin = Admin::create([
        'name' => 'Super Admin',
        'username' => 'superadmin',
        'email' => 'admin@example.com',
        'password' => Hash::make('secret123'),
        'is_active' => true,
    ]);

    $minimalUser = User::create([
        'theme_slug' => 'minimal',
        'name' => 'Minimal Alice',
        'email' => 'alice@example.com',
        'password' => Hash::make('secret123'),
    ]);

    $hyperUser = User::create([
        'theme_slug' => 'hyper',
        'name' => 'Hyper Bob',
        'email' => 'bob@example.com',
        'password' => Hash::make('secret123'),
    ]);

    // Select 'minimal' theme in admin session
    $this->actingAs($admin, 'admin')
        ->withSession(['admin_theme' => 'minimal'])
        ->get('/admin/users')
        ->assertOk()
        ->assertSee('Minimal Alice')
        ->assertDontSee('Hyper Bob');

    // View user in selected theme
    $this->actingAs($admin, 'admin')
        ->withSession(['admin_theme' => 'minimal'])
        ->get("/admin/users/{$minimalUser->id}")
        ->assertOk()
        ->assertSee('Minimal Alice');

    // Cannot view user from another theme
    $this->actingAs($admin, 'admin')
        ->withSession(['admin_theme' => 'minimal'])
        ->get("/admin/users/{$hyperUser->id}")
        ->assertNotFound();

    // Update user
    $this->actingAs($admin, 'admin')
        ->withSession(['admin_theme' => 'minimal'])
        ->put("/admin/users/{$minimalUser->id}", [
            'name' => 'Minimal Alice Edited',
            'email' => 'alice@example.com',
            'phone' => '9123456789',
        ])
        ->assertRedirect("/admin/users/{$minimalUser->id}");

    expect($minimalUser->fresh()->name)->toBe('Minimal Alice Edited');

    // Delete user
    $this->actingAs($admin, 'admin')
        ->withSession(['admin_theme' => 'minimal'])
        ->delete("/admin/users/{$minimalUser->id}")
        ->assertRedirect('/admin/users');

    expect(User::find($minimalUser->id))->toBeNull()
        ->and(User::withoutGlobalScope('theme')->find($hyperUser->id))->not->toBeNull();
});
