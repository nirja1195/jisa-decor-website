<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\BannerController as AdminBannerController;
use App\Http\Controllers\Admin\CatalogueController as AdminCatalogueController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\Cms\HomeSectionController as AdminCmsHomeSectionController;
use App\Http\Controllers\Admin\Cms\MediaController as AdminCmsMediaController;
use App\Http\Controllers\Admin\Cms\PageContentController as AdminCmsPageContentController;
use App\Http\Controllers\Admin\Cms\PageController as AdminCmsPageController;
use App\Http\Controllers\Admin\Cms\SiteSettingController as AdminCmsSiteSettingController;
use App\Http\Controllers\Admin\Cms\TestimonialController as AdminCmsTestimonialController;
use App\Http\Controllers\Api\CmsPublicController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DealerController as AdminDealerController;
use App\Http\Controllers\Admin\EnquiryController as AdminEnquiryController;
use App\Http\Controllers\Admin\FestivalController as AdminFestivalController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\SignatureCollectionController as AdminSignatureCollectionController;
use App\Http\Controllers\Admin\SubscriberController as AdminSubscriberController;
use App\Http\Controllers\Api\FestivalPublicController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DealerController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/search', [ProductController::class, 'search'])->name('products.search');
Route::get('/about-us', [AboutController::class, 'index'])->name('about');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/dealer', [DealerController::class, 'index'])->name('dealers.index');
Route::get('/contact-us', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact-us', [ContactController::class, 'store'])->name('contact.store');

Route::get('/catalogue', [EnquiryController::class, 'catalogueIndex'])->name('catalogue.index');
Route::match(['get', 'post'], '/catalogue/{catalogue}/download', [EnquiryController::class, 'catalogueDownload'])->name('catalogue.download');

Route::get('/enquiry', [EnquiryController::class, 'index'])->name('enquiry.index');
Route::post('/enquiry', [EnquiryController::class, 'store'])->name('enquiry.store');
Route::post('/newsletter/subscribe', [EnquiryController::class, 'subscribe'])->name('newsletter.subscribe');

// Public Published CMS APIs
Route::prefix('api/cms')->name('api.cms.')->group(function () {
    Route::get('/pages', [CmsPublicController::class, 'index'])->name('pages.index');
    Route::get('/pages/{slug}', [CmsPublicController::class, 'show'])->name('pages.show');
});

// Public Read-Only Active Festival Config API
Route::get('/api/festival/active', [FestivalPublicController::class, 'active'])->name('api.festival.active');

// Admin Routes (separate from public site)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');

    Route::middleware('admin')->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::resource('products', AdminProductController::class)->except(['show']);
        Route::delete('products/{product}/images/{image}', [AdminProductController::class, 'deleteImage'])->name('products.images.destroy');

        Route::resource('categories', AdminCategoryController::class)->except(['show']);
        Route::resource('banners', AdminBannerController::class)->except(['show']);
        Route::resource('dealers', AdminDealerController::class)->except(['show']);

        Route::get('enquiries', [AdminEnquiryController::class, 'index'])->name('enquiries.index');
        Route::patch('enquiries/{enquiry}', [AdminEnquiryController::class, 'update'])->name('enquiries.update');
        Route::patch('enquiries/{enquiry}/mark-read', [AdminEnquiryController::class, 'markRead'])->name('enquiries.markRead');
        Route::patch('enquiries/{enquiry}/status', [AdminEnquiryController::class, 'updateStatus'])->name('enquiries.status');
        Route::delete('enquiries/{enquiry}', [AdminEnquiryController::class, 'destroy'])->name('enquiries.destroy');

        Route::get('subscribers', [AdminSubscriberController::class, 'index'])->name('subscribers.index');
        Route::delete('subscribers/{subscriber}', [AdminSubscriberController::class, 'destroy'])->name('subscribers.destroy');

        Route::resource('catalogues', AdminCatalogueController::class)->except(['show']);
        Route::resource('signature-collections', AdminSignatureCollectionController::class)->except(['show']);
        Route::patch('signature-collections/{signatureCollection}/toggle', [AdminSignatureCollectionController::class, 'toggle'])->name('signature-collections.toggle');

        // Festival Animation Settings (Christmas & Makar Sankranti UI + Secured Admin JSON APIs)
        Route::get('festivals', [AdminFestivalController::class, 'index'])->name('festivals.index');
        Route::prefix('api/festivals')->name('api.festivals.')->group(function () {
            Route::get('/', [AdminFestivalController::class, 'listAll'])->name('index');
            Route::post('/save', [AdminFestivalController::class, 'saveManagerSettings'])->name('save');
            Route::post('/apply', [AdminFestivalController::class, 'applyLive'])->name('apply');
            Route::post('/reset', [AdminFestivalController::class, 'resetToDefault'])->name('reset');
            Route::post('/disable', [AdminFestivalController::class, 'disableAll'])->name('disable');
            Route::post('/sankranti/save', [AdminFestivalController::class, 'saveSankranti'])->name('sankranti.save');
            Route::post('/sankranti/apply', [AdminFestivalController::class, 'applySankranti'])->name('sankranti.apply');
            Route::post('/sankranti/reset', [AdminFestivalController::class, 'resetSankranti'])->name('sankranti.reset');
            Route::post('/vasant-panchami/save', [AdminFestivalController::class, 'saveVasantPanchami'])->name('vasant_panchami.save');
            Route::post('/vasant-panchami/apply', [AdminFestivalController::class, 'applyVasantPanchami'])->name('vasant_panchami.apply');
            Route::post('/vasant-panchami/reset', [AdminFestivalController::class, 'resetVasantPanchami'])->name('vasant_panchami.reset');
            Route::post('/maha-shivratri/save', [AdminFestivalController::class, 'saveMahaShivratri'])->name('maha_shivratri.save');
            Route::post('/maha-shivratri/apply', [AdminFestivalController::class, 'applyMahaShivratri'])->name('maha_shivratri.apply');
            Route::post('/maha-shivratri/reset', [AdminFestivalController::class, 'resetMahaShivratri'])->name('maha_shivratri.reset');
            Route::post('/holi/save', [AdminFestivalController::class, 'saveHoli'])->name('holi.save');
            Route::post('/holi/apply', [AdminFestivalController::class, 'applyHoli'])->name('holi.apply');
            Route::post('/holi/reset', [AdminFestivalController::class, 'resetHoli'])->name('holi.reset');
            Route::post('/rath-yatra/save', [AdminFestivalController::class, 'saveRathYatra'])->name('rath_yatra.save');
            Route::post('/rath-yatra/apply', [AdminFestivalController::class, 'applyRathYatra'])->name('rath_yatra.apply');
            Route::post('/rath-yatra/reset', [AdminFestivalController::class, 'resetRathYatra'])->name('rath_yatra.reset');
            Route::post('/raksha-bandhan/save', [AdminFestivalController::class, 'saveRakshaBandhan'])->name('raksha_bandhan.save');
            Route::post('/raksha-bandhan/apply', [AdminFestivalController::class, 'applyRakshaBandhan'])->name('raksha_bandhan.apply');
            Route::post('/raksha-bandhan/reset', [AdminFestivalController::class, 'resetRakshaBandhan'])->name('raksha_bandhan.reset');
            Route::post('/janmashtami/save', [AdminFestivalController::class, 'saveJanmashtami'])->name('janmashtami.save');
            Route::post('/janmashtami/apply', [AdminFestivalController::class, 'applyJanmashtami'])->name('janmashtami.apply');
            Route::post('/janmashtami/reset', [AdminFestivalController::class, 'resetJanmashtami'])->name('janmashtami.reset');
            Route::post('/ganesh-chaturthi/save', [AdminFestivalController::class, 'saveGaneshChaturthi'])->name('ganesh_chaturthi.save');
            Route::post('/ganesh-chaturthi/apply', [AdminFestivalController::class, 'applyGaneshChaturthi'])->name('ganesh_chaturthi.apply');
            Route::post('/ganesh-chaturthi/reset', [AdminFestivalController::class, 'resetGaneshChaturthi'])->name('ganesh_chaturthi.reset');
            Route::post('/navratri/save', [AdminFestivalController::class, 'saveNavratri'])->name('navratri.save');
            Route::post('/navratri/apply', [AdminFestivalController::class, 'applyNavratri'])->name('navratri.apply');
            Route::post('/navratri/reset', [AdminFestivalController::class, 'resetNavratri'])->name('navratri.reset');
            Route::post('/dussehra/save', [AdminFestivalController::class, 'saveDussehra'])->name('dussehra.save');
            Route::post('/dussehra/apply', [AdminFestivalController::class, 'applyDussehra'])->name('dussehra.apply');
            Route::post('/dussehra/reset', [AdminFestivalController::class, 'resetDussehra'])->name('dussehra.reset');
            Route::post('/diwali/save', [AdminFestivalController::class, 'saveDiwali'])->name('diwali.save');
            Route::post('/diwali/apply', [AdminFestivalController::class, 'applyDiwali'])->name('diwali.apply');
            Route::post('/diwali/reset', [AdminFestivalController::class, 'resetDiwali'])->name('diwali.reset');
            Route::post('/bhai-dooj/save', [AdminFestivalController::class, 'saveBhaiDooj'])->name('bhai_dooj.save');
            Route::post('/bhai-dooj/apply', [AdminFestivalController::class, 'applyBhaiDooj'])->name('bhai_dooj.apply');
            Route::post('/bhai-dooj/reset', [AdminFestivalController::class, 'resetBhaiDooj'])->name('bhai_dooj.reset');
            Route::post('/tulsi-vivah/save', [AdminFestivalController::class, 'saveTulsiVivah'])->name('tulsi_vivah.save');
            Route::post('/tulsi-vivah/apply', [AdminFestivalController::class, 'applyTulsiVivah'])->name('tulsi_vivah.apply');
            Route::post('/tulsi-vivah/reset', [AdminFestivalController::class, 'resetTulsiVivah'])->name('tulsi_vivah.reset');
            Route::post('/republic-day/save', [AdminFestivalController::class, 'saveRepublicDay'])->name('republic_day.save');
            Route::post('/republic-day/apply', [AdminFestivalController::class, 'applyRepublicDay'])->name('republic_day.apply');
            Route::post('/republic-day/reset', [AdminFestivalController::class, 'resetRepublicDay'])->name('republic_day.reset');
            Route::post('/independence-day/save', [AdminFestivalController::class, 'saveIndependenceDay'])->name('independence_day.save');
            Route::post('/independence-day/apply', [AdminFestivalController::class, 'applyIndependenceDay'])->name('independence_day.apply');
            Route::post('/independence-day/reset', [AdminFestivalController::class, 'resetIndependenceDay'])->name('independence_day.reset');
            Route::post('/new-year/save', [AdminFestivalController::class, 'saveNewYear'])->name('new_year.save');
            Route::post('/new-year/apply', [AdminFestivalController::class, 'applyNewYear'])->name('new_year.apply');
            Route::post('/new-year/reset', [AdminFestivalController::class, 'resetNewYear'])->name('new_year.reset');
        });

        // Website CMS Management
        Route::prefix('cms')->name('cms.')->group(function () {
            // Page-wise & Section-wise CMS (Pages & Content Management)
            Route::get('pages', [AdminCmsPageController::class, 'index'])->name('pages.index');
            Route::get('pages/legacy-tabs', [AdminCmsPageContentController::class, 'edit'])->name('pages.legacy');
            Route::put('pages/legacy-tabs', [AdminCmsPageContentController::class, 'update'])->name('pages.legacy.update');
            Route::get('pages/{cmsPage:slug}', [AdminCmsPageController::class, 'show'])->name('pages.show');
            Route::put('pages/{cmsPage:slug}', [AdminCmsPageController::class, 'updatePage'])->name('pages.update');
            Route::post('pages/{cmsPage:slug}/sections/reorder', [AdminCmsPageController::class, 'reorderSections'])->name('pages.sections.reorder');
            Route::get('pages/{cmsPage:slug}/sections/{section}/edit', [AdminCmsPageController::class, 'editSection'])->name('pages.sections.edit');
            Route::put('pages/{cmsPage:slug}/sections/{section}', [AdminCmsPageController::class, 'updateSection'])->name('pages.sections.update');
            Route::patch('pages/{cmsPage:slug}/sections/{section}/toggle', [AdminCmsPageController::class, 'toggleSection'])->name('pages.sections.toggle');
            Route::post('pages/{cmsPage:slug}/sections/{section}/preview', [AdminCmsPageController::class, 'previewSection'])->name('pages.sections.preview');

            // Media Library Management
            Route::get('media', [AdminCmsMediaController::class, 'index'])->name('media.index');
            Route::post('media', [AdminCmsMediaController::class, 'store'])->name('media.store');
            Route::patch('media/{mediaAsset}', [AdminCmsMediaController::class, 'update'])->name('media.update');
            Route::delete('media/{mediaAsset}', [AdminCmsMediaController::class, 'destroy'])->name('media.destroy');
            Route::post('media/sync', [AdminCmsMediaController::class, 'sync'])->name('media.sync');

            Route::get('home-sections', [AdminCmsHomeSectionController::class, 'index'])->name('home-sections.index');
            Route::get('home-sections/{homeSection}/edit', [AdminCmsHomeSectionController::class, 'edit'])->name('home-sections.edit');
            Route::put('home-sections/{homeSection}', [AdminCmsHomeSectionController::class, 'update'])->name('home-sections.update');
            Route::patch('home-sections/{homeSection}/toggle', [AdminCmsHomeSectionController::class, 'toggle'])->name('home-sections.toggle');
            Route::post('home-sections/reorder', [AdminCmsHomeSectionController::class, 'reorder'])->name('home-sections.reorder');

            Route::resource('testimonials', AdminCmsTestimonialController::class)->except(['show']);
            Route::patch('testimonials/{testimonial}/toggle', [AdminCmsTestimonialController::class, 'toggle'])->name('testimonials.toggle');
            Route::patch('testimonials/{testimonial}/toggle-visibility', [AdminCmsTestimonialController::class, 'toggleVisibility'])->name('testimonials.toggle-visibility');
            Route::patch('testimonials/{testimonial}/toggle-featured', [AdminCmsTestimonialController::class, 'toggleFeatured'])->name('testimonials.toggle-featured');
            Route::post('testimonials/reorder', [AdminCmsTestimonialController::class, 'reorder'])->name('testimonials.reorder');

            Route::get('settings', [AdminCmsSiteSettingController::class, 'edit'])->name('settings.edit');
            Route::put('settings', [AdminCmsSiteSettingController::class, 'update'])->name('settings.update');
        });

        // Admin CMS JSON APIs (Media Picker & Uploads)
        Route::prefix('api/cms')->name('api.cms.')->group(function () {
            Route::get('media', [AdminCmsMediaController::class, 'apiIndex'])->name('media.index');
            Route::post('media', [AdminCmsMediaController::class, 'store'])->name('media.store');
            Route::patch('media/{mediaAsset}', [AdminCmsMediaController::class, 'update'])->name('media.update');
            Route::delete('media/{mediaAsset}', [AdminCmsMediaController::class, 'destroy'])->name('media.destroy');
        });
    });
});

// Category & Product Detail Routes (1:1 URL parity with jisadecor.com)
Route::get('/{categorySlug}', [CategoryController::class, 'show'])
    ->where('categorySlug', '[a-z0-9\-]+')
    ->name('categories.show');

Route::get('/{categorySlug}/{productSlug}', [ProductController::class, 'show'])
    ->where(['categorySlug' => '[a-z0-9\-]+', 'productSlug' => '[a-z0-9\-]+'])
    ->name('products.show');
