<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CmsPage;
use App\Models\CmsPageSection;
use App\Models\HomeSection;
use App\Services\CmsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SignatureCollectionController extends Controller
{
    private function getHomePage(): CmsPage
    {
        return CmsPage::firstOrCreate(
            ['slug' => 'home'],
            [
                'name' => 'Home Page',
                'route_name' => 'home',
                'public_url' => '/',
                'sort_order' => 1,
                'is_active' => true,
            ]
        );
    }

    private function ensureOwned(CmsPageSection $section): void
    {
        $isSignatureKey = $section->section_key === 'signature_collection'
            || Str::startsWith($section->section_key, 'signature_collection_');

        abort_unless($isSignatureKey, 404);
    }

    private function syncHomeSection(CmsPageSection $section): void
    {
        if ($section->section_key !== 'signature_collection') {
            return;
        }

        HomeSection::updateOrCreate(
            ['section_key' => 'signature_collection'],
            [
                'name' => $section->name,
                'eyebrow' => $section->eyebrow,
                'title' => $section->title,
                'description' => $section->description,
                'button_text' => $section->button_text,
                'button_url' => $section->button_url,
                'image_path' => $section->image_path,
                'image_alt' => $section->image_alt,
                'sort_order' => $section->sort_order,
                'is_active' => $section->is_active,
            ]
        );
    }

    public function index(): View
    {
        $homePage = $this->getHomePage();

        $collections = CmsPageSection::where('cms_page_id', $homePage->id)
            ->where(function ($query) {
                $query->where('section_key', 'signature_collection')
                    ->orWhere('section_key', 'like', 'signature_collection_%');
            })
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('admin.signature_collections.index', compact('collections'));
    }

    public function create(): View
    {
        $homePage = $this->getHomePage();
        $nextOrder = (int) CmsPageSection::where('cms_page_id', $homePage->id)->max('sort_order') + 1;

        $collection = new CmsPageSection([
            'eyebrow' => '02 — SIGNATURE COLLECTION',
            'title' => 'Furniture with personality.',
            'description' => 'Explore Prestige, Crown, Classic and ISI Full Laminate collections.',
            'button_text' => 'EXPLORE SERIES',
            'button_url' => '/products?series=signature',
            'image_alt' => 'Jisa Decor Signature Bedroom Furniture Collection',
            'sort_order' => max(4, $nextOrder),
            'is_active' => true,
        ]);

        return view('admin.signature_collections.form', compact('collection'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'eyebrow' => ['nullable', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'image_alt' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'button_text' => ['nullable', 'string', 'max:120'],
            'button_url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $homePage = $this->getHomePage();

        $hasPrimary = CmsPageSection::where('cms_page_id', $homePage->id)
            ->where('section_key', 'signature_collection')
            ->exists();

        $sectionKey = $hasPrimary
            ? 'signature_collection_' . Str::lower(Str::random(6))
            : 'signature_collection';

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = CmsService::uploadMedia(
                $request->file('image'),
                'banners',
                $sectionKey,
                $validated['image_alt'] ?? $validated['title']
            );
        }

        $section = CmsPageSection::create([
            'cms_page_id' => $homePage->id,
            'section_key' => $sectionKey,
            'name' => $validated['title'] ?: 'Signature Collection',
            'eyebrow' => $validated['eyebrow'] ?? null,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'button_text' => $validated['button_text'] ?? null,
            'button_url' => $validated['button_url'] ?? null,
            'image_path' => $imagePath,
            'image_alt' => $validated['image_alt'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? 4),
            'is_active' => $request->boolean('is_active'),
        ]);

        $this->syncHomeSection($section);
        CmsService::clearCache();

        return redirect()
            ->route('admin.signature-collections.index')
            ->with('success', 'Signature Collection section created successfully.');
    }

    public function edit(CmsPageSection $signatureCollection): View
    {
        $this->ensureOwned($signatureCollection);

        return view('admin.signature_collections.form', [
            'collection' => $signatureCollection,
        ]);
    }

    public function update(Request $request, CmsPageSection $signatureCollection): RedirectResponse
    {
        $this->ensureOwned($signatureCollection);

        $validated = $request->validate([
            'eyebrow' => ['nullable', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'image_alt' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'button_text' => ['nullable', 'string', 'max:120'],
            'button_url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $imagePath = $signatureCollection->image_path;
        if ($request->boolean('remove_image') && !$request->hasFile('image')) {
            $imagePath = null;
        } elseif ($request->hasFile('image')) {
            $imagePath = CmsService::uploadMedia(
                $request->file('image'),
                'banners',
                $signatureCollection->section_key,
                $validated['image_alt'] ?? $validated['title']
            );
        }

        $signatureCollection->update([
            'name' => $validated['title'] ?: $signatureCollection->name,
            'eyebrow' => $validated['eyebrow'] ?? null,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'button_text' => $validated['button_text'] ?? null,
            'button_url' => $validated['button_url'] ?? null,
            'image_path' => $imagePath,
            'image_alt' => $validated['image_alt'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ]);

        $this->syncHomeSection($signatureCollection);
        CmsService::clearCache();

        return redirect()
            ->route('admin.signature-collections.index')
            ->with('success', 'Signature Collection updated successfully.');
    }

    public function toggle(CmsPageSection $signatureCollection): RedirectResponse
    {
        $this->ensureOwned($signatureCollection);

        $signatureCollection->update([
            'is_active' => !$signatureCollection->is_active,
        ]);

        $this->syncHomeSection($signatureCollection);
        CmsService::clearCache();

        return back()->with('success', 'Signature Collection visibility updated.');
    }

    public function destroy(CmsPageSection $signatureCollection): RedirectResponse
    {
        $this->ensureOwned($signatureCollection);

        $key = $signatureCollection->section_key;
        $signatureCollection->delete();

        if ($key === 'signature_collection') {
            HomeSection::where('section_key', 'signature_collection')->delete();
        }

        CmsService::clearCache();

        return redirect()
            ->route('admin.signature-collections.index')
            ->with('success', 'Signature Collection section deleted.');
    }
}
