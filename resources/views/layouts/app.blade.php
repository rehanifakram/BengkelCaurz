<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BengkelCaurz')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen">
    <div class="min-h-screen flex flex-col md:flex-row">
        <!-- Mobile Header -->
        <div class="md:hidden bg-slate-900 text-white px-4 py-3 flex items-center justify-between">
            <span class="font-bold text-lg tracking-wide">BengkelCaurz</span>
            <button onclick="document.getElementById('sidebar').classList.toggle('hidden')" class="p-2 rounded bg-slate-800 hover:bg-slate-700 text-sm">
                Menu
            </button>
        </div>

        <!-- Sidebar -->
        <aside id="sidebar" class="hidden md:flex md:w-64 bg-slate-900 text-slate-200 flex-col justify-between shrink-0">
            <div>
                <div class="hidden md:flex items-center px-6 py-5 border-b border-slate-800">
                    <div>
                        <h1 class="text-xl font-bold text-white tracking-wide">BengkelCaurz</h1>
                        <p class="text-xs text-slate-400">Sistem Manajemen Bengkel</p>
                    </div>
                </div>

                <nav class="p-4 space-y-1 text-sm">
                    <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded {{ request()->routeIs('dashboard') ? 'bg-amber-500 text-slate-950 font-semibold' : 'hover:bg-slate-800' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('work-orders.index') }}" class="block px-3 py-2 rounded {{ request()->routeIs('work-orders.*') ? 'bg-amber-500 text-slate-950 font-semibold' : 'hover:bg-slate-800' }}">
                        Pengerjaan & Booking
                    </a>
                    <a href="{{ route('customers.index') }}" class="block px-3 py-2 rounded {{ request()->routeIs('customers.*') || request()->routeIs('motorcycles.*') ? 'bg-amber-500 text-slate-950 font-semibold' : 'hover:bg-slate-800' }}">
                        Pelanggan & Motor
                    </a>
                    <a href="{{ route('spareparts.index') }}" class="block px-3 py-2 rounded {{ request()->routeIs('spareparts.*') || request()->routeIs('purchases.*') ? 'bg-amber-500 text-slate-950 font-semibold' : 'hover:bg-slate-800' }}">
                        Sparepart & Stok Oli
                    </a>

                    @if(auth()->user()->isPemilik())
                        <div class="pt-4 pb-1 px-3 text-xs uppercase tracking-wider text-slate-500 font-semibold">
                            Menu Pemilik
                        </div>
                        <a href="{{ route('services.index') }}" class="block px-3 py-2 rounded {{ request()->routeIs('services.*') ? 'bg-amber-500 text-slate-950 font-semibold' : 'hover:bg-slate-800' }}">
                            Layanan & Harga
                        </a>
                        <a href="{{ route('suppliers.index') }}" class="block px-3 py-2 rounded {{ request()->routeIs('suppliers.*') ? 'bg-amber-500 text-slate-950 font-semibold' : 'hover:bg-slate-800' }}">
                            Supplier / Rekanan
                        </a>
                        <a href="{{ route('reports.index') }}" class="block px-3 py-2 rounded {{ request()->routeIs('reports.*') ? 'bg-amber-500 text-slate-950 font-semibold' : 'hover:bg-slate-800' }}">
                            Laporan & Export
                        </a>
                        <a href="{{ route('users.index') }}" class="block px-3 py-2 rounded {{ request()->routeIs('users.*') ? 'bg-amber-500 text-slate-950 font-semibold' : 'hover:bg-slate-800' }}">
                            Kelola Pengguna
                        </a>
                    @endif
                </nav>
            </div>

            <div class="p-4 border-t border-slate-800 text-sm">
                <div class="mb-3">
                    <p class="font-semibold text-white">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-amber-400 uppercase">{{ auth()->user()->role }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-3 py-2 rounded bg-slate-800 hover:bg-red-600 hover:text-white transition">
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-4 md:p-8 overflow-x-auto">
            @if(session('success'))
                <div class="mb-4 p-3 rounded bg-emerald-100 border border-emerald-300 text-emerald-800 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-4 p-3 rounded bg-red-100 border border-red-300 text-red-800 text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
