<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Sistem Inventaris Telkomsel</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        brand: {
                            50: '#eef4ff', 100: '#d9e6ff', 200: '#b3ccff', 300: '#80a9ff',
                            400: '#4d7fff', 500: '#e60000', 600: '#c40000', 700: '#a30000',
                            800: '#800000', 900: '#5c0000'
                        }
                    }
                }
            }
        }
    </script>
    <style>body{font-family:'Inter',sans-serif}</style>
</head>
<body class="bg-gray-50 text-gray-800">
<div class="flex min-h-screen">
    <!-- Sidebar -->
    <aside class="w-64 bg-gradient-to-b from-red-700 to-red-900 text-white flex-shrink-0 hidden md:flex md:flex-col">
        <div class="px-6 py-5 border-b border-red-600/50 flex items-center gap-3">
            <div class="w-9 h-9 rounded-lg bg-white/15 flex items-center justify-center font-extrabold">TI</div>
            <div>
                <p class="font-bold leading-tight">Inventaris</p>
                <p class="text-xs text-red-100">Telkomsel</p>
            </div>
        </div>
        <nav class="flex-1 px-3 py-4 space-y-1 text-sm">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-white/15 font-semibold' : 'hover:bg-white/10' }}">
                <span>📊</span> Dashboard
            </a>
            @can('viewAny', App\Models\Product::class)
            @endcan
            @if(auth()->user()->hasRole('admin','staff'))
            <a href="{{ route('products.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('products.*') ? 'bg-white/15 font-semibold' : 'hover:bg-white/10' }}">
                <span>📦</span> Master Barang
            </a>
            @endif
            <a href="{{ route('categories.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('categories.*') ? 'bg-white/15 font-semibold' : 'hover:bg-white/10' }}">
                <span>🏷️</span> Kategori
            </a>
            <a href="{{ route('borrowings.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('borrowings.*') ? 'bg-white/15 font-semibold' : 'hover:bg-white/10' }}">
                <span>🔄</span> Peminjaman
            </a>
            @if(auth()->user()->isAdmin())
            <a href="{{ route('users.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('users.*') ? 'bg-white/15 font-semibold' : 'hover:bg-white/10' }}">
                <span>👤</span> Manajemen User
            </a>
            @endif
        </nav>
        <div class="p-4 border-t border-red-600/50">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-white/10 text-sm">
                    <span>🚪</span> Keluar
                </button>
            </form>
        </div>
    </aside>

    <!-- Main content -->
    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white border-b border-gray-200 px-4 md:px-8 py-4 flex items-center justify-between sticky top-0 z-10">
            <div>
                <h1 class="text-lg md:text-xl font-bold text-gray-900">@yield('title', 'Dashboard')</h1>
                <p class="text-xs text-gray-400">@yield('subtitle', 'Sistem Manajemen Inventaris Kantor')</p>
            </div>
            <div class="flex items-center gap-3">
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-semibold">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-gray-400 capitalize">{{ auth()->user()->role->label }}</p>
                </div>
                <div class="w-10 h-10 rounded-full bg-red-600 text-white flex items-center justify-center font-bold">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
            </div>
        </header>

        <main class="flex-1 p-4 md:p-8">
            @if(session('success'))
                <div class="mb-4 rounded-lg bg-green-50 border border-green-200 text-green-700 px-4 py-3 text-sm">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-4 rounded-lg bg-red-50 border border-red-200 text-red-700 px-4 py-3 text-sm">
                    {{ session('error') }}
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
