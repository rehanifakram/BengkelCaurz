@extends('layouts.app')

@section('title', 'Dashboard — BengkelCaurz')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-slate-900">Dashboard</h2>
    <p class="text-sm text-slate-500">Ringkasan operasional BengkelCaurz hari ini</p>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
    <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
        <p class="text-sm text-slate-500">Pengerjaan Berjalan</p>
        <p class="text-3xl font-bold text-amber-600 mt-1">{{ $ongoingCount }}</p>
    </div>

    <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
        <p class="text-sm text-slate-500">Booking Hari Ini</p>
        <p class="text-3xl font-bold text-blue-600 mt-1">{{ $todayBookings }}</p>
    </div>

    @if(auth()->user()->isPemilik())
    <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
        <p class="text-sm text-slate-500">Pendapatan Bulan Ini</p>
        <p class="text-3xl font-bold text-emerald-600 mt-1">Rp {{ number_format($monthlyRevenue, 0, ',', '.') }}</p>
    </div>
    @endif
</div>

@if($lowStockOils->isNotEmpty())
<div class="mb-6 bg-amber-50 border border-amber-200 rounded-xl p-4">
    <h3 class="font-semibold text-amber-800 text-sm mb-2">Peringatan Stok Oli Menipis</h3>
    <ul class="text-sm text-amber-700 list-disc list-inside">
        @foreach($lowStockOils as $oil)
            <li>{{ $oil->name }} — sisa <strong>{{ $oil->stock }}</strong></li>
        @endforeach
    </ul>
</div>
@endif

<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
        <h3 class="font-semibold text-slate-800">Pengerjaan Terbaru</h3>
        <a href="{{ route('work-orders.create') }}" class="px-3 py-1.5 bg-amber-500 hover:bg-amber-600 text-slate-950 text-sm font-semibold rounded-lg">
            + Booking Baru
        </a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                <tr>
                    <th class="px-5 py-3">Pelanggan</th>
                    <th class="px-5 py-3">Motor</th>
                    <th class="px-5 py-3">Tanggal</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Total</th>
                    <th class="px-5 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($recentWorkOrders as $wo)
                <tr class="hover:bg-slate-50">
                    <td class="px-5 py-3 font-medium">{{ $wo->customer->name }}</td>
                    <td class="px-5 py-3">{{ $wo->motorcycle->plate_number }} ({{ $wo->motorcycle->model }})</td>
                    <td class="px-5 py-3">{{ $wo->booking_date->format('d/m/Y') }}</td>
                    <td class="px-5 py-3">
                        <span class="px-2 py-1 text-xs rounded-full font-semibold bg-slate-100 text-slate-700">
                            {{ $wo->status }}
                        </span>
                    </td>
                    <td class="px-5 py-3 text-right font-medium">Rp {{ number_format($wo->total_amount, 0, ',', '.') }}</td>
                    <td class="px-5 py-3 text-right">
                        <a href="{{ route('work-orders.show', $wo) }}" class="text-amber-600 hover:underline font-medium">Detail</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-5 py-6 text-center text-slate-500">Belum ada data pengerjaan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
