<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Order;
use App\Services\CartService;
use App\Support\ThemeRegistry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ThemeCustomerController extends Controller
{
    public function login(Request $request, string $theme): RedirectResponse
    {
        abort_unless(ThemeRegistry::exists($theme), 404);
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);
        $guestSession = $request->session()->getId();

        if (! Auth::attempt($validated, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Invalid email or password.'])->onlyInput('email');
        }

        $request->session()->regenerate();
        app(CartService::class)->mergeGuestCart($guestSession, (int) auth()->id());

        return redirect()->route($theme.'.account')->with('status', 'Welcome back!');
    }

    public function register(Request $request, string $theme): RedirectResponse
    {
        abort_unless(ThemeRegistry::exists($theme), 404);
        if (! $request->filled('name')) {
            $request->merge(['name' => trim((string) $request->input('first_name', $request->input('firstname', '')).' '.(string) $request->input('last_name', $request->input('lastname', '')))]);
        }
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->where('theme_slug', $theme)],
            'password' => ['required', 'string', 'min:6'],
        ]);

        $guestSession = $request->session()->getId();
        $user = User::create([
            'theme_slug' => $theme,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);
        Auth::login($user);
        $request->session()->regenerate();
        app(CartService::class)->mergeGuestCart($guestSession, $user->id);

        return redirect()->route($theme.'.account')->with('status', 'Account created successfully.');
    }

    public function account(string $theme): View|RedirectResponse
    {
        abort_unless(ThemeRegistry::exists($theme), 404);

        if (! auth()->check()) {
            return redirect()->route($theme.'.login');
        }

        $user = auth()->user();
        $orders = Order::withCount('items')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return view('themes.account', [
            'pageTitle' => 'My Account',
            'customer' => $user,
            'orders' => $orders,
            'storefront' => [
                'slug' => $theme,
                'name' => ThemeRegistry::get($theme)['name'],
                'layout' => $theme.'.layout',
                'home_route' => $theme.'.home',
                'collections_route' => $theme.'.collections',
                'logout_route' => $theme.'.logout',
            ],
        ]);
    }

    public function logout(Request $request, string $theme): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        $request->session()->put('storefront_theme', $theme);

        return redirect()->route($theme.'.home');
    }
}
