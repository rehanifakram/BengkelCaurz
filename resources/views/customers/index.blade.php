@extends('layouts.app')

@section('title', 'Pelanggan & Motor | BengkelCaurz')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-xl font-bold tracking-tight">Pelanggan &amp; Motor</h1>
        <p class="text-sm text-muted-foreground">Kelola data pelanggan beserta kendaraan yang terdaftar</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Add Customer Form -->
        <div class="rounded-lg border border-border bg-card shadow-sm p-6 h-fit">
            <h3 class="text-base font-semibold tracking-tight mb-4">Tambah Pelanggan Baru</h3>
            <form method="POST" action="{{ route('customers.store') }}" class="space-y-3.5">
                @csrf
                <div class="space-y-1">
                    <label for="cust-name" class="text-xs font-medium text-muted-foreground">Nama Pelanggan</label>
                    <input id="cust-name" type="text" name="name" required placeholder="Nama lengkap"
                        class="w-full h-9 px-3 bg-background border border-input rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-ring">
                </div>
                <div class="space-y-1">
                    <label for="cust-phone" class="text-xs font-medium text-muted-foreground">No. Telepon / WA</label>
                    <input id="cust-phone" type="text" name="phone" required placeholder="08xxxxxxxxxx"
                        class="w-full h-9 px-3 bg-background border border-input rounded-md text-sm tabular-nums focus:outline-none focus:ring-2 focus:ring-ring">
                </div>
                <div class="space-y-1">
                    <label for="cust-address" class="text-xs font-medium text-muted-foreground">Alamat</label>
                    <textarea id="cust-address" name="address" rows="2" placeholder="Opsional"
                        class="w-full px-3 py-2 bg-background border border-input rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-ring"></textarea>
                </div>
                <button type="submit" class="w-full h-9 bg-primary text-primary-foreground hover:bg-primary/90 font-medium rounded-md text-sm transition-colors">
                    Simpan Pelanggan
                </button>
            </form>
        </div>

        <!-- Customer List -->
        <div class="lg:col-span-2 space-y-4">
            <form method="GET" action="{{ route('customers.index') }}" class="rounded-lg border border-border bg-card shadow-sm p-3 flex items-center gap-2">
                <i data-lucide="search" class="w-4 h-4 text-muted-foreground ml-1 shrink-0"></i>
                <input type="text" name="search" value="{{ $search }}" aria-label="Cari pelanggan" placeholder="Cari nama, telepon, atau no. polisi..."
                    class="flex-1 bg-transparent border-none outline-none text-sm">
                <button type="submit" class="h-8 px-3 bg-primary text-primary-foreground hover:bg-primary/90 text-xs font-medium rounded-md transition-colors">
                    Cari
                </button>
            </form>

            @forelse($customers as $customer)
            <div class="rounded-lg border border-border bg-card shadow-sm p-5">
                <div class="flex items-start justify-between gap-4 mb-4">
                    <div class="flex items-start gap-3.5 min-w-0">
                        <div class="w-10 h-10 rounded-full bg-primary/10 text-primary flex items-center justify-center font-semibold text-sm uppercase shrink-0">
                            {{ substr($customer->name, 0, 1) }}
                        </div>
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h4 class="font-semibold text-foreground">{{ $customer->name }}</h4>
                                @if($customer->user)
                                    <span class="px-2 py-0.5 rounded-md text-[11px] font-medium bg-primary/10 text-primary">Akun Pelanggan</span>
                                @endif
                            </div>
                            <div class="flex flex-wrap items-center gap-x-3 gap-y-1 mt-1 text-xs text-muted-foreground">
                                <span class="inline-flex items-center gap-1 tabular-nums">
                                    <i data-lucide="phone" class="w-3 h-3"></i>
                                    {{ $customer->phone }}
                                </span>
                                <span class="inline-flex items-center gap-1">
                                    <i data-lucide="map-pin" class="w-3 h-3"></i>
                                    {{ $customer->address ?? '-' }}
                                </span>
                            </div>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('customers.destroy', $customer) }}" onsubmit="return confirm('Hapus pelanggan ini?')" class="shrink-0">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-xs font-medium text-destructive hover:underline">Hapus</button>
                    </form>
                </div>

                <div class="mb-4">
                    <p class="text-xs font-medium text-muted-foreground mb-2">Daftar Motor</p>
                    <ul class="space-y-1.5 text-sm">
                        @forelse($customer->motorcycles as $moto)
                        <li class="flex items-center justify-between bg-muted/60 border border-border px-3 py-2 rounded-md">
                            <span>
                                <strong class="font-semibold">{{ $moto->plate_number }}</strong>
                                <span class="text-muted-foreground">({{ $moto->brand }} {{ $moto->model }}, {{ $moto->year ?? '-' }})</span>
                            </span>
                            <form method="POST" action="{{ route('motorcycles.destroy', $moto) }}">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs font-medium text-destructive hover:underline">Hapus</button>
                            </form>
                        </li>
                        @empty
                        <li class="text-xs text-muted-foreground">Belum ada motor terdaftar.</li>
                        @endforelse
                    </ul>
                </div>

                <form method="POST" action="{{ route('motorcycles.store', $customer) }}" class="grid grid-cols-2 sm:grid-cols-5 gap-2 pt-3 border-t border-border">
                    @csrf
                    <input type="text" name="plate_number" aria-label="No. Polisi" placeholder="No. Polisi" required
                        class="h-8 px-2.5 bg-background border border-input rounded-md text-xs focus:outline-none focus:ring-2 focus:ring-ring">
                    <input type="text" name="brand" aria-label="Merek" placeholder="Merek" required
                        class="h-8 px-2.5 bg-background border border-input rounded-md text-xs focus:outline-none focus:ring-2 focus:ring-ring">
                    <input type="text" name="model" aria-label="Model" placeholder="Model" required
                        class="h-8 px-2.5 bg-background border border-input rounded-md text-xs focus:outline-none focus:ring-2 focus:ring-ring">
                    <input type="number" name="year" aria-label="Tahun" placeholder="Tahun"
                        class="h-8 px-2.5 bg-background border border-input rounded-md text-xs tabular-nums focus:outline-none focus:ring-2 focus:ring-ring">
                    <button type="submit" class="col-span-2 sm:col-span-1 h-8 px-3 bg-secondary text-secondary-foreground border border-input hover:bg-accent rounded-md text-xs font-medium transition-colors">
                        + Motor
                    </button>
                </form>
            </div>
            @empty
            <div class="rounded-lg border border-border bg-card shadow-sm p-8 text-center text-muted-foreground text-sm">
                Belum ada data pelanggan.
            </div>
            @endforelse

            <div class="pt-1">
                {{ $customers->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
