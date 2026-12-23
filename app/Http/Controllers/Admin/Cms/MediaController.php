<?php

namespace App\Http\Controllers\Admin\Cms;

use App\Http\Controllers\Controller;
use App\Models\MediaAsset;
use App\Services\MediaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MediaController extends Controller
{
    public function index(Request $request): View
    {
        $query = MediaAsset::latest();

        if ($request->filled('search')) {
            $s = '%' . trim((string) $request->input('search')) . '%';
            $query->where(function ($q) use ($s) {
                $q->where('filename', 'like', $s)
                    ->orWhere('original_name', 'like', $s)
                    ->orWhere('title', 'like', $s)
                    ->orWhere('alt_text', 'like', $s);
            });
        }

        if ($request->filled('type') && in_array($request->input('type'), ['image', 'video'], true)) {
            $query->where('media_type', $request->input('type'));
        }

        if ($request->filled('folder')) {
            $query->where('folder', $request->input('folder'));
        }

        $assets = $query->paginate(24)->withQueryString();
        $folders = MediaAsset::query()->distinct()->orderBy('folder')->pluck('folder');

        return view('admin.cms.media.index', compact('assets', 'folders'));
    }

    public function apiIndex(Request $request): JsonResponse
    {
        $query = MediaAsset::latest();

        if ($request->filled('search')) {
            $s = '%' . trim((string) $request->input('search')) . '%';
            $query->where(function ($q) use ($s) {
                $q->where('filename', 'like', $s)
                    ->orWhere('original_name', 'like', $s)
                    ->orWhere('title', 'like', $s)
                    ->orWhere('alt_text', 'like', $s);
            });
        }

        if ($request->filled('type') && in_array($request->input('type'), ['image', 'video'], true)) {
            $query->where('media_type', $request->input('type'));
        }

        $assets = $query->limit(60)->get()->map(fn (MediaAsset $a) => $this->serializeAsset($a));

        return response()->json([
            'success' => true,
            'assets' => $assets,
        ]);
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $request->validate([
            'files' => ['required', 'array', 'min:1'],
            'files.*' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,svg,ico,mp4,webm,ogg', 'max:25600'],
            'folder' => ['nullable', 'string', 'max:80'],
            'alt_text' => ['nullable', 'string', 'max:255'],
        ]);

        $folder = trim((string) $request->input('folder', 'library')) ?: 'library';
        $alt = $request->input('alt_text');
        $created = [];

        foreach ($request->file('files', []) as $file) {
            if ($file && $file->isValid()) {
                $created[] = MediaService::storeUploadedFile($file, $folder, $alt);
            }
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => count($created) . ' media file(s) uploaded.',
                'assets' => collect($created)->map(fn (MediaAsset $a) => $this->serializeAsset($a)),
            ], 201);
        }

        return back()->with('success', count($created) . ' media file(s) uploaded to Media Library.');
    }

    public function update(Request $request, MediaAsset $mediaAsset): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'alt_text' => ['nullable', 'string', 'max:255'],
            'replacement_file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg,ico,mp4,webm,ogg', 'max:25600'],
        ]);

        if ($request->hasFile('replacement_file')) {
            $mediaAsset = MediaService::replaceAssetFile($mediaAsset, $request->file('replacement_file'));
        }

        $mediaAsset->update([
            'title' => $validated['title'] ?? $mediaAsset->title,
            'alt_text' => $validated['alt_text'] ?? $mediaAsset->alt_text,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'asset' => $this->serializeAsset($mediaAsset->fresh()),
            ]);
        }

        return back()->with('success', 'Media asset updated.');
    }

    public function destroy(Request $request, MediaAsset $mediaAsset): RedirectResponse|JsonResponse
    {
        $fullPath = public_path($mediaAsset->path);
        if (file_exists($fullPath) && str_starts_with($mediaAsset->path, 'assets/uploads/')) {
            @unlink($fullPath);
        }

        $mediaAsset->delete();

        if ($request->expectsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Media asset deleted.');
    }

    public function sync(): RedirectResponse
    {
        $added = MediaService::syncPublicMediaLibrary();

        return back()->with('success', "Media Library synced ({$added} new asset(s) indexed).");
    }

    private function serializeAsset(MediaAsset $a): array
    {
        return [
            'id' => $a->id,
            'filename' => $a->filename,
            'original_name' => $a->original_name,
            'path' => $a->path,
            'url' => asset($a->path),
            'media_type' => $a->media_type,
            'mime_type' => $a->mime_type,
            'width' => $a->width,
            'height' => $a->height,
            'human_size' => $a->human_size,
            'alt_text' => $a->alt_text,
            'title' => $a->title,
            'folder' => $a->folder,
        ];
    }
}
