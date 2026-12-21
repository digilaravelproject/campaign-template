<?php

namespace App\Http\Middleware;

use App\Support\ThemeContext;
use App\Support\ThemeRegistry;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetAdminTheme
{
    public function handle(Request $request, Closure $next): Response
    {
        $selected = (string) $request->session()->get('admin_theme', array_key_first(ThemeRegistry::themes()));
        if (! ThemeRegistry::exists($selected)) {
            $selected = (string) array_key_first(ThemeRegistry::themes());
            $request->session()->put('admin_theme', $selected);
        }

        $context = app(ThemeContext::class);
        $context->activate($selected);

        try {
            return $next($request);
        } finally {
            $context->deactivate();
        }
    }
}
