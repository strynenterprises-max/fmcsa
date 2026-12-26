<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Carrier extends Model
{
    use HasFactory;

    protected $fillable = [
        'usdot_number',
        'mc_number',
        'mx_number',
        'ff_number',
        'legal_name',
        'dba_name',
        'entity_type',
        'usdot_status',
        'operating_authority_status',
        'physical_address',
        'physical_state',
        'mailing_address',
        'phone',
        'power_units',
        'non_cmv_units',
        'drivers',
        'safety_rating',
        'last_snapshot_at',
        'latest_snapshot_id',
    ];

    protected function casts(): array
    {
        return [
            'last_snapshot_at' => 'datetime',
        ];
    }

    public function snapshots(): HasMany
    {
        return $this->hasMany(CarrierSnapshot::class)->orderByDesc('retrieved_at')->orderByDesc('id');
    }

    public function latestSnapshot(): BelongsTo
    {
        return $this->belongsTo(CarrierSnapshot::class, 'latest_snapshot_id');
    }

    public function companyCarriers(): HasMany
    {
        return $this->hasMany(CompanyCarrier::class);
    }

    public function scrapingJobs(): HasMany
    {
        return $this->hasMany(ScrapingJob::class);
    }
}
