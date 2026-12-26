<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompanyUsage extends Model
{
    protected $fillable = [
        'company_id',
        'period_month',
        'searches_count',
        'successful_collections',
        'failed_collections',
        'refreshes_count',
        'exports_count',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
