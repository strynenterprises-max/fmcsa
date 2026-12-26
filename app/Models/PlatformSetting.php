<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class PlatformSetting extends Model
{
    protected $fillable = ['key', 'value', 'type', 'group'];

    public static function getValue(string $key, mixed $default = null): mixed
    {
        $settings = Cache::remember('platform_settings_map', 300, function () {
            return static::all()
                ->mapWithKeys(fn (self $item) => [
                    $item->key => ['value' => $item->value, 'type' => $item->type],
                ])
                ->all();
        });

        if (! is_array($settings)) {
            Cache::forget('platform_settings_map');
            $settings = static::all()
                ->mapWithKeys(fn (self $item) => [
                    $item->key => ['value' => $item->value, 'type' => $item->type],
                ])
                ->all();
        }

        $setting = $settings[$key] ?? null;
        if (! $setting) {
            return $default;
        }

        return match ($setting['type']) {
            'boolean' => filter_var($setting['value'], FILTER_VALIDATE_BOOLEAN),
            'integer' => (int) $setting['value'],
            'json' => json_decode((string) $setting['value'], true),
            default => $setting['value'],
        };
    }

    public static function setValue(string $key, mixed $value, string $type = 'string', string $group = 'general'): self
    {
        $stored = match ($type) {
            'boolean' => $value ? '1' : '0',
            'json' => json_encode($value),
            default => (string) $value,
        };

        $setting = static::updateOrCreate(
            ['key' => $key],
            ['value' => $stored, 'type' => $type, 'group' => $group]
        );

        Cache::forget('platform_settings_map');

        return $setting;
    }
}
