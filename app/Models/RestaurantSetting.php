<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantSetting extends Model
{
    protected $fillable = [
        'name',
        'address',
        'phones',
        'social_links',
        'max_guests_per_hour',
    ];

    protected function casts(): array
    {
        return [
            'phones' => 'array',
            'social_links' => 'array',
        ];
    }

    public static function current(): self
    {
        return static::query()->firstOrFail();
    }
}
