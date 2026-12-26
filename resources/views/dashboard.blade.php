@extends('layouts.app')

@section('title', 'Dashboard | BengkelCaurz')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold tracking-tight">Dashboard</h1>
            <p class="text-sm text-muted-foreground">Ringkasan operasional BengkelCaurz hari ini</p>
        </div>
        <a href="{{ route('work-orders.create') }}"
            class="inline-flex items-center justify-center gap-2 min-h-11 px-4 rounded-md bg-primary text-primary-foreground hover:bg-primary/90 active:bg-primary/80 text-sm font-medium transition-colors shrink-0">
            <i data-lucide="plus" class="w-4 h-4" aria-hidden="true"></i>
            <span>Booking Baru</span>
        </a>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 {{ auth()->user()->isPemilik() ? 'lg:grid-cols-3' : '' }}">
        <div class="rounded-lg border border-border bg-card text-card-foreground shadow-sm">
            <div class="p-6 pb-2 flex flex-row items-center justify-between">
                <h2 class="text-sm font-medium">Pengerjaan Berjalan</h2>
                <i data-lucide="wrench" class="w-4 h-4 text-muted-foreground" aria-hidden="true"></i>
            </div>
            <div class="p-6 pt-0">
                <div class="text-2xl font-bold tabular-nums">{{ $ongoingCount }}</div>
                <p class="text-xs text-muted-foreground mt-1">Sedang dalam antrean / pengerjaan</p>
            </div>
        </div>

        <div class="rounded-lg border border-border bg-card text-card-foreground shadow-sm">
            <div class="p-6 pb-2 flex flex-row items-center justify-between">
                <h2 class="text-sm font-medium">Booking Hari Ini</h2>
                <i data-lucide="calendar-check" class="w-4 h-4 text-muted-foreground" aria-hidden="true"></i>
            </div>
            <div class="p-6 pt-0">
                <div class="text-2xl font-bold tabular-nums">{{ $todayBookings }}</div>
                <p class="text-xs text-muted-foreground mt-1">{{ now()->format('d/m/Y') }}</p>
            </div>
        </div>

        @if(auth()->user()->isPemilik())
        <div class="rounded-lg border border-border bg-card text-card-foreground shadow-sm">
            <div class="p-6 pb-2 flex flex-row items-center justify-between">
                <h2 class="text-sm font-medium">Pendapatan Bulan Ini</h2>
                <i data-lucide="wallet" class="w-4 h-4 text-muted-foreground" aria-hidden="true"></i>
            </div>
            <div class="p-6 pt-0">
                <div class="text-2xl font-bold tabular-nums text-primary whitespace-nowrap">Rp {{ number_format($monthlyRevenue, 0, ',', '.') }}</div>
                <p class="text-xs text-muted-foreground mt-1">Akumulasi nota berstatus dibayar</p>
            </div>
        </div>
        @endif
    </div>

    @if($lowStockOils->isNotEmpty())
    <div class="rounded-lg border border-destructive/30 bg-destructive/5 p-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-3">
            <div class="flex items-center gap-2 text-destructive font-semibold text-sm">
                <i data-lucide="alert-triangle" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                <h2>Peringatan Stok Oli Menipis</h2>
            </div>
            <a href="{{ route('spareparts.index') }}" class="min-h-9 inline-flex items-center text-xs font-medium text-destructive hover:underline">
                Kelola stok
            </a>
        </div>
        <div class="grid gap-2 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($lowStockOils as $oil)
                <div class="flex items-center justify-between bg-card border border-border rounded-md px-3 py-2 text-sm">
                    <span class="truncate pr-2">{{ $oil->name }}</span>
                    <span class="px-2 py-0.5 rounded-md text-xs font-medium bg-destructive/10 text-destructive tabular-nums shrink-0">
                        Sisa {{ $oil->stock }}
                    </span>
                </div>
            @endforeach
        </div>
    </div>
    @endif

    <div class="rounded-lg border border-border bg-card text-card-foreground shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-border flex items-center justify-between gap-4">
            <h2 class="text-base font-semibold tracking-tight">Pengerjaan Terbaru</h2>
            <a href="{{ route('work-orders.index') }}" class="min-h-9 inline-flex items-center text-sm font-medium text-primary hover:underline">
                Lihat semua
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-muted/60 text-muted-foreground text-xs uppercase border-b border-border">
                    <tr>
                        <th class="px-6 py-3 font-medium">ID</th>
                        <th class="px-6 py-3 font-medium">Pelanggan</th>
                        <th class="px-6 py-3 font-medium">Motor</th>
                        <th class="px-6 py-3 font-medium">Tanggal</th>
                        <th class="px-6 py-3 font-medium">Status</th>
                        <th class="px-6 py-3 font-medium text-right">Total</th>
                        <th class="px-6 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @forelse($recentWorkOrders as $wo)
                    <tr class="hover:bg-muted/40 transition-colors">
                        <td class="px-6 py-3.5 text-muted-foreground tabular-nums">#{{ $wo->id }}</td>
                        <td class="px-6 py-3.5 font-medium">{{ $wo->customer->name }}</td>
                        <td class="px-6 py-3.5">
                            <span class="font-medium">{{ $wo->motorcycle->plate_number }}</span>
                            <span class="text-muted-foreground">({{ $wo->motorcycle->model }})</span>
                        </td>
                        <td class="px-6 py-3.5 text-muted-foreground tabular-nums whitespace-nowrap">{{ $wo->booking_date->format('d/m/Y') }}</td>
                        <td class="px-6 py-3.5 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 text-xs rounded-md font-medium {{ $wo->status === 'Dibayar' ? 'bg-primary/10 text-primary' : 'bg-secondary text-secondary-foreground border border-border' }}">
                                {{ $wo->status }}
                            </span>
                        </td>
                        <td class="px-6 py-3.5 text-right font-medium tabular-nums whitespace-nowrap">Rp {{ number_format($wo->total_amount, 0, ',', '.') }}</td>
                        <td class="px-6 py-3.5 text-right whitespace-nowrap">
                            <a href="{{ route('work-orders.show', $wo) }}"
                                class="inline-flex items-center min-h-9 px-3 rounded-md border border-input bg-background hover:bg-accent active:bg-border text-xs font-medium transition-colors">
                                Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-10 text-center text-sm text-muted-foreground">
                            Belum ada data pengerjaan. Klik Booking Baru untuk menambahkan antrean servis pertama.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
