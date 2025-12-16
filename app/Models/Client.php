<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Client extends Model
{
    /** @use HasFactory<\Database\Factories\ClientFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'tema_id',
        'name',
        'email',
        'phone',
        'address',
        'city',
        'state',
        'country',
        'notes',
    ];

    /**
     * Team that owns this client
     */
    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    /**
     * Client's invoices
     */
    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    /**
     * Full formatted address
     */
    public function getFullAddressAttribute(): string
    {
        return collect([
            $this->address,
            $this->city,
            $this->state . '' . $this->postal_code,
            $this->country,
        ])->filter()->implode(',');
    }

    /**
     * Total amount invoiced
     */
    public function getTotalInvoicedAttribute(): float
    {
        return (float) $this->invoices()->sum('total');
    }
}
