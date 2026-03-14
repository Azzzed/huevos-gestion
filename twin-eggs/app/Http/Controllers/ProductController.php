<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::withCount('saleItems')
            ->orderBy('name')
            ->paginate(20);

        return view('products.index', compact('products'));
    }

    public function create()
    {
        $types = Product::TYPES;
        return view('products.create', compact('types'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:100',
            'type'         => 'required|in:' . implode(',', array_keys(Product::TYPES)),
            'description'  => 'nullable|string|max:255',
            'price_unit'   => 'required|integer|min:0',
            'price_carton' => 'required|integer|min:0',
            'stock_units'  => 'required|integer|min:0',
            'color_hex'    => 'nullable|string|max:7',
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        Product::create($validated);

        return redirect()->route('products.index')
            ->with('success', 'Producto creado exitosamente');
    }

    public function edit(Product $product)
    {
        $types = Product::TYPES;
        return view('products.edit', compact('product', 'types'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:100',
            'type'         => 'required|in:' . implode(',', array_keys(Product::TYPES)),
            'description'  => 'nullable|string|max:255',
            'price_unit'   => 'required|integer|min:0',
            'price_carton' => 'required|integer|min:0',
            'stock_units'  => 'required|integer|min:0',
            'color_hex'    => 'nullable|string|max:7',
            'is_active'    => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        $product->update($validated);

        return redirect()->route('products.index')
            ->with('success', 'Producto actualizado exitosamente');
    }

    /**
     * Actualizar stock (AJAX).
     */
    public function updateStock(Request $request, Product $product)
    {
        $validated = $request->validate([
            'stock_units' => 'required|integer|min:0',
        ]);

        $product->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Stock actualizado',
            'stock'   => [
                'units'   => $product->stock_units,
                'display' => $product->stock_display,
            ],
        ]);
    }

    /**
     * Agregar stock.
     */
    public function addStock(Request $request, Product $product)
    {
        $validated = $request->validate([
            'quantity'  => 'required|integer|min:1',
            'unit_type' => 'required|in:unidad,carton',
        ]);

        $unitsToAdd = $validated['unit_type'] === 'carton'
            ? $validated['quantity'] * Product::UNITS_PER_CARTON
            : $validated['quantity'];

        $product->addStock($unitsToAdd);

        return response()->json([
            'success' => true,
            'message' => "Se agregaron {$unitsToAdd} unidades al stock",
            'stock'   => [
                'units'   => $product->stock_units,
                'display' => $product->stock_display,
            ],
        ]);
    }
}