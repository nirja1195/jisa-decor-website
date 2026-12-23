<?php

namespace App\Http\Controllers\Admin\Cms;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use App\Services\CmsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    public function index(): View
    {
        $testimonials = Testimonial::orderBy('sort_order')->orderBy('id')->get();

        return view('admin.cms.testimonials.index', compact('testimonials'));
    }

    public function create(): View
    {
        return view('admin.cms.testimonials.form', ['testimonial' => new Testimonial()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateTestimonial($request);
        Testimonial::create($data);
        CmsService::clearCache();

        return redirect()->route('admin.cms.testimonials.index')->with('success', 'Testimonial added successfully.');
    }

    public function edit(Testimonial $testimonial): View
    {
        return view('admin.cms.testimonials.form', compact('testimonial'));
    }

    public function update(Request $request, Testimonial $testimonial): RedirectResponse
    {
        $data = $this->validateTestimonial($request);
        $testimonial->update($data);
        CmsService::clearCache();

        return redirect()->route('admin.cms.testimonials.index')->with('success', 'Testimonial updated successfully.');
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        $testimonial->delete();
        CmsService::clearCache();

        return redirect()->route('admin.cms.testimonials.index')->with('success', 'Testimonial deleted.');
    }

    public function toggle(Testimonial $testimonial): RedirectResponse
    {
        $testimonial->update(['is_active' => !$testimonial->is_active]);
        CmsService::clearCache();

        return back()->with('success', 'Testimonial visibility updated.');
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

        return back()->with('success', 'Testimonial order updated.');
    }

    private function validateTestimonial(Request $request): array
    {
        $validated = $request->validate([
            'quote' => ['required', 'string', 'max:2000'],
            'author_name' => ['nullable', 'string', 'max:120'],
            'author_role' => ['nullable', 'string', 'max:120'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        return [
            'quote' => $validated['quote'],
            'author_name' => $validated['author_name'] ?? null,
            'author_role' => $validated['author_role'] ?? null,
            'rating' => $validated['rating'],
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
