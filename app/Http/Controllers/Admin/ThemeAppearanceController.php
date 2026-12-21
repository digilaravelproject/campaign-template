<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ThemeCustomization;
use App\Services\ThemeCustomizerService;
use App\Support\ThemeRegistry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ThemeAppearanceController extends Controller
{
    public function __construct(
        protected ThemeCustomizerService $customizer
    ) {
    }

    public function themes(): View
    {
        $themes = ThemeRegistry::themes();

        $customizedCounts = ThemeCustomization::query()
            ->selectRaw('theme, count(*) as total')
            ->groupBy('theme')
            ->pluck('total', 'theme')
            ->all();

        return view('admin.appearance.themes', [
            'pageTitle' => 'Theme',
            'themes' => $themes,
            'customizedCounts' => $customizedCounts,
        ]);
    }

    public function customize(string $theme, string $page = 'home'): View
    {
        $themeMeta = ThemeRegistry::get($theme);
        if (!ThemeRegistry::hasPage($theme, $page)) {
            $page = 'home';
        }
        $pageMeta = ThemeRegistry::pageMeta($theme, $page);

        $globalPayload = ThemeCustomization::getPayload($theme, 'global');
        $pagePayload = ThemeCustomization::getPayload($theme, $page);

        $customSectionTemplates = [];
        foreach (ThemeCustomizerService::CUSTOM_SECTION_TYPES as $type => $meta) {
            $customSectionTemplates[$type] = [
                'label' => $meta['label'],
                'icon' => $meta['icon'],
                'html' => ThemeCustomizerService::customSectionTemplateHtml($type, '__SEC_ID__', $meta['label'], $theme),
            ];
        }

        return view('admin.appearance.customize', [
            'pageTitle' => $pageMeta['label'],
            'theme' => $theme,
            'themeMeta' => $themeMeta,
            'allThemes' => ThemeRegistry::themes(),
            'pageSlug' => $page,
            'pageMeta' => $pageMeta,
            'globalPayload' => $globalPayload,
            'pagePayload' => $pagePayload,
            'customSectionTemplates' => $customSectionTemplates,
        ]);
    }

    public function document(Request $request, string $theme, string $page = 'home'): Response
    {
        ThemeRegistry::get($theme);
        ThemeRegistry::pageMeta($theme, $page);

        $rawHtml = ThemeRegistry::renderRawPageHtml($theme, $page, $request);
        $isLivePreview = $request->query('mode') === 'preview';

        // If previewing an unsaved draft token, temporarily swap payloads in memory
        $draftKey = (string) $request->query('draft', '');
        if ($draftKey !== '') {
            $draft = Cache::get('tc_draft_' . $draftKey);
            if (is_array($draft) && ($draft['theme'] ?? '') === $theme && ($draft['page'] ?? '') === $page) {
                $html = $this->applyInMemoryDraft($rawHtml, $theme, $page, $draft, !$isLivePreview);
                return response($html, 200, ['Content-Type' => 'text/html; charset=UTF-8']);
            }
        }

        $html = $this->customizer->applyToHtml($rawHtml, $theme, $page, !$isLivePreview);

        return response($html, 200, ['Content-Type' => 'text/html; charset=UTF-8']);
    }

    public function previewDraft(Request $request, string $theme, string $page = 'home'): JsonResponse
    {
        ThemeRegistry::get($theme);
        ThemeRegistry::pageMeta($theme, $page);

        $token = Str::random(24);
        Cache::put('tc_draft_' . $token, [
            'theme' => $theme,
            'page' => $page,
            'global' => $request->input('global', []),
            'page_data' => $request->input('page_data', []),
        ], now()->addMinutes(20));

        return response()->json([
            'ok' => true,
            'url' => route('admin.appearance.document', [
                'theme' => $theme,
                'page' => $page,
                'mode' => 'preview',
                'draft' => $token,
            ]),
        ]);
    }

    public function publish(Request $request, string $theme, string $page = 'home'): JsonResponse
    {
        ThemeRegistry::get($theme);
        ThemeRegistry::pageMeta($theme, $page);

        $validated = $request->validate([
            'global' => ['nullable', 'array'],
            'page_data' => ['nullable', 'array'],
        ]);

        $adminId = auth('admin')->id();

        if (is_array($validated['global'] ?? null)) {
            $existingGlobal = ThemeCustomization::getPayload($theme, 'global');
            $mergedGlobal = array_merge($existingGlobal, $validated['global']);
            ThemeCustomization::savePayload($theme, 'global', $mergedGlobal, $adminId);
        }

        if (is_array($validated['page_data'] ?? null)) {
            ThemeCustomization::savePayload($theme, $page, $validated['page_data'], $adminId);
        }

        return response()->json([
            'ok' => true,
            'message' => 'Changes published successfully.',
        ]);
    }

    public function resetPage(Request $request, string $theme, string $page = 'home'): JsonResponse
    {
        ThemeRegistry::get($theme);
        ThemeRegistry::pageMeta($theme, $page);

        ThemeCustomization::query()
            ->where('theme', $theme)
            ->where('page_slug', $page)
            ->delete();
        Cache::forget(ThemeCustomization::cacheKey($theme, $page));

        if ($request->boolean('reset_global')) {
            ThemeCustomization::query()
                ->where('theme', $theme)
                ->where('page_slug', 'global')
                ->delete();
            Cache::forget(ThemeCustomization::cacheKey($theme, 'global'));
        }

        return response()->json([
            'ok' => true,
            'message' => 'Page reset to default template.',
        ]);
    }

    public function uploadImage(Request $request, string $theme): JsonResponse
    {
        ThemeRegistry::get($theme);

        $request->validate([
            'image' => ['required', 'file', 'mimes:jpeg,jpg,png,webp,gif,svg', 'max:5120'],
        ]);

        $file = $request->file('image');
        $dir = public_path('uploads/themes/' . $theme);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $ext = strtolower($file->getClientOriginalExtension() ?: 'png');
        $base = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'photo';
        $filename = date('Ymd_His') . '_' . Str::random(8) . '_' . substr($base, 0, 40) . '.' . $ext;
        $file->move($dir, $filename);

        return response()->json([
            'ok' => true,
            'url' => asset('uploads/themes/' . $theme . '/' . $filename),
        ]);
    }

    protected function applyInMemoryDraft(string $rawHtml, string $theme, string $page, array $draft, bool $isEditor): string
    {
        $global = is_array($draft['global'] ?? null) ? $draft['global'] : ThemeCustomization::getPayload($theme, 'global');
        $pageData = is_array($draft['page_data'] ?? null) ? $draft['page_data'] : ThemeCustomization::getPayload($theme, $page);

        return $this->customizer->applyToHtml($rawHtml, $theme, $page, $isEditor, $global, $pageData);
    }
}
