<?php

use App\Models\Admin;
use App\Models\ThemeCustomization;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed();
    $this->admin = Admin::query()->where('email', 'admin@thesecretboutique.in')->firstOrFail();
});

test('appearance themes page requires admin auth and shows only the four themes', function () {
    $this->get('/admin/appearance/themes')->assertRedirect('/admin/login');

    $this->actingAs($this->admin, 'admin');

    $response = $this->get('/admin/appearance/themes');
    $response->assertStatus(200)
        ->assertSee('Appearance')
        ->assertSee('Veena New')
        ->assertSee('Hyper')
        ->assertSee('Minimal')
        ->assertSee('Precious')
        ->assertSee('/admin/appearance/themes/veena-new/customize/home')
        ->assertSee('/admin/appearance/themes/hyper/customize/home')
        ->assertSee('/admin/appearance/themes/minimal/customize/home')
        ->assertSee('/admin/appearance/themes/precious/customize/home');
});

test('customizer and document endpoints load cleanly for all four themes', function () {
    $this->actingAs($this->admin, 'admin');

    foreach (['veena-new', 'hyper', 'minimal', 'precious'] as $theme) {
        $this->get("/admin/appearance/themes/{$theme}/customize/home")
            ->assertStatus(200)
            ->assertSee('Publish changes')
            ->assertSee('Live preview');

        $this->get("/admin/appearance/themes/{$theme}/pages/home/document")
            ->assertStatus(200)
            ->assertSee('data-theme-section-id="theme-header"', false)
            ->assertSee('data-theme-section-id="theme-1"', false)
            ->assertSee('data-theme-section-id="theme-footer"', false);
    }

    // Spot check subpages
    $this->get('/admin/appearance/themes/veena-new/pages/about/document')->assertStatus(200);
    $this->get('/admin/appearance/themes/hyper/pages/stores/document')->assertStatus(200);
    $this->get('/admin/appearance/themes/minimal/pages/privacy-policy/document')->assertStatus(200);
    $this->get('/admin/appearance/themes/precious/pages/contact/document')->assertStatus(200);
});

test('publishing theme customizations updates live theme routes without affecting base url', function () {
    $this->actingAs($this->admin, 'admin');

    // Publish customizations for veena-new
    $this->postJson('/admin/appearance/themes/veena-new/customize/home/publish', [
        'global' => [
            'theme-header' => [
                'visible' => true,
                'texts' => ['0' => 'CUSTOM ANNOUNCEMENT BANNER'],
            ],
        ],
        'page_data' => [
            'order' => ['theme-2', 'theme-1', 'theme-custom-999'],
            'sections' => [
                'theme-1' => [
                    'id' => 'theme-1',
                    'kind' => 'builtin',
                    'visible' => true,
                    'texts' => ['0' => 'Customized Veena Hero Heading'],
                    'links' => ['0' => ['label' => 'Shop Custom Edit', 'url' => '/veena-new/collections']],
                    'photos' => ['0' => ['src' => '/uploads/themes/veena-new/custom-hero.jpg']],
                ],
                'theme-2' => [
                    'id' => 'theme-2',
                    'kind' => 'builtin',
                    'visible' => true,
                ],
                'theme-custom-999' => [
                    'id' => 'theme-custom-999',
                    'kind' => 'custom',
                    'type' => 'cta',
                    'name' => 'Special Autumn Drop',
                    'visible' => true,
                    'texts' => ['1' => 'Autumn Capsule Is Live'],
                ],
            ],
        ],
    ])->assertStatus(200)->assertJson(['ok' => true]);

    // Live veena-new home reflects all published changes
    $homeRes = $this->get('/veena-new');
    $homeRes->assertStatus(200)
        ->assertSee('CUSTOM ANNOUNCEMENT BANNER')
        ->assertSee('Customized Veena Hero Heading')
        ->assertSee('Shop Custom Edit')
        ->assertSee('/uploads/themes/veena-new/custom-hero.jpg')
        ->assertSee('Autumn Capsule Is Live');

    // Global header customization also reflects on veena-new subpage
    $this->get('/veena-new/pages/about-us')
        ->assertStatus(200)
        ->assertSee('CUSTOM ANNOUNCEMENT BANNER');

    // Base URL template (/) remains untouched
    $this->get('/')
        ->assertStatus(200)
        ->assertDontSee('CUSTOM ANNOUNCEMENT BANNER')
        ->assertDontSee('Autumn Capsule Is Live');

    // Also verify minimal and precious publish & render cleanly
    $this->postJson('/admin/appearance/themes/minimal/customize/home/publish', [
        'page_data' => [
            'order' => ['theme-1'],
            'sections' => [
                'theme-1' => [
                    'id' => 'theme-1',
                    'kind' => 'builtin',
                    'visible' => true,
                    'texts' => ['0' => 'MINIMAL CUSTOM HERO'],
                ],
            ],
        ],
    ])->assertStatus(200);
    $this->get('/minimal')->assertStatus(200)->assertSee('MINIMAL CUSTOM HERO');

    $this->postJson('/admin/appearance/themes/precious/customize/home/publish', [
        'page_data' => [
            'order' => ['theme-1'],
            'sections' => [
                'theme-1' => [
                    'id' => 'theme-1',
                    'kind' => 'builtin',
                    'visible' => true,
                    'texts' => ['0' => 'Precious Custom Headline'],
                ],
            ],
        ],
    ])->assertStatus(200);
    $this->get('/precious')->assertStatus(200)->assertSee('Precious Custom Headline');
});

test('image upload, draft preview, and page reset work cleanly', function () {
    $this->actingAs($this->admin, 'admin');

    $file = UploadedFile::fake()->image('banner.png', 200, 200);
    $uploadRes = $this->postJson('/admin/appearance/themes/hyper/upload-image', [
        'image' => $file,
    ]);

    $uploadRes->assertStatus(200)->assertJson(['ok' => true]);
    $uploadedUrl = $uploadRes->json('url');
    expect($uploadedUrl)->toContain('/uploads/themes/hyper/');

    $relativePath = parse_url($uploadedUrl, PHP_URL_PATH);
    $diskFile = public_path(ltrim((string) $relativePath, '/'));
    expect(file_exists($diskFile))->toBeTrue();
    @unlink($diskFile);

    // Preview draft (theme-2 is Hyper hero slideshow with headings)
    $draftRes = $this->postJson('/admin/appearance/themes/hyper/customize/home/preview-draft', [
        'global' => [],
        'page_data' => [
            'order' => ['theme-1', 'theme-2'],
            'sections' => [
                'theme-1' => [
                    'id' => 'theme-1',
                    'kind' => 'builtin',
                    'visible' => true,
                    'links' => ['0' => ['label' => 'Clearance Sale', 'url' => '/hyper/collections/sale-items-v2']],
                ],
                'theme-2' => [
                    'id' => 'theme-2',
                    'kind' => 'builtin',
                    'visible' => true,
                    'texts' => ['0' => 'Hyper Draft Eyebrow', '1' => 'Hyper Draft Title'],
                ],
            ],
        ],
    ]);
    $draftRes->assertStatus(200)->assertJson(['ok' => true]);
    $this->get($draftRes->json('url'))
        ->assertStatus(200)
        ->assertSee('Clearance Sale')
        ->assertSee('Hyper Draft Title');

    // Publish and then reset
    $this->postJson('/admin/appearance/themes/hyper/customize/home/publish', [
        'page_data' => [
            'order' => ['theme-1'],
            'sections' => ['theme-1' => ['id' => 'theme-1', 'kind' => 'builtin', 'visible' => true, 'texts' => ['0' => 'Published Hyper Title']]],
        ],
    ])->assertStatus(200);

    expect(ThemeCustomization::query()->where('theme', 'hyper')->where('page_slug', 'home')->exists())->toBeTrue();

    $this->postJson('/admin/appearance/themes/hyper/customize/home/reset', ['reset_global' => true])
        ->assertStatus(200)
        ->assertJson(['ok' => true]);

    expect(ThemeCustomization::query()->where('theme', 'hyper')->where('page_slug', 'home')->exists())->toBeFalse();
});
