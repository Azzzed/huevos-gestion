@extends('layouts.app')
@section('title', 'Nuevo Cliente')

@section('content')
<div class="max-w-lg mx-auto">
    <div class="mb-6">
        <a href="{{ route('customers.index') }}" class="text-egg-500 hover:text-egg-700 text-sm">← Volver</a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
        <h2 class="text-xl font-extrabold text-gray-900 mb-6">➕ Nuevo Cliente</h2>

        <form method="POST" action="{{ route('customers.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Nombre *</label>
                <input type="text" name="name" required value="{{ old('name') }}" placeholder="Nombre completo"
                       class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-egg-500">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Teléfono</label>
                <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="300 123 4567"
                       class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-egg-500">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Dirección</label>
                <input type="text" name="address" value="{{ old('address') }}"
                       class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-egg-500">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Notas</label>
                <textarea name="notes" rows="2" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-egg-500 resize-none">{{ old('notes') }}</textarea>
            </div>
            <div class="flex gap-3 pt-4">
                <a href="{{ route('customers.index') }}" class="flex-1 py-3 bg-gray-100 text-gray-600 rounded-xl font-bold text-center">Cancelar</a>
                <button type="submit" class="flex-1 py-3 bg-egg-500 text-white rounded-xl font-bold hover:bg-egg-600 transition">✅ Guardar</button>
            </div>
        </form>
    </div>
</div>
@endsection
