<?php

namespace App\Http\Middleware;

use App\Support\ThemeContext;
use App\Support\ThemeRegistry;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetStorefrontTheme
{
    public function handle(Request $request, Closure $next): Response
    {
        $theme = (string) $request->session()->get('storefront_theme', '');
        if ($theme === '' || ! ThemeRegistry::exists($theme)) {
            return $next($request);
        }

        $context = app(ThemeContext::class);
        $context->activate($theme);

        try {
            return $next($request);
        } finally {
            $context->deactivate();
        }
    }
}
