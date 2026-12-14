@extends('layouts.app')

@section('title', 'Laporan & Export — BengkelCaurz')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <h2 class="text-2xl font-bold text-slate-900">Laporan & Export</h2>
        <p class="text-sm text-slate-500">Rekap pendapatan servis dan pembelian sparepart</p>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('reports.csv', ['from' => $from, 'to' => $to]) }}" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-lg">
            Export CSV
        </a>
        <a href="{{ route('reports.print', ['from' => $from, 'to' => $to]) }}" target="_blank" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-sm font-semibold rounded-lg">
            Cetak / PDF
        </a>
    </div>
</div>

<form method="GET" action="{{ route('reports.index') }}" class="bg-white p-4 rounded-xl shadow-sm border border-slate-200 mb-6 flex flex-wrap items-end gap-3">
    <div>
        <label class="block text-xs text-slate-600 mb-1">Dari Tanggal</label>
        <input type="date" name="from" value="{{ $from }}" class="px-3 py-2 border border-slate-300 rounded-lg text-sm">
    </div>
    <div>
        <label class="block text-xs text-slate-600 mb-1">Sampai Tanggal</label>
        <input type="date" name="to" value="{{ $to }}" class="px-3 py-2 border border-slate-300 rounded-lg text-sm">
    </div>
    <button type="submit" class="px-4 py-2 bg-amber-500 hover:bg-amber-600 text-slate-950 font-semibold rounded-lg text-sm">
        Tampilkan
    </button>
</form>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
    <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
        <p class="text-sm text-slate-500">Total Pendapatan (Dibayar)</p>
        <p class="text-2xl font-bold text-emerald-600 mt-1">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
    </div>
    <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
        <p class="text-sm text-slate-500">Total Pembelian Sparepart</p>
        <p class="text-2xl font-bold text-red-600 mt-1">Rp {{ number_format($totalPurchases, 0, ',', '.') }}</p>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden mb-6">
    <div class="px-5 py-4 border-b border-slate-200">
        <h3 class="font-semibold text-slate-800">Riwayat Transaksi Dibayar</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3">Tanggal Bayar</th>
                    <th class="px-4 py-3">Pelanggan</th>
                    <th class="px-4 py-3">Motor</th>
                    <th class="px-4 py-3 text-right">Total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($paidOrders as $o)
                <tr>
                    <td class="px-4 py-3">{{ optional($o->paid_at)->format('d/m/Y H:i') }}</td>
                    <td class="px-4 py-3 font-medium">{{ $o->customer->name }}</td>
                    <td class="px-4 py-3">{{ $o->motorcycle->plate_number }} — {{ $o->motorcycle->model }}</td>
                    <td class="px-4 py-3 text-right font-semibold">Rp {{ number_format($o->total_amount, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-4 py-6 text-center text-slate-500">Tidak ada transaksi pada rentang tanggal ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
