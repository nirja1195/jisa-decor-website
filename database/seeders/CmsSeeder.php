<?php

namespace Database\Seeders;

use App\Models\HomeSection;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Services\CmsService;
use Illuminate\Database\Seeder;

class CmsSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = CmsService::defaults();
        $groups = CmsService::settingGroups();

        foreach ($defaults as $key => $value) {
            $group = $groups[$key] ?? 'general';
            $existing = SiteSetting::where('key', $key)->first();
            $storedValue = is_array($value) ? json_encode($value, JSON_UNESCAPED_UNICODE) : $value;

            if (!$existing) {
                SiteSetting::create([
                    'key' => $key,
                    'group' => $group,
                    'value' => $storedValue,
                ]);
            } elseif (($existing->value === null || $existing->value === '') && $storedValue !== '') {
                // Backfill empty legacy CMS rows with live website copy
                $existing->update([
                    'group' => $group,
                    'value' => $storedValue,
                ]);
            }
        }

        // Remove deprecated home_sections rows from legacy imports
        HomeSection::whereIn('section_key', ['best_selling', 'our_products', 'dealers_network'])->delete();

        foreach (CmsService::defaultHomeSections() as $sectionData) {
            $existing = HomeSection::where('section_key', $sectionData['section_key'])->first();
            if (!$existing) {
                HomeSection::create($sectionData);
            } else {
                // Ensure sort_order and empty fields/items are sensibly initialized without overwriting custom edits
                $updates = [];
                if ($existing->sort_order > 12 || $existing->section_key === 'dream_space_banner') {
                    $updates['sort_order'] = $sectionData['sort_order'];
                }
                if (empty($existing->items) && !empty($sectionData['items'])) {
                    $updates['items'] = $sectionData['items'];
                }
                if ($existing->section_key === 'about_jisa' && isset($existing->items['strip']) && empty($existing->items['strip'][0]['icon'])) {
                    $updates['items'] = $sectionData['items'];
                }
                if ($existing->section_key === 'why_choose_us' && is_array($existing->items) && isset($existing->items[0]) && empty($existing->items[0]['icon'])) {
                    $updates['items'] = $sectionData['items'];
                }
                if ($existing->section_key === 'download_catalogue' && is_array($existing->items) && isset($existing->items[0]) && empty($existing->items[0]['icon'])) {
                    $updates['items'] = $sectionData['items'];
                }
                if ($existing->section_key === 'discover_collection' && is_array($existing->items) && isset($existing->items[0]) && !array_key_exists('is_active', $existing->items[0])) {
                    $updates['items'] = $sectionData['items'];
                }
                if ($existing->section_key === 'explore_categories' && empty($existing->items)) {
                    $updates['items'] = $sectionData['items'];
                }
                if ($existing->subtitle === null && $sectionData['subtitle'] !== null) {
                    $updates['subtitle'] = $sectionData['subtitle'];
                }
                if (!empty($updates)) {
                    $existing->update($updates);
                }
            }
        }

        if (Testimonial::count() === 0) {
            foreach (CmsService::defaultTestimonials() as $row) {
                Testimonial::create($row);
            }
        }

        CmsService::clearCache();
    }
}
