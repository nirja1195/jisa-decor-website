<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use App\Services\CmsService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $banners = Banner::where('is_active', true)->orderBy('sort_order')->orderByDesc('id')->get();
        $homeOrder = ['isi-dico-palish', 'sofa', 'temple', 'center-table', 'office-table'];
        $homeCategories = Category::where('is_active', true)
            ->where('show_on_home', true)
            ->get()
            ->sortBy(function ($cat) use ($homeOrder) {
                $idx = array_search($cat->slug, $homeOrder, true);
                return $idx === false ? 999 + $cat->sort_order : $idx;
            })
            ->values();

        $featuredProducts = Product::with(['category', 'images'])
            ->where('is_active', true)
            ->where('is_featured', true)
            ->orderBy('sort_order')
            ->get();

        $homeSections = CmsService::homeSections();
        $testimonials = CmsService::testimonials();

        return view('home.index', compact(
            'banners',
            'homeCategories',
            'featuredProducts',
            'homeSections',
            'testimonials'
        ));
    }
}
