<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FestivalSchedule extends Model
{
    protected $fillable = [
        'festival_id',
        'start_date',
        'end_date',
        'start_time',
        'end_time',
        'auto_activate',
        'auto_deactivate',
        'is_active',
        'priority',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'auto_activate' => 'boolean',
            'auto_deactivate' => 'boolean',
            'is_active' => 'boolean',
            'priority' => 'integer',
        ];
    }

    public function festival(): BelongsTo
    {
        return $this->belongsTo(Festival::class);
    }
}
