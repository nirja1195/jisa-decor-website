<?php

use App\Models\Festival;
use App\Models\FestivalSetting;
use App\Services\FestivalService;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('festivals')) {
            Festival::where('preset_key', 'new_year')->update([
                'greeting_badge' => 'HAPPY NEW YEAR 2027',
            ]);
        }

        if (Schema::hasTable('festival_settings')) {
            $setting = FestivalSetting::first();
            if ($setting) {
                $existing = is_array($setting->new_year_effects) ? $setting->new_year_effects : [];
                $updated = array_merge(FestivalService::defaultNewYearSettings(), $existing, [
                    'fireworks' => true,
                    'side_decorations' => true,
                    'left_decorations' => true,
                    'right_decorations' => true,
                    'party_symbols' => true,
                    'particle_quantity' => 'very_low',
                    'particle_intensity' => 'very_low',
                    'fireworks_intensity' => 'very_low',
                    'fireworks_frequency' => 'occasional',
                    'mobile_decorations' => 'minimal',
                    'badge_enabled' => true,
                    'badge_greeting' => 'HAPPY NEW YEAR 2027',
                    'message_title' => 'HAPPY NEW YEAR 2027',
                ]);
                $setting->update([
                    'new_year_effects' => $updated,
                    'config_version' => ((int) $setting->config_version) + 1,
                ]);
            }
        }
    }

    public function down(): void
    {
        // Preserves user settings safely
    }
};
