<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name'         => 'Huevo Blanco AA',
                'type'         => 'huevo_blanco',
                'price_unit'   => 600,
                'price_carton' => 15000,
                'stock_units'  => 300,
                'color_hex'    => '#FEFCE8',
            ],
            [
                'name'         => 'Huevo Rojo AA',
                'type'         => 'huevo_rojo',
                'price_unit'   => 650,
                'price_carton' => 16000,
                'stock_units'  => 240,
                'color_hex'    => '#FED7AA',
            ],
            [
                'name'         => 'Huevo Criollo',
                'type'         => 'huevo_criollo',
                'price_unit'   => 800,
                'price_carton' => 20000,
                'stock_units'  => 120,
                'color_hex'    => '#D4A574',
            ],
            [
                'name'         => 'Huevo Blanco A',
                'type'         => 'huevo_blanco',
                'price_unit'   => 500,
                'price_carton' => 12000,
                'stock_units'  => 180,
                'color_hex'    => '#FEF9C3',
            ],
        ];

        foreach ($products as $product) {
            Product::create(array_merge($product, [
                'slug' => Str::slug($product['name']),
            ]));
        }
    }
}
