<?php

use App\Models\Admin;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed();
    $this->admin = Admin::query()->where('email', 'admin@thesecretboutique.in')->firstOrFail();
});

test('admin can select a theme from the global navbar', function () {
    $this->actingAs($this->admin, 'admin');

    $this->get('/admin')
        ->assertOk()
        ->assertSee('admin-theme-selector')
        ->assertSee('Veena New')
        ->assertSee('Hyper')
        ->assertSee('Minimal')
        ->assertSee('Precious');

    $this->post('/admin/theme-context', ['theme' => 'hyper'])
        ->assertRedirect()
        ->assertSessionHas('admin_theme', 'hyper');

    $this->get('/admin/products')->assertOk()->assertSee('value="hyper" selected', false);
});

test('catalog records are isolated by selected admin theme', function () {
    Product::query()->create([
        'theme_slug' => 'veena-new',
        'name' => 'Veena only item',
        'slug' => 'shared-product',
        'regular_price' => 10,
    ]);
    Product::query()->create([
        'theme_slug' => 'hyper',
        'name' => 'Hyper only item',
        'slug' => 'shared-product',
        'regular_price' => 20,
    ]);

    $this->actingAs($this->admin, 'admin')->withSession(['admin_theme' => 'hyper']);

    $this->get('/admin/products')
        ->assertOk()
        ->assertSee('Hyper only item')
        ->assertDontSee('Veena only item');
});

test('selecting a theme imports its catalog only once', function () {
    $this->actingAs($this->admin, 'admin');

    $this->post('/admin/theme-context', ['theme' => 'hyper'])->assertRedirect();
    $firstCount = Product::query()->where('theme_slug', 'hyper')->count();
    expect($firstCount)->toBeGreaterThan(0);

    $this->post('/admin/theme-context', ['theme' => 'hyper'])->assertRedirect();
    expect(Product::query()->where('theme_slug', 'hyper')->count())->toBe($firstCount);
});
