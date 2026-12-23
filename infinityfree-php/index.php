<?php
/**
 * JISA DECOR - Core PHP Front Controller
 * Handles all Public Pages, Public JSON APIs, and Admin Panel Routes.
 */

declare(strict_types=1);

define('JISA_ROOT', __DIR__);
require_once JISA_ROOT . '/includes/bootstrap.php';

$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
// Support HTML form method spoofing (_method=PUT/PATCH/DELETE) identically to Laravel forms
if ($method === 'POST' && !empty($_POST['_method'])) {
    $spoof = strtoupper((string) $_POST['_method']);
    if (in_array($spoof, ['PUT', 'PATCH', 'DELETE'], true)) {
        $method = $spoof;
    }
}

$path = request_path();

// ---------------- PUBLIC APIs & FORM ENDPOINTS ----------------
if ($path === '/search' && $method === 'GET') {
    require JISA_ROOT . '/api/search.php';
    exit;
}
if ($path === '/api/festival/active' && $method === 'GET') {
    require JISA_ROOT . '/api/festival-active.php';
    exit;
}
if ($path === '/api/cms/pages' && $method === 'GET') {
    $cmsApiSlug = null;
    require JISA_ROOT . '/api/cms-pages.php';
    exit;
}
if (preg_match('#^/api/cms/pages/([a-z0-9\-]+)$#i', $path, $m) && $method === 'GET') {
    $cmsApiSlug = strtolower($m[1]);
    require JISA_ROOT . '/api/cms-pages.php';
    exit;
}
if ($path === '/enquiry' && $method === 'POST') {
    require JISA_ROOT . '/api/enquiry.php';
    exit;
}
if ($path === '/contact-us' && $method === 'POST') {
    require JISA_ROOT . '/api/contact.php';
    exit;
}
if ($path === '/newsletter/subscribe' && $method === 'POST') {
    require JISA_ROOT . '/api/subscribe.php';
    exit;
}
if (preg_match('#^/catalogue/(\d+)/download$#', $path, $m) && in_array($method, ['GET', 'POST'], true)) {
    $catalogueId = (int) $m[1];
    require JISA_ROOT . '/api/catalogue-download.php';
    exit;
}

// ---------------- ADMIN ROUTES ----------------
if ($path === '/admin' || str_starts_with($path, '/admin/')) {
    $adminPath = substr($path, 6) ?: '/'; // strip '/admin'

    if ($adminPath === '/login') {
        require JISA_ROOT . '/admin/login.php';
        exit;
    }
    if ($adminPath === '/logout' && $method === 'POST') {
        require JISA_ROOT . '/admin/logout.php';
        exit;
    }

    // All remaining admin routes require authentication
    $currentAdmin = require_admin();

    if ($adminPath === '/' || $adminPath === '') {
        require JISA_ROOT . '/admin/index.php';
        exit;
    }

    // Admin Products
    if ($adminPath === '/products') {
        $action = $method === 'POST' ? 'store' : 'index';
        require JISA_ROOT . '/admin/products.php';
        exit;
    }
    if ($adminPath === '/products/create') {
        $action = 'create';
        require JISA_ROOT . '/admin/product-form.php';
        exit;
    }
    if (preg_match('#^/products/(\d+)/edit$#', $adminPath, $m)) {
        $productId = (int) $m[1];
        $action = 'edit';
        require JISA_ROOT . '/admin/product-form.php';
        exit;
    }
    if (preg_match('#^/products/(\d+)$#', $adminPath, $m)) {
        $productId = (int) $m[1];
        $action = $method === 'DELETE' ? 'destroy' : 'update';
        require JISA_ROOT . '/admin/products.php';
        exit;
    }
    if (preg_match('#^/products/(\d+)/images/(\d+)$#', $adminPath, $m) && $method === 'DELETE') {
        $productId = (int) $m[1];
        $imageId = (int) $m[2];
        $action = 'delete_image';
        require JISA_ROOT . '/admin/products.php';
        exit;
    }

    // Admin Categories
    if ($adminPath === '/categories') {
        $action = $method === 'POST' ? 'store' : 'index';
        require JISA_ROOT . '/admin/categories.php';
        exit;
    }
    if ($adminPath === '/categories/create') {
        $action = 'create';
        require JISA_ROOT . '/admin/category-form.php';
        exit;
    }
    if (preg_match('#^/categories/(\d+)/edit$#', $adminPath, $m)) {
        $categoryId = (int) $m[1];
        $action = 'edit';
        require JISA_ROOT . '/admin/category-form.php';
        exit;
    }
    if (preg_match('#^/categories/(\d+)$#', $adminPath, $m)) {
        $categoryId = (int) $m[1];
        $action = $method === 'DELETE' ? 'destroy' : 'update';
        require JISA_ROOT . '/admin/categories.php';
        exit;
    }

    // Admin Home Banners
    if ($adminPath === '/banners') {
        $action = $method === 'POST' ? 'store' : 'index';
        require JISA_ROOT . '/admin/banners.php';
        exit;
    }
    if ($adminPath === '/banners/create') {
        $action = 'create';
        require JISA_ROOT . '/admin/banner-form.php';
        exit;
    }
    if (preg_match('#^/banners/(\d+)/edit$#', $adminPath, $m)) {
        $bannerId = (int) $m[1];
        $action = 'edit';
        require JISA_ROOT . '/admin/banner-form.php';
        exit;
    }
    if (preg_match('#^/banners/(\d+)$#', $adminPath, $m)) {
        $bannerId = (int) $m[1];
        $action = $method === 'DELETE' ? 'destroy' : 'update';
        require JISA_ROOT . '/admin/banners.php';
        exit;
    }

    // Admin Dealers
    if ($adminPath === '/dealers') {
        $action = $method === 'POST' ? 'store' : 'index';
        require JISA_ROOT . '/admin/dealers.php';
        exit;
    }
    if ($adminPath === '/dealers/create') {
        $action = 'create';
        require JISA_ROOT . '/admin/dealer-form.php';
        exit;
    }
    if (preg_match('#^/dealers/(\d+)/edit$#', $adminPath, $m)) {
        $dealerId = (int) $m[1];
        $action = 'edit';
        require JISA_ROOT . '/admin/dealer-form.php';
        exit;
    }
    if (preg_match('#^/dealers/(\d+)$#', $adminPath, $m)) {
        $dealerId = (int) $m[1];
        $action = $method === 'DELETE' ? 'destroy' : 'update';
        require JISA_ROOT . '/admin/dealers.php';
        exit;
    }

    // Admin Enquiries
    if ($adminPath === '/enquiries' && $method === 'GET') {
        $action = 'index';
        require JISA_ROOT . '/admin/enquiries.php';
        exit;
    }
    if (preg_match('#^/enquiries/(\d+)/mark-read$#', $adminPath, $m) && in_array($method, ['PATCH', 'POST'], true)) {
        $enquiryId = (int) $m[1];
        $action = 'mark_read';
        require JISA_ROOT . '/admin/enquiries.php';
        exit;
    }
    if (preg_match('#^/enquiries/(\d+)/status$#', $adminPath, $m) && in_array($method, ['PATCH', 'POST'], true)) {
        $enquiryId = (int) $m[1];
        $action = 'status';
        require JISA_ROOT . '/admin/enquiries.php';
        exit;
    }
    if (preg_match('#^/enquiries/(\d+)$#', $adminPath, $m) && in_array($method, ['PATCH', 'PUT', 'POST', 'DELETE'], true)) {
        $enquiryId = (int) $m[1];
        $action = $method === 'DELETE' ? 'destroy' : 'update';
        require JISA_ROOT . '/admin/enquiries.php';
        exit;
    }

    // Admin Subscribers
    if ($adminPath === '/subscribers') {
        $action = 'index';
        require JISA_ROOT . '/admin/subscribers.php';
        exit;
    }
    if (preg_match('#^/subscribers/(\d+)$#', $adminPath, $m) && $method === 'DELETE') {
        $subscriberId = (int) $m[1];
        $action = 'destroy';
        require JISA_ROOT . '/admin/subscribers.php';
        exit;
    }

    // Admin Catalogues
    if ($adminPath === '/catalogues') {
        $action = $method === 'POST' ? 'store' : 'index';
        require JISA_ROOT . '/admin/catalogues.php';
        exit;
    }
    if ($adminPath === '/catalogues/create') {
        $action = 'create';
        require JISA_ROOT . '/admin/catalogue-form.php';
        exit;
    }
    if (preg_match('#^/catalogues/(\d+)/edit$#', $adminPath, $m)) {
        $catalogueId = (int) $m[1];
        $action = 'edit';
        require JISA_ROOT . '/admin/catalogue-form.php';
        exit;
    }
    if (preg_match('#^/catalogues/(\d+)$#', $adminPath, $m)) {
        $catalogueId = (int) $m[1];
        $action = $method === 'DELETE' ? 'destroy' : 'update';
        require JISA_ROOT . '/admin/catalogues.php';
        exit;
    }

    // Admin Signature Collections
    if ($adminPath === '/signature-collections') {
        $action = $method === 'POST' ? 'store' : 'index';
        require JISA_ROOT . '/admin/signature-collections.php';
        exit;
    }
    if ($adminPath === '/signature-collections/create') {
        $action = 'create';
        require JISA_ROOT . '/admin/signature-collection-form.php';
        exit;
    }
    if (preg_match('#^/signature-collections/(\d+)/edit$#', $adminPath, $m)) {
        $sigId = (int) $m[1];
        $action = 'edit';
        require JISA_ROOT . '/admin/signature-collection-form.php';
        exit;
    }
    if (preg_match('#^/signature-collections/(\d+)/toggle$#', $adminPath, $m)) {
        $sigId = (int) $m[1];
        $action = 'toggle';
        require JISA_ROOT . '/admin/signature-collections.php';
        exit;
    }
    if (preg_match('#^/signature-collections/(\d+)$#', $adminPath, $m)) {
        $sigId = (int) $m[1];
        $action = $method === 'DELETE' ? 'destroy' : 'update';
        require JISA_ROOT . '/admin/signature-collections.php';
        exit;
    }

    // Admin Festival Animation Manager + APIs
    if ($adminPath === '/festivals') {
        require JISA_ROOT . '/admin/festivals.php';
        exit;
    }
    if ($adminPath === '/api/festivals' || str_starts_with($adminPath, '/api/festivals/')) {
        $festApiPath = substr($adminPath, strlen('/api/festivals')) ?: '/';
        require JISA_ROOT . '/api/admin-festivals.php';
        exit;
    }

    // Admin CMS Media APIs
    if ($adminPath === '/api/cms/media') {
        $action = $method === 'POST' ? 'store' : 'api_index';
        require JISA_ROOT . '/admin/api-media.php';
        exit;
    }
    if (preg_match('#^/api/cms/media/(\d+)$#', $adminPath, $m)) {
        $mediaId = (int) $m[1];
        $action = $method === 'DELETE' ? 'destroy' : 'update';
        require JISA_ROOT . '/admin/api-media.php';
        exit;
    }

    // Admin CMS Pages & Sections
    if ($adminPath === '/cms/pages') {
        require JISA_ROOT . '/admin/cms-pages.php';
        exit;
    }
    if (preg_match('#^/cms/pages/([a-z0-9\-]+)$#i', $adminPath, $m)) {
        $pageSlug = strtolower($m[1]);
        $action = in_array($method, ['PUT', 'POST'], true) ? 'update_page' : 'show';
        require JISA_ROOT . '/admin/cms-page-show.php';
        exit;
    }
    if (preg_match('#^/cms/pages/([a-z0-9\-]+)/sections/reorder$#i', $adminPath, $m) && $method === 'POST') {
        $pageSlug = strtolower($m[1]);
        $action = 'reorder';
        require JISA_ROOT . '/admin/cms-page-show.php';
        exit;
    }
    if (preg_match('#^/cms/pages/([a-z0-9\-]+)/sections/(\d+)/edit$#i', $adminPath, $m)) {
        $pageSlug = strtolower($m[1]);
        $sectionId = (int) $m[2];
        require JISA_ROOT . '/admin/cms-section-edit.php';
        exit;
    }
    if (preg_match('#^/cms/pages/([a-z0-9\-]+)/sections/(\d+)/toggle$#i', $adminPath, $m)) {
        $pageSlug = strtolower($m[1]);
        $sectionId = (int) $m[2];
        $action = 'toggle';
        require JISA_ROOT . '/admin/cms-page-show.php';
        exit;
    }
    if (preg_match('#^/cms/pages/([a-z0-9\-]+)/sections/(\d+)/preview$#i', $adminPath, $m)) {
        $pageSlug = strtolower($m[1]);
        $sectionId = (int) $m[2];
        require JISA_ROOT . '/admin/cms-section-preview.php';
        exit;
    }
    if (preg_match('#^/cms/pages/([a-z0-9\-]+)/sections/(\d+)$#i', $adminPath, $m) && in_array($method, ['PUT', 'POST'], true)) {
        $pageSlug = strtolower($m[1]);
        $sectionId = (int) $m[2];
        $action = 'update';
        require JISA_ROOT . '/admin/cms-section-edit.php';
        exit;
    }

    // Admin Media Library
    if ($adminPath === '/cms/media') {
        $action = $method === 'POST' ? 'store' : 'index';
        require JISA_ROOT . '/admin/media.php';
        exit;
    }
    if ($adminPath === '/cms/media/sync' && $method === 'POST') {
        $action = 'sync';
        require JISA_ROOT . '/admin/media.php';
        exit;
    }
    if (preg_match('#^/cms/media/(\d+)$#', $adminPath, $m)) {
        $mediaId = (int) $m[1];
        $action = $method === 'DELETE' ? 'destroy' : 'update';
        require JISA_ROOT . '/admin/media.php';
        exit;
    }

    // Admin Home Sections redirect/legacy handler
    if ($adminPath === '/cms/home-sections') {
        redirect('/admin/cms/pages/home');
    }

    // Admin Testimonials
    if ($adminPath === '/cms/testimonials') {
        $action = $method === 'POST' ? 'store' : 'index';
        require JISA_ROOT . '/admin/testimonials.php';
        exit;
    }
    if ($adminPath === '/cms/testimonials/reorder' && $method === 'POST') {
        $action = 'reorder';
        require JISA_ROOT . '/admin/testimonials.php';
        exit;
    }
    if ($adminPath === '/cms/testimonials/create') {
        $action = 'create';
        require JISA_ROOT . '/admin/testimonial-form.php';
        exit;
    }
    if (preg_match('#^/cms/testimonials/(\d+)/edit$#', $adminPath, $m)) {
        $testimonialId = (int) $m[1];
        $action = 'edit';
        require JISA_ROOT . '/admin/testimonial-form.php';
        exit;
    }
    if (preg_match('#^/cms/testimonials/(\d+)/toggle$#', $adminPath, $m)) {
        $testimonialId = (int) $m[1];
        $action = 'toggle';
        require JISA_ROOT . '/admin/testimonials.php';
        exit;
    }
    if (preg_match('#^/cms/testimonials/(\d+)$#', $adminPath, $m)) {
        $testimonialId = (int) $m[1];
        $action = $method === 'DELETE' ? 'destroy' : 'update';
        require JISA_ROOT . '/admin/testimonials.php';
        exit;
    }

    // Admin Site Settings
    if ($adminPath === '/cms/settings') {
        $action = in_array($method, ['PUT', 'POST'], true) ? 'update' : 'edit';
        require JISA_ROOT . '/admin/settings.php';
        exit;
    }

    http_response_code(404);
    exit('Admin page not found.');
}

// ---------------- PUBLIC PAGES ----------------
if ($path === '/' && $method === 'GET') {
    track_site_visit();
    require JISA_ROOT . '/pages/home.php';
    exit;
}
if ($path === '/about-us' && $method === 'GET') {
    require JISA_ROOT . '/pages/about.php';
    exit;
}
if ($path === '/products' && $method === 'GET') {
    require JISA_ROOT . '/pages/products.php';
    exit;
}
if ($path === '/dealer' && $method === 'GET') {
    require JISA_ROOT . '/pages/dealers.php';
    exit;
}
if ($path === '/contact-us' && $method === 'GET') {
    require JISA_ROOT . '/pages/contact.php';
    exit;
}
if ($path === '/catalogue' && $method === 'GET') {
    require JISA_ROOT . '/pages/catalogue.php';
    exit;
}
if ($path === '/enquiry' && $method === 'GET') {
    require JISA_ROOT . '/pages/enquiry.php';
    exit;
}

// Category & Product Detail Routes (/{categorySlug} and /{categorySlug}/{productSlug})
if (preg_match('#^/([a-z0-9\-]+)$#', $path, $m) && $method === 'GET') {
    $categorySlug = $m[1];
    require JISA_ROOT . '/pages/category.php';
    exit;
}
if (preg_match('#^/([a-z0-9\-]+)/([a-z0-9\-]+)$#', $path, $m) && $method === 'GET') {
    $categorySlug = $m[1];
    $productSlug = $m[2];
    require JISA_ROOT . '/pages/product-details.php';
    exit;
}

http_response_code(404);
$pageTitle = '404 Not Found – Jisa Decor';
require JISA_ROOT . '/pages/404.php';
