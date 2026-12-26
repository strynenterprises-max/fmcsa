<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompanyCarrier extends Model
{
    protected $fillable = [
        'company_id',
        'carrier_id',
        'saved_by',
        'is_saved',
        'last_viewed_at',
    ];

    protected function casts(): array
    {
        return [
            'is_saved' => 'boolean',
            'last_viewed_at' => 'datetime',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function carrier(): BelongsTo
    {
        return $this->belongsTo(Carrier::class);
    }

    public function savedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'saved_by');
    }
}
