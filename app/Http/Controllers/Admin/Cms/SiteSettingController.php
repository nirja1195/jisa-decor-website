<?php

namespace App\Http\Controllers\Admin\Cms;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Services\CmsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteSettingController extends Controller
{
    public function edit(Request $request): View
    {
        $tab = $request->query('tab', 'general');
        if (!in_array($tab, ['general', 'header', 'footer', 'seo'], true)) {
            $tab = 'general';
        }

        $settings = CmsService::settings();

        return view('admin.cms.settings.edit', compact('settings', 'tab'));
    }

    public function update(Request $request): RedirectResponse
    {
        $tab = $request->input('active_tab', 'general');

        $request->validate([
            'favicon_path_file' => ['nullable', 'image', 'mimes:png,ico,jpg,jpeg,webp', 'max:2048'],
            'favicon_large_path_file' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
            'header_logo_path_file' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp,svg', 'max:4096'],
            'footer_logo_path_file' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp,svg', 'max:4096'],
        ]);

        if ($tab === 'general') {
            foreach (['site_name', 'company_tagline', 'company_name'] as $key) {
                SiteSetting::setValue($key, (string) $request->input($key, ''), 'general');
            }
            if ($request->hasFile('favicon_path_file')) {
                SiteSetting::setValue('favicon_path', CmsService::uploadMedia($request->file('favicon_path_file'), 'branding', 'favicon-32'), 'general');
            }
            if ($request->hasFile('favicon_large_path_file')) {
                SiteSetting::setValue('favicon_large_path', CmsService::uploadMedia($request->file('favicon_large_path_file'), 'branding', 'favicon-192'), 'general');
            }
        }

        if ($tab === 'header') {
            $headerKeys = [
                'header_logo_text',
                'header_product_label',
                'header_all_products_label',
                'header_enquiry_text',
                'header_enquiry_url',
                'search_modal_title',
                'search_modal_subtitle',
                'search_input_placeholder',
                'search_popular_heading',
                'quote_modal_title',
                'quote_modal_button',
            ];
            foreach ($headerKeys as $key) {
                SiteSetting::setValue($key, (string) $request->input($key, ''), 'header');
            }

            if ($request->boolean('remove_header_logo') && !$request->hasFile('header_logo_path_file')) {
                SiteSetting::setValue('header_logo_path', '', 'header');
            } elseif ($request->hasFile('header_logo_path_file')) {
                SiteSetting::setValue('header_logo_path', CmsService::uploadMedia($request->file('header_logo_path_file'), 'branding', 'header-logo'), 'header');
            }

            $labels = $request->input('nav_label', []);
            $urls = $request->input('nav_url', []);
            $actives = $request->input('nav_active', []);
            $menuItems = [];
            foreach ($labels as $idx => $label) {
                $label = trim((string) $label);
                $url = trim((string) ($urls[$idx] ?? ''));
                if ($label === '' || $url === '') {
                    continue;
                }
                $menuItems[] = [
                    'label' => $label,
                    'url' => $url,
                    'is_active' => isset($actives[$idx]) && (string) $actives[$idx] === '1',
                ];
            }
            SiteSetting::setValue('header_menu_items', $menuItems, 'header');
        }

        if ($tab === 'footer') {
            $footerKeys = [
                'footer_company_name',
                'footer_contact_heading',
                'footer_address',
                'footer_useful_heading',
                'footer_category_heading',
                'footer_newsletter_heading',
                'footer_newsletter_subtitle',
                'footer_newsletter_placeholder',
                'footer_newsletter_button',
                'copyright_text',
            ];
            foreach ($footerKeys as $key) {
                SiteSetting::setValue($key, (string) $request->input($key, ''), 'footer');
            }

            if ($request->hasFile('footer_logo_path_file')) {
                SiteSetting::setValue('footer_logo_path', CmsService::uploadMedia($request->file('footer_logo_path_file'), 'branding', 'footer-logo'), 'footer');
            }

            $usefulLinks = $this->parseLinkRows($request, 'useful');
            SiteSetting::setValue('footer_useful_links', $usefulLinks, 'footer');

            $categoryLinks = $this->parseLinkRows($request, 'category');
            SiteSetting::setValue('footer_category_links', $categoryLinks, 'footer');

            $platforms = $request->input('social_platform', []);
            $sLabels = $request->input('social_label', []);
            $sUrls = $request->input('social_url', []);
            $sActives = $request->input('social_active', []);
            $socials = [];
            foreach ($sUrls as $idx => $url) {
                $url = trim((string) $url);
                if ($url === '') {
                    continue;
                }
                $socials[] = [
                    'platform' => trim((string) ($platforms[$idx] ?? 'globe')) ?: 'globe',
                    'label' => trim((string) ($sLabels[$idx] ?? 'Social Link')) ?: 'Social Link',
                    'url' => $url,
                    'is_active' => isset($sActives[$idx]) && (string) $sActives[$idx] === '1',
                ];
            }
            SiteSetting::setValue('footer_social_links', $socials, 'footer');
        }

        if ($tab === 'seo') {
            foreach (['seo_default_title', 'seo_default_description', 'seo_default_keywords'] as $key) {
                SiteSetting::setValue($key, (string) $request->input($key, ''), 'seo');
            }
        }

        CmsService::clearCache();

        return redirect()
            ->route('admin.cms.settings.edit', ['tab' => $tab])
            ->with('success', 'Global settings saved successfully.');
    }

    private function parseLinkRows(Request $request, string $prefix): array
    {
        $labels = $request->input($prefix . '_label', []);
        $urls = $request->input($prefix . '_url', []);
        $actives = $request->input($prefix . '_active', []);
        $rows = [];

        foreach ($labels as $idx => $label) {
            $label = trim((string) $label);
            $url = trim((string) ($urls[$idx] ?? ''));
            if ($label === '' || $url === '') {
                continue;
            }
            $rows[] = [
                'label' => $label,
                'url' => $url,
                'is_active' => isset($actives[$idx]) && (string) $actives[$idx] === '1',
            ];
        }

        return $rows;
    }
}
