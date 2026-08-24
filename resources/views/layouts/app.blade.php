<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'POS System') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        darkbg: '#0b0f19',
                        darkcard: '#151c2c',
                        darkborder: '#28334e',
                    }
                }
            }
        }
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-[#0b0f19] text-slate-100 selection:bg-fuchsia-500 selection:text-white min-h-screen flex">

    <!-- SIDEBAR UTAMA -->
    <aside class="w-64 bg-[#151c2c] border-r border-[#28334e] min-h-screen p-5 flex flex-col justify-between shrink-0">
        <div>
            <!-- Header Brand / Logo -->
            <div class="flex items-center gap-3 mb-8">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-violet-600 to-indigo-500 flex items-center justify-center font-extrabold text-white text-xl shadow-lg shadow-indigo-500/30">
                    P
                </div>
                <div>
                    <h1 class="font-extrabold text-white text-lg leading-tight">POS System</h1>
                    <span class="inline-block px-2 py-0.5 text-[10px] font-bold text-violet-300 bg-violet-900/40 border border-violet-500/30 rounded-full mt-1">
                        {{ auth()->check() && auth()->user()->role_id == 1 ? 'Admin Panel' : 'Kasir Panel' }}
                    </span>
                </div>
            </div>

            <!-- Navigation Links -->
            <nav class="space-y-2">
                {{-- Dashboard (Bisa diakses Admin & Kasir) --}}
                <a href="{{ route('dashboard') ?? '#' }}" 
                   class="flex items-center gap-3 px-4 py-3 rounded-xl font-bold transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-gradient-to-r from-violet-600 to-indigo-600 text-white shadow-lg shadow-indigo-500/25' : 'text-slate-400 hover:text-white hover:bg-slate-800/50' }}">
                    <span>📊 Dashboard</span>
                </a>

                {{-- Menu Transaksi HANYA untuk Kasir (Disembunyikan jika role_id = 1 / Admin) --}}
                @if(auth()->check() && auth()->user()->role_id != 1)
                    <a href="{{ route('transactions.index') }}" 
                       class="flex items-center gap-3 px-4 py-3 rounded-xl font-bold transition-all duration-200 {{ request()->routeIs('transactions.*') ? 'bg-gradient-to-r from-violet-600 to-indigo-600 text-white shadow-lg shadow-indigo-500/25' : 'text-slate-400 hover:text-white hover:bg-slate-800/50' }}">
                        <span>🛒 Transaksi</span>
                    </a>
                @endif

                {{-- Menu Produk & Kategori HANYA untuk Admin (Disembunyikan untuk Kasir) --}}
                @if(auth()->check() && auth()->user()->role_id == 1)
                    <a href="{{ route('products.index') ?? '#' }}" 
                       class="flex items-center gap-3 px-4 py-3 rounded-xl font-bold transition-all duration-200 {{ request()->routeIs('products.*') ? 'bg-gradient-to-r from-violet-600 to-indigo-600 text-white shadow-lg shadow-indigo-500/25' : 'text-slate-400 hover:text-white hover:bg-slate-800/50' }}">
                        <span>📦 Produk</span>
                    </a>

                    <a href="{{ route('categories.index') ?? '#' }}" 
                       class="flex items-center gap-3 px-4 py-3 rounded-xl font-bold transition-all duration-200 {{ request()->routeIs('categories.*') ? 'bg-gradient-to-r from-violet-600 to-indigo-600 text-white shadow-lg shadow-indigo-500/25' : 'text-slate-400 hover:text-white hover:bg-slate-800/50' }}">
                        <span>📁 Kategori</span>
                    </a>
                @endif

                {{-- Menu Laporan (Bisa diakses Admin & Kasir) --}}
                <a href="{{ route('reports.index') ?? '#' }}" 
                   class="flex items-center gap-3 px-4 py-3 rounded-xl font-bold transition-all duration-200 {{ request()->routeIs('reports.*') ? 'bg-gradient-to-r from-violet-600 to-indigo-600 text-white shadow-lg shadow-indigo-500/25' : 'text-slate-400 hover:text-white hover:bg-slate-800/50' }}">
                    <span>📈 Laporan</span>
                </a>
            </nav>
        </div>

        <!-- BOTTOM SIDEBAR: TOMBOL LOGOUT -->
        <div class="pt-6 border-t border-[#28334e]">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" 
                        class="w-full flex items-center justify-center gap-3 px-4 py-3 rounded-xl font-bold text-red-400 bg-red-500/10 border border-red-500/20 hover:bg-red-600 hover:text-white hover:border-transparent transition-all duration-200 shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- CONTENT AREA -->
    <div class="flex-1 min-w-0 p-6">
        @yield('content')
    </div>

</body>

</html>