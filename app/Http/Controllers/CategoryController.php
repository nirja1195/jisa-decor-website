<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function show(string $categorySlug): View
    {
        $category = Category::where('slug', $categorySlug)
            ->where('is_active', true)
            ->firstOrFail();

        $products = $category->activeProducts()->with('images')->get();

        if ($categorySlug === 'isi-full-leminate') {
            $order = ['tulip', 'victoria', 'libra', 'layla', 'alice', 'monica', 'rose', 'cello', 'silva', 'lupin', 'icon'];
            $products = $products->sortBy(function ($p) use ($order) {
                $idx = array_search($p->slug, $order, true);
                return $idx === false ? 999 : $idx;
            })->values();
        }

        $displayTitle = $categorySlug === 'isi-full-leminate'
            ? 'ISI Full Laminate'
            : $category->name;

        return view('categories.show', compact('category', 'products', 'displayTitle'));
    }
}
