<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RentPayment extends Model
{
    use HasFactory;

    /**
     * Mass assignable attributes
     */
    protected $fillable = [
        'tenant_id',
        'amount',
        'payment_date',
        'payment_mode',
    ];

    /**
     * Casts
     * Automatically cast payment_date to Carbon instance
     */
    protected $casts = [
        'payment_date' => 'date',
        'amount' => 'decimal:2', // optional, for currency formatting
    ];

    /**
     * Relationship: A RentPayment belongs to a Tenant
     */
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * Optional helper: Format amount for display
     */
    public function getFormattedAmountAttribute(): string
    {
        return number_format($this->amount, 2);
    }
}
