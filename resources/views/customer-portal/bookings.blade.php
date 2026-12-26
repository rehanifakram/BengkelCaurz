@extends('layouts.app')

@section('title', 'Booking & Riwayat Servis | BengkelCaurz')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold tracking-tight">Booking &amp; Riwayat Servis</h1>
            <p class="text-sm text-muted-foreground">Daftar seluruh jadwal booking, progres pengerjaan, dan arsip nota motor Anda</p>
        </div>
        <a href="{{ route('customer.bookings.create') }}"
            class="inline-flex items-center justify-center gap-2 min-h-11 px-4 rounded-md bg-primary text-primary-foreground hover:bg-primary/90 active:bg-primary/80 text-sm font-medium transition-colors shrink-0">
            <i data-lucide="calendar-plus" class="w-4 h-4" aria-hidden="true"></i>
            <span>Booking Servis Baru</span>
        </a>
    </div>

    <div class="rounded-lg border border-border bg-card shadow-sm p-4">
        <form method="GET" action="{{ route('customer.bookings.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3 items-end">
            <div class="space-y-1">
                <label for="cb-search" class="text-xs font-medium text-muted-foreground">Cari Kendaraan / Keluhan</label>
                <input id="cb-search" type="text" name="search" value="{{ $search }}" placeholder="No. polisi, model, atau catatan..."
                    class="w-full h-11 px-3 bg-background border border-input rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-ring">
            </div>

            <div class="space-y-1">
                <label for="cb-status" class="text-xs font-medium text-muted-foreground">Tahap Pengerjaan</label>
                <select id="cb-status" name="status"
                    class="w-full h-11 px-3 bg-background border border-input rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-ring">
                    <option value="">Semua Tahap</option>
                    @foreach($statuses as $st)
                        <option value="{{ $st }}" @selected($status === $st)>{{ $st }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="flex-1 h-11 px-4 bg-primary text-primary-foreground hover:bg-primary/90 active:bg-primary/80 text-sm font-medium rounded-md transition-colors">
                    Terapkan Filter
                </button>
                <a href="{{ route('customer.bookings.index') }}"
                    class="inline-flex items-center justify-center h-11 px-3.5 border border-input bg-background hover:bg-accent active:bg-border text-sm font-medium rounded-md transition-colors">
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
                        <th class="px-3 py-3 font-medium">Nota</th>
                        <th class="px-3 py-3 font-medium">Kendaraan</th>
                        <th class="px-3 py-3 font-medium">Tanggal</th>
                        <th class="px-3 py-3 font-medium">Keluhan</th>
                        <th class="px-3 py-3 font-medium">Tahap</th>
                        <th class="px-3 py-3 font-medium text-right">Total</th>
                        <th class="px-3 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @forelse($workOrders as $wo)
                        <tr class="hover:bg-muted/40 transition-colors">
                            <td class="px-3 py-3.5 text-muted-foreground tabular-nums">#{{ $wo->id }}</td>
                            <td class="px-3 py-3.5 whitespace-nowrap">
                                <span class="px-2 py-0.5 rounded bg-foreground text-background font-semibold tracking-wider text-xs tabular-nums">
                                    {{ $wo->motorcycle->plate_number }}
                                </span>
                                <span class="ml-1.5 text-xs text-muted-foreground">{{ $wo->motorcycle->model }}</span>
                            </td>
                            <td class="px-3 py-3.5 text-muted-foreground tabular-nums whitespace-nowrap">{{ $wo->booking_date->format('d/m/Y') }}</td>
                            <td class="px-3 py-3.5 max-w-[180px] truncate">{{ $wo->notes ?: 'Tanpa catatan' }}</td>
                            <td class="px-3 py-3.5 whitespace-nowrap">
                                <span class="inline-flex items-center px-2 py-0.5 text-xs rounded-md font-medium {{ $wo->status === 'Dibayar' ? 'bg-primary/10 text-primary' : 'bg-secondary text-secondary-foreground border border-border' }}">
                                    {{ $wo->status }}
                                </span>
                            </td>
                            <td class="px-3 py-3.5 text-right font-semibold tabular-nums whitespace-nowrap">
                                Rp {{ number_format($wo->total_amount, 0, ',', '.') }}
                            </td>
                            <td class="px-3 py-3.5 text-right whitespace-nowrap">
                                <a href="{{ route('customer.bookings.show', $wo) }}"
                                    class="inline-flex items-center min-h-9 px-2.5 rounded-md border border-input bg-background hover:bg-accent active:bg-border text-xs font-medium transition-colors">
                                    Rincian
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-sm text-muted-foreground">
                                @if($search || $status)
                                    Tidak ditemukan booking yang cocok dengan filter pencarian Anda. Klik Reset untuk menampilkan seluruh riwayat.
                                @else
                                    Belum ada riwayat booking servis. Klik tombol Booking Servis Baru untuk menjadwalkan kedatangan ke bengkel.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($workOrders->hasPages())
            <div class="p-4 border-t border-border">
                {{ $workOrders->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
