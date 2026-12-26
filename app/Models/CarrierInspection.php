<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CarrierInspection extends Model
{
    protected $fillable = [
        'carrier_snapshot_id', 'country', 'total_inspections', 'vehicle_inspections',
        'driver_inspections', 'hazmat_inspections', 'iep_inspections',
        'vehicle_oos', 'driver_oos', 'hazmat_oos',
        'vehicle_oos_pct', 'driver_oos_pct', 'hazmat_oos_pct',
        'national_vehicle_oos_pct', 'national_driver_oos_pct', 'national_hazmat_oos_pct',
        'reference_date',
    ];

    protected function casts(): array
    {
        return ['reference_date' => 'date'];
    }

    public function snapshot(): BelongsTo
    {
        return $this->belongsTo(CarrierSnapshot::class, 'carrier_snapshot_id');
    }
}
