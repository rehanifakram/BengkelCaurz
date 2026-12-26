@extends('layouts.app')

@section('title', 'Pengerjaan & Booking | BengkelCaurz')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold tracking-tight">Pengerjaan &amp; Booking</h1>
            <p class="text-sm text-muted-foreground">Kelola antrean booking, progres pengerjaan, dan pembayaran</p>
        </div>
        <a href="{{ route('work-orders.create') }}"
            class="inline-flex items-center justify-center gap-2 h-9 px-3 rounded-md bg-primary text-primary-foreground hover:bg-primary/90 text-sm font-medium transition-colors shrink-0">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Buat Booking Baru</span>
        </a>
    </div>

    <div class="rounded-lg border border-border bg-card shadow-sm p-4">
        <form method="GET" action="{{ route('work-orders.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
            <div class="space-y-1">
                <label for="wo-search" class="text-xs font-medium text-muted-foreground">Cari</label>
                <input id="wo-search" type="text" name="search" value="{{ $search }}" placeholder="Nama / no. polisi..."
                    class="w-full h-9 px-3 bg-background border border-input rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-ring">
            </div>

            <div class="space-y-1">
                <label for="wo-status" class="text-xs font-medium text-muted-foreground">Status</label>
                <select id="wo-status" name="status"
                    class="w-full h-9 px-3 bg-background border border-input rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-ring">
                    <option value="">Semua Status</option>
                    @foreach($statuses as $st)
                        <option value="{{ $st }}" @selected($status === $st)>{{ $st }}</option>
                    @endforeach
                </select>
            </div>

            <div class="space-y-1">
                <label for="wo-date" class="text-xs font-medium text-muted-foreground">Tanggal</label>
                <input id="wo-date" type="date" name="date" value="{{ $date }}"
                    class="w-full h-9 px-3 bg-background border border-input rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-ring tabular-nums">
            </div>

            <div class="space-y-1">
                <label for="wo-sort" class="text-xs font-medium text-muted-foreground">Urutan</label>
                <select id="wo-sort" name="sort"
                    class="w-full h-9 px-3 bg-background border border-input rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-ring">
                    <option value="latest" @selected($sort === 'latest')>Terbaru</option>
                    <option value="oldest" @selected($sort === 'oldest')>Terlama</option>
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="flex-1 h-9 px-4 bg-primary text-primary-foreground hover:bg-primary/90 text-sm font-medium rounded-md transition-colors">
                    Filter
                </button>
                <a href="{{ route('work-orders.index') }}" class="inline-flex items-center justify-center h-9 px-3 border border-input bg-background hover:bg-accent text-sm font-medium rounded-md transition-colors">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <div class="rounded-lg border border-border bg-card shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-muted/60 text-muted-foreground uppercase text-xs border-b border-border">
                    <tr>
                        <th class="px-6 py-3 font-medium">#</th>
                        <th class="px-6 py-3 font-medium">Pelanggan</th>
                        <th class="px-6 py-3 font-medium">Motor</th>
                        <th class="px-6 py-3 font-medium">Tanggal Booking</th>
                        <th class="px-6 py-3 font-medium">Status</th>
                        <th class="px-6 py-3 font-medium text-right">Total</th>
                        <th class="px-6 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @forelse($workOrders as $wo)
                    <tr class="hover:bg-muted/40 transition-colors">
                        <td class="px-6 py-3.5 text-muted-foreground tabular-nums">#{{ $wo->id }}</td>
                        <td class="px-6 py-3.5 font-medium">{{ $wo->customer->name }}</td>
                        <td class="px-6 py-3.5">
                            <span class="font-medium">{{ $wo->motorcycle->plate_number }}</span>
                            <span class="text-muted-foreground">({{ $wo->motorcycle->brand }} {{ $wo->motorcycle->model }})</span>
                        </td>
                        <td class="px-6 py-3.5 text-muted-foreground tabular-nums">{{ $wo->booking_date->format('d/m/Y') }}</td>
                        <td class="px-6 py-3.5">
                            <span class="inline-flex items-center px-2.5 py-0.5 text-xs rounded-full font-medium {{ $wo->status === 'Dibayar' ? 'bg-primary/10 text-primary' : 'bg-secondary text-secondary-foreground border border-border' }}">
                                {{ $wo->status }}
                            </span>
                        </td>
                        <td class="px-6 py-3.5 text-right font-semibold tabular-nums">Rp {{ number_format($wo->total_amount, 0, ',', '.') }}</td>
                        <td class="px-6 py-3.5 text-right">
                            <a href="{{ route('work-orders.show', $wo) }}"
                                class="inline-flex items-center h-8 px-3 rounded-md border border-input bg-background hover:bg-accent text-xs font-medium transition-colors">
                                Kelola
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-10 text-center text-sm text-muted-foreground">
                            Tidak ada data pengerjaan yang sesuai.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-border">
            {{ $workOrders->links() }}
        </div>
    </div>
</div>
@endsection
