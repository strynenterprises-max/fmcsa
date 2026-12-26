<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CarrierAuthority extends Model
{
    protected $fillable = ['carrier_snapshot_id', 'authority_type', 'authority_number', 'classification', 'status'];

    public function snapshot(): BelongsTo
    {
        return $this->belongsTo(CarrierSnapshot::class, 'carrier_snapshot_id');
    }
}
