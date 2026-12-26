<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CarrierCrash extends Model
{
    protected $fillable = ['carrier_snapshot_id', 'country', 'fatal', 'injury', 'tow', 'total'];

    public function snapshot(): BelongsTo
    {
        return $this->belongsTo(CarrierSnapshot::class, 'carrier_snapshot_id');
    }
}
