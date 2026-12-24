<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\ThemeWelcomeMail;
use App\Models\Product;
use App\Models\User;
use App\Models\UserApiToken;
use App\Support\ThemeContext;
use App\Support\ThemeRegistry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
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

    public function products(Request $request): JsonResponse
    {
        $themeName = $this->currentTheme($request);

        $query = Product::visibleInCatalog()
            ->with(['brand', 'categories', 'images', 'activeOffer', 'productVariants'])
            ->withCount('reviews')
            ->withAvg('reviews', 'rating');

        if ($search = trim((string) $request->query('search', ''))) {
            $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $search);
            $query->where(function ($q) use ($escaped) {
                $q->where('name', 'like', "%{$escaped}%")
                    ->orWhere('summary', 'like', "%{$escaped}%")
                    ->orWhere('sku', 'like', "%{$escaped}%");
            });
        }

        if ($categorySlug = trim((string) $request->query('category', ''))) {
            $query->whereHas('categories', fn ($q) => $q->where('slug', $categorySlug));
        }

        if ($brandSlug = trim((string) $request->query('brand', ''))) {
            $query->whereHas('brand', fn ($q) => $q->where('slug', $brandSlug));
        }

        if ($request->filled('min_price')) {
            $query->where('regular_price', '>=', (float) $request->query('min_price'));
        }

        if ($request->filled('max_price')) {
            $query->where('regular_price', '<=', (float) $request->query('max_price'));
        }

        match ($request->query('sort_by', 'latest')) {
            'price_asc' => $query->orderByRaw('COALESCE(sale_price, regular_price) ASC'),
            'price_desc' => $query->orderByRaw('COALESCE(sale_price, regular_price) DESC'),
            'rating' => $query->orderByDesc('reviews_avg_rating'),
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
        return array_merge($this->formatProductSummary($product), [
            'summary' => $product->summary,
            'description' => $product->description,
            'extra_descriptions' => $product->extra_descriptions,
            'specifications' => $product->specifications,
            'images' => $product->images->map(fn ($image): array => [
                'id' => $image->id,
                'url' => getImage($image->image_path ?? $image->image ?? $image->path ?? ''),
                'sort_order' => $image->sort_order,
            ])->values(),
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
