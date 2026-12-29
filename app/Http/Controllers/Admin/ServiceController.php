<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Service;
use App\Services\MediaUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function __construct(protected MediaUploadService $media) {}

    public function index(): View
    {
        $page = Page::firstOrCreate(
            ['slug' => 'our-services'],
            [
                'title' => 'Our Services',
                'content' => '',
                'sections' => [
                    'brand_name' => 'KSHETRAM REALTY',
                    'subtitle' => 'PROCESS & GUIDANCE',
                    'tagline' => 'Understanding Every Opportunity. Navigating Every Step.',
                    'intro' => '',
                    'closing_heading' => 'BEYOND TRANSACTIONS. TOWARDS MEANINGFUL OPPORTUNITIES.',
                    'closing_text' => '',
                    'closing_tagline' => 'Every requirement has its own process. Every opportunity deserves the right guidance.',
                    'note_heading' => 'IMPORTANT NOTE',
                    'note_text' => '',
                    'background_color' => '#a86e33',
                ],
                'is_active' => true,
            ]
        );

        $services = Service::ordered()->get();

        return view('admin.services.index', [
            'pageTitle' => 'Our Services Manager',
            'page' => $page,
            'pageSections' => is_array($page->sections) ? $page->sections : [],
            'services' => $services,
        ]);
    }

    public function updatePage(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:1000'],
            'brand_name' => ['nullable', 'string', 'max:180'],
            'subtitle' => ['nullable', 'string', 'max:180'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'intro' => ['nullable', 'string', 'max:5000'],
            'closing_heading' => ['nullable', 'string', 'max:255'],
            'closing_text' => ['nullable', 'string', 'max:5000'],
            'closing_tagline' => ['nullable', 'string', 'max:255'],
            'note_heading' => ['nullable', 'string', 'max:180'],
            'note_text' => ['nullable', 'string', 'max:5000'],
            'background_color' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ]);

        try {
            $sections = [
                'brand_name' => $validated['brand_name'] ?? 'KSHETRAM REALTY',
                'subtitle' => $validated['subtitle'] ?? 'PROCESS & GUIDANCE',
                'tagline' => $validated['tagline'] ?? '',
                'intro' => $validated['intro'] ?? '',
                'closing_heading' => $validated['closing_heading'] ?? '',
                'closing_text' => $validated['closing_text'] ?? '',
                'closing_tagline' => $validated['closing_tagline'] ?? '',
                'note_heading' => $validated['note_heading'] ?? 'IMPORTANT NOTE',
                'note_text' => $validated['note_text'] ?? '',
                'background_color' => $validated['background_color'] ?? '#a86e33',
            ];

            Page::updateOrCreate(
                ['slug' => 'our-services'],
                [
                    'title' => $validated['title'],
                    'content' => $validated['intro'] ?? '',
                    'sections' => $sections,
                    'meta_title' => $validated['meta_title'] ?? null,
                    'meta_description' => $validated['meta_description'] ?? null,
                    'is_active' => $request->boolean('is_active', false),
                ]
            );

            return back()->with('success', 'Our Services page settings updated.');
        } catch (\Throwable $e) {
            Log::error('Services page update failed', ['error' => $e->getMessage()]);

            return back()->withInput()->with('error', 'Could not update page settings.');
        }
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'number_label' => ['nullable', 'string', 'max:20'],
            'title' => ['required', 'string', 'max:180'],
            'short_description' => ['nullable', 'string', 'max:2000'],
            'nature_of_business' => ['nullable', 'string', 'max:3000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'step_titles' => ['nullable', 'array'],
            'step_titles.*' => ['nullable', 'string', 'max:255'],
            'step_descriptions' => ['nullable', 'array'],
            'step_descriptions.*' => ['nullable', 'string', 'max:3000'],
        ]);

        $imagePath = null;

        try {
            if ($request->hasFile('image_file')) {
                $imagePath = $this->media->storePublicFile($request->file('image_file'), 'services');
            }

            Service::create([
                'number_label' => $validated['number_label'] ?? null,
                'title' => $validated['title'],
                'slug' => $this->media->resolveUniqueSlug(Service::class, $validated['title']),
                'short_description' => $validated['short_description'] ?? null,
                'nature_of_business' => $validated['nature_of_business'] ?? null,
                'process_steps' => $this->parseProcessSteps($request),
                'image' => $imagePath,
                'sort_order' => (int) ($validated['sort_order'] ?? (Service::max('sort_order') + 1)),
                'is_active' => $request->boolean('is_active', true),
            ]);

            return back()->with('success', 'Service added successfully.');
        } catch (\Throwable $e) {
            $this->media->deletePublicFile($imagePath);
            Log::error('Service create failed', ['error' => $e->getMessage()]);

            return back()->withInput()->with('error', 'Could not add service.');
        }
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $validated = $request->validate([
            'number_label' => ['nullable', 'string', 'max:20'],
            'title' => ['required', 'string', 'max:180'],
            'short_description' => ['nullable', 'string', 'max:2000'],
            'nature_of_business' => ['nullable', 'string', 'max:3000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'remove_image' => ['nullable', 'boolean'],
            'step_titles' => ['nullable', 'array'],
            'step_titles.*' => ['nullable', 'string', 'max:255'],
            'step_descriptions' => ['nullable', 'array'],
            'step_descriptions.*' => ['nullable', 'string', 'max:3000'],
        ]);

        $newImagePath = null;
        $oldImagePath = $service->image;

        try {
            $data = [
                'number_label' => $validated['number_label'] ?? null,
                'title' => $validated['title'],
                'short_description' => $validated['short_description'] ?? null,
                'nature_of_business' => $validated['nature_of_business'] ?? null,
                'process_steps' => $this->parseProcessSteps($request),
                'sort_order' => (int) ($validated['sort_order'] ?? $service->sort_order),
                'is_active' => $request->boolean('is_active', false),
            ];

            if ($request->hasFile('image_file')) {
                $newImagePath = $data['image'] = $this->media->storePublicFile($request->file('image_file'), 'services');
            } elseif ($request->boolean('remove_image')) {
                $data['image'] = null;
            }

            $service->update($data);

            if (($newImagePath || $request->boolean('remove_image')) && $oldImagePath && $oldImagePath !== $newImagePath) {
                $this->media->deletePublicFile($oldImagePath);
            }

            return back()->with('success', 'Service updated successfully.');
        } catch (\Throwable $e) {
            $this->media->deletePublicFile($newImagePath);
            Log::error('Service update failed', ['service_id' => $service->id, 'error' => $e->getMessage()]);

            return back()->withInput()->with('error', 'Could not update service.');
        }
    }

    public function toggle(Service $service): RedirectResponse
    {
        try {
            $service->update(['is_active' => ! $service->is_active]);

            return back()->with('success', $service->is_active ? 'Service enabled.' : 'Service hidden.');
        } catch (\Throwable $e) {
            Log::error('Service toggle failed', ['service_id' => $service->id, 'error' => $e->getMessage()]);

            return back()->with('error', 'Could not update service status.');
        }
    }

    public function destroy(Service $service): RedirectResponse
    {
        try {
            $oldImage = $service->image;
            $service->delete();
            $this->media->deletePublicFile($oldImage);

            return back()->with('success', 'Service deleted.');
        } catch (\Throwable $e) {
            Log::error('Service delete failed', ['service_id' => $service->id, 'error' => $e->getMessage()]);

            return back()->with('error', 'Could not delete service.');
        }
    }

    /**
     * @return array<int, array{title: string, description: string}>
     */
    private function parseProcessSteps(Request $request): array
    {
        $titles = (array) $request->input('step_titles', []);
        $descriptions = (array) $request->input('step_descriptions', []);
        $steps = [];

        $count = max(count($titles), count($descriptions));
        for ($i = 0; $i < $count; $i++) {
            $title = trim((string) ($titles[$i] ?? ''));
            $description = trim((string) ($descriptions[$i] ?? ''));

            if ($title === '' && $description === '') {
                continue;
            }

            $steps[] = [
                'title' => $title,
                'description' => $description,
            ];
        }

        return $steps;
    }
}
