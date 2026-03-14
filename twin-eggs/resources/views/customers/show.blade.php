@extends('layouts.app')
@section('title', $customer->name)

@section('content')
<div x-data="customerDetail()">
    <div class="mb-6">
        <a href="{{ route('customers.index') }}" class="text-egg-500 hover:text-egg-700 text-sm">← Volver a clientes</a>
    </div>

    {{-- Perfil --}}
    <div class="bg-white rounded-2xl shadow-sm border-2 p-6 mb-6 {{ $customer->debt_level === 'high' ? 'border-red-300' : 'border-gray-200' }}">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 rounded-full flex items-center justify-center text-2xl font-bold
                            {{ $customer->has_debt ? 'bg-red-100 text-red-600' : 'bg-egg-100 text-egg-600' }}">
                    {{ $customer->initials }}
                </div>
                <div>
                    <h2 class="text-2xl font-extrabold text-gray-900">{{ $customer->name }}</h2>
                    @if($customer->phone) <p class="text-gray-500">📞 {{ $customer->phone }}</p> @endif
                    @if($customer->address) <p class="text-gray-400 text-sm">📍 {{ $customer->address }}</p> @endif
                </div>
            </div>
            <a href="{{ route('customers.edit', $customer) }}" class="px-4 py-2 bg-egg-100 text-egg-700 rounded-xl text-sm font-bold hover:bg-egg-200 transition">
                ✏️ Editar
            </a>
        </div>

        <div class="grid grid-cols-3 gap-4 mt-6">
            <div class="bg-gray-50 rounded-xl p-4 text-center">
                <p class="text-xs text-gray-500">Deuda</p>
                <p class="text-2xl font-extrabold {{ $customer->has_debt ? 'text-red-600' : 'text-green-600' }}">{{ $customer->formatted_debt }}</p>
            </div>
            <div class="bg-gray-50 rounded-xl p-4 text-center">
                <p class="text-xs text-gray-500">Total Pagado</p>
                <p class="text-2xl font-extrabold text-green-600">{{ $customer->formatted_paid }}</p>
            </div>
            <div class="bg-gray-50 rounded-xl p-4 text-center">
                <p class="text-xs text-gray-500">Pendientes</p>
                <p class="text-2xl font-extrabold text-gray-700">{{ $customer->pendingSales->count() }}</p>
            </div>
        </div>

        @if($customer->has_debt)
            <button @click="showPayModal = true"
                    class="w-full mt-4 py-3 bg-green-500 text-white rounded-xl font-bold hover:bg-green-600 transition text-lg">
                💰 Registrar Abono
            </button>
        @endif
    </div>

    {{-- Ventas Pendientes --}}
    @if($customer->pendingSales->count() > 0)
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 mb-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">🔴 Ventas Pendientes</h3>
            <div class="space-y-3">
                @foreach($customer->pendingSales as $sale)
                    <div class="flex items-center justify-between p-4 rounded-xl border {{ $sale->status === 'parcial' ? 'border-yellow-200 bg-yellow-50' : 'border-red-200 bg-red-50' }}">
                        <div>
                            <p class="font-semibold text-gray-800">Venta #{{ $sale->id }}</p>
                            <p class="text-xs text-gray-500">{{ $sale->created_at->format('d/m/Y h:i A') }} · {{ $sale->items->sum('units_deducted') }} huevos</p>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-gray-900">{{ $sale->formatted_total }}</p>
                            <p class="text-sm text-red-600">Debe: {{ $sale->formatted_pending }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Historial Pagos --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
        <h3 class="text-lg font-bold text-gray-900 mb-4">💰 Historial de Pagos</h3>
        @if($paymentHistory->isEmpty())
            <p class="text-gray-400 text-center py-6">Sin pagos registrados</p>
        @else
            <div class="space-y-2">
                @foreach($paymentHistory as $payment)
                    <div class="flex items-center justify-between p-3 bg-green-50 rounded-xl text-sm">
                        <span class="text-gray-600">{{ $payment->created_at->format('d/m/Y h:i A') }}</span>
                        <span class="font-bold text-green-700">{{ $payment->formatted_amount }} · {!! $payment->payment_method_label !!}</span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Modal Abono --}}
    <div x-show="showPayModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50" x-transition>
        <div @click.away="showPayModal = false" class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-6">
            <h3 class="text-lg font-extrabold text-gray-900 mb-4">💰 Registrar Abono</h3>
            <div class="mb-4 p-4 bg-red-50 rounded-xl text-center">
                <p class="text-sm text-gray-500">Deuda actual:</p>
                <p class="text-2xl font-extrabold text-red-600">{{ $customer->formatted_debt }}</p>
            </div>
            <form method="POST" action="{{ route('customers.payment', $customer) }}">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Monto</label>
                    <input type="number" name="amount" required min="1" max="{{ $customer->total_debt }}" value="{{ $customer->total_debt }}"
                           class="w-full px-4 py-3 rounded-xl border border-gray-200 text-lg font-bold text-center focus:ring-2 focus:ring-egg-500">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Método</label>
                    <select name="payment_method" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-egg-500">
                        <option value="efectivo">💵 Efectivo</option>
                        <option value="nequi">💜 Nequi</option>
                        <option value="daviplata">🧡 Daviplata</option>
                        <option value="transferencia">🏦 Transferencia</option>
                    </select>
                </div>
                <div class="flex gap-3">
                    <button type="button" @click="showPayModal = false" class="flex-1 py-3 bg-gray-100 text-gray-600 rounded-xl font-bold">Cancelar</button>
                    <button type="submit" class="flex-1 py-3 bg-green-500 text-white rounded-xl font-bold hover:bg-green-600 transition">✅ Registrar</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function customerDetail() {
    return {
        showPayModal: false,
    };
}
</script>
@endpush
