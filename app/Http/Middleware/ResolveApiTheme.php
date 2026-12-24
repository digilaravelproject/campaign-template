<?php

namespace App\Http\Middleware;

use App\Support\ThemeContext;
use App\Support\ThemeRegistry;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResolveApiTheme
{
    public function handle(Request $request, Closure $next): Response
    {
        $themeName = trim((string) ($request->input('theme_name') ?? $request->header('X-Theme-Name', '')));

        if ($themeName === '') {
            return response()->json([
                'success' => false,
                'message' => 'The theme_name parameter is required.',
                'errors' => [
                    'theme_name' => ['The theme_name field is required.'],
                ],
            ], 422);
        }

        if (! ThemeRegistry::exists($themeName)) {
            $allowed = implode(', ', array_keys(ThemeRegistry::themes()));

            return response()->json([
                'success' => false,
                'message' => 'Invalid theme_name.',
                'errors' => [
                    'theme_name' => ["Invalid theme_name. Allowed values: {$allowed}."],
                ],
            ], 422);
        }

        $request->attributes->set('theme_name', $themeName);

        $context = app(ThemeContext::class);
        $context->activate($themeName);

        try {
            return $next($request);
        } finally {
            $context->deactivate();
        }
    }
}
