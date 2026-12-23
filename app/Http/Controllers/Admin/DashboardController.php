<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Catalogue;
use App\Models\CatalogueDownload;
use App\Models\Category;
use App\Models\Dealer;
use App\Models\Enquiry;
use App\Models\Product;
use App\Models\Subscriber;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'products' => Product::count(),
            'categories' => Category::count(),
            'banners' => Banner::count(),
            'dealers' => Dealer::count(),
            'enquiries' => Enquiry::count(),
            'new_enquiries' => Enquiry::where('status', 'new')->count(),
            'unread_enquiries' => Enquiry::where('is_read', false)->count(),
            'pending_reminders' => Enquiry::needsFollowUp()->count(),
            'subscribers' => Subscriber::count(),
            'catalogues' => Catalogue::count(),
            'catalogue_downloads' => CatalogueDownload::count(),
        ];

        $recentEnquiries = Enquiry::latest()->limit(8)->get();
        $pendingReminderEnquiries = Enquiry::needsFollowUp()->latest()->limit(6)->get();

        return view('admin.dashboard', compact('stats', 'recentEnquiries', 'pendingReminderEnquiries'));
    }
}
