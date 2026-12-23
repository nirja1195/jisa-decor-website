<?php

namespace App\Http\Controllers\Admin\Cms;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\HomeSection;
use App\Services\CmsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeSectionController extends Controller
{
    public function index(): View
    {
        $sections = HomeSection::orderBy('sort_order')->orderBy('id')->get();

        return view('admin.cms.home_sections.index', compact('sections'));
    }

    public function edit(HomeSection $homeSection): View
    {
        $categories = Category::where('is_active', true)->orderBy('sort_order')->orderBy('name')->get();

        return view('admin.cms.home_sections.edit', [
            'section' => $homeSection,
            'categories' => $categories,
        ]);
    }

    public function update(Request $request, HomeSection $homeSection): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'eyebrow' => ['nullable', 'string', 'max:255'],
            'title' => ['nullable', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'button_text' => ['nullable', 'string', 'max:120'],
            'button_url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:6144'],
            'secondary_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:6144'],
            'slide_image_files.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:6144'],
            'cat_image_files.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:6144'],
        ]);

        $imagePath = $homeSection->image_path;
        if ($request->boolean('remove_image') && !$request->hasFile('image')) {
            $imagePath = null;
        } elseif ($request->hasFile('image')) {
            $imagePath = CmsService::uploadMedia($request->file('image'), 'home', $homeSection->section_key);
        }

        $secondaryPath = $homeSection->secondary_image_path;
        if ($request->boolean('remove_secondary_image') && !$request->hasFile('secondary_image')) {
            $secondaryPath = null;
        } elseif ($request->hasFile('secondary_image')) {
            $secondaryPath = CmsService::uploadMedia($request->file('secondary_image'), 'home', $homeSection->section_key . '-sec');
        }

        $items = $this->buildItemsPayload($request, $homeSection);

        $homeSection->update([
            'name' => $validated['name'],
            'eyebrow' => $validated['eyebrow'] ?? null,
            'title' => $validated['title'] ?? null,
            'subtitle' => $validated['subtitle'] ?? null,
            'description' => $validated['description'] ?? null,
            'button_text' => $validated['button_text'] ?? null,
            'button_url' => $validated['button_url'] ?? null,
            'image_path' => $imagePath,
            'secondary_image_path' => $secondaryPath,
            'items' => $items,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active'),
        ]);

        CmsService::clearCache();

        return redirect()
            ->route('admin.cms.home-sections.edit', $homeSection)
            ->with('success', 'Section "' . $homeSection->name . '" updated successfully.');
    }

    public function toggle(HomeSection $homeSection): RedirectResponse
    {
        $homeSection->update(['is_active' => !$homeSection->is_active]);
        CmsService::clearCache();

        return back()->with('success', 'Section visibility updated.');
    }

    public function reorder(Request $request): RedirectResponse
    {
        $request->validate([
            'section_id' => ['required', 'integer', 'exists:home_sections,id'],
            'direction' => ['required', 'in:up,down'],
        ]);

        $sections = HomeSection::orderBy('sort_order')->orderBy('id')->get()->values();
        $index = $sections->search(fn ($s) => $s->id === (int) $request->input('section_id'));

        if ($index !== false) {
            $swapIndex = $request->input('direction') === 'up' ? $index - 1 : $index + 1;
            if (isset($sections[$swapIndex])) {
                $temp = $sections[$index];
                $sections[$index] = $sections[$swapIndex];
                $sections[$swapIndex] = $temp;

                foreach ($sections as $pos => $sec) {
                    $sec->update(['sort_order' => $pos + 1]);
                }
                CmsService::clearCache();
            }
        }

        return back()->with('success', 'Section order updated.');
    }

    private function buildItemsPayload(Request $request, HomeSection $section): mixed
    {
        return match ($section->section_key) {
            'discover_collection' => $this->parseDiscoverSlides($request),
            'explore_categories' => $this->parseExploreCategories($request),
            'about_jisa' => $this->parseAboutStats($request),
            'why_choose_us' => $this->parseWhyChooseFeatures($request),
            'download_catalogue' => $this->parseCatalogueFeatures($request),
            default => $section->items,
        };
    }

    private function parseDiscoverSlides(Request $request): array
    {
        $existingImages = $request->input('slide_image_existing', []);
        $alts = $request->input('slide_alt', []);
        $positions = $request->input('slide_position', []);
        $actives = $request->input('slide_active', []);
        $files = $request->file('slide_image_files', []);

        $slides = [];
        foreach ($alts as $idx => $alt) {
            $img = trim((string) ($existingImages[$idx] ?? ''));
            if (isset($files[$idx]) && $files[$idx]?->isValid()) {
                $img = CmsService::uploadMedia($files[$idx], 'home/discover', 'discover-' . ($idx + 1));
            }
            if ($img === '') {
                continue;
            }
            $slides[] = [
                'image' => $img,
                'alt' => trim((string) $alt) ?: 'Jisa Decor Collection',
                'position' => trim((string) ($positions[$idx] ?? '')) ?: 'center center',
                'is_active' => isset($actives[$idx]) && (string) $actives[$idx] === '1',
            ];
        }

        return $slides;
    }

    private function parseExploreCategories(Request $request): array
    {
        $titles = $request->input('cat_title', []);
        $slugs = $request->input('cat_slug', []);
        $existingImages = $request->input('cat_image_existing', []);
        $alts = $request->input('cat_alt', []);
        $positions = $request->input('cat_position', []);
        $actives = $request->input('cat_active', []);
        $files = $request->file('cat_image_files', []);

        $cards = [];
        foreach ($titles as $idx => $title) {
            $title = trim((string) $title);
            $slug = trim((string) ($slugs[$idx] ?? ''));
            if ($title === '' || $slug === '') {
                continue;
            }
            $img = trim((string) ($existingImages[$idx] ?? ''));
            if (isset($files[$idx]) && $files[$idx]?->isValid()) {
                $img = CmsService::uploadMedia($files[$idx], 'home/explore', 'explore-' . ($idx + 1));
            }
            $cards[] = [
                'title' => $title,
                'slug' => $slug,
                'image' => $img ?: 'assets/images/categories/explore-bedroom-showroom.jpg',
                'alt' => trim((string) ($alts[$idx] ?? '')) ?: $title,
                'position' => trim((string) ($positions[$idx] ?? '')),
                'is_active' => isset($actives[$idx]) && (string) $actives[$idx] === '1',
            ];
        }

        return $cards;
    }

    private function parseAboutStats(Request $request): array
    {
        $icons = $request->input('strip_icon', []);
        $nums = $request->input('strip_num', []);
        $titles = $request->input('strip_title', []);
        $actives = $request->input('strip_active', []);

        $strip = [];
        foreach ($titles as $idx => $title) {
            $title = trim((string) $title);
            if ($title === '') {
                continue;
            }
            $strip[] = [
                'icon' => trim((string) ($icons[$idx] ?? 'factory')) ?: 'factory',
                'num' => trim((string) ($nums[$idx] ?? '')),
                'title' => $title,
                'is_active' => isset($actives[$idx]) && (string) $actives[$idx] === '1',
            ];
        }

        return [
            'staff_count' => trim((string) $request->input('staff_count', '150+')),
            'staff_label' => trim((string) $request->input('staff_label', 'Staff Members')),
            'experience_count' => trim((string) $request->input('experience_count', '21+')),
            'experience_label' => trim((string) $request->input('experience_label', 'Years Experience')),
            'strip' => $strip,
        ];
    }

    private function parseWhyChooseFeatures(Request $request): array
    {
        $icons = $request->input('feat_icon', []);
        $titles = $request->input('feat_title', []);
        $descs = $request->input('feat_desc', []);
        $actives = $request->input('feat_active', []);

        $items = [];
        foreach ($titles as $idx => $title) {
            $title = trim((string) $title);
            if ($title === '') {
                continue;
            }
            $items[] = [
                'icon' => trim((string) ($icons[$idx] ?? 'award')) ?: 'award',
                'title' => $title,
                'description' => trim((string) ($descs[$idx] ?? '')),
                'is_active' => isset($actives[$idx]) && (string) $actives[$idx] === '1',
            ];
        }

        return $items;
    }

    private function parseCatalogueFeatures(Request $request): array
    {
        $icons = $request->input('cat_feat_icon', []);
        $titles = $request->input('cat_feat_title', []);
        $actives = $request->input('cat_feat_active', []);

        $items = [];
        foreach ($titles as $idx => $title) {
            $title = trim((string) $title);
            if ($title === '') {
                continue;
            }
            $items[] = [
                'icon' => trim((string) ($icons[$idx] ?? 'book')) ?: 'book',
                'title' => $title,
                'is_active' => isset($actives[$idx]) && (string) $actives[$idx] === '1',
            ];
        }

        return $items;
    }
}
