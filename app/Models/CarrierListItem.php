<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CarrierListItem extends Model
{
    protected $fillable = [
        'carrier_list_id',
        'company_id',
        'carrier_id',
        'added_by',
    ];

    public function list(): BelongsTo
    {
        return $this->belongsTo(CarrierList::class, 'carrier_list_id');
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function carrier(): BelongsTo
    {
        return $this->belongsTo(Carrier::class);
    }
}
