<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = [
        'key',
        'group',
        'value',
    ];

    public static function setValue(string $key, mixed $value, string $group = 'general'): self
    {
        $stored = is_array($value) ? json_encode($value, JSON_UNESCAPED_UNICODE) : $value;

        return static::updateOrCreate(
            ['key' => $key],
            ['group' => $group, 'value' => $stored]
        );
    }
}
