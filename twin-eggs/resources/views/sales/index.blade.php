@extends('layouts.app')
@section('title', 'Punto de Venta')

@section('content')
<div x-data="posSystem()" x-cloak class="flex flex-col lg:flex-row gap-6">

    {{-- CATÁLOGO DE PRODUCTOS --}}
    <div class="flex-1">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-bold text-gray-900">🥚 Productos</h2>
            <div class="flex items-center gap-2 bg-white rounded-xl p-1 border border-gray-200">
                <button @click="viewMode = 'unidad'"
                        :class="viewMode === 'unidad' ? 'bg-egg-500 text-white' : 'text-gray-600'"
                        class="px-3 py-1.5 rounded-lg text-sm font-medium transition">
                    🥚 Unidades
                </button>
                <button @click="viewMode = 'carton'"
                        :class="viewMode === 'carton' ? 'bg-egg-500 text-white' : 'text-gray-600'"
                        class="px-3 py-1.5 rounded-lg text-sm font-medium transition">
                    📦 Cartones
                </button>
            </div>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-4">
            @foreach($products as $product)
                <div class="bg-white rounded-2xl border-2 overflow-hidden transition-all card-hover cursor-pointer
                            {{ $product->stock_units < 30 ? 'border-red-200' : 'border-gray-100' }}"
                     :class="getCartQty({{ $product->id }}) > 0 ? 'ring-2 ring-egg-400 border-egg-400' : ''"
                     @click="addToCart({
                         id: {{ $product->id }},
                         name: '{{ $product->name }}',
                         price_unit: {{ $product->price_unit }},
                         price_carton: {{ $product->price_carton }},
                         stock: {{ $product->stock_units }},
                         color: '{{ $product->color_hex }}'
                     })">

                    {{-- Imagen --}}
                    <div class="aspect-square bg-gradient-to-br from-egg-50 to-egg-100 flex items-center justify-center relative">
                        @if($product->image_url)
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                                 class="w-full h-full object-cover">
                        @else
                            <span class="text-6xl">🥚</span>
                        @endif

                        {{-- Badge stock --}}
                        <div class="absolute top-2 right-2">
                            <span class="text-xs font-bold px-2 py-1 rounded-full
                                        {{ $product->stock_units > 60 ? 'bg-green-100 text-green-700' :
                                           ($product->stock_units > 30 ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }}">
                                {{ $product->stock_units }}
                            </span>
                        </div>

                        {{-- Badge cantidad en carrito --}}
                        <div x-show="getCartQty({{ $product->id }}) > 0"
                             x-transition
                             class="absolute top-2 left-2">
                            <span class="bg-egg-500 text-white w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold shadow-lg"
                                  x-text="getCartQty({{ $product->id }})"></span>
                        </div>
                    </div>

                    {{-- Info --}}
                    <div class="p-3">
                        <h3 class="font-bold text-gray-900 text-sm truncate">{{ $product->name }}</h3>
                        <div class="flex justify-between items-center mt-1">
                            <span class="text-xs text-gray-500" x-text="viewMode === 'carton' ? 'Cartón' : 'Unidad'"></span>
                            <span class="font-bold text-egg-600"
                                  x-text="viewMode === 'carton' ? '{{ $product->formatted_price_carton }}' : '{{ $product->formatted_price_unit }}'"></span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- CARRITO --}}
    <div class="w-full lg:w-96 lg:sticky lg:top-24 lg:self-start">
        <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">

            {{-- Header --}}
            <div class="bg-gradient-to-r from-egg-500 to-egg-600 p-5 text-white">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-bold">🛒 Carrito</h3>
                    <span x-show="cart.length > 0" class="bg-white/20 px-3 py-1 rounded-full text-sm">
                        <span x-text="totalItems"></span> items
                    </span>
                </div>
            </div>

            {{-- Items --}}
            <div class="p-4 max-h-64 overflow-y-auto scrollbar-thin">
                <div x-show="cart.length === 0" class="text-center py-8">
                    <span class="text-5xl block mb-3">🥚</span>
                    <p class="text-gray-400">Agrega productos al carrito</p>
                </div>

                <template x-for="(item, index) in cart" :key="item.product_id + '-' + item.unit_type">
                    <div class="flex items-center gap-3 py-3 border-b border-gray-100 last:border-0">
                        <div class="w-10 h-10 rounded-xl bg-egg-100 flex items-center justify-center">🥚</div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-gray-900 truncate" x-text="item.name"></p>
                            <p class="text-xs text-gray-500">
                                <span x-text="item.unit_type === 'carton' ? 'Cartón' : 'Unidad'"></span> ×
                                <span x-text="'$' + item.unit_price.toLocaleString('es-CO')"></span>
                            </p>
                        </div>
                        <div class="flex items-center gap-1">
                            <button @click="decrementItem(index)" class="w-7 h-7 rounded-lg bg-gray-100 hover:bg-red-100 text-gray-700 hover:text-red-600 flex items-center justify-center">−</button>
                            <span class="w-8 text-center font-bold" x-text="item.quantity"></span>
                            <button @click="incrementItem(index)" class="w-7 h-7 rounded-lg bg-gray-100 hover:bg-green-100 text-gray-700 hover:text-green-600 flex items-center justify-center">+</button>
                        </div>
                        <span class="text-sm font-bold text-gray-700 w-20 text-right" x-text="'$' + item.subtotal.toLocaleString('es-CO')"></span>
                        <button @click="removeFromCart(index)" class="text-red-400 hover:text-red-600">✕</button>
                    </div>
                </template>
            </div>

            {{-- Cliente (opcional) --}}
            <div x-show="cart.length > 0" class="px-4 pb-3 border-t border-gray-100 pt-3">
                <label class="block text-xs font-semibold text-gray-600 mb-2">Cliente (opcional)</label>
                <select x-model="selectedCustomer"
                        class="w-full px-3 py-2 rounded-xl border border-gray-200 text-sm focus:ring-egg-500 focus:border-egg-500">
                    <option value="">-- Cliente General --</option>
                    @foreach($customers as $customer)
                        <option value="{{ $customer->id }}">
                            {{ $customer->name }}
                            @if($customer->total_debt > 0)
                                (Debe: ${{ number_format($customer->total_debt, 0, ',', '.') }})
                            @endif
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Método de pago --}}
            <div x-show="cart.length > 0 && !isCredit" class="px-4 pb-3" x-transition>
                <label class="block text-xs font-semibold text-gray-600 mb-2">Método de Pago</label>
                <div class="grid grid-cols-3 gap-2">
                    <button @click="paymentMethod = 'efectivo'"
                            :class="paymentMethod === 'efectivo' ? 'ring-2 ring-green-500 bg-green-50' : 'bg-white'"
                            class="p-2 rounded-xl border border-gray-200 text-center transition">
                        <span class="text-xl block">💵</span>
                        <span class="text-xs font-medium">Efectivo</span>
                    </button>
                    <button @click="paymentMethod = 'nequi'"
                            :class="paymentMethod === 'nequi' ? 'ring-2 ring-purple-500 bg-purple-50' : 'bg-white'"
                            class="p-2 rounded-xl border border-gray-200 text-center transition">
                        <span class="text-xl block">💜</span>
                        <span class="text-xs font-medium">Nequi</span>
                    </button>
                    <button @click="paymentMethod = 'daviplata'"
                            :class="paymentMethod === 'daviplata' ? 'ring-2 ring-orange-500 bg-orange-50' : 'bg-white'"
                            class="p-2 rounded-xl border border-gray-200 text-center transition">
                        <span class="text-xl block">🧡</span>
                        <span class="text-xs font-medium">Daviplata</span>
                    </button>
                </div>
            </div>

            {{-- Toggle Crédito --}}
            <div x-show="cart.length > 0" class="px-4 pb-4">
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl">
                    <span class="text-sm font-medium text-gray-700">📋 ¿Venta a crédito?</span>
                    <button @click="isCredit = !isCredit; if(isCredit && !selectedCustomer) { alert('Selecciona un cliente para ventas a crédito') }"
                            :class="isCredit ? 'bg-red-500' : 'bg-gray-300'"
                            class="relative w-12 h-6 rounded-full transition">
                        <span :class="isCredit ? 'translate-x-6' : 'translate-x-1'"
                              class="absolute top-1 w-4 h-4 bg-white rounded-full shadow transition-transform"></span>
                    </button>
                </div>
            </div>

            {{-- Total y botón --}}
            <div x-show="cart.length > 0" class="border-t border-gray-200 p-4">
                <div class="flex justify-between items-center mb-4">
                    <span class="text-gray-600 font-medium">Total:</span>
                    <span class="text-3xl font-extrabold text-gray-900" x-text="'$' + totalPrice.toLocaleString('es-CO')"></span>
                </div>

                <button @click="checkout()"
                        :disabled="!canCheckout || processing"
                        :class="canCheckout && !processing
                            ? (isCredit ? 'bg-red-500 hover:bg-red-600' : 'bg-egg-500 hover:bg-egg-600')
                            : 'bg-gray-300 cursor-not-allowed'"
                        class="w-full py-4 rounded-xl text-white font-bold text-lg transition flex items-center justify-center gap-2">
                    <span x-show="!processing">
                        <span x-show="isCredit">📝 Registrar Crédito</span>
                        <span x-show="!isCredit">💰 Cobrar</span>
                    </span>
                    <span x-show="processing">Procesando...</span>
                </button>

                <button @click="clearCart()"
                        class="w-full mt-2 py-2 text-gray-400 hover:text-red-500 text-sm transition">
                    🗑️ Vaciar carrito
                </button>
            </div>
        </div>

        {{-- Mensaje de éxito --}}
        <div x-show="lastSale" x-transition class="mt-4">
            <div class="bg-green-50 border border-green-200 rounded-2xl p-4 text-center animate-slide-up">
                <span class="text-3xl block">✅</span>
                <p class="text-green-800 font-bold mt-2" x-text="lastSale?.message"></p>
                <p class="text-green-600 text-sm" x-text="'Total: ' + lastSale?.total"></p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function posSystem() {
    return {
        cart: [],
        viewMode: 'unidad',
        paymentMethod: 'efectivo',
        selectedCustomer: '',
        isCredit: false,
        processing: false,
        lastSale: null,

        localStock: @json($products->pluck('stock_units', 'id')),

        addToCart(product) {
            const unitType = this.viewMode;
            const unitsNeeded = unitType === 'carton' ? 30 : 1;
            const currentStock = this.localStock[product.id] || 0;

            // Verificar stock
            const cartUnits = this.getCartUnits(product.id);
            if (currentStock < cartUnits + unitsNeeded) {
                alert('Stock insuficiente');
                return;
            }

            const existing = this.cart.find(i => i.product_id === product.id && i.unit_type === unitType);

            if (existing) {
                existing.quantity++;
                existing.subtotal = existing.quantity * existing.unit_price;
            } else {
                const unitPrice = unitType === 'carton' ? product.price_carton : product.price_unit;
                this.cart.push({
                    product_id: product.id,
                    name: product.name,
                    unit_type: unitType,
                    quantity: 1,
                    unit_price: unitPrice,
                    subtotal: unitPrice,
                });
            }
        },

        getCartQty(productId) {
            return this.cart
                .filter(i => i.product_id === productId)
                .reduce((sum, i) => sum + i.quantity, 0);
        },

        getCartUnits(productId) {
            return this.cart
                .filter(i => i.product_id === productId)
                .reduce((sum, i) => sum + (i.unit_type === 'carton' ? i.quantity * 30 : i.quantity), 0);
        },

        incrementItem(index) {
            const item = this.cart[index];
            const unitsNeeded = item.unit_type === 'carton' ? 30 : 1;
            const currentStock = this.localStock[item.product_id] || 0;
            const cartUnits = this.getCartUnits(item.product_id);

            if (currentStock >= cartUnits + unitsNeeded) {
                item.quantity++;
                item.subtotal = item.quantity * item.unit_price;
            }
        },

        decrementItem(index) {
            if (this.cart[index].quantity > 1) {
                this.cart[index].quantity--;
                this.cart[index].subtotal = this.cart[index].quantity * this.cart[index].unit_price;
            } else {
                this.removeFromCart(index);
            }
        },

        removeFromCart(index) {
            this.cart.splice(index, 1);
        },

        clearCart() {
            this.cart = [];
            this.selectedCustomer = '';
            this.isCredit = false;
        },

        get totalItems() {
            return this.cart.reduce((sum, i) => sum + i.quantity, 0);
        },

        get totalPrice() {
            return this.cart.reduce((sum, i) => sum + i.subtotal, 0);
        },

        get canCheckout() {
            if (this.cart.length === 0) return false;
            if (this.isCredit && !this.selectedCustomer) return false;
            if (!this.isCredit && !this.paymentMethod) return false;
            return true;
        },

        async checkout() {
            if (!this.canCheckout || this.processing) return;

            this.processing = true;
            this.lastSale = null;

            try {
                const response = await fetch('{{ route("sales.store") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        items: this.cart,
                        customer_id: this.selectedCustomer || null,
                        payment_method: this.isCredit ? 'efectivo' : this.paymentMethod,
                        status: this.isCredit ? 'pendiente' : 'pagado',
                    }),
                });

                const data = await response.json();

                if (data.success) {
                    // Actualizar stock local
                    this.cart.forEach(item => {
                        const units = item.unit_type === 'carton' ? item.quantity * 30 : item.quantity;
                        this.localStock[item.product_id] -= units;
                    });

                    this.lastSale = data;
                    this.clearCart();
                    setTimeout(() => this.lastSale = null, 4000);
                } else {
                    alert('❌ ' + (data.message || 'Error al procesar'));
                }
            } catch (e) {
                alert('❌ Error de conexión');
                console.error(e);
            } finally {
                this.processing = false;
            }
        }
    };
}
</script>
@endpush