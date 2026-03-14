<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sale_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')
                  ->constrained('sales')
                  ->cascadeOnDelete();
            $table->foreignId('product_id')
                  ->constrained('products')
                  ->restrictOnDelete();
            $table->enum('unit_type', ['unidad', 'carton'])->default('unidad');
            $table->unsignedInteger('quantity');              // Cantidad vendida (unidades o cartones)
            $table->unsignedInteger('units_deducted');        // Unidades reales descontadas del stock
            $table->unsignedInteger('unit_price');            // Precio unitario aplicado
            $table->unsignedBigInteger('subtotal');
            $table->timestamps();

            // Índices
            $table->index(['sale_id', 'product_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sale_items');
    }
};