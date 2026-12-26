@extends('layouts.app')

@section('title', 'Laporan & Export | BengkelCaurz')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold tracking-tight">Laporan &amp; Export</h1>
            <p class="text-sm text-muted-foreground">Rekap pendapatan servis dan pembelian sparepart</p>
        </div>
        <div class="flex flex-wrap gap-2 shrink-0">
            <a href="{{ route('reports.csv', ['from' => $from, 'to' => $to]) }}"
                class="inline-flex items-center gap-2 h-9 px-3 rounded-md border border-input bg-card hover:bg-accent text-sm font-medium transition-colors">
                <i data-lucide="download" class="w-4 h-4"></i>
                <span>Export CSV</span>
            </a>
            <a href="{{ route('reports.print', ['from' => $from, 'to' => $to]) }}" target="_blank"
                class="inline-flex items-center gap-2 h-9 px-3 rounded-md bg-primary text-primary-foreground hover:bg-primary/90 text-sm font-medium transition-colors">
                <i data-lucide="printer" class="w-4 h-4"></i>
                <span>Cetak / PDF</span>
            </a>
        </div>
    </div>

    <div class="rounded-lg border border-border bg-card shadow-sm p-4">
        <form method="GET" action="{{ route('reports.index') }}" class="flex flex-wrap items-end gap-3">
            <div class="space-y-1">
                <label for="rep-from" class="text-xs font-medium text-muted-foreground">Dari Tanggal</label>
                <input id="rep-from" type="date" name="from" value="{{ $from }}"
                    class="h-9 px-3 bg-background border border-input rounded-md text-sm tabular-nums focus:outline-none focus:ring-2 focus:ring-ring">
            </div>
            <div class="space-y-1">
                <label for="rep-to" class="text-xs font-medium text-muted-foreground">Sampai Tanggal</label>
                <input id="rep-to" type="date" name="to" value="{{ $to }}"
                    class="h-9 px-3 bg-background border border-input rounded-md text-sm tabular-nums focus:outline-none focus:ring-2 focus:ring-ring">
            </div>
            <button type="submit" class="h-9 px-4 bg-primary text-primary-foreground hover:bg-primary/90 font-medium rounded-md text-sm transition-colors">
                Tampilkan
            </button>
        </form>
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div class="rounded-lg border border-border bg-card shadow-sm">
            <div class="p-6 pb-2 flex items-center justify-between">
                <h3 class="text-sm font-medium">Total Pendapatan (Dibayar)</h3>
                <i data-lucide="trending-up" class="w-4 h-4 text-primary"></i>
            </div>
            <div class="p-6 pt-0">
                <div class="text-3xl font-bold text-primary tabular-nums">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
                <p class="text-xs text-muted-foreground mt-1">Periode {{ $from }} s/d {{ $to }}</p>
            </div>
        </div>

        <div class="rounded-lg border border-border bg-card shadow-sm">
            <div class="p-6 pb-2 flex items-center justify-between">
                <h3 class="text-sm font-medium">Total Pembelian Sparepart</h3>
                <i data-lucide="trending-down" class="w-4 h-4 text-destructive"></i>
            </div>
            <div class="p-6 pt-0">
                <div class="text-3xl font-bold text-destructive tabular-nums">Rp {{ number_format($totalPurchases, 0, ',', '.') }}</div>
                <p class="text-xs text-muted-foreground mt-1">Periode {{ $from }} s/d {{ $to }}</p>
            </div>
        </div>
    </div>

    <div class="rounded-lg border border-border bg-card shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-border">
            <h3 class="text-base font-semibold tracking-tight">Riwayat Transaksi Dibayar</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-muted/60 text-muted-foreground uppercase text-xs border-b border-border">
                    <tr>
                        <th class="px-6 py-3 font-medium">Tanggal Bayar</th>
                        <th class="px-6 py-3 font-medium">Pelanggan</th>
                        <th class="px-6 py-3 font-medium">Motor</th>
                        <th class="px-6 py-3 font-medium text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @forelse($paidOrders as $o)
                    <tr class="hover:bg-muted/40 transition-colors">
                        <td class="px-6 py-3.5 text-muted-foreground tabular-nums">{{ optional($o->paid_at)->format('d/m/Y H:i') }}</td>
                        <td class="px-6 py-3.5 font-medium">{{ $o->customer->name }}</td>
                        <td class="px-6 py-3.5">
                            <span class="font-medium">{{ $o->motorcycle->plate_number }}</span>
                            <span class="text-muted-foreground">({{ $o->motorcycle->model }})</span>
                        </td>
                        <td class="px-6 py-3.5 text-right font-semibold tabular-nums">Rp {{ number_format($o->total_amount, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-muted-foreground text-sm">
                            Tidak ada transaksi pada rentang tanggal ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
