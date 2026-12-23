<?php
/**
 * Core PHP CMS & Media Library Service
 * Exact port of App\Services\CmsService and App\Services\MediaService using PDO.
 */

declare(strict_types=1);

function cms_defaults(): array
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

function cms_setting_groups(): array
{
    return [
        'site_name' => 'general', 'company_tagline' => 'general', 'favicon_path' => 'general', 'favicon_large_path' => 'general',
        'header_logo_text' => 'header', 'header_logo_path' => 'header', 'header_product_label' => 'header',
        'header_all_products_label' => 'header', 'header_enquiry_text' => 'header', 'header_enquiry_url' => 'header',
        'header_menu_items' => 'header', 'search_modal_title' => 'header', 'search_modal_subtitle' => 'header',
        'search_input_placeholder' => 'header', 'search_popular_heading' => 'header', 'quote_modal_title' => 'header',
        'quote_modal_button' => 'header',
        'footer_logo_path' => 'footer', 'footer_company_name' => 'footer', 'footer_contact_heading' => 'footer',
        'footer_address' => 'footer', 'footer_useful_heading' => 'footer', 'footer_category_heading' => 'footer',
        'footer_newsletter_heading' => 'footer', 'footer_newsletter_subtitle' => 'footer', 'footer_newsletter_placeholder' => 'footer',
        'footer_newsletter_button' => 'footer', 'copyright_text' => 'footer', 'footer_useful_links' => 'footer',
        'footer_category_links' => 'footer', 'footer_social_links' => 'footer',
        'company_name' => 'contact', 'contact_phone' => 'contact', 'contact_phone_href' => 'contact',
        'whatsapp_number' => 'contact', 'contact_email' => 'contact', 'contact_address' => 'contact',
        'business_hours' => 'contact', 'map_url' => 'contact', 'facebook_url' => 'contact', 'instagram_url' => 'contact',
        'contact_hero_eyebrow' => 'contact', 'contact_hero_title' => 'contact', 'contact_hero_subtitle' => 'contact',
        'contact_hero_image' => 'contact', 'contact_form_heading' => 'contact', 'contact_form_subtitle' => 'contact',
        'contact_form_button' => 'contact', 'contact_showroom_image' => 'contact', 'contact_meta_title' => 'contact',
        'contact_meta_description' => 'contact',
        'about_hero_eyebrow' => 'about', 'about_hero_title' => 'about', 'about_hero_subtitle' => 'about',
        'about_hero_image' => 'about', 'about_story_eyebrow' => 'about', 'about_story_title' => 'about',
        'about_story_description' => 'about', 'about_story_image' => 'about', 'about_story_button_text' => 'about',
        'about_story_button_url' => 'about', 'about_mission_title' => 'about', 'about_mission_text' => 'about',
        'about_vision_title' => 'about', 'about_vision_text' => 'about', 'about_values_title' => 'about',
        'about_values_text' => 'about', 'about_meta_title' => 'about', 'about_meta_description' => 'about',
        'products_hero_eyebrow' => 'pages', 'products_hero_title' => 'pages', 'products_hero_subtitle' => 'pages',
        'products_hero_image' => 'pages', 'products_sidebar_heading' => 'pages', 'products_section_heading' => 'pages',
        'products_signature_heading' => 'pages', 'products_meta_title' => 'pages', 'products_meta_description' => 'pages',
        'category_hero_eyebrow' => 'pages', 'category_hero_image' => 'pages', 'product_detail_hero_image' => 'pages',
        'product_enquiry_btn_text' => 'pages', 'product_contact_btn_text' => 'pages', 'product_related_heading' => 'pages',
        'product_quality_badges' => 'pages', 'dealer_hero_title' => 'pages', 'dealer_hero_image' => 'pages',
        'dealer_section_heading' => 'pages', 'dealer_section_subtitle' => 'pages', 'dealer_city_label' => 'pages',
        'dealer_load_more_text' => 'pages', 'dealer_meta_title' => 'pages', 'dealer_meta_description' => 'pages',
        'catalogue_hero_title' => 'pages', 'catalogue_hero_image' => 'pages', 'catalogue_download_btn_text' => 'pages',
        'catalogue_modal_subtitle' => 'pages', 'catalogue_modal_submit_text' => 'pages', 'catalogue_meta_title' => 'pages',
        'catalogue_meta_description' => 'pages', 'enquiry_hero_title' => 'pages', 'enquiry_hero_subtitle' => 'pages',
        'enquiry_hero_image' => 'pages', 'enquiry_bottom_image' => 'pages', 'enquiry_form_heading' => 'pages',
        'enquiry_submit_text' => 'pages', 'enquiry_benefits' => 'pages', 'enquiry_meta_title' => 'pages',
        'enquiry_meta_description' => 'pages',
        'seo_default_title' => 'seo', 'seo_default_description' => 'seo', 'seo_default_keywords' => 'seo',
    ];
}

function cms_settings(bool $refresh = false): array
{
    static $cache = null;
    if ($cache !== null && !$refresh) {
        return $cache;
    }

    $defaults = cms_defaults();
    $stored = [];
    if (db_table_exists('site_settings')) {
        foreach (db_all('SELECT `key`, `value` FROM site_settings') as $row) {
            $stored[$row['key']] = $row['value'];
        }
    }

    $jsonKeys = [
        'header_menu_items', 'footer_useful_links', 'footer_category_links',
        'footer_social_links', 'product_quality_badges', 'enquiry_benefits',
    ];

    $merged = $defaults;
    foreach ($stored as $k => $val) {
        if ($val === null) {
            continue;
        }
        if (in_array($k, $jsonKeys, true)) {
            $decoded = json_decode((string) $val, true);
            if (is_array($decoded)) {
                $merged[$k] = $decoded;
            }
        } else {
            $merged[$k] = $val;
        }
    }

    $cache = $merged;
    return $cache;
}

function cms_setting(string $key, mixed $fallback = null): mixed
{
    $all = cms_settings();
    return $all[$key] ?? $fallback;
}

function cms_set_setting(string $key, mixed $value, ?string $group = null): void
{
    $groups = cms_setting_groups();
    $grp = $group ?? ($groups[$key] ?? 'general');
    $strVal = is_array($value) ? json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : (string) $value;
    $now = db_now();

    $existing = db_one('SELECT id FROM site_settings WHERE `key` = ? LIMIT 1', [$key]);
    if ($existing) {
        db_exec('UPDATE site_settings SET `value` = ?, `group` = ?, updated_at = ? WHERE id = ?', [$strVal, $grp, $now, $existing['id']]);
    } else {
        db_insert('INSERT INTO site_settings (`key`, `group`, `value`, created_at, updated_at) VALUES (?, ?, ?, ?, ?)', [$key, $grp, $strVal, $now, $now]);
    }
    cms_clear_cache();
}

function cms_decode_section(array $row): array
{
    $row['items'] = !empty($row['items']) && is_string($row['items'])
        ? (json_decode($row['items'], true) ?: [])
        : (is_array($row['items'] ?? null) ? $row['items'] : []);
    $row['settings'] = !empty($row['settings']) && is_string($row['settings'])
        ? (json_decode($row['settings'], true) ?: [])
        : (is_array($row['settings'] ?? null) ? $row['settings'] : []);
    $row['is_active'] = (bool) ($row['is_active'] ?? true);
    $row['sort_order'] = (int) ($row['sort_order'] ?? 0);
    return $row;
}

function cms_pages(bool $refresh = false): array
{
    static $cache = null;
    if ($cache !== null && !$refresh) {
        return $cache;
    }
    if (!db_table_exists('cms_pages') || !db_table_exists('cms_page_sections')) {
        $cache = [];
        return $cache;
    }

    $pages = db_all('SELECT * FROM cms_pages ORDER BY sort_order ASC, id ASC');
    $sections = db_all('SELECT * FROM cms_page_sections ORDER BY sort_order ASC, id ASC');

    $byPageId = [];
    foreach ($sections as $sec) {
        $decoded = cms_decode_section($sec);
        $byPageId[(int) $sec['cms_page_id']][$sec['section_key']] = $decoded;
    }

    $keyed = [];
    foreach ($pages as $p) {
        $pid = (int) $p['id'];
        $p['is_active'] = (bool) $p['is_active'];
        $p['sort_order'] = (int) $p['sort_order'];
        $p['sections'] = $byPageId[$pid] ?? [];
        $keyed[$p['slug']] = $p;
    }

    $cache = $keyed;
    return $cache;
}

function cms_page(string $slug): ?array
{
    return cms_pages()[$slug] ?? null;
}

function cms_page_sections(string $pageSlug): array
{
    $p = cms_page($pageSlug);
    return $p ? $p['sections'] : [];
}

function cms_page_section(string $pageSlug, string $sectionKey): ?array
{
    return cms_page_sections($pageSlug)[$sectionKey] ?? null;
}

function cms_active_page_sections(string $pageSlug): array
{
    $p = cms_page($pageSlug);
    if (!$p || empty($p['is_active'])) {
        return [];
    }
    $active = array_filter($p['sections'], static fn ($s) => !empty($s['is_active']));
    uasort($active, static fn ($a, $b) => ($a['sort_order'] <=> $b['sort_order']) ?: (($a['id'] ?? 0) <=> ($b['id'] ?? 0)));
    return array_values($active);
}

function cms_home_sections(): array
{
    $home = cms_page('home');
    if ($home && !empty($home['sections'])) {
        return $home['sections'];
    }
    if (db_table_exists('home_sections')) {
        $rows = db_all('SELECT * FROM home_sections ORDER BY sort_order ASC, id ASC');
        if (!empty($rows)) {
            $out = [];
            foreach ($rows as $r) {
                $out[$r['section_key']] = cms_decode_section($r);
            }
            return $out;
        }
    }
    return [];
}

function cms_section(string $key): array
{
    $sections = cms_home_sections();
    if (isset($sections[$key])) {
        return $sections[$key];
    }
    return [
        'section_key' => $key,
        'name'        => headline($key),
        'is_active'   => true,
        'items'       => [],
        'settings'    => [],
    ];
}

function cms_testimonials(bool $onlyActive = true): array
{
    if (!db_table_exists('testimonials')) {
        return [];
    }
    $sql = $onlyActive
        ? 'SELECT * FROM testimonials WHERE is_active = 1 ORDER BY sort_order ASC, id ASC'
        : 'SELECT * FROM testimonials ORDER BY sort_order ASC, id ASC';
    return db_all($sql);
}

function cms_clear_cache(): void
{
    // Invalidate static caches by refreshing on next explicit call if needed;
    // within same request scripts usually redirect after POST.
}

function cms_asset_url(?string $path, string $fallback = ''): string
{
    return asset_url($path, $fallback);
}

function cms_sync_home_section(array $section): void
{
    if (!db_table_exists('home_sections')) {
        return;
    }
    $key = (string) ($section['section_key'] ?? '');
    if ($key === '') {
        return;
    }
    $now = db_now();
    $itemsJson = is_string($section['items'] ?? null)
        ? $section['items']
        : json_encode($section['items'] ?? null, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

    $existing = db_one('SELECT id FROM home_sections WHERE section_key = ? LIMIT 1', [$key]);
    if ($existing) {
        db_exec(
            'UPDATE home_sections SET name=?, eyebrow=?, title=?, subtitle=?, description=?, button_text=?, button_url=?, image_path=?, image_alt=?, secondary_image_path=?, items=?, sort_order=?, is_active=?, updated_at=? WHERE id=?',
            [
                $section['name'] ?? headline($key),
                $section['eyebrow'] ?? null,
                $section['title'] ?? null,
                $section['subtitle'] ?? null,
                $section['description'] ?? null,
                $section['button_text'] ?? null,
                $section['button_url'] ?? null,
                $section['image_path'] ?? null,
                $section['image_alt'] ?? null,
                $section['secondary_image_path'] ?? null,
                $itemsJson,
                (int) ($section['sort_order'] ?? 0),
                !empty($section['is_active']) ? 1 : 0,
                $now,
                $existing['id'],
            ]
        );
    } else {
        db_insert(
            'INSERT INTO home_sections (section_key, name, eyebrow, title, subtitle, description, button_text, button_url, image_path, image_alt, secondary_image_path, items, sort_order, is_active, created_at, updated_at) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',
            [
                $key,
                $section['name'] ?? headline($key),
                $section['eyebrow'] ?? null,
                $section['title'] ?? null,
                $section['subtitle'] ?? null,
                $section['description'] ?? null,
                $section['button_text'] ?? null,
                $section['button_url'] ?? null,
                $section['image_path'] ?? null,
                $section['image_alt'] ?? null,
                $section['secondary_image_path'] ?? null,
                $itemsJson,
                (int) ($section['sort_order'] ?? 0),
                !empty($section['is_active']) ? 1 : 0,
                $now,
                $now,
            ]
        );
    }
}

// ---------- Media Library Helpers ----------

function media_read_dimensions(string $fullPath, string $mediaType): array
{
    if ($mediaType !== 'image' || !is_file($fullPath)) {
        return [null, null];
    }
    $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
    if (in_array($ext, ['svg', 'ico'], true)) {
        return [null, null];
    }
    $info = @getimagesize($fullPath);
    return $info ? [(int) $info[0], (int) $info[1]] : [null, null];
}

function media_guess_mime(string $ext): string
{
    return match (strtolower($ext)) {
        'jpg', 'jpeg' => 'image/jpeg',
        'png' => 'image/png',
        'webp' => 'image/webp',
        'gif' => 'image/gif',
        'svg' => 'image/svg+xml',
        'ico' => 'image/x-icon',
        'mp4' => 'video/mp4',
        'webm' => 'video/webm',
        'ogg' => 'video/ogg',
        default => 'application/octet-stream',
    };
}

function media_store_uploaded(array $file, string $folder = 'cms', ?string $altText = null, ?string $title = null): array
{
    $cleanFolder = trim(preg_replace('/[^a-zA-Z0-9_\-\/]/', '', $folder) ?? 'cms', '/') ?: 'cms';
    $allowedExts = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg', 'mp4', 'webm', 'ogg'];
    $allowedMimes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif', 'image/svg+xml', 'video/mp4', 'video/webm', 'video/ogg'];

    $res = save_uploaded_file($file, 'assets/uploads/' . $cleanFolder, $allowedExts, $allowedMimes, 20971520);
    if (!$res['ok']) {
        throw new RuntimeException($res['error'] ?? 'Media upload failed.');
    }

    $relPath = $res['path'];
    $fullPath = JISA_ROOT . '/' . $relPath;
    $ext = strtolower(pathinfo($relPath, PATHINFO_EXTENSION));
    $mediaType = str_starts_with((string) $res['mime_type'], 'video/') || in_array($ext, ['mp4', 'webm', 'ogg'], true) ? 'video' : 'image';
    [$w, $h] = media_read_dimensions($fullPath, $mediaType);
    $baseTitle = headline(pathinfo($res['original_name'], PATHINFO_FILENAME));
    $now = db_now();

    $id = db_insert(
        'INSERT INTO media_assets (filename, original_name, path, mime_type, media_type, size_bytes, width, height, alt_text, title, folder, created_at, updated_at) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)',
        [
            $res['filename'],
            $res['original_name'],
            $relPath,
            $res['mime_type'],
            $mediaType,
            $res['size'],
            $w,
            $h,
            $altText ?: $baseTitle,
            $title ?: $baseTitle,
            $cleanFolder,
            $now,
            $now,
        ]
    );

    return db_one('SELECT * FROM media_assets WHERE id = ?', [$id]) ?? [];
}

function media_register_existing(string $relativePath, ?string $altText = null, string $folder = 'library'): ?array
{
    $relativePath = ltrim(str_replace('\\', '/', $relativePath), '/');
    $fullPath = JISA_ROOT . '/' . $relativePath;
    if (!is_file($fullPath)) {
        return null;
    }

    $existing = db_one('SELECT * FROM media_assets WHERE path = ? LIMIT 1', [$relativePath]);
    if ($existing) {
        return $existing;
    }

    $ext = strtolower(pathinfo($relativePath, PATHINFO_EXTENSION));
    $mediaType = in_array($ext, ['mp4', 'webm', 'ogg'], true) ? 'video' : 'image';
    [$w, $h] = media_read_dimensions($fullPath, $mediaType);
    $filename = basename($relativePath);
    $baseTitle = headline(pathinfo($filename, PATHINFO_FILENAME));
    $now = db_now();

    $id = db_insert(
        'INSERT INTO media_assets (filename, original_name, path, mime_type, media_type, size_bytes, width, height, alt_text, title, folder, created_at, updated_at) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)',
        [
            $filename,
            $filename,
            $relativePath,
            media_guess_mime($ext),
            $mediaType,
            @filesize($fullPath) ?: 0,
            $w,
            $h,
            $altText ?: $baseTitle,
            $baseTitle,
            $folder,
            $now,
            $now,
        ]
    );

    return db_one('SELECT * FROM media_assets WHERE id = ?', [$id]);
}

function media_sync_public_images(): int
{
    $roots = [
        'banners'    => JISA_ROOT . '/assets/images/banners',
        'categories' => JISA_ROOT . '/assets/images/categories',
        'home'       => JISA_ROOT . '/assets/images/home',
        'logo'       => JISA_ROOT . '/assets/images/logo',
        'catalogues' => JISA_ROOT . '/assets/images/catalogues',
        'uploads'    => JISA_ROOT . '/assets/uploads',
    ];
    $allowed = ['jpg', 'jpeg', 'png', 'webp', 'svg', 'ico', 'mp4', 'webm', 'ogg'];
    $count = 0;
    $rootLen = strlen(str_replace('\\', '/', JISA_ROOT) . '/');

    foreach ($roots as $folder => $dir) {
        if (!is_dir($dir)) {
            continue;
        }
        $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS));
        foreach ($it as $file) {
            if (!$file->isFile()) {
                continue;
            }
            $ext = strtolower($file->getExtension());
            if (!in_array($ext, $allowed, true)) {
                continue;
            }
            $full = str_replace('\\', '/', $file->getPathname());
            $rel = ltrim(substr($full, $rootLen), '/');
            if (media_register_existing($rel, null, $folder)) {
                $count++;
            }
        }
    }
    return $count;
}
