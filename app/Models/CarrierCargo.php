<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CarrierCargo extends Model
{
    protected $table = 'carrier_cargo';

    protected $fillable = ['carrier_snapshot_id', 'cargo_type', 'is_selected'];

    protected function casts(): array
    {
        return ['is_selected' => 'boolean'];
    }

    public function snapshot(): BelongsTo
    {
        return $this->belongsTo(CarrierSnapshot::class, 'carrier_snapshot_id');
    }
}
