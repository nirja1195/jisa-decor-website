<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Catalogue;
use App\Models\Category;
use App\Models\Dealer;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::updateOrCreate(
            ['email' => 'admin@jisadecor.com'],
            [
                'name' => 'Jisa Decor Admin',
                'password' => Hash::make('JisaAdmin@2026'),
                'is_admin' => true,
            ]
        );

        $jsonPath = database_path('seeders/data/inventory.json');
        $data = json_decode(file_get_contents($jsonPath), true);

        // 1. Seed Home Banners
        $bannersData = [
            [
                'subtitle' => 'FURNITURE • LIFESTYLE • DESIGN',
                'title' => 'Jisa Decor: Transforming Spaces with Timeless Elegance!',
                'button_text' => 'Explore Now',
                'button_url' => '/products',
                'image_path' => 'assets/images/banners/hero-living-room.jpg',
                'thumb_path' => 'assets/images/banners/hero-living-room.jpg',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'subtitle' => 'Gather in Comfort, Live in Elegance',
                'title' => 'Premium Sofa Collections for Your Home',
                'button_text' => 'Discover More',
                'button_url' => '/sofa',
                'image_path' => 'assets/images/banners/banner-big-img2.jpg',
                'thumb_path' => 'assets/images/banners/banner-thumb-img2.jpg',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'subtitle' => 'A Sacred Space for Rest & Comfort',
                'title' => 'Beautifully Crafted Bedroom Collections',
                'button_text' => 'Explore Now',
                'button_url' => '/isi-dico-palish',
                'image_path' => 'assets/images/banners/banner-big-img1.jpg',
                'thumb_path' => 'assets/images/banners/banner-thumb-img1.jpg',
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];
        foreach ($bannersData as $slide) {
            Banner::updateOrCreate(
                ['sort_order' => $slide['sort_order']],
                $slide
            );
        }

        // 2. Seed Categories
        $homeConfig = [
            'isi-dico-palish' => [
                'order' => 1,
                'title' => 'Bedset',
                'desc' => 'Experience the epitome of comfort and style with our exquisite bed sets...',
                'hover' => 'assets/images/categories/categorie-bedset.jpg',
                'icon' => 'assets/images/icons/bedset-icon.svg',
            ],
            'sofa' => [
                'order' => 2,
                'title' => 'Sofa',
                'desc' => 'Whether you prefer modern elegance or classic charm, our sofas offer the perfect...',
                'hover' => 'assets/images/categories/categorie-sofa.jpg',
                'icon' => 'assets/images/icons/sofa-icon.svg',
            ],
            'temple' => [
                'order' => 3,
                'title' => 'Temple',
                'desc' => 'Intricate detailing and quality craftsmanship make our Mandirs a symbol of devotion...',
                'hover' => 'assets/images/categories/categorie-temple.jpg',
                'icon' => 'assets/images/icons/temple-icon.svg',
            ],
            'center-table' => [
                'order' => 4,
                'title' => 'Center Table',
                'desc' => 'From elegant dining tables to versatile coffee tables, our collection redefines...',
                'hover' => 'assets/images/categories/categorie-center-table.jpg',
                'icon' => 'assets/images/icons/center-table-icon.svg',
            ],
            'office-table' => [
                'order' => 5,
                'title' => 'Office Table',
                'desc' => 'Introducing our Office Table, where form meets function in perfect balance...',
                'hover' => 'assets/images/categories/categorie-office-table.jpg',
                'icon' => 'assets/images/icons/office-table-icon.svg',
            ],
        ];

        $categoryMap = [];
        foreach ($data['categories'] ?? [] as $cat) {
            $slug = $cat['slug'];
            $hc = $homeConfig[$slug] ?? null;

            $model = Category::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $cat['name'],
                    'description' => $cat['description'],
                    'icon_path' => $hc ? $hc['icon'] : ($cat['icon_path'] ?? ''),
                    'image_path' => $cat['image_path'] ?? '',
                    'hover_image_path' => $hc['hover'] ?? null,
                    'show_on_home' => $hc !== null,
                    'home_title' => $hc['title'] ?? null,
                    'home_description' => $hc['desc'] ?? null,
                    'sort_order' => $cat['sort_order'] ?? 0,
                    'is_active' => true,
                ]
            );
            $categoryMap[$slug] = $model->id;
        }

        // 3. Seed Products & Product Images
        $featuredKeys = [
            'sofa/ace' => 1,
            'sofa/nero' => 2,
            'sofa/boss' => 3,
            'temple/model-17' => 4,
            'dressing-table/cr-04' => 5,
            'office-table/2-x-1-ii' => 6,
            'isi-dico-palish/s-62' => 7,
            'isi-full-leminate/cello' => 8,
            'classic/cl-07' => 9,
        ];

        foreach ($data['products'] ?? [] as $prod) {
            $catSlug = $prod['category_slug'];
            $catId = $categoryMap[$catSlug] ?? null;
            if (!$catId) {
                continue;
            }
            $key = $catSlug . '/' . $prod['slug'];
            $isFeatured = isset($featuredKeys[$key]);

            $product = Product::updateOrCreate(
                ['category_id' => $catId, 'slug' => $prod['slug']],
                [
                    'name' => $prod['name'],
                    'description' => $prod['description'] ?? '',
                    'specifications' => $prod['specifications'] ?? [],
                    'is_featured' => $isFeatured,
                    'sort_order' => $isFeatured ? $featuredKeys[$key] : ($prod['sort_order'] ?? 100),
                    'is_active' => true,
                ]
            );

            $product->images()->delete();
            $imgs = $prod['local_images'] ?? [];
            if (empty($imgs) && !empty($prod['card_image_path'])) {
                $imgs = [$prod['card_image_path']];
            }
            foreach ($imgs as $idx => $imgPath) {
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $imgPath,
                    'alt_text' => $prod['name'],
                    'is_primary' => $idx === 0,
                    'sort_order' => $idx + 1,
                ]);
            }
        }

        // 5. Seed Dealers (replace cleanly if empty so re-seeding is idempotent)
        $tabMap = [
            'madhyapradesh-tab-pane' => 'Madhya Pradesh',
            'madhyapradesh' => 'Madhya Pradesh',
            'rajasthan-tab-pane' => 'Maharastra & Rajasthan',
            'rajasthan' => 'Maharastra & Rajasthan',
            'gujarat-tab-pane' => 'Gujarat',
            'gujarat' => 'Gujarat',
        ];
        if (Dealer::count() === 0) {
            foreach ($data['dealers'] ?? [] as $idx => $dl) {
                Dealer::create([
                    'state_tab' => $tabMap[$dl['state_tab']] ?? $dl['state_tab'],
                    'state' => $dl['state'],
                    'city' => $dl['city'],
                    'city_slug' => $dl['city_slug'],
                    'name' => $dl['name'],
                    'phone' => $dl['phone'],
                    'sort_order' => $idx + 1,
                    'is_active' => true,
                ]);
            }
        }

        // 6. Seed Catalogues
        foreach ($data['catalogues'] ?? [] as $cg) {
            $slug = Str::slug($cg['title']);
            Catalogue::updateOrCreate(
                ['slug' => $slug],
                [
                    'title' => $cg['title'],
                    'cover_image_path' => $cg['cover_image_path'],
                    'pdf_path' => $cg['pdf_path'],
                    'sort_order' => $cg['sort_order'] ?? 0,
                    'is_active' => true,
                ]
            );
        }

        // 7. Seed CMS Settings, Home Sections, Testimonials & Page-wise CMS
        $this->call(CmsSeeder::class);
        $this->call(PageCmsSeeder::class);
    }
}
