<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SaleItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'sale_id',
        'product_id',
        'unit_type',
        'quantity',
        'units_deducted',
        'unit_price',
        'subtotal',
    ];

    protected $casts = [
        'quantity'       => 'integer',
        'units_deducted' => 'integer',
        'unit_price'     => 'integer',
        'subtotal'       => 'integer',
    ];

    // ══════════════════════════════════════════
    // RELACIONES
    // ══════════════════════════════════════════
    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    // ══════════════════════════════════════════
    // ACCESSORS
    // ══════════════════════════════════════════
    public function getFormattedSubtotalAttribute(): string
    {
        return '$' . number_format($this->subtotal, 0, ',', '.');
    }

    public function getUnitTypeLabelAttribute(): string
    {
        return $this->unit_type === 'carton' ? 'Cartón' : 'Unidad';
    }

    public function getQuantityDisplayAttribute(): string
    {
        $label = $this->unit_type === 'carton' ? 'cartón' : 'unidad';
        $plural = $this->quantity > 1 ? ($this->unit_type === 'carton' ? 'cartones' : 'unidades') : $label;

        return "{$this->quantity} {$plural}";
    }
}