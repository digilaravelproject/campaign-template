<?php

namespace App\Http\Middleware;

use App\Services\ThemeCustomizerService;
use App\Support\ThemeRegistry;
use App\Support\ThemeContext;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApplyThemeCustomization
{
    public function __construct(
        protected ThemeCustomizerService $customizer
    ) {
    }

    public function handle(Request $request, Closure $next, string $theme): Response
    {
        abort_unless(ThemeRegistry::exists($theme), 404);
        $request->session()->put('storefront_theme', $theme);
        $context = app(ThemeContext::class);
        $context->activate($theme);

        /** @var Response $response */
        try {
            $response = $next($request);

            if (!$request->isMethod('GET') || $request->expectsJson()) {
                return $response;
            }

        $contentType = (string) $response->headers->get('Content-Type', '');
        if ($contentType !== '' && !str_contains(strtolower($contentType), 'text/html')) {
            return $response;
        }

        $html = $response->getContent();
        if (!is_string($html) || $html === '' || !str_contains($html, '<html')) {
            return $response;
        }

        $pageSlug = ThemeRegistry::resolvePageSlugFromRequest($theme, $request);
        $updated = $this->customizer->applyToHtml($html, $theme, $pageSlug, false);

        $response->setContent($updated);

            return $response;
        } finally {
            $context->deactivate();
        }
    }
}
