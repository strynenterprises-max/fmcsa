<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CarrierSafetyRating extends Model
{
    protected $fillable = ['carrier_snapshot_id', 'rating', 'rating_date', 'review_date', 'review_type', 'notes'];

    protected function casts(): array
    {
        return [
            'rating_date' => 'date',
            'review_date' => 'date',
        ];
    }

    public function snapshot(): BelongsTo
    {
        return $this->belongsTo(CarrierSnapshot::class, 'carrier_snapshot_id');
    }
}
