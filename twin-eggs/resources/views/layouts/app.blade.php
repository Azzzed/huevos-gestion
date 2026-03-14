<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>🥚 @yield('title', 'Twin Eggs')</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        egg: {
                            50:  '#FFFBF0',
                            100: '#FEF3C7',
                            200: '#FDE68A',
                            300: '#FCD34D',
                            400: '#FBBF24',
                            500: '#F59E0B',
                            600: '#D97706',
                            700: '#B45309',
                            800: '#92400E',
                            900: '#78350F',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }

        .card-hover {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .animate-slide-up {
            animation: slideUp 0.3s ease forwards;
        }

        .scrollbar-thin::-webkit-scrollbar { width: 6px; height: 6px; }
        .scrollbar-thin::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 3px; }
        .scrollbar-thin::-webkit-scrollbar-thumb { background: #FCD34D; border-radius: 3px; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">

    {{-- NAVBAR --}}
    <nav class="bg-white border-b border-egg-200 sticky top-0 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">

                {{-- Logo --}}
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                    <span class="text-3xl">🥚</span>
                    <div class="hidden sm:block">
                        <h1 class="text-xl font-extrabold text-egg-800 leading-tight">Twin Eggs</h1>
                        <p class="text-xs text-egg-500 -mt-0.5">Gestión Avícola</p>
                    </div>
                </a>

                {{-- Navegación --}}
                <div class="flex items-center gap-1 sm:gap-2">
                    <a href="{{ route('dashboard') }}"
                       class="px-3 py-2 rounded-lg text-sm font-medium transition
                              {{ request()->routeIs('dashboard') ? 'bg-egg-500 text-white' : 'text-gray-600 hover:bg-egg-50' }}">
                        📊 <span class="hidden sm:inline">Dashboard</span>
                    </a>
                    <a href="{{ route('sales.index') }}"
                       class="px-3 py-2 rounded-lg text-sm font-medium transition
                              {{ request()->routeIs('sales.*') ? 'bg-egg-500 text-white' : 'text-gray-600 hover:bg-egg-50' }}">
                        🛒 <span class="hidden sm:inline">Ventas</span>
                    </a>
                    <a href="{{ route('products.index') }}"
                       class="px-3 py-2 rounded-lg text-sm font-medium transition
                              {{ request()->routeIs('products.*') ? 'bg-egg-500 text-white' : 'text-gray-600 hover:bg-egg-50' }}">
                        📦 <span class="hidden sm:inline">Productos</span>
                    </a>
                    <a href="{{ route('customers.index') }}"
                       class="px-3 py-2 rounded-lg text-sm font-medium transition relative
                              {{ request()->routeIs('customers.*') ? 'bg-egg-500 text-white' : 'text-gray-600 hover:bg-egg-50' }}">
                        👥 <span class="hidden sm:inline">Clientes</span>
                        @php $debtCount = \App\Models\Customer::withDebt()->count(); @endphp
                        @if($debtCount > 0)
                            <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-bold">
                                {{ $debtCount }}
                            </span>
                        @endif
                    </a>
                </div>
            </div>
        </div>
    </nav>

    {{-- CONTENIDO --}}
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        {{-- Mensajes Flash --}}
        @if(session('success'))
            <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-xl text-green-800 text-sm animate-slide-up flex items-center gap-2">
                <span>✅</span> {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-xl text-red-800 text-sm animate-slide-up flex items-center gap-2">
                <span>❌</span> {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>