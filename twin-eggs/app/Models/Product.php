<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    // ══════════════════════════════════════════
    // CONSTANTES
    // ══════════════════════════════════════════
    public const UNITS_PER_CARTON = 30;

    public const TYPES = [
        'huevo_blanco'  => '🥚 Huevo Blanco',
        'huevo_rojo'    => '🥚 Huevo Rojo',
        'huevo_criollo' => '🥚 Huevo Criollo',
        'otro'          => '📦 Otro',
    ];

    // ══════════════════════════════════════════
    // FILLABLE
    // ══════════════════════════════════════════
    protected $fillable = [
        'name',
        'slug',
        'type',
        'description',
        'price_unit',
        'price_carton',
        'stock_units',
        'image_path',
        'color_hex',
        'is_active',
    ];

    protected $casts = [
        'price_unit'   => 'integer',
        'price_carton' => 'integer',
        'stock_units'  => 'integer',
        'is_active'    => 'boolean',
    ];

    // ══════════════════════════════════════════
    // RELACIONES
    // ══════════════════════════════════════════
    public function saleItems(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    // ══════════════════════════════════════════
    // ACCESSORS
    // ══════════════════════════════════════════
    public function getFormattedPriceUnitAttribute(): string
    {
        return '$' . number_format($this->price_unit, 0, ',', '.');
    }

    public function getFormattedPriceCartonAttribute(): string
    {
        return '$' . number_format($this->price_carton, 0, ',', '.');
    }

    public function getStockCartonsAttribute(): int
    {
        return intdiv($this->stock_units, self::UNITS_PER_CARTON);
    }

    public function getStockRemainingUnitsAttribute(): int
    {
        return $this->stock_units % self::UNITS_PER_CARTON;
    }

    public function getStockDisplayAttribute(): string
    {
        $cartons = $this->stock_cartons;
        $units = $this->stock_remaining_units;

        if ($cartons > 0 && $units > 0) {
            return "{$cartons} cartones + {$units} uds";
        } elseif ($cartons > 0) {
            return "{$cartons} cartones";
        } else {
            return "{$units} unidades";
        }
    }

    public function getTypeLabelAttribute(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }

    public function getImageUrlAttribute(): ?string
    {
        if ($this->image_path && file_exists(public_path($this->image_path))) {
            return asset($this->image_path);
        }
        return null;
    }

    // ══════════════════════════════════════════
    // MÉTODOS DE NEGOCIO
    // ══════════════════════════════════════════
    public function hasStock(int $units): bool
    {
        return $this->stock_units >= $units;
    }

    public function hasCartonsInStock(int $cartons): bool
    {
        return $this->stock_units >= ($cartons * self::UNITS_PER_CARTON);
    }

    public function deductStock(int $units): bool
    {
        if (!$this->hasStock($units)) {
            return false;
        }

        $this->decrement('stock_units', $units);
        return true;
    }

    public function addStock(int $units): void
    {
        $this->increment('stock_units', $units);
    }

    // ══════════════════════════════════════════
    // SCOPES
    // ══════════════════════════════════════════
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeWithStock($query)
    {
        return $query->where('stock_units', '>', 0);
    }

    public function scopeByType($query, string $type)
    {
        return $query->where('type', $type);
    }
}