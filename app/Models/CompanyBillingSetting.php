<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompanyBillingSetting extends Model
{
    protected $fillable = [
        'company_id',
        'monthly_spending_limit',
        'alert_threshold_80',
        'alert_threshold_100',
        'max_outstanding_balance',
        'billing_status',
        'suspension_reason',
        'suspended_at',
    ];

    protected function casts(): array
    {
        return [
            'monthly_spending_limit' => 'decimal:2',
            'alert_threshold_80' => 'boolean',
            'alert_threshold_100' => 'boolean',
            'max_outstanding_balance' => 'decimal:2',
            'suspended_at' => 'datetime',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function isSuspended(): bool
    {
        return $this->billing_status === 'suspended';
    }
}
