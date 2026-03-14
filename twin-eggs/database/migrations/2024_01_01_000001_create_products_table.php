<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('slug', 100)->unique();
            $table->enum('type', ['huevo_blanco', 'huevo_rojo', 'huevo_criollo', 'otro'])
                  ->default('huevo_blanco');
            $table->string('description', 255)->nullable();
            $table->unsignedInteger('price_unit')->default(0);      // Precio por unidad (huevo)
            $table->unsignedInteger('price_carton')->default(0);    // Precio por cartón (30 uds)
            $table->unsignedInteger('stock_units')->default(0);     // Stock en unidades
            $table->string('image_path', 255)->nullable();
            $table->string('color_hex', 7)->default('#F59E0B');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            // Índices
            $table->index('type');
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};