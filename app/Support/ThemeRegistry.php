<?php

namespace App\Support;

use App\Http\Controllers\HyperController;
use App\Http\Controllers\MinimalController;
use App\Http\Controllers\PreciousController;
use App\Http\Controllers\VeenaNewController;
use Illuminate\Http\Request;

class ThemeRegistry
{
    /**
     * Only the 4 dedicated storefront themes are customizable.
     * The base URL (/) template is intentionally excluded.
     */
    public static function themes(): array
    {
        return [
            'veena-new' => [
                'slug' => 'veena-new',
                'name' => 'Veena New',
                'category' => 'Fashion & Apparel',
                'version' => '1.0',
                'description' => 'Editorial fashion storefront with lookbook hotspots, collection carousels, split banners, and style journal.',
                'live_url' => url('/veena-new'),
                'route_prefix' => 'veena-new',
                'pages' => [
                    'home' => ['label' => 'Homepage', 'url' => url('/veena-new'), 'static' => false],
                    'about' => ['label' => 'About Us', 'url' => url('/veena-new/pages/about-us'), 'static' => false],
                    'contact' => ['label' => 'Contact Us', 'url' => url('/veena-new/pages/contact'), 'static' => false],
                    'faqs' => ['label' => 'FAQs', 'url' => url('/veena-new/pages/faqs'), 'static' => false],
                    'feature' => ['label' => 'Theme Feature', 'url' => url('/veena-new/pages/feature'), 'static' => false],
                    'collections' => ['label' => 'Collections', 'url' => url('/veena-new/collections'), 'static' => false],
                    'blog' => ['label' => 'The Style Journal', 'url' => url('/veena-new/blogs/news'), 'static' => false],
                    'privacy-policy' => ['label' => 'Static · Privacy Policy', 'url' => url('/veena-new/policies/privacy-policy'), 'static' => true],
                    'refund-policy' => ['label' => 'Static · Refund Policy', 'url' => url('/veena-new/policies/refund-policy'), 'static' => true],
                    'terms-of-service' => ['label' => 'Static · Terms of Service', 'url' => url('/veena-new/policies/terms-of-service'), 'static' => true],
                ],
            ],
            'hyper' => [
                'slug' => 'hyper',
                'name' => 'Hyper',
                'category' => 'Furniture & Design Studio',
                'version' => '1.0',
                'description' => 'Scandinavian furniture & decor storefront with category sliders, flash sale banner, lookbooks, and studio highlights.',
                'live_url' => url('/hyper'),
                'route_prefix' => 'hyper',
                'pages' => [
                    'home' => ['label' => 'Homepage', 'url' => url('/hyper'), 'static' => false],
                    'about' => ['label' => 'About Us', 'url' => url('/hyper/about'), 'static' => false],
                    'contact' => ['label' => 'Contact Us', 'url' => url('/hyper/contact'), 'static' => false],
                    'faqs' => ['label' => 'FAQs', 'url' => url('/hyper/faqs'), 'static' => false],
                    'stores' => ['label' => 'Find a Store', 'url' => url('/hyper/find-a-store'), 'static' => false],
                    'care' => ['label' => 'Customer Care', 'url' => url('/hyper/customer-care'), 'static' => false],
                    'collections' => ['label' => 'Collections', 'url' => url('/hyper/collections'), 'static' => false],
                    'blog' => ['label' => 'Blog', 'url' => url('/hyper/blog'), 'static' => false],
                    'privacy-policy' => ['label' => 'Static · Privacy Policy', 'url' => url('/hyper/policies/privacy-policy'), 'static' => true],
                    'terms-of-service' => ['label' => 'Static · Terms of Service', 'url' => url('/hyper/policies/terms-of-service'), 'static' => true],
                ],
            ],
            'minimal' => [
                'slug' => 'minimal',
                'name' => 'Minimal',
                'category' => 'Minimalist Fashion',
                'version' => '1.0',
                'description' => 'Clean editorial apparel storefront with hero switcher, seasonal showcase, bundle builder, and shop-the-look.',
                'live_url' => url('/minimal'),
                'route_prefix' => 'minimal',
                'pages' => [
                    'home' => ['label' => 'Homepage', 'url' => url('/minimal'), 'static' => false],
                    'about' => ['label' => 'About Us', 'url' => url('/minimal/pages/about-us'), 'static' => false],
                    'contact' => ['label' => 'Contact Us', 'url' => url('/minimal/contact'), 'static' => false],
                    'faqs' => ['label' => 'FAQs', 'url' => url('/minimal/faqs'), 'static' => false],
                    'fabric-guide' => ['label' => 'Fabric & Size Guide', 'url' => url('/minimal/pages/fabric-and-size-guide'), 'static' => false],
                    'collections' => ['label' => 'Collections', 'url' => url('/minimal/collections'), 'static' => false],
                    'blog' => ['label' => 'The Style Journal', 'url' => url('/minimal/blogs/news'), 'static' => false],
                    'privacy-policy' => ['label' => 'Static · Privacy Policy', 'url' => url('/minimal/policies/privacy-policy'), 'static' => true],
                    'shipping-policy' => ['label' => 'Static · Shipping Policy', 'url' => url('/minimal/policies/shipping-policy'), 'static' => true],
                    'refund-policy' => ['label' => 'Static · Refund Policy', 'url' => url('/minimal/policies/refund-policy'), 'static' => true],
                    'terms-of-service' => ['label' => 'Static · Terms of Service', 'url' => url('/minimal/policies/terms-of-service'), 'static' => true],
                ],
            ],
            'precious' => [
                'slug' => 'precious',
                'name' => 'Precious',
                'category' => 'Fine Jewelry',
                'version' => '1.0',
                'description' => 'Luxury jewelry storefront with expanding collections, diamond shape explorer, video showcase, and inner circle.',
                'live_url' => url('/precious'),
                'route_prefix' => 'precious',
                'pages' => [
                    'home' => ['label' => 'Homepage', 'url' => url('/precious'), 'static' => false],
                    'about' => ['label' => 'Our Promise & Story', 'url' => url('/precious/about'), 'static' => false],
                    'contact' => ['label' => 'Contact Us', 'url' => url('/precious/contact'), 'static' => false],
                    'collections' => ['label' => 'Collections', 'url' => url('/precious/collections'), 'static' => false],
                    'blog' => ['label' => 'Journal', 'url' => url('/precious/blog'), 'static' => false],
                    'privacy-policy' => ['label' => 'Static · Privacy Policy', 'url' => url('/precious/policies/privacy-policy'), 'static' => true],
                    'refund-policy' => ['label' => 'Static · Refund Policy', 'url' => url('/precious/policies/refund-policy'), 'static' => true],
                    'terms-of-service' => ['label' => 'Static · Terms of Service', 'url' => url('/precious/policies/terms-of-service'), 'static' => true],
                ],
            ],
        ];
    }

    public static function exists(string $theme): bool
    {
        return array_key_exists($theme, self::themes());
    }

    public static function get(string $theme): array
    {
        $themes = self::themes();
        abort_unless(isset($themes[$theme]), 404);

        return $themes[$theme];
    }

    public static function hasPage(string $theme, string $pageSlug): bool
    {
        $meta = self::get($theme);

        return isset($meta['pages'][$pageSlug]);
    }

    public static function pageMeta(string $theme, string $pageSlug): array
    {
        $meta = self::get($theme);
        abort_unless(isset($meta['pages'][$pageSlug]), 404);

        return $meta['pages'][$pageSlug];
    }

    /**
     * Resolve the customizable page slug from an incoming public storefront request.
     * Returns null for dynamic pages (e.g. single product / cart / checkout) where
     * only site-wide header/footer customizations should apply.
     */
    public static function resolvePageSlugFromRequest(string $theme, Request $request): ?string
    {
        $route = $request->route();
        $name = $route?->getName() ?? '';

        return match ($theme) {
            'veena-new' => match ($name) {
                'veena-new.home' => 'home',
                'veena-new.about' => 'about',
                'veena-new.contact' => 'contact',
                'veena-new.faqs', 'veena-new.faq' => 'faqs',
                'veena-new.feature' => 'feature',
                'veena-new.collections' => 'collections',
                'veena-new.blog' => 'blog',
                'veena-new.policy' => self::validPolicySlug($theme, (string) $request->route('slug')),
                default => null,
            },
            'hyper' => match ($name) {
                'hyper.home' => 'home',
                'hyper.about' => 'about',
                'hyper.contact' => 'contact',
                'hyper.faqs' => 'faqs',
                'hyper.stores' => 'stores',
                'hyper.care' => 'care',
                'hyper.collections' => 'collections',
                'hyper.blog' => 'blog',
                'hyper.policy' => self::validPolicySlug($theme, (string) $request->route('slug')),
                default => null,
            },
            'minimal' => match ($name) {
                'minimal.home' => 'home',
                'minimal.contact' => 'contact',
                'minimal.faq', 'minimal.faqs' => 'faqs',
                'minimal.collections' => 'collections',
                'minimal.blog' => 'blog',
                'minimal.policy' => self::validPolicySlug($theme, (string) $request->route('slug')),
                'minimal.page' => match ((string) $request->route('slug')) {
                    'about-us' => 'about',
                    'contact' => 'contact',
                    'faqs', 'faq' => 'faqs',
                    'fabric-and-size-guide' => 'fabric-guide',
                    default => null,
                },
                default => null,
            },
            'precious' => match ($name) {
                'precious.home' => 'home',
                'precious.about' => 'about',
                'precious.contact' => 'contact',
                'precious.collections' => 'collections',
                'precious.blog', 'precious.blogs.news' => 'blog',
                'precious.policy' => self::validPolicySlug($theme, (string) $request->route('slug')),
                default => null,
            },
            default => null,
        };
    }

    protected static function validPolicySlug(string $theme, string $slug): ?string
    {
        return self::hasPage($theme, $slug) ? $slug : null;
    }

    /**
     * Render the raw uncustomized HTML for a theme page.
     */
    public static function renderRawPageHtml(string $theme, string $pageSlug, Request $request): string
    {
        self::pageMeta($theme, $pageSlug);

        $view = match ($theme) {
            'veena-new' => self::renderVeenaNew($pageSlug, $request),
            'hyper' => self::renderHyper($pageSlug),
            'minimal' => self::renderMinimal($pageSlug),
            'precious' => self::renderPrecious($pageSlug, $request),
        };

        return $view->render();
    }

    protected static function renderVeenaNew(string $pageSlug, Request $request)
    {
        $ctrl = app(VeenaNewController::class);

        return match ($pageSlug) {
            'home' => $ctrl->home(),
            'about' => $ctrl->about(),
            'contact' => $ctrl->contact(),
            'faqs' => $ctrl->faqs(),
            'feature' => $ctrl->feature(),
            'collections' => $ctrl->collections(),
            'blog' => $ctrl->blog($request),
            default => $ctrl->policy($pageSlug),
        };
    }

    protected static function renderHyper(string $pageSlug)
    {
        $ctrl = app(HyperController::class);

        return match ($pageSlug) {
            'home' => $ctrl->home(),
            'about' => $ctrl->about(),
            'contact' => $ctrl->contact(),
            'faqs' => $ctrl->faqs(),
            'stores' => $ctrl->stores(),
            'care' => $ctrl->care(),
            'collections' => $ctrl->collections(),
            'blog' => $ctrl->blog(),
            default => $ctrl->policy($pageSlug),
        };
    }

    protected static function renderMinimal(string $pageSlug)
    {
        $ctrl = app(MinimalController::class);

        return match ($pageSlug) {
            'home' => $ctrl->home(),
            'about' => $ctrl->page('about-us'),
            'contact' => $ctrl->contact(),
            'faqs' => $ctrl->faqs(),
            'fabric-guide' => $ctrl->page('fabric-and-size-guide'),
            'collections' => $ctrl->collections(),
            'blog' => $ctrl->blog('news'),
            default => $ctrl->policy($pageSlug),
        };
    }

    protected static function renderPrecious(string $pageSlug, Request $request)
    {
        $ctrl = app(PreciousController::class);

        return match ($pageSlug) {
            'home' => $ctrl->home(),
            'about' => $ctrl->about(),
            'contact' => $ctrl->contact(),
            'collections' => $ctrl->collections(),
            'blog' => $ctrl->blog($request),
            default => $ctrl->policy($pageSlug),
        };
    }
}
