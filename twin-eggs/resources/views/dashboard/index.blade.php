@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div>
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-extrabold text-gray-900">📊 Dashboard</h1>
            <p class="text-gray-500 text-sm">Resumen del {{ \Carbon\Carbon::parse($date)->format('d/m/Y') }}</p>
        </div>

        <form method="GET" class="flex items-center gap-2">
            <input type="date" name="date" value="{{ $date }}"
                   class="px-4 py-2 rounded-xl border border-gray-200 text-sm focus:ring-egg-500 focus:border-egg-500"
                   onchange="this.form.submit()">
        </form>
    </div>

    {{-- MÉTRICAS PRINCIPALES --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        {{-- Ventas Hoy --}}
        <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Ventas Hoy</p>
                    <p class="text-3xl font-extrabold text-gray-900 mt-1">{{ $metrics['total_sales'] }}</p>
                </div>
                <div class="w-12 h-12 bg-egg-100 rounded-xl flex items-center justify-center">
                    <span class="text-2xl">🛒</span>
                </div>
            </div>
            <p class="text-xs text-gray-400 mt-2">{{ $metrics['units_sold'] }} huevos vendidos</p>
        </div>

        {{-- Recaudado Efectivo --}}
        <div class="bg-white rounded-2xl p-5 border border-green-100 shadow-sm card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-600 text-sm font-medium">💵 Efectivo</p>
                    <p class="text-2xl font-extrabold text-green-800 mt-1">
                        ${{ number_format($metrics['cash_revenue'], 0, ',', '.') }}
                    </p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                    <span class="text-2xl">💵</span>
                </div>
            </div>
        </div>

        {{-- Recaudado Digital --}}
        <div class="bg-white rounded-2xl p-5 border border-purple-100 shadow-sm card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-600 text-sm font-medium">📱 Digital</p>
                    <p class="text-2xl font-extrabold text-purple-800 mt-1">
                        ${{ number_format($metrics['digital_revenue'], 0, ',', '.') }}
                    </p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                    <span class="text-2xl">💳</span>
                </div>
            </div>
            <p class="text-xs text-gray-400 mt-2">Nequi, Daviplata, Transferencias</p>
        </div>

        {{-- Deuda Total --}}
        <div class="bg-white rounded-2xl p-5 border border-red-100 shadow-sm card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-red-600 text-sm font-medium">📋 Deuda Total</p>
                    <p class="text-2xl font-extrabold text-red-700 mt-1">
                        ${{ number_format($totalDebt, 0, ',', '.') }}
                    </p>
                </div>
                <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center">
                    <span class="text-2xl">⚠️</span>
                </div>
            </div>
            <p class="text-xs text-gray-400 mt-2">{{ $debtorsCount }} clientes con deuda</p>
        </div>
    </div>

    {{-- CONTENIDO PRINCIPAL --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- TOP PRODUCTOS --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">🏆 Más Vendidos Hoy</h3>

            @if($topProducts->isEmpty())
                <div class="text-center py-8">
                    <span class="text-4xl block mb-2">🥚</span>
                    <p class="text-gray-400 text-sm">Sin ventas hoy</p>
                </div>
            @else
                <div class="space-y-3">
                    @foreach($topProducts as $index => $item)
                        @php
                            $product = $item->product;
                            $medals = ['🥇', '🥈', '🥉', '4️⃣', '5️⃣'];
                            $maxUnits = $topProducts->first()->total_units;
                            $percentage = $maxUnits > 0 ? ($item->total_units / $maxUnits) * 100 : 0;
                        @endphp
                        <div class="flex items-center gap-3">
                            <span class="text-xl w-6 text-center">{{ $medals[$index] ?? '🔸' }}</span>

                            <div class="w-10 h-10 rounded-xl flex items-center justify-center text-lg bg-egg-100">
                                🥚
                            </div>

                            <div class="flex-1">
                                <div class="flex justify-between items-center mb-1">
                                    <span class="text-sm font-semibold text-gray-800">{{ $product->name ?? 'Producto' }}</span>
                                    <span class="text-sm font-bold text-egg-600">{{ $item->total_units }} uds</span>
                                </div>
                                <div class="w-full bg-gray-100 rounded-full h-2 overflow-hidden">
                                    <div class="h-full bg-egg-400 rounded-full transition-all duration-500"
                                         style="width: {{ $percentage }}%"></div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- ÚLTIMAS VENTAS --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-gray-900">🕐 Últimas Ventas</h3>
                <a href="{{ route('sales.history') }}" class="text-egg-600 text-sm hover:underline">Ver todas →</a>
            </div>

            @if($latestSales->isEmpty())
                <div class="text-center py-8">
                    <span class="text-4xl block mb-2">📋</span>
                    <p class="text-gray-400 text-sm">Sin ventas hoy</p>
                </div>
            @else
                <div class="space-y-2 max-h-80 overflow-y-auto scrollbar-thin">
                    @foreach($latestSales as $sale)
                        <a href="{{ route('sales.show', $sale) }}"
                           class="flex items-center justify-between p-3 rounded-xl hover:bg-gray-50 transition">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold
                                            {{ $sale->status === 'pagado' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                    {{ $sale->status === 'pagado' ? '✓' : '!' }}
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-800">
                                        {{ $sale->customer->name ?? 'Cliente General' }}
                                    </p>
                                    <p class="text-xs text-gray-400">{{ $sale->created_at->format('h:i A') }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-bold text-gray-900">{{ $sale->formatted_total }}</p>
                                <p class="text-xs text-gray-400">{{ $sale->items->sum('units_deducted') }} uds</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- STOCK BAJO --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">⚠️ Stock Bajo</h3>

            @if($lowStockProducts->isEmpty())
                <div class="text-center py-8">
                    <span class="text-4xl block mb-2">✅</span>
                    <p class="text-gray-400 text-sm">Todo el stock está bien</p>
                </div>
            @else
                <div class="space-y-3">
                    @foreach($lowStockProducts as $product)
                        <div class="flex items-center justify-between p-3 rounded-xl
                                    {{ $product->stock_units < 30 ? 'bg-red-50 border border-red-200' : 'bg-yellow-50 border border-yellow-200' }}">
                            <div class="flex items-center gap-3">
                                <span class="text-2xl">🥚</span>
                                <div>
                                    <p class="font-semibold text-gray-800">{{ $product->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $product->type_label }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="font-bold {{ $product->stock_units < 30 ? 'text-red-600' : 'text-yellow-600' }}">
                                    {{ $product->stock_units }}
                                </p>
                                <p class="text-xs text-gray-500">unidades</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <a href="{{ route('products.index') }}"
                   class="block mt-4 text-center py-2 text-egg-600 hover:bg-egg-50 rounded-lg transition text-sm font-medium">
                    Gestionar Stock →
                </a>
            @endif
        </div>
    </div>

    {{-- ACCIONES RÁPIDAS --}}
    <div class="mt-6 grid grid-cols-2 sm:grid-cols-4 gap-4">
        <a href="{{ route('sales.index') }}"
           class="bg-egg-500 hover:bg-egg-600 text-white rounded-2xl p-4 text-center transition card-hover">
            <span class="text-3xl block mb-2">🛒</span>
            <span class="font-bold">Nueva Venta</span>
        </a>
        <a href="{{ route('products.index') }}"
           class="bg-white hover:bg-gray-50 text-gray-800 rounded-2xl p-4 text-center border border-gray-200 transition card-hover">
            <span class="text-3xl block mb-2">📦</span>
            <span class="font-bold">Agregar Stock</span>
        </a>
        <a href="{{ route('customers.index', ['with_debt' => 1]) }}"
           class="bg-white hover:bg-gray-50 text-gray-800 rounded-2xl p-4 text-center border border-gray-200 transition card-hover">
            <span class="text-3xl block mb-2">💰</span>
            <span class="font-bold">Cobrar Deudas</span>
        </a>
        <a href="{{ route('sales.history') }}"
           class="bg-white hover:bg-gray-50 text-gray-800 rounded-2xl p-4 text-center border border-gray-200 transition card-hover">
            <span class="text-3xl block mb-2">📋</span>
            <span class="font-bold">Ver Historial</span>
        </a>
    </div>
</div>
@endsection