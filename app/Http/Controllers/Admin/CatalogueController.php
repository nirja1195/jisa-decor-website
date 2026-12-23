<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Catalogue;
use App\Models\CatalogueDownload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CatalogueController extends Controller
{
    public function index(Request $request): View
    {
        $catalogues = Catalogue::orderBy('sort_order')->get();
        $search = trim((string) $request->query('q', ''));

        $downloadsQuery = CatalogueDownload::with('catalogue')->latest('downloaded_at');
        if ($search !== '') {
            $downloadsQuery->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $recentDownloads = $downloadsQuery->limit(50)->get();

        return view('admin.catalogues.index', compact('catalogues', 'recentDownloads', 'search'));
    }

    public function create(): View
    {
        return view('admin.catalogues.form', ['catalogue' => new Catalogue()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateCatalogue($request, true);
        $data['slug'] = Str::slug($data['title']) . '-' . time();
        $this->handleUploads($request, $data);

        Catalogue::create($data);
        return redirect()->route('admin.catalogues.index')->with('success', 'Catalogue created successfully.');
    }

    public function edit(Catalogue $catalogue): View
    {
        return view('admin.catalogues.form', compact('catalogue'));
    }

    public function update(Request $request, Catalogue $catalogue): RedirectResponse
    {
        $data = $this->validateCatalogue($request, false);
        $this->handleUploads($request, $data, $catalogue);

        $catalogue->update($data);
        return redirect()->route('admin.catalogues.index')->with('success', 'Catalogue updated successfully.');
    }

    public function destroy(Catalogue $catalogue): RedirectResponse
    {
        $catalogue->delete();
        return redirect()->route('admin.catalogues.index')->with('success', 'Catalogue deleted.');
    }

    private function validateCatalogue(Request $request, bool $requireFiles): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'icon_key' => ['nullable', 'string', 'max:40'],
            'sort_order' => ['nullable', 'integer'],
            'cover_image' => [$requireFiles ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'pdf_file' => [$requireFiles ? 'required' : 'nullable', 'file', 'mimes:pdf', 'max:204800'],
        ]);

        return [
            'title' => $validated['title'],
            'icon_key' => $validated['icon_key'] ?? 'layers',
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ];
    }

    private function handleUploads(Request $request, array &$data, ?Catalogue $existing = null): void
    {
        if ($request->hasFile('cover_image')) {
            $f = $request->file('cover_image');
            $name = Str::slug($data['title']) . '-' . time() . '.' . $f->getClientOriginalExtension();
            $f->move(public_path('assets/images/catalogues'), $name);
            $data['cover_image_path'] = 'assets/images/catalogues/' . $name;
        } elseif ($existing) {
            $data['cover_image_path'] = $existing->cover_image_path;
        }

        if ($request->hasFile('pdf_file')) {
            $f = $request->file('pdf_file');
            $name = Str::slug($data['title']) . '-' . time() . '.pdf';
            $f->move(public_path('assets/pdfs'), $name);
            $data['pdf_path'] = 'assets/pdfs/' . $name;
        } elseif ($existing) {
            $data['pdf_path'] = $existing->pdf_path;
        }
    }
}
