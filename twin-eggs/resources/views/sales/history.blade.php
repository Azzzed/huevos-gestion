@extends('layouts.app')
@section('title', 'Historial de Ventas')

@section('content')
<div>
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-extrabold text-gray-900">📋 Historial de Ventas</h2>
        <a href="{{ route('sales.index') }}" class="px-4 py-2 bg-egg-500 text-white rounded-xl text-sm font-bold hover:bg-egg-600 transition">
            🛒 Nueva Venta
        </a>
    </div>

    {{-- Filtros --}}
    <form method="GET" class="bg-white rounded-2xl p-4 border border-gray-200 mb-6 flex flex-wrap gap-3 items-end">
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1">Fecha</label>
            <input type="date" name="date" value="{{ request('date') }}"
                   class="px-3 py-2 rounded-xl border border-gray-200 text-sm focus:ring-egg-500 focus:border-egg-500">
        </div>
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1">Estado</label>
            <select name="status" class="px-3 py-2 rounded-xl border border-gray-200 text-sm focus:ring-egg-500 focus:border-egg-500">
                <option value="">Todos</option>
                <option value="pagado" {{ request('status') === 'pagado' ? 'selected' : '' }}>✅ Pagado</option>
                <option value="pendiente" {{ request('status') === 'pendiente' ? 'selected' : '' }}>🔴 Pendiente</option>
                <option value="parcial" {{ request('status') === 'parcial' ? 'selected' : '' }}>🟡 Parcial</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1">Método</label>
            <select name="payment_method" class="px-3 py-2 rounded-xl border border-gray-200 text-sm focus:ring-egg-500 focus:border-egg-500">
                <option value="">Todos</option>
                <option value="efectivo" {{ request('payment_method') === 'efectivo' ? 'selected' : '' }}>💵 Efectivo</option>
                <option value="nequi" {{ request('payment_method') === 'nequi' ? 'selected' : '' }}>💜 Nequi</option>
                <option value="daviplata" {{ request('payment_method') === 'daviplata' ? 'selected' : '' }}>🧡 Daviplata</option>
            </select>
        </div>
        <button type="submit" class="px-4 py-2 bg-egg-500 text-white rounded-xl text-sm font-bold hover:bg-egg-600 transition">
            🔍 Filtrar
        </button>
        <a href="{{ route('sales.history') }}" class="px-4 py-2 bg-gray-100 text-gray-600 rounded-xl text-sm font-bold hover:bg-gray-200 transition">
            ✕ Limpiar
        </a>
    </form>

    {{-- Lista --}}
    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
        @if($sales->isEmpty())
            <div class="text-center py-12">
                <span class="text-5xl block mb-3">📋</span>
                <p class="text-gray-400">No se encontraron ventas</p>
            </div>
        @else
            <div class="divide-y divide-gray-100">
                @foreach($sales as $sale)
                    <a href="{{ route('sales.show', $sale) }}"
                       class="flex items-center justify-between p-4 hover:bg-gray-50 transition">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-full flex items-center justify-center text-sm font-bold
                                        {{ $sale->status === 'pagado' ? 'bg-green-100 text-green-700' :
                                           ($sale->status === 'parcial' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }}">
                                #{{ $sale->id }}
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800">
                                    {{ $sale->customer->name ?? 'Cliente General' }}
                                </p>
                                <p class="text-xs text-gray-400">
                                    {{ $sale->created_at->format('d/m/Y h:i A') }}
                                    · {{ $sale->items->sum('units_deducted') }} huevos
                                </p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-gray-900">{{ $sale->formatted_total }}</p>
                            <div class="flex items-center gap-2 justify-end mt-1">
                                <span class="text-xs px-2 py-0.5 rounded-full
                                            {{ $sale->status === 'pagado' ? 'bg-green-100 text-green-700' :
                                               ($sale->status === 'parcial' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }}">
                                    {!! $sale->status_label !!}
                                </span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="p-4 border-t border-gray-100">
                {{ $sales->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
