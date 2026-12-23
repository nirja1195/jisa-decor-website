<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Catalogue extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'cover_image_path',
        'pdf_path',
        'download_count',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function downloads(): HasMany
    {
        return $this->hasMany(CatalogueDownload::class)->latest('downloaded_at');
    }
}
