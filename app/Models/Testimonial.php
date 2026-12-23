<?php

namespace App\Models;

use App\Services\CmsService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = [
        'quote',
        'author_name',
        'author_role',
        'photo_path',
        'rating',
        'product_name',
        'review_date',
        'sort_order',
        'is_active',
        'is_featured',
        'is_visible',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'sort_order' => 'integer',
            'review_date' => 'date',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'is_visible' => 'boolean',
        ];
    }

    public function scopePubliclyVisible(Builder $query): Builder
    {
        return $query->where('is_active', true)->where('is_visible', true);
    }

    public function getPhotoUrlAttribute(): string
    {
        return CmsService::assetUrl($this->photo_path);
    }

    public function getDisplayInitialsAttribute(): string
    {
        $name = trim((string) $this->author_name);
        if ($name === '') {
            return 'JC';
        }

        $parts = preg_split('/\s+/', $name, -1, PREG_SPLIT_NO_EMPTY);
        if (!$parts) {
            return 'JC';
        }

        $initials = strtoupper(mb_substr($parts[0], 0, 1));
        if (count($parts) > 1) {
            $initials .= strtoupper(mb_substr($parts[count($parts) - 1], 0, 1));
        }

        return $initials;
    }
}
