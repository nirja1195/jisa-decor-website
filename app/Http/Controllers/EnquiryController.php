<?php

namespace App\Http\Controllers;

use App\Models\Catalogue;
use App\Models\CatalogueDownload;
use App\Models\Category;
use App\Models\Enquiry;
use App\Models\Product;
use App\Models\Subscriber;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class EnquiryController extends Controller
{
    public function index(): View
    {
        $seriesOrder = [
            'isi-full-leminate',
            'isi-dico-palish',
            'mdf-dico-palish',
            'crown',
            'prestige',
            'classic',
            'dressing-table',
            'center-table',
            'single-bed-2-door-side-table',
            'office-table',
            'temple',
            'sofa',
        ];

        $labelMap = [
            'isi-full-leminate' => 'ISI Full Laminate',
            'crown' => 'Crown Series',
            'prestige' => 'Prestige Series',
            'classic' => 'Classic Series',
            'temple' => 'Temple Series',
            'sofa' => 'Sofa Series',
        ];

        $seriesCategories = Category::where('is_active', true)
            ->get()
            ->sortBy(function ($cat) use ($seriesOrder) {
                $idx = array_search($cat->slug, $seriesOrder, true);
                return $idx === false ? 999 + $cat->sort_order : $idx;
            })
            ->values()
            ->map(function ($cat) use ($labelMap) {
                $cat->display_label = $labelMap[$cat->slug] ?? $cat->name;
                return $cat;
            });

        $seriesProducts = Product::with('category')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'category_id', 'name', 'slug']);

        return view('enquiry.index', compact('seriesCategories', 'seriesProducts'));
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $source = $request->input('source', 'popup');
        $isPage = $source === 'page';
        $isProductModal = $source === 'product';

        $indianMobileRule = function (string $attribute, mixed $value, \Closure $fail) {
            $normalized = preg_replace('/[\s\-()]/', '', (string) $value);
            if (!preg_match('/^(?:\+?91|0)?[6-9]\d{9}$/', $normalized)) {
                $fail('Please enter a valid 10-digit Indian mobile number.');
            }
        };

        if ($isPage) {
            $rules = [
                'fullname' => ['required', 'string', 'max:255'],
                'phonenumber' => ['required', 'string', 'regex:/^[0-9+\-\s()]{7,20}$/'],
                'emailadd' => ['nullable', 'email', 'max:255'],
                'city' => ['nullable', 'string', 'max:255'],
                'product' => ['required', 'string', 'max:255'],
                'requirement' => ['required', 'string', 'max:2000'],
                'source' => ['required', 'string', 'in:page'],
            ];
        } elseif ($isProductModal) {
            $rules = [
                'fullname' => ['required', 'string', 'max:255'],
                'firmname' => ['nullable', 'string', 'max:255'],
                'emailadd' => ['required', 'email', 'max:255'],
                'phonenumber' => ['required', 'string', 'max:30', $indianMobileRule],
                'city' => ['required', 'string', 'max:255'],
                'product' => ['nullable', 'string', 'max:255'],
                'product_id' => ['nullable', 'integer', 'exists:products,id'],
                'product_name' => ['nullable', 'string', 'max:255'],
                'requirement' => ['required', 'string', 'max:2000'],
                'source' => ['required', 'string', 'in:product'],
            ];
        } else {
            $rules = [
                'fullname' => ['required', 'string', 'max:255'],
                'firmname' => ['required', 'string', 'max:255'],
                'emailadd' => ['required', 'email', 'max:255'],
                'phonenumber' => ['required', 'string', 'max:50'],
                'city' => ['required', 'string', 'max:255'],
                'product' => ['nullable', 'string', 'max:255'],
                'product_id' => ['nullable', 'integer', 'exists:products,id'],
                'product_name' => ['nullable', 'string', 'max:255'],
                'requirement' => ['required', 'string', 'max:2000'],
                'source' => ['nullable', 'string', 'in:popup,product,page'],
            ];
        }

        $messages = [
            'fullname.required' => 'Full Name is required.',
            'emailadd.required' => 'Email Address is required.',
            'emailadd.email' => 'Please enter a valid email address.',
            'phonenumber.required' => 'Phone Number is required.',
            'phonenumber.regex' => 'Please enter a valid mobile number.',
            'city.required' => 'City is required.',
            'product.required' => 'Please select a series or product.',
            'requirement.required' => 'Your Requirements are required.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors(),
                    'message' => 'One or more fields have an error. Please check and try again.',
                ], 422);
            }
            return back()->withErrors($validator)->withInput();
        }

        $data = $validator->validated();

        $productId = $data['product_id'] ?? null;
        $productName = $data['product_name'] ?? null;
        $productCategory = $data['product'] ?? null;

        if ($isPage && $productCategory && str_starts_with($productCategory, 'product:')) {
            $selectedId = (int) substr($productCategory, 8);
            $matchedProduct = Product::with('category')->find($selectedId);
            if ($matchedProduct) {
                $productId = $matchedProduct->id;
                $productName = $matchedProduct->name;
                $productCategory = $matchedProduct->category?->name ?? $productCategory;
            }
        }

        Enquiry::create([
            'source' => $data['source'] ?? 'popup',
            'product_id' => $productId,
            'product_name' => $productName,
            'full_name' => $data['fullname'],
            'firm_name' => $data['firmname'] ?? null,
            'email' => $data['emailadd'] ?? null,
            'phone' => $data['phonenumber'],
            'city' => $data['city'] ?? null,
            'product_category' => $productCategory,
            'message' => $data['requirement'],
            'status' => $isProductModal ? 'pending' : 'new',
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Thank you for your enquiry. We will get back to you soon.',
            ]);
        }

        return back()->with('enquiry_success', 'Thank you for your enquiry. We will get back to you soon.');
    }

    public function subscribe(Request $request): RedirectResponse|JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'ne' => ['required', 'email', 'max:255'],
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please enter a valid email address.',
                ], 422);
            }
            return back()->with('newsletter_error', 'Please enter a valid email address.');
        }

        $email = strtolower(trim($request->input('ne')));
        $existing = Subscriber::where('email', $email)->first();

        if ($existing) {
            if (!$existing->is_active) {
                $existing->update(['is_active' => true]);
            }
            $msg = 'You are subscribed to our newsletter.';
        } else {
            Subscriber::create([
                'email' => $email,
                'is_active' => true,
            ]);
            $msg = 'Thank you for subscribing to our newsletter!';
        }

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => $msg]);
        }

        return back()->with('newsletter_success', $msg);
    }

    public function catalogueIndex(): View
    {
        $catalogues = Catalogue::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(function ($cat) {
                $lower = strtolower($cat->title);
                [$displayTitle, $iconKey] = match (true) {
                    str_contains($lower, 'leminate') || str_contains($lower, 'laminate') => ['ISI Full Laminate Catalogue', 'layers'],
                    str_contains($lower, 'isi dico') => ['ISI Dico Palish Catalogue', 'sparkles'],
                    str_contains($lower, 'mdf dico') => ['MDF Dico Palish Catalogue', 'box'],
                    str_contains($lower, 'crown') => ['Crown Catalogue', 'crown'],
                    str_contains($lower, 'prestige') => ['Prestige Catalogue', 'award'],
                    str_contains($lower, 'classic') => ['Classic Catalogue', 'sofa'],
                    str_contains($lower, 'dressing') => ['Dressing Table Catalogue', 'mirror'],
                    str_contains($lower, 'center') => ['Center Table Catalogue', 'table'],
                    str_contains($lower, 'bed') || str_contains($lower, 'wardrobe') || str_contains($lower, 'shoe') => ['Beds, Shoe Racks & Wardrobes', 'bed'],
                    str_contains($lower, 'office') => ['Office Table Catalogue', 'office'],
                    str_contains($lower, 'temple') => ['Temple Catalogue', 'temple'],
                    str_contains($lower, 'sofa') => ['Sofa Catalogue', 'sofa'],
                    default => [$cat->title, 'layers'],
                };

                $cat->display_title = $displayTitle;
                $cat->icon_key = $iconKey;

                return $cat;
            });

        return view('catalogue.index', compact('catalogues'));
    }

    public function catalogueDownload(Request $request, Catalogue $catalogue): BinaryFileResponse|RedirectResponse|JsonResponse
    {
        $filePath = $catalogue->pdf_path ? public_path($catalogue->pdf_path) : '';

        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'name' => ['required', 'string', 'min:2', 'max:255'],
                'phone' => [
                    'required',
                    'string',
                    'max:30',
                    function (string $attribute, mixed $value, \Closure $fail): void {
                        $raw = trim((string) $value);
                        if (preg_match('/[a-zA-Z]/', $raw)) {
                            $fail('Phone number must not contain letters.');
                            return;
                        }
                        $cleaned = preg_replace('/[\s\-\(\)]+/', '', $raw);
                        if (str_starts_with($cleaned, '+91')) {
                            $cleaned = substr($cleaned, 3);
                        }
                        if (!preg_match('/^[6-9]\d{9}$/', $cleaned)) {
                            $fail('Please enter a valid 10-digit Indian mobile number (with optional +91 prefix).');
                        }
                    },
                ],
                'city' => ['required', 'string', 'min:2', 'max:255'],
            ], [
                'name.required' => 'Please enter your full name.',
                'phone.required' => 'Please enter your mobile number.',
                'city.required' => 'Please enter your city.',
            ]);

            if ($validator->fails()) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => $validator->errors()->first(),
                        'errors' => $validator->errors(),
                    ], 422);
                }

                return back()->withErrors($validator)->withInput();
            }

            if (!$catalogue->pdf_path || !file_exists($filePath)) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Requested catalogue PDF file could not be found on the server.',
                    ], 404);
                }

                return back()->with('error', 'Catalogue PDF file not found.');
            }

            $normalizedPhone = preg_replace('/[\s\-\(\)]+/', '', trim((string) $request->input('phone')));
            if (str_starts_with($normalizedPhone, '+91')) {
                $normalizedPhone = substr($normalizedPhone, 3);
            }

            $recentDuplicate = CatalogueDownload::where('catalogue_id', $catalogue->id)
                ->where('phone', $normalizedPhone)
                ->where('downloaded_at', '>=', now()->subSeconds(5))
                ->exists();

            if (!$recentDuplicate) {
                CatalogueDownload::create([
                    'catalogue_id' => $catalogue->id,
                    'name' => trim((string) $request->input('name')),
                    'phone' => $normalizedPhone,
                    'city' => trim((string) $request->input('city')),
                    'ip_address' => $request->ip(),
                    'downloaded_at' => now(),
                ]);

                $catalogue->increment('download_count');
            }

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Thank you! Your catalogue PDF download has started.',
                    'download_url' => route('catalogue.download', [$catalogue, 'direct' => 1]),
                    'filename' => basename($filePath),
                ]);
            }

            return response()->download($filePath, basename($filePath));
        }

        if (!$catalogue->pdf_path || !file_exists($filePath)) {
            return back()->with('error', 'Catalogue PDF file not found.');
        }

        if (!$request->boolean('direct')) {
            CatalogueDownload::create([
                'catalogue_id' => $catalogue->id,
                'name' => $request->input('name'),
                'phone' => $request->input('phone'),
                'city' => $request->input('city'),
                'ip_address' => $request->ip(),
                'downloaded_at' => now(),
            ]);

            $catalogue->increment('download_count');
        }

        return response()->download($filePath, basename($filePath));
    }
}
