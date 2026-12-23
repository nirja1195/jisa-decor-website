<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $query = Category::with('parent')
            ->withCount('products')
            ->orderBy('sort_order')
            ->orderBy('name');

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        $categories = $query->paginate(15)->withQueryString();

        return view('admin.categories.index', compact('categories'));
    }

    public function create(): View
    {
        $parentCategories = Category::whereNull('parent_id')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('admin.categories.form', [
            'category' => new Category(),
            'parentCategories' => $parentCategories,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateCategory($request);
        $data['slug'] = $this->uniqueSlug($data['slug'] ?: $data['name']);
        $this->handleUploads($request, $data);

        Category::create($data);

        return redirect()->route('admin.categories.index')->with('success', 'Category created successfully.');
    }

    public function edit(Category $category): View
    {
        $parentCategories = Category::where('id', '!=', $category->id)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('admin.categories.form', compact('category', 'parentCategories'));
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $data = $this->validateCategory($request, $category);
        $data['slug'] = $this->uniqueSlug($data['slug'] ?: $data['name'], $category->id);
        $this->handleUploads($request, $data, $category);

        $category->update($data);

        return redirect()->route('admin.categories.index')->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', 'Category deleted.');
    }

    private function validateCategory(Request $request, ?Category $existing = null): array
    {
        $ignoreId = $existing?->id;

        $validated = $request->validate([
            'parent_id' => [
                'nullable',
                'integer',
                Rule::exists('categories', 'id'),
                function ($attribute, $value, $fail) use ($ignoreId) {
                    if ($ignoreId && (int) $value === $ignoreId) {
                        $fail('A category cannot be its own parent.');
                    }
                },
            ],
            'name' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('categories', 'slug')->ignore($ignoreId),
            ],
            'description' => ['nullable', 'string'],
            'home_title' => ['nullable', 'string', 'max:255'],
            'home_description' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'hover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'hero_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:6144'],
            'icon' => ['nullable', 'file', 'mimes:svg,png,jpg,webp', 'max:2048'],
        ], [
            'image.image' => 'Category image must be a valid image file.',
            'image.mimes' => 'Category image must be JPG, JPEG, PNG, or WEBP format.',
            'image.max' => 'Category image must not exceed 5 MB.',
        ]);

        return [
            'parent_id' => $validated['parent_id'] ?: null,
            'name' => $validated['name'],
            'slug' => $validated['slug'] ?? '',
            'description' => $validated['description'] ?? '',
            'home_title' => $request->has('home_title') ? ($validated['home_title'] ?? null) : $existing?->home_title,
            'home_description' => $request->has('home_description') ? ($validated['home_description'] ?? null) : $existing?->home_description,
            'sort_order' => $validated['sort_order'] ?? 0,
            'show_on_home' => $request->boolean('show_on_home'),
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active'),
        ];
    }

    private function handleUploads(Request $request, array &$data, ?Category $existing = null): void
    {
        $categoriesDir = public_path('assets/images/categories');
        if (!is_dir($categoriesDir)) {
            mkdir($categoriesDir, 0775, true);
        }

        if ($request->boolean('remove_image') && !$request->hasFile('image')) {
            $data['image_path'] = null;
        } elseif ($request->hasFile('image')) {
            $f = $request->file('image');
            $name = Str::slug($data['slug'] ?: $data['name']) . '-' . time() . '.' . $f->getClientOriginalExtension();
            $f->move($categoriesDir, $name);
            $data['image_path'] = 'assets/images/categories/' . $name;
        } elseif ($existing) {
            $data['image_path'] = $existing->image_path;
        }

        if ($request->hasFile('hover_image')) {
            $f = $request->file('hover_image');
            $name = Str::slug($data['slug'] ?: $data['name']) . '-hover-' . time() . '.' . $f->getClientOriginalExtension();
            $f->move($categoriesDir, $name);
            $data['hover_image_path'] = 'assets/images/categories/' . $name;
        } elseif ($existing) {
            $data['hover_image_path'] = $existing->hover_image_path;
        }

        if ($request->boolean('remove_hero_image') && !$request->hasFile('hero_image')) {
            $data['hero_image_path'] = null;
        } elseif ($request->hasFile('hero_image')) {
            $f = $request->file('hero_image');
            $name = Str::slug($data['slug'] ?: $data['name']) . '-hero-' . time() . '.' . $f->getClientOriginalExtension();
            $f->move($categoriesDir, $name);
            $data['hero_image_path'] = 'assets/images/categories/' . $name;
        } elseif ($existing) {
            $data['hero_image_path'] = $existing->hero_image_path;
        }

        if ($request->hasFile('icon')) {
            $iconsDir = public_path('assets/images/icons');
            if (!is_dir($iconsDir)) {
                mkdir($iconsDir, 0775, true);
            }
            $f = $request->file('icon');
            $name = Str::slug($data['slug'] ?: $data['name']) . '-icon-' . time() . '.' . $f->getClientOriginalExtension();
            $f->move($iconsDir, $name);
            $data['icon_path'] = 'assets/images/icons/' . $name;
        } elseif ($existing) {
            $data['icon_path'] = $existing->icon_path;
        }
    }

    private function uniqueSlug(string $base, ?int $ignoreId = null): string
    {
        $slug = Str::slug($base) ?: 'category';
        $candidate = $slug;
        $counter = 2;

        while (
            Category::where('slug', $candidate)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $candidate = $slug . '-' . $counter++;
        }

        return $candidate;
    }
}
