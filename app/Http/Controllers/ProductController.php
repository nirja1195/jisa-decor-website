<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function search(Request $request): JsonResponse
    {
        $q = trim((string) $request->query('q', ''));
        if ($q === '') {
            return response()->json(['categories' => [], 'products' => []]);
        }

        // Normalize common spelling variant between UI ("Laminate") and DB ("Leminate")
        $altQ = preg_replace('/laminate/i', 'Leminate', $q);
        $terms = array_values(array_unique([$q, $altQ]));

        $categories = Category::where('is_active', true)
            ->where(function ($query) use ($terms) {
                foreach ($terms as $t) {
                    $like = '%' . $t . '%';
                    $query->orWhere('name', 'like', $like)
                        ->orWhere('slug', 'like', '%' . \Illuminate\Support\Str::slug($t) . '%');
                }
            })
            ->orderBy('sort_order')
            ->limit(6)
            ->get()
            ->map(fn ($c) => [
                'name' => $c->slug === 'isi-full-leminate' ? 'ISI Full Laminate' : $c->name,
                'url' => route('categories.show', $c->slug),
            ]);

        $products = Product::with(['category', 'images'])
            ->where('is_active', true)
            ->where(function ($query) use ($terms) {
                foreach ($terms as $t) {
                    $like = '%' . $t . '%';
                    $query->orWhere('name', 'like', $like)
                        ->orWhere('slug', 'like', $like)
                        ->orWhere('description', 'like', $like)
                        ->orWhereHas('category', fn ($cq) => $cq->where('name', 'like', $like));
                }
            })
            ->orderBy('sort_order')
            ->limit(12)
            ->get()
            ->map(fn ($p) => [
                'name' => $p->name,
                'category' => $p->category?->slug === 'isi-full-leminate' ? 'ISI Full Laminate' : ($p->category->name ?? ''),
                'image' => asset($p->primary_image_path),
                'url' => route('products.show', [$p->category->slug, $p->slug]),
            ]);

        return response()->json([
            'categories' => $categories,
            'products' => $products,
        ]);
    }

    public function index(Request $request): View
    {
        $isSignatureSeries = $request->query('series') === 'signature';
        $activeCategorySlug = trim((string) $request->query('category', ''));
        $sort = (string) $request->query('sort', 'newest');
        if (!in_array($sort, ['newest', 'name_asc', 'name_desc', 'most_products'], true)) {
            $sort = 'newest';
        }

        $sidebarLabels = [
            'isi-full-leminate' => 'ISI Full Laminate',
            'isi-dico-palish' => 'ISI Dico Palish',
            'mdf-dico-palish' => 'MDF Dico Palish',
            'crown' => 'Crown Series',
            'prestige' => 'Prestige Series',
            'classic' => 'Classic Series',
            'dressing-table' => 'Dressing Table',
            'center-table' => 'Center Table',
            'single-bed-2-door-side-table' => 'Single Bed 2 Door Side Table',
            'office-table' => 'Office Table',
            'temple' => 'Temple Series',
            'sofa' => 'Sofa Series',
        ];

        $cardTitles = [
            'isi-full-leminate' => 'ISI Full Laminate Series',
            'isi-dico-palish' => 'ISI Dico Palish Series',
            'mdf-dico-palish' => 'MDF Dico Palish Series',
            'crown' => 'Crown Series',
            'prestige' => 'Prestige Series',
            'classic' => 'Classic Series',
            'dressing-table' => 'Dressing Table Series',
            'center-table' => 'Center Table Series',
            'single-bed-2-door-side-table' => 'Single Bed 2 Door Side Table Series',
            'office-table' => 'Office Table Series',
            'temple' => 'Temple Series',
            'sofa' => 'Sofa Series',
        ];

        $allCategories = Category::where('is_active', true)
            ->withCount(['products' => fn ($q) => $q->where('is_active', true)])
            ->orderBy('sort_order')
            ->get()
            ->map(function ($cat) use ($sidebarLabels, $cardTitles) {
                $cat->sidebar_label = $sidebarLabels[$cat->slug] ?? $cat->name;
                $cat->series_title = $cardTitles[$cat->slug] ?? ($cat->name . ' Series');
                return $cat;
            });

        $categories = $allCategories;

        if ($isSignatureSeries) {
            $signatureSlugs = ['prestige', 'crown', 'classic', 'isi-full-leminate'];
            $categories = $categories
                ->whereIn('slug', $signatureSlugs)
                ->sortBy(fn ($cat) => array_search($cat->slug, $signatureSlugs, true))
                ->values();
        }

        if ($activeCategorySlug !== '') {
            $categories = $categories->where('slug', $activeCategorySlug)->values();
        }

        if ($sort === 'name_asc') {
            $categories = $categories->sortBy(fn ($c) => strtolower($c->series_title))->values();
        } elseif ($sort === 'name_desc') {
            $categories = $categories->sortByDesc(fn ($c) => strtolower($c->series_title))->values();
        } elseif ($sort === 'most_products') {
            $categories = $categories->sortByDesc('products_count')->values();
        } else {
            // 'newest': order by latest updated_at timestamp then curated sort_order (1..12)
            $categories = $categories->sort(function ($a, $b) {
                $timeCmp = ($b->updated_at?->timestamp ?? 0) <=> ($a->updated_at?->timestamp ?? 0);
                return $timeCmp !== 0 ? $timeCmp : ($a->sort_order <=> $b->sort_order);
            })->values();
        }

        return view('products.index', compact(
            'allCategories',
            'categories',
            'isSignatureSeries',
            'activeCategorySlug',
            'sort'
        ));
    }

    public function show(string $categorySlug, string $productSlug): View
    {
        $category = Category::where('slug', $categorySlug)
            ->where('is_active', true)
            ->firstOrFail();

        $categoryDisplayName = $category->slug === 'isi-full-leminate'
            ? 'ISI Full Laminate'
            : $category->name;

        $product = Product::with(['category', 'images'])
            ->where('category_id', $category->id)
            ->where('slug', $productSlug)
            ->where('is_active', true)
            ->firstOrFail();

        $galleryImages = $product->images
            ->map(fn ($img) => [
                'url' => asset($img->image_path),
                'alt' => $img->alt_text ?: $product->name,
            ])
            ->values();

        if ($category->slug === 'isi-full-leminate' && $product->slug === 'tulip' && $galleryImages->count() === 1) {
            $tulipExtras = [
                ['path' => 'assets/images/products/isi-full-leminate/details/tulip-headboard.jpg', 'alt' => 'ISI – Tulip Bed Headboard Close-up'],
                ['path' => 'assets/images/products/isi-full-leminate/details/tulip-wardrobe.jpg', 'alt' => 'ISI – Tulip Wardrobe Close-up'],
                ['path' => 'assets/images/products/isi-full-leminate/details/tulip-bedside.jpg', 'alt' => 'ISI – Tulip Bedside Table Close-up'],
            ];
            foreach ($tulipExtras as $extra) {
                if (file_exists(public_path($extra['path']))) {
                    $galleryImages->push([
                        'url' => asset($extra['path']),
                        'alt' => $extra['alt'],
                    ]);
                }
            }
        }

        $relatedProducts = Product::with(['category', 'images'])
            ->where('category_id', $category->id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->limit(4)
            ->get();

        return view('products.show', compact(
            'category',
            'categoryDisplayName',
            'product',
            'galleryImages',
            'relatedProducts'
        ));
    }
}
