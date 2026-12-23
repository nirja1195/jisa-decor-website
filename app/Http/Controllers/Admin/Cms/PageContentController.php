<?php

namespace App\Http\Controllers\Admin\Cms;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Services\CmsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageContentController extends Controller
{
    public function edit(Request $request): View
    {
        $tab = $request->query('tab', 'about');
        if (!in_array($tab, ['about', 'contact', 'products', 'dealer', 'catalogue', 'enquiry'], true)) {
            $tab = 'about';
        }

        $settings = CmsService::settings();

        return view('admin.cms.pages.edit', compact('settings', 'tab'));
    }

    public function update(Request $request): RedirectResponse
    {
        $tab = $request->input('active_tab', 'about');

        $imageFields = [
            'about_hero_image' => ['dir' => 'pages/about', 'group' => 'about'],
            'about_story_image' => ['dir' => 'pages/about', 'group' => 'about'],
            'contact_hero_image' => ['dir' => 'pages/contact', 'group' => 'contact'],
            'contact_showroom_image' => ['dir' => 'pages/contact', 'group' => 'contact'],
            'products_hero_image' => ['dir' => 'pages/products', 'group' => 'pages'],
            'category_hero_image' => ['dir' => 'pages/products', 'group' => 'pages'],
            'product_detail_hero_image' => ['dir' => 'pages/products', 'group' => 'pages'],
            'dealer_hero_image' => ['dir' => 'pages/dealer', 'group' => 'pages'],
            'catalogue_hero_image' => ['dir' => 'pages/catalogue', 'group' => 'pages'],
            'enquiry_hero_image' => ['dir' => 'pages/enquiry', 'group' => 'pages'],
            'enquiry_bottom_image' => ['dir' => 'pages/enquiry', 'group' => 'pages'],
        ];

        $fileRules = [];
        foreach (array_keys($imageFields) as $field) {
            $fileRules[$field . '_file'] = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:6144'];
        }
        $request->validate($fileRules);

        $textKeysByTab = [
            'about' => [
                'about_hero_eyebrow' => 'about',
                'about_hero_title' => 'about',
                'about_hero_subtitle' => 'about',
                'about_story_eyebrow' => 'about',
                'about_story_title' => 'about',
                'about_story_description' => 'about',
                'about_story_button_text' => 'about',
                'about_story_button_url' => 'about',
                'about_mission_title' => 'about',
                'about_mission_text' => 'about',
                'about_vision_title' => 'about',
                'about_vision_text' => 'about',
                'about_values_title' => 'about',
                'about_values_text' => 'about',
                'about_meta_title' => 'about',
                'about_meta_description' => 'about',
            ],
            'contact' => [
                'contact_hero_eyebrow' => 'contact',
                'contact_hero_title' => 'contact',
                'contact_hero_subtitle' => 'contact',
                'contact_phone' => 'contact',
                'contact_phone_href' => 'contact',
                'whatsapp_number' => 'contact',
                'contact_email' => 'contact',
                'contact_address' => 'contact',
                'map_url' => 'contact',
                'business_hours' => 'contact',
                'contact_form_heading' => 'contact',
                'contact_form_subtitle' => 'contact',
                'contact_form_button' => 'contact',
                'contact_meta_title' => 'contact',
                'contact_meta_description' => 'contact',
            ],
            'products' => [
                'products_hero_eyebrow' => 'pages',
                'products_hero_title' => 'pages',
                'products_hero_subtitle' => 'pages',
                'products_sidebar_heading' => 'pages',
                'products_section_heading' => 'pages',
                'products_signature_heading' => 'pages',
                'products_meta_title' => 'pages',
                'products_meta_description' => 'pages',
                'category_hero_eyebrow' => 'pages',
                'product_enquiry_btn_text' => 'pages',
                'product_contact_btn_text' => 'pages',
                'product_related_heading' => 'pages',
            ],
            'dealer' => [
                'dealer_hero_title' => 'pages',
                'dealer_section_heading' => 'pages',
                'dealer_section_subtitle' => 'pages',
                'dealer_city_label' => 'pages',
                'dealer_load_more_text' => 'pages',
                'dealer_meta_title' => 'pages',
                'dealer_meta_description' => 'pages',
            ],
            'catalogue' => [
                'catalogue_hero_title' => 'pages',
                'catalogue_download_btn_text' => 'pages',
                'catalogue_modal_subtitle' => 'pages',
                'catalogue_modal_submit_text' => 'pages',
                'catalogue_meta_title' => 'pages',
                'catalogue_meta_description' => 'pages',
            ],
            'enquiry' => [
                'enquiry_hero_title' => 'pages',
                'enquiry_hero_subtitle' => 'pages',
                'enquiry_form_heading' => 'pages',
                'enquiry_submit_text' => 'pages',
                'enquiry_meta_title' => 'pages',
                'enquiry_meta_description' => 'pages',
            ],
        ];

        $keys = $textKeysByTab[$tab] ?? [];
        foreach ($keys as $key => $group) {
            if ($request->has($key)) {
                SiteSetting::setValue($key, (string) $request->input($key, ''), $group);
            }
        }

        foreach ($imageFields as $field => $meta) {
            if ($request->hasFile($field . '_file')) {
                $uploadedPath = CmsService::uploadMedia($request->file($field . '_file'), $meta['dir'], $field);
                SiteSetting::setValue($field, $uploadedPath, $meta['group']);
            }
        }

        if ($tab === 'products' && $request->has('badge_title')) {
            $icons = $request->input('badge_icon', []);
            $titles = $request->input('badge_title', []);
            $actives = $request->input('badge_active', []);
            $badges = [];
            foreach ($titles as $idx => $title) {
                $title = trim((string) $title);
                if ($title === '') {
                    continue;
                }
                $badges[] = [
                    'icon' => trim((string) ($icons[$idx] ?? 'shield')) ?: 'shield',
                    'title' => $title,
                    'is_active' => isset($actives[$idx]) && (string) $actives[$idx] === '1',
                ];
            }
            SiteSetting::setValue('product_quality_badges', $badges, 'pages');
        }

        if ($tab === 'enquiry' && $request->has('benefit_title')) {
            $icons = $request->input('benefit_icon', []);
            $titles = $request->input('benefit_title', []);
            $descs = $request->input('benefit_desc', []);
            $actives = $request->input('benefit_active', []);
            $benefits = [];
            foreach ($titles as $idx => $title) {
                $title = trim((string) $title);
                if ($title === '') {
                    continue;
                }
                $benefits[] = [
                    'icon' => trim((string) ($icons[$idx] ?? 'headset')) ?: 'headset',
                    'title' => $title,
                    'description' => trim((string) ($descs[$idx] ?? '')),
                    'is_active' => isset($actives[$idx]) && (string) $actives[$idx] === '1',
                ];
            }
            SiteSetting::setValue('enquiry_benefits', $benefits, 'pages');
        }

        CmsService::clearCache();

        return redirect()
            ->route('admin.cms.pages.edit', ['tab' => $tab])
            ->with('success', ucfirst($tab) . ' page content updated successfully.');
    }
}
