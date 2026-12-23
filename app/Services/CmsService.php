<?php

namespace App\Services;

use App\Models\CmsPage;
use App\Models\CmsPageSection;
use App\Models\HomeSection;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class CmsService
{
    public const CACHE_SETTINGS = 'cms.site_settings';
    public const CACHE_SECTIONS = 'cms.home_sections';
    public const CACHE_TESTIMONIALS = 'cms.testimonials';
    public const CACHE_PAGES = 'cms.pages_tree';

    public static function defaults(): array
    {
        return [
            // General & Branding
            'site_name' => 'Jisa Decor',
            'company_tagline' => 'JISA DECOR – SAINATH WOOD FURNITURE',
            'favicon_path' => 'assets/images/logo/favicon-32x32.png',
            'favicon_large_path' => 'assets/images/logo/favicon-192x192.png',

            // Header & Navigation
            'header_logo_text' => 'JISA DECOR.',
            'header_logo_path' => '',
            'header_product_label' => 'Product',
            'header_all_products_label' => 'All Products',
            'header_enquiry_text' => 'Enquiry',
            'header_enquiry_url' => '/enquiry',
            'header_menu_items' => [
                ['label' => 'Home', 'url' => '/', 'is_active' => true],
                ['label' => 'About Us', 'url' => '/about-us', 'is_active' => true],
                ['label' => 'Contact', 'url' => '/contact-us', 'is_active' => true],
            ],

            // Search Popup & Quote Modal
            'search_modal_title' => 'Search Jisa Decor Products',
            'search_modal_subtitle' => 'Find your favorite furniture from our premium collections.',
            'search_input_placeholder' => 'Search sofas, beds, temples, office tables...',
            'search_popular_heading' => 'Popular Categories',
            'quote_modal_title' => 'Get a Personalized Quote',
            'quote_modal_button' => 'Submit',

            // Footer & Social Media
            'footer_logo_path' => 'assets/images/logo/logo.png',
            'footer_company_name' => 'JISA DECOR – SAINATH WOOD FURNITURE',
            'footer_contact_heading' => 'Contact Info',
            'footer_address' => "Navi Pipar Road, Lalpur, Gujarat,\nIndia - 361170",
            'footer_useful_heading' => 'Useful links',
            'footer_category_heading' => 'Category',
            'footer_newsletter_heading' => 'Lets Start!',
            'footer_newsletter_subtitle' => 'Subscribe to our newsletter',
            'footer_newsletter_placeholder' => 'Enter your email',
            'footer_newsletter_button' => 'SUBSCRIBE',
            'copyright_text' => 'Copyright © 2026 Jisa Decor. All Rights Reserved.',
            'footer_useful_links' => [
                ['label' => 'Home', 'url' => '/', 'is_active' => true],
                ['label' => 'About Us', 'url' => '/about-us', 'is_active' => true],
                ['label' => 'Products', 'url' => '/products', 'is_active' => true],
                ['label' => 'Dealer', 'url' => '/dealer', 'is_active' => true],
                ['label' => 'Contact Us', 'url' => '/contact-us', 'is_active' => true],
            ],
            'footer_category_links' => [
                ['label' => 'Bedset', 'url' => '/crown', 'is_active' => true],
                ['label' => 'Sofa', 'url' => '/sofa', 'is_active' => true],
                ['label' => 'Temple', 'url' => '/temple', 'is_active' => true],
                ['label' => 'Center Table', 'url' => '/center-table', 'is_active' => true],
                ['label' => 'Office Table', 'url' => '/office-table', 'is_active' => true],
            ],
            'footer_social_links' => [
                ['platform' => 'facebook', 'label' => 'Facebook', 'url' => 'https://www.facebook.com/profile.php?id=61550332032294', 'is_active' => true],
                ['platform' => 'instagram', 'label' => 'Instagram', 'url' => 'https://www.instagram.com/jisadecor?utm_source=qr&igsh=MXVhbmVtenlyNG5rMw%3D%3D', 'is_active' => true],
                ['platform' => 'map', 'label' => 'Location Map', 'url' => 'https://maps.app.goo.gl/yndTtF7Yms5EFKjm6?g_st=ic', 'is_active' => true],
            ],

            // Contact Info & Contact Page
            'company_name' => 'Jisa Decor – Sainath Wood Furniture',
            'contact_phone' => '63566 12046',
            'contact_phone_href' => '+916356612046',
            'whatsapp_number' => '916356612046',
            'contact_email' => 'info@jisadecor.com',
            'contact_address' => "Sainath Wood Furniture,\nNavi Pipar Road, Lalpur,\nJamnagar, Gujarat – 361280",
            'business_hours' => 'Mon – Sat : 10:00 AM – 8:00 PM',
            'map_url' => 'https://maps.app.goo.gl/yndTtF7Yms5EFKjm6?g_st=ic',
            'facebook_url' => 'https://www.facebook.com/profile.php?id=61550332032294',
            'instagram_url' => 'https://www.instagram.com/jisadecor?utm_source=qr&igsh=MXVhbmVtenlyNG5rMw%3D%3D',
            'contact_hero_eyebrow' => 'CONTACT US',
            'contact_hero_title' => 'Get in Touch with Us',
            'contact_hero_subtitle' => "Have a question, need a quote or want to know more about our furniture? We're here to help.",
            'contact_hero_image' => 'assets/images/banners/hero-living-room.jpg',
            'contact_form_heading' => 'Send Us a Message',
            'contact_form_subtitle' => 'Fill out the form and our team will get back to you soon.',
            'contact_form_button' => 'Send Message',
            'contact_showroom_image' => 'assets/images/products/sofa/Boss.jpg',
            'contact_meta_title' => 'Contact Us – Jisa Decor',
            'contact_meta_description' => 'Contact Jisa Decor – Sainath Wood Furniture in Jamnagar, Gujarat for wooden furniture enquiries, dealership and custom quotes.',

            // About Page
            'about_hero_eyebrow' => 'ABOUT US',
            'about_hero_title' => 'About Jisa Decor',
            'about_hero_subtitle' => 'Crafting spaces with style, comfort and lasting quality.',
            'about_hero_image' => 'assets/images/banners/hero-living-room.jpg',
            'about_story_eyebrow' => 'WHO WE ARE',
            'about_story_title' => 'A Passion for Better Living',
            'about_story_description' => 'Jisa Decor is a modern furniture brand dedicated to creating stylish, durable and functional furniture for every space. With a perfect blend of design, quality and craftsmanship, we help you turn your house into a truly personal home.',
            'about_story_image' => 'assets/images/categories/explore-bedroom.jpg',
            'about_story_button_text' => 'Our Collection',
            'about_story_button_url' => '/products',
            'about_mission_title' => 'Our Mission',
            'about_mission_text' => 'To design and deliver high-quality, innovative and delightful furniture that adds comfort, beauty and value to your space.',
            'about_vision_title' => 'Our Vision',
            'about_vision_text' => 'To be a trusted and preferred furniture brand known for design excellence, quality and customer satisfaction.',
            'about_values_title' => 'Our Values',
            'about_values_text' => 'Quality, Design, Trust, Innovation and Sustainability.',
            'about_meta_title' => 'About Us – Jisa Decor',
            'about_meta_description' => 'Learn about Jisa Decor (Sainath Wood Furniture) — our passion, mission, vision, values, and craftsmanship.',

            // Products & Category Detail Pages
            'products_hero_eyebrow' => 'OUR PRODUCTS',
            'products_hero_title' => "Explore Our\nFurniture Series",
            'products_hero_subtitle' => 'A complete range of premium furniture for every space.',
            'products_hero_image' => 'assets/images/banners/hero-living-room.jpg',
            'products_sidebar_heading' => 'Furniture Series',
            'products_section_heading' => 'Our Furniture Series',
            'products_signature_heading' => 'Signature Furniture Series',
            'products_meta_title' => 'Products – Jisa Decor',
            'products_meta_description' => 'Explore all Jisa Decor furniture series including ISI Full Laminate, Crown, Prestige, Classic, Sofa, Temple, Office Table and more.',
            'category_hero_eyebrow' => 'OUR COLLECTION',
            'category_hero_image' => 'assets/images/banners/collection-sofa-hero.jpg',
            'product_detail_hero_image' => 'assets/images/banners/enquiry-hero-bedroom.jpg',
            'product_enquiry_btn_text' => 'ENQUIRY NOW',
            'product_contact_btn_text' => 'CONTACT US',
            'product_related_heading' => 'Related Products',
            'product_quality_badges' => [
                ['icon' => 'shield', 'title' => "ISI Certified\nQuality", 'is_active' => true],
                ['icon' => 'layers', 'title' => "Durable\nLaminate", 'is_active' => true],
                ['icon' => 'droplet', 'title' => "Water\nResistant", 'is_active' => true],
                ['icon' => 'gem', 'title' => "Premium\nFinish", 'is_active' => true],
            ],

            // Dealer Page
            'dealer_hero_title' => 'Dealer',
            'dealer_hero_image' => 'assets/images/banners/dealer-hero-sofa.jpg',
            'dealer_section_heading' => 'Find Your Dealer',
            'dealer_section_subtitle' => 'Locate our authorized dealers across Madhya Pradesh, Maharashtra, Rajasthan and Gujarat.',
            'dealer_city_label' => 'Select your city',
            'dealer_load_more_text' => 'Load More',
            'dealer_meta_title' => 'Dealer – Jisa Decor',
            'dealer_meta_description' => 'Find authorized Jisa Decor dealers across Gujarat, Madhya Pradesh, Maharashtra, and Rajasthan.',

            // Catalogue Page
            'catalogue_hero_title' => 'Catalogue',
            'catalogue_hero_image' => 'assets/images/banners/dealer-hero-sofa.jpg',
            'catalogue_download_btn_text' => 'DOWNLOAD NOW',
            'catalogue_modal_subtitle' => 'Enter your details below to download the PDF catalogue.',
            'catalogue_modal_submit_text' => 'DOWNLOAD PDF',
            'catalogue_meta_title' => 'Catalogue – Jisa Decor',
            'catalogue_meta_description' => 'Download official Jisa Decor product catalogues with specifications, designs, and finishes.',

            // Enquiry Page
            'enquiry_hero_title' => 'Send an Enquiry',
            'enquiry_hero_subtitle' => 'Tell us your requirement and our team will get back to you shortly.',
            'enquiry_hero_image' => 'assets/images/banners/enquiry-hero-bedroom.jpg',
            'enquiry_bottom_image' => 'assets/images/home/enquiry-bottom-cabinet.jpg',
            'enquiry_form_heading' => 'Enquiry Form',
            'enquiry_submit_text' => 'Send Enquiry',
            'enquiry_benefits' => [
                ['icon' => 'headset', 'title' => 'Quick Response', 'description' => 'We reply at the earliest.', 'is_active' => true],
                ['icon' => 'shield', 'title' => 'Genuine Information', 'description' => 'Get accurate product details.', 'is_active' => true],
                ['icon' => 'sliders', 'title' => 'Customization Support', 'description' => 'Solutions as per your need.', 'is_active' => true],
            ],
            'enquiry_meta_title' => 'Send an Enquiry – Jisa Decor',
            'enquiry_meta_description' => 'Send your furniture or dealership enquiry to Jisa Decor – Sainath Wood Furniture.',

            // Global SEO Defaults
            'seo_default_title' => 'Jisa Decor – Premium Furniture Manufacturer | Sainath Wood Furniture',
            'seo_default_description' => 'Jisa Decor: Transforming Spaces with Timeless Elegance! Premium sofas, office tables, bed sets, dressing tables, center tables, and mandirs.',
            'seo_default_keywords' => 'Jisa Decor, Sainath Wood Furniture, Wooden Furniture, Sofa, Bedset, Temple, Office Table, Gujarat Furniture',
        ];
    }

    public static function settingGroups(): array
    {
        return [
            'site_name' => 'general',
            'company_tagline' => 'general',
            'favicon_path' => 'general',
            'favicon_large_path' => 'general',

            'header_logo_text' => 'header',
            'header_logo_path' => 'header',
            'header_product_label' => 'header',
            'header_all_products_label' => 'header',
            'header_enquiry_text' => 'header',
            'header_enquiry_url' => 'header',
            'header_menu_items' => 'header',
            'search_modal_title' => 'header',
            'search_modal_subtitle' => 'header',
            'search_input_placeholder' => 'header',
            'search_popular_heading' => 'header',
            'quote_modal_title' => 'header',
            'quote_modal_button' => 'header',

            'footer_logo_path' => 'footer',
            'footer_company_name' => 'footer',
            'footer_contact_heading' => 'footer',
            'footer_address' => 'footer',
            'footer_useful_heading' => 'footer',
            'footer_category_heading' => 'footer',
            'footer_newsletter_heading' => 'footer',
            'footer_newsletter_subtitle' => 'footer',
            'footer_newsletter_placeholder' => 'footer',
            'footer_newsletter_button' => 'footer',
            'copyright_text' => 'footer',
            'footer_useful_links' => 'footer',
            'footer_category_links' => 'footer',
            'footer_social_links' => 'footer',

            'company_name' => 'contact',
            'contact_phone' => 'contact',
            'contact_phone_href' => 'contact',
            'whatsapp_number' => 'contact',
            'contact_email' => 'contact',
            'contact_address' => 'contact',
            'business_hours' => 'contact',
            'map_url' => 'contact',
            'facebook_url' => 'contact',
            'instagram_url' => 'contact',
            'contact_hero_eyebrow' => 'contact',
            'contact_hero_title' => 'contact',
            'contact_hero_subtitle' => 'contact',
            'contact_hero_image' => 'contact',
            'contact_form_heading' => 'contact',
            'contact_form_subtitle' => 'contact',
            'contact_form_button' => 'contact',
            'contact_showroom_image' => 'contact',
            'contact_meta_title' => 'contact',
            'contact_meta_description' => 'contact',

            'about_hero_eyebrow' => 'about',
            'about_hero_title' => 'about',
            'about_hero_subtitle' => 'about',
            'about_hero_image' => 'about',
            'about_story_eyebrow' => 'about',
            'about_story_title' => 'about',
            'about_story_description' => 'about',
            'about_story_image' => 'about',
            'about_story_button_text' => 'about',
            'about_story_button_url' => 'about',
            'about_mission_title' => 'about',
            'about_mission_text' => 'about',
            'about_vision_title' => 'about',
            'about_vision_text' => 'about',
            'about_values_title' => 'about',
            'about_values_text' => 'about',
            'about_meta_title' => 'about',
            'about_meta_description' => 'about',

            'products_hero_eyebrow' => 'pages',
            'products_hero_title' => 'pages',
            'products_hero_subtitle' => 'pages',
            'products_hero_image' => 'pages',
            'products_sidebar_heading' => 'pages',
            'products_section_heading' => 'pages',
            'products_signature_heading' => 'pages',
            'products_meta_title' => 'pages',
            'products_meta_description' => 'pages',
            'category_hero_eyebrow' => 'pages',
            'category_hero_image' => 'pages',
            'product_detail_hero_image' => 'pages',
            'product_enquiry_btn_text' => 'pages',
            'product_contact_btn_text' => 'pages',
            'product_related_heading' => 'pages',
            'product_quality_badges' => 'pages',
            'dealer_hero_title' => 'pages',
            'dealer_hero_image' => 'pages',
            'dealer_section_heading' => 'pages',
            'dealer_section_subtitle' => 'pages',
            'dealer_city_label' => 'pages',
            'dealer_load_more_text' => 'pages',
            'dealer_meta_title' => 'pages',
            'dealer_meta_description' => 'pages',
            'catalogue_hero_title' => 'pages',
            'catalogue_hero_image' => 'pages',
            'catalogue_download_btn_text' => 'pages',
            'catalogue_modal_subtitle' => 'pages',
            'catalogue_modal_submit_text' => 'pages',
            'catalogue_meta_title' => 'pages',
            'catalogue_meta_description' => 'pages',
            'enquiry_hero_title' => 'pages',
            'enquiry_hero_subtitle' => 'pages',
            'enquiry_hero_image' => 'pages',
            'enquiry_bottom_image' => 'pages',
            'enquiry_form_heading' => 'pages',
            'enquiry_submit_text' => 'pages',
            'enquiry_benefits' => 'pages',
            'enquiry_meta_title' => 'pages',
            'enquiry_meta_description' => 'pages',

            'seo_default_title' => 'seo',
            'seo_default_description' => 'seo',
            'seo_default_keywords' => 'seo',
        ];
    }

    public static function defaultHomeSections(): array
    {
        return [
            [
                'section_key' => 'hero_banner',
                'name' => 'Hero Section',
                'eyebrow' => 'FURNITURE • LIFESTYLE • DESIGN',
                'title' => 'Jisa Decor: Transforming Spaces with Timeless Elegance!',
                'subtitle' => 'Furniture designed to make every corner special.',
                'description' => null,
                'button_text' => null,
                'button_url' => null,
                'image_path' => null,
                'secondary_image_path' => null,
                'items' => null,
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'section_key' => 'discover_collection',
                'name' => 'Discover Our Collection',
                'eyebrow' => null,
                'title' => 'DISCOVER OUR COLLECTION',
                'subtitle' => null,
                'description' => null,
                'button_text' => null,
                'button_url' => '/products',
                'image_path' => null,
                'secondary_image_path' => null,
                'items' => [
                    ['image' => 'assets/images/banners/hero-living-room.jpg', 'alt' => 'Jisa Decor Luxury Living Room Sofa & Wooden Center Table', 'position' => 'center 82%', 'is_active' => true],
                    ['image' => 'assets/images/banners/banner-big-img2.jpg', 'alt' => 'Jisa Decor Premium Sofa Collection', 'position' => 'center center', 'is_active' => true],
                    ['image' => 'assets/images/banners/banner-big-img1.jpg', 'alt' => 'Jisa Decor Crafted Bedroom Collection', 'position' => 'center center', 'is_active' => true],
                    ['image' => 'assets/images/banners/banner-big-img4.jpg', 'alt' => 'Jisa Decor Center Table Collection', 'position' => 'center center', 'is_active' => true],
                ],
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'section_key' => 'explore_categories',
                'name' => 'Explore By Category',
                'eyebrow' => '01 — EXPLORE BY CATEGORY',
                'title' => 'Find your perfect piece.',
                'subtitle' => null,
                'description' => null,
                'button_text' => null,
                'button_url' => null,
                'image_path' => null,
                'secondary_image_path' => null,
                'items' => [
                    ['title' => 'BEDROOM', 'slug' => 'isi-dico-palish', 'image' => 'assets/images/categories/explore-bedroom-showroom.jpg', 'alt' => 'Luxury Bedroom Collection', 'position' => '', 'is_active' => true],
                    ['title' => 'SOFA', 'slug' => 'sofa', 'image' => 'assets/images/categories/explore-sofa-showroom.jpg', 'alt' => 'Modern Luxury Sofa Collection', 'position' => '', 'is_active' => true],
                    ['title' => 'TEMPLE', 'slug' => 'temple', 'image' => 'assets/images/categories/explore-temple-showroom.jpg', 'alt' => 'Modern Wooden Home Temple Collection', 'position' => '', 'is_active' => true],
                    ['title' => 'CENTER TABLE', 'slug' => 'center-table', 'image' => 'assets/images/categories/explore-center-table-showroom.jpg', 'alt' => 'Designer Wooden Center Table Collection', 'position' => '', 'is_active' => true],
                    ['title' => 'OFFICE & COMPUTER TABLE', 'slug' => 'office-table', 'image' => 'assets/images/categories/explore-office-table-showroom.jpg', 'alt' => 'Modern Office and Computer Table Collection', 'position' => '', 'is_active' => true],
                    ['title' => 'DRESSING TABLE', 'slug' => 'dressing-table', 'image' => 'assets/images/categories/explore-dressing-table-showroom.jpg', 'alt' => 'Luxury Wooden Dressing Table Collection', 'position' => 'center 75%', 'is_active' => true],
                ],
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'section_key' => 'signature_collection',
                'name' => 'Signature Collection Banner',
                'eyebrow' => '02 — SIGNATURE COLLECTION',
                'title' => 'Furniture with personality.',
                'subtitle' => null,
                'description' => 'Explore Prestige, Crown, Classic and ISI Full Laminate collections.',
                'button_text' => 'EXPLORE SERIES',
                'button_url' => '/products?series=signature',
                'image_path' => 'assets/images/banners/signature-collection.jpg',
                'image_alt' => 'Jisa Decor Signature Bedroom Furniture Collection',
                'secondary_image_path' => null,
                'items' => null,
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'section_key' => 'about_jisa',
                'name' => 'About Detail & Statistics',
                'eyebrow' => 'About Us',
                'title' => 'About Detail',
                'subtitle' => 'Exploring the Quality Ways through Design',
                'description' => "Jisa Decor: Transforming Spaces with Timeless Elegance!\nDiscover a world of exquisite furniture that redefines your living space. Our premium range includes luxurious sofas, sophisticated office tables, cozy bed sets, charming tribois, and beautifully crafted mandirs.\nAt Jisa Decor, we blend style with functionality, ensuring each piece is a masterpiece of quality and design. From concept to creation, we take pride in bringing you furniture that not only fits your space but also adds a touch of opulence.\nWith us, you're not just getting furniture; you're investing in an experience of comfort and refinement. Welcome to Jisa Decor, where every piece tells a story of style and taste. Upgrade your space today!",
                'button_text' => 'Learn More',
                'button_url' => '/about-us',
                'image_path' => 'assets/images/home/about-img1.jpg',
                'secondary_image_path' => 'assets/images/home/about-img2.jpg',
                'items' => [
                    'staff_count' => '150+',
                    'staff_label' => 'Staff Members',
                    'experience_count' => '21+',
                    'experience_label' => 'Years Experience',
                    'strip' => [
                        ['icon' => 'factory', 'num' => '', 'title' => 'In-House Manufacturing', 'is_active' => true],
                        ['icon' => 'users', 'num' => '150+', 'title' => 'Skilled Staff', 'is_active' => true],
                        ['icon' => 'layers', 'num' => '12+', 'title' => 'Furniture Series', 'is_active' => true],
                        ['icon' => 'handshake', 'num' => '1,000+', 'title' => 'Happy Customers', 'is_active' => true],
                    ],
                ],
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'section_key' => 'why_choose_us',
                'name' => 'Why Choose Us & Features',
                'eyebrow' => 'WHY CHOOSE US',
                'title' => 'What Makes Jisa Decor Different?',
                'subtitle' => 'A perfect blend of design, durability and trust, making your space truly special.',
                'description' => null,
                'button_text' => null,
                'button_url' => null,
                'image_path' => 'assets/images/categories/why-choose-jisa-wall.jpg',
                'secondary_image_path' => null,
                'items' => [
                    ['icon' => 'award', 'title' => 'Premium Quality', 'description' => 'Durable materials with long-lasting performance.', 'is_active' => true],
                    ['icon' => 'design', 'title' => 'Modern Designs', 'description' => 'Trendy and space smart furniture for every home.', 'is_active' => true],
                    ['icon' => 'layers', 'title' => 'Wide Range', 'description' => 'A complete collection for every room and need.', 'is_active' => true],
                    ['icon' => 'badge', 'title' => 'Customization', 'description' => 'Personalized designs to match your style and space.', 'is_active' => true],
                    ['icon' => 'handshake', 'title' => 'Trusted Brand', 'description' => 'A name known for quality, reliability and customer satisfaction.', 'is_active' => true],
                    ['icon' => 'headset', 'title' => 'After-Sales Support', 'description' => 'Dedicated support for a smooth and hassle-free experience.', 'is_active' => true],
                ],
                'sort_order' => 6,
                'is_active' => true,
            ],
            [
                'section_key' => 'download_catalogue',
                'name' => 'Download Catalogue Showcase',
                'eyebrow' => 'DOWNLOAD CATALOGUE',
                'title' => "Explore Our\nFurniture Catalogue",
                'subtitle' => 'JISA DECOR.',
                'description' => 'Discover our complete range of premium furniture collections with specifications, designs and finishes.',
                'button_text' => 'Download Catalogue',
                'button_url' => '/catalogue',
                'image_path' => 'assets/images/banners/hero-living-room.jpg',
                'secondary_image_path' => 'assets/images/categories/explore-bedroom.jpg',
                'items' => [
                    ['icon' => 'book', 'title' => 'Complete Product Range', 'is_active' => true],
                    ['icon' => 'grid', 'title' => 'Detailed Specifications', 'is_active' => true],
                    ['icon' => 'pdf', 'title' => 'Easy to Download', 'is_active' => true],
                ],
                'sort_order' => 7,
                'is_active' => true,
            ],
            [
                'section_key' => 'testimonials',
                'name' => 'Customer Testimonials',
                'eyebrow' => 'OUR TESTIMONIALS',
                'title' => 'What Our Customers Say',
                'subtitle' => 'Trusted by homeowners, designers and businesses for quality, design and durability.',
                'description' => null,
                'button_text' => null,
                'button_url' => null,
                'image_path' => null,
                'secondary_image_path' => null,
                'items' => null,
                'sort_order' => 8,
                'is_active' => true,
            ],
            [
                'section_key' => 'dream_space_banner',
                'name' => 'Promotional Dream Space Banner',
                'eyebrow' => null,
                'title' => 'Your dream space starts here.',
                'subtitle' => 'Discover the world of Jisa Decor.',
                'description' => null,
                'button_text' => 'Explore Now',
                'button_url' => '/products',
                'image_path' => null,
                'secondary_image_path' => null,
                'items' => null,
                'sort_order' => 9,
                'is_active' => true,
            ],
        ];
    }

    public static function defaultTestimonials(): array
    {
        return [
            [
                'quote' => 'The quality and finish of the furniture is excellent. It has completely transformed the look of our home.',
                'author_name' => null,
                'author_role' => null,
                'rating' => 5,
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'quote' => 'Modern designs, perfect finish and timely delivery, Jisa Decor truly offers a great furniture experience.',
                'author_name' => null,
                'author_role' => null,
                'rating' => 5,
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'quote' => 'Wide range of designs with customization options. The team says very supportive throughout.',
                'author_name' => null,
                'author_role' => null,
                'rating' => 5,
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];
    }

    public static function settings(): array
    {
        $defaults = self::defaults();

        $stored = Cache::remember(self::CACHE_SETTINGS, 3600, function () {
            try {
                if (!Schema::hasTable('site_settings')) {
                    return [];
                }

                return SiteSetting::query()->pluck('value', 'key')->all();
            } catch (\Throwable $e) {
                return [];
            }
        });

        $jsonKeys = [
            'header_menu_items',
            'footer_useful_links',
            'footer_category_links',
            'footer_social_links',
            'product_quality_badges',
            'enquiry_benefits',
        ];

        $merged = $defaults;
        foreach ($stored as $key => $val) {
            if ($val === null) {
                continue;
            }
            if (in_array($key, $jsonKeys, true)) {
                $decoded = json_decode((string) $val, true);
                if (is_array($decoded)) {
                    $merged[$key] = $decoded;
                }
            } else {
                $merged[$key] = $val;
            }
        }

        return $merged;
    }

    public static function setting(string $key, mixed $fallback = null): mixed
    {
        $all = self::settings();
        return $all[$key] ?? $fallback;
    }

    public static function homeSections(): Collection
    {
        return Cache::remember(self::CACHE_SECTIONS, 3600, function () {
            try {
                $homePage = self::page('home');
                if ($homePage && $homePage->sections->isNotEmpty()) {
                    return $homePage->sections->sortBy([['sort_order', 'asc'], ['id', 'asc']])->keyBy('section_key');
                }

                if (!Schema::hasTable('home_sections')) {
                    return collect(self::defaultHomeSections())
                        ->map(fn ($row) => new HomeSection($row))
                        ->keyBy('section_key');
                }

                $rows = HomeSection::orderBy('sort_order')->orderBy('id')->get();
                if ($rows->isEmpty()) {
                    return collect(self::defaultHomeSections())
                        ->map(fn ($row) => new HomeSection($row))
                        ->keyBy('section_key');
                }

                return $rows->keyBy('section_key');
            } catch (\Throwable $e) {
                return collect(self::defaultHomeSections())
                    ->map(fn ($row) => new HomeSection($row))
                    ->keyBy('section_key');
            }
        });
    }

    public static function section(string $key): HomeSection|CmsPageSection
    {
        $sections = self::homeSections();
        if ($sections->has($key)) {
            return $sections->get($key);
        }

        $fallback = collect(self::defaultHomeSections())->firstWhere('section_key', $key);

        return new HomeSection($fallback ?? ['section_key' => $key, 'name' => Str::headline($key), 'is_active' => true]);
    }

    public static function testimonials(): Collection
    {
        return Cache::remember(self::CACHE_TESTIMONIALS, 3600, function () {
            try {
                if (!Schema::hasTable('testimonials')) {
                    return collect();
                }

                $query = Testimonial::where('is_active', true);
                if (Schema::hasColumn('testimonials', 'is_visible')) {
                    $query->where('is_visible', true);
                }

                return $query
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->get();
            } catch (\Throwable $e) {
                return collect();
            }
        });
    }

    public static function pages(): Collection
    {
        return Cache::remember(self::CACHE_PAGES, 3600, function () {
            try {
                if (!Schema::hasTable('cms_pages') || !Schema::hasTable('cms_page_sections')) {
                    return collect();
                }

                return CmsPage::with(['sections' => fn ($q) => $q->orderBy('sort_order')->orderBy('id')])
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->get()
                    ->keyBy('slug');
            } catch (\Throwable $e) {
                return collect();
            }
        });
    }

    public static function page(string $slug): ?CmsPage
    {
        return self::pages()->get($slug);
    }

    public static function pageSections(string $pageSlug): Collection
    {
        $page = self::page($pageSlug);
        if (!$page) {
            return collect();
        }

        return $page->sections->keyBy('section_key');
    }

    public static function pageSection(string $pageSlug, string $sectionKey): ?CmsPageSection
    {
        return self::pageSections($pageSlug)->get($sectionKey);
    }

    public static function activePageSections(string $pageSlug): Collection
    {
        $page = self::page($pageSlug);
        if (!$page || !$page->is_active) {
            return collect();
        }

        return $page->sections
            ->where('is_active', true)
            ->sortBy([['sort_order', 'asc'], ['id', 'asc']])
            ->values();
    }

    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_SETTINGS);
        Cache::forget(self::CACHE_SECTIONS);
        Cache::forget(self::CACHE_TESTIMONIALS);
        Cache::forget(self::CACHE_PAGES);
    }

    public static function uploadMedia(UploadedFile $file, string $subdir = 'cms', string $prefix = 'media', ?string $altText = null): string
    {
        $asset = MediaService::storeUploadedFile($file, $subdir, $altText, Str::headline($prefix));

        return $asset->path;
    }

    public static function assetUrl(?string $path, string $fallback = ''): string
    {
        $candidate = trim((string) $path);
        if ($candidate !== '') {
            if (Str::startsWith($candidate, ['http://', 'https://', '//'])) {
                return $candidate;
            }
            if (file_exists(public_path($candidate))) {
                return asset($candidate);
            }
        }

        $fb = trim($fallback);
        if ($fb !== '') {
            return Str::startsWith($fb, ['http://', 'https://', '//']) ? $fb : asset($fb);
        }

        return '';
    }

    public static function sectionEditorConfig(string $sectionKey): array
    {
        $baseKey = Str::startsWith($sectionKey, 'signature_collection_') ? 'signature_collection' : $sectionKey;

        $iconSets = [
            'why_choose_us' => [
                'award' => 'Award / Quality',
                'design' => 'Modern Design',
                'layers' => 'Wide Range / Layers',
                'badge' => 'Verified Badge',
                'handshake' => 'Trusted Brand / Handshake',
                'headset' => 'After-Sales Support',
            ],
            'about_mvv' => [
                'mission' => 'Mission Target',
                'vision' => 'Vision Eye',
                'values' => 'Values Diamond',
            ],
            'download_catalogue' => [
                'book' => 'Book / Product Range',
                'grid' => 'Grid / Specifications',
                'pdf' => 'PDF Document',
            ],
            'enquiry_benefits' => [
                'headset' => 'Support Headset',
                'shield' => 'Quality Shield',
                'sliders' => 'Customization Sliders',
            ],
            'product_main' => [
                'shield' => 'ISI Certified Shield',
                'layers' => 'Durable Laminate Layers',
                'droplet' => 'Water Resistant Droplet',
                'gem' => 'Premium Finish Gem',
            ],
            'about_jisa_strip' => [
                'factory' => 'Factory / Manufacturing',
                'users' => 'Staff / Users',
                'layers' => 'Furniture Series',
                'handshake' => 'Happy Customers',
            ],
        ];

        $profiles = [
            'hero_banner' => [
                'content' => [
                    'eyebrow' => 'Eyebrow / Top Tagline',
                    'title' => 'Main Hero Heading',
                    'subtitle' => 'Hero Subtitle / Description',
                ],
                'media' => [
                    'image' => ['label' => 'Desktop Lead Banner Image', 'recommended' => '1440×670 px JPG/PNG/WEBP'],
                    'mobile_image' => ['label' => 'Mobile Banner Image (Optional)', 'recommended' => '768×480 px JPG/PNG/WEBP'],
                    'video' => ['label' => 'Lead Hero Video (Optional MP4 / WEBM)', 'recommended' => 'MP4 / WEBM landscape video'],
                ],
                'image_alt' => true,
            ],
            'discover_collection' => [
                'content' => [
                    'title' => 'Collection Bar Heading',
                    'button_url' => 'Heading Arrow Link URL',
                ],
                'media' => [],
                'image_alt' => false,
            ],
            'explore_categories' => [
                'content' => [
                    'eyebrow' => 'Eyebrow Label',
                    'title' => 'Section Heading',
                ],
                'media' => [],
                'image_alt' => false,
            ],
            'signature_collection' => [
                'content' => [
                    'eyebrow' => 'Section Number / Eyebrow',
                    'title' => 'Main Heading',
                    'description' => 'Collection Description',
                    'button_text' => 'CTA Button Text',
                    'button_url' => 'CTA Button URL',
                ],
                'media' => [
                    'image' => ['label' => 'Signature Collection Banner Image', 'recommended' => '1240×460 px wide landscape JPG/PNG/WEBP'],
                ],
                'image_alt' => true,
            ],
            'about_jisa' => [
                'content' => [
                    'eyebrow' => 'Eyebrow Label',
                    'title' => 'Section Heading',
                    'subtitle' => 'Subheading',
                    'description' => 'About Paragraphs (one paragraph per line)',
                    'button_text' => 'CTA Button Text',
                    'button_url' => 'CTA Button URL',
                ],
                'media' => [
                    'image' => ['label' => 'Factory / Top-Left Photo', 'recommended' => '600×420 px JPG/PNG/WEBP'],
                    'secondary_image' => ['label' => 'Bedroom / Bottom-Right Photo', 'recommended' => '600×420 px JPG/PNG/WEBP'],
                ],
                'image_alt' => true,
            ],
            'why_choose_us' => [
                'content' => [
                    'eyebrow' => 'Eyebrow Label',
                    'title' => 'Section Heading',
                    'subtitle' => 'Section Subtitle',
                ],
                'media' => [
                    'image' => ['label' => 'Brand Feature Photo (Left Column)', 'recommended' => '600×520 px JPG/PNG/WEBP'],
                ],
                'image_alt' => true,
            ],
            'download_catalogue' => [
                'content' => [
                    'eyebrow' => 'Eyebrow Label',
                    'title' => 'Section Heading (use new line for orange highlight)',
                    'subtitle' => 'Booklet Brand Label',
                    'description' => 'Catalogue Section Description',
                    'button_text' => 'CTA Button Text',
                    'button_url' => 'CTA Button URL',
                ],
                'media' => [
                    'image' => ['label' => 'Front Booklet Cover Image', 'recommended' => '480×560 px JPG/PNG/WEBP'],
                    'secondary_image' => ['label' => 'Back Booklet Cover Image', 'recommended' => '480×560 px JPG/PNG/WEBP'],
                ],
                'image_alt' => true,
            ],
            'testimonials' => [
                'content' => [
                    'eyebrow' => 'Eyebrow Label',
                    'title' => 'Section Heading',
                    'subtitle' => 'Section Subtitle',
                ],
                'media' => [],
                'image_alt' => false,
            ],
            'about_hero' => [
                'content' => [
                    'eyebrow' => 'Breadcrumb / Eyebrow',
                    'title' => 'Hero Heading',
                    'subtitle' => 'Hero Subtitle',
                ],
                'media' => [
                    'image' => ['label' => 'Desktop Hero Banner', 'recommended' => '1440×420 px JPG/PNG/WEBP'],
                    'mobile_image' => ['label' => 'Mobile Hero Banner (Optional)', 'recommended' => '768×420 px JPG/PNG/WEBP'],
                ],
                'image_alt' => true,
            ],
            'about_who_we_are' => [
                'content' => [
                    'eyebrow' => 'Eyebrow Label',
                    'title' => 'Story Heading',
                    'description' => 'Story Content',
                    'button_text' => 'CTA Button Text',
                    'button_url' => 'CTA Button URL',
                ],
                'media' => [
                    'image' => ['label' => 'Who We Are Photo', 'recommended' => '680×500 px JPG/PNG/WEBP'],
                ],
                'image_alt' => true,
            ],
            'about_mvv' => [
                'content' => [],
                'media' => [],
                'image_alt' => false,
            ],
            'products_hero' => [
                'content' => [
                    'eyebrow' => 'Eyebrow Label',
                    'title' => 'Hero Heading',
                    'subtitle' => 'Hero Subtitle',
                ],
                'media' => [
                    'image' => ['label' => 'Desktop Hero Banner', 'recommended' => '1440×420 px JPG/PNG/WEBP'],
                    'mobile_image' => ['label' => 'Mobile Hero Banner (Optional)', 'recommended' => '768×420 px JPG/PNG/WEBP'],
                ],
                'image_alt' => true,
            ],
            'products_directory' => [
                'content' => [
                    'eyebrow' => 'Sidebar Heading',
                    'title' => 'Main Grid Heading',
                    'subtitle' => 'Signature Series Heading',
                ],
                'media' => [],
                'image_alt' => false,
            ],
            'category_hero' => [
                'content' => [
                    'eyebrow' => 'Eyebrow Label',
                ],
                'media' => [
                    'image' => ['label' => 'Default Collection Hero Banner', 'recommended' => '1440×380 px JPG/PNG/WEBP'],
                    'mobile_image' => ['label' => 'Mobile Hero Fallback (Optional)', 'recommended' => '768×340 px JPG/PNG/WEBP'],
                ],
                'image_alt' => true,
            ],
            'category_grid' => [
                'content' => [
                    'title' => 'Empty Category Message',
                    'button_text' => 'Empty-State Button Text',
                    'button_url' => 'Empty-State Button URL',
                ],
                'media' => [],
                'image_alt' => false,
            ],
            'product_hero' => [
                'content' => [],
                'media' => [
                    'image' => ['label' => 'Default Product Hero Banner', 'recommended' => '1440×380 px JPG/PNG/WEBP'],
                    'mobile_image' => ['label' => 'Mobile Hero Banner (Optional)', 'recommended' => '768×340 px JPG/PNG/WEBP'],
                ],
                'image_alt' => true,
            ],
            'product_main' => [
                'content' => [
                    'title' => 'Specifications Heading',
                    'button_text' => 'Enquiry Button Label',
                    'secondary_button_text' => 'Contact Button Label',
                ],
                'media' => [],
                'image_alt' => false,
            ],
            'product_related' => [
                'content' => [
                    'title' => 'Related Products Heading',
                ],
                'media' => [],
                'image_alt' => false,
            ],
            'product_enquiry_modal' => [
                'content' => [
                    'title' => 'Modal Title Prefix',
                    'subtitle' => 'Modal Subtitle',
                    'button_text' => 'Submit Button Label',
                ],
                'media' => [],
                'image_alt' => false,
            ],
            'dealer_hero' => [
                'content' => [
                    'title' => 'Hero Heading',
                ],
                'media' => [
                    'image' => ['label' => 'Desktop Dealer Hero Banner', 'recommended' => '1440×380 px JPG/PNG/WEBP'],
                    'mobile_image' => ['label' => 'Mobile Dealer Hero Banner (Optional)', 'recommended' => '768×340 px JPG/PNG/WEBP'],
                ],
                'image_alt' => true,
            ],
            'dealer_directory' => [
                'content' => [
                    'title' => 'Directory Heading',
                    'subtitle' => 'Directory Description',
                    'button_text' => 'Load More Button Label',
                ],
                'media' => [],
                'image_alt' => false,
            ],
            'catalogue_hero' => [
                'content' => [
                    'title' => 'Hero Heading',
                ],
                'media' => [
                    'image' => ['label' => 'Desktop Catalogue Hero Banner', 'recommended' => '1440×380 px JPG/PNG/WEBP'],
                    'mobile_image' => ['label' => 'Mobile Catalogue Hero Banner (Optional)', 'recommended' => '768×340 px JPG/PNG/WEBP'],
                ],
                'image_alt' => true,
            ],
            'catalogue_grid' => [
                'content' => [
                    'subtitle' => 'Download Modal Subtitle',
                    'button_text' => 'Card Download Button Label',
                    'secondary_button_text' => 'Modal Submit Button Label',
                ],
                'media' => [],
                'image_alt' => false,
            ],
            'enquiry_hero' => [
                'content' => [
                    'title' => 'Hero Heading',
                    'subtitle' => 'Hero Subtitle',
                ],
                'media' => [
                    'image' => ['label' => 'Desktop Enquiry Hero Banner', 'recommended' => '1440×380 px JPG/PNG/WEBP'],
                    'mobile_image' => ['label' => 'Mobile Enquiry Hero Banner (Optional)', 'recommended' => '768×340 px JPG/PNG/WEBP'],
                ],
                'image_alt' => true,
            ],
            'enquiry_benefits' => [
                'content' => [],
                'media' => [
                    'image' => ['label' => 'Bottom-Left Decorative Cabinet Image', 'recommended' => '520×420 px JPG/PNG/WEBP'],
                ],
                'image_alt' => true,
            ],
            'enquiry_form' => [
                'content' => [
                    'title' => 'Enquiry Form Heading',
                    'button_text' => 'Submit Button Label',
                ],
                'media' => [],
                'image_alt' => false,
            ],
            'contact_hero' => [
                'content' => [
                    'eyebrow' => 'Eyebrow Label',
                    'title' => 'Hero Heading',
                    'subtitle' => 'Hero Subtitle',
                ],
                'media' => [
                    'image' => ['label' => 'Desktop Contact Hero Banner', 'recommended' => '1440×380 px JPG/PNG/WEBP'],
                    'mobile_image' => ['label' => 'Mobile Contact Hero Banner (Optional)', 'recommended' => '768×340 px JPG/PNG/WEBP'],
                ],
                'image_alt' => true,
            ],
            'contact_info_cards' => [
                'content' => [],
                'media' => [],
                'image_alt' => false,
            ],
            'contact_form' => [
                'content' => [
                    'title' => 'Form Heading',
                    'subtitle' => 'Form Subtitle',
                    'button_text' => 'Submit Button Label',
                ],
                'media' => [],
                'image_alt' => false,
            ],
            'contact_showroom' => [
                'content' => [],
                'media' => [
                    'image' => ['label' => 'Showroom Reception Photo', 'recommended' => '520×580 px JPG/PNG/WEBP'],
                ],
                'image_alt' => true,
            ],
            'global_header' => [
                'content' => [
                    'title' => 'Header Text Logo (used if no logo image)',
                    'button_text' => 'Header CTA Button Text',
                    'button_url' => 'Header CTA Button URL',
                ],
                'media' => [
                    'image' => ['label' => 'Optional Header Logo Image', 'recommended' => 'PNG/SVG transparent logo (max height 42px)'],
                    'secondary_image' => ['label' => 'Site Favicon (32×32)', 'recommended' => '32×32 px PNG/ICO'],
                ],
                'image_alt' => true,
            ],
            'global_search_popup' => [
                'content' => [
                    'title' => 'Search Modal Heading',
                    'subtitle' => 'Search Modal Subtitle',
                    'button_text' => 'Quote Submit Button Label',
                ],
                'media' => [],
                'image_alt' => false,
            ],
            'dream_space_banner' => [
                'content' => [
                    'title' => 'Banner Heading',
                    'subtitle' => 'Banner Subtitle',
                    'button_text' => 'CTA Button Text',
                    'button_url' => 'CTA Button URL',
                ],
                'media' => [],
                'image_alt' => false,
            ],
            'global_footer' => [
                'content' => [
                    'title' => 'Footer Company Name',
                    'subtitle' => 'Copyright Text',
                    'description' => 'Footer Address',
                ],
                'media' => [
                    'image' => ['label' => 'Footer Logo Image', 'recommended' => '180×70 px transparent PNG/SVG'],
                ],
                'image_alt' => true,
            ],
        ];

        $cfg = $profiles[$baseKey] ?? [
            'content' => [
                'eyebrow' => 'Eyebrow Label',
                'title' => 'Heading / Title',
                'subtitle' => 'Subtitle',
                'description' => 'Description / Content',
                'button_text' => 'Primary Button Text',
                'button_url' => 'Primary Button URL',
            ],
            'media' => [
                'image' => ['label' => 'Primary Image', 'recommended' => 'JPG/PNG/WEBP'],
            ],
            'image_alt' => true,
        ];

        $cfg['icons'] = $iconSets;

        return $cfg;
    }
}
