<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DebtPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'sale_id',
        'amount',
        'payment_method',
        'notes',
    ];

    protected $casts = [
        'amount' => 'integer',
    ];

    // ══════════════════════════════════════════
    // RELACIONES
    // ══════════════════════════════════════════
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    // ══════════════════════════════════════════
    // ACCESSORS
    // ══════════════════════════════════════════
    public function getFormattedAmountAttribute(): string
    {
        return '$' . number_format($this->amount, 0, ',', '.');
    }

    public function getPaymentMethodLabelAttribute(): string
    {
        return Sale::PAYMENT_METHODS[$this->payment_method] ?? $this->payment_method;
    }
}