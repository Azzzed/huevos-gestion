@extends('layouts.app')
@section('title', 'Nuevo Producto')

@section('content')
<div class="max-w-lg mx-auto">
    <div class="mb-6">
        <a href="{{ route('products.index') }}" class="text-egg-500 hover:text-egg-700 text-sm">← Volver a productos</a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
        <h2 class="text-xl font-extrabold text-gray-900 mb-6">➕ Nuevo Producto</h2>

        <form method="POST" action="{{ route('products.store') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Nombre *</label>
                <input type="text" name="name" required value="{{ old('name') }}" placeholder="Ej: Huevo Blanco AA"
                       class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-egg-500 focus:border-egg-500">
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Tipo *</label>
                <select name="type" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-egg-500 focus:border-egg-500">
                    @foreach($types as $key => $label)
                        <option value="{{ $key }}" {{ old('type') === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Precio Unidad *</label>
                    <input type="number" name="price_unit" required value="{{ old('price_unit', 600) }}" min="0"
                           class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-egg-500 focus:border-egg-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Precio Cartón *</label>
                    <input type="number" name="price_carton" required value="{{ old('price_carton', 15000) }}" min="0"
                           class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-egg-500 focus:border-egg-500">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Stock Inicial (unidades) *</label>
                <input type="number" name="stock_units" required value="{{ old('stock_units', 0) }}" min="0"
                       class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-egg-500 focus:border-egg-500">
                <p class="text-xs text-gray-400 mt-1">1 cartón = 30 unidades</p>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Color</label>
                <input type="color" name="color_hex" value="{{ old('color_hex', '#F59E0B') }}"
                       class="w-16 h-10 rounded-lg border border-gray-200 cursor-pointer">
            </div>

            <div class="flex gap-3 pt-4">
                <a href="{{ route('products.index') }}" class="flex-1 py-3 bg-gray-100 text-gray-600 rounded-xl font-bold text-center hover:bg-gray-200 transition">Cancelar</a>
                <button type="submit" class="flex-1 py-3 bg-egg-500 text-white rounded-xl font-bold hover:bg-egg-600 transition">✅ Crear Producto</button>
            </div>
        </form>
    </div>
</div>
@endsection
