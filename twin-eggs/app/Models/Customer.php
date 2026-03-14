<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\ManagesDebt;

class Customer extends Model
{

    use HasFactory, SoftDeletes, ManagesDebt;
    protected $fillable = [
        'name',
        'phone',
        'email',
        'address',
        'notes',
        'total_debt',
        'total_paid',
        'is_active',
    ];

    protected $casts = [
        'total_debt' => 'integer',
        'total_paid' => 'integer',
        'is_active'  => 'boolean',
    ];

    // ══════════════════════════════════════════
    // RELACIONES
    // ══════════════════════════════════════════
    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    public function debtPayments(): HasMany
    {
        return $this->hasMany(DebtPayment::class);
    }

    public function pendingSales(): HasMany
    {
        return $this->hasMany(Sale::class)->whereIn('status', ['pendiente', 'parcial']);
    }

    // ══════════════════════════════════════════
    // ACCESSORS
    // ══════════════════════════════════════════
    public function getFormattedDebtAttribute(): string
    {
        return '$' . number_format($this->total_debt, 0, ',', '.');
    }

    public function getFormattedPaidAttribute(): string
    {
        return '$' . number_format($this->total_paid, 0, ',', '.');
    }

    public function getInitialsAttribute(): string
    {
        $words = explode(' ', $this->name);
        $initials = '';

        foreach (array_slice($words, 0, 2) as $word) {
            $initials .= strtoupper(substr($word, 0, 1));
        }

        return $initials;
    }

    public function getHasDebtAttribute(): bool
    {
        return $this->total_debt > 0;
    }

    public function getDebtLevelAttribute(): string
    {
        if ($this->total_debt === 0) return 'none';
        if ($this->total_debt < 50000) return 'low';
        if ($this->total_debt < 150000) return 'medium';
        return 'high';
    }

    // ══════════════════════════════════════════
    // MÉTODOS DE NEGOCIO
    // ══════════════════════════════════════════
    public function addDebt(int $amount): void
    {
        $this->increment('total_debt', $amount);
    }

    public function reduceDebt(int $amount): int
    {
        $actualPayment = min($amount, $this->total_debt);

        if ($actualPayment > 0) {
            $this->decrement('total_debt', $actualPayment);
            $this->increment('total_paid', $actualPayment);
        }

        return $actualPayment;
    }

    public function recalculateDebt(): void
    {
        $pendingTotal = $this->sales()
            ->whereIn('status', ['pendiente', 'parcial'])
            ->sum('pending_amount');

        $this->update(['total_debt' => $pendingTotal]);
    }

    // ══════════════════════════════════════════
    // SCOPES
    // ══════════════════════════════════════════
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeWithDebt($query)
    {
        return $query->where('total_debt', '>', 0);
    }

    public function scopeSearch($query, string $term)
    {
        return $query->where(function ($q) use ($term) {
            $q->where('name', 'ilike', "%{$term}%")
              ->orWhere('phone', 'ilike', "%{$term}%");
        });
    }
}