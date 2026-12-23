<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FestivalSetting extends Model
{
    protected $fillable = [
        'active_festival_id',
        'manual_override',
        'animations_enabled',
        'animation_intensity',
        'animation_speed',
        'particle_count',
        'particle_density',
        'animation_duration',
        'desktop_enabled',
        'mobile_enabled',
        'mobile_animation_mode',
        'show_decorations',
        'decorative_motion',
        'content_protection',
        'allow_over_content',
        'reduce_motion_support',
        'effects',
        'sankranti_effects',
        'vasant_panchami_effects',
        'maha_shivratri_effects',
        'holi_effects',
        'rath_yatra_effects',
        'raksha_bandhan_effects',
        'janmashtami_effects',
        'ganesh_chaturthi_effects',
        'navratri_effects',
        'dussehra_effects',
        'diwali_effects',
        'bhai_dooj_effects',
        'tulsi_vivah_effects',
        'republic_day_effects',
        'independence_day_effects',
        'new_year_effects',
        'config_version',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'manual_override' => 'boolean',
            'animations_enabled' => 'boolean',
            'desktop_enabled' => 'boolean',
            'mobile_enabled' => 'boolean',
            'show_decorations' => 'boolean',
            'content_protection' => 'boolean',
            'allow_over_content' => 'boolean',
            'reduce_motion_support' => 'boolean',
            'effects' => 'array',
            'sankranti_effects' => 'array',
            'vasant_panchami_effects' => 'array',
            'maha_shivratri_effects' => 'array',
            'holi_effects' => 'array',
            'rath_yatra_effects' => 'array',
            'raksha_bandhan_effects' => 'array',
            'janmashtami_effects' => 'array',
            'ganesh_chaturthi_effects' => 'array',
            'navratri_effects' => 'array',
            'dussehra_effects' => 'array',
            'diwali_effects' => 'array',
            'bhai_dooj_effects' => 'array',
            'tulsi_vivah_effects' => 'array',
            'republic_day_effects' => 'array',
            'independence_day_effects' => 'array',
            'new_year_effects' => 'array',
            'particle_count' => 'integer',
            'animation_duration' => 'integer',
            'config_version' => 'integer',
        ];
    }

    public function activeFestival(): BelongsTo
    {
        return $this->belongsTo(Festival::class, 'active_festival_id');
    }
}
