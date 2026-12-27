<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UsageRecord extends Model
{
    protected $fillable = [
        'company_id',
        'user_id',
        'carrier_id',
        'collection_job_id',
        'invoice_id',
        'usage_type',
        'quantity',
        'unit_price',
        'total_amount',
        'currency',
        'billing_period',
        'idempotency_key',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'unit_price' => 'decimal:5',
            'total_amount' => 'decimal:5',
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

    public function collectionJob(): BelongsTo
    {
        return $this->belongsTo(ScrapingJob::class, 'collection_job_id');
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }
}
