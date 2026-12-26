<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class CarrierSnapshot extends Model
{
    protected $fillable = [
        'carrier_id',
        'source_website',
        'source_url',
        'retrieved_at',
        'data_as_of_date',
        'collection_status',
        'parser_version',
        'response_hash',
        'raw_html',
        'legal_name',
        'dba_name',
        'usdot_number',
        'entity_type',
        'usdot_status',
        'out_of_service_date',
        'state_carrier_id',
        'mcs_150_form_date',
        'mcs_150_mileage',
        'mcs_150_mileage_year',
        'physical_address',
        'mailing_address',
        'phone',
        'duns_number',
        'power_units',
        'non_cmv_units',
        'drivers',
        'operating_authority_status',
        'mc_number',
        'mx_number',
        'ff_number',
        'authority_classification',
        'authority_status',
        'operation_classifications',
        'carrier_operations',
        'cargo_classifications',
        'us_inspections',
        'us_crashes',
        'canadian_inspections',
        'canadian_crashes',
        'safety_rating_data',
        'diff_from_previous',
    ];

    protected function casts(): array
    {
        return [
            'retrieved_at' => 'datetime',
            'data_as_of_date' => 'date',
            'out_of_service_date' => 'date',
            'mcs_150_form_date' => 'date',
            'operation_classifications' => 'array',
            'carrier_operations' => 'array',
            'cargo_classifications' => 'array',
            'us_inspections' => 'array',
            'us_crashes' => 'array',
            'canadian_inspections' => 'array',
            'canadian_crashes' => 'array',
            'safety_rating_data' => 'array',
            'diff_from_previous' => 'array',
        ];
    }

    public function carrier(): BelongsTo
    {
        return $this->belongsTo(Carrier::class);
    }

    public function authorities(): HasMany
    {
        return $this->hasMany(CarrierAuthority::class);
    }

    public function operations(): HasMany
    {
        return $this->hasMany(CarrierOperation::class);
    }

    public function cargo(): HasMany
    {
        return $this->hasMany(CarrierCargo::class);
    }

    public function inspections(): HasMany
    {
        return $this->hasMany(CarrierInspection::class);
    }

    public function crashes(): HasMany
    {
        return $this->hasMany(CarrierCrash::class);
    }

    public function safetyRating(): HasOne
    {
        return $this->hasOne(CarrierSafetyRating::class);
    }
}
