@extends('layouts.app')
@section('title', 'Clientes')

@section('content')
<div>
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-extrabold text-gray-900">👥 Clientes</h2>
            <p class="text-gray-500 text-sm">
                Deuda total: <span class="font-bold text-red-600">${{ number_format($totalDebt, 0, ',', '.') }}</span>
            </p>
        </div>
        <div class="flex items-center gap-3">
            <form method="GET" class="flex items-center gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar cliente..."
                       class="px-4 py-2 rounded-xl border border-gray-200 text-sm focus:ring-egg-500 focus:border-egg-500 w-48">
                <label class="flex items-center gap-1 text-sm">
                    <input type="checkbox" name="with_debt" value="1" {{ request('with_debt') ? 'checked' : '' }}
                           onchange="this.form.submit()" class="rounded border-gray-300 text-egg-500">
                    Solo deudores
                </label>
            </form>
            <a href="{{ route('customers.create') }}" class="px-4 py-2 bg-egg-500 text-white rounded-xl text-sm font-bold hover:bg-egg-600 transition">
                ➕ Nuevo
            </a>
        </div>
    </div>

    @if($customers->isEmpty())
        <div class="bg-white rounded-2xl p-12 text-center border border-gray-200">
            <span class="text-5xl block mb-4">👥</span>
            <p class="text-gray-400">No hay clientes registrados</p>
            <a href="{{ route('customers.create') }}" class="inline-block mt-4 px-6 py-3 bg-egg-500 text-white rounded-xl font-bold hover:bg-egg-600 transition">
                Registrar primer cliente
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($customers as $customer)
                <a href="{{ route('customers.show', $customer) }}"
                   class="block bg-white rounded-2xl border-2 p-5 transition-all hover:shadow-lg hover:-translate-y-1
                          {{ $customer->debt_level === 'high' ? 'border-red-300 bg-red-50/30' :
                             ($customer->debt_level === 'medium' ? 'border-yellow-300' : 'border-gray-200') }}">

                    <div class="flex items-start justify-between mb-3">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-full flex items-center justify-center text-lg font-bold
                                        {{ $customer->has_debt ? 'bg-red-100 text-red-600' : 'bg-egg-100 text-egg-600' }}">
                                {{ $customer->initials }}
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-900">{{ $customer->name }}</h3>
                                @if($customer->phone)
                                    <p class="text-xs text-gray-400">📞 {{ $customer->phone }}</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3 text-center">
                        <div class="bg-gray-50 rounded-xl p-3">
                            <p class="text-xs text-gray-500">Deuda</p>
                            <p class="text-lg font-extrabold {{ $customer->has_debt ? 'text-red-600' : 'text-green-600' }}">
                                {{ $customer->formatted_debt }}
                            </p>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-3">
                            <p class="text-xs text-gray-500">Compras</p>
                            <p class="text-lg font-extrabold text-gray-700">{{ $customer->sales_count ?? 0 }}</p>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="mt-6">{{ $customers->withQueryString()->links() }}</div>
    @endif
</div>
@endsection
