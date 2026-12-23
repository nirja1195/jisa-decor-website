<?php

namespace App\Http\Controllers\Admin\Cms;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\CmsPage;
use App\Models\CmsPageSection;
use App\Models\SiteSetting;
use App\Services\CmsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function index(): View
    {
        $pages = CmsPage::withCount([
            'sections',
            'sections as active_sections_count' => fn ($q) => $q->where('is_active', true),
        ])->orderBy('sort_order')->orderBy('id')->get();

        return view('admin.cms.pages.index', compact('pages'));
    }

    public function show(CmsPage $cmsPage): View
    {
        $cmsPage->load(['sections' => fn ($q) => $q->orderBy('sort_order')->orderBy('id')]);

        return view('admin.cms.pages.show', [
            'page' => $cmsPage,
        ]);
    }

    public function updatePage(Request $request, CmsPage $cmsPage): RedirectResponse
    {
        $validated = $request->validate([
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:1000'],
            'meta_keywords' => ['nullable', 'string', 'max:1000'],
        ]);

        $cmsPage->update([
            'meta_title' => $validated['meta_title'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
            'meta_keywords' => $validated['meta_keywords'] ?? null,
        ]);

        // Keep seo_default_* synced if global page updated
        if ($cmsPage->slug === 'global') {
            SiteSetting::setValue('seo_default_title', (string) ($validated['meta_title'] ?? ''), 'seo');
            SiteSetting::setValue('seo_default_description', (string) ($validated['meta_description'] ?? ''), 'seo');
            SiteSetting::setValue('seo_default_keywords', (string) ($validated['meta_keywords'] ?? ''), 'seo');
        }

        CmsService::clearCache();

        return back()->with('success', 'SEO settings for "' . $cmsPage->name . '" saved successfully.');
    }

    public function editSection(CmsPage $cmsPage, CmsPageSection $section): View
    {
        abort_unless($section->cms_page_id === $cmsPage->id, 404);

        $categories = Category::where('is_active', true)->orderBy('sort_order')->orderBy('name')->get();

        return view('admin.cms.pages.section_edit', [
            'page' => $cmsPage,
            'section' => $section,
            'categories' => $categories,
        ]);
    }

    public function updateSection(Request $request, CmsPage $cmsPage, CmsPageSection $section): RedirectResponse
    {
        abort_unless($section->cms_page_id === $cmsPage->id, 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'eyebrow' => ['nullable', 'string', 'max:255'],
            'title' => ['nullable', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'button_text' => ['nullable', 'string', 'max:120'],
            'button_url' => ['nullable', 'string', 'max:255'],
            'secondary_button_text' => ['nullable', 'string', 'max:120'],
            'secondary_button_url' => ['nullable', 'string', 'max:255'],
            'image_path' => ['nullable', 'string', 'max:255'],
            'mobile_image_path' => ['nullable', 'string', 'max:255'],
            'secondary_image_path' => ['nullable', 'string', 'max:255'],
            'video_path' => ['nullable', 'string', 'max:255'],
            'image_alt' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:20480'],
            'mobile_image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:20480'],
            'secondary_image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:20480'],
            'video_file' => ['nullable', 'file', 'mimes:mp4,webm,ogg', 'max:51200'],
            'slide_image_files.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:20480'],
            'cat_image_files.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:20480'],
        ]);

        $cfg = CmsService::sectionEditorConfig($section->section_key);
        $mediaCfg = $cfg['media'] ?? [];
        $contentCfg = $cfg['content'] ?? [];
        $folder = 'pages/' . $cmsPage->slug;

        $altVal = !empty($cfg['image_alt']) ? ($validated['image_alt'] ?? null) : $section->image_alt;
        $imagePath = isset($mediaCfg['image'])
            ? $this->resolveMediaField($request, 'image_path', 'image_file', 'remove_image', $section->image_path, $folder, $section->section_key, $altVal)
            : $section->image_path;
        $mobileImagePath = isset($mediaCfg['mobile_image'])
            ? $this->resolveMediaField($request, 'mobile_image_path', 'mobile_image_file', 'remove_mobile_image', $section->mobile_image_path, $folder, $section->section_key . '-mobile', $altVal)
            : $section->mobile_image_path;
        $secondaryImagePath = isset($mediaCfg['secondary_image'])
            ? $this->resolveMediaField($request, 'secondary_image_path', 'secondary_image_file', 'remove_secondary_image', $section->secondary_image_path, $folder, $section->section_key . '-sec', $altVal)
            : $section->secondary_image_path;
        $videoPath = isset($mediaCfg['video'])
            ? $this->resolveMediaField($request, 'video_path', 'video_file', 'remove_video', $section->video_path, $folder, $section->section_key . '-video')
            : $section->video_path;

        $settings = $this->parseSectionSettings($request, $section);
        $items = $this->parseSectionItems($request, $section, $folder);

        $section->update([
            'name' => $validated['name'],
            'eyebrow' => isset($contentCfg['eyebrow']) ? ($validated['eyebrow'] ?? null) : $section->eyebrow,
            'title' => isset($contentCfg['title']) ? ($validated['title'] ?? null) : $section->title,
            'subtitle' => isset($contentCfg['subtitle']) ? ($validated['subtitle'] ?? null) : $section->subtitle,
            'description' => isset($contentCfg['description']) ? ($validated['description'] ?? null) : $section->description,
            'button_text' => isset($contentCfg['button_text']) ? ($validated['button_text'] ?? null) : $section->button_text,
            'button_url' => isset($contentCfg['button_url']) ? ($validated['button_url'] ?? null) : $section->button_url,
            'secondary_button_text' => isset($contentCfg['secondary_button_text']) ? ($validated['secondary_button_text'] ?? null) : $section->secondary_button_text,
            'secondary_button_url' => isset($contentCfg['secondary_button_url']) ? ($validated['secondary_button_url'] ?? null) : $section->secondary_button_url,
            'image_path' => $imagePath,
            'mobile_image_path' => $mobileImagePath,
            'secondary_image_path' => $secondaryImagePath,
            'video_path' => $videoPath,
            'image_alt' => $altVal,
            'settings' => $settings,
            'items' => $items,
            'sort_order' => $validated['sort_order'] ?? $section->sort_order,
            'is_active' => $request->boolean('is_active'),
        ]);

        $this->syncLegacyTablesIfNeeded($cmsPage, $section->fresh());
        CmsService::clearCache();

        return redirect()
            ->route('admin.cms.pages.sections.edit', [$cmsPage, $section])
            ->with('success', 'Section "' . $section->name . '" updated successfully.');
    }

    public function toggleSection(CmsPage $cmsPage, CmsPageSection $section): RedirectResponse
    {
        abort_unless($section->cms_page_id === $cmsPage->id, 404);

        $section->update(['is_active' => !$section->is_active]);
        $this->syncLegacyTablesIfNeeded($cmsPage, $section->fresh());
        CmsService::clearCache();

        return back()->with('success', 'Section "' . $section->name . '" ' . ($section->is_active ? 'enabled' : 'disabled') . '.');
    }

    public function reorderSections(Request $request, CmsPage $cmsPage): RedirectResponse
    {
        $request->validate([
            'section_id' => ['required', 'integer', 'exists:cms_page_sections,id'],
            'direction' => ['required', 'in:up,down'],
        ]);

        $sections = $cmsPage->sections()->orderBy('sort_order')->orderBy('id')->get()->values();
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

        return back()->with('success', 'Section display order updated.');
    }

    public function previewSection(Request $request, CmsPage $cmsPage, CmsPageSection $section): JsonResponse
    {
        abort_unless($section->cms_page_id === $cmsPage->id, 404);

        $preview = clone $section;
        foreach (['name', 'eyebrow', 'title', 'subtitle', 'description', 'button_text', 'button_url', 'secondary_button_text', 'secondary_button_url', 'image_path', 'mobile_image_path', 'secondary_image_path', 'video_path', 'image_alt'] as $field) {
            if ($request->has($field)) {
                $preview->{$field} = $request->input($field);
            }
        }

        $html = view('admin.cms.pages.partials.section_preview', [
            'page' => $cmsPage,
            'section' => $preview,
        ])->render();

        return response()->json([
            'success' => true,
            'html' => $html,
        ]);
    }

    private function resolveMediaField(
        Request $request,
        string $pathInput,
        string $fileInput,
        string $removeFlag,
        ?string $currentPath,
        string $folder,
        string $prefix,
        ?string $altText = null
    ): ?string {
        if ($request->boolean($removeFlag) && !$request->hasFile($fileInput)) {
            return null;
        }
        if ($request->hasFile($fileInput)) {
            return CmsService::uploadMedia($request->file($fileInput), $folder, $prefix, $altText);
        }
        if ($request->has($pathInput)) {
            $val = trim((string) $request->input($pathInput));
            return $val !== '' ? $val : null;
        }

        return $currentPath;
    }

    private function parseSectionSettings(Request $request, CmsPageSection $section): ?array
    {
        $existing = $section->settings ?? [];
        $input = $request->input('sec_settings');
        if (!is_array($input)) {
            return $existing ?: null;
        }

        return array_merge($existing, $input);
    }

    private function parseSectionItems(Request $request, CmsPageSection $section, string $folder): mixed
    {
        return match ($section->section_key) {
            'discover_collection' => $this->parseDiscoverSlides($request, $folder),
            'explore_categories' => $this->parseExploreCategories($request, $folder),
            'about_jisa' => $this->parseAboutStats($request),
            'why_choose_us' => $this->parseWhyChooseFeatures($request),
            'download_catalogue' => $this->parseCatalogueFeatures($request),
            'about_mvv' => $this->parseSimpleCards($request, 'mvv'),
            'product_main' => $this->parseSimpleCards($request, 'badge'),
            'enquiry_benefits' => $this->parseSimpleCards($request, 'benefit'),
            'global_header' => $this->parseLinksList($request, 'nav'),
            'global_footer' => [
                'useful_links' => $this->parseLinksList($request, 'useful'),
                'category_links' => $this->parseLinksList($request, 'category'),
                'social_links' => $this->parseSocialLinks($request),
            ],
            default => $section->items,
        };
    }

    private function parseDiscoverSlides(Request $request, string $folder): array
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
                $img = CmsService::uploadMedia($files[$idx], $folder . '/discover', 'discover-' . ($idx + 1), (string) $alt);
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

    private function parseExploreCategories(Request $request, string $folder): array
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
                $img = CmsService::uploadMedia($files[$idx], $folder . '/explore', 'explore-' . ($idx + 1), $title);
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

    private function parseSimpleCards(Request $request, string $prefix): array
    {
        $icons = $request->input($prefix . '_icon', []);
        $titles = $request->input($prefix . '_title', []);
        $descs = $request->input($prefix . '_desc', []);
        $actives = $request->input($prefix . '_active', []);

        $rows = [];
        foreach ($titles as $idx => $title) {
            $title = trim((string) $title);
            if ($title === '') {
                continue;
            }
            $row = [
                'icon' => trim((string) ($icons[$idx] ?? 'default')) ?: 'default',
                'title' => $title,
                'is_active' => isset($actives[$idx]) && (string) $actives[$idx] === '1',
            ];
            if (array_key_exists($idx, $descs)) {
                $row['description'] = trim((string) ($descs[$idx] ?? ''));
            }
            $rows[] = $row;
        }

        return $rows;
    }

    private function parseLinksList(Request $request, string $prefix): array
    {
        $labels = $request->input($prefix . '_label', []);
        $urls = $request->input($prefix . '_url', []);
        $actives = $request->input($prefix . '_active', []);
        $rows = [];

        foreach ($labels as $idx => $label) {
            $label = trim((string) $label);
            $url = trim((string) ($urls[$idx] ?? ''));
            if ($label === '' || $url === '') {
                continue;
            }
            $rows[] = [
                'label' => $label,
                'url' => $url,
                'is_active' => isset($actives[$idx]) && (string) $actives[$idx] === '1',
            ];
        }

        return $rows;
    }

    private function parseSocialLinks(Request $request): array
    {
        $platforms = $request->input('social_platform', []);
        $labels = $request->input('social_label', []);
        $urls = $request->input('social_url', []);
        $actives = $request->input('social_active', []);
        $rows = [];

        foreach ($urls as $idx => $url) {
            $url = trim((string) $url);
            if ($url === '') {
                continue;
            }
            $rows[] = [
                'platform' => trim((string) ($platforms[$idx] ?? 'globe')) ?: 'globe',
                'label' => trim((string) ($labels[$idx] ?? 'Social')) ?: 'Social',
                'url' => $url,
                'is_active' => isset($actives[$idx]) && (string) $actives[$idx] === '1',
            ];
        }

        return $rows;
    }

    private function syncLegacyTablesIfNeeded(CmsPage $page, CmsPageSection $section): void
    {
        if ($page->slug === 'home') {
            \App\Models\HomeSection::where('section_key', $section->section_key)->update([
                'name' => $section->name,
                'eyebrow' => $section->eyebrow,
                'title' => $section->title,
                'subtitle' => $section->subtitle,
                'description' => $section->description,
                'button_text' => $section->button_text,
                'button_url' => $section->button_url,
                'image_path' => $section->image_path,
                'secondary_image_path' => $section->secondary_image_path,
                'items' => $section->items,
                'sort_order' => $section->sort_order,
                'is_active' => $section->is_active,
            ]);
        }

        // Keep key SiteSettings synced when global/contact sections update
        if ($page->slug === 'contact' && $section->section_key === 'contact_info_cards') {
            $st = $section->settings ?? [];
            SiteSetting::setValue('contact_phone', (string) ($st['phone'] ?? ''), 'contact');
            SiteSetting::setValue('contact_phone_href', (string) ($st['phone_href'] ?? ''), 'contact');
            SiteSetting::setValue('contact_email', (string) ($st['email'] ?? ''), 'contact');
            SiteSetting::setValue('contact_address', (string) ($st['address'] ?? ''), 'contact');
            SiteSetting::setValue('map_url', (string) ($st['map_url'] ?? ''), 'contact');
            SiteSetting::setValue('business_hours', (string) ($st['hours'] ?? ''), 'contact');
        }
    }
}
