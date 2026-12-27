<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Company extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'email',
        'phone',
        'country',
        'website',
        'company_size',
        'status',
        'suspended_at',
        'suspension_reason',
        'owner_id',
        'max_monthly_searches_override',
        'max_users_override',
        'max_saved_carriers_override',
        'max_concurrent_jobs_override',
        'last_activity_at',
    ];

    protected function casts(): array
    {
        return [
            'suspended_at' => 'datetime',
            'last_activity_at' => 'datetime',
        ];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'company_users')
            ->withPivot(['role', 'permissions', 'invited_by', 'joined_at', 'is_active'])
            ->withTimestamps();
    }

    public function memberships(): HasMany
    {
        return $this->hasMany(CompanyUser::class);
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    public function latestSubscription(): HasOne
    {
        return $this->hasOne(Subscription::class)->latestOfMany();
    }

    public function activeSubscription(): ?Subscription
    {
        return $this->subscriptions()
            ->with('plan')
            ->whereIn('status', ['trialing', 'active', 'grace_period'])
            ->latest('id')
            ->first();
    }

    public function companyCarriers(): HasMany
    {
        return $this->hasMany(CompanyCarrier::class);
    }

    public function savedCarriers(): BelongsToMany
    {
        return $this->belongsToMany(Carrier::class, 'company_carriers')
            ->withPivot(['saved_by', 'is_saved', 'last_viewed_at'])
            ->withTimestamps();
    }

    public function carrierLists(): HasMany
    {
        return $this->hasMany(CarrierList::class);
    }

    public function carrierNotes(): HasMany
    {
        return $this->hasMany(CarrierNote::class);
    }

    public function scrapingJobs(): HasMany
    {
        return $this->hasMany(ScrapingJob::class);
    }

    public function usages(): HasMany
    {
        return $this->hasMany(CompanyUsage::class);
    }

    public function exportJobs(): HasMany
    {
        return $this->hasMany(ExportJob::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(SubscriptionInvoice::class);
    }

    public function billingSetting(): HasOne
    {
        return $this->hasOne(CompanyBillingSetting::class);
    }

    public function getOrCreateBillingSetting(): CompanyBillingSetting
    {
        return $this->billingSetting()->firstOrCreate(
            ['company_id' => $this->id],
            [
                'alert_threshold_80' => true,
                'alert_threshold_100' => true,
                'billing_status' => 'active',
            ]
        );
    }

    public function usageRecords(): HasMany
    {
        return $this->hasMany(UsageRecord::class);
    }

    public function billingInvoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function billingAdjustments(): HasMany
    {
        return $this->hasMany(BillingAdjustment::class);
    }

    public function billingNotifications(): HasMany
    {
        return $this->hasMany(BillingNotification::class);
    }

    public function isSuspended(): bool
    {
        return $this->status === 'suspended';
    }

    public function isPendingApproval(): bool
    {
        return $this->status === 'pending_approval';
    }

    public function currentMonthUsage(): CompanyUsage
    {
        $period = now()->format('Y-m');

        return $this->usages()->firstOrCreate(
            ['period_month' => $period],
            [
                'searches_count' => 0,
                'successful_collections' => 0,
                'failed_collections' => 0,
                'refreshes_count' => 0,
                'exports_count' => 0,
            ]
        );
    }

    public function effectiveMonthlySearchLimit(): int
    {
        if ($this->max_monthly_searches_override !== null) {
            return (int) $this->max_monthly_searches_override;
        }

        return (int) ($this->activeSubscription()?->plan?->monthly_search_limit ?? 0);
    }

    public function effectiveMaxUsers(): int
    {
        if ($this->max_users_override !== null) {
            return (int) $this->max_users_override;
        }

        return (int) ($this->activeSubscription()?->plan?->max_users ?? 50);
    }

    public function effectiveMaxSavedCarriers(): int
    {
        if ($this->max_saved_carriers_override !== null) {
            return (int) $this->max_saved_carriers_override;
        }

        return (int) ($this->activeSubscription()?->plan?->max_saved_carriers ?? 100000);
    }

    public function effectiveMaxConcurrentJobs(): int
    {
        if ($this->max_concurrent_jobs_override !== null) {
            return (int) $this->max_concurrent_jobs_override;
        }

        return (int) ($this->activeSubscription()?->plan?->max_concurrent_jobs ?? 10);
    }
}
