<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ScrapingJob extends Model
{
    protected $fillable = [
        'company_id',
        'user_id',
        'carrier_id',
        'snapshot_id',
        'search_type',
        'search_query',
        'is_refresh',
        'status',
        'proxy_id',
        'attempts_count',
        'error_code',
        'error_message',
        'started_at',
        'completed_at',
        'duration_ms',
    ];

    protected function casts(): array
    {
        return [
            'is_refresh' => 'boolean',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function carrier(): BelongsTo
    {
        return $this->belongsTo(Carrier::class);
    }

    public function snapshot(): BelongsTo
    {
        return $this->belongsTo(CarrierSnapshot::class, 'snapshot_id');
    }

    public function proxy(): BelongsTo
    {
        return $this->belongsTo(ProxySetting::class, 'proxy_id');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(ScrapingLog::class)->orderBy('created_at');
    }

    public function usageRecord(): HasOne
    {
        return $this->hasOne(UsageRecord::class, 'collection_job_id');
    }
}
