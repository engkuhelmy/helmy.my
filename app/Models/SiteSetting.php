<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SiteSetting extends Model
{
    protected $fillable = ['key', 'value', 'group'];

    public static function allAsMap(): array
    {
        return Cache::remember('site_settings_map', 300, function () {
            return static::query()->pluck('value', 'key')->toArray();
        });
    }

    public static function setValue(string $key, ?string $value, string $group = 'general'): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => $value ?? '', 'group' => $group]
        );
        Cache::forget('site_settings_map');
    }

    public static function clearCache(): void
    {
        Cache::forget('site_settings_map');
    }
}
