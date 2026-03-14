<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')
                  ->nullable()
                  ->constrained('customers')
                  ->nullOnDelete();
            $table->unsignedBigInteger('subtotal')->default(0);
            $table->unsignedBigInteger('discount')->default(0);
            $table->unsignedBigInteger('total');
            $table->unsignedBigInteger('paid_amount')->default(0);  // Monto pagado
            $table->unsignedBigInteger('pending_amount')->default(0); // Monto pendiente
            $table->enum('payment_method', ['efectivo', 'nequi', 'daviplata', 'transferencia', 'mixto'])
                  ->default('efectivo');
            $table->enum('status', ['pagado', 'pendiente', 'parcial', 'cancelado'])
                  ->default('pagado');
            $table->enum('sale_type', ['unidad', 'carton', 'mixto'])
                  ->default('unidad');
            $table->text('notes')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Índices
            $table->index('customer_id');
            $table->index('status');
            $table->index('payment_method');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};