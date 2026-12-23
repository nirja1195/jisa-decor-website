<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\FestivalService;
use Illuminate\Http\JsonResponse;

class FestivalPublicController extends Controller
{
    public function active(): JsonResponse
    {
        return response()
            ->json(FestivalService::resolveActivePayload())
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }
}
