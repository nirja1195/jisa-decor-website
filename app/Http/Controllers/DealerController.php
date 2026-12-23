<?php

namespace App\Http\Controllers;

use App\Models\Dealer;
use Illuminate\View\View;

class DealerController extends Controller
{
    public function index(): View
    {
        $allDealers = Dealer::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get(['id', 'state_tab', 'state', 'city', 'city_slug', 'name', 'phone', 'sort_order']);

        $statesMeta = [
            [
                'key' => 'Madhya Pradesh',
                'label' => 'Madhya Pradesh',
            ],
            [
                'key' => 'Maharastra & Rajasthan',
                'label' => 'Maharashtra & Rajasthan',
            ],
            [
                'key' => 'Gujarat',
                'label' => 'Gujarat',
            ],
        ];

        $dealersPayload = $allDealers->map(fn ($d) => [
            'id' => $d->id,
            'state_tab' => $d->state_tab,
            'state' => $d->state,
            'city' => $d->city,
            'city_slug' => $d->city_slug,
            'name' => $d->name,
            'phone' => $d->phone,
        ])->values();

        $defaultStateKey = 'Gujarat';

        $initialDealers = $allDealers
            ->where('state_tab', $defaultStateKey)
            ->values();

        $initialCities = $initialDealers
            ->map(fn ($d) => ['city' => $d->city, 'city_slug' => $d->city_slug])
            ->unique('city_slug')
            ->sortBy('city')
            ->values();

        return view('dealers.index', [
            'statesMeta' => $statesMeta,
            'defaultStateKey' => $defaultStateKey,
            'dealersPayload' => $dealersPayload,
            'initialDealers' => $initialDealers,
            'initialCities' => $initialCities,
        ]);
    }
}
