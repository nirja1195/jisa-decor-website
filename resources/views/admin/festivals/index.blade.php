@extends('admin.layouts.app')

@section('title', 'Festival Animation Manager')
@section('page_title', 'Festival Animation Manager')

@push('styles')
<style>
    .fm-page-wrap {
        width: 100%;
        max-width: 100%;
        padding-bottom: 18px;
    }

    /* Card 1: Information Card */
    .fm-info-card {
        background: linear-gradient(90deg, #FDF1E5 0%, #FCEADC 100%);
        border: 1px solid #F3DEC8;
        border-radius: 16px;
        padding: 18px 24px;
        box-shadow: 0 4px 14px rgba(52, 24, 9, 0.035);
        display: flex;
        align-items: center;
        gap: 18px;
        margin-bottom: 18px;
    }

    .fm-info-icon-box {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: rgba(240, 120, 0, 0.13);
        color: #F07800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .fm-info-title {
        font-size: 16.5px;
        font-weight: 700;
        color: #1E1814;
        margin: 0 0 2px;
        line-height: 1.3;
    }

    .fm-info-desc {
        font-size: 13.5px;
        color: #6E5B50;
        margin: 0;
        line-height: 1.4;
    }

    /* Card 2: Main Horizontal Settings Card */
    .fm-settings-card {
        background: #FFFFFF;
        border: 1px solid #EDE0D2;
        border-radius: 16px;
        padding: 20px 26px;
        box-shadow: 0 6px 20px rgba(52, 24, 9, 0.04);
        margin-bottom: 18px;
    }

    .fm-settings-row {
        display: flex;
        align-items: center;
        gap: 22px;
        flex-wrap: nowrap;
    }

    .fm-master-block {
        display: flex;
        align-items: center;
        gap: 14px;
        flex: 1.25 1 255px;
        min-width: 230px;
    }

    .fm-master-title {
        font-size: 14.5px;
        font-weight: 700;
        color: #1E1814;
        margin: 0 0 3px;
        line-height: 1.25;
    }

    .fm-master-desc {
        font-size: 12.5px;
        color: #7A6559;
        margin: 0;
        line-height: 1.35;
        max-width: 225px;
    }

    .fm-vdivider {
        width: 1px;
        height: 48px;
        background: #EFE2D4;
        flex-shrink: 0;
    }

    .fm-field-col {
        display: flex;
        flex-direction: column;
        gap: 6px;
        min-width: 0;
    }

    .fm-field-festival {
        flex: 1.05 1 200px;
    }

    .fm-field-date {
        flex: 0.9 1 168px;
    }

    .fm-field-label {
        font-size: 13px;
        font-weight: 700;
        color: #1E1814;
        margin: 0;
        line-height: 1.2;
    }

    .fm-req {
        color: #DC2626;
        margin-left: 2px;
    }

    /* Custom Orange Toggle Switch */
    .fm-switch {
        position: relative;
        display: inline-block;
        width: 52px;
        height: 28px;
        flex-shrink: 0;
        cursor: pointer;
        margin: 0;
    }

    .fm-switch input {
        opacity: 0;
        width: 0;
        height: 0;
        position: absolute;
    }

    .fm-switch-slider {
        position: absolute;
        inset: 0;
        background-color: #CBD5E1;
        border-radius: 999px;
        transition: background-color 0.22s ease, box-shadow 0.22s ease;
    }

    .fm-switch-slider::before {
        content: "";
        position: absolute;
        width: 22px;
        height: 22px;
        left: 3px;
        top: 3px;
        background-color: #FFFFFF;
        border-radius: 50%;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.18);
        transition: transform 0.22s ease;
    }

    .fm-switch input:checked + .fm-switch-slider {
        background-color: #F07800;
        box-shadow: inset 0 0 0 1px rgba(210, 95, 0, 0.2);
    }

    .fm-switch input:checked + .fm-switch-slider::before {
        transform: translateX(24px);
    }

    .fm-switch input:focus-visible + .fm-switch-slider {
        outline: 2px solid rgba(240, 120, 0, 0.45);
        outline-offset: 2px;
    }

    .fm-switch input:disabled + .fm-switch-slider {
        opacity: 0.48;
        cursor: not-allowed;
    }

    .fm-date-box.is-disabled {
        background: #F6EFE6;
        opacity: 0.62;
        pointer-events: none;
    }

    .fm-none-notice {
        padding: 16px 18px;
        border-radius: 12px;
        background: #FFF6EC;
        border: 1px dashed #E5C8AB;
        color: #5C4639;
        font-size: 13.5px;
        line-height: 1.45;
        margin-top: 8px;
    }

    /* Custom Festival Dropdown */
    .fm-dropdown {
        position: relative;
        width: 100%;
    }

    .fm-select-btn {
        width: 100%;
        height: 44px;
        background: #FFFFFF;
        border: 1px solid #E5D6C7;
        border-radius: 10px;
        padding: 0 13px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        color: #1E1814;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: border-color 0.18s ease, box-shadow 0.18s ease;
        text-align: left;
    }

    .fm-select-btn:hover,
    .fm-dropdown.is-open .fm-select-btn {
        border-color: #F07800;
        box-shadow: 0 0 0 3px rgba(240, 120, 0, 0.12);
    }

    .fm-select-btn-left {
        display: flex;
        align-items: center;
        gap: 9px;
        min-width: 0;
        overflow: hidden;
    }

    .fm-select-icon {
        font-size: 16px;
        line-height: 1;
        flex-shrink: 0;
    }

    .fm-select-text {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .fm-select-chevron {
        color: #3D312B;
        flex-shrink: 0;
        transition: transform 0.2s ease;
    }

    .fm-dropdown.is-open .fm-select-chevron {
        transform: rotate(180deg);
    }

    .fm-select-menu {
        position: absolute;
        top: calc(100% + 6px);
        left: 0;
        right: 0;
        min-width: 230px;
        max-height: 310px;
        overflow-y: auto;
        background: #FFFFFF;
        border: 1px solid #E5D6C7;
        border-radius: 12px;
        box-shadow: 0 14px 32px rgba(52, 24, 9, 0.14);
        padding: 6px;
        z-index: 60;
        display: none;
    }

    .fm-dropdown.is-open .fm-select-menu {
        display: block;
    }

    .fm-select-option {
        width: 100%;
        border: 0;
        background: transparent;
        border-radius: 8px;
        padding: 8px 11px;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 13.5px;
        font-weight: 500;
        color: #211A16;
        text-align: left;
        cursor: pointer;
        transition: background 0.14s ease, color 0.14s ease;
    }

    .fm-select-option:hover {
        background: #FFF3E6;
        color: #C85A00;
    }

    .fm-select-option.is-selected {
        background: #F07800;
        color: #FFFFFF;
        font-weight: 600;
    }

    /* Date Picker Input Box (DD MMM YYYY) */
    .fm-date-box {
        position: relative;
        height: 44px;
        background: #FFFFFF;
        border: 1px solid #E5D6C7;
        border-radius: 10px;
        padding: 0 13px;
        display: flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
        transition: border-color 0.18s ease, box-shadow 0.18s ease;
    }

    .fm-date-box:hover,
    .fm-date-box:focus-within {
        border-color: #F07800;
        box-shadow: 0 0 0 3px rgba(240, 120, 0, 0.12);
    }

    .fm-date-box.is-invalid {
        border-color: #DC2626;
        box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.12);
    }

    .fm-date-icon {
        color: #2D2520;
        flex-shrink: 0;
        pointer-events: none;
    }

    .fm-date-display {
        font-size: 14px;
        font-weight: 500;
        color: #1E1814;
        white-space: nowrap;
        pointer-events: none;
    }

    .fm-date-native {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
        margin: 0;
    }

    /* Save Settings Button */
    .fm-save-col {
        flex: 0 0 auto;
        align-self: flex-end;
    }

    .fm-save-btn {
        height: 44px;
        padding: 0 22px;
        border: none;
        border-radius: 10px;
        background: linear-gradient(180deg, #F5820D 0%, #E87000 100%);
        color: #FFFFFF;
        font-size: 14px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        box-shadow: 0 6px 16px rgba(240, 120, 0, 0.28);
        cursor: pointer;
        white-space: nowrap;
        transition: filter 0.18s ease, transform 0.15s ease, box-shadow 0.18s ease;
    }

    .fm-save-btn:hover {
        filter: brightness(1.05);
        transform: translateY(-1px);
        box-shadow: 0 8px 20px rgba(240, 120, 0, 0.35);
    }

    .fm-save-btn:active {
        transform: translateY(0);
    }

    .fm-save-btn:disabled {
        opacity: 0.7;
        cursor: wait;
    }

    /* Inline Validation / Feedback Banner */
    .fm-feedback {
        border-radius: 12px;
        padding: 12px 16px;
        margin-bottom: 16px;
        font-size: 13.5px;
        font-weight: 600;
        display: none;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .fm-feedback.is-visible {
        display: flex;
    }

    .fm-feedback.is-success {
        background: #ECFDF5;
        border: 1px solid #A7F3D0;
        color: #065F46;
    }

    .fm-feedback.is-error {
        background: #FEF2F2;
        border: 1px solid #FECACA;
        color: #991B1B;
    }

    /* Card 3: Festival Elements Card */
    .fm-elements-card {
        background: #FFFFFF;
        border: 1px solid #EDE0D2;
        border-radius: 16px;
        padding: 20px 26px 8px;
        box-shadow: 0 6px 20px rgba(52, 24, 9, 0.04);
    }

    .fm-elements-head {
        display: flex;
        align-items: center;
        gap: 11px;
        padding-bottom: 16px;
        border-bottom: 1px solid #F2E7DC;
    }

    .fm-elements-title {
        font-size: 17px;
        font-weight: 700;
        color: #1E1814;
        margin: 0;
    }

    .fm-element-row {
        display: flex;
        align-items: center;
        gap: 20px;
        padding: 18px 2px;
        border-bottom: 1px solid #F2E7DC;
    }

    .fm-element-row:last-child {
        border-bottom: none;
    }

    .fm-element-title {
        font-size: 15px;
        font-weight: 700;
        color: #1E1814;
        margin: 0 0 2px;
        line-height: 1.3;
    }

    .fm-element-desc {
        font-size: 13px;
        color: #7A6559;
        margin: 0;
        line-height: 1.35;
    }

    /* Responsive Breakpoints (Tablet & Mobile) */
    @media (max-width: 1199.98px) {
        .fm-settings-row {
            flex-wrap: wrap;
            gap: 16px;
        }
        .fm-vdivider {
            display: none;
        }
        .fm-master-block {
            flex: 1 1 100%;
            padding-bottom: 10px;
            border-bottom: 1px solid #F2E7DC;
        }
        .fm-field-festival,
        .fm-field-date {
            flex: 1 1 190px;
        }
        .fm-save-col {
            margin-left: auto;
        }
    }

    .fm-ny-card {
        background: #FFFCF8;
        border: 1px solid #EBDCCB;
        border-radius: 16px;
        padding: 20px 26px 24px;
        margin-top: 18px;
        box-shadow: 0 3px 12px rgba(73, 36, 15, 0.03);
    }

    .fm-ny-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px 20px;
        margin-top: 16px;
    }

    .fm-ny-field label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        color: #1E1814;
        margin-bottom: 6px;
    }

    .fm-ny-switches {
        display: flex;
        flex-wrap: wrap;
        gap: 18px 28px;
        margin-top: 16px;
        padding-top: 16px;
        border-top: 1px solid #F2E7DC;
    }

    .fm-ny-switch-item {
        display: inline-flex;
        align-items: center;
        gap: 12px;
    }

    .fm-ny-range-wrap {
        display: flex;
        align-items: center;
        gap: 10px;
        height: 40px;
    }

    .fm-ny-range-wrap input[type="range"] {
        flex: 1;
        accent-color: #F07800;
    }

    .fm-ny-range-val {
        min-width: 44px;
        text-align: right;
        font-size: 13px;
        font-weight: 700;
        color: #9A4D00;
    }

    /* Unified Dynamic Festival Name Badge Card + Live Preview */
    .fm-badge-preview-wrap {
        margin-top: 18px;
        padding: 18px 22px;
        border-radius: 14px;
        background: linear-gradient(135deg, #FFF7EE 0%, #FDF2E4 100%);
        border: 1px dashed #E5C8AB;
    }

    .fm-badge-preview-label {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #9A4D00;
        margin-bottom: 12px;
    }

    .fm-badge-preview-stage {
        min-height: 76px;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        justify-content: center;
    }

    .fm-badge-preview-stage .fest-badge-pill {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 5px 14px;
        border-radius: 999px;
        border: 1px solid #D6A64F;
        color: #FFFFFF;
        font-size: 11.5px;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        box-shadow: 0 6px 16px rgba(32, 18, 8, 0.16);
        margin-bottom: 10px;
        max-width: 100%;
        line-height: 1.25;
    }

    .fm-badge-preview-stage .fest-badge-star {
        flex-shrink: 0;
        font-size: 11px;
        line-height: 1;
    }

    .fm-badge-preview-stage .fest-badge-text {
        overflow-wrap: anywhere;
    }

    .fm-badge-preview-stage .fest-badge-theme--christmas { background: linear-gradient(90deg, #B3262E 0%, #174C36 100%); border-color: #D6A64F; color: #FFFFFF; }
    .fm-badge-preview-stage .fest-badge-theme--diwali { background: linear-gradient(90deg, #D97706 0%, #9A3412 100%); border-color: #FACC15; color: #FFFBEB; }
    .fm-badge-preview-stage .fest-badge-theme--new_year { background: linear-gradient(90deg, #49240F 0%, #241207 100%); border-color: #D4AF37; color: #F7E7CE; }
    .fm-badge-preview-stage .fest-badge-theme--holi { background: linear-gradient(90deg, #DB2777 0%, #7C3AED 50%, #0EA5E9 100%); border-color: #FDE047; color: #FFFFFF; }
    .fm-badge-preview-stage .fest-badge-theme--raksha_bandhan { background: linear-gradient(90deg, #B91C1C 0%, #DB2777 100%); border-color: #FACC15; color: #FFFFFF; }
    .fm-badge-preview-stage .fest-badge-theme--makar_sankranti { background: linear-gradient(90deg, #EA580C 0%, #CA8A04 100%); border-color: #FEF08A; color: #FFFFFF; }
    .fm-badge-preview-stage .fest-badge-theme--navratri { background: linear-gradient(90deg, #B91C1C 0%, #D97706 100%); border-color: #FDE047; color: #FFFFFF; }
    .fm-badge-preview-stage .fest-badge-theme--janmashtami { background: linear-gradient(90deg, #0F4C81 0%, #047857 100%); border-color: #FACC15; color: #FFFBEB; }
    .fm-badge-preview-stage .fest-badge-theme--tricolour { background: linear-gradient(90deg, #FF9933 0%, #000080 50%, #138808 100%); border-color: #FFFFFF; color: #FFFFFF; text-shadow: 0 1px 2px rgba(0, 0, 0, 0.35); }
    .fm-badge-preview-stage .fest-badge-theme--ganesh { background: linear-gradient(90deg, #EA580C 0%, #B91C1C 100%); border-color: #FACC15; color: #FFF8F1; }
    .fm-badge-preview-stage .fest-badge-theme--dussehra { background: linear-gradient(90deg, #991B1B 0%, #D97706 100%); border-color: #FDE047; color: #FFFBEB; }
    .fm-badge-preview-stage .fest-badge-theme--vasant { background: linear-gradient(90deg, #CA8A04 0%, #EA580C 100%); border-color: #FEF08A; color: #FFFFFF; }
    .fm-badge-preview-stage .fest-badge-theme--shivratri { background: linear-gradient(90deg, #1E1B4B 0%, #4C1D95 100%); border-color: #D4AF37; color: #F8FAFC; }
    .fm-badge-preview-stage .fest-badge-theme--rathyatra { background: linear-gradient(90deg, #C2410C 0%, #1D4ED8 100%); border-color: #FACC15; color: #FFFFFF; }
    .fm-badge-preview-stage .fest-badge-theme--bhaidooj { background: linear-gradient(90deg, #B91C1C 0%, #C2410C 100%); border-color: #FDE047; color: #FFFFFF; }
    .fm-badge-preview-stage .fest-badge-theme--tulsivivah { background: linear-gradient(90deg, #15803D 0%, #B91C1C 100%); border-color: #FACC15; color: #FFFBEB; }
    .fm-badge-preview-stage .fest-badge-theme--jisa_brand { background: linear-gradient(90deg, #E87512 0%, #49240F 100%); border-color: #F5B041; color: #FFF8F1; }

    .fm-badge-preview-eyebrow {
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: #E87512;
        margin-bottom: 4px;
    }

    .fm-badge-preview-heading {
        font-size: 18px;
        font-weight: 800;
        color: #1E1814;
        line-height: 1.25;
        margin: 0;
    }

    .fm-badge-preview-disabled {
        font-size: 12.5px;
        font-weight: 600;
        color: #9A7E6E;
        font-style: italic;
        margin-bottom: 8px;
    }

    @media (max-width: 1023.98px) {
        .fm-ny-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 767.98px) {
        .fm-info-card,
        .fm-settings-card,
        .fm-elements-card,
        .fm-ny-card {
            padding: 16px;
            border-radius: 14px;
        }
        .fm-settings-row {
            flex-direction: column;
            align-items: stretch;
        }
        .fm-field-festival,
        .fm-field-date,
        .fm-save-col {
            flex: 1 1 100%;
            width: 100%;
        }
        .fm-save-btn {
            width: 100%;
        }
        .fm-element-row {
            gap: 14px;
            padding: 14px 0;
        }
        .fm-ny-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
@php
    $selectedFest = $managerCatalog[$initialPresetKey] ?? reset($managerCatalog);
    $formatDate = function (?string $ymd): string {
        if (!$ymd) return '';
        try {
            return \Carbon\Carbon::createFromFormat('Y-m-d', $ymd)->format('d M Y');
        } catch (\Throwable $e) {
            return $ymd;
        }
    };
@endphp

<div class="fm-page-wrap">
    {{-- C. FESTIVAL ANIMATION INFORMATION CARD --}}
    <div class="fm-info-card">
        <div class="fm-info-icon-box" aria-hidden="true">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="8" width="18" height="4" rx="1"/>
                <path d="M12 8v13"/>
                <path d="M19 12v7a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-7"/>
                <path d="M7.5 8a2.5 2.5 0 0 1 0-5A4.8 8 0 0 1 12 8a4.8 8 0 0 1 4.5-5 2.5 2.5 0 0 1 0 5"/>
            </svg>
        </div>
        <div>
            <h6 class="fm-info-title">Festival Animation</h6>
            <p class="fm-info-desc">Show festival-themed animations on your website (e.g., Christmas, New Year, Diwali, etc.).</p>
        </div>
    </div>

    {{-- Feedback / Validation Banner (Hidden Until Triggered) --}}
    <div id="fmFeedbackBox" class="fm-feedback" role="alert" aria-live="polite">
        <span id="fmFeedbackText"></span>
        <button type="button" class="btn-close btn-sm" id="fmFeedbackClose" aria-label="Close message"></button>
    </div>

    {{-- D. MAIN FESTIVAL SETTINGS CARD --}}
    <div class="fm-settings-card">
        <div class="fm-settings-row">
            {{-- Section 1: Enable Festival Animation --}}
            <div class="fm-master-block">
                <label class="fm-switch" aria-label="Enable Festival Animation">
                    <input type="checkbox" id="fmMasterEnabled" {{ !empty($selectedFest['enabled']) ? 'checked' : '' }}>
                    <span class="fm-switch-slider"></span>
                </label>
                <div>
                    <div class="fm-master-title">Enable Festival Animation</div>
                    <p class="fm-master-desc">Turn ON/OFF the festival animation across the website.</p>
                </div>
            </div>

            <div class="fm-vdivider" aria-hidden="true"></div>

            {{-- Section 2: Select Festival * --}}
            <div class="fm-field-col fm-field-festival">
                <label class="fm-field-label" for="fmFestivalSelect">Select Festival <span class="fm-req">*</span></label>
                <select id="fmFestivalSelect" class="d-none" aria-hidden="true">
                    @foreach($managerCatalog as $presetKey => $festData)
                        <option value="{{ $presetKey }}" {{ $presetKey === $selectedFest['preset_key'] ? 'selected' : '' }}>
                            {{ $festData['name'] }}
                        </option>
                    @endforeach
                </select>

                <div class="fm-dropdown" id="fmFestivalDropdown">
                    <button type="button" class="fm-select-btn" id="fmFestivalDropdownBtn" aria-haspopup="listbox" aria-expanded="false">
                        <span class="fm-select-btn-left">
                            <span class="fm-select-icon" id="fmSelectedIcon">{{ $selectedFest['icon'] }}</span>
                            <span class="fm-select-text" id="fmSelectedName">{{ $selectedFest['name'] }}</span>
                        </span>
                        <svg class="fm-select-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polyline points="6 9 12 15 18 9"/>
                        </svg>
                    </button>

                    <div class="fm-select-menu" id="fmFestivalMenu" role="listbox">
                        @foreach($managerCatalog as $presetKey => $festData)
                            <button
                                type="button"
                                class="fm-select-option {{ $presetKey === $selectedFest['preset_key'] ? 'is-selected' : '' }}"
                                data-preset="{{ $presetKey }}"
                                role="option"
                                aria-selected="{{ $presetKey === $selectedFest['preset_key'] ? 'true' : 'false' }}"
                            >
                                <span class="fm-select-icon">{{ $festData['icon'] }}</span>
                                <span>{{ $festData['name'] }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Section 3: Start Date * --}}
            <div class="fm-field-col fm-field-date">
                <label class="fm-field-label" for="fmStartDate">Start Date <span class="fm-req">*</span></label>
                <div class="fm-date-box" id="fmStartDateBox">
                    <svg class="fm-date-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                        <line x1="16" y1="2" x2="16" y2="6"/>
                        <line x1="8" y1="2" x2="8" y2="6"/>
                        <line x1="3" y1="10" x2="21" y2="10"/>
                        <rect x="7" y="14" width="2" height="2"/>
                        <rect x="11" y="14" width="2" height="2"/>
                        <rect x="15" y="14" width="2" height="2"/>
                    </svg>
                    <span class="fm-date-display" id="fmStartDateDisplay">{{ $formatDate($selectedFest['start_date']) }}</span>
                    <input type="date" id="fmStartDate" class="fm-date-native" value="{{ $selectedFest['start_date'] }}" required>
                </div>
            </div>

            {{-- Section 4: End Date * --}}
            <div class="fm-field-col fm-field-date">
                <label class="fm-field-label" for="fmEndDate">End Date <span class="fm-req">*</span></label>
                <div class="fm-date-box" id="fmEndDateBox">
                    <svg class="fm-date-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                        <line x1="16" y1="2" x2="16" y2="6"/>
                        <line x1="8" y1="2" x2="8" y2="6"/>
                        <line x1="3" y1="10" x2="21" y2="10"/>
                        <rect x="7" y="14" width="2" height="2"/>
                        <rect x="11" y="14" width="2" height="2"/>
                        <rect x="15" y="14" width="2" height="2"/>
                    </svg>
                    <span class="fm-date-display" id="fmEndDateDisplay">{{ $formatDate($selectedFest['end_date']) }}</span>
                    <input type="date" id="fmEndDate" class="fm-date-native" value="{{ $selectedFest['end_date'] }}" required>
                </div>
            </div>

            <div class="fm-vdivider" aria-hidden="true"></div>

            {{-- Save Settings Button --}}
            <div class="fm-save-col">
                <button type="button" id="btnFmSaveSettings" class="fm-save-btn">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                        <polyline points="17 21 17 13 7 13 7 21"/>
                        <polyline points="7 3 7 8 15 8"/>
                    </svg>
                    <span id="btnFmSaveLabel">Save Settings</span>
                </button>
            </div>
        </div>
    </div>

    {{-- E. FESTIVAL ELEMENTS CARD (DYNAMICALLY RENDERED PER FESTIVAL) --}}
    <div class="fm-elements-card">
        <div class="fm-elements-head">
            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="#F07800" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polygon points="12 2 2 7 12 12 22 7 12 2"/>
                <polyline points="2 12 12 17 22 12"/>
                <polyline points="2 17 12 22 22 17"/>
            </svg>
            <h6 class="fm-elements-title">Festival Elements</h6>
        </div>

        <div id="fmElementsList">
            @foreach($selectedFest['elements'] as $el)
                <div class="fm-element-row">
                    <label class="fm-switch" aria-label="{{ $el['title'] }}">
                        <input
                            type="checkbox"
                            class="js-fm-element-toggle"
                            data-element-key="{{ $el['key'] }}"
                            {{ !empty($el['enabled']) ? 'checked' : '' }}
                        >
                        <span class="fm-switch-slider"></span>
                    </label>
                    <div>
                        <div class="fm-element-title">{{ $el['title'] }}</div>
                        <p class="fm-element-desc">{{ $el['desc'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- F. NEW YEAR MINIMAL ANIMATION CUSTOMIZATION CARD --}}
    @php
        $nyExtra = $managerCatalog['new_year']['extra'] ?? [
            'particle_quantity' => 'very_low',
            'fireworks_intensity' => 'very_low',
            'fireworks_frequency' => 'occasional',
            'side_decorations' => true,
            'left_decorations' => true,
            'right_decorations' => true,
            'party_symbols' => true,
            'mobile_decorations' => 'minimal',
            'speed' => 'slow',
            'animation_opacity' => 0.45,
            'message_position' => 'footer',
            'message_title' => 'HAPPY NEW YEAR 2027',
            'message_subtitle' => 'Wishing You Happiness, Success & New Beginnings',
            'message_gujarati' => 'નવા વર્ષની હાર્દિક શુભકામનાઓ!',
            'show_gujarati' => true,
            'countdown_target' => '',
            'desktop_enabled' => true,
            'mobile_enabled' => true,
        ];
        $nyOpPct = (int) round(((float) ($nyExtra['animation_opacity'] ?? 0.45)) * 100);
        $nyFwEnabled = collect($managerCatalog['new_year']['elements'] ?? [])->firstWhere('key', 'fireworks')['enabled'] ?? true;
        $nyBadgeOn = ($managerCatalog['new_year']['badge']['enabled'] ?? true) !== false;
    @endphp
    <div id="fmNewYearOptionsCard" class="fm-ny-card {{ $selectedFest['preset_key'] === 'new_year' ? '' : 'd-none' }}">
        <div class="fm-elements-head">
            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="#F07800" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 3v3"/><path d="M12 18v3"/><path d="M4.93 4.93l2.12 2.12"/><path d="M16.95 16.95l2.12 2.12"/><path d="M3 12h3"/><path d="M18 12h3"/><path d="M4.93 19.07l2.12-2.12"/><path d="M16.95 7.05l2.12-2.12"/>
            </svg>
            <h6 class="fm-elements-title">Premium New Year Decorations &amp; Fireworks</h6>
        </div>

        <div class="fm-ny-grid">
            <div class="fm-ny-field">
                <label for="fmNyParticleQty">Particle Density</label>
                <select id="fmNyParticleQty" class="form-select form-select-sm">
                    <option value="very_low" {{ ($nyExtra['particle_quantity'] ?? 'very_low') === 'very_low' ? 'selected' : '' }}>Very Low (Default)</option>
                    <option value="low" {{ ($nyExtra['particle_quantity'] ?? '') === 'low' ? 'selected' : '' }}>Low</option>
                </select>
            </div>

            <div class="fm-ny-field">
                <label for="fmNyFwIntensity">Fireworks Intensity</label>
                <select id="fmNyFwIntensity" class="form-select form-select-sm">
                    <option value="very_low" {{ ($nyExtra['fireworks_intensity'] ?? 'very_low') === 'very_low' ? 'selected' : '' }}>Very Low (Default)</option>
                    <option value="low" {{ ($nyExtra['fireworks_intensity'] ?? '') === 'low' ? 'selected' : '' }}>Low</option>
                    <option value="medium" {{ ($nyExtra['fireworks_intensity'] ?? '') === 'medium' ? 'selected' : '' }}>Medium</option>
                </select>
            </div>

            <div class="fm-ny-field">
                <label for="fmNyFwFreq">Fireworks Frequency</label>
                <select id="fmNyFwFreq" class="form-select form-select-sm">
                    <option value="occasional" {{ ($nyExtra['fireworks_frequency'] ?? 'occasional') === 'occasional' ? 'selected' : '' }}>Occasional (Default)</option>
                    <option value="normal" {{ ($nyExtra['fireworks_frequency'] ?? '') === 'normal' ? 'selected' : '' }}>Normal</option>
                </select>
            </div>

            <div class="fm-ny-field">
                <label for="fmNyMobileDeco">Mobile Decorations</label>
                <select id="fmNyMobileDeco" class="form-select form-select-sm">
                    <option value="minimal" {{ ($nyExtra['mobile_decorations'] ?? 'minimal') === 'minimal' ? 'selected' : '' }}>Minimal (Default)</option>
                    <option value="off" {{ ($nyExtra['mobile_decorations'] ?? '') === 'off' ? 'selected' : '' }}>OFF</option>
                </select>
            </div>

            <div class="fm-ny-field">
                <label for="fmNySpeed">Particle Speed</label>
                <select id="fmNySpeed" class="form-select form-select-sm">
                    <option value="slow" {{ ($nyExtra['speed'] ?? 'slow') === 'slow' ? 'selected' : '' }}>Slow (Default)</option>
                    <option value="medium" {{ ($nyExtra['speed'] ?? '') === 'medium' ? 'selected' : '' }}>Medium</option>
                </select>
            </div>

            <div class="fm-ny-field">
                <label for="fmNyOpacity">Animation Opacity</label>
                <div class="fm-ny-range-wrap">
                    <input type="range" id="fmNyOpacity" min="0.15" max="1" step="0.05" value="{{ $nyExtra['animation_opacity'] ?? 0.45 }}">
                    <span class="fm-ny-range-val" id="fmNyOpacityVal">{{ $nyOpPct }}%</span>
                </div>
            </div>

            <div class="fm-ny-field">
                <label for="fmNyMsgPos">Message Position</label>
                <select id="fmNyMsgPos" class="form-select form-select-sm">
                    <option value="footer" {{ ($nyExtra['message_position'] ?? 'footer') === 'footer' ? 'selected' : '' }}>Footer</option>
                    <option value="hero" {{ ($nyExtra['message_position'] ?? '') === 'hero' ? 'selected' : '' }}>Hero</option>
                    <option value="both" {{ ($nyExtra['message_position'] ?? '') === 'both' ? 'selected' : '' }}>Both</option>
                </select>
            </div>

            <div class="fm-ny-field">
                <label for="fmNyCountdownTarget">Countdown Target (Optional IST)</label>
                <input type="text" id="fmNyCountdownTarget" class="form-control form-control-sm" value="{{ $nyExtra['countdown_target'] ?? '' }}" placeholder="Auto next 01 Jan 00:00 IST">
            </div>

            <div class="fm-ny-field">
                <label for="fmNyMsgTitle">Festive Title</label>
                <input type="text" id="fmNyMsgTitle" class="form-control form-control-sm" value="{{ $nyExtra['message_title'] ?? 'HAPPY NEW YEAR 2027' }}">
            </div>

            <div class="fm-ny-field">
                <label for="fmNyMsgSub">Subtitle</label>
                <input type="text" id="fmNyMsgSub" class="form-control form-control-sm" value="{{ $nyExtra['message_subtitle'] ?? 'Wishing You Happiness, Success & New Beginnings' }}">
            </div>

            <div class="fm-ny-field">
                <label for="fmNyMsgGuj">Gujarati Message</label>
                <input type="text" id="fmNyMsgGuj" class="form-control form-control-sm" value="{{ $nyExtra['message_gujarati'] ?? 'નવા વર્ષની હાર્દિક શુભકામનાઓ!' }}">
            </div>
        </div>

        <div class="fm-ny-switches">
            <div class="fm-ny-switch-item">
                <label class="fm-switch" aria-label="Side Decorations">
                    <input type="checkbox" id="fmNySideDeco" {{ ($nyExtra['side_decorations'] ?? true) ? 'checked' : '' }}>
                    <span class="fm-switch-slider"></span>
                </label>
                <div>
                    <div class="fm-element-title">Side Decorations</div>
                    <p class="fm-element-desc">Show fixed left &amp; right celebration edges</p>
                </div>
            </div>

            <div class="fm-ny-switch-item">
                <label class="fm-switch" aria-label="Left Decorations">
                    <input type="checkbox" id="fmNyLeftDeco" {{ ($nyExtra['left_decorations'] ?? true) ? 'checked' : '' }}>
                    <span class="fm-switch-slider"></span>
                </label>
                <div>
                    <div class="fm-element-title">Left Decorations</div>
                    <p class="fm-element-desc">Party popper, balloons, stars &amp; confetti</p>
                </div>
            </div>

            <div class="fm-ny-switch-item">
                <label class="fm-switch" aria-label="Right Decorations">
                    <input type="checkbox" id="fmNyRightDeco" {{ ($nyExtra['right_decorations'] ?? true) ? 'checked' : '' }}>
                    <span class="fm-switch-slider"></span>
                </label>
                <div>
                    <div class="fm-element-title">Right Decorations</div>
                    <p class="fm-element-desc">Party hat, gift box, stars &amp; sparkles</p>
                </div>
            </div>

            <div class="fm-ny-switch-item">
                <label class="fm-switch" aria-label="Party Symbols">
                    <input type="checkbox" id="fmNyPartySymbols" {{ ($nyExtra['party_symbols'] ?? true) ? 'checked' : '' }}>
                    <span class="fm-switch-slider"></span>
                </label>
                <div>
                    <div class="fm-element-title">Party Symbols</div>
                    <p class="fm-element-desc">Display festive static celebration icons</p>
                </div>
            </div>

            <div class="fm-ny-switch-item">
                <label class="fm-switch" aria-label="Fireworks">
                    <input type="checkbox" id="fmNyFireworksToggle" {{ $nyFwEnabled ? 'checked' : '' }}>
                    <span class="fm-switch-slider"></span>
                </label>
                <div>
                    <div class="fm-element-title">Fireworks</div>
                    <p class="fm-element-desc">Occasional golden bursts in upper side corners</p>
                </div>
            </div>

            <div class="fm-ny-switch-item">
                <label class="fm-switch" aria-label="Greeting Badge">
                    <input type="checkbox" id="fmNyBadgeToggle" {{ $nyBadgeOn ? 'checked' : '' }}>
                    <span class="fm-switch-slider"></span>
                </label>
                <div>
                    <div class="fm-element-title">Greeting Badge</div>
                    <p class="fm-element-desc">Show HAPPY NEW YEAR 2027 hero badge</p>
                </div>
            </div>

            <div class="fm-ny-switch-item">
                <label class="fm-switch" aria-label="Desktop Animation">
                    <input type="checkbox" id="fmNyDesktopEnabled" {{ ($nyExtra['desktop_enabled'] ?? true) ? 'checked' : '' }}>
                    <span class="fm-switch-slider"></span>
                </label>
                <div>
                    <div class="fm-element-title">Desktop Animation</div>
                    <p class="fm-element-desc">ON / OFF on laptop &amp; desktop screens</p>
                </div>
            </div>

            <div class="fm-ny-switch-item">
                <label class="fm-switch" aria-label="Mobile Animation">
                    <input type="checkbox" id="fmNyMobileEnabled" {{ ($nyExtra['mobile_enabled'] ?? true) ? 'checked' : '' }}>
                    <span class="fm-switch-slider"></span>
                </label>
                <div>
                    <div class="fm-element-title">Mobile Animation</div>
                    <p class="fm-element-desc">ON / OFF on mobile &amp; tablet screens</p>
                </div>
            </div>

            <div class="fm-ny-switch-item">
                <label class="fm-switch" aria-label="Show Gujarati Greeting">
                    <input type="checkbox" id="fmNyShowGujarati" {{ ($nyExtra['show_gujarati'] ?? true) ? 'checked' : '' }}>
                    <span class="fm-switch-slider"></span>
                </label>
                <div>
                    <div class="fm-element-title">Show Gujarati Line</div>
                    <p class="fm-element-desc">Include Gujarati New Year greeting</p>
                </div>
            </div>
        </div>
    </div>

    {{-- G. MAKAR SANKRANTI KITE POSITION & MOVEMENT CONTROLS --}}
    @php
        $msExtra = $managerCatalog['makar_sankranti']['extra'] ?? [
            'kite_mode' => 'static',
            'kite_movement' => false,
            'desktop_kite_quantity' => 'low',
            'mobile_kite_quantity' => 'very_low',
            'desktop_enabled' => true,
            'mobile_enabled' => true,
        ];
    @endphp
    <div id="fmSankrantiOptionsCard" class="fm-ny-card {{ $selectedFest['preset_key'] === 'makar_sankranti' ? '' : 'd-none' }}">
        <div class="fm-elements-head">
            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="#F07800" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polygon points="12 2 22 12 12 22 2 12 12 2"/>
                <line x1="12" y1="2" x2="12" y2="22"/>
            </svg>
            <h6 class="fm-elements-title">Makar Sankranti Kite &amp; Placement Settings</h6>
        </div>

        <div class="fm-ny-grid">
            <div class="fm-ny-field">
                <label for="fmMsKiteMode">Kite Animation Mode</label>
                <select id="fmMsKiteMode" class="form-select form-select-sm">
                    <option value="static" {{ ($msExtra['kite_mode'] ?? 'static') === 'static' ? 'selected' : '' }}>Static Kites (Default)</option>
                    <option value="subtle" {{ ($msExtra['kite_mode'] ?? '') === 'subtle' ? 'selected' : '' }}>Subtle Kite Movement</option>
                </select>
            </div>

            <div class="fm-ny-field">
                <label for="fmMsDesktopQty">Desktop Kite Quantity</label>
                <select id="fmMsDesktopQty" class="form-select form-select-sm">
                    <option value="very_low" {{ ($msExtra['desktop_kite_quantity'] ?? '') === 'very_low' ? 'selected' : '' }}>Very Low</option>
                    <option value="low" {{ ($msExtra['desktop_kite_quantity'] ?? 'low') === 'low' ? 'selected' : '' }}>Low (Default)</option>
                    <option value="medium" {{ ($msExtra['desktop_kite_quantity'] ?? '') === 'medium' ? 'selected' : '' }}>Medium</option>
                </select>
            </div>

            <div class="fm-ny-field">
                <label for="fmMsMobileQty">Mobile Kite Quantity</label>
                <select id="fmMsMobileQty" class="form-select form-select-sm">
                    <option value="very_low" {{ ($msExtra['mobile_kite_quantity'] ?? 'very_low') === 'very_low' ? 'selected' : '' }}>Very Low (Default)</option>
                    <option value="low" {{ ($msExtra['mobile_kite_quantity'] ?? '') === 'low' ? 'selected' : '' }}>Low</option>
                    <option value="medium" {{ ($msExtra['mobile_kite_quantity'] ?? '') === 'medium' ? 'selected' : '' }}>Medium</option>
                </select>
            </div>
        </div>

        <div class="fm-ny-switches">
            <div class="fm-ny-switch-item">
                <label class="fm-switch" aria-label="Enable Kite Movement">
                    <input type="checkbox" id="fmMsKiteMovement" {{ !empty($msExtra['kite_movement']) ? 'checked' : '' }}>
                    <span class="fm-switch-slider"></span>
                </label>
                <div>
                    <div class="fm-element-title">Enable Kite Movement</div>
                    <p class="fm-element-desc">OFF keeps kites fixed; ON adds subtle local sway on desktop only</p>
                </div>
            </div>

            <div class="fm-ny-switch-item">
                <label class="fm-switch" aria-label="Desktop Kite Visibility">
                    <input type="checkbox" id="fmMsDesktopEnabled" {{ ($msExtra['desktop_enabled'] ?? true) ? 'checked' : '' }}>
                    <span class="fm-switch-slider"></span>
                </label>
                <div>
                    <div class="fm-element-title">Desktop Kite Visibility</div>
                    <p class="fm-element-desc">Show decorative outer-edge kites on desktop</p>
                </div>
            </div>

            <div class="fm-ny-switch-item">
                <label class="fm-switch" aria-label="Mobile Kite Visibility">
                    <input type="checkbox" id="fmMsMobileEnabled" {{ ($msExtra['mobile_enabled'] ?? true) ? 'checked' : '' }}>
                    <span class="fm-switch-slider"></span>
                </label>
                <div>
                    <div class="fm-element-title">Mobile Kite Visibility</div>
                    <p class="fm-element-desc">Show 1–2 small corner kites on mobile</p>
                </div>
            </div>
        </div>
    </div>

    {{-- H. RAKSHA BANDHAN STATIC RAKHI SETTINGS --}}
    @php
        $rbExtra = $managerCatalog['raksha_bandhan']['extra'] ?? [
            'rakhi_display' => 'static',
            'flying_rakhi_animation' => false,
            'rakhi_quantity' => 'low',
            'rakhi_size' => 'small',
            'rakhi_visibility' => 'subtle',
            'desktop_enabled' => true,
            'mobile_enabled' => true,
        ];
    @endphp
    <div id="fmRakhiOptionsCard" class="fm-ny-card {{ $selectedFest['preset_key'] === 'raksha_bandhan' ? '' : 'd-none' }}">
        <div class="fm-elements-head">
            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="#F07800" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="6"/><path d="M2 12h4"/><path d="M18 12h4"/>
            </svg>
            <h6 class="fm-elements-title">Raksha Bandhan Display &amp; Placement Settings</h6>
        </div>

        <div class="fm-ny-grid">
            <div class="fm-ny-field">
                <label for="fmRbDisplay">Rakhi Display</label>
                <select id="fmRbDisplay" class="form-select form-select-sm">
                    <option value="static" {{ ($rbExtra['rakhi_display'] ?? 'static') === 'static' ? 'selected' : '' }}>Static (Default)</option>
                    <option value="floating" {{ ($rbExtra['rakhi_display'] ?? '') === 'floating' ? 'selected' : '' }}>Subtle Motion</option>
                </select>
            </div>

            <div class="fm-ny-field">
                <label for="fmRbQuantity">Rakhi Quantity</label>
                <select id="fmRbQuantity" class="form-select form-select-sm">
                    <option value="very_low" {{ ($rbExtra['rakhi_quantity'] ?? '') === 'very_low' ? 'selected' : '' }}>Very Low</option>
                    <option value="low" {{ ($rbExtra['rakhi_quantity'] ?? 'low') === 'low' ? 'selected' : '' }}>Low (Default)</option>
                    <option value="medium" {{ ($rbExtra['rakhi_quantity'] ?? '') === 'medium' ? 'selected' : '' }}>Medium</option>
                </select>
            </div>

            <div class="fm-ny-field">
                <label for="fmRbSize">Rakhi Size</label>
                <select id="fmRbSize" class="form-select form-select-sm">
                    <option value="small" {{ ($rbExtra['rakhi_size'] ?? 'small') === 'small' ? 'selected' : '' }}>Small (Default)</option>
                    <option value="medium" {{ ($rbExtra['rakhi_size'] ?? '') === 'medium' ? 'selected' : '' }}>Medium</option>
                    <option value="large" {{ ($rbExtra['rakhi_size'] ?? '') === 'large' ? 'selected' : '' }}>Large</option>
                </select>
            </div>

            <div class="fm-ny-field">
                <label for="fmRbVisibility">Rakhi Visibility</label>
                <select id="fmRbVisibility" class="form-select form-select-sm">
                    <option value="subtle" {{ ($rbExtra['rakhi_visibility'] ?? 'subtle') === 'subtle' ? 'selected' : '' }}>Subtle (Default)</option>
                    <option value="balanced" {{ ($rbExtra['rakhi_visibility'] ?? '') === 'balanced' ? 'selected' : '' }}>Balanced</option>
                </select>
            </div>
        </div>

        <div class="fm-ny-switches">
            <div class="fm-ny-switch-item">
                <label class="fm-switch" aria-label="Flying Rakhi Animation">
                    <input type="checkbox" id="fmRbFlyingAnim" {{ !empty($rbExtra['flying_rakhi_animation']) ? 'checked' : '' }}>
                    <span class="fm-switch-slider"></span>
                </label>
                <div>
                    <div class="fm-element-title">Flying Rakhi Animation</div>
                    <p class="fm-element-desc">OFF keeps Rakhis static in outer corners</p>
                </div>
            </div>

            <div class="fm-ny-switch-item">
                <label class="fm-switch" aria-label="Desktop Rakhi Visibility">
                    <input type="checkbox" id="fmRbDesktopEnabled" {{ ($rbExtra['desktop_enabled'] ?? true) ? 'checked' : '' }}>
                    <span class="fm-switch-slider"></span>
                </label>
                <div>
                    <div class="fm-element-title">Desktop Rakhi Visibility</div>
                    <p class="fm-element-desc">Show 2–4 small corner Rakhis on desktop</p>
                </div>
            </div>

            <div class="fm-ny-switch-item">
                <label class="fm-switch" aria-label="Mobile Rakhi Visibility">
                    <input type="checkbox" id="fmRbMobileEnabled" {{ ($rbExtra['mobile_enabled'] ?? true) ? 'checked' : '' }}>
                    <span class="fm-switch-slider"></span>
                </label>
                <div>
                    <div class="fm-element-title">Mobile Rakhi Visibility</div>
                    <p class="fm-element-desc">Show 1–2 small corner Rakhis on mobile</p>
                </div>
            </div>
        </div>
    </div>

    {{-- E4. UNIFIED DYNAMIC FESTIVAL NAME BADGE SETTINGS (ALL FESTIVALS) --}}
    @php
        $badgeCfg = $selectedFest['badge'] ?? [
            'enabled' => true,
            'display_name' => $selectedFest['name'] ?? 'Festival',
            'greeting_text' => 'HAPPY ' . strtoupper($selectedFest['name'] ?? 'FESTIVAL'),
            'theme' => 'auto',
            'resolved_theme' => 'jisa_brand',
        ];
        $badgeOn = ($badgeCfg['enabled'] ?? true) !== false;
        $badgeResolvedTheme = $badgeCfg['resolved_theme'] ?? 'jisa_brand';
    @endphp
    <div class="fm-ny-card" id="fmBadgeCard">
        <div class="fm-elements-head">
            <div class="fm-elements-icon" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 2l2.9 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l7.1-1.01L12 2z"/>
                </svg>
            </div>
            <div>
                <h5 class="fm-elements-title">Homepage Festival Name Badge</h5>
            </div>
        </div>

        <div class="fm-ny-grid">
            <div class="fm-ny-field">
                <label for="fmBadgeDisplayName">Festival Display Name</label>
                <input type="text" class="fm-input" id="fmBadgeDisplayName" maxlength="60" value="{{ $badgeCfg['display_name'] ?? ($selectedFest['name'] ?? '') }}" placeholder="e.g., Diwali, New Year, Rakshabandhan">
            </div>

            <div class="fm-ny-field">
                <label for="fmBadgeGreeting">Badge Greeting Text</label>
                <input type="text" class="fm-input" id="fmBadgeGreeting" maxlength="70" value="{{ $badgeCfg['greeting_text'] ?? '' }}" placeholder="e.g., HAPPY DIWALI">
            </div>

            <div class="fm-ny-field">
                <label for="fmBadgeTheme">Badge Colour Theme</label>
                @php $bTheme = $badgeCfg['theme'] ?? 'auto'; @endphp
                <select class="fm-input" id="fmBadgeTheme">
                    <option value="auto" {{ $bTheme === 'auto' ? 'selected' : '' }}>Auto (Match Active Festival)</option>
                    <option value="christmas" {{ $bTheme === 'christmas' ? 'selected' : '' }}>Christmas (Red &amp; Green + Gold)</option>
                    <option value="new_year" {{ $bTheme === 'new_year' ? 'selected' : '' }}>New Year (Dark Espresso &amp; Gold)</option>
                    <option value="diwali" {{ $bTheme === 'diwali' ? 'selected' : '' }}>Diwali (Warm Amber &amp; Gold)</option>
                    <option value="raksha_bandhan" {{ $bTheme === 'raksha_bandhan' ? 'selected' : '' }}>Rakshabandhan (Crimson &amp; Pink + Gold)</option>
                    <option value="makar_sankranti" {{ $bTheme === 'makar_sankranti' ? 'selected' : '' }}>Makar Sankranti (Saffron &amp; Marigold)</option>
                    <option value="holi" {{ $bTheme === 'holi' ? 'selected' : '' }}>Holi (Pink, Purple &amp; Sky)</option>
                    <option value="navratri" {{ $bTheme === 'navratri' ? 'selected' : '' }}>Navratri (Red &amp; Saffron + Gold)</option>
                    <option value="janmashtami" {{ $bTheme === 'janmashtami' ? 'selected' : '' }}>Janmashtami (Peacock Blue &amp; Green)</option>
                    <option value="tricolour" {{ $bTheme === 'tricolour' ? 'selected' : '' }}>Republic / Independence Day (Tricolour)</option>
                    <option value="ganesh" {{ $bTheme === 'ganesh' ? 'selected' : '' }}>Ganesh Chaturthi (Saffron &amp; Red)</option>
                    <option value="dussehra" {{ $bTheme === 'dussehra' ? 'selected' : '' }}>Dussehra (Maroon &amp; Gold)</option>
                    <option value="vasant" {{ $bTheme === 'vasant' ? 'selected' : '' }}>Vasant Panchami (Mustard &amp; Saffron)</option>
                    <option value="shivratri" {{ $bTheme === 'shivratri' ? 'selected' : '' }}>Maha Shivratri (Midnight Indigo &amp; Gold)</option>
                    <option value="rathyatra" {{ $bTheme === 'rathyatra' ? 'selected' : '' }}>Rath Yatra (Saffron &amp; Royal Blue)</option>
                    <option value="bhaidooj" {{ $bTheme === 'bhaidooj' ? 'selected' : '' }}>Bhai Dooj (Vermilion &amp; Saffron)</option>
                    <option value="tulsivivah" {{ $bTheme === 'tulsivivah' ? 'selected' : '' }}>Tulsi Vivah (Leaf Green &amp; Crimson)</option>
                    <option value="jisa_brand" {{ $bTheme === 'jisa_brand' ? 'selected' : '' }}>Jisa Decor Brand (Orange &amp; Brown)</option>
                </select>
            </div>
        </div>

        <div class="fm-ny-switches">
            <div class="fm-ny-switch-item">
                <label class="fm-switch" aria-label="Show Festival Name Badge">
                    <input type="checkbox" id="fmBadgeEnabled" {{ $badgeOn ? 'checked' : '' }}>
                    <span class="fm-switch-slider"></span>
                </label>
                <div>
                    <div class="fm-element-title">Show Festival Name Badge</div>
                    <p class="fm-element-desc">Display the greeting pill above the homepage hero heading when active</p>
                </div>
            </div>
        </div>

        <div class="fm-badge-preview-wrap" id="fmBadgePreviewBox">
            <div class="fm-badge-preview-label">Live Homepage Placement Preview</div>
            <div class="fm-badge-preview-stage">
                <div id="fmBadgePreviewPill" class="fest-badge-pill fest-badge-pill--unified fest-badge-theme--{{ $badgeResolvedTheme }}{{ $badgeOn ? '' : ' d-none' }}">
                    <span class="fest-badge-star" aria-hidden="true">✦</span>
                    <span class="fest-badge-text" id="fmBadgePreviewText">{{ $badgeCfg['greeting_text'] ?? '' }}</span>
                </div>
                <div id="fmBadgePreviewOffNote" class="fm-badge-preview-disabled{{ $badgeOn ? ' d-none' : '' }}">Badge hidden — turn on "Show Festival Name Badge" to display it on the homepage.</div>
                <div class="fm-badge-preview-eyebrow">— JISA DECOR • SAINATH WOOD FURNITURE</div>
                <h6 class="fm-badge-preview-heading">Jisa Decor: Transforming Spaces with Timeless Elegance!</h6>
            </div>
        </div>
    </div>

    {{-- E5. GLOBAL ANIMATION & CONTENT PROTECTION CONTROLS (ALL FESTIVALS) --}}
    @php
        $gc = $globalControls ?? [
            'particle_density' => 'very_low',
            'animation_intensity' => 'very_low',
            'animation_speed' => 'slow',
            'show_decorations' => true,
            'decorative_motion' => 'static',
            'content_protection' => true,
            'allow_over_content' => false,
            'mobile_animation' => 'minimal',
            'reduce_motion_support' => true,
        ];
    @endphp
    <div class="fm-ny-card" id="fmGlobalCard">
        <div class="fm-elements-head">
            <div class="fm-elements-icon" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    <path d="m9 12 2 2 4-4"/>
                </svg>
            </div>
            <div>
                <h5 class="fm-elements-title">Global Animation &amp; Content Protection (All Festivals)</h5>
            </div>
        </div>

        <div class="fm-ny-grid">
            <div class="fm-ny-field">
                <label for="fmGlobalDensity">Particle Density (Default: Very Low)</label>
                <select class="fm-input" id="fmGlobalDensity">
                    <option value="very_low" {{ ($gc['particle_density'] ?? 'very_low') === 'very_low' ? 'selected' : '' }}>Very Low (Desktop 5 / Tablet 3 / Mobile 2)</option>
                    <option value="low" {{ ($gc['particle_density'] ?? '') === 'low' ? 'selected' : '' }}>Low (Desktop 6 / Tablet 4 / Mobile 2)</option>
                    <option value="medium" {{ ($gc['particle_density'] ?? '') === 'medium' ? 'selected' : '' }}>Medium (Desktop 8 / Tablet 5 / Mobile 3)</option>
                </select>
            </div>

            <div class="fm-ny-field">
                <label for="fmGlobalIntensity">Animation Intensity (Default: Very Low)</label>
                <select class="fm-input" id="fmGlobalIntensity">
                    <option value="very_low" {{ ($gc['animation_intensity'] ?? 'very_low') === 'very_low' ? 'selected' : '' }}>Very Low (Recommended — Softest Opacity)</option>
                    <option value="low" {{ ($gc['animation_intensity'] ?? '') === 'low' ? 'selected' : '' }}>Low (Balanced Soft Glow)</option>
                    <option value="medium" {{ ($gc['animation_intensity'] ?? '') === 'medium' ? 'selected' : '' }}>Medium (Clear Festive Accents)</option>
                </select>
            </div>

            <div class="fm-ny-field">
                <label for="fmGlobalSpeed">Animation Speed (Default: Slow)</label>
                <select class="fm-input" id="fmGlobalSpeed">
                    <option value="slow" {{ ($gc['animation_speed'] ?? 'slow') === 'slow' ? 'selected' : '' }}>Slow (Recommended — Smooth &amp; Calm)</option>
                    <option value="normal" {{ ($gc['animation_speed'] ?? '') === 'normal' ? 'selected' : '' }}>Normal (Standard Rhythm)</option>
                </select>
            </div>

            <div class="fm-ny-field">
                <label for="fmGlobalMobileMode">Mobile Animation</label>
                <select class="fm-input" id="fmGlobalMobileMode">
                    <option value="minimal" {{ ($gc['mobile_animation'] ?? 'minimal') === 'minimal' ? 'selected' : '' }}>Minimal (2–3 Edge Particles)</option>
                    <option value="off" {{ ($gc['mobile_animation'] ?? '') === 'off' ? 'selected' : '' }}>Off (Hide Stage Particles on Mobile)</option>
                </select>
            </div>

            <div class="fm-ny-field">
                <label for="fmGlobalDecoMotion">Decorative Elements Mode</label>
                <select class="fm-input" id="fmGlobalDecoMotion">
                    <option value="static" {{ ($gc['decorative_motion'] ?? 'static') === 'static' ? 'selected' : '' }}>Static (Recommended — Calm Corners)</option>
                    <option value="animated" {{ ($gc['decorative_motion'] ?? '') === 'animated' ? 'selected' : '' }}>Animated (Gentle Corner Motion)</option>
                </select>
            </div>
        </div>

        <div class="fm-ny-switches">
            <div class="fm-ny-switch-item">
                <label class="fm-switch" aria-label="Decorative Element Visibility">
                    <input type="checkbox" id="fmGlobalShowDecorations" {{ ($gc['show_decorations'] ?? true) ? 'checked' : '' }}>
                    <span class="fm-switch-slider"></span>
                </label>
                <div>
                    <div class="fm-element-title">Decorative Element Visibility</div>
                    <p class="fm-element-desc">Show or hide corner ornaments, nav lights &amp; garlands globally</p>
                </div>
            </div>

            <div class="fm-ny-switch-item">
                <label class="fm-switch" aria-label="Content Protection">
                    <input type="checkbox" id="fmGlobalContentProtection" {{ !empty($gc['content_protection']) ? 'checked' : '' }}>
                    <span class="fm-switch-slider"></span>
                </label>
                <div>
                    <div class="fm-element-title">Global Content Protection (Always ON)</div>
                    <p class="fm-element-desc">Keep animations strictly behind text, cards &amp; buttons</p>
                </div>
            </div>

            <div class="fm-ny-switch-item">
                <label class="fm-switch" aria-label="Allow Animation Over Content">
                    <input type="checkbox" id="fmGlobalAllowOver" {{ !empty($gc['allow_over_content']) ? 'checked' : '' }}>
                    <span class="fm-switch-slider"></span>
                </label>
                <div>
                    <div class="fm-element-title">Allow Animation Over Content</div>
                    <p class="fm-element-desc">OFF by default so animations never cover text or images</p>
                </div>
            </div>

            <div class="fm-ny-switch-item">
                <label class="fm-switch" aria-label="Reduce Motion Support">
                    <input type="checkbox" id="fmGlobalReduceMotion" {{ ($gc['reduce_motion_support'] ?? true) ? 'checked' : '' }}>
                    <span class="fm-switch-slider"></span>
                </label>
                <div>
                    <div class="fm-element-title">Reduce Motion Support</div>
                    <p class="fm-element-desc">Enabled — respects visitor reduced-motion preference</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const CSRF = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const SAVE_URL = "{{ route('admin.api.festivals.save') }}";
    const MONTHS = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

    let catalogState = @json($managerCatalog);
    let currentPreset = @json($selectedFest['preset_key']);

    const masterToggle = document.getElementById('fmMasterEnabled');
    const hiddenSelect = document.getElementById('fmFestivalSelect');
    const dropdownWrap = document.getElementById('fmFestivalDropdown');
    const dropdownBtn = document.getElementById('fmFestivalDropdownBtn');
    const dropdownMenu = document.getElementById('fmFestivalMenu');
    const selectedIconEl = document.getElementById('fmSelectedIcon');
    const selectedNameEl = document.getElementById('fmSelectedName');

    const startInput = document.getElementById('fmStartDate');
    const endInput = document.getElementById('fmEndDate');
    const startBox = document.getElementById('fmStartDateBox');
    const endBox = document.getElementById('fmEndDateBox');
    const startDisplay = document.getElementById('fmStartDateDisplay');
    const endDisplay = document.getElementById('fmEndDateDisplay');

    const elementsListEl = document.getElementById('fmElementsList');
    const nyCardEl = document.getElementById('fmNewYearOptionsCard');
    const nyParticleQtyEl = document.getElementById('fmNyParticleQty');
    const nyFwIntensityEl = document.getElementById('fmNyFwIntensity');
    const nyFwFreqEl = document.getElementById('fmNyFwFreq');
    const nyMobileDecoEl = document.getElementById('fmNyMobileDeco');
    const nySideDecoEl = document.getElementById('fmNySideDeco');
    const nyLeftDecoEl = document.getElementById('fmNyLeftDeco');
    const nyRightDecoEl = document.getElementById('fmNyRightDeco');
    const nyPartySymbolsEl = document.getElementById('fmNyPartySymbols');
    const nyFireworksToggleEl = document.getElementById('fmNyFireworksToggle');
    const nyBadgeToggleEl = document.getElementById('fmNyBadgeToggle');
    const nySpeedEl = document.getElementById('fmNySpeed');
    const nyOpacityEl = document.getElementById('fmNyOpacity');
    const nyOpacityValEl = document.getElementById('fmNyOpacityVal');
    const nyMsgPosEl = document.getElementById('fmNyMsgPos');
    const nyCountdownTargetEl = document.getElementById('fmNyCountdownTarget');
    const nyMsgTitleEl = document.getElementById('fmNyMsgTitle');
    const nyMsgSubEl = document.getElementById('fmNyMsgSub');
    const nyMsgGujEl = document.getElementById('fmNyMsgGuj');
    const nyDesktopEl = document.getElementById('fmNyDesktopEnabled');
    const nyMobileEl = document.getElementById('fmNyMobileEnabled');
    const nyShowGujEl = document.getElementById('fmNyShowGujarati');
    const msCardEl = document.getElementById('fmSankrantiOptionsCard');
    const msKiteModeEl = document.getElementById('fmMsKiteMode');
    const msDesktopQtyEl = document.getElementById('fmMsDesktopQty');
    const msMobileQtyEl = document.getElementById('fmMsMobileQty');
    const msKiteMovementEl = document.getElementById('fmMsKiteMovement');
    const msDesktopEl = document.getElementById('fmMsDesktopEnabled');
    const msMobileEl = document.getElementById('fmMsMobileEnabled');
    const rbCardEl = document.getElementById('fmRakhiOptionsCard');
    const rbDisplayEl = document.getElementById('fmRbDisplay');
    const rbQtyEl = document.getElementById('fmRbQuantity');
    const rbSizeEl = document.getElementById('fmRbSize');
    const rbVisEl = document.getElementById('fmRbVisibility');
    const rbFlyingEl = document.getElementById('fmRbFlyingAnim');
    const rbDesktopEl = document.getElementById('fmRbDesktopEnabled');
    const rbMobileEl = document.getElementById('fmRbMobileEnabled');
    const badgeCardEl = document.getElementById('fmBadgeCard');
    const badgeEnabledEl = document.getElementById('fmBadgeEnabled');
    const badgeDisplayNameEl = document.getElementById('fmBadgeDisplayName');
    const badgeGreetingEl = document.getElementById('fmBadgeGreeting');
    const badgeThemeEl = document.getElementById('fmBadgeTheme');
    const badgePreviewPillEl = document.getElementById('fmBadgePreviewPill');
    const badgePreviewTextEl = document.getElementById('fmBadgePreviewText');
    const badgePreviewOffNoteEl = document.getElementById('fmBadgePreviewOffNote');
    const globalDensityEl = document.getElementById('fmGlobalDensity');
    const globalIntensityEl = document.getElementById('fmGlobalIntensity');
    const globalSpeedEl = document.getElementById('fmGlobalSpeed');
    const globalMobileModeEl = document.getElementById('fmGlobalMobileMode');
    const globalDecoMotionEl = document.getElementById('fmGlobalDecoMotion');
    const globalShowDecorationsEl = document.getElementById('fmGlobalShowDecorations');
    const globalContentProtEl = document.getElementById('fmGlobalContentProtection');
    const globalAllowOverEl = document.getElementById('fmGlobalAllowOver');
    const globalReduceMotionEl = document.getElementById('fmGlobalReduceMotion');
    const saveBtn = document.getElementById('btnFmSaveSettings');
    const saveLabel = document.getElementById('btnFmSaveLabel');
    const feedbackBox = document.getElementById('fmFeedbackBox');
    const feedbackText = document.getElementById('fmFeedbackText');

    function escapeHtml(str) {
        return String(str || '').replace(/[&<>"']/g, (m) => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
        }[m]));
    }

    function formatDisplayDate(ymd) {
        if (!ymd || !/^\d{4}-\d{2}-\d{2}$/.test(ymd)) {
            return 'Select date';
        }
        const [y, m, d] = ymd.split('-');
        const monthIdx = parseInt(m, 10) - 1;
        return `${d} ${MONTHS[monthIdx] || m} ${y}`;
    }

    function showFeedback(type, message) {
        feedbackBox.className = `fm-feedback is-visible ${type === 'error' ? 'is-error' : 'is-success'}`;
        feedbackText.textContent = message;
    }

    function hideFeedback() {
        feedbackBox.className = 'fm-feedback';
        feedbackText.textContent = '';
        startBox.classList.remove('is-invalid');
        endBox.classList.remove('is-invalid');
    }

    function readNewYearExtraFromDOM() {
        return {
            particle_quantity: nyParticleQtyEl ? nyParticleQtyEl.value : 'very_low',
            fireworks_intensity: nyFwIntensityEl ? nyFwIntensityEl.value : 'very_low',
            fireworks_frequency: nyFwFreqEl ? nyFwFreqEl.value : 'occasional',
            side_decorations: nySideDecoEl ? nySideDecoEl.checked : true,
            left_decorations: nyLeftDecoEl ? nyLeftDecoEl.checked : true,
            right_decorations: nyRightDecoEl ? nyRightDecoEl.checked : true,
            party_symbols: nyPartySymbolsEl ? nyPartySymbolsEl.checked : true,
            mobile_decorations: nyMobileDecoEl ? nyMobileDecoEl.value : 'minimal',
            speed: nySpeedEl ? nySpeedEl.value : 'slow',
            animation_opacity: nyOpacityEl ? parseFloat(nyOpacityEl.value) : 0.45,
            message_position: nyMsgPosEl ? nyMsgPosEl.value : 'footer',
            countdown_target: nyCountdownTargetEl ? nyCountdownTargetEl.value.trim() : '',
            message_title: nyMsgTitleEl ? nyMsgTitleEl.value.trim() : 'HAPPY NEW YEAR 2027',
            message_subtitle: nyMsgSubEl ? nyMsgSubEl.value.trim() : '',
            message_gujarati: nyMsgGujEl ? nyMsgGujEl.value.trim() : '',
            desktop_enabled: nyDesktopEl ? nyDesktopEl.checked : true,
            mobile_enabled: nyMobileEl ? nyMobileEl.checked : true,
            show_gujarati: nyShowGujEl ? nyShowGujEl.checked : true
        };
    }

    function readSankrantiExtraFromDOM() {
        return {
            kite_mode: msKiteModeEl ? msKiteModeEl.value : 'static',
            kite_movement: msKiteMovementEl ? msKiteMovementEl.checked : false,
            desktop_kite_quantity: msDesktopQtyEl ? msDesktopQtyEl.value : 'low',
            mobile_kite_quantity: msMobileQtyEl ? msMobileQtyEl.value : 'very_low',
            desktop_enabled: msDesktopEl ? msDesktopEl.checked : true,
            mobile_enabled: msMobileEl ? msMobileEl.checked : true
        };
    }

    function readRakhiExtraFromDOM() {
        return {
            rakhi_display: rbDisplayEl ? rbDisplayEl.value : 'static',
            flying_rakhi_animation: rbFlyingEl ? rbFlyingEl.checked : false,
            rakhi_quantity: rbQtyEl ? rbQtyEl.value : 'low',
            rakhi_size: rbSizeEl ? rbSizeEl.value : 'small',
            rakhi_visibility: rbVisEl ? rbVisEl.value : 'subtle',
            desktop_enabled: rbDesktopEl ? rbDesktopEl.checked : true,
            mobile_enabled: rbMobileEl ? rbMobileEl.checked : true
        };
    }

    const PRESET_BADGE_THEMES = {
        christmas: 'christmas',
        new_year: 'new_year',
        diwali: 'diwali',
        raksha_bandhan: 'raksha_bandhan',
        makar_sankranti: 'makar_sankranti',
        holi: 'holi',
        independence_day: 'tricolour',
        republic_day: 'tricolour',
        krishna_janmashtami: 'janmashtami',
        navratri: 'navratri',
        ganesh_chaturthi: 'ganesh',
        dussehra: 'dussehra',
        vasant_panchami: 'vasant',
        maha_shivratri: 'shivratri',
        rath_yatra: 'rathyatra',
        bhai_dooj: 'bhaidooj',
        tulsi_vivah: 'tulsivivah'
    };

    function resolveBadgeTheme(presetKey, selectedTheme) {
        if (selectedTheme && selectedTheme !== 'auto') {
            return selectedTheme;
        }
        return PRESET_BADGE_THEMES[presetKey] || 'jisa_brand';
    }

    function readGlobalControlsFromDOM() {
        const allowOver = globalAllowOverEl ? globalAllowOverEl.checked : false;
        const protect = !allowOver ? true : (globalContentProtEl ? globalContentProtEl.checked : true);
        return {
            particle_density: globalDensityEl ? globalDensityEl.value : 'very_low',
            animation_intensity: globalIntensityEl ? globalIntensityEl.value : 'very_low',
            animation_speed: globalSpeedEl ? globalSpeedEl.value : 'slow',
            show_decorations: globalShowDecorationsEl ? globalShowDecorationsEl.checked : true,
            decorative_motion: globalDecoMotionEl ? globalDecoMotionEl.value : 'static',
            content_protection: protect,
            allow_over_content: allowOver,
            mobile_animation: globalMobileModeEl ? globalMobileModeEl.value : 'minimal',
            reduce_motion_support: globalReduceMotionEl ? globalReduceMotionEl.checked : true
        };
    }

    function syncGlobalControlsIntoUI(gc) {
        if (!gc) return;
        if (globalDensityEl) globalDensityEl.value = gc.particle_density || 'very_low';
        if (globalIntensityEl) globalIntensityEl.value = gc.animation_intensity || 'very_low';
        if (globalSpeedEl) globalSpeedEl.value = gc.animation_speed || 'slow';
        if (globalShowDecorationsEl) globalShowDecorationsEl.checked = gc.show_decorations !== false;
        if (globalDecoMotionEl) globalDecoMotionEl.value = gc.decorative_motion || 'static';
        if (globalMobileModeEl) globalMobileModeEl.value = gc.mobile_animation || 'minimal';
        if (globalAllowOverEl) globalAllowOverEl.checked = Boolean(gc.allow_over_content);
        if (globalContentProtEl) globalContentProtEl.checked = !Boolean(gc.allow_over_content) || Boolean(gc.content_protection);
        if (globalReduceMotionEl) globalReduceMotionEl.checked = gc.reduce_motion_support !== false;
    }

    if (globalContentProtEl && globalAllowOverEl) {
        const enforceProtSwitch = () => {
            if (!globalAllowOverEl.checked) {
                globalContentProtEl.checked = true;
            }
        };
        globalContentProtEl.addEventListener('change', enforceProtSwitch);
        globalAllowOverEl.addEventListener('change', enforceProtSwitch);
    }

    function readBadgeFromDOM() {
        const festName = (catalogState[currentPreset] && catalogState[currentPreset].name) || 'Festival';
        const displayName = (badgeDisplayNameEl ? badgeDisplayNameEl.value.trim() : '') || festName;
        const rawGreeting = badgeGreetingEl ? badgeGreetingEl.value.trim() : '';
        const greetingText = rawGreeting || (`HAPPY ${displayName.toUpperCase()}`);
        const theme = badgeThemeEl ? badgeThemeEl.value : 'auto';
        return {
            enabled: badgeEnabledEl ? badgeEnabledEl.checked : true,
            display_name: displayName,
            greeting_text: greetingText,
            theme: theme,
            resolved_theme: resolveBadgeTheme(currentPreset, theme)
        };
    }

    function updateBadgePreview() {
        if (!badgePreviewPillEl || !badgePreviewTextEl) return;
        const badge = readBadgeFromDOM();
        badgePreviewPillEl.className = `fest-badge-pill fest-badge-pill--unified fest-badge-theme--${badge.resolved_theme}`;
        badgePreviewPillEl.classList.toggle('d-none', !badge.enabled);
        if (badgePreviewOffNoteEl) {
            badgePreviewOffNoteEl.classList.toggle('d-none', badge.enabled);
        }
        badgePreviewTextEl.textContent = badge.greeting_text;
    }

    function snapshotCurrentDraftIntoState() {
        const current = catalogState[currentPreset];
        if (!current) return;
        current.enabled = masterToggle.checked;
        current.start_date = startInput.value;
        current.end_date = endInput.value;

        const toggles = {};
        document.querySelectorAll('.js-fm-element-toggle').forEach((cb) => {
            toggles[cb.dataset.elementKey] = cb.checked;
        });
        current.elements.forEach((el) => {
            if (Object.prototype.hasOwnProperty.call(toggles, el.key)) {
                el.enabled = toggles[el.key];
            }
        });
        if (currentPreset === 'new_year') {
            current.extra = readNewYearExtraFromDOM();
        } else if (currentPreset === 'makar_sankranti') {
            current.extra = readSankrantiExtraFromDOM();
        } else if (currentPreset === 'raksha_bandhan') {
            current.extra = readRakhiExtraFromDOM();
        }
        current.badge = readBadgeFromDOM();
    }

    function renderElementsRows(elements) {
        if (currentPreset === 'none') {
            elementsListEl.innerHTML = '<div class="fm-none-notice"><strong>NONE is active:</strong> All festival animations, particles, decorative corners, nav lights, footer scenes, and the homepage festival name badge are completely disabled until you select another festival.</div>';
            return;
        }
        elementsListEl.innerHTML = elements.map((el) => `
            <div class="fm-element-row">
                <label class="fm-switch" aria-label="${escapeHtml(el.title)}">
                    <input
                        type="checkbox"
                        class="js-fm-element-toggle"
                        data-element-key="${escapeHtml(el.key)}"
                        ${el.enabled ? 'checked' : ''}
                    >
                    <span class="fm-switch-slider"></span>
                </label>
                <div>
                    <div class="fm-element-title">${escapeHtml(el.title)}</div>
                    <p class="fm-element-desc">${escapeHtml(el.desc)}</p>
                </div>
            </div>
        `).join('');
    }

    function loadFestivalIntoUI(presetKey) {
        const data = catalogState[presetKey];
        if (!data) return;

        currentPreset = presetKey;
        const isNone = presetKey === 'none';
        hiddenSelect.value = presetKey;
        selectedIconEl.textContent = data.icon || '✨';
        selectedNameEl.textContent = data.name;

        dropdownMenu.querySelectorAll('.fm-select-option').forEach((opt) => {
            const match = opt.dataset.preset === presetKey;
            opt.classList.toggle('is-selected', match);
            opt.setAttribute('aria-selected', match ? 'true' : 'false');
        });

        masterToggle.checked = isNone ? false : Boolean(data.enabled);
        masterToggle.disabled = isNone;

        startInput.value = isNone ? '' : (data.start_date || '');
        endInput.value = isNone ? '' : (data.end_date || '');
        startInput.disabled = isNone;
        endInput.disabled = isNone;
        startBox.classList.toggle('is-disabled', isNone);
        endBox.classList.toggle('is-disabled', isNone);
        startDisplay.textContent = isNone ? 'Not required' : formatDisplayDate(startInput.value);
        endDisplay.textContent = isNone ? 'Not required' : formatDisplayDate(endInput.value);

        renderElementsRows(data.elements || []);

        if (badgeCardEl) {
            badgeCardEl.classList.toggle('d-none', isNone);
        }

        if (nyCardEl) {
            const isNy = presetKey === 'new_year';
            nyCardEl.classList.toggle('d-none', !isNy);
            if (isNy && data.extra) {
                const ex = data.extra;
                if (nyParticleQtyEl) nyParticleQtyEl.value = (ex.particle_quantity === 'low') ? 'low' : 'very_low';
                if (nyFwIntensityEl) nyFwIntensityEl.value = ex.fireworks_intensity || 'very_low';
                if (nyFwFreqEl) nyFwFreqEl.value = (ex.fireworks_frequency === 'normal' || ex.fireworks_frequency === 'low' || ex.fireworks_frequency === 'medium') ? 'normal' : 'occasional';
                if (nyMobileDecoEl) nyMobileDecoEl.value = ex.mobile_decorations || 'minimal';
                if (nySideDecoEl) nySideDecoEl.checked = ex.side_decorations !== false;
                if (nyLeftDecoEl) nyLeftDecoEl.checked = ex.left_decorations !== false;
                if (nyRightDecoEl) nyRightDecoEl.checked = ex.right_decorations !== false;
                if (nyPartySymbolsEl) nyPartySymbolsEl.checked = ex.party_symbols !== false;
                if (nySpeedEl) nySpeedEl.value = ex.speed || 'slow';
                if (nyOpacityEl) {
                    nyOpacityEl.value = ex.animation_opacity ?? 0.45;
                    if (nyOpacityValEl) nyOpacityValEl.textContent = `${Math.round(Number(nyOpacityEl.value) * 100)}%`;
                }
                if (nyMsgPosEl) nyMsgPosEl.value = ex.message_position || 'footer';
                if (nyCountdownTargetEl) nyCountdownTargetEl.value = ex.countdown_target || '';
                if (nyMsgTitleEl) nyMsgTitleEl.value = ex.message_title || 'HAPPY NEW YEAR 2027';
                if (nyMsgSubEl) nyMsgSubEl.value = ex.message_subtitle || '';
                if (nyMsgGujEl) nyMsgGujEl.value = ex.message_gujarati || '';
                if (nyDesktopEl) nyDesktopEl.checked = ex.desktop_enabled !== false;
                if (nyMobileEl) nyMobileEl.checked = ex.mobile_enabled !== false;
                if (nyShowGujEl) nyShowGujEl.checked = ex.show_gujarati !== false;
                if (nyFireworksToggleEl) {
                    const fwEl = (data.elements || []).find((it) => it.key === 'fireworks');
                    nyFireworksToggleEl.checked = fwEl ? Boolean(fwEl.enabled) : true;
                }
                if (nyBadgeToggleEl) {
                    nyBadgeToggleEl.checked = (data.badge && data.badge.enabled !== false);
                }
            }
        }

        if (msCardEl) {
            const isMs = presetKey === 'makar_sankranti';
            msCardEl.classList.toggle('d-none', !isMs);
            if (isMs && data.extra) {
                const ms = data.extra;
                if (msKiteModeEl) msKiteModeEl.value = ms.kite_mode || 'static';
                if (msDesktopQtyEl) msDesktopQtyEl.value = ms.desktop_kite_quantity || 'low';
                if (msMobileQtyEl) msMobileQtyEl.value = ms.mobile_kite_quantity || 'very_low';
                if (msKiteMovementEl) msKiteMovementEl.checked = Boolean(ms.kite_movement);
                if (msDesktopEl) msDesktopEl.checked = ms.desktop_enabled !== false;
                if (msMobileEl) msMobileEl.checked = ms.mobile_enabled !== false;
            }
        }

        if (rbCardEl) {
            const isRb = presetKey === 'raksha_bandhan';
            rbCardEl.classList.toggle('d-none', !isRb);
            if (isRb && data.extra) {
                const rb = data.extra;
                if (rbDisplayEl) rbDisplayEl.value = rb.rakhi_display || 'static';
                if (rbQtyEl) rbQtyEl.value = rb.rakhi_quantity || 'low';
                if (rbSizeEl) rbSizeEl.value = rb.rakhi_size || 'small';
                if (rbVisEl) rbVisEl.value = rb.rakhi_visibility || 'subtle';
                if (rbFlyingEl) rbFlyingEl.checked = Boolean(rb.flying_rakhi_animation);
                if (rbDesktopEl) rbDesktopEl.checked = rb.desktop_enabled !== false;
                if (rbMobileEl) rbMobileEl.checked = rb.mobile_enabled !== false;
            }
        }

        const badge = data.badge || {};
        if (badgeEnabledEl) badgeEnabledEl.checked = badge.enabled !== false;
        if (badgeDisplayNameEl) badgeDisplayNameEl.value = badge.display_name || data.name || '';
        if (badgeGreetingEl) badgeGreetingEl.value = badge.greeting_text || (`HAPPY ${(data.name || 'FESTIVAL').toUpperCase()}`);
        if (badgeThemeEl) badgeThemeEl.value = badge.theme || 'auto';
        updateBadgePreview();
    }

    if (nyFireworksToggleEl) {
        nyFireworksToggleEl.addEventListener('change', () => {
            const elCb = document.querySelector('.js-fm-element-toggle[data-element-key="fireworks"]');
            if (elCb) elCb.checked = nyFireworksToggleEl.checked;
        });
    }
    if (elementsListEl) {
        elementsListEl.addEventListener('change', (e) => {
            if (e.target && e.target.dataset && e.target.dataset.elementKey === 'fireworks' && nyFireworksToggleEl) {
                nyFireworksToggleEl.checked = e.target.checked;
            }
        });
    }
    if (nyBadgeToggleEl && badgeEnabledEl) {
        nyBadgeToggleEl.addEventListener('change', () => {
            badgeEnabledEl.checked = nyBadgeToggleEl.checked;
            updateBadgePreview();
        });
        badgeEnabledEl.addEventListener('change', () => {
            nyBadgeToggleEl.checked = badgeEnabledEl.checked;
        });
    }

    [badgeEnabledEl, badgeDisplayNameEl, badgeGreetingEl, badgeThemeEl].forEach((el) => {
        if (!el) return;
        el.addEventListener('input', updateBadgePreview);
        el.addEventListener('change', updateBadgePreview);
    });

    if (nyOpacityEl && nyOpacityValEl) {
        nyOpacityEl.addEventListener('input', () => {
            nyOpacityValEl.textContent = `${Math.round(Number(nyOpacityEl.value) * 100)}%`;
        });
    }

    // Dropdown open/close & selection
    dropdownBtn.addEventListener('click', () => {
        const isOpen = dropdownWrap.classList.toggle('is-open');
        dropdownBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });

    dropdownMenu.addEventListener('click', (e) => {
        const opt = e.target.closest('.fm-select-option');
        if (!opt) return;
        const nextPreset = opt.dataset.preset;
        dropdownWrap.classList.remove('is-open');
        dropdownBtn.setAttribute('aria-expanded', 'false');
        if (nextPreset && nextPreset !== currentPreset) {
            hideFeedback();
            snapshotCurrentDraftIntoState();
            loadFestivalIntoUI(nextPreset);
        }
    });

    hiddenSelect.addEventListener('change', (e) => {
        if (e.target.value && e.target.value !== currentPreset) {
            hideFeedback();
            snapshotCurrentDraftIntoState();
            loadFestivalIntoUI(e.target.value);
        }
    });

    document.addEventListener('click', (e) => {
        if (!dropdownWrap.contains(e.target)) {
            dropdownWrap.classList.remove('is-open');
            dropdownBtn.setAttribute('aria-expanded', 'false');
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            dropdownWrap.classList.remove('is-open');
            dropdownBtn.setAttribute('aria-expanded', 'false');
        }
    });

    // Date Picker Open & Live Formatting (DD MMM YYYY)
    [
        [startBox, startInput, startDisplay],
        [endBox, endInput, endDisplay]
    ].forEach(([box, input, display]) => {
        box.addEventListener('click', () => {
            if (typeof input.showPicker === 'function') {
                try { input.showPicker(); } catch (_) {}
            } else {
                input.focus();
            }
        });
        input.addEventListener('change', () => {
            display.textContent = formatDisplayDate(input.value);
            box.classList.remove('is-invalid');
        });
    });

    document.getElementById('fmFeedbackClose').addEventListener('click', hideFeedback);

    // Save Settings to Database
    saveBtn.addEventListener('click', async () => {
        hideFeedback();

        const isNone = currentPreset === 'none';
        const startDate = startInput.value.trim();
        const endDate = endInput.value.trim();

        if (!isNone) {
            if (!startDate) {
                startBox.classList.add('is-invalid');
                showFeedback('error', 'Please select a Start Date.');
                return;
            }
            if (!endDate) {
                endBox.classList.add('is-invalid');
                showFeedback('error', 'Please select an End Date.');
                return;
            }
            if (endDate < startDate) {
                endBox.classList.add('is-invalid');
                showFeedback('error', 'End date cannot be earlier than start date.');
                return;
            }
        }

        const elements = {};
        document.querySelectorAll('.js-fm-element-toggle').forEach((cb) => {
            elements[cb.dataset.elementKey] = cb.checked;
        });

        saveBtn.disabled = true;
        saveLabel.textContent = 'Saving...';

        try {
            const res = await fetch(SAVE_URL, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': CSRF
                },
                body: JSON.stringify({
                    preset_key: currentPreset,
                    enabled: isNone ? false : masterToggle.checked,
                    start_date: isNone ? null : startDate,
                    end_date: isNone ? null : endDate,
                    elements: elements,
                    extra: currentPreset === 'new_year'
                        ? readNewYearExtraFromDOM()
                        : (currentPreset === 'makar_sankranti'
                            ? readSankrantiExtraFromDOM()
                            : (currentPreset === 'raksha_bandhan' ? readRakhiExtraFromDOM() : null)),
                    badge: isNone ? { enabled: false } : readBadgeFromDOM(),
                    global_controls: readGlobalControlsFromDOM()
                })
            });

            const json = await res.json().catch(() => ({}));
            if (!res.ok) {
                const firstErr = json.errors
                    ? Object.values(json.errors).flat()[0]
                    : (json.message || 'Unable to save settings.');
                throw new Error(firstErr);
            }

            if (json.global_controls) {
                syncGlobalControlsIntoUI(json.global_controls);
            }

            if (json.catalog) {
                catalogState = json.catalog;
                loadFestivalIntoUI(currentPreset);
            }

            showFeedback('success', json.message || 'Settings saved successfully.');
        } catch (err) {
            showFeedback('error', err.message || 'Failed to save settings.');
        } finally {
            saveBtn.disabled = false;
            saveLabel.textContent = 'Save Settings';
        }
    });
})();
</script>
@endpush
