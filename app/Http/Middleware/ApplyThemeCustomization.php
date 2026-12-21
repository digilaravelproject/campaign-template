<?php

namespace App\Http\Middleware;

use App\Services\ThemeCustomizerService;
use App\Support\ThemeRegistry;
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
        /** @var Response $response */
        $response = $next($request);

        if (!$request->isMethod('GET') || $request->expectsJson() || !ThemeRegistry::exists($theme)) {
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
    }
}
