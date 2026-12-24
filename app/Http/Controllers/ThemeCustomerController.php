<?php

namespace App\Http\Controllers;

use App\Mail\ThemeWelcomeMail;
use App\Models\User;
use App\Models\Order;
use App\Services\CartService;
use App\Support\ThemeRegistry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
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

        if (! Auth::attempt([
            'email' => $validated['email'],
            'password' => $validated['password'],
            'theme_slug' => $theme,
        ], $request->boolean('remember'))) {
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

        try {
            Mail::to($user->email)->send(new ThemeWelcomeMail($user, $theme));
        } catch (\Throwable $e) {
            report($e);
        }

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

        $activeTab = in_array(request()->query('tab'), ['dashboard', 'orders', 'profile'], true)
            ? request()->query('tab')
            : 'dashboard';

        return view('themes.account', [
            'pageTitle' => 'My Account',
            'customer' => $user,
            'orders' => $orders,
            'activeTab' => $activeTab,
            'storefront' => [
                'slug' => $theme,
                'name' => ThemeRegistry::get($theme)['name'],
                'layout' => $theme.'.layout',
                'home_route' => $theme.'.home',
                'collections_route' => $theme.'.collections',
                'logout_route' => $theme.'.logout',
                'account_route' => $theme.'.account',
                'profile_update_route' => $theme.'.profile.update',
            ],
        ]);
    }

    public function updateProfile(Request $request, string $theme): RedirectResponse
    {
        abort_unless(ThemeRegistry::exists($theme), 404);

        if (! auth()->check()) {
            return redirect()->route($theme.'.login');
        }

        /** @var User $user */
        $user = auth()->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => [
                'required',
                'email',
                'max:150',
                Rule::unique('users', 'email')->where('theme_slug', $theme)->ignore($user->id),
            ],
            'phone' => ['nullable', 'string', 'max:30'],
            'address_line_1' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        $address = array_filter([
            'address_line_1' => $validated['address_line_1'] ?? null,
            'city' => $validated['city'] ?? null,
            'state' => $validated['state'] ?? null,
            'postal_code' => $validated['postal_code'] ?? null,
        ], fn ($v) => $v !== null && $v !== '');

        $updates = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'default_shipping_address' => $address !== [] ? $address : null,
        ];

        if (! empty($validated['password'])) {
            $updates['password'] = Hash::make($validated['password']);
        }

        $user->update($updates);

        return redirect()
            ->route($theme.'.account', ['tab' => 'profile'])
            ->with('status', 'Your profile has been updated successfully.');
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
