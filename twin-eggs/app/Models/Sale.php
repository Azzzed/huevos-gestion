<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Sale extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUS_PAGADO = 'pagado';
    public const STATUS_PENDIENTE = 'pendiente';
    public const STATUS_PARCIAL = 'parcial';
    public const STATUS_CANCELADO = 'cancelado';

    public const PAYMENT_METHODS = [
        'efectivo'     => '💵 Efectivo',
        'nequi'        => '💜 Nequi',
        'daviplata'    => '🧡 Daviplata',
        'transferencia'=> '🏦 Transferencia',
        'mixto'        => '🔀 Mixto',
    ];

    protected $fillable = [
        'customer_id',
        'subtotal',
        'discount',
        'total',
        'paid_amount',
        'pending_amount',
        'payment_method',
        'status',
        'sale_type',
        'notes',
        'paid_at',
    ];

    protected $casts = [
        'subtotal'       => 'integer',
        'discount'       => 'integer',
        'total'          => 'integer',
        'paid_amount'    => 'integer',
        'pending_amount' => 'integer',
        'paid_at'        => 'datetime',
    ];

    // ══════════════════════════════════════════
    // RELACIONES
    // ══════════════════════════════════════════
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class)->withDefault([
            'name' => 'Cliente General',
        ]);
    }

    public function items(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(DebtPayment::class);
    }

    // ══════════════════════════════════════════
    // ACCESSORS
    // ══════════════════════════════════════════
    public function getFormattedTotalAttribute(): string
    {
        return '$' . number_format($this->total, 0, ',', '.');
    }

    public function getFormattedPaidAttribute(): string
    {
        return '$' . number_format($this->paid_amount, 0, ',', '.');
    }

    public function getFormattedPendingAttribute(): string
    {
        return '$' . number_format($this->pending_amount, 0, ',', '.');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pagado'    => '✅ Pagado',
            'pendiente' => '🔴 Pendiente',
            'parcial'   => '🟡 Parcial',
            'cancelado' => '❌ Cancelado',
            default     => $this->status,
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'pagado'    => 'green',
            'pendiente' => 'red',
            'parcial'   => 'yellow',
            'cancelado' => 'gray',
            default     => 'gray',
        };
    }

    public function getPaymentMethodLabelAttribute(): string
    {
        return self::PAYMENT_METHODS[$this->payment_method] ?? $this->payment_method;
    }

    public function getIsPendingAttribute(): bool
    {
        return in_array($this->status, [self::STATUS_PENDIENTE, self::STATUS_PARCIAL]);
    }

    // ══════════════════════════════════════════
    // MÉTODOS DE NEGOCIO
    // ══════════════════════════════════════════
    public function applyPayment(int $amount): int
    {
        $actualPayment = min($amount, $this->pending_amount);

        $this->paid_amount += $actualPayment;
        $this->pending_amount -= $actualPayment;

        if ($this->pending_amount <= 0) {
            $this->status = self::STATUS_PAGADO;
            $this->paid_at = now();
        } else {
            $this->status = self::STATUS_PARCIAL;
        }

        $this->save();

        return $actualPayment;
    }

    public function calculateTotals(): void
    {
        $this->subtotal = $this->items()->sum('subtotal');
        $this->total = $this->subtotal - $this->discount;
        $this->pending_amount = $this->total - $this->paid_amount;

        if ($this->pending_amount <= 0) {
            $this->status = self::STATUS_PAGADO;
            $this->pending_amount = 0;
        }

        $this->save();
    }

    // ══════════════════════════════════════════
    // SCOPES
    // ══════════════════════════════════════════
    public function scopeToday($query)
    {
        return $query->whereDate('created_at', today());
    }

    public function scopePending($query)
    {
        return $query->whereIn('status', [self::STATUS_PENDIENTE, self::STATUS_PARCIAL]);
    }

    public function scopePaid($query)
    {
        return $query->where('status', self::STATUS_PAGADO);
    }

    public function scopeByPaymentMethod($query, string $method)
    {
        return $query->where('payment_method', $method);
    }

    public function scopeByDate($query, string $date)
    {
        return $query->whereDate('created_at', $date);
    }
}