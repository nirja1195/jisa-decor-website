<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::with(['category', 'images'])->orderBy('category_id')->orderBy('sort_order');

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }
        if ($request->filled('search')) {
            $s = '%' . $request->input('search') . '%';
            $query->where('name', 'like', $s);
        }

        $products = $query->paginate(25)->withQueryString();
        $categories = Category::orderBy('sort_order')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('sort_order')->get();
        return view('admin.products.form', [
            'product' => new Product(),
            'categories' => $categories,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateProduct($request);
        $data['slug'] = $this->uniqueSlug($data['category_id'], $data['slug'] ?: $data['name']);
        $data['specifications'] = $this->parseSpecifications($request);

        $product = Product::create($data);
        $this->handleImageUploads($request, $product);

        return redirect()->route('admin.products.index')->with('success', 'Product created successfully.');
    }

    public function edit(Product $product): View
    {
        $product->load('images');
        $categories = Category::orderBy('sort_order')->get();
        return view('admin.products.form', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validateProduct($request);
        $data['slug'] = $this->uniqueSlug($data['category_id'], $data['slug'] ?: $data['name'], $product->id);
        $data['specifications'] = $this->parseSpecifications($request);

        $product->update($data);

        if ($request->filled('primary_image_id')) {
            $product->images()->update(['is_primary' => false]);
            $product->images()->where('id', $request->integer('primary_image_id'))->update(['is_primary' => true]);
        }

        $this->handleImageUploads($request, $product);

        return redirect()->route('admin.products.edit', $product)->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully.');
    }

    public function deleteImage(Product $product, ProductImage $image): RedirectResponse
    {
        if ($image->product_id === $product->id) {
            $wasPrimary = $image->is_primary;
            $image->delete();
            if ($wasPrimary) {
                $first = $product->images()->first();
                if ($first) {
                    $first->update(['is_primary' => true]);
                }
            }
        }

        return back()->with('success', 'Product image removed.');
    }

    private function validateProduct(Request $request): array
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:1000'],
            'images' => ['nullable', 'array'],
            'images.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'images.*.image' => 'Each uploaded file must be a valid image.',
            'images.*.mimes' => 'Product images must be JPG, JPEG, PNG, or WEBP format.',
            'images.*.max' => 'Each product image must not exceed 5 MB.',
        ]);

        return [
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'slug' => $validated['slug'] ?? '',
            'description' => $validated['description'] ?? '',
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active'),
            'meta_title' => $validated['meta_title'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
        ];
    }

    private function parseSpecifications(Request $request): array
    {
        $labels = $request->input('spec_label', []);
        $icons = $request->input('spec_icon', []);
        $values = $request->input('spec_value', []);
        $specs = [];

        foreach ($labels as $i => $label) {
            $label = trim((string) $label);
            $val = trim((string) ($values[$i] ?? ''));
            if ($label === '' && $val === '') {
                continue;
            }
            $specs[] = [
                'icon' => trim((string) ($icons[$i] ?? 'fa-solid fa-layer-group')) ?: 'fa-solid fa-layer-group',
                'label' => $label,
                'values' => [nl2br(e($val), false)],
            ];
        }

        return $specs;
    }

    private function handleImageUploads(Request $request, Product $product): void
    {
        if (!$request->hasFile('images')) {
            return;
        }

        $category = Category::find($product->category_id);
        $folder = 'assets/images/products/' . ($category ? $category->slug : 'general');
        $destDir = public_path($folder);
        if (!is_dir($destDir)) {
            mkdir($destDir, 0775, true);
        }

        $hasPrimary = $product->images()->where('is_primary', true)->exists();
        $nextOrder = (int) $product->images()->max('sort_order') + 1;

        foreach ($request->file('images') as $index => $file) {
            if (!$file || !$file->isValid()) {
                continue;
            }
            $filename = Str::slug($product->slug) . '-' . time() . '-' . $index . '.' . $file->getClientOriginalExtension();
            $file->move($destDir, $filename);

            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => $folder . '/' . $filename,
                'alt_text' => $product->name,
                'is_primary' => !$hasPrimary && $index === 0,
                'sort_order' => $nextOrder++,
            ]);
            $hasPrimary = true;
        }
    }

    private function uniqueSlug(int $categoryId, string $base, ?int $ignoreId = null): string
    {
        $slug = Str::slug($base) ?: 'product';
        $candidate = $slug;
        $counter = 2;

        while (
            Product::where('category_id', $categoryId)
                ->where('slug', $candidate)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $candidate = $slug . '-' . $counter++;
        }

        return $candidate;
    }
}
