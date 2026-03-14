@extends('layouts.app')
@section('title', 'Venta #' . $sale->id)

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('sales.history') }}" class="text-egg-500 hover:text-egg-700 text-sm">← Volver al historial</a>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        {{-- Header --}}
        <div class="p-6 border-b border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-extrabold text-gray-900">Venta #{{ $sale->id }}</h2>
                    <p class="text-gray-500 text-sm">{{ $sale->created_at->format('d/m/Y h:i A') }}</p>
                </div>
                <span class="px-4 py-2 rounded-xl text-sm font-bold
                            {{ $sale->status === 'pagado' ? 'bg-green-100 text-green-700' :
                               ($sale->status === 'parcial' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }}">
                    {!! $sale->status_label !!}
                </span>
            </div>
        </div>

        {{-- Cliente --}}
        <div class="p-6 border-b border-gray-100">
            <p class="text-xs text-gray-500 uppercase tracking-wide font-bold mb-2">Cliente</p>
            <p class="font-semibold text-gray-800">{{ $sale->customer->name ?? 'Cliente General' }}</p>
        </div>

        {{-- Items --}}
        <div class="p-6 border-b border-gray-100">
            <p class="text-xs text-gray-500 uppercase tracking-wide font-bold mb-3">Productos</p>
            <div class="space-y-3">
                @foreach($sale->items as $item)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl">
                        <div class="flex items-center gap-3">
                            <span class="text-2xl">🥚</span>
                            <div>
                                <p class="font-semibold text-gray-800">{{ $item->product->name ?? 'Producto' }}</p>
                                <p class="text-xs text-gray-500">
                                    {{ $item->quantity_display }}
                                    · {{ $item->units_deducted }} huevos descontados
                                </p>
                            </div>
                        </div>
                        <span class="font-bold text-gray-700">{{ $item->formatted_subtotal }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Totales --}}
        <div class="p-6 border-b border-gray-100">
            <div class="space-y-2">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Subtotal</span>
                    <span class="text-gray-700">${{ number_format($sale->subtotal, 0, ',', '.') }}</span>
                </div>
                @if($sale->discount > 0)
                    <div class="flex justify-between text-sm">
                        <span class="text-green-600">Descuento</span>
                        <span class="text-green-600">-${{ number_format($sale->discount, 0, ',', '.') }}</span>
                    </div>
                @endif
                <div class="flex justify-between text-lg font-bold border-t border-gray-100 pt-2">
                    <span class="text-gray-900">Total</span>
                    <span class="text-gray-900">{{ $sale->formatted_total }}</span>
                </div>
                @if($sale->is_pending)
                    <div class="flex justify-between text-sm">
                        <span class="text-green-600">Pagado</span>
                        <span class="text-green-600">{{ $sale->formatted_paid }}</span>
                    </div>
                    <div class="flex justify-between text-sm font-bold">
                        <span class="text-red-600">Pendiente</span>
                        <span class="text-red-600">{{ $sale->formatted_pending }}</span>
                    </div>
                @endif
            </div>
        </div>

        {{-- Pago --}}
        <div class="p-6 flex items-center justify-between">
            <span class="text-sm text-gray-500">Método de pago: {!! $sale->payment_method_label !!}</span>

            @if($sale->status !== 'cancelado')
                <form method="POST" action="{{ route('sales.cancel', $sale) }}"
                      onsubmit="return confirm('¿Cancelar esta venta y restaurar el stock?')">
                    @csrf
                    <button type="submit" class="px-4 py-2 bg-red-100 text-red-600 rounded-xl text-sm font-bold hover:bg-red-200 transition">
                        ❌ Cancelar Venta
                    </button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
