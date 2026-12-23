<?php

namespace App\Http\Controllers\Admin\Cms;

use App\Http\Controllers\Controller;
use App\Models\MediaAsset;
use App\Models\Product;
use App\Models\Testimonial;
use App\Services\CmsService;
use App\Services\MediaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    public function index(Request $request): View
    {
        $query = Testimonial::query();

        $search = trim((string) $request->input('search', ''));
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('author_name', 'like', "%{$search}%")
                    ->orWhere('author_role', 'like', "%{$search}%")
                    ->orWhere('product_name', 'like', "%{$search}%")
                    ->orWhere('quote', 'like', "%{$search}%");
            });
        }

        $status = (string) $request->input('status', 'all');
        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        $visibility = (string) $request->input('visibility', 'all');
        if ($visibility === 'visible') {
            $query->where('is_visible', true);
        } elseif ($visibility === 'hidden') {
            $query->where('is_visible', false);
        }

        $featured = (string) $request->input('featured', 'all');
        if ($featured === 'featured') {
            $query->where('is_featured', true);
        } elseif ($featured === 'standard') {
            $query->where('is_featured', false);
        }

        $rating = (string) $request->input('rating', 'all');
        if (in_array($rating, ['1', '2', '3', '4', '5'], true)) {
            $query->where('rating', (int) $rating);
        }

        $sort = (string) $request->input('sort', 'order_asc');
        switch ($sort) {
            case 'newest':
                $query->orderByDesc('review_date')->orderByDesc('id');
                break;
            case 'oldest':
                $query->orderBy('review_date')->orderBy('id');
                break;
            case 'rating_desc':
                $query->orderByDesc('rating')->orderBy('sort_order')->orderBy('id');
                break;
            case 'rating_asc':
                $query->orderBy('rating')->orderBy('sort_order')->orderBy('id');
                break;
            case 'name_asc':
                $query->orderBy('author_name')->orderBy('id');
                break;
            default:
                $sort = 'order_asc';
                $query->orderBy('sort_order')->orderBy('id');
                break;
        }

        $testimonials = $query->get();

        $isUnfilteredDefaultOrder = $sort === 'order_asc'
            && $search === ''
            && $status === 'all'
            && $visibility === 'all'
            && $featured === 'all'
            && $rating === 'all';

        $stats = [
            'total' => Testimonial::count(),
            'active' => Testimonial::where('is_active', true)->count(),
            'visible' => Testimonial::publiclyVisible()->count(),
            'featured' => Testimonial::where('is_featured', true)->count(),
        ];

        return view('admin.cms.testimonials.index', compact(
            'testimonials',
            'stats',
            'isUnfilteredDefaultOrder',
            'search',
            'status',
            'visibility',
            'featured',
            'rating',
            'sort'
        ));
    }

    public function create(): View
    {
        $testimonial = new Testimonial([
            'rating' => 5,
            'sort_order' => ((int) Testimonial::max('sort_order')) + 1,
            'review_date' => now()->toDateString(),
            'is_active' => true,
            'is_visible' => true,
            'is_featured' => false,
        ]);

        $productSuggestions = Product::where('is_active', true)
            ->orderBy('name')
            ->pluck('name');

        return view('admin.cms.testimonials.form', compact('testimonial', 'productSuggestions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateReview($request);

        if ($request->hasFile('photo')) {
            $data['photo_path'] = $this->storePhoto($request->file('photo'), $data['author_name']);
        }

        Testimonial::create($data);
        CmsService::clearCache();

        return redirect()
            ->route('admin.cms.testimonials.index')
            ->with('success', 'Customer review added successfully.');
    }

    public function edit(Testimonial $testimonial): View
    {
        $productSuggestions = Product::where('is_active', true)
            ->orderBy('name')
            ->pluck('name');

        return view('admin.cms.testimonials.form', compact('testimonial', 'productSuggestions'));
    }

    public function update(Request $request, Testimonial $testimonial): RedirectResponse
    {
        $data = $this->validateReview($request);

        if ($request->hasFile('photo')) {
            $oldPhoto = $testimonial->photo_path;
            $data['photo_path'] = $this->storePhoto($request->file('photo'), $data['author_name']);
            $this->deletePhoto($oldPhoto);
        } elseif ($request->boolean('remove_photo')) {
            $this->deletePhoto($testimonial->photo_path);
            $data['photo_path'] = null;
        }

        $testimonial->update($data);
        CmsService::clearCache();

        return redirect()
            ->route('admin.cms.testimonials.index')
            ->with('success', 'Customer review updated successfully.');
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        $this->deletePhoto($testimonial->photo_path);
        $testimonial->delete();
        CmsService::clearCache();

        return redirect()
            ->route('admin.cms.testimonials.index')
            ->with('success', 'Customer review deleted successfully.');
    }

    public function toggle(Testimonial $testimonial): RedirectResponse
    {
        $testimonial->update(['is_active' => !$testimonial->is_active]);
        CmsService::clearCache();

        return back()->with('success', 'Review status updated.');
    }

    public function toggleVisibility(Testimonial $testimonial): RedirectResponse
    {
        $testimonial->update(['is_visible' => !$testimonial->is_visible]);
        CmsService::clearCache();

        return back()->with('success', 'Website visibility updated.');
    }

    public function toggleFeatured(Testimonial $testimonial): RedirectResponse
    {
        $testimonial->update(['is_featured' => !$testimonial->is_featured]);
        CmsService::clearCache();

        return back()->with('success', 'Featured review setting updated.');
    }

    public function reorder(Request $request): RedirectResponse
    {
        $request->validate([
            'testimonial_id' => ['required', 'integer', 'exists:testimonials,id'],
            'direction' => ['required', 'in:up,down'],
        ]);

        $items = Testimonial::orderBy('sort_order')->orderBy('id')->get()->values();
        $index = $items->search(fn ($t) => $t->id === (int) $request->input('testimonial_id'));

        if ($index !== false) {
            $swapIndex = $request->input('direction') === 'up' ? $index - 1 : $index + 1;
            if (isset($items[$swapIndex])) {
                $temp = $items[$index];
                $items[$index] = $items[$swapIndex];
                $items[$swapIndex] = $temp;

                foreach ($items as $pos => $item) {
                    $item->update(['sort_order' => $pos + 1]);
                }
                CmsService::clearCache();
            }
        }

        return back()->with('success', 'Review display order updated.');
    }

    private function validateReview(Request $request): array
    {
        $validated = $request->validate([
            'author_name' => ['required', 'string', 'max:120'],
            'author_role' => ['nullable', 'string', 'max:120'],
            'quote' => ['required', 'string', 'max:2000'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'product_name' => ['nullable', 'string', 'max:160'],
            'review_date' => ['nullable', 'date'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'in:0,1'],
            'is_featured' => ['nullable', 'in:0,1'],
            'is_visible' => ['nullable', 'in:0,1'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'remove_photo' => ['nullable', 'in:0,1'],
        ], [
            'author_name.required' => 'Customer Name is required.',
            'quote.required' => 'Review Text is required.',
            'rating.required' => 'Please select a Star Rating between 1 and 5.',
            'photo.image' => 'Customer Photo must be a valid image file.',
            'photo.mimes' => 'Customer Photo must be JPG, JPEG, PNG, or WEBP format.',
            'photo.max' => 'Customer Photo must not exceed 5 MB.',
        ]);

        return [
            'author_name' => trim($validated['author_name']),
            'author_role' => isset($validated['author_role']) && trim($validated['author_role']) !== ''
                ? trim($validated['author_role'])
                : null,
            'quote' => trim($validated['quote']),
            'rating' => (int) $validated['rating'],
            'product_name' => isset($validated['product_name']) && trim($validated['product_name']) !== ''
                ? trim($validated['product_name'])
                : null,
            'review_date' => !empty($validated['review_date']) ? $validated['review_date'] : null,
            'sort_order' => isset($validated['sort_order']) ? (int) $validated['sort_order'] : 0,
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : false,
            'is_featured' => $request->boolean('is_featured'),
            'is_visible' => $request->has('is_visible') ? $request->boolean('is_visible') : false,
        ];
    }

    private function storePhoto($file, string $customerName): string
    {
        $asset = MediaService::storeUploadedFile(
            $file,
            'testimonials',
            $customerName . ' customer review photo',
            Str::limit($customerName, 80, '')
        );

        return $asset->path;
    }

    private function deletePhoto(?string $photoPath): void
    {
        $cleanPath = ltrim(str_replace('\\', '/', trim((string) $photoPath)), '/');
        if ($cleanPath === '' || !str_starts_with($cleanPath, 'assets/uploads/testimonials/')) {
            return;
        }

        $baseDir = realpath(public_path('assets/uploads/testimonials'));
        $targetFile = realpath(public_path($cleanPath));

        if ($baseDir && $targetFile && str_starts_with($targetFile, $baseDir) && is_file($targetFile)) {
            @unlink($targetFile);
        }

        MediaAsset::where('path', $cleanPath)->delete();
    }
}
