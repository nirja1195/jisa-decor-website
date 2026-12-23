<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Festival extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'category',
        'preset_key',
        'description',
        'icon',
        'banner_image_path',
        'decoration_image_path',
        'theme_primary_color',
        'theme_secondary_color',
        'theme_accent_color',
        'animation_type',
        'default_speed',
        'default_intensity',
        'greeting_badge',
        'greeting_message',
        'is_custom',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_custom' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(FestivalSchedule::class)->orderBy('start_date');
    }
}
