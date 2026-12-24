<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserApiToken;
use App\Support\ThemeContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::query()
            ->withCount('orders')
            ->latest();

        if ($search = trim((string) $request->query('search', ''))) {
            $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $search);
            $query->where(function ($q) use ($escaped) {
                $q->where('name', 'like', "%{$escaped}%")
                    ->orWhere('email', 'like', "%{$escaped}%")
                    ->orWhere('phone', 'like', "%{$escaped}%");
            });
        }

        $users = $query->paginate(20)->withQueryString();

        return view('admin.users.index', [
            'pageTitle' => 'Users',
            'users' => $users,
            'activeTheme' => app(ThemeContext::class)->current(),
        ]);
    }

    public function show(User $user): View
    {
        $this->ensureInActiveTheme($user);
        $user->loadCount('orders');
        $orders = $user->orders()->withCount('items')->latest()->take(15)->get();

        return view('admin.users.show', [
            'pageTitle' => 'User Details',
            'user' => $user,
            'orders' => $orders,
        ]);
    }

    public function edit(User $user): View
    {
        $this->ensureInActiveTheme($user);

        return view('admin.users.edit', [
            'pageTitle' => 'Edit User',
            'user' => $user,
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $this->ensureInActiveTheme($user);
        $themeSlug = (string) ($user->theme_slug ?: app(ThemeContext::class)->current());

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => [
                'required',
                'email',
                'max:150',
                Rule::unique('users', 'email')->where('theme_slug', $themeSlug)->ignore($user->id),
            ],
            'phone' => ['nullable', 'string', 'max:30'],
            'address_line_1' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'password' => ['nullable', 'string', 'min:6'],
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
            ->route('admin.users.show', $user)
            ->with('success', 'User updated successfully.');
    }

    public function destroy(User $user): RedirectResponse
    {
        $this->ensureInActiveTheme($user);
        UserApiToken::where('user_id', $user->id)->delete();
        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User deleted successfully.');
    }

    protected function ensureInActiveTheme(User $user): void
    {
        $activeTheme = app(ThemeContext::class)->current();
        if ($activeTheme && $user->theme_slug !== $activeTheme) {
            abort(404);
        }
    }
}
