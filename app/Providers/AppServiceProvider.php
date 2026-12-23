<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Enquiry;
use App\Services\CmsService;
use App\Services\FestivalService;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('*', function ($view) {
            try {
                $navCategories = Schema::hasTable('categories')
                    ? Category::where('is_active', true)->orderBy('sort_order')->get()
                    : collect();
            } catch (\Throwable $e) {
                $navCategories = collect();
            }

            $view->with('navCategories', $navCategories);
            $view->with('cms', CmsService::settings());
            $view->with('cmsPages', CmsService::pages());
            $view->with('cmsGlobal', CmsService::pageSections('global'));
            try {
                $view->with('activeFestival', FestivalService::resolveActivePayload());
            } catch (\Throwable $e) {
                $view->with('activeFestival', ['enabled' => false, 'preset_key' => 'none', 'config_version' => 1]);
            }
        });

        View::composer('admin.layouts.app', function ($view) {
            $reminderStats = [
                'pending_count' => 0,
                'unread_count' => 0,
                'not_connected_count' => 0,
                'not_replied_count' => 0,
            ];

            try {
                if (Schema::hasTable('enquiries') && Schema::hasColumn('enquiries', 'is_read')) {
                    $reminderStats = [
                        'pending_count' => Enquiry::needsFollowUp()->count(),
                        'unread_count' => Enquiry::where('is_read', false)->count(),
                        'not_connected_count' => Enquiry::where('status', '!=', 'resolved')->where('is_connected', false)->count(),
                        'not_replied_count' => Enquiry::where('status', '!=', 'resolved')->where('is_replied', false)->count(),
                    ];
                }
            } catch (\Throwable $e) {
                // Keep zero fallback when migrations have not run yet
            }

            $view->with('adminEnquiryReminderStats', $reminderStats);
        });
    }
}
