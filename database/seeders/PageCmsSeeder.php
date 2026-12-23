<?php

namespace Database\Seeders;

use App\Models\CmsPage;
use App\Models\CmsPageSection;
use App\Models\HomeSection;
use App\Services\CmsService;
use App\Services\MediaService;
use Illuminate\Database\Seeder;

class PageCmsSeeder extends Seeder
{
    public function run(): void
    {
        $s = CmsService::settings();

        $pagesSpec = [
            [
                'slug' => 'home',
                'name' => 'Home Page',
                'route_name' => 'home',
                'public_url' => '/',
                'meta_title' => $s['seo_default_title'] ?? 'Jisa Decor – Premium Furniture Manufacturer | Sainath Wood Furniture',
                'meta_description' => $s['seo_default_description'] ?? '',
                'meta_keywords' => $s['seo_default_keywords'] ?? '',
                'sort_order' => 1,
                'sections' => $this->homeSectionsSeed($s),
            ],
            [
                'slug' => 'about',
                'name' => 'About Us Page',
                'route_name' => 'about',
                'public_url' => '/about-us',
                'meta_title' => $s['about_meta_title'] ?? 'About Us – Jisa Decor',
                'meta_description' => $s['about_meta_description'] ?? '',
                'meta_keywords' => $s['seo_default_keywords'] ?? '',
                'sort_order' => 2,
                'sections' => [
                    [
                        'section_key' => 'about_hero',
                        'name' => 'About Hero Banner',
                        'eyebrow' => $s['about_hero_eyebrow'] ?? 'ABOUT US',
                        'title' => $s['about_hero_title'] ?? 'About Jisa Decor',
                        'subtitle' => $s['about_hero_subtitle'] ?? 'Crafting spaces with style, comfort and lasting quality.',
                        'image_path' => $s['about_hero_image'] ?? 'assets/images/banners/hero-living-room.jpg',
                        'image_alt' => 'Jisa Decor Beige Sofa Living Room',
                        'sort_order' => 1,
                        'is_active' => true,
                    ],
                    [
                        'section_key' => 'about_who_we_are',
                        'name' => 'Who We Are Story',
                        'eyebrow' => $s['about_story_eyebrow'] ?? 'WHO WE ARE',
                        'title' => $s['about_story_title'] ?? 'A Passion for Better Living',
                        'description' => $s['about_story_description'] ?? '',
                        'button_text' => $s['about_story_button_text'] ?? 'Our Collection',
                        'button_url' => $s['about_story_button_url'] ?? '/products',
                        'image_path' => $s['about_story_image'] ?? 'assets/images/categories/explore-bedroom.jpg',
                        'image_alt' => 'Jisa Decor Premium Bedroom Furniture',
                        'sort_order' => 2,
                        'is_active' => true,
                    ],
                    [
                        'section_key' => 'about_mvv',
                        'name' => 'Mission, Vision & Values',
                        'title' => 'Mission, Vision & Values',
                        'items' => [
                            ['icon' => 'mission', 'title' => $s['about_mission_title'] ?? 'Our Mission', 'description' => $s['about_mission_text'] ?? '', 'is_active' => true],
                            ['icon' => 'vision', 'title' => $s['about_vision_title'] ?? 'Our Vision', 'description' => $s['about_vision_text'] ?? '', 'is_active' => true],
                            ['icon' => 'values', 'title' => $s['about_values_title'] ?? 'Our Values', 'description' => $s['about_values_text'] ?? '', 'is_active' => true],
                        ],
                        'sort_order' => 3,
                        'is_active' => true,
                    ],
                ],
            ],
            [
                'slug' => 'products',
                'name' => 'Products Series Page',
                'route_name' => 'products.index',
                'public_url' => '/products',
                'meta_title' => $s['products_meta_title'] ?? 'Products – Jisa Decor',
                'meta_description' => $s['products_meta_description'] ?? '',
                'meta_keywords' => $s['seo_default_keywords'] ?? '',
                'sort_order' => 3,
                'sections' => [
                    [
                        'section_key' => 'products_hero',
                        'name' => 'Products Hero Banner',
                        'eyebrow' => $s['products_hero_eyebrow'] ?? 'OUR PRODUCTS',
                        'title' => $s['products_hero_title'] ?? "Explore Our\nFurniture Series",
                        'subtitle' => $s['products_hero_subtitle'] ?? 'A complete range of premium furniture for every space.',
                        'image_path' => $s['products_hero_image'] ?? 'assets/images/banners/hero-living-room.jpg',
                        'image_alt' => 'Jisa Decor Living Room Furniture',
                        'sort_order' => 1,
                        'is_active' => true,
                    ],
                    [
                        'section_key' => 'products_directory',
                        'name' => 'Series Directory & Filters',
                        'title' => $s['products_section_heading'] ?? 'Our Furniture Series',
                        'subtitle' => $s['products_signature_heading'] ?? 'Signature Furniture Series',
                        'eyebrow' => $s['products_sidebar_heading'] ?? 'Furniture Series',
                        'settings' => [
                            'show_all_label' => 'Show All',
                            'sort_label' => 'Sort By:',
                        ],
                        'sort_order' => 2,
                        'is_active' => true,
                    ],
                ],
            ],
            [
                'slug' => 'category',
                'name' => 'Product Category Page',
                'route_name' => 'categories.show',
                'public_url' => '/sofa',
                'meta_title' => 'Product Collections – Jisa Decor',
                'meta_description' => $s['seo_default_description'] ?? '',
                'meta_keywords' => $s['seo_default_keywords'] ?? '',
                'sort_order' => 4,
                'sections' => [
                    [
                        'section_key' => 'category_hero',
                        'name' => 'Collection Hero Banner',
                        'eyebrow' => $s['category_hero_eyebrow'] ?? 'OUR COLLECTION',
                        'title' => 'Collection Banner',
                        'image_path' => $s['category_hero_image'] ?? 'assets/images/banners/collection-sofa-hero.jpg',
                        'image_alt' => 'Jisa Decor Collection Banner',
                        'settings' => [
                            'breadcrumb_home' => 'Home',
                            'breadcrumb_products' => 'Products',
                        ],
                        'sort_order' => 1,
                        'is_active' => true,
                    ],
                    [
                        'section_key' => 'category_grid',
                        'name' => 'Category Products Grid',
                        'title' => 'No products found in this category.',
                        'button_text' => 'Back to Products',
                        'button_url' => '/products',
                        'sort_order' => 2,
                        'is_active' => true,
                    ],
                ],
            ],
            [
                'slug' => 'product_detail',
                'name' => 'Product Detail Page',
                'route_name' => 'products.show',
                'public_url' => '/sofa/ace',
                'meta_title' => 'Product Details – Jisa Decor',
                'meta_description' => $s['seo_default_description'] ?? '',
                'meta_keywords' => $s['seo_default_keywords'] ?? '',
                'sort_order' => 5,
                'sections' => [
                    [
                        'section_key' => 'product_hero',
                        'name' => 'Product Detail Hero Banner',
                        'title' => 'Product Detail Banner',
                        'image_path' => $s['product_detail_hero_image'] ?? 'assets/images/banners/enquiry-hero-bedroom.jpg',
                        'image_alt' => 'Jisa Decor Product Banner',
                        'settings' => [
                            'breadcrumb_home' => 'Home',
                            'breadcrumb_products' => 'Products',
                        ],
                        'sort_order' => 1,
                        'is_active' => true,
                    ],
                    [
                        'section_key' => 'product_main',
                        'name' => 'Product Details, Badges & Actions',
                        'title' => 'Product Specifications',
                        'button_text' => $s['product_enquiry_btn_text'] ?? 'ENQUIRY NOW',
                        'secondary_button_text' => $s['product_contact_btn_text'] ?? 'CONTACT US',
                        'settings' => [
                            'whatsapp_number' => $s['whatsapp_number'] ?? '916356612046',
                        ],
                        'items' => $s['product_quality_badges'] ?? [],
                        'sort_order' => 2,
                        'is_active' => true,
                    ],
                    [
                        'section_key' => 'product_related',
                        'name' => 'Related Products Section',
                        'title' => $s['product_related_heading'] ?? 'Related Products',
                        'sort_order' => 3,
                        'is_active' => true,
                    ],
                    [
                        'section_key' => 'product_enquiry_modal',
                        'name' => 'Product Enquiry Modal',
                        'title' => 'Enquiry for',
                        'subtitle' => 'Fill in your details and our team will get in touch with you soon.',
                        'button_text' => 'SUBMIT ENQUIRY',
                        'sort_order' => 4,
                        'is_active' => true,
                    ],
                ],
            ],
            [
                'slug' => 'dealer',
                'name' => 'Dealers Page',
                'route_name' => 'dealers.index',
                'public_url' => '/dealer',
                'meta_title' => $s['dealer_meta_title'] ?? 'Dealer – Jisa Decor',
                'meta_description' => $s['dealer_meta_description'] ?? '',
                'meta_keywords' => $s['seo_default_keywords'] ?? '',
                'sort_order' => 6,
                'sections' => [
                    [
                        'section_key' => 'dealer_hero',
                        'name' => 'Dealer Hero Banner',
                        'title' => $s['dealer_hero_title'] ?? 'Dealer',
                        'image_path' => $s['dealer_hero_image'] ?? 'assets/images/banners/dealer-hero-sofa.jpg',
                        'image_alt' => 'Jisa Decor Living Room',
                        'settings' => [
                            'breadcrumb_home' => 'Home',
                        ],
                        'sort_order' => 1,
                        'is_active' => true,
                    ],
                    [
                        'section_key' => 'dealer_directory',
                        'name' => 'Dealer Directory & Filters',
                        'title' => $s['dealer_section_heading'] ?? 'Find Your Dealer',
                        'subtitle' => $s['dealer_section_subtitle'] ?? 'Locate our authorized dealers across Madhya Pradesh, Maharashtra, Rajasthan and Gujarat.',
                        'button_text' => $s['dealer_load_more_text'] ?? 'Load More',
                        'settings' => [
                            'city_label' => $s['dealer_city_label'] ?? 'Select your city',
                            'empty_text' => 'No authorized dealers found for the selected city.',
                            'reset_text' => 'All Cities',
                        ],
                        'sort_order' => 2,
                        'is_active' => true,
                    ],
                ],
            ],
            [
                'slug' => 'catalogue',
                'name' => 'Catalogue Page',
                'route_name' => 'catalogue.index',
                'public_url' => '/catalogue',
                'meta_title' => $s['catalogue_meta_title'] ?? 'Catalogue – Jisa Decor',
                'meta_description' => $s['catalogue_meta_description'] ?? '',
                'meta_keywords' => $s['seo_default_keywords'] ?? '',
                'sort_order' => 7,
                'sections' => [
                    [
                        'section_key' => 'catalogue_hero',
                        'name' => 'Catalogue Hero Banner',
                        'title' => $s['catalogue_hero_title'] ?? 'Catalogue',
                        'image_path' => $s['catalogue_hero_image'] ?? 'assets/images/banners/dealer-hero-sofa.jpg',
                        'image_alt' => 'Jisa Decor Living Room Furniture',
                        'settings' => [
                            'breadcrumb_home' => 'Home',
                        ],
                        'sort_order' => 1,
                        'is_active' => true,
                    ],
                    [
                        'section_key' => 'catalogue_grid',
                        'name' => 'Catalogue Cards & Download Popup',
                        'subtitle' => $s['catalogue_modal_subtitle'] ?? 'Enter your details below to download the PDF catalogue.',
                        'button_text' => $s['catalogue_download_btn_text'] ?? 'DOWNLOAD NOW',
                        'secondary_button_text' => $s['catalogue_modal_submit_text'] ?? 'DOWNLOAD PDF',
                        'sort_order' => 2,
                        'is_active' => true,
                    ],
                ],
            ],
            [
                'slug' => 'enquiry',
                'name' => 'Send an Enquiry Page',
                'route_name' => 'enquiry.index',
                'public_url' => '/enquiry',
                'meta_title' => $s['enquiry_meta_title'] ?? 'Send an Enquiry – Jisa Decor',
                'meta_description' => $s['enquiry_meta_description'] ?? '',
                'meta_keywords' => $s['seo_default_keywords'] ?? '',
                'sort_order' => 8,
                'sections' => [
                    [
                        'section_key' => 'enquiry_hero',
                        'name' => 'Enquiry Hero Banner',
                        'title' => $s['enquiry_hero_title'] ?? 'Send an Enquiry',
                        'subtitle' => $s['enquiry_hero_subtitle'] ?? 'Tell us your requirement and our team will get back to you shortly.',
                        'image_path' => $s['enquiry_hero_image'] ?? 'assets/images/banners/enquiry-hero-bedroom.jpg',
                        'image_alt' => 'Luxury Beige Bedroom Furniture',
                        'sort_order' => 1,
                        'is_active' => true,
                    ],
                    [
                        'section_key' => 'enquiry_benefits',
                        'name' => 'Benefits List & Decorative Image',
                        'title' => 'Why Enquire With Us',
                        'image_path' => $s['enquiry_bottom_image'] ?? 'assets/images/home/enquiry-bottom-cabinet.jpg',
                        'image_alt' => 'Jisa Decor Cabinet',
                        'items' => $s['enquiry_benefits'] ?? [],
                        'sort_order' => 2,
                        'is_active' => true,
                    ],
                    [
                        'section_key' => 'enquiry_form',
                        'name' => 'Enquiry Form Labels',
                        'title' => $s['enquiry_form_heading'] ?? 'Enquiry Form',
                        'button_text' => $s['enquiry_submit_text'] ?? 'Send Enquiry',
                        'sort_order' => 3,
                        'is_active' => true,
                    ],
                ],
            ],
            [
                'slug' => 'contact',
                'name' => 'Contact Us Page',
                'route_name' => 'contact.index',
                'public_url' => '/contact-us',
                'meta_title' => $s['contact_meta_title'] ?? 'Contact Us – Jisa Decor',
                'meta_description' => $s['contact_meta_description'] ?? '',
                'meta_keywords' => $s['seo_default_keywords'] ?? '',
                'sort_order' => 9,
                'sections' => [
                    [
                        'section_key' => 'contact_hero',
                        'name' => 'Contact Hero Banner',
                        'eyebrow' => $s['contact_hero_eyebrow'] ?? 'CONTACT US',
                        'title' => $s['contact_hero_title'] ?? 'Get in Touch with Us',
                        'subtitle' => $s['contact_hero_subtitle'] ?? "Have a question, need a quote or want to know more about our furniture? We're here to help.",
                        'image_path' => $s['contact_hero_image'] ?? 'assets/images/banners/hero-living-room.jpg',
                        'image_alt' => 'Jisa Decor Living Room Furniture',
                        'sort_order' => 1,
                        'is_active' => true,
                    ],
                    [
                        'section_key' => 'contact_info_cards',
                        'name' => 'Contact Information Cards',
                        'title' => 'Contact Details',
                        'settings' => [
                            'phone_label' => 'Call Us',
                            'phone' => $s['contact_phone'] ?? '63566 12046',
                            'phone_href' => $s['contact_phone_href'] ?? '+916356612046',
                            'email_label' => 'Email Us',
                            'email' => $s['contact_email'] ?? 'info@jisadecor.com',
                            'address_label' => 'Our Address',
                            'address' => $s['contact_address'] ?? "Sainath Wood Furniture,\nNavi Pipar Road, Lalpur,\nJamnagar, Gujarat – 361280",
                            'map_url' => $s['map_url'] ?? 'https://maps.app.goo.gl/yndTtF7Yms5EFKjm6?g_st=ic',
                            'hours_label' => 'Working Hours',
                            'hours' => $s['business_hours'] ?? 'Mon – Sat : 10:00 AM – 8:00 PM',
                        ],
                        'sort_order' => 2,
                        'is_active' => true,
                    ],
                    [
                        'section_key' => 'contact_form',
                        'name' => 'Send Us a Message Form',
                        'title' => $s['contact_form_heading'] ?? 'Send Us a Message',
                        'subtitle' => $s['contact_form_subtitle'] ?? 'Fill out the form and our team will get back to you soon.',
                        'button_text' => $s['contact_form_button'] ?? 'Send Message',
                        'sort_order' => 3,
                        'is_active' => true,
                    ],
                    [
                        'section_key' => 'contact_showroom',
                        'name' => 'Showroom Photo Card',
                        'title' => 'Showroom Reception',
                        'image_path' => $s['contact_showroom_image'] ?? 'assets/images/products/sofa/Boss.jpg',
                        'image_alt' => 'Jisa Decor Showroom Reception',
                        'sort_order' => 4,
                        'is_active' => true,
                    ],
                ],
            ],
            [
                'slug' => 'global',
                'name' => 'Global Header, Footer & Branding',
                'route_name' => 'home',
                'public_url' => '/',
                'meta_title' => $s['seo_default_title'] ?? '',
                'meta_description' => $s['seo_default_description'] ?? '',
                'meta_keywords' => $s['seo_default_keywords'] ?? '',
                'sort_order' => 10,
                'sections' => [
                    [
                        'section_key' => 'global_header',
                        'name' => 'Navbar, Logo & Navigation Links',
                        'title' => $s['header_logo_text'] ?? 'JISA DECOR.',
                        'image_path' => $s['header_logo_path'] ?? '',
                        'image_alt' => $s['site_name'] ?? 'Jisa Decor',
                        'button_text' => $s['header_enquiry_text'] ?? 'Enquiry',
                        'button_url' => $s['header_enquiry_url'] ?? '/enquiry',
                        'settings' => [
                            'product_label' => $s['header_product_label'] ?? 'Product',
                            'all_products_label' => $s['header_all_products_label'] ?? 'All Products',
                        ],
                        'items' => $s['header_menu_items'] ?? [],
                        'sort_order' => 1,
                        'is_active' => true,
                    ],
                    [
                        'section_key' => 'global_search_popup',
                        'name' => 'Search & Quote Popups',
                        'title' => $s['search_modal_title'] ?? 'Search Jisa Decor Products',
                        'subtitle' => $s['search_modal_subtitle'] ?? 'Find your favorite furniture from our premium collections.',
                        'button_text' => $s['quote_modal_button'] ?? 'Submit',
                        'settings' => [
                            'search_placeholder' => $s['search_input_placeholder'] ?? 'Search sofas, beds, temples, office tables...',
                            'popular_heading' => $s['search_popular_heading'] ?? 'Popular Categories',
                            'quote_title' => $s['quote_modal_title'] ?? 'Get a Personalized Quote',
                        ],
                        'sort_order' => 2,
                        'is_active' => true,
                    ],
                    [
                        'section_key' => 'dream_space_banner',
                        'name' => 'Dream Space CTA Banner (Pre-Footer)',
                        'title' => 'Your dream space starts here.',
                        'subtitle' => 'Discover the world of Jisa Decor.',
                        'button_text' => 'Explore Now',
                        'button_url' => '/products',
                        'sort_order' => 3,
                        'is_active' => true,
                    ],
                    [
                        'section_key' => 'global_footer',
                        'name' => 'Footer Content, Links & Social Media',
                        'title' => $s['footer_company_name'] ?? 'JISA DECOR – SAINATH WOOD FURNITURE',
                        'subtitle' => $s['copyright_text'] ?? 'Copyright © 2026 Jisa Decor. All Rights Reserved.',
                        'description' => $s['footer_address'] ?? "Navi Pipar Road, Lalpur, Gujarat,\nIndia - 361170",
                        'image_path' => $s['footer_logo_path'] ?? 'assets/images/logo/logo.png',
                        'image_alt' => 'JISA DECOR – SAINATH WOOD FURNITURE',
                        'settings' => [
                            'contact_heading' => $s['footer_contact_heading'] ?? 'Contact Info',
                            'useful_heading' => $s['footer_useful_heading'] ?? 'Useful links',
                            'category_heading' => $s['footer_category_heading'] ?? 'Category',
                            'newsletter_heading' => $s['footer_newsletter_heading'] ?? 'Lets Start!',
                            'newsletter_subtitle' => $s['footer_newsletter_subtitle'] ?? 'Subscribe to our newsletter',
                            'newsletter_placeholder' => $s['footer_newsletter_placeholder'] ?? 'Enter your email',
                            'newsletter_button' => $s['footer_newsletter_button'] ?? 'SUBSCRIBE',
                            'map_url' => $s['map_url'] ?? 'https://maps.app.goo.gl/yndTtF7Yms5EFKjm6?g_st=ic',
                        ],
                        'items' => [
                            'useful_links' => $s['footer_useful_links'] ?? [],
                            'category_links' => $s['footer_category_links'] ?? [],
                            'social_links' => $s['footer_social_links'] ?? [],
                        ],
                        'sort_order' => 4,
                        'is_active' => true,
                    ],
                ],
            ],
        ];

        foreach ($pagesSpec as $pageSpec) {
            $sections = $pageSpec['sections'];
            unset($pageSpec['sections']);

            $page = CmsPage::firstOrCreate(
                ['slug' => $pageSpec['slug']],
                $pageSpec
            );

            foreach ($sections as $secData) {
                $existing = CmsPageSection::where('cms_page_id', $page->id)
                    ->where('section_key', $secData['section_key'])
                    ->first();
                if (!$existing) {
                    $secData['cms_page_id'] = $page->id;
                    CmsPageSection::create($secData);
                }
            }
        }

        // Index existing public media assets into media_assets table
        MediaService::syncPublicMediaLibrary();
        CmsService::clearCache();
    }

    private function homeSectionsSeed(array $s): array
    {
        $existingHome = HomeSection::orderBy('sort_order')->get()->keyBy('section_key');
        $defaults = collect(CmsService::defaultHomeSections())->keyBy('section_key');

        $keys = [
            'hero_banner',
            'discover_collection',
            'explore_categories',
            'signature_collection',
            'about_jisa',
            'why_choose_us',
            'download_catalogue',
            'testimonials',
        ];

        $result = [];
        foreach ($keys as $idx => $key) {
            $src = $existingHome->get($key) ?? $defaults->get($key);
            $arr = is_array($src) ? $src : $src->toArray();
            $result[] = [
                'section_key' => $key,
                'name' => $arr['name'] ?? $key,
                'eyebrow' => $arr['eyebrow'] ?? null,
                'title' => $arr['title'] ?? null,
                'subtitle' => $arr['subtitle'] ?? null,
                'description' => $arr['description'] ?? null,
                'button_text' => $arr['button_text'] ?? null,
                'button_url' => $arr['button_url'] ?? null,
                'image_path' => $arr['image_path'] ?? null,
                'secondary_image_path' => $arr['secondary_image_path'] ?? null,
                'image_alt' => $arr['title'] ?? ($arr['name'] ?? ''),
                'items' => $arr['items'] ?? null,
                'sort_order' => $idx + 1,
                'is_active' => $arr['is_active'] ?? true,
            ];
        }

        return $result;
    }
}
