<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Services\CmsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BannerController extends Controller
{
    public function index(): View
    {
        $banners = Banner::orderBy('sort_order')->get();
        return view('admin.banners.index', compact('banners'));
    }

    public function create(): View
    {
        return view('admin.banners.form', ['banner' => new Banner()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateBanner($request, true);
        $this->handleUploads($request, $data);

        Banner::create($data);
        CmsService::clearCache();
        return redirect()->route('admin.banners.index')->with('success', 'Banner created successfully.');
    }

    public function edit(Banner $banner): View
    {
        return view('admin.banners.form', compact('banner'));
    }

    public function update(Request $request, Banner $banner): RedirectResponse
    {
        $data = $this->validateBanner($request, false);
        $this->handleUploads($request, $data, $banner);

        $banner->update($data);
        CmsService::clearCache();
        return redirect()->route('admin.banners.index')->with('success', 'Banner updated successfully.');
    }

    public function destroy(Banner $banner): RedirectResponse
    {
        $banner->delete();
        CmsService::clearCache();
        return redirect()->route('admin.banners.index')->with('success', 'Banner deleted.');
    }

    private function validateBanner(Request $request, bool $requireImage): array
    {
        $validated = $request->validate([
            'subtitle' => ['nullable', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'button_text' => ['required', 'string', 'max:100'],
            'button_url' => ['required', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer'],
            'image_path' => ['nullable', 'string', 'max:500'],
            'image' => [$requireImage ? 'required_without:image_path' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:20480'],
            'thumb' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'video' => ['nullable', 'file', 'mimes:mp4,webm,ogg', 'max:51200'],
        ], [
            'image.required_without' => 'Please upload a Banner Image or select one from the Media Library.',
            'image.max' => 'Banner Image size must not exceed 20 MB.',
            'image.uploaded' => 'The image failed to upload. Please make sure the file is a valid JPG/PNG/WEBP image under 20 MB.',
        ]);

        return [
            'subtitle' => $validated['subtitle'] ?? '',
            'title' => $validated['title'],
            'button_text' => $validated['button_text'],
            'button_url' => $validated['button_url'],
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active'),
        ];
    }

    private function handleUploads(Request $request, array &$data, ?Banner $existing = null): void
    {
        $bannerDir = public_path('assets/images/banners');
        if (!is_dir($bannerDir)) {
            mkdir($bannerDir, 0775, true);
        }

        if ($request->hasFile('image')) {
            $f = $request->file('image');
            $name = 'banner-' . Str::slug($data['title']) . '-' . time() . '.' . $f->getClientOriginalExtension();
            $f->move($bannerDir, $name);
            $data['image_path'] = 'assets/images/banners/' . $name;
        } elseif ($request->filled('image_path')) {
            $data['image_path'] = trim((string) $request->input('image_path'));
        } elseif ($existing) {
            $data['image_path'] = $existing->image_path;
        }

        if ($request->hasFile('thumb')) {
            $f = $request->file('thumb');
            $name = 'thumb-' . Str::slug($data['title']) . '-' . time() . '.' . $f->getClientOriginalExtension();
            $f->move($bannerDir, $name);
            $data['thumb_path'] = 'assets/images/banners/' . $name;
        } elseif ($existing) {
            $data['thumb_path'] = $existing->thumb_path ?? ($data['image_path'] ?? null);
        } else {
            $data['thumb_path'] = $data['image_path'] ?? null;
        }

        if ($request->boolean('remove_video') && !$request->hasFile('video')) {
            $data['video_path'] = null;
        } elseif ($request->hasFile('video')) {
            $videoDir = public_path('assets/uploads/banners');
            if (!is_dir($videoDir)) {
                mkdir($videoDir, 0775, true);
            }
            $f = $request->file('video');
            $name = 'banner-video-' . Str::slug($data['title']) . '-' . time() . '.' . $f->getClientOriginalExtension();
            $f->move($videoDir, $name);
            $data['video_path'] = 'assets/uploads/banners/' . $name;
        } elseif ($existing) {
            $data['video_path'] = $existing->video_path;
        }
    }
}
