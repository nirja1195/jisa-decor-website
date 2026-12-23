<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeSection extends Model
{
    protected $fillable = [
        'section_key',
        'name',
        'eyebrow',
        'title',
        'subtitle',
        'description',
        'button_text',
        'button_url',
        'image_path',
        'image_alt',
        'secondary_image_path',
        'items',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'items' => 'array',
            'is_active' => 'boolean',
        ];
    }
}
