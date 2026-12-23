<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\FestivalService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class FestivalController extends Controller
{
    public function index(): View
    {
        $setting = FestivalService::getSettings();
        $activePayload = FestivalService::resolveActivePayload(true);
        $managerCatalog = FestivalService::getManagerCatalog($setting);
        $globalControls = FestivalService::getGlobalAnimationControls($setting);
        $isNoneActive = $setting->manual_override
            && (!$setting->activeFestival || $setting->activeFestival->preset_key === 'none' || !$setting->animations_enabled);
        $currentPreset = $isNoneActive ? 'none' : $setting->activeFestival?->preset_key;
        $initialPresetKey = ($currentPreset && isset($managerCatalog[$currentPreset])) ? $currentPreset : 'none';

        return view('admin.festivals.index', compact(
            'setting',
            'activePayload',
            'managerCatalog',
            'globalControls',
            'initialPresetKey'
        ));
    }

    public function saveManagerSettings(Request $request): JsonResponse
    {
        $validPresets = 'none,' . implode(',', array_keys(FestivalService::catalogDefinitions()));

        $data = $request->validate([
            'preset_key' => ['required', 'string', 'in:' . $validPresets],
            'enabled' => ['required', 'boolean'],
            'start_date' => ['nullable', 'required_unless:preset_key,none', 'date_format:Y-m-d'],
            'end_date' => ['nullable', 'required_unless:preset_key,none', 'date_format:Y-m-d', 'after_or_equal:start_date'],
            'elements' => ['nullable', 'array'],
            'elements.*' => ['boolean'],
            'extra' => ['nullable', 'array'],
            'extra.particle_quantity' => ['nullable', 'string', 'in:very_low,low,medium'],
            'extra.fireworks_intensity' => ['nullable', 'string', 'in:very_low,low,medium'],
            'extra.fireworks_frequency' => ['nullable', 'string', 'in:occasional,normal,very_low,low,medium'],
            'extra.side_decorations' => ['nullable', 'boolean'],
            'extra.left_decorations' => ['nullable', 'boolean'],
            'extra.right_decorations' => ['nullable', 'boolean'],
            'extra.party_symbols' => ['nullable', 'boolean'],
            'extra.mobile_decorations' => ['nullable', 'string', 'in:minimal,off'],
            'extra.speed' => ['nullable', 'string', 'in:slow,medium'],
            'extra.animation_opacity' => ['nullable', 'numeric', 'min:0.15', 'max:1'],
            'extra.message_position' => ['nullable', 'string', 'in:footer,hero,both'],
            'extra.message_title' => ['nullable', 'string', 'max:120'],
            'extra.message_subtitle' => ['nullable', 'string', 'max:200'],
            'extra.message_gujarati' => ['nullable', 'string', 'max:200'],
            'extra.show_gujarati' => ['nullable', 'boolean'],
            'extra.countdown_target' => ['nullable', 'string', 'max:40'],
            'extra.desktop_enabled' => ['nullable', 'boolean'],
            'extra.mobile_enabled' => ['nullable', 'boolean'],
            'extra.kite_mode' => ['nullable', 'string', 'in:static,subtle'],
            'extra.kite_movement' => ['nullable', 'boolean'],
            'extra.desktop_kite_quantity' => ['nullable', 'string', 'in:very_low,low,medium'],
            'extra.mobile_kite_quantity' => ['nullable', 'string', 'in:very_low,low,medium'],
            'extra.rakhi_display' => ['nullable', 'string', 'in:static,floating'],
            'extra.flying_rakhi_animation' => ['nullable', 'boolean'],
            'extra.rakhi_quantity' => ['nullable', 'string', 'in:very_low,low,medium'],
            'extra.rakhi_size' => ['nullable', 'string', 'in:small,medium,large'],
            'extra.rakhi_visibility' => ['nullable', 'string', 'in:subtle,balanced'],
            'badge' => ['nullable', 'array'],
            'badge.enabled' => ['nullable', 'boolean'],
            'badge.display_name' => ['nullable', 'string', 'max:80'],
            'badge.greeting_text' => ['nullable', 'string', 'max:100'],
            'badge.theme' => ['nullable', 'string', 'max:40'],
            'global_controls' => ['nullable', 'array'],
            'global_controls.particle_density' => ['nullable', 'string', 'in:very_low,low,medium'],
            'global_controls.animation_intensity' => ['nullable', 'string', 'in:very_low,low,medium'],
            'global_controls.animation_speed' => ['nullable', 'string', 'in:slow,normal'],
            'global_controls.show_decorations' => ['nullable', 'boolean'],
            'global_controls.decorative_motion' => ['nullable', 'string', 'in:static,animated'],
            'global_controls.content_protection' => ['nullable', 'boolean'],
            'global_controls.allow_over_content' => ['nullable', 'boolean'],
            'global_controls.mobile_animation' => ['nullable', 'string', 'in:minimal,off'],
            'global_controls.reduce_motion_support' => ['nullable', 'boolean'],
        ], [
            'preset_key.required' => 'Please select a festival.',
            'start_date.required' => 'Please select a Start Date.',
            'end_date.required' => 'Please select an End Date.',
            'end_date.after_or_equal' => 'End date cannot be earlier than start date.',
        ]);

        $res = FestivalService::saveManagerConfig(
            $data['preset_key'],
            (bool) $data['enabled'],
            (string) ($data['start_date'] ?? ''),
            (string) ($data['end_date'] ?? ''),
            $data['elements'] ?? [],
            Auth::id(),
            $data['extra'] ?? [],
            $data['badge'] ?? [],
            $data['global_controls'] ?? []
        );

        $festName = $res['catalog'][$data['preset_key']]['name'] ?? 'Festival';
        $message = $data['preset_key'] === 'none'
            ? 'All festival animations disabled cleanly (NONE active).'
            : "{$festName} settings & schedule saved cleanly.";

        return response()->json([
            'success' => true,
            'message' => $message,
            'catalog' => $res['catalog'],
            'active' => $res['active'],
            'global_controls' => $res['global_controls'],
            'saved_preset' => $data['preset_key'],
        ]);
    }

    public function listAll(): JsonResponse
    {
        $setting = FestivalService::getSettings();

        return response()->json([
            'settings' => $setting,
            'sankranti' => array_merge(FestivalService::defaultSankrantiSettings(), is_array($setting->sankranti_effects) ? $setting->sankranti_effects : []),
            'vasant_panchami' => array_merge(FestivalService::defaultVasantPanchamiSettings(), is_array($setting->vasant_panchami_effects) ? $setting->vasant_panchami_effects : []),
            'maha_shivratri' => array_merge(FestivalService::defaultMahaShivratriSettings(), is_array($setting->maha_shivratri_effects) ? $setting->maha_shivratri_effects : []),
            'holi' => array_merge(FestivalService::defaultHoliSettings(), is_array($setting->holi_effects) ? $setting->holi_effects : []),
            'rath_yatra' => array_merge(FestivalService::defaultRathYatraSettings(), is_array($setting->rath_yatra_effects) ? $setting->rath_yatra_effects : []),
            'raksha_bandhan' => array_merge(FestivalService::defaultRakshaBandhanSettings(), is_array($setting->raksha_bandhan_effects) ? $setting->raksha_bandhan_effects : []),
            'krishna_janmashtami' => array_merge(FestivalService::defaultJanmashtamiSettings(), is_array($setting->janmashtami_effects) ? $setting->janmashtami_effects : []),
            'ganesh_chaturthi' => array_merge(FestivalService::defaultGaneshChaturthiSettings(), is_array($setting->ganesh_chaturthi_effects) ? $setting->ganesh_chaturthi_effects : []),
            'navratri' => array_merge(FestivalService::defaultNavratriSettings(), is_array($setting->navratri_effects) ? $setting->navratri_effects : []),
            'dussehra' => array_merge(FestivalService::defaultDussehraSettings(), is_array($setting->dussehra_effects) ? $setting->dussehra_effects : []),
            'diwali' => array_merge(FestivalService::defaultDiwaliSettings(), is_array($setting->diwali_effects) ? $setting->diwali_effects : []),
            'bhai_dooj' => array_merge(FestivalService::defaultBhaiDoojSettings(), is_array($setting->bhai_dooj_effects) ? $setting->bhai_dooj_effects : []),
            'tulsi_vivah' => array_merge(FestivalService::defaultTulsiVivahSettings(), is_array($setting->tulsi_vivah_effects) ? $setting->tulsi_vivah_effects : []),
            'republic_day' => array_merge(FestivalService::defaultRepublicDaySettings(), is_array($setting->republic_day_effects) ? $setting->republic_day_effects : []),
            'independence_day' => array_merge(FestivalService::defaultIndependenceDaySettings(), is_array($setting->independence_day_effects) ? $setting->independence_day_effects : []),
            'new_year' => array_merge(FestivalService::defaultNewYearSettings(), is_array($setting->new_year_effects) ? $setting->new_year_effects : []),
            'catalog' => FestivalService::getManagerCatalog($setting),
            'active' => FestivalService::resolveActivePayload(true),
        ]);
    }

    public function applyLive(Request $request): JsonResponse
    {
        $validated = $this->validateChristmasSettings($request);
        $christmas = FestivalService::ensureChristmasSeeded();
        $setting = FestivalService::getSettings();

        $effects = [
            'snowfall' => (bool) ($validated['effects']['snowfall'] ?? false),
            'santa' => (bool) ($validated['effects']['santa'] ?? false),
            'tree' => (bool) ($validated['effects']['tree'] ?? false),
            'lights' => (bool) ($validated['effects']['lights'] ?? false),
            'floating_snowflakes' => (bool) ($validated['effects']['floating_snowflakes'] ?? false),
            'golden_stars' => (bool) ($validated['effects']['golden_stars'] ?? false),
            'gift_boxes' => (bool) ($validated['effects']['gift_boxes'] ?? false),
            'wreath' => (bool) ($validated['effects']['wreath'] ?? false),
            'sparkles' => (bool) ($validated['effects']['sparkles'] ?? false),
            'decorative_elements' => (bool) ($validated['effects']['decorative_elements'] ?? false),
            'santa_speed' => $validated['santa_speed'],
            'lights_speed' => $validated['lights_speed'],
            'sparkle_intensity' => $validated['sparkle_intensity'],
        ];

        $particleCount = match ($validated['particle_density']) {
            'low' => 14,
            'high' => 42,
            default => 26,
        };

        $setting->update([
            'active_festival_id' => $christmas->id,
            'manual_override' => true,
            'animations_enabled' => (bool) $validated['animations_enabled'],
            'animation_intensity' => $validated['animation_intensity'],
            'animation_speed' => $validated['animation_speed'],
            'particle_count' => $particleCount,
            'particle_density' => $validated['particle_density'],
            'desktop_enabled' => (bool) $validated['desktop_enabled'],
            'mobile_enabled' => (bool) $validated['mobile_enabled'],
            'show_decorations' => $effects['decorative_elements'],
            'effects' => $effects,
            'config_version' => ((int) $setting->config_version) + 1,
            'updated_by' => Auth::id(),
        ]);

        FestivalService::clearCache();

        return response()->json([
            'success' => true,
            'message' => $validated['animations_enabled']
                ? 'Christmas animations and selected effects applied to the live website!'
                : 'Christmas animations disabled across the live website.',
            'active' => FestivalService::resolveActivePayload(true),
        ]);
    }

    public function resetToDefault(): JsonResponse
    {
        $christmas = FestivalService::ensureChristmasSeeded();
        $setting = FestivalService::getSettings();
        $defaults = FestivalService::defaultChristmasEffects();

        $setting->update([
            'active_festival_id' => $christmas->id,
            'manual_override' => true,
            'animations_enabled' => true,
            'animation_intensity' => 'medium',
            'animation_speed' => 'medium',
            'particle_count' => 26,
            'particle_density' => 'medium',
            'animation_duration' => 12,
            'desktop_enabled' => true,
            'mobile_enabled' => true,
            'show_decorations' => true,
            'effects' => $defaults,
            'config_version' => ((int) $setting->config_version) + 1,
            'updated_by' => Auth::id(),
        ]);

        FestivalService::clearCache();

        return response()->json([
            'success' => true,
            'message' => 'Christmas animation settings reset to recommended defaults and applied.',
            'active' => FestivalService::resolveActivePayload(true),
        ]);
    }

    public function saveSankranti(Request $request): JsonResponse
    {
        $validated = $this->validateSankrantiSettings($request);
        $sankranti = FestivalService::ensureSankrantiSeeded();
        $setting = FestivalService::getSettings();

        $isCurrentlyActive = (int) $setting->active_festival_id === (int) $sankranti->id && (bool) $setting->animations_enabled;

        $setting->update([
            'sankranti_effects' => $validated,
            'config_version' => $isCurrentlyActive ? ((int) $setting->config_version) + 1 : (int) $setting->config_version,
            'updated_by' => Auth::id(),
        ]);

        FestivalService::clearCache();

        return response()->json([
            'success' => true,
            'message' => $isCurrentlyActive
                ? 'Makar Sankranti settings saved and updated on the live website!'
                : 'Makar Sankranti settings saved cleanly. Click "Apply to Live Website" when ready to activate.',
            'sankranti' => $validated,
            'active' => FestivalService::resolveActivePayload(true),
        ]);
    }

    public function applySankranti(Request $request): JsonResponse
    {
        $validated = $this->validateSankrantiSettings($request);
        $sankranti = FestivalService::ensureSankrantiSeeded();
        $setting = FestivalService::getSettings();

        $setting->update([
            'active_festival_id' => $sankranti->id,
            'manual_override' => true,
            'animations_enabled' => true,
            'sankranti_effects' => $validated,
            'config_version' => ((int) $setting->config_version) + 1,
            'updated_by' => Auth::id(),
        ]);

        FestivalService::clearCache();

        return response()->json([
            'success' => true,
            'message' => 'Makar Sankranti kites, Firki & Rooftop Boy animations are now LIVE across the website!',
            'sankranti' => $validated,
            'active' => FestivalService::resolveActivePayload(true),
        ]);
    }

    public function resetSankranti(): JsonResponse
    {
        $sankranti = FestivalService::ensureSankrantiSeeded();
        $setting = FestivalService::getSettings();
        $defaults = FestivalService::defaultSankrantiSettings();

        $isCurrentlyActive = (int) $setting->active_festival_id === (int) $sankranti->id && (bool) $setting->animations_enabled;

        $setting->update([
            'sankranti_effects' => $defaults,
            'config_version' => $isCurrentlyActive ? ((int) $setting->config_version) + 1 : (int) $setting->config_version,
            'updated_by' => Auth::id(),
        ]);

        FestivalService::clearCache();

        return response()->json([
            'success' => true,
            'message' => 'Makar Sankranti animation settings restored to recommended defaults.',
            'sankranti' => $defaults,
            'active' => FestivalService::resolveActivePayload(true),
        ]);
    }

    public function saveVasantPanchami(Request $request): JsonResponse
    {
        $validated = $this->validateVasantPanchamiSettings($request);
        $vp = FestivalService::ensureVasantPanchamiSeeded();
        $setting = FestivalService::getSettings();

        $isCurrentlyActive = (int) $setting->active_festival_id === (int) $vp->id && (bool) $setting->animations_enabled;

        $setting->update([
            'vasant_panchami_effects' => $validated,
            'config_version' => $isCurrentlyActive ? ((int) $setting->config_version) + 1 : (int) $setting->config_version,
            'updated_by' => Auth::id(),
        ]);

        FestivalService::clearCache();

        return response()->json([
            'success' => true,
            'message' => $isCurrentlyActive
                ? 'Vasant Panchami settings saved and updated on the live website!'
                : 'Vasant Panchami settings saved cleanly. Click "Apply to Live Website" when ready to activate.',
            'vasant_panchami' => $validated,
            'active' => FestivalService::resolveActivePayload(true),
        ]);
    }

    public function applyVasantPanchami(Request $request): JsonResponse
    {
        $validated = $this->validateVasantPanchamiSettings($request);
        $vp = FestivalService::ensureVasantPanchamiSeeded();
        $setting = FestivalService::getSettings();

        $setting->update([
            'active_festival_id' => $vp->id,
            'manual_override' => true,
            'animations_enabled' => (bool) $validated['enabled'],
            'vasant_panchami_effects' => $validated,
            'config_version' => ((int) $setting->config_version) + 1,
            'updated_by' => Auth::id(),
        ]);

        FestivalService::clearCache();

        return response()->json([
            'success' => true,
            'message' => $validated['enabled']
                ? 'Vasant Panchami floral, golden sparkle & Veena footer animations are now LIVE across the website!'
                : 'Vasant Panchami animation saved with master switch disabled.',
            'vasant_panchami' => $validated,
            'active' => FestivalService::resolveActivePayload(true),
        ]);
    }

    public function resetVasantPanchami(): JsonResponse
    {
        $vp = FestivalService::ensureVasantPanchamiSeeded();
        $setting = FestivalService::getSettings();
        $defaults = FestivalService::defaultVasantPanchamiSettings();

        $isCurrentlyActive = (int) $setting->active_festival_id === (int) $vp->id && (bool) $setting->animations_enabled;

        $setting->update([
            'vasant_panchami_effects' => $defaults,
            'config_version' => $isCurrentlyActive ? ((int) $setting->config_version) + 1 : (int) $setting->config_version,
            'updated_by' => Auth::id(),
        ]);

        FestivalService::clearCache();

        return response()->json([
            'success' => true,
            'message' => 'Vasant Panchami animation settings restored to recommended defaults.',
            'vasant_panchami' => $defaults,
            'active' => FestivalService::resolveActivePayload(true),
        ]);
    }

    public function saveMahaShivratri(Request $request): JsonResponse
    {
        $validated = $this->validateMahaShivratriSettings($request);
        $msv = FestivalService::ensureMahaShivratriSeeded();
        $setting = FestivalService::getSettings();

        $isCurrentlyActive = (int) $setting->active_festival_id === (int) $msv->id && (bool) $setting->animations_enabled;

        $setting->update([
            'maha_shivratri_effects' => $validated,
            'config_version' => $isCurrentlyActive ? ((int) $setting->config_version) + 1 : (int) $setting->config_version,
            'updated_by' => Auth::id(),
        ]);

        FestivalService::clearCache();

        return response()->json([
            'success' => true,
            'message' => $isCurrentlyActive
                ? 'Maha Shivratri settings saved and updated on the live website!'
                : 'Maha Shivratri settings saved cleanly. Click "Apply to Live Website" when ready to activate.',
            'maha_shivratri' => $validated,
            'active' => FestivalService::resolveActivePayload(true),
        ]);
    }

    public function applyMahaShivratri(Request $request): JsonResponse
    {
        $validated = $this->validateMahaShivratriSettings($request);
        $msv = FestivalService::ensureMahaShivratriSeeded();
        $setting = FestivalService::getSettings();

        $setting->update([
            'active_festival_id' => $msv->id,
            'manual_override' => true,
            'animations_enabled' => (bool) $validated['enabled'],
            'maha_shivratri_effects' => $validated,
            'config_version' => ((int) $setting->config_version) + 1,
            'updated_by' => Auth::id(),
        ]);

        FestivalService::clearCache();

        return response()->json([
            'success' => true,
            'message' => $validated['enabled']
                ? 'Maha Shivratri devotional animations and Himalayan footer scene are now LIVE across the website!'
                : 'Maha Shivratri settings saved with animation master toggle off.',
            'maha_shivratri' => $validated,
            'active' => FestivalService::resolveActivePayload(true),
        ]);
    }

    public function resetMahaShivratri(): JsonResponse
    {
        $msv = FestivalService::ensureMahaShivratriSeeded();
        $setting = FestivalService::getSettings();
        $defaults = FestivalService::defaultMahaShivratriSettings();

        $isCurrentlyActive = (int) $setting->active_festival_id === (int) $msv->id && (bool) $setting->animations_enabled;

        $setting->update([
            'maha_shivratri_effects' => $defaults,
            'config_version' => $isCurrentlyActive ? ((int) $setting->config_version) + 1 : (int) $setting->config_version,
            'updated_by' => Auth::id(),
        ]);

        FestivalService::clearCache();

        return response()->json([
            'success' => true,
            'message' => 'Maha Shivratri animation settings restored to recommended defaults.',
            'maha_shivratri' => $defaults,
            'active' => FestivalService::resolveActivePayload(true),
        ]);
    }

    public function saveHoli(Request $request): JsonResponse
    {
        $validated = $this->validateHoliSettings($request);
        $holi = FestivalService::ensureHoliSeeded();
        $setting = FestivalService::getSettings();

        $isCurrentlyActive = (int) $setting->active_festival_id === (int) $holi->id && (bool) $setting->animations_enabled;

        $setting->update([
            'holi_effects' => $validated,
            'config_version' => $isCurrentlyActive ? ((int) $setting->config_version) + 1 : (int) $setting->config_version,
            'updated_by' => Auth::id(),
        ]);

        FestivalService::clearCache();

        return response()->json([
            'success' => true,
            'message' => $isCurrentlyActive
                ? 'Holi settings saved and updated live on the website!'
                : 'Holi settings saved cleanly. Click "Apply to Live Website" when ready to activate.',
            'holi' => $validated,
            'active' => FestivalService::resolveActivePayload(true),
        ]);
    }

    public function applyHoli(Request $request): JsonResponse
    {
        $validated = $this->validateHoliSettings($request);
        $holi = FestivalService::ensureHoliSeeded();
        $setting = FestivalService::getSettings();

        $setting->update([
            'active_festival_id' => $holi->id,
            'manual_override' => true,
            'animations_enabled' => (bool) $validated['enabled'],
            'holi_effects' => $validated,
            'config_version' => ((int) $setting->config_version) + 1,
            'updated_by' => Auth::id(),
        ]);

        FestivalService::clearCache();

        return response()->json([
            'success' => true,
            'message' => $validated['enabled']
                ? 'Holi gulal clouds, color splashes, balloons & festive animations are now LIVE!'
                : 'Holi settings saved with animation master toggle off.',
            'holi' => $validated,
            'active' => FestivalService::resolveActivePayload(true),
        ]);
    }

    public function resetHoli(): JsonResponse
    {
        $holi = FestivalService::ensureHoliSeeded();
        $setting = FestivalService::getSettings();
        $defaults = FestivalService::defaultHoliSettings();

        $isCurrentlyActive = (int) $setting->active_festival_id === (int) $holi->id && (bool) $setting->animations_enabled;

        $setting->update([
            'holi_effects' => $defaults,
            'config_version' => $isCurrentlyActive ? ((int) $setting->config_version) + 1 : (int) $setting->config_version,
            'updated_by' => Auth::id(),
        ]);

        FestivalService::clearCache();

        return response()->json([
            'success' => true,
            'message' => 'Holi animation settings restored to recommended defaults.',
            'holi' => $defaults,
            'active' => FestivalService::resolveActivePayload(true),
        ]);
    }

    public function saveRathYatra(Request $request): JsonResponse
    {
        $validated = $this->validateRathYatraSettings($request);
        $ry = FestivalService::ensureRathYatraSeeded();
        $setting = FestivalService::getSettings();

        $isCurrentlyActive = (int) $setting->active_festival_id === (int) $ry->id && (bool) $setting->animations_enabled;

        $setting->update([
            'rath_yatra_effects' => $validated,
            'config_version' => $isCurrentlyActive ? ((int) $setting->config_version) + 1 : (int) $setting->config_version,
            'updated_by' => Auth::id(),
        ]);

        FestivalService::clearCache();

        return response()->json([
            'success' => true,
            'message' => $isCurrentlyActive
                ? 'Rath Yatra settings saved and updated live on the website!'
                : 'Rath Yatra settings saved cleanly. Click "Apply to Website" when ready to activate.',
            'rath_yatra' => $validated,
            'active' => FestivalService::resolveActivePayload(true),
        ]);
    }

    public function applyRathYatra(Request $request): JsonResponse
    {
        $validated = $this->validateRathYatraSettings($request);
        $ry = FestivalService::ensureRathYatraSeeded();
        $setting = FestivalService::getSettings();

        $setting->update([
            'active_festival_id' => $ry->id,
            'manual_override' => true,
            'animations_enabled' => (bool) $validated['enabled'],
            'rath_yatra_effects' => $validated,
            'config_version' => ((int) $setting->config_version) + 1,
            'updated_by' => Auth::id(),
        ]);

        FestivalService::clearCache();

        return response()->json([
            'success' => true,
            'message' => $validated['enabled']
                ? 'Sacred Rath Yatra chariot, Jagannath deities & flower petal animations are now LIVE!'
                : 'Rath Yatra settings saved with animation master toggle off.',
            'rath_yatra' => $validated,
            'active' => FestivalService::resolveActivePayload(true),
        ]);
    }

    public function resetRathYatra(): JsonResponse
    {
        $ry = FestivalService::ensureRathYatraSeeded();
        $setting = FestivalService::getSettings();
        $defaults = FestivalService::defaultRathYatraSettings();

        $isCurrentlyActive = (int) $setting->active_festival_id === (int) $ry->id && (bool) $setting->animations_enabled;

        $setting->update([
            'rath_yatra_effects' => $defaults,
            'config_version' => $isCurrentlyActive ? ((int) $setting->config_version) + 1 : (int) $setting->config_version,
            'updated_by' => Auth::id(),
        ]);

        FestivalService::clearCache();

        return response()->json([
            'success' => true,
            'message' => 'Rath Yatra animation settings restored to recommended defaults.',
            'rath_yatra' => $defaults,
            'active' => FestivalService::resolveActivePayload(true),
        ]);
    }

    public function saveRakshaBandhan(Request $request): JsonResponse
    {
        $validated = $this->validateRakshaBandhanSettings($request);
        $rb = FestivalService::ensureRakshaBandhanSeeded();
        $setting = FestivalService::getSettings();

        $isCurrentlyActive = (int) $setting->active_festival_id === (int) $rb->id && (bool) $setting->animations_enabled;

        $setting->update([
            'raksha_bandhan_effects' => $validated,
            'config_version' => $isCurrentlyActive ? ((int) $setting->config_version) + 1 : (int) $setting->config_version,
            'updated_by' => Auth::id(),
        ]);

        FestivalService::clearCache();

        return response()->json([
            'success' => true,
            'message' => $isCurrentlyActive
                ? 'Raksha Bandhan settings saved and updated live on the website!'
                : 'Raksha Bandhan settings saved cleanly. Click "Apply to Website" when ready to activate.',
            'raksha_bandhan' => $validated,
            'active' => FestivalService::resolveActivePayload(true),
        ]);
    }

    public function applyRakshaBandhan(Request $request): JsonResponse
    {
        $validated = $this->validateRakshaBandhanSettings($request);
        $rb = FestivalService::ensureRakshaBandhanSeeded();
        $setting = FestivalService::getSettings();

        $setting->update([
            'active_festival_id' => $rb->id,
            'manual_override' => true,
            'animations_enabled' => (bool) $validated['enabled'],
            'raksha_bandhan_effects' => $validated,
            'config_version' => ((int) $setting->config_version) + 1,
            'updated_by' => Auth::id(),
        ]);

        FestivalService::clearCache();

        return response()->json([
            'success' => true,
            'message' => $validated['enabled']
                ? 'Raksha Bandhan Rakhi, rose petals, gifts & sibling celebration footer are now LIVE!'
                : 'Raksha Bandhan settings saved with animation master toggle off.',
            'raksha_bandhan' => $validated,
            'active' => FestivalService::resolveActivePayload(true),
        ]);
    }

    public function resetRakshaBandhan(): JsonResponse
    {
        $rb = FestivalService::ensureRakshaBandhanSeeded();
        $setting = FestivalService::getSettings();
        $defaults = FestivalService::defaultRakshaBandhanSettings();

        $isCurrentlyActive = (int) $setting->active_festival_id === (int) $rb->id && (bool) $setting->animations_enabled;

        $setting->update([
            'raksha_bandhan_effects' => $defaults,
            'config_version' => $isCurrentlyActive ? ((int) $setting->config_version) + 1 : (int) $setting->config_version,
            'updated_by' => Auth::id(),
        ]);

        FestivalService::clearCache();

        return response()->json([
            'success' => true,
            'message' => 'Raksha Bandhan animation settings restored to recommended defaults.',
            'raksha_bandhan' => $defaults,
            'active' => FestivalService::resolveActivePayload(true),
        ]);
    }

    public function saveJanmashtami(Request $request): JsonResponse
    {
        $validated = $this->validateJanmashtamiSettings($request);
        $kj = FestivalService::ensureJanmashtamiSeeded();
        $setting = FestivalService::getSettings();

        $isCurrentlyActive = (int) $setting->active_festival_id === (int) $kj->id && (bool) $setting->animations_enabled;

        $setting->update([
            'janmashtami_effects' => $validated,
            'config_version' => $isCurrentlyActive ? ((int) $setting->config_version) + 1 : (int) $setting->config_version,
            'updated_by' => Auth::id(),
        ]);

        FestivalService::clearCache();

        return response()->json([
            'success' => true,
            'message' => $isCurrentlyActive
                ? 'Krishna Janmashtami settings saved and updated live on the website!'
                : 'Krishna Janmashtami settings saved cleanly. Click "Apply to Website" when ready to activate.',
            'janmashtami' => $validated,
            'active' => FestivalService::resolveActivePayload(true),
        ]);
    }

    public function applyJanmashtami(Request $request): JsonResponse
    {
        $validated = $this->validateJanmashtamiSettings($request);
        $kj = FestivalService::ensureJanmashtamiSeeded();
        $setting = FestivalService::getSettings();

        $setting->update([
            'active_festival_id' => $kj->id,
            'manual_override' => true,
            'animations_enabled' => (bool) $validated['enabled'],
            'janmashtami_effects' => $validated,
            'config_version' => ((int) $setting->config_version) + 1,
            'updated_by' => Auth::id(),
        ]);

        FestivalService::clearCache();

        return response()->json([
            'success' => true,
            'message' => $validated['enabled']
                ? 'Krishna Janmashtami Bal Krishna, peacock feathers, flute, matki & divine aura are now LIVE!'
                : 'Krishna Janmashtami settings saved with animation master toggle off.',
            'janmashtami' => $validated,
            'active' => FestivalService::resolveActivePayload(true),
        ]);
    }

    public function resetJanmashtami(): JsonResponse
    {
        $kj = FestivalService::ensureJanmashtamiSeeded();
        $setting = FestivalService::getSettings();
        $defaults = FestivalService::defaultJanmashtamiSettings();

        $isCurrentlyActive = (int) $setting->active_festival_id === (int) $kj->id && (bool) $setting->animations_enabled;

        $setting->update([
            'janmashtami_effects' => $defaults,
            'config_version' => $isCurrentlyActive ? ((int) $setting->config_version) + 1 : (int) $setting->config_version,
            'updated_by' => Auth::id(),
        ]);

        FestivalService::clearCache();

        return response()->json([
            'success' => true,
            'message' => 'Krishna Janmashtami animation settings restored to recommended defaults.',
            'janmashtami' => $defaults,
            'active' => FestivalService::resolveActivePayload(true),
        ]);
    }

    public function saveGaneshChaturthi(Request $request): JsonResponse
    {
        $validated = $this->validateGaneshChaturthiSettings($request);
        $gc = FestivalService::ensureGaneshChaturthiSeeded();
        $setting = FestivalService::getSettings();

        $isCurrentlyActive = (int) $setting->active_festival_id === (int) $gc->id && (bool) $setting->animations_enabled;

        $setting->update([
            'ganesh_chaturthi_effects' => $validated,
            'config_version' => $isCurrentlyActive ? ((int) $setting->config_version) + 1 : (int) $setting->config_version,
            'updated_by' => Auth::id(),
        ]);

        FestivalService::clearCache();

        return response()->json([
            'success' => true,
            'message' => $isCurrentlyActive
                ? 'Ganesh Chaturthi settings saved and updated live on the website!'
                : 'Ganesh Chaturthi settings saved cleanly. Click "Apply to Website" when ready to activate.',
            'ganesh_chaturthi' => $validated,
            'active' => FestivalService::resolveActivePayload(true),
        ]);
    }

    public function applyGaneshChaturthi(Request $request): JsonResponse
    {
        $validated = $this->validateGaneshChaturthiSettings($request);
        $gc = FestivalService::ensureGaneshChaturthiSeeded();
        $setting = FestivalService::getSettings();

        $setting->update([
            'active_festival_id' => $gc->id,
            'manual_override' => true,
            'animations_enabled' => (bool) $validated['enabled'],
            'ganesh_chaturthi_effects' => $validated,
            'config_version' => ((int) $setting->config_version) + 1,
            'updated_by' => Auth::id(),
        ]);

        FestivalService::clearCache();

        return response()->json([
            'success' => true,
            'message' => $validated['enabled']
                ? 'Ganesh Chaturthi Lord Ganesha, marigold mandap, diyas, modak, rangoli & divine aura are now LIVE!'
                : 'Ganesh Chaturthi settings saved with animation master toggle off.',
            'ganesh_chaturthi' => $validated,
            'active' => FestivalService::resolveActivePayload(true),
        ]);
    }

    public function resetGaneshChaturthi(): JsonResponse
    {
        $gc = FestivalService::ensureGaneshChaturthiSeeded();
        $setting = FestivalService::getSettings();
        $defaults = FestivalService::defaultGaneshChaturthiSettings();

        $isCurrentlyActive = (int) $setting->active_festival_id === (int) $gc->id && (bool) $setting->animations_enabled;

        $setting->update([
            'ganesh_chaturthi_effects' => $defaults,
            'config_version' => $isCurrentlyActive ? ((int) $setting->config_version) + 1 : (int) $setting->config_version,
            'updated_by' => Auth::id(),
        ]);

        FestivalService::clearCache();

        return response()->json([
            'success' => true,
            'message' => 'Ganesh Chaturthi animation settings restored to recommended defaults.',
            'ganesh_chaturthi' => $defaults,
            'active' => FestivalService::resolveActivePayload(true),
        ]);
    }

    public function saveNavratri(Request $request): JsonResponse
    {
        $validated = $this->validateNavratriSettings($request);
        $nv = FestivalService::ensureNavratriSeeded();
        $setting = FestivalService::getSettings();

        $isCurrentlyActive = (int) $setting->active_festival_id === (int) $nv->id && (bool) $setting->animations_enabled;

        $setting->update([
            'navratri_effects' => $validated,
            'config_version' => $isCurrentlyActive ? ((int) $setting->config_version) + 1 : (int) $setting->config_version,
            'updated_by' => Auth::id(),
        ]);

        FestivalService::clearCache();

        return response()->json([
            'success' => true,
            'message' => $isCurrentlyActive
                ? 'Navratri Garba settings saved and updated live on the website!'
                : 'Navratri settings saved cleanly. Click "Apply to Website" when ready to activate.',
            'navratri' => $validated,
            'active' => FestivalService::resolveActivePayload(true),
        ]);
    }

    public function applyNavratri(Request $request): JsonResponse
    {
        $validated = $this->validateNavratriSettings($request);
        $nv = FestivalService::ensureNavratriSeeded();
        $setting = FestivalService::getSettings();

        $setting->update([
            'active_festival_id' => $nv->id,
            'manual_override' => true,
            'animations_enabled' => (bool) $validated['enabled'],
            'navratri_effects' => $validated,
            'config_version' => ((int) $setting->config_version) + 1,
            'updated_by' => Auth::id(),
        ]);

        FestivalService::clearCache();

        return response()->json([
            'success' => true,
            'message' => $validated['enabled']
                ? 'Navratri Gujarati Garba, Dandiya sticks, Mataji shrine & festive lights are now LIVE!'
                : 'Navratri settings saved with animation master toggle off.',
            'navratri' => $validated,
            'active' => FestivalService::resolveActivePayload(true),
        ]);
    }

    public function resetNavratri(): JsonResponse
    {
        $nv = FestivalService::ensureNavratriSeeded();
        $setting = FestivalService::getSettings();
        $defaults = FestivalService::defaultNavratriSettings();

        $isCurrentlyActive = (int) $setting->active_festival_id === (int) $nv->id && (bool) $setting->animations_enabled;

        $setting->update([
            'navratri_effects' => $defaults,
            'config_version' => $isCurrentlyActive ? ((int) $setting->config_version) + 1 : (int) $setting->config_version,
            'updated_by' => Auth::id(),
        ]);

        FestivalService::clearCache();

        return response()->json([
            'success' => true,
            'message' => 'Navratri animation settings restored to recommended defaults.',
            'navratri' => $defaults,
            'active' => FestivalService::resolveActivePayload(true),
        ]);
    }

    public function saveDussehra(Request $request): JsonResponse
    {
        $validated = $this->validateDussehraSettings($request);
        $ds = FestivalService::ensureDussehraSeeded();
        $setting = FestivalService::getSettings();

        $isCurrentlyActive = (int) $setting->active_festival_id === (int) $ds->id && (bool) $setting->animations_enabled;

        $setting->update([
            'dussehra_effects' => $validated,
            'config_version' => $isCurrentlyActive ? ((int) $setting->config_version) + 1 : (int) $setting->config_version,
            'updated_by' => Auth::id(),
        ]);

        FestivalService::clearCache();

        return response()->json([
            'success' => true,
            'message' => $isCurrentlyActive
                ? 'Dussehra (Vijayadashami) settings saved and updated live on the website!'
                : 'Dussehra settings saved cleanly. Click "Apply to Website" when ready to activate.',
            'dussehra' => $validated,
            'active' => FestivalService::resolveActivePayload(true),
        ]);
    }

    public function applyDussehra(Request $request): JsonResponse
    {
        $validated = $this->validateDussehraSettings($request);
        $ds = FestivalService::ensureDussehraSeeded();
        $setting = FestivalService::getSettings();

        $setting->update([
            'active_festival_id' => $ds->id,
            'manual_override' => true,
            'animations_enabled' => (bool) $validated['enabled'],
            'dussehra_effects' => $validated,
            'config_version' => ((int) $setting->config_version) + 1,
            'updated_by' => Auth::id(),
        ]);

        FestivalService::clearCache();

        return response()->json([
            'success' => true,
            'message' => $validated['enabled']
                ? 'Dussehra Ravan effigy, Ravan Dahan, golden sparks, fireworks & saffron flags are now LIVE!'
                : 'Dussehra settings saved with animation master toggle off.',
            'dussehra' => $validated,
            'active' => FestivalService::resolveActivePayload(true),
        ]);
    }

    public function resetDussehra(): JsonResponse
    {
        $ds = FestivalService::ensureDussehraSeeded();
        $setting = FestivalService::getSettings();
        $defaults = FestivalService::defaultDussehraSettings();

        $isCurrentlyActive = (int) $setting->active_festival_id === (int) $ds->id && (bool) $setting->animations_enabled;

        $setting->update([
            'dussehra_effects' => $defaults,
            'config_version' => $isCurrentlyActive ? ((int) $setting->config_version) + 1 : (int) $setting->config_version,
            'updated_by' => Auth::id(),
        ]);

        FestivalService::clearCache();

        return response()->json([
            'success' => true,
            'message' => 'Dussehra (Vijayadashami) animation settings restored to recommended defaults.',
            'dussehra' => $defaults,
            'active' => FestivalService::resolveActivePayload(true),
        ]);
    }

    public function saveDiwali(Request $request): JsonResponse
    {
        $validated = $this->validateDiwaliSettings($request);
        $dw = FestivalService::ensureDiwaliSeeded();
        $setting = FestivalService::getSettings();

        $isCurrentlyActive = (int) $setting->active_festival_id === (int) $dw->id && (bool) $setting->animations_enabled;

        $setting->update([
            'diwali_effects' => $validated,
            'config_version' => $isCurrentlyActive ? ((int) $setting->config_version) + 1 : (int) $setting->config_version,
            'updated_by' => Auth::id(),
        ]);

        FestivalService::clearCache();

        return response()->json([
            'success' => true,
            'message' => $isCurrentlyActive
                ? 'Diwali lights, diyas, rangoli & fireworks updated live on the website!'
                : 'Diwali settings saved cleanly. Click "Apply to Website" when ready to activate.',
            'diwali' => $validated,
            'active' => FestivalService::resolveActivePayload(true),
        ]);
    }

    public function applyDiwali(Request $request): JsonResponse
    {
        $validated = $this->validateDiwaliSettings($request);
        $dw = FestivalService::ensureDiwaliSeeded();
        $setting = FestivalService::getSettings();

        $setting->update([
            'active_festival_id' => $dw->id,
            'manual_override' => true,
            'animations_enabled' => (bool) $validated['enabled'],
            'diwali_effects' => $validated,
            'config_version' => ((int) $setting->config_version) + 1,
            'updated_by' => Auth::id(),
        ]);

        FestivalService::clearCache();

        return response()->json([
            'success' => true,
            'message' => $validated['enabled']
                ? 'Diwali glowing diyas, rangoli, lanterns, fairy lights & fireworks are now LIVE!'
                : 'Diwali settings saved with animation master toggle off.',
            'diwali' => $validated,
            'active' => FestivalService::resolveActivePayload(true),
        ]);
    }

    public function resetDiwali(): JsonResponse
    {
        $dw = FestivalService::ensureDiwaliSeeded();
        $setting = FestivalService::getSettings();
        $defaults = FestivalService::defaultDiwaliSettings();

        $isCurrentlyActive = (int) $setting->active_festival_id === (int) $dw->id && (bool) $setting->animations_enabled;

        $setting->update([
            'diwali_effects' => $defaults,
            'config_version' => $isCurrentlyActive ? ((int) $setting->config_version) + 1 : (int) $setting->config_version,
            'updated_by' => Auth::id(),
        ]);

        FestivalService::clearCache();

        return response()->json([
            'success' => true,
            'message' => 'Diwali animation settings restored to recommended defaults.',
            'diwali' => $defaults,
            'active' => FestivalService::resolveActivePayload(true),
        ]);
    }

    public function saveBhaiDooj(Request $request): JsonResponse
    {
        $validated = $this->validateBhaiDoojSettings($request);
        $bd = FestivalService::ensureBhaiDoojSeeded();
        $setting = FestivalService::getSettings();

        $isCurrentlyActive = (int) $setting->active_festival_id === (int) $bd->id && (bool) $setting->animations_enabled;

        $setting->update([
            'bhai_dooj_effects' => $validated,
            'config_version' => $isCurrentlyActive ? ((int) $setting->config_version) + 1 : (int) $setting->config_version,
            'updated_by' => Auth::id(),
        ]);

        FestivalService::clearCache();

        return response()->json([
            'success' => true,
            'message' => $isCurrentlyActive
                ? 'Bhai Dooj brother-sister tilak ceremony, puja thali & petals updated live!'
                : 'Bhai Dooj settings saved cleanly. Click "Apply to Website" when ready to activate.',
            'bhai_dooj' => $validated,
            'active' => FestivalService::resolveActivePayload(true),
        ]);
    }

    public function applyBhaiDooj(Request $request): JsonResponse
    {
        $validated = $this->validateBhaiDoojSettings($request);
        $bd = FestivalService::ensureBhaiDoojSeeded();
        $setting = FestivalService::getSettings();

        $setting->update([
            'active_festival_id' => $bd->id,
            'manual_override' => true,
            'animations_enabled' => (bool) $validated['enabled'],
            'bhai_dooj_effects' => $validated,
            'config_version' => ((int) $setting->config_version) + 1,
            'updated_by' => Auth::id(),
        ]);

        FestivalService::clearCache();

        return response()->json([
            'success' => true,
            'message' => $validated['enabled']
                ? 'Bhai Dooj brother-sister tilak celebration, puja thali, diyas & petals are now LIVE!'
                : 'Bhai Dooj settings saved with animation master toggle off.',
            'bhai_dooj' => $validated,
            'active' => FestivalService::resolveActivePayload(true),
        ]);
    }

    public function resetBhaiDooj(): JsonResponse
    {
        $bd = FestivalService::ensureBhaiDoojSeeded();
        $setting = FestivalService::getSettings();
        $defaults = FestivalService::defaultBhaiDoojSettings();

        $isCurrentlyActive = (int) $setting->active_festival_id === (int) $bd->id && (bool) $setting->animations_enabled;

        $setting->update([
            'bhai_dooj_effects' => $defaults,
            'config_version' => $isCurrentlyActive ? ((int) $setting->config_version) + 1 : (int) $setting->config_version,
            'updated_by' => Auth::id(),
        ]);

        FestivalService::clearCache();

        return response()->json([
            'success' => true,
            'message' => 'Bhai Dooj animation settings restored to recommended defaults.',
            'bhai_dooj' => $defaults,
            'active' => FestivalService::resolveActivePayload(true),
        ]);
    }

    public function saveTulsiVivah(Request $request): JsonResponse
    {
        $validated = $this->validateTulsiVivahSettings($request);
        $tv = FestivalService::ensureTulsiVivahSeeded();
        $setting = FestivalService::getSettings();

        $isCurrentlyActive = (int) $setting->active_festival_id === (int) $tv->id && (bool) $setting->animations_enabled;

        $setting->update([
            'tulsi_vivah_effects' => $validated,
            'config_version' => $isCurrentlyActive ? ((int) $setting->config_version) + 1 : (int) $setting->config_version,
            'updated_by' => Auth::id(),
        ]);

        FestivalService::clearCache();

        return response()->json([
            'success' => true,
            'message' => $isCurrentlyActive
                ? 'Tulsi Vivah Vrindavan, Shaligram, wedding mandap & flower petals updated live!'
                : 'Tulsi Vivah settings saved cleanly. Click "Apply to Website" when ready to activate.',
            'tulsi_vivah' => $validated,
            'active' => FestivalService::resolveActivePayload(true),
        ]);
    }

    public function applyTulsiVivah(Request $request): JsonResponse
    {
        $validated = $this->validateTulsiVivahSettings($request);
        $tv = FestivalService::ensureTulsiVivahSeeded();
        $setting = FestivalService::getSettings();

        $setting->update([
            'active_festival_id' => $tv->id,
            'manual_override' => true,
            'animations_enabled' => (bool) $validated['enabled'],
            'tulsi_vivah_effects' => $validated,
            'config_version' => ((int) $setting->config_version) + 1,
            'updated_by' => Auth::id(),
        ]);

        FestivalService::clearCache();

        return response()->json([
            'success' => true,
            'message' => $validated['enabled']
                ? 'Tulsi Vivah sacred Vrindavan, Shaligram, mandap, diyas & leaves are now LIVE!'
                : 'Tulsi Vivah settings saved with animation master toggle off.',
            'tulsi_vivah' => $validated,
            'active' => FestivalService::resolveActivePayload(true),
        ]);
    }

    public function resetTulsiVivah(): JsonResponse
    {
        $tv = FestivalService::ensureTulsiVivahSeeded();
        $setting = FestivalService::getSettings();
        $defaults = FestivalService::defaultTulsiVivahSettings();

        $isCurrentlyActive = (int) $setting->active_festival_id === (int) $tv->id && (bool) $setting->animations_enabled;

        $setting->update([
            'tulsi_vivah_effects' => $defaults,
            'config_version' => $isCurrentlyActive ? ((int) $setting->config_version) + 1 : (int) $setting->config_version,
            'updated_by' => Auth::id(),
        ]);

        FestivalService::clearCache();

        return response()->json([
            'success' => true,
            'message' => 'Tulsi Vivah animation settings restored to recommended defaults.',
            'tulsi_vivah' => $defaults,
            'active' => FestivalService::resolveActivePayload(true),
        ]);
    }

    public function saveRepublicDay(Request $request): JsonResponse
    {
        $validated = $this->validateRepublicDaySettings($request);
        $rd = FestivalService::ensureRepublicDaySeeded();
        $setting = FestivalService::getSettings();

        $isCurrentlyActive = (int) $setting->active_festival_id === (int) $rd->id && (bool) $setting->animations_enabled;

        $setting->update([
            'republic_day_effects' => $validated,
            'config_version' => ((int) $setting->config_version) + 1,
            'updated_by' => Auth::id(),
        ]);

        FestivalService::clearCache();

        return response()->json([
            'success' => true,
            'message' => $isCurrentlyActive || !empty($validated['auto_activate'])
                ? 'Republic Day settings & schedule saved cleanly!'
                : 'Republic Day settings saved cleanly. Click "Apply to Website" when ready to activate.',
            'republic_day' => $validated,
            'active' => FestivalService::resolveActivePayload(true),
        ]);
    }

    public function applyRepublicDay(Request $request): JsonResponse
    {
        $validated = $this->validateRepublicDaySettings($request);
        $rd = FestivalService::ensureRepublicDaySeeded();
        $setting = FestivalService::getSettings();

        $setting->update([
            'active_festival_id' => $rd->id,
            'manual_override' => true,
            'animations_enabled' => (bool) $validated['enabled'],
            'republic_day_effects' => $validated,
            'config_version' => ((int) $setting->config_version) + 1,
            'updated_by' => Auth::id(),
        ]);

        FestivalService::clearCache();

        return response()->json([
            'success' => true,
            'message' => $validated['enabled']
                ? 'Republic Day waving Tiranga, Ashoka Chakra & tricolor celebration are now LIVE!'
                : 'Republic Day settings saved with animation master toggle off.',
            'republic_day' => $validated,
            'active' => FestivalService::resolveActivePayload(true),
        ]);
    }

    public function resetRepublicDay(): JsonResponse
    {
        $rd = FestivalService::ensureRepublicDaySeeded();
        $setting = FestivalService::getSettings();
        $defaults = FestivalService::defaultRepublicDaySettings();

        $isCurrentlyActive = (int) $setting->active_festival_id === (int) $rd->id && (bool) $setting->animations_enabled;

        $setting->update([
            'republic_day_effects' => $defaults,
            'config_version' => $isCurrentlyActive ? ((int) $setting->config_version) + 1 : (int) $setting->config_version,
            'updated_by' => Auth::id(),
        ]);

        FestivalService::clearCache();

        return response()->json([
            'success' => true,
            'message' => 'Republic Day animation settings restored to defaults.',
            'republic_day' => $defaults,
            'active' => FestivalService::resolveActivePayload(true),
        ]);
    }

    public function saveIndependenceDay(Request $request): JsonResponse
    {
        $validated = $this->validateIndependenceDaySettings($request);
        $idFest = FestivalService::ensureIndependenceDaySeeded();
        $setting = FestivalService::getSettings();

        $isCurrentlyActive = (int) $setting->active_festival_id === (int) $idFest->id && (bool) $setting->animations_enabled;

        $setting->update([
            'independence_day_effects' => $validated,
            'config_version' => ((int) $setting->config_version) + 1,
            'updated_by' => Auth::id(),
        ]);

        FestivalService::clearCache();

        return response()->json([
            'success' => true,
            'message' => $isCurrentlyActive || !empty($validated['auto_activate'])
                ? 'Independence Day settings & schedule saved cleanly!'
                : 'Independence Day settings saved cleanly. Click "Apply to Website" when ready to activate.',
            'independence_day' => $validated,
            'active' => FestivalService::resolveActivePayload(true),
        ]);
    }

    public function applyIndependenceDay(Request $request): JsonResponse
    {
        $validated = $this->validateIndependenceDaySettings($request);
        $idFest = FestivalService::ensureIndependenceDaySeeded();
        $setting = FestivalService::getSettings();

        $setting->update([
            'active_festival_id' => $idFest->id,
            'manual_override' => true,
            'animations_enabled' => (bool) $validated['enabled'],
            'independence_day_effects' => $validated,
            'config_version' => ((int) $setting->config_version) + 1,
            'updated_by' => Auth::id(),
        ]);

        FestivalService::clearCache();

        return response()->json([
            'success' => true,
            'message' => $validated['enabled']
                ? 'Independence Day waving flag, tricolor balloons, birds & confetti are now LIVE!'
                : 'Independence Day settings saved with animation master toggle off.',
            'independence_day' => $validated,
            'active' => FestivalService::resolveActivePayload(true),
        ]);
    }

    public function resetIndependenceDay(): JsonResponse
    {
        $idFest = FestivalService::ensureIndependenceDaySeeded();
        $setting = FestivalService::getSettings();
        $defaults = FestivalService::defaultIndependenceDaySettings();

        $isCurrentlyActive = (int) $setting->active_festival_id === (int) $idFest->id && (bool) $setting->animations_enabled;

        $setting->update([
            'independence_day_effects' => $defaults,
            'config_version' => $isCurrentlyActive ? ((int) $setting->config_version) + 1 : (int) $setting->config_version,
            'updated_by' => Auth::id(),
        ]);

        FestivalService::clearCache();

        return response()->json([
            'success' => true,
            'message' => 'Independence Day animation settings restored to defaults.',
            'independence_day' => $defaults,
            'active' => FestivalService::resolveActivePayload(true),
        ]);
    }

    public function saveNewYear(Request $request): JsonResponse
    {
        $validated = $this->validateNewYearSettings($request);
        $ny = FestivalService::ensureNewYearSeeded();
        $setting = FestivalService::getSettings();

        $isCurrentlyActive = (int) $setting->active_festival_id === (int) $ny->id && (bool) $setting->animations_enabled;

        $setting->update([
            'new_year_effects' => $validated,
            'config_version' => ((int) $setting->config_version) + 1,
            'updated_by' => Auth::id(),
        ]);

        FestivalService::clearCache();

        return response()->json([
            'success' => true,
            'message' => $isCurrentlyActive || !empty($validated['auto_activate'])
                ? 'New Year celebration settings, countdown & schedule saved cleanly!'
                : 'New Year settings saved cleanly. Click "Apply to Website" when ready to activate.',
            'new_year' => $validated,
            'active' => FestivalService::resolveActivePayload(true),
        ]);
    }

    public function applyNewYear(Request $request): JsonResponse
    {
        $validated = $this->validateNewYearSettings($request);
        $ny = FestivalService::ensureNewYearSeeded();
        $setting = FestivalService::getSettings();

        $setting->update([
            'active_festival_id' => $ny->id,
            'manual_override' => true,
            'animations_enabled' => (bool) $validated['enabled'],
            'new_year_effects' => $validated,
            'config_version' => ((int) $setting->config_version) + 1,
            'updated_by' => Auth::id(),
        ]);

        FestivalService::clearCache();

        return response()->json([
            'success' => true,
            'message' => $validated['enabled']
                ? 'New Year luxury countdown, golden fireworks, confetti & champagne lights are now LIVE!'
                : 'New Year settings saved with animation master toggle off.',
            'new_year' => $validated,
            'active' => FestivalService::resolveActivePayload(true),
        ]);
    }

    public function resetNewYear(): JsonResponse
    {
        $ny = FestivalService::ensureNewYearSeeded();
        $setting = FestivalService::getSettings();
        $defaults = FestivalService::defaultNewYearSettings();

        $isCurrentlyActive = (int) $setting->active_festival_id === (int) $ny->id && (bool) $setting->animations_enabled;

        $setting->update([
            'new_year_effects' => $defaults,
            'config_version' => $isCurrentlyActive ? ((int) $setting->config_version) + 1 : (int) $setting->config_version,
            'updated_by' => Auth::id(),
        ]);

        FestivalService::clearCache();

        return response()->json([
            'success' => true,
            'message' => 'New Year animation settings restored to recommended defaults.',
            'new_year' => $defaults,
            'active' => FestivalService::resolveActivePayload(true),
        ]);
    }

    public function disableAll(): JsonResponse
    {
        $setting = FestivalService::getSettings();

        $setting->update([
            'manual_override' => true,
            'animations_enabled' => false,
            'config_version' => ((int) $setting->config_version) + 1,
            'updated_by' => Auth::id(),
        ]);

        FestivalService::clearCache();

        return response()->json([
            'success' => true,
            'message' => 'All live website festival animations turned OFF cleanly.',
            'active' => FestivalService::resolveActivePayload(true),
        ]);
    }

    private function validateChristmasSettings(Request $request): array
    {
        return $request->validate([
            'animations_enabled' => ['required', 'boolean'],
            'animation_intensity' => ['required', 'in:low,medium,high'],
            'animation_speed' => ['required', 'in:slow,medium,fast'],
            'particle_density' => ['required', 'in:low,medium,high'],
            'santa_speed' => ['required', 'in:slow,medium,fast'],
            'lights_speed' => ['required', 'in:slow,medium,fast'],
            'sparkle_intensity' => ['required', 'in:low,medium,high'],
            'desktop_enabled' => ['required', 'boolean'],
            'mobile_enabled' => ['required', 'boolean'],
            'effects' => ['required', 'array'],
            'effects.snowfall' => ['required', 'boolean'],
            'effects.santa' => ['required', 'boolean'],
            'effects.tree' => ['required', 'boolean'],
            'effects.lights' => ['required', 'boolean'],
            'effects.floating_snowflakes' => ['required', 'boolean'],
            'effects.golden_stars' => ['required', 'boolean'],
            'effects.gift_boxes' => ['required', 'boolean'],
            'effects.wreath' => ['required', 'boolean'],
            'effects.sparkles' => ['required', 'boolean'],
            'effects.decorative_elements' => ['required', 'boolean'],
        ]);
    }

    private function validateSankrantiSettings(Request $request): array
    {
        $data = $request->validate([
            'flying_kites' => ['required', 'boolean'],
            'rotating_firki' => ['required', 'boolean'],
            'kite_strings' => ['required', 'boolean'],
            'floating_clouds' => ['required', 'boolean'],
            'flying_birds' => ['required', 'boolean'],
            'festival_decorations' => ['required', 'boolean'],
            'rooftop_boy' => ['required', 'boolean'],
            'footer_decoration' => ['required', 'boolean'],
            'sunlight_sky' => ['required', 'boolean'],
            'speed' => ['required', 'in:slow,medium,fast'],
            'kite_count' => ['required', 'integer', 'min:2', 'max:24'],
            'movement_intensity' => ['required', 'in:low,medium,high'],
            'firki_speed' => ['required', 'in:slow,medium,fast'],
            'animation_size' => ['required', 'in:small,medium,large'],
            'desktop_enabled' => ['required', 'boolean'],
            'mobile_enabled' => ['required', 'boolean'],
            'show_footer_message' => ['required', 'boolean'],
            'footer_message' => ['nullable', 'string', 'max:180'],
        ]);

        if (empty(trim((string) ($data['footer_message'] ?? '')))) {
            $data['footer_message'] = FestivalService::defaultSankrantiSettings()['footer_message'];
        }

        return $data;
    }

    private function validateVasantPanchamiSettings(Request $request): array
    {
        $defaults = FestivalService::defaultVasantPanchamiSettings();

        $data = $request->validate([
            'enabled' => ['required', 'boolean'],
            'falling_petals' => ['required', 'boolean'],
            'golden_particles' => ['required', 'boolean'],
            'butterflies' => ['required', 'boolean'],
            'footer_animation' => ['required', 'boolean'],
            'footer_decoration' => ['required', 'boolean'],
            'show_message' => ['required', 'boolean'],
            'message_title' => ['nullable', 'string', 'max:120'],
            'message_subtitle' => ['nullable', 'string', 'max:200'],
            'message_position' => ['required', 'in:hero,footer,both'],
            'speed' => ['required', 'in:slow,medium,fast'],
            'petal_density' => ['required', 'in:low,medium,high'],
            'intensity' => ['required', 'in:low,medium,high'],
            'desktop_enabled' => ['required', 'boolean'],
            'mobile_enabled' => ['required', 'boolean'],
        ]);

        if (empty(trim((string) ($data['message_title'] ?? '')))) {
            $data['message_title'] = $defaults['message_title'];
        }
        if (empty(trim((string) ($data['message_subtitle'] ?? '')))) {
            $data['message_subtitle'] = $defaults['message_subtitle'];
        }

        return $data;
    }

    private function validateMahaShivratriSettings(Request $request): array
    {
        $defaults = FestivalService::defaultMahaShivratriSettings();

        $data = $request->validate([
            'enabled' => ['required', 'boolean'],
            'lord_shiva' => ['required', 'boolean'],
            'falling_petals' => ['required', 'boolean'],
            'golden_particles' => ['required', 'boolean'],
            'divine_aura' => ['required', 'boolean'],
            'mountain_bg' => ['required', 'boolean'],
            'flowing_river' => ['required', 'boolean'],
            'trishul_deco' => ['required', 'boolean'],
            'footer_animation' => ['required', 'boolean'],
            'show_message' => ['required', 'boolean'],
            'message_mantra' => ['nullable', 'string', 'max:80'],
            'message_title' => ['nullable', 'string', 'max:120'],
            'message_subtitle' => ['nullable', 'string', 'max:200'],
            'message_position' => ['required', 'in:hero,footer,both'],
            'speed' => ['required', 'in:slow,medium,fast'],
            'particle_density' => ['required', 'in:low,medium,high'],
            'intensity' => ['required', 'in:low,medium,high'],
            'desktop_enabled' => ['required', 'boolean'],
            'mobile_enabled' => ['required', 'boolean'],
        ]);

        if (empty(trim((string) ($data['message_mantra'] ?? '')))) {
            $data['message_mantra'] = $defaults['message_mantra'];
        }
        if (empty(trim((string) ($data['message_title'] ?? '')))) {
            $data['message_title'] = $defaults['message_title'];
        }
        if (empty(trim((string) ($data['message_subtitle'] ?? '')))) {
            $data['message_subtitle'] = $defaults['message_subtitle'];
        }

        return $data;
    }

    private function validateHoliSettings(Request $request): array
    {
        $defaults = FestivalService::defaultHoliSettings();

        $data = $request->validate([
            'enabled' => ['required', 'boolean'],
            'gulal_particles' => ['required', 'boolean'],
            'powder_clouds' => ['required', 'boolean'],
            'color_splash' => ['required', 'boolean'],
            'confetti' => ['required', 'boolean'],
            'water_balloons' => ['required', 'boolean'],
            'pichkari_deco' => ['required', 'boolean'],
            'flower_petals' => ['required', 'boolean'],
            'footer_animation' => ['required', 'boolean'],
            'footer_decoration' => ['required', 'boolean'],
            'show_message' => ['required', 'boolean'],
            'show_hindi' => ['required', 'boolean'],
            'message_title' => ['nullable', 'string', 'max:120'],
            'message_subtitle' => ['nullable', 'string', 'max:200'],
            'message_hindi' => ['nullable', 'string', 'max:120'],
            'message_position' => ['required', 'in:hero,footer,both'],
            'speed' => ['required', 'in:slow,medium,fast'],
            'particle_density' => ['required', 'in:low,medium,high'],
            'color_intensity' => ['required', 'in:low,medium,high'],
            'cloud_size' => ['required', 'in:small,medium,large'],
            'splash_frequency' => ['required', 'in:low,medium,high'],
            'desktop_enabled' => ['required', 'boolean'],
            'mobile_enabled' => ['required', 'boolean'],
        ]);

        if (empty(trim((string) ($data['message_title'] ?? '')))) {
            $data['message_title'] = $defaults['message_title'];
        }
        if (empty(trim((string) ($data['message_subtitle'] ?? '')))) {
            $data['message_subtitle'] = $defaults['message_subtitle'];
        }
        if (empty(trim((string) ($data['message_hindi'] ?? '')))) {
            $data['message_hindi'] = $defaults['message_hindi'];
        }

        return $data;
    }

    private function validateRathYatraSettings(Request $request): array
    {
        $defaults = FestivalService::defaultRathYatraSettings();

        $data = $request->validate([
            'enabled' => ['required', 'boolean'],
            'moving_rath' => ['required', 'boolean'],
            'wheel_rotation' => ['required', 'boolean'],
            'lord_jagannath' => ['required', 'boolean'],
            'flower_petals' => ['required', 'boolean'],
            'waving_flags' => ['required', 'boolean'],
            'golden_particles' => ['required', 'boolean'],
            'divine_light' => ['required', 'boolean'],
            'footer_animation' => ['required', 'boolean'],
            'show_message' => ['required', 'boolean'],
            'message_mantra' => ['nullable', 'string', 'max:80'],
            'message_title' => ['nullable', 'string', 'max:120'],
            'message_subtitle' => ['nullable', 'string', 'max:200'],
            'message_position' => ['required', 'in:hero,footer,both'],
            'speed' => ['required', 'in:slow,medium,fast'],
            'petal_density' => ['required', 'in:low,medium,high'],
            'particle_intensity' => ['required', 'in:low,medium,high'],
            'rath_speed' => ['required', 'in:slow,medium,fast'],
            'desktop_enabled' => ['required', 'boolean'],
            'mobile_enabled' => ['required', 'boolean'],
        ]);

        if (empty(trim((string) ($data['message_mantra'] ?? '')))) {
            $data['message_mantra'] = $defaults['message_mantra'];
        }
        if (empty(trim((string) ($data['message_title'] ?? '')))) {
            $data['message_title'] = $defaults['message_title'];
        }
        if (empty(trim((string) ($data['message_subtitle'] ?? '')))) {
            $data['message_subtitle'] = $defaults['message_subtitle'];
        }

        return $data;
    }

    private function validateRakshaBandhanSettings(Request $request): array
    {
        $defaults = FestivalService::defaultRakshaBandhanSettings();

        $data = $request->validate([
            'enabled' => ['required', 'boolean'],
            'floating_rakhi' => ['required', 'boolean'],
            'rakhi_rotation' => ['required', 'boolean'],
            'golden_particles' => ['required', 'boolean'],
            'flower_petals' => ['required', 'boolean'],
            'gift_boxes' => ['required', 'boolean'],
            'decorative_ribbons' => ['required', 'boolean'],
            'glowing_hearts' => ['required', 'boolean'],
            'brother_sister_scene' => ['required', 'boolean'],
            'puja_thali' => ['required', 'boolean'],
            'footer_animation' => ['required', 'boolean'],
            'show_message' => ['required', 'boolean'],
            'show_hindi' => ['required', 'boolean'],
            'message_title' => ['nullable', 'string', 'max:120'],
            'message_subtitle' => ['nullable', 'string', 'max:200'],
            'message_hindi' => ['nullable', 'string', 'max:120'],
            'message_position' => ['required', 'in:hero,footer,both'],
            'speed' => ['required', 'in:slow,medium,fast'],
            'particle_density' => ['required', 'in:low,medium,high'],
            'rakhi_size' => ['required', 'in:small,medium,large'],
            'rakhi_rotation_speed' => ['required', 'in:slow,medium,fast'],
            'petal_density' => ['required', 'in:low,medium,high'],
            'desktop_enabled' => ['required', 'boolean'],
            'mobile_enabled' => ['required', 'boolean'],
        ]);

        if (empty(trim((string) ($data['message_title'] ?? '')))) {
            $data['message_title'] = $defaults['message_title'];
        }
        if (empty(trim((string) ($data['message_subtitle'] ?? '')))) {
            $data['message_subtitle'] = $defaults['message_subtitle'];
        }
        if (empty(trim((string) ($data['message_hindi'] ?? '')))) {
            $data['message_hindi'] = $defaults['message_hindi'];
        }

        return $data;
    }

    private function validateJanmashtamiSettings(Request $request): array
    {
        $defaults = FestivalService::defaultJanmashtamiSettings();

        $data = $request->validate([
            'enabled' => ['required', 'boolean'],
            'bal_krishna_visual' => ['required', 'boolean'],
            'peacock_feathers' => ['required', 'boolean'],
            'flute_animation' => ['required', 'boolean'],
            'butter_pot' => ['required', 'boolean'],
            'floating_butter' => ['required', 'boolean'],
            'flower_petals' => ['required', 'boolean'],
            'golden_particles' => ['required', 'boolean'],
            'divine_blue_aura' => ['required', 'boolean'],
            'footer_animation' => ['required', 'boolean'],
            'show_message' => ['required', 'boolean'],
            'show_hindi' => ['required', 'boolean'],
            'message_badge' => ['nullable', 'string', 'max:80'],
            'message_title' => ['nullable', 'string', 'max:120'],
            'message_subtitle' => ['nullable', 'string', 'max:200'],
            'message_hindi' => ['nullable', 'string', 'max:120'],
            'message_position' => ['required', 'in:hero,footer,both'],
            'speed' => ['required', 'in:slow,medium,fast'],
            'feather_density' => ['required', 'in:low,medium,high'],
            'petal_density' => ['required', 'in:low,medium,high'],
            'particle_intensity' => ['required', 'in:low,medium,high'],
            'bal_krishna_size' => ['required', 'in:small,medium,large'],
            'desktop_enabled' => ['required', 'boolean'],
            'mobile_enabled' => ['required', 'boolean'],
        ]);

        if (empty(trim((string) ($data['message_badge'] ?? '')))) {
            $data['message_badge'] = $defaults['message_badge'];
        }
        if (empty(trim((string) ($data['message_title'] ?? '')))) {
            $data['message_title'] = $defaults['message_title'];
        }
        if (empty(trim((string) ($data['message_subtitle'] ?? '')))) {
            $data['message_subtitle'] = $defaults['message_subtitle'];
        }
        if (empty(trim((string) ($data['message_hindi'] ?? '')))) {
            $data['message_hindi'] = $defaults['message_hindi'];
        }

        return $data;
    }

    private function validateGaneshChaturthiSettings(Request $request): array
    {
        $defaults = FestivalService::defaultGaneshChaturthiSettings();

        $data = $request->validate([
            'enabled' => ['required', 'boolean'],
            'lord_ganesha_visual' => ['required', 'boolean'],
            'flower_petals' => ['required', 'boolean'],
            'marigold_decorations' => ['required', 'boolean'],
            'golden_particles' => ['required', 'boolean'],
            'divine_light' => ['required', 'boolean'],
            'diya_animation' => ['required', 'boolean'],
            'rangoli_decoration' => ['required', 'boolean'],
            'modak_decoration' => ['required', 'boolean'],
            'mushak_decoration' => ['required', 'boolean'],
            'footer_animation' => ['required', 'boolean'],
            'show_message' => ['required', 'boolean'],
            'message_badge' => ['nullable', 'string', 'max:80'],
            'message_title' => ['nullable', 'string', 'max:120'],
            'message_subtitle' => ['nullable', 'string', 'max:200'],
            'message_position' => ['required', 'in:hero,footer,both'],
            'speed' => ['required', 'in:slow,medium,fast'],
            'petal_density' => ['required', 'in:low,medium,high'],
            'particle_intensity' => ['required', 'in:low,medium,high'],
            'lord_ganesha_size' => ['required', 'in:small,medium,large'],
            'desktop_enabled' => ['required', 'boolean'],
            'mobile_enabled' => ['required', 'boolean'],
        ]);

        if (empty(trim((string) ($data['message_badge'] ?? '')))) {
            $data['message_badge'] = $defaults['message_badge'];
        }
        if (empty(trim((string) ($data['message_title'] ?? '')))) {
            $data['message_title'] = $defaults['message_title'];
        }
        if (empty(trim((string) ($data['message_subtitle'] ?? '')))) {
            $data['message_subtitle'] = $defaults['message_subtitle'];
        }

        return $data;
    }

    private function validateNavratriSettings(Request $request): array
    {
        $defaults = FestivalService::defaultNavratriSettings();

        $data = $request->validate([
            'enabled' => ['required', 'boolean'],
            'garba_dancers' => ['required', 'boolean'],
            'dandiya_animation' => ['required', 'boolean'],
            'mataji_visual' => ['required', 'boolean'],
            'festive_lights' => ['required', 'boolean'],
            'flower_petals' => ['required', 'boolean'],
            'golden_particles' => ['required', 'boolean'],
            'decorative_diyas' => ['required', 'boolean'],
            'traditional_patterns' => ['required', 'boolean'],
            'footer_animation' => ['required', 'boolean'],
            'show_message' => ['required', 'boolean'],
            'show_gujarati' => ['required', 'boolean'],
            'message_badge' => ['nullable', 'string', 'max:80'],
            'message_title' => ['nullable', 'string', 'max:120'],
            'message_subtitle' => ['nullable', 'string', 'max:200'],
            'message_gujarati' => ['nullable', 'string', 'max:160'],
            'message_position' => ['required', 'in:hero,footer,both'],
            'speed' => ['required', 'in:slow,medium,fast'],
            'dancer_count' => ['required', 'integer', 'min:1', 'max:12'],
            'movement_intensity' => ['required', 'in:low,medium,high'],
            'dandiya_speed' => ['required', 'in:slow,medium,fast'],
            'particle_density' => ['required', 'in:low,medium,high'],
            'light_intensity' => ['required', 'in:low,medium,high'],
            'desktop_enabled' => ['required', 'boolean'],
            'mobile_enabled' => ['required', 'boolean'],
        ]);

        if (empty(trim((string) ($data['message_badge'] ?? '')))) {
            $data['message_badge'] = $defaults['message_badge'];
        }
        if (empty(trim((string) ($data['message_title'] ?? '')))) {
            $data['message_title'] = $defaults['message_title'];
        }
        if (empty(trim((string) ($data['message_subtitle'] ?? '')))) {
            $data['message_subtitle'] = $defaults['message_subtitle'];
        }
        if (empty(trim((string) ($data['message_gujarati'] ?? '')))) {
            $data['message_gujarati'] = $defaults['message_gujarati'];
        }

        return $data;
    }

    private function validateDussehraSettings(Request $request): array
    {
        $defaults = FestivalService::defaultDussehraSettings();

        $data = $request->validate([
            'enabled' => ['required', 'boolean'],
            'ravan_effigy' => ['required', 'boolean'],
            'ten_head_visual' => ['required', 'boolean'],
            'ravan_dahan' => ['required', 'boolean'],
            'golden_sparks' => ['required', 'boolean'],
            'fireworks' => ['required', 'boolean'],
            'flower_petals' => ['required', 'boolean'],
            'saffron_flags' => ['required', 'boolean'],
            'diya_decorations' => ['required', 'boolean'],
            'golden_particles' => ['required', 'boolean'],
            'footer_animation' => ['required', 'boolean'],
            'show_message' => ['required', 'boolean'],
            'show_gujarati' => ['required', 'boolean'],
            'message_badge' => ['nullable', 'string', 'max:80'],
            'message_title' => ['nullable', 'string', 'max:120'],
            'message_subtitle' => ['nullable', 'string', 'max:200'],
            'message_gujarati' => ['nullable', 'string', 'max:160'],
            'message_position' => ['required', 'in:hero,footer,both'],
            'speed' => ['required', 'in:slow,medium,fast'],
            'particle_density' => ['required', 'in:low,medium,high'],
            'fire_intensity' => ['required', 'in:low,medium,high'],
            'fireworks_frequency' => ['required', 'in:low,medium,high'],
            'ravan_size' => ['required', 'in:small,medium,large'],
            'animation_duration' => ['required', 'integer', 'min:8', 'max:24'],
            'play_mode' => ['required', 'in:loop,once'],
            'desktop_enabled' => ['required', 'boolean'],
            'mobile_enabled' => ['required', 'boolean'],
        ]);

        if (empty(trim((string) ($data['message_badge'] ?? '')))) {
            $data['message_badge'] = $defaults['message_badge'];
        }
        if (empty(trim((string) ($data['message_title'] ?? '')))) {
            $data['message_title'] = $defaults['message_title'];
        }
        if (empty(trim((string) ($data['message_subtitle'] ?? '')))) {
            $data['message_subtitle'] = $defaults['message_subtitle'];
        }
        if (empty(trim((string) ($data['message_gujarati'] ?? '')))) {
            $data['message_gujarati'] = $defaults['message_gujarati'];
        }

        return $data;
    }

    private function validateDiwaliSettings(Request $request): array
    {
        $defaults = FestivalService::defaultDiwaliSettings();

        $data = $request->validate([
            'enabled' => ['required', 'boolean'],
            'floating_diyas' => ['required', 'boolean'],
            'diya_flame' => ['required', 'boolean'],
            'fireworks' => ['required', 'boolean'],
            'golden_particles' => ['required', 'boolean'],
            'flower_petals' => ['required', 'boolean'],
            'rangoli_animation' => ['required', 'boolean'],
            'decorative_lanterns' => ['required', 'boolean'],
            'fairy_lights' => ['required', 'boolean'],
            'toran_decorations' => ['required', 'boolean'],
            'footer_animation' => ['required', 'boolean'],
            'show_message' => ['required', 'boolean'],
            'show_gujarati' => ['required', 'boolean'],
            'message_badge' => ['nullable', 'string', 'max:80'],
            'message_title' => ['nullable', 'string', 'max:120'],
            'message_subtitle' => ['nullable', 'string', 'max:200'],
            'message_gujarati' => ['nullable', 'string', 'max:160'],
            'message_position' => ['required', 'in:hero,footer,both'],
            'speed' => ['required', 'in:slow,medium,fast'],
            'diya_quantity' => ['required', 'in:low,medium,high'],
            'fireworks_frequency' => ['required', 'in:low,medium,high'],
            'particle_density' => ['required', 'in:low,medium,high'],
            'light_intensity' => ['required', 'in:low,medium,high'],
            'rangoli_size' => ['required', 'in:small,medium,large'],
            'desktop_enabled' => ['required', 'boolean'],
            'mobile_enabled' => ['required', 'boolean'],
        ]);

        if (empty(trim((string) ($data['message_badge'] ?? '')))) {
            $data['message_badge'] = $defaults['message_badge'];
        }
        if (empty(trim((string) ($data['message_title'] ?? '')))) {
            $data['message_title'] = $defaults['message_title'];
        }
        if (empty(trim((string) ($data['message_subtitle'] ?? '')))) {
            $data['message_subtitle'] = $defaults['message_subtitle'];
        }
        if (empty(trim((string) ($data['message_gujarati'] ?? '')))) {
            $data['message_gujarati'] = $defaults['message_gujarati'];
        }

        return $data;
    }

    private function validateBhaiDoojSettings(Request $request): array
    {
        $defaults = FestivalService::defaultBhaiDoojSettings();

        $data = $request->validate([
            'enabled' => ['required', 'boolean'],
            'brother_sister_scene' => ['required', 'boolean'],
            'tilak_ceremony' => ['required', 'boolean'],
            'puja_thali' => ['required', 'boolean'],
            'diya_animation' => ['required', 'boolean'],
            'flower_petals' => ['required', 'boolean'],
            'golden_particles' => ['required', 'boolean'],
            'gift_boxes' => ['required', 'boolean'],
            'decorative_hearts' => ['required', 'boolean'],
            'footer_animation' => ['required', 'boolean'],
            'show_message' => ['required', 'boolean'],
            'show_hindi' => ['required', 'boolean'],
            'show_gujarati' => ['required', 'boolean'],
            'message_title' => ['nullable', 'string', 'max:120'],
            'message_subtitle' => ['nullable', 'string', 'max:200'],
            'message_hindi' => ['nullable', 'string', 'max:160'],
            'message_gujarati' => ['nullable', 'string', 'max:160'],
            'message_position' => ['required', 'in:hero,footer,both'],
            'speed' => ['required', 'in:slow,medium,fast'],
            'petal_density' => ['required', 'in:low,medium,high'],
            'particle_intensity' => ['required', 'in:low,medium,high'],
            'puja_thali_size' => ['required', 'in:small,medium,large'],
            'human_scene_size' => ['required', 'in:small,medium,large'],
            'desktop_enabled' => ['required', 'boolean'],
            'mobile_enabled' => ['required', 'boolean'],
        ]);

        if (empty(trim((string) ($data['message_title'] ?? '')))) {
            $data['message_title'] = $defaults['message_title'];
        }
        if (empty(trim((string) ($data['message_subtitle'] ?? '')))) {
            $data['message_subtitle'] = $defaults['message_subtitle'];
        }
        if (empty(trim((string) ($data['message_hindi'] ?? '')))) {
            $data['message_hindi'] = $defaults['message_hindi'];
        }
        if (empty(trim((string) ($data['message_gujarati'] ?? '')))) {
            $data['message_gujarati'] = $defaults['message_gujarati'];
        }

        return $data;
    }

    private function validateTulsiVivahSettings(Request $request): array
    {
        $defaults = FestivalService::defaultTulsiVivahSettings();

        $data = $request->validate([
            'enabled' => ['required', 'boolean'],
            'tulsi_plant' => ['required', 'boolean'],
            'tulsi_leaves' => ['required', 'boolean'],
            'shaligram_decoration' => ['required', 'boolean'],
            'wedding_mandap' => ['required', 'boolean'],
            'flower_garlands' => ['required', 'boolean'],
            'flower_petals' => ['required', 'boolean'],
            'diya_animation' => ['required', 'boolean'],
            'golden_particles' => ['required', 'boolean'],
            'rangoli_decoration' => ['required', 'boolean'],
            'footer_animation' => ['required', 'boolean'],
            'show_message' => ['required', 'boolean'],
            'show_gujarati' => ['required', 'boolean'],
            'message_badge' => ['nullable', 'string', 'max:80'],
            'message_title' => ['nullable', 'string', 'max:120'],
            'message_subtitle' => ['nullable', 'string', 'max:200'],
            'message_gujarati' => ['nullable', 'string', 'max:160'],
            'message_position' => ['required', 'in:hero,footer,both'],
            'speed' => ['required', 'in:slow,medium,fast'],
            'petal_density' => ['required', 'in:low,medium,high'],
            'particle_intensity' => ['required', 'in:low,medium,high'],
            'tulsi_size' => ['required', 'in:small,medium,large'],
            'mandap_intensity' => ['required', 'in:low,medium,high'],
            'desktop_enabled' => ['required', 'boolean'],
            'mobile_enabled' => ['required', 'boolean'],
        ]);

        if (empty(trim((string) ($data['message_badge'] ?? '')))) {
            $data['message_badge'] = $defaults['message_badge'];
        }
        if (empty(trim((string) ($data['message_title'] ?? '')))) {
            $data['message_title'] = $defaults['message_title'];
        }
        if (empty(trim((string) ($data['message_subtitle'] ?? '')))) {
            $data['message_subtitle'] = $defaults['message_subtitle'];
        }
        if (empty(trim((string) ($data['message_gujarati'] ?? '')))) {
            $data['message_gujarati'] = $defaults['message_gujarati'];
        }

        return $data;
    }

    private function validateRepublicDaySettings(Request $request): array
    {
        $defaults = FestivalService::defaultRepublicDaySettings();

        $data = $request->validate([
            'enabled' => ['required', 'boolean'],
            'waving_flag' => ['required', 'boolean'],
            'ashoka_chakra' => ['required', 'boolean'],
            'tricolor_particles' => ['required', 'boolean'],
            'tricolor_ribbons' => ['required', 'boolean'],
            'flower_petals' => ['required', 'boolean'],
            'patriotic_background' => ['required', 'boolean'],
            'footer_animation' => ['required', 'boolean'],
            'show_message' => ['required', 'boolean'],
            'show_hindi' => ['required', 'boolean'],
            'show_gujarati' => ['required', 'boolean'],
            'message_title' => ['nullable', 'string', 'max:120'],
            'message_subtitle' => ['nullable', 'string', 'max:200'],
            'message_hindi' => ['nullable', 'string', 'max:160'],
            'message_gujarati' => ['nullable', 'string', 'max:160'],
            'message_position' => ['required', 'in:hero,footer,both'],
            'speed' => ['required', 'in:slow,medium,fast'],
            'particle_density' => ['required', 'in:low,medium,high'],
            'flag_intensity' => ['required', 'in:low,medium,high'],
            'ribbon_speed' => ['required', 'in:slow,medium,fast'],
            'background_size' => ['required', 'in:small,medium,large'],
            'desktop_enabled' => ['required', 'boolean'],
            'mobile_enabled' => ['required', 'boolean'],
            'auto_activate' => ['sometimes', 'boolean'],
            'auto_start' => ['nullable', 'string', 'max:40'],
            'auto_end' => ['nullable', 'string', 'max:40'],
            'manual_override' => ['sometimes', 'boolean'],
        ]);

        if (empty(trim((string) ($data['message_title'] ?? '')))) {
            $data['message_title'] = $defaults['message_title'];
        }
        if (empty(trim((string) ($data['message_subtitle'] ?? '')))) {
            $data['message_subtitle'] = $defaults['message_subtitle'];
        }
        if (empty(trim((string) ($data['message_hindi'] ?? '')))) {
            $data['message_hindi'] = $defaults['message_hindi'];
        }
        if (empty(trim((string) ($data['message_gujarati'] ?? '')))) {
            $data['message_gujarati'] = $defaults['message_gujarati'];
        }
        $data['auto_activate'] = (bool) ($data['auto_activate'] ?? false);
        $data['manual_override'] = (bool) ($data['manual_override'] ?? false);
        $data['auto_start'] = (string) ($data['auto_start'] ?? '');
        $data['auto_end'] = (string) ($data['auto_end'] ?? '');

        return $data;
    }

    private function validateIndependenceDaySettings(Request $request): array
    {
        $defaults = FestivalService::defaultIndependenceDaySettings();

        $data = $request->validate([
            'enabled' => ['required', 'boolean'],
            'waving_flag' => ['required', 'boolean'],
            'floating_balloons' => ['required', 'boolean'],
            'ashoka_chakra' => ['required', 'boolean'],
            'flying_birds' => ['required', 'boolean'],
            'tricolor_ribbons' => ['required', 'boolean'],
            'tricolor_confetti' => ['required', 'boolean'],
            'patriotic_background' => ['required', 'boolean'],
            'footer_animation' => ['required', 'boolean'],
            'show_message' => ['required', 'boolean'],
            'show_hindi' => ['required', 'boolean'],
            'show_gujarati' => ['required', 'boolean'],
            'message_title' => ['nullable', 'string', 'max:120'],
            'message_subtitle' => ['nullable', 'string', 'max:200'],
            'message_hindi' => ['nullable', 'string', 'max:160'],
            'message_gujarati' => ['nullable', 'string', 'max:160'],
            'message_position' => ['required', 'in:hero,footer,both'],
            'speed' => ['required', 'in:slow,medium,fast'],
            'particle_density' => ['required', 'in:low,medium,high'],
            'flag_intensity' => ['required', 'in:low,medium,high'],
            'balloon_quantity' => ['required', 'in:low,medium,high'],
            'ribbon_speed' => ['required', 'in:slow,medium,fast'],
            'background_size' => ['required', 'in:small,medium,large'],
            'desktop_enabled' => ['required', 'boolean'],
            'mobile_enabled' => ['required', 'boolean'],
            'auto_activate' => ['sometimes', 'boolean'],
            'auto_start' => ['nullable', 'string', 'max:40'],
            'auto_end' => ['nullable', 'string', 'max:40'],
            'manual_override' => ['sometimes', 'boolean'],
        ]);

        if (empty(trim((string) ($data['message_title'] ?? '')))) {
            $data['message_title'] = $defaults['message_title'];
        }
        if (empty(trim((string) ($data['message_subtitle'] ?? '')))) {
            $data['message_subtitle'] = $defaults['message_subtitle'];
        }
        if (empty(trim((string) ($data['message_hindi'] ?? '')))) {
            $data['message_hindi'] = $defaults['message_hindi'];
        }
        if (empty(trim((string) ($data['message_gujarati'] ?? '')))) {
            $data['message_gujarati'] = $defaults['message_gujarati'];
        }
        $data['auto_activate'] = (bool) ($data['auto_activate'] ?? false);
        $data['manual_override'] = (bool) ($data['manual_override'] ?? false);
        $data['auto_start'] = (string) ($data['auto_start'] ?? '');
        $data['auto_end'] = (string) ($data['auto_end'] ?? '');

        return $data;
    }

    private function validateNewYearSettings(Request $request): array
    {
        $defaults = FestivalService::defaultNewYearSettings();

        $data = $request->validate([
            'enabled' => ['required', 'boolean'],
            'countdown_enabled' => ['required', 'boolean'],
            'fireworks' => ['required', 'boolean'],
            'golden_fireworks' => ['required', 'boolean'],
            'silver_fireworks' => ['required', 'boolean'],
            'floating_balloons' => ['required', 'boolean'],
            'confetti' => ['required', 'boolean'],
            'golden_particles' => ['required', 'boolean'],
            'sparkling_stars' => ['required', 'boolean'],
            'decorative_ribbons' => ['required', 'boolean'],
            'footer_animation' => ['required', 'boolean'],
            'show_message' => ['required', 'boolean'],
            'show_gujarati' => ['required', 'boolean'],
            'message_title' => ['nullable', 'string', 'max:120'],
            'message_subtitle' => ['nullable', 'string', 'max:200'],
            'message_gujarati' => ['nullable', 'string', 'max:160'],
            'message_position' => ['required', 'in:hero,footer,both'],
            'text_color' => ['nullable', 'string', 'max:24'],
            'speed' => ['required', 'in:slow,medium,fast'],
            'fireworks_frequency' => ['required', 'in:low,medium,high'],
            'confetti_density' => ['required', 'in:low,medium,high'],
            'balloon_quantity' => ['required', 'in:low,medium,high'],
            'particle_intensity' => ['required', 'in:low,medium,high'],
            'countdown_target' => ['nullable', 'string', 'max:40'],
            'countdown_timezone' => ['nullable', 'string', 'max:40'],
            'desktop_enabled' => ['required', 'boolean'],
            'mobile_enabled' => ['required', 'boolean'],
            'auto_activate' => ['sometimes', 'boolean'],
            'auto_start' => ['nullable', 'string', 'max:40'],
            'auto_end' => ['nullable', 'string', 'max:40'],
            'manual_override' => ['sometimes', 'boolean'],
        ]);

        if (empty(trim((string) ($data['message_title'] ?? '')))) {
            $data['message_title'] = $defaults['message_title'];
        }
        if (empty(trim((string) ($data['message_subtitle'] ?? '')))) {
            $data['message_subtitle'] = $defaults['message_subtitle'];
        }
        if (empty(trim((string) ($data['message_gujarati'] ?? '')))) {
            $data['message_gujarati'] = $defaults['message_gujarati'];
        }
        $color = trim((string) ($data['text_color'] ?? $defaults['text_color']));
        $data['text_color'] = preg_match('/^#[0-9A-Fa-f]{3,8}$/', $color) ? $color : $defaults['text_color'];
        $data['countdown_target'] = trim((string) ($data['countdown_target'] ?? ''));
        $data['countdown_timezone'] = 'Asia/Kolkata';
        $data['auto_activate'] = (bool) ($data['auto_activate'] ?? false);
        $data['manual_override'] = (bool) ($data['manual_override'] ?? false);
        $data['auto_start'] = (string) ($data['auto_start'] ?? '');
        $data['auto_end'] = (string) ($data['auto_end'] ?? '');

        return $data;
    }
}
