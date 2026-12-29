<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\PasswordResetOtpMail;
use App\Mail\ThemeWelcomeMail;
use App\Models\Banner;
use App\Models\Cart;
use App\Models\Category;
use App\Models\PasswordResetOtp;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use App\Models\UserApiToken;
use App\Models\Wishlist;
use App\Support\ThemeContext;
use App\Support\ThemeRegistry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ThemeApiController extends Controller
{
    public function themes(): JsonResponse
    {
        $themes = collect(ThemeRegistry::themes())
            ->map(fn (array $theme): array => [
                'theme_name' => $theme['slug'],
                'name' => $theme['name'],
                'category' => $theme['category'],
                'version' => $theme['version'],
                'description' => $theme['description'],
                'live_url' => $theme['live_url'],
            ])
            ->values();

        return response()->json([
            'success' => true,
            'message' => 'Theme list retrieved successfully.',
            'data' => [
                'themes' => $themes,
            ],
        ]);
    }

    public function register(Request $request): JsonResponse
    {
        $themeName = $this->currentTheme($request);
        $this->mergeFullNameIfProvided($request);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => [
                'required',
                'email',
                'max:150',
                Rule::unique('users', 'email')->where('theme_slug', $themeName),
            ],
            'password' => ['required', 'string', 'min:6'],
            'phone' => ['nullable', 'string', 'max:30'],
            'default_shipping_address' => ['nullable', 'array'],
        ]);

        $user = User::create([
            'theme_slug' => $themeName,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'default_shipping_address' => $validated['default_shipping_address'] ?? null,
            'password' => Hash::make($validated['password']),
        ]);

        $token = UserApiToken::issueForUser($user, $themeName, 'register');

        try {
            Mail::to($user->email)->send(new ThemeWelcomeMail($user, $themeName));
        } catch (\Throwable $e) {
            report($e);
        }

        return response()->json([
            'success' => true,
            'message' => 'User registered successfully.',
            'data' => [
                'theme_name' => $themeName,
                'token_type' => 'Bearer',
                'access_token' => $token,
                'user' => $this->formatUser($user),
            ],
        ], 201);
    }

    public function login(Request $request): JsonResponse
    {
        $themeName = $this->currentTheme($request);

        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid email or password for this theme.',
            ], 401);
        }

        $token = UserApiToken::issueForUser($user, $themeName, 'login');

        return response()->json([
            'success' => true,
            'message' => 'Login successful.',
            'data' => [
                'theme_name' => $themeName,
                'token_type' => 'Bearer',
                'access_token' => $token,
                'user' => $this->formatUser($user),
            ],
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->attributes->get('api_token')->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logged out successfully.',
        ]);
    }

    public function forgotPassword(Request $request): JsonResponse
    {
        $themeName = $this->currentTheme($request);
        $validated = $request->validate(['email' => ['required', 'email', 'max:150']]);

        $user = User::where('email', $validated['email'])->first();

        // Do not disclose whether an email address has an account.
        if (! $user) {
            return response()->json([
                'success' => true,
                'message' => 'If an account exists for this email, a 6-digit OTP has been sent.',
                'data' => ['theme_name' => $themeName, 'expires_in_seconds' => 600],
            ]);
        }

        $otp = (string) random_int(100000, 999999);

        PasswordResetOtp::where('theme_slug', $themeName)
            ->where('email', $user->email)
            ->whereNull('used_at')
            ->delete();

        PasswordResetOtp::create([
            'user_id' => $user->id,
            'theme_slug' => $themeName,
            'email' => $user->email,
            'otp_hash' => Hash::make($otp),
            'expires_at' => now()->addMinutes(10),
        ]);

        try {
            $siteName = ThemeRegistry::get($themeName)['name'] ?? 'Store';
            Mail::to($user->email)->send(new PasswordResetOtpMail($otp, $user->name, $siteName));
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Unable to send the OTP email. Please try again later.',
            ], 503);
        }

        return response()->json([
            'success' => true,
            'message' => 'If an account exists for this email, a 6-digit OTP has been sent.',
            'data' => ['theme_name' => $themeName, 'expires_in_seconds' => 600],
        ]);
    }

    public function verifyOtp(Request $request): JsonResponse
    {
        $themeName = $this->currentTheme($request);
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'otp' => ['required', 'digits:6'],
        ]);

        $record = PasswordResetOtp::where('theme_slug', $themeName)
            ->where('email', $validated['email'])
            ->whereNull('used_at')
            ->latest()
            ->first();

        if (! $record || $record->expires_at->isPast()) {
            return response()->json(['success' => false, 'message' => 'OTP is invalid or expired.'], 422);
        }

        if ($record->attempts >= 5) {
            return response()->json(['success' => false, 'message' => 'Too many invalid attempts. Request a new OTP.'], 429);
        }

        if (! Hash::check($validated['otp'], $record->otp_hash)) {
            $record->increment('attempts');

            return response()->json(['success' => false, 'message' => 'OTP is invalid or expired.'], 422);
        }

        $plainResetToken = Str::random(64);
        $record->update([
            'verified_at' => now(),
            'reset_token_hash' => hash('sha256', $plainResetToken),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'OTP verified successfully.',
            'data' => [
                'theme_name' => $themeName,
                'reset_token' => $plainResetToken,
                'expires_in_seconds' => max(0, now()->diffInSeconds($record->expires_at, false)),
            ],
        ]);
    }

    public function resetPassword(Request $request): JsonResponse
    {
        $themeName = $this->currentTheme($request);
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'reset_token' => ['required', 'string', 'size:64'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $record = PasswordResetOtp::with('user')
            ->where('theme_slug', $themeName)
            ->where('email', $validated['email'])
            ->where('reset_token_hash', hash('sha256', $validated['reset_token']))
            ->whereNotNull('verified_at')
            ->whereNull('used_at')
            ->latest()
            ->first();

        if (! $record || $record->expires_at->isPast() || ! $record->user) {
            return response()->json(['success' => false, 'message' => 'Reset token is invalid or expired.'], 422);
        }

        DB::transaction(function () use ($record, $validated): void {
            $record->user->update(['password' => Hash::make($validated['password'])]);
            UserApiToken::where('user_id', $record->user_id)->delete();
            $record->update(['used_at' => now()]);
        });

        return response()->json(['success' => true, 'message' => 'Password reset successfully. You can now log in.']);
    }

    public function banners(Request $request): JsonResponse
    {
        $placement = trim((string) $request->query('placement', 'home_hero'));
        $banners = Banner::active()->placement($placement)->ordered()->get()->map(fn (Banner $banner): array => [
            'id' => $banner->id,
            'placement' => $banner->placement,
            'title' => $banner->title,
            'subtitle' => $banner->subtitle,
            'button_text' => $banner->button_text,
            'link' => $banner->link,
            'desktop_image' => getImage($banner->desktop_image),
            'mobile_image' => getImage($banner->mobile_image ?: $banner->desktop_image),
            'width' => $banner->width,
            'height' => $banner->height,
            'sort_order' => $banner->sort_order,
        ])->values();

        return response()->json([
            'success' => true,
            'message' => 'Banners retrieved successfully.',
            'data' => ['theme_name' => $this->currentTheme($request), 'placement' => $placement, 'banners' => $banners],
        ]);
    }

    public function categories(Request $request): JsonResponse
    {
        $categories = Category::active()
            ->whereNull('parent_id')
            ->with(['allSubcategories'])
            ->withCount(['products' => fn ($query) => $query->visibleInCatalog()])
            ->ordered()
            ->get()
            ->map(fn (Category $category): array => $this->formatCategory($category))
            ->values();

        return response()->json([
            'success' => true,
            'message' => 'Categories retrieved successfully.',
            'data' => ['theme_name' => $this->currentTheme($request), 'categories' => $categories],
        ]);
    }

    public function products(Request $request): JsonResponse
    {
        $themeName = $this->currentTheme($request);

        $query = Product::visibleInCatalog()
            ->with(['brand', 'categories', 'images', 'activeOffer', 'productVariants'])
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->withSum('orderItems as total_sold_qty', 'quantity');

        if ($search = trim((string) $request->query('search', $request->query('q', '')))) {
            $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $search);
            $query->where(function ($q) use ($escaped) {
                $q->where('name', 'like', "%{$escaped}%")
                    ->orWhere('summary', 'like', "%{$escaped}%")
                    ->orWhere('description', 'like', "%{$escaped}%")
                    ->orWhere('sku', 'like', "%{$escaped}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->whereHas('categories', fn ($q) => $q->whereKey((int) $request->query('category_id')));
        }

        if ($categorySlug = trim((string) $request->query('category', ''))) {
            $query->whereHas('categories', fn ($q) => $q->where('slug', $categorySlug));
        }

        if ($brandSlug = trim((string) $request->query('brand', ''))) {
            $query->whereHas('brand', fn ($q) => $q->where('slug', $brandSlug));
        }

        if ($request->filled('max_price')) {
            $maximum = (float) $request->query('max_price');
            $query->where(fn ($priceQuery) => $priceQuery
                ->where(fn ($saleQuery) => $saleQuery->whereNotNull('sale_price')->where('sale_price', '<=', $maximum))
                ->orWhere(fn ($regularQuery) => $regularQuery->whereNull('sale_price')->where('regular_price', '<=', $maximum)));
        }

        if ($request->filled('min_price')) {
            $minimum = (float) $request->query('min_price');
            $query->where(fn ($priceQuery) => $priceQuery
                ->where(fn ($saleQuery) => $saleQuery->whereNotNull('sale_price')->where('sale_price', '>=', $minimum))
                ->orWhere(fn ($regularQuery) => $regularQuery->whereNull('sale_price')->where('regular_price', '>=', $minimum)));
        }

        if ($productType = trim((string) $request->query('product_type', ''))) {
            $query->where('product_type', $productType);
        }

        if ($request->boolean('featured')) {
            $query->where('is_featured', true);
        }

        $availability = trim((string) $request->query('availability', ''));
        if ($availability === 'in_stock') {
            $query->where(function ($stockQuery) {
                $stockQuery->where('in_stock', '>', 0)
                    ->orWhereHas('productVariants', fn ($variantQuery) => $variantQuery
                        ->where('is_published', true)
                        ->where('in_stock', '>', 0));
            });
        } elseif ($availability === 'out_of_stock') {
            $query->where('in_stock', '<=', 0)
                ->whereDoesntHave('productVariants', fn ($variantQuery) => $variantQuery
                    ->where('is_published', true)
                    ->where('in_stock', '>', 0));
        }

        foreach (['color' => 'color', 'size' => 'size'] as $parameter => $attributeName) {
            $values = collect(explode(',', (string) $request->query($parameter, '')))
                ->map(fn (string $value): string => trim($value))
                ->filter()
                ->values();

            if ($values->isNotEmpty()) {
                $query->whereHas('attributeValues', fn ($valueQuery) => $valueQuery
                    ->where(fn ($matchQuery) => $matchQuery
                        ->whereIn('value', $values)
                        ->orWhereIn('name', $values))
                    ->whereHas('attribute', fn ($attributeQuery) => $attributeQuery
                        ->whereRaw('LOWER(name) = ?', [strtolower($attributeName)])));
            }
        }

        match ($request->query('sort_by', 'latest')) {
            'price_asc' => $query->orderByRaw('COALESCE(sale_price, regular_price) ASC'),
            'price_desc' => $query->orderByRaw('COALESCE(sale_price, regular_price) DESC'),
            'rating' => $query->orderByDesc('reviews_avg_rating'),
            'best_selling' => $query->orderByDesc('total_sold_qty'),
            'featured' => $query->orderByDesc('is_featured')->latest(),
            'name_asc' => $query->orderBy('name'),
            'name_desc' => $query->orderByDesc('name'),
            'oldest' => $query->oldest(),
            default => $query->latest(),
        };

        $perPage = min(max((int) $request->query('per_page', 16), 1), 100);
        $paginator = $query->paginate($perPage);

        $items = $paginator->getCollection()
            ->map(fn (Product $product): array => $this->formatProductSummary($product))
            ->values();

        return response()->json([
            'success' => true,
            'message' => 'Product listing retrieved successfully.',
            'data' => [
                'theme_name' => $themeName,
                'products' => $items,
                'pagination' => [
                    'current_page' => $paginator->currentPage(),
                    'per_page' => $paginator->perPage(),
                    'total' => $paginator->total(),
                    'last_page' => $paginator->lastPage(),
                ],
            ],
        ]);
    }

    public function categoryProducts(Request $request, int $id): JsonResponse
    {
        $category = Category::active()->find($id);
        if (! $category) {
            return response()->json(['success' => false, 'message' => 'Category not found for this theme.'], 404);
        }

        $request->query->set('category_id', $category->id);

        return $this->products($request);
    }

    public function searchProducts(Request $request): JsonResponse
    {
        $validated = $request->validate(['q' => ['required', 'string', 'min:2', 'max:120']]);
        $request->query->set('search', $validated['q']);

        return $this->products($request);
    }

    public function productShow(Request $request, int $id): JsonResponse
    {
        $themeName = $this->currentTheme($request);

        $product = Product::visibleInCatalog()
            ->with(['brand', 'categories', 'images', 'activeOffer', 'productVariants'])
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->find($id);

        if (! $product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found for this theme.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Product details retrieved successfully.',
            'data' => [
                'theme_name' => $themeName,
                'product' => $this->formatProductDetail($product),
            ],
        ]);
    }

    public function profile(Request $request): JsonResponse
    {
        $themeName = $this->currentTheme($request);
        /** @var User $user */
        $user = $request->user();

        return response()->json([
            'success' => true,
            'message' => 'User profile retrieved successfully.',
            'data' => [
                'theme_name' => $themeName,
                'user' => $this->formatUser($user),
            ],
        ]);
    }

    public function updateProfile(Request $request): JsonResponse
    {
        $themeName = $this->currentTheme($request);
        /** @var User $user */
        $user = $request->user();

        $this->mergeFullNameIfProvided($request);

        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:120'],
            'email' => [
                'sometimes',
                'required',
                'email',
                'max:150',
                Rule::unique('users', 'email')->where('theme_slug', $themeName)->ignore($user->id),
            ],
            'phone' => ['nullable', 'string', 'max:30'],
            'default_shipping_address' => ['nullable', 'array'],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        $updates = [];
        foreach (['name', 'email', 'phone', 'default_shipping_address'] as $field) {
            if (array_key_exists($field, $validated)) {
                $updates[$field] = $validated[$field];
            }
        }

        if (! empty($validated['password'])) {
            $updates['password'] = Hash::make($validated['password']);
        }

        if ($updates !== []) {
            $user->update($updates);
            $user->refresh();
        }

        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully.',
            'data' => [
                'theme_name' => $themeName,
                'user' => $this->formatUser($user),
            ],
        ]);
    }

    public function changePassword(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        if (! Hash::check($validated['current_password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Current password is incorrect.',
                'errors' => ['current_password' => ['Current password is incorrect.']],
            ], 422);
        }

        $user->update(['password' => Hash::make($validated['password'])]);

        return response()->json(['success' => true, 'message' => 'Password changed successfully.']);
    }

    public function deleteAccount(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $validated = $request->validate(['password' => ['required', 'string']]);

        if (! Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Password is incorrect.',
                'errors' => ['password' => ['Password is incorrect.']],
            ], 422);
        }

        $user->delete();

        return response()->json(['success' => true, 'message' => 'Account deleted successfully.']);
    }

    public function wishlist(Request $request): JsonResponse
    {
        $items = Wishlist::where('user_id', $request->user()->id)
            ->whereHas('product', fn ($query) => $query->visibleInCatalog())
            ->with(['product' => fn ($query) => $query
                ->with(['brand', 'categories', 'images', 'activeOffer', 'productVariants'])
                ->withCount('reviews')
                ->withAvg('reviews', 'rating')])
            ->latest()
            ->get()
            ->map(fn (Wishlist $item): array => [
                'wishlist_id' => $item->id,
                'added_at' => $item->created_at?->toISOString(),
                'product' => $this->formatProductSummary($item->product),
            ])
            ->values();

        return response()->json([
            'success' => true,
            'message' => 'Wishlist retrieved successfully.',
            'data' => ['theme_name' => $this->currentTheme($request), 'count' => $items->count(), 'items' => $items],
        ]);
    }

    public function toggleWishlist(Request $request): JsonResponse
    {
        $validated = $request->validate(['product_id' => ['required', 'integer']]);
        $product = Product::visibleInCatalog()->find($validated['product_id']);

        if (! $product) {
            return response()->json(['success' => false, 'message' => 'Product not found for this theme.'], 404);
        }

        $attributes = ['user_id' => $request->user()->id, 'product_id' => $product->id];
        $existing = Wishlist::where($attributes)->first();

        if ($existing) {
            $existing->delete();
            $added = false;
            $message = 'Product removed from wishlist.';
        } else {
            Wishlist::create($attributes + ['session_id' => 'api-user-'.$request->user()->id]);
            $added = true;
            $message = 'Product added to wishlist.';
        }

        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => [
                'product_id' => $product->id,
                'is_wishlisted' => $added,
                'wishlist_count' => Wishlist::where('user_id', $request->user()->id)->count(),
            ],
        ]);
    }

    public function removeWishlist(Request $request, int $productId): JsonResponse
    {
        $deleted = Wishlist::where('user_id', $request->user()->id)
            ->where('product_id', $productId)
            ->delete();

        if (! $deleted) {
            return response()->json(['success' => false, 'message' => 'Product is not in the wishlist.'], 404);
        }

        return response()->json(['success' => true, 'message' => 'Product removed from wishlist.']);
    }

    public function cart(Request $request): JsonResponse
    {
        return $this->cartResponse($request, 'Cart retrieved successfully.');
    }

    public function addToCart(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer'],
            'variant_id' => ['nullable', 'integer'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:999'],
        ]);

        $product = Product::visibleInCatalog()->with('productVariants')->find($validated['product_id']);
        if (! $product) {
            return response()->json(['success' => false, 'message' => 'Product not found for this theme.'], 404);
        }

        $variant = null;
        if (! empty($validated['variant_id'])) {
            $variant = ProductVariant::where('product_id', $product->id)
                ->where('is_published', true)
                ->find($validated['variant_id']);
            if (! $variant) {
                return response()->json(['success' => false, 'message' => 'Product variant not found.'], 404);
            }
        }

        if ($product->product_type === 'variable' && ! $variant) {
            return response()->json([
                'success' => false,
                'message' => 'Please select a product variant.',
                'errors' => ['variant_id' => ['The variant_id field is required for this product.']],
            ], 422);
        }

        $quantity = (int) ($validated['quantity'] ?? 1);
        $existing = Cart::where('user_id', $request->user()->id)
            ->where('product_id', $product->id)
            ->where('product_variant_id', $variant?->id)
            ->first();
        $newQuantity = ($existing?->quantity ?? 0) + $quantity;
        $available = $product->availableStock($variant);

        if ($newQuantity > $available) {
            return response()->json([
                'success' => false,
                'message' => "Only {$available} unit(s) available in stock.",
                'errors' => ['quantity' => ["Only {$available} unit(s) available in stock."]],
            ], 422);
        }

        if ($existing) {
            $existing->update(['quantity' => $newQuantity]);
        } else {
            Cart::create([
                'user_id' => $request->user()->id,
                'session_id' => 'api-user-'.$request->user()->id,
                'product_id' => $product->id,
                'product_variant_id' => $variant?->id,
                'quantity' => $quantity,
            ]);
        }

        return $this->cartResponse($request, 'Product added to cart.', 201);
    }

    public function updateCartQuantity(Request $request, int $cartId): JsonResponse
    {
        $validated = $request->validate(['quantity' => ['required', 'integer', 'min:1', 'max:999']]);
        $cart = Cart::where('user_id', $request->user()->id)
            ->with(['product', 'productVariant'])
            ->find($cartId);

        if (! $cart || ! $cart->product) {
            return response()->json(['success' => false, 'message' => 'Cart item not found.'], 404);
        }

        $available = $cart->product->availableStock($cart->productVariant);
        if ($validated['quantity'] > $available) {
            return response()->json([
                'success' => false,
                'message' => "Only {$available} unit(s) available in stock.",
                'errors' => ['quantity' => ["Only {$available} unit(s) available in stock."]],
            ], 422);
        }

        $cart->update(['quantity' => $validated['quantity']]);

        return $this->cartResponse($request, 'Cart quantity updated successfully.');
    }

    public function removeFromCart(Request $request, int $cartId): JsonResponse
    {
        $deleted = Cart::where('user_id', $request->user()->id)->whereKey($cartId)->delete();
        if (! $deleted) {
            return response()->json(['success' => false, 'message' => 'Cart item not found.'], 404);
        }

        return $this->cartResponse($request, 'Product removed from cart.');
    }

    public function clearCart(Request $request): JsonResponse
    {
        Cart::where('user_id', $request->user()->id)->delete();

        return $this->cartResponse($request, 'Cart cleared successfully.');
    }

    protected function cartResponse(Request $request, string $message, int $status = 200): JsonResponse
    {
        $items = Cart::where('user_id', $request->user()->id)
            ->with([
                'product' => fn ($query) => $query->with(['brand', 'categories', 'images', 'activeOffer']),
                'productVariant',
            ])
            ->oldest()
            ->get()
            ->filter(fn (Cart $item): bool => $item->product !== null)
            ->values();

        $formattedItems = $items->map(function (Cart $item): array {
            $variant = $item->productVariant;
            $unitPrice = $item->unitPrice();

            return [
                'cart_id' => $item->id,
                'product_id' => $item->product_id,
                'variant_id' => $item->product_variant_id,
                'name' => $item->product->name,
                'slug' => $item->product->slug,
                'sku' => $variant?->sku ?: $item->product->sku,
                'image' => getImage($variant?->image ?: $item->product->main_image),
                'variant' => $variant ? [
                    'id' => $variant->id,
                    'name' => $variant->name,
                    'sku' => $variant->sku,
                ] : null,
                'quantity' => $item->quantity,
                'available_stock' => $item->product->availableStock($variant),
                'unit_price' => $unitPrice,
                'line_total' => round($unitPrice * $item->quantity, 2),
            ];
        })->values();

        $subtotal = round((float) $formattedItems->sum('line_total'), 2);
        $freeShippingThreshold = 1499.0;
        $shippingCharge = 0.0;

        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => [
                'theme_name' => $this->currentTheme($request),
                'currency' => 'INR',
                'item_count' => $formattedItems->count(),
                'total_quantity' => (int) $formattedItems->sum('quantity'),
                'items' => $formattedItems,
                'price_details' => [
                    'subtotal' => $subtotal,
                    'shipping_charge' => $shippingCharge,
                    'discount' => 0.0,
                    'total' => round($subtotal + $shippingCharge, 2),
                    'free_shipping_threshold' => $freeShippingThreshold,
                    'free_shipping_unlocked' => $subtotal >= $freeShippingThreshold,
                    'amount_until_free_shipping' => round(max(0, $freeShippingThreshold - $subtotal), 2),
                ],
            ],
        ], $status);
    }

    protected function formatCategory(Category $category): array
    {
        return [
            'id' => $category->id,
            'parent_id' => $category->parent_id,
            'name' => $category->name,
            'slug' => $category->slug,
            'description' => $category->description,
            'image' => $category->categoryImage(),
            'icon' => $category->categoryIcon(),
            'header_banner' => $category->categoryHeaderBanner(),
            'is_featured' => (bool) $category->is_featured,
            'products_count' => (int) ($category->products_count ?? $category->products()->visibleInCatalog()->count()),
            'children' => $category->relationLoaded('allSubcategories')
                ? $category->allSubcategories->map(fn (Category $child): array => $this->formatCategory($child))->values()
                : [],
        ];
    }

    protected function currentTheme(Request $request): string
    {
        return (string) ($request->attributes->get('theme_name') ?? app(ThemeContext::class)->current());
    }

    protected function mergeFullNameIfProvided(Request $request): void
    {
        if ($request->filled('name')) {
            return;
        }

        $first = trim((string) $request->input('first_name', $request->input('firstname', '')));
        $last = trim((string) $request->input('last_name', $request->input('lastname', '')));
        $combined = trim("{$first} {$last}");

        if ($combined !== '') {
            $request->merge(['name' => $combined]);
        }
    }

    protected function formatUser(User $user): array
    {
        return [
            'id' => $user->id,
            'theme_name' => $user->theme_slug,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'default_shipping_address' => $user->default_shipping_address,
            'created_at' => $user->created_at?->toISOString(),
            'updated_at' => $user->updated_at?->toISOString(),
        ];
    }

    protected function formatProductSummary(Product $product): array
    {
        return [
            'id' => $product->id,
            'theme_name' => $product->theme_slug,
            'name' => $product->name,
            'slug' => $product->slug,
            'sku' => $product->sku,
            'product_type' => $product->product_type,
            'regular_price' => (float) $product->regular_price,
            'sale_price' => $product->sale_price !== null ? (float) $product->sale_price : null,
            'effective_price' => $product->effectivePrice(),
            'on_sale' => $product->isOnSale(),
            'in_stock' => $product->availableStock(),
            'is_featured' => (bool) $product->is_featured,
            'main_image' => $product->mainImage(),
            'brand' => $product->brand ? [
                'id' => $product->brand->id,
                'name' => $product->brand->name,
                'slug' => $product->brand->slug,
            ] : null,
            'categories' => $product->categories->map(fn ($category): array => [
                'id' => $category->id,
                'name' => $category->name,
                'slug' => $category->slug,
            ])->values(),
            'reviews_count' => (int) ($product->reviews_count ?? 0),
            'reviews_avg_rating' => $product->reviews_avg_rating !== null ? round((float) $product->reviews_avg_rating, 2) : null,
        ];
    }

    protected function formatProductDetail(Product $product): array
    {
        $images = $product->images->map(fn ($image): array => [
            'id' => $image->id,
            'url' => $image->full_url,
            'sort_order' => $image->sort_order,
        ])->values();
        if ($images->isEmpty() && filled($product->main_image)) {
            $images->push(['id' => null, 'url' => $product->mainImage(), 'sort_order' => 0]);
        }

        return array_merge($this->formatProductSummary($product), [
            'summary' => $product->summary,
            'description' => $product->description,
            'extra_descriptions' => $product->extra_descriptions,
            'specifications' => $product->specifications,
            'images' => $images,
            'variants' => $product->productVariants->map(fn ($variant): array => [
                'id' => $variant->id,
                'sku' => $variant->sku,
                'name' => $variant->name ?? $variant->title ?? null,
                'regular_price' => (float) $variant->regular_price,
                'sale_price' => $variant->sale_price !== null ? (float) $variant->sale_price : null,
                'effective_price' => $product->effectivePrice($variant),
                'in_stock' => $product->availableStock($variant),
                'is_published' => (bool) $variant->is_published,
            ])->values(),
        ]);
    }
}
