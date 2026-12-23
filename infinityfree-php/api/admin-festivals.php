<?php
/**
 * Admin Festival Animation Manager API (/admin/api/festivals/*)
 */

declare(strict_types=1);

$admin = require_admin();
$festApiPath = $festApiPath ?? '/';

if ($festApiPath === '/' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $setting = festival_get_settings();
    json_response([
        'success'         => true,
        'settings'        => $setting,
        'global_controls' => festival_get_global_controls($setting),
        'catalog'         => festival_get_manager_catalog($setting),
        'active'          => festival_resolve_active_payload(),
    ]);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['success' => false, 'message' => 'Method not allowed.'], 405);
}

require_csrf();
$body = json_body();

if ($festApiPath === '/save') {
    $catalogDefs = festival_catalog_definitions();
    $validPresets = array_merge(['none'], array_keys($catalogDefs));

    $presetKey = trim((string) ($body['preset_key'] ?? ''));
    if ($presetKey === '' || !in_array($presetKey, $validPresets, true)) {
        json_response(['success' => false, 'message' => 'Please select a valid festival.', 'errors' => ['preset_key' => ['Please select a festival.']]], 422);
    }

    $enabled = !empty($body['enabled']);
    $startDate = trim((string) ($body['start_date'] ?? ''));
    $endDate = trim((string) ($body['end_date'] ?? ''));

    if ($presetKey !== 'none') {
        $validYmd = static fn (string $v): bool => (bool) preg_match('/^\d{4}-\d{2}-\d{2}$/', $v) && strtotime($v) !== false;
        if ($startDate === '' || !$validYmd($startDate)) {
            json_response(['success' => false, 'message' => 'Please select a Start Date.', 'errors' => ['start_date' => ['Please select a Start Date.']]], 422);
        }
        if ($endDate === '' || !$validYmd($endDate)) {
            json_response(['success' => false, 'message' => 'Please select an End Date.', 'errors' => ['end_date' => ['Please select an End Date.']]], 422);
        }
        if ($endDate < $startDate) {
            json_response(['success' => false, 'message' => 'End date cannot be earlier than start date.', 'errors' => ['end_date' => ['End date cannot be earlier than start date.']]], 422);
        }
    }

    $rawElements = is_array($body['elements'] ?? null) ? $body['elements'] : [];
    $elements = [];
    foreach ($rawElements as $k => $v) {
        $elements[(string) $k] = (bool) $v;
    }

    $extra = is_array($body['extra'] ?? null) ? $body['extra'] : [];
    $badge = is_array($body['badge'] ?? null) ? $body['badge'] : [];
    $globalControls = is_array($body['global_controls'] ?? null) ? $body['global_controls'] : [];

    try {
        $res = festival_save_manager_config(
            $presetKey,
            $enabled,
            $startDate,
            $endDate,
            $elements,
            (int) ($admin['id'] ?? 1),
            $extra,
            $badge,
            $globalControls
        );
    } catch (Throwable $ex) {
        json_response(['success' => false, 'message' => $ex->getMessage()], 422);
    }

    $festName = $res['catalog'][$presetKey]['name'] ?? 'Festival';
    $message = $presetKey === 'none'
        ? 'All festival animations disabled cleanly (NONE active).'
        : "{$festName} settings & schedule saved cleanly.";

    json_response([
        'success'         => true,
        'message'         => $message,
        'catalog'         => $res['catalog'],
        'active'          => $res['active'],
        'global_controls' => $res['global_controls'],
        'saved_preset'    => $presetKey,
    ]);
}

if ($festApiPath === '/disable') {
    $res = festival_save_manager_config('none', false, '', '', [], (int) ($admin['id'] ?? 1));
    json_response([
        'success' => true,
        'message' => 'Festival animations disabled.',
        'catalog' => $res['catalog'],
        'active'  => $res['active'],
    ]);
}

json_response(['success' => false, 'message' => 'Unsupported festival API action.'], 404);
