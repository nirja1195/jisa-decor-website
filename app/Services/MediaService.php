<?php

namespace App\Services;

use App\Models\MediaAsset;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MediaService
{
    public static function storeUploadedFile(
        UploadedFile $file,
        string $folder = 'cms',
        ?string $altText = null,
        ?string $title = null
    ): MediaAsset {
        $cleanFolder = trim(preg_replace('/[^a-zA-Z0-9_\-\/]/', '', $folder), '/') ?: 'cms';
        $relativeDir = 'assets/uploads/' . $cleanFolder;
        $destDir = public_path($relativeDir);
        if (!is_dir($destDir)) {
            mkdir($destDir, 0775, true);
        }

        $origName = $file->getClientOriginalName();
        $baseName = pathinfo($origName, PATHINFO_FILENAME);
        $ext = strtolower($file->getClientOriginalExtension() ?: 'png');
        $mime = $file->getMimeType() ?: $file->getClientMimeType();
        $size = (int) $file->getSize();

        $filename = (Str::slug($baseName) ?: 'media') . '-' . time() . '-' . Str::random(5) . '.' . $ext;
        $file->move($destDir, $filename);

        $relativePath = $relativeDir . '/' . $filename;
        $fullPath = public_path($relativePath);

        $mediaType = str_starts_with((string) $mime, 'video/') || in_array($ext, ['mp4', 'webm', 'ogg'], true)
            ? 'video'
            : 'image';

        [$width, $height] = self::readDimensions($fullPath, $mediaType);

        return MediaAsset::create([
            'filename' => $filename,
            'original_name' => $origName,
            'path' => $relativePath,
            'mime_type' => $mime,
            'media_type' => $mediaType,
            'size_bytes' => $size ?: (file_exists($fullPath) ? filesize($fullPath) : 0),
            'width' => $width,
            'height' => $height,
            'alt_text' => $altText ?: Str::headline($baseName),
            'title' => $title ?: Str::headline($baseName),
            'folder' => $cleanFolder,
        ]);
    }

    public static function replaceAssetFile(MediaAsset $asset, UploadedFile $file): MediaAsset
    {
        $oldPath = public_path($asset->path);
        $newAsset = self::storeUploadedFile($file, $asset->folder ?: 'cms', $asset->alt_text, $asset->title);

        if (file_exists($oldPath) && str_starts_with($asset->path, 'assets/uploads/')) {
            @unlink($oldPath);
        }

        $newPath = $newAsset->path;
        $newFilename = $newAsset->filename;
        $newOrig = $newAsset->original_name;
        $newMime = $newAsset->mime_type;
        $newType = $newAsset->media_type;
        $newSize = $newAsset->size_bytes;
        $newWidth = $newAsset->width;
        $newHeight = $newAsset->height;
        $newAsset->delete();

        $asset->update([
            'filename' => $newFilename,
            'original_name' => $newOrig,
            'path' => $newPath,
            'mime_type' => $newMime,
            'media_type' => $newType,
            'size_bytes' => $newSize,
            'width' => $newWidth,
            'height' => $newHeight,
        ]);

        return $asset->fresh();
    }

    public static function registerExistingPath(string $relativePath, ?string $altText = null, string $folder = 'library'): ?MediaAsset
    {
        $relativePath = ltrim(str_replace('\\', '/', $relativePath), '/');
        $fullPath = public_path($relativePath);
        if (!file_exists($fullPath) || !is_file($fullPath)) {
            return null;
        }

        $existing = MediaAsset::where('path', $relativePath)->first();
        if ($existing) {
            return $existing;
        }

        $ext = strtolower(pathinfo($relativePath, PATHINFO_EXTENSION));
        $mediaType = in_array($ext, ['mp4', 'webm', 'ogg'], true) ? 'video' : 'image';
        [$width, $height] = self::readDimensions($fullPath, $mediaType);
        $filename = basename($relativePath);
        $baseName = pathinfo($filename, PATHINFO_FILENAME);

        return MediaAsset::create([
            'filename' => $filename,
            'original_name' => $filename,
            'path' => $relativePath,
            'mime_type' => self::guessMime($ext),
            'media_type' => $mediaType,
            'size_bytes' => filesize($fullPath) ?: 0,
            'width' => $width,
            'height' => $height,
            'alt_text' => $altText ?: Str::headline($baseName),
            'title' => Str::headline($baseName),
            'folder' => $folder,
        ]);
    }

    public static function syncPublicMediaLibrary(): int
    {
        $roots = [
            'banners' => public_path('assets/images/banners'),
            'categories' => public_path('assets/images/categories'),
            'home' => public_path('assets/images/home'),
            'logo' => public_path('assets/images/logo'),
            'catalogues' => public_path('assets/images/catalogues'),
            'uploads' => public_path('assets/uploads'),
        ];

        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'svg', 'ico', 'mp4', 'webm', 'ogg'];
        $count = 0;

        foreach ($roots as $folder => $dir) {
            if (!is_dir($dir)) {
                continue;
            }
            foreach (File::allFiles($dir) as $file) {
                $ext = strtolower($file->getExtension());
                if (!in_array($ext, $allowed, true)) {
                    continue;
                }
                $rel = str_replace('\\', '/', ltrim(str_replace(public_path(), '', $file->getPathname()), '\\/'));
                if (self::registerExistingPath($rel, null, $folder)) {
                    $count++;
                }
            }
        }

        return $count;
    }

    private static function readDimensions(string $fullPath, string $mediaType): array
    {
        if ($mediaType !== 'image' || !file_exists($fullPath)) {
            return [null, null];
        }
        $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
        if (in_array($ext, ['svg', 'ico'], true)) {
            return [null, null];
        }
        $info = @getimagesize($fullPath);
        return $info ? [(int) $info[0], (int) $info[1]] : [null, null];
    }

    private static function guessMime(string $ext): string
    {
        return match ($ext) {
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp',
            'svg' => 'image/svg+xml',
            'ico' => 'image/x-icon',
            'mp4' => 'video/mp4',
            'webm' => 'video/webm',
            'ogg' => 'video/ogg',
            default => 'application/octet-stream',
        };
    }
}
