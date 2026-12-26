<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'phone', 'password', 'is_super_admin', 'is_active', 'current_company_id', 'last_login_at'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $attributes = [
        'is_active' => true,
        'is_super_admin' => false,
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_super_admin' => 'boolean',
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }

    public function companies(): BelongsToMany
    {
        return $this->belongsToMany(Company::class, 'company_users')
            ->withPivot(['role', 'permissions', 'invited_by', 'joined_at', 'is_active'])
            ->withTimestamps();
    }

    public function companyMemberships(): HasMany
    {
        return $this->hasMany(CompanyUser::class);
    }

    public function currentCompany(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'current_company_id');
    }

    public function resolveCompany(): ?Company
    {
        if ($this->current_company_id) {
            $company = $this->companies()->where('companies.id', $this->current_company_id)->wherePivot('is_active', true)->first();
            if ($company) {
                return $company;
            }
        }

        return $this->companies()->wherePivot('is_active', true)->first();
    }

    public function isSuperAdmin(): bool
    {
        return (bool) $this->is_super_admin;
    }

    public function membershipFor(Company $company): ?CompanyUser
    {
        return $this->companyMemberships()
            ->where('company_id', $company->id)
            ->where('is_active', true)
            ->first();
    }

    public function isCompanyAdmin(Company $company): bool
    {
        $membership = $this->membershipFor($company);

        return $membership?->role === 'company_admin';
    }

    public function hasCompanyPermission(Company $company, string $permission): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        $membership = $this->membershipFor($company);
        if (! $membership) {
            return false;
        }

        if ($membership->role === 'company_admin') {
            return true;
        }

        $permissions = $membership->permissions ?? [];

        return in_array($permission, $permissions, true);
    }
}
