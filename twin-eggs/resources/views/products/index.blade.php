@extends('layouts.app')
@section('title', 'Productos')

@section('content')
<div>
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-extrabold text-gray-900">📦 Productos</h2>
        <a href="{{ route('products.create') }}" class="px-4 py-2 bg-egg-500 text-white rounded-xl text-sm font-bold hover:bg-egg-600 transition">
            ➕ Nuevo Producto
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
        @foreach($products as $product)
            <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden card-hover"
                 x-data="{ editing: false, qty: {{ $product->stock_units }} }">

                <div class="aspect-video bg-gradient-to-br from-egg-50 to-egg-100 flex items-center justify-center relative">
                    @if($product->image_url)
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                    @else
                        <span class="text-6xl">🥚</span>
                    @endif

                    <div class="absolute top-2 right-2">
                        <span class="px-2 py-1 rounded-full text-xs font-bold
                                    {{ $product->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                            {{ $product->is_active ? 'Activo' : 'Inactivo' }}
                        </span>
                    </div>
                </div>

                <div class="p-4">
                    <h3 class="font-bold text-gray-900">{{ $product->name }}</h3>
                    <p class="text-xs text-gray-500 mt-1">{{ $product->type_label }}</p>

                    <div class="grid grid-cols-2 gap-2 mt-3 text-center">
                        <div class="bg-gray-50 rounded-lg p-2">
                            <p class="text-xs text-gray-500">Unidad</p>
                            <p class="font-bold text-gray-800">{{ $product->formatted_price_unit }}</p>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-2">
                            <p class="text-xs text-gray-500">Cartón</p>
                            <p class="font-bold text-gray-800">{{ $product->formatted_price_carton }}</p>
                        </div>
                    </div>

                    {{-- Stock --}}
                    <div class="mt-3 p-3 rounded-xl {{ $product->stock_units < 30 ? 'bg-red-50' : ($product->stock_units < 60 ? 'bg-yellow-50' : 'bg-green-50') }}">
                        <div x-show="!editing">
                            <p class="text-xs text-gray-500 text-center">Stock</p>
                            <p class="text-2xl font-extrabold text-center {{ $product->stock_units < 30 ? 'text-red-600' : ($product->stock_units < 60 ? 'text-yellow-600' : 'text-green-600') }}">
                                {{ $product->stock_units }}
                            </p>
                            <p class="text-xs text-gray-500 text-center">{{ $product->stock_display }}</p>
                            <button @click="editing = true"
                                    class="w-full mt-2 py-1.5 bg-white text-gray-700 rounded-lg text-xs font-bold border border-gray-200 hover:bg-gray-50">
                                ✏️ Editar Stock
                            </button>
                        </div>

                        <form x-show="editing" x-transition
                              @submit.prevent="
                                  fetch('{{ route('products.stock.update', $product) }}', {
                                      method: 'PATCH',
                                      headers: {
                                          'Content-Type': 'application/json',
                                          'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                                          'Accept': 'application/json'
                                      },
                                      body: JSON.stringify({ stock_units: parseInt(qty) })
                                  }).then(r => r.json()).then(d => {
                                      if(d.success) { editing = false; location.reload(); }
                                  })
                              ">
                            <input type="number" x-model="qty" min="0"
                                   class="w-full px-3 py-2 rounded-lg border border-gray-300 text-center text-lg font-bold">
                            <div class="flex gap-2 mt-2">
                                <button type="submit" class="flex-1 py-1.5 bg-green-500 text-white rounded-lg text-xs font-bold">✓</button>
                                <button type="button" @click="editing = false; qty = {{ $product->stock_units }}" class="flex-1 py-1.5 bg-gray-200 text-gray-600 rounded-lg text-xs font-bold">✕</button>
                            </div>
                        </form>
                    </div>

                    <a href="{{ route('products.edit', $product) }}"
                       class="block mt-3 text-center py-2 text-egg-600 hover:bg-egg-50 rounded-lg transition text-sm font-medium">
                        ⚙️ Editar Producto
                    </a>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-6">
        {{ $products->links() }}
    </div>
</div>
@endsection
