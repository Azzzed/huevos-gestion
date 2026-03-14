<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('debt_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')
                  ->constrained('customers')
                  ->cascadeOnDelete();
            $table->foreignId('sale_id')
                  ->nullable()
                  ->constrained('sales')
                  ->nullOnDelete();
            $table->unsignedBigInteger('amount');
            $table->enum('payment_method', ['efectivo', 'nequi', 'daviplata', 'transferencia'])
                  ->default('efectivo');
            $table->text('notes')->nullable();
            $table->timestamps();

            // Índices
            $table->index('customer_id');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('debt_payments');
    }
};