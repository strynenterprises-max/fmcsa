<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CarrierList extends Model
{
    protected $fillable = [
        'company_id',
        'created_by',
        'name',
        'description',
        'color',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(CarrierListItem::class);
    }

    public function carriers(): BelongsToMany
    {
        return $this->belongsToMany(Carrier::class, 'carrier_list_items')
            ->withPivot(['company_id', 'added_by'])
            ->withTimestamps();
    }
}
