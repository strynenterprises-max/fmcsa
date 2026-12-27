<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Cache;

class BillingSetting extends Model
{
    public const CACHE_KEY = 'carriernex_active_billing_setting';

    protected $fillable = [
        'standard_collection_rate',
        'currency',
        'invoice_due_days',
        'tax_rate_percent',
        'default_max_outstanding_balance',
        'is_active',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'standard_collection_rate' => 'decimal:5',
            'invoice_due_days' => 'integer',
            'tax_rate_percent' => 'decimal:2',
            'default_max_outstanding_balance' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function updatedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public static function current(): self
    {
        $cached = Cache::remember(self::CACHE_KEY, 300, function () {
            $setting = static::where('is_active', true)->latest('id')->first();
            if (! $setting) {
                $setting = static::create([
                    'standard_collection_rate' => '0.05000',
                    'currency' => 'USD',
                    'invoice_due_days' => 7,
                    'tax_rate_percent' => '0.00',
                    'is_active' => true,
                ]);
            }

            return [
                'id' => $setting->id,
                'standard_collection_rate' => (string) $setting->standard_collection_rate,
                'currency' => (string) $setting->currency,
                'invoice_due_days' => (int) $setting->invoice_due_days,
                'tax_rate_percent' => (string) $setting->tax_rate_percent,
                'default_max_outstanding_balance' => $setting->default_max_outstanding_balance !== null
                    ? (string) $setting->default_max_outstanding_balance
                    : null,
                'is_active' => (bool) $setting->is_active,
            ];
        });

        if (is_array($cached)) {
            $model = new static();
            $model->forceFill($cached);
            $model->exists = true;

            return $model;
        }

        Cache::forget(self::CACHE_KEY);

        return static::where('is_active', true)->latest('id')->firstOrFail();
    }

    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
