<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('phone', 20)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('address', 255)->nullable();
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('total_debt')->default(0);   // Deuda total en centavos/pesos
            $table->unsignedBigInteger('total_paid')->default(0);   // Total pagado histórico
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            // Índices
            $table->index('name');
            $table->index('phone');
            $table->index('total_debt');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};