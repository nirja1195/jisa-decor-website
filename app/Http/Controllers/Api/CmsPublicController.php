<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CmsPage;
use App\Services\CmsService;
use Illuminate\Http\JsonResponse;

class CmsPublicController extends Controller
{
    public function index(): JsonResponse
    {
        $pages = CmsPage::where('is_active', true)
            ->with(['activeSections'])
            ->orderBy('sort_order')
            ->get();

        return response()->json([
            'success' => true,
            'pages' => $pages,
        ]);
    }

    public function show(string $slug): JsonResponse
    {
        $page = CmsPage::where('slug', $slug)
            ->where('is_active', true)
            ->with(['activeSections'])
            ->first();

        if (!$page) {
            return response()->json([
                'success' => false,
                'message' => 'Page not found or unpublished.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'page' => $page,
            'settings' => $slug === 'global' ? CmsService::settings() : null,
        ]);
    }
}
