<?php

namespace App\Http\Middleware;

use App\Models\UserApiToken;
use App\Support\ThemeContext;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateApiToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $plainText = $request->bearerToken();

        if (! $plainText) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated. Please provide a valid Bearer access token.',
            ], 401);
        }

        $themeName = (string) ($request->attributes->get('theme_name') ?? app(ThemeContext::class)->current() ?? '');

        $tokenRecord = UserApiToken::findValidToken($plainText, $themeName);

        if (! $tokenRecord || ! $tokenRecord->user) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired access token for this theme.',
            ], 401);
        }

        $tokenRecord->forceFill(['last_used_at' => now()])->saveQuietly();

        $user = $tokenRecord->user;
        $request->attributes->set('api_token', $tokenRecord);
        Auth::setUser($user);
        $request->setUserResolver(static fn () => $user);

        return $next($request);
    }
}
