@extends('layouts.app')

@section('title', 'Pengerjaan & Booking — BengkelCaurz')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <h2 class="text-2xl font-bold text-slate-900">Pengerjaan & Booking</h2>
        <p class="text-sm text-slate-500">Kelola antrean booking, progres pengerjaan, dan pembayaran</p>
    </div>
    <a href="{{ route('work-orders.create') }}" class="px-4 py-2 bg-amber-500 hover:bg-amber-600 text-slate-950 font-semibold rounded-lg text-sm text-center">
        + Buat Booking Baru
    </a>
</div>

<form method="GET" action="{{ route('work-orders.index') }}" class="bg-white p-4 rounded-xl shadow-sm border border-slate-200 mb-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
    <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama / no. polisi..."
        class="px-3 py-2 border border-slate-300 rounded-lg text-sm">

    <select name="status" class="px-3 py-2 border border-slate-300 rounded-lg text-sm">
        <option value="">Semua Status</option>
        @foreach($statuses as $st)
            <option value="{{ $st }}" @selected($status === $st)>{{ $st }}</option>
        @endforeach
    </select>

    <input type="date" name="date" value="{{ $date }}" class="px-3 py-2 border border-slate-300 rounded-lg text-sm">

    <select name="sort" class="px-3 py-2 border border-slate-300 rounded-lg text-sm">
        <option value="latest" @selected($sort === 'latest')>Terbaru</option>
        <option value="oldest" @selected($sort === 'oldest')>Terlama</option>
    </select>

    <div class="flex gap-2">
        <button type="submit" class="flex-1 px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-sm font-medium rounded-lg">Filter</button>
        <a href="{{ route('work-orders.index') }}" class="px-3 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 text-sm rounded-lg">Reset</a>
    </div>
</form>

<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                <tr>
                    <th class="px-5 py-3">#</th>
                    <th class="px-5 py-3">Pelanggan</th>
                    <th class="px-5 py-3">Motor</th>
                    <th class="px-5 py-3">Tanggal Booking</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Total</th>
                    <th class="px-5 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($workOrders as $wo)
                <tr class="hover:bg-slate-50">
                    <td class="px-5 py-3 text-slate-500">#{{ $wo->id }}</td>
                    <td class="px-5 py-3 font-medium">{{ $wo->customer->name }}</td>
                    <td class="px-5 py-3">{{ $wo->motorcycle->plate_number }} — {{ $wo->motorcycle->brand }} {{ $wo->motorcycle->model }}</td>
                    <td class="px-5 py-3">{{ $wo->booking_date->format('d/m/Y') }}</td>
                    <td class="px-5 py-3">
                        <span class="px-2.5 py-1 text-xs rounded-full font-semibold
                            {{ $wo->status === 'Dibayar' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-800' }}">
                            {{ $wo->status }}
                        </span>
                    </td>
                    <td class="px-5 py-3 text-right font-semibold">Rp {{ number_format($wo->total_amount, 0, ',', '.') }}</td>
                    <td class="px-5 py-3 text-right">
                        <a href="{{ route('work-orders.show', $wo) }}" class="px-3 py-1 bg-slate-100 hover:bg-slate-200 rounded text-slate-800 font-medium">
                            Kelola
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-5 py-8 text-center text-slate-500">Tidak ada data pengerjaan yang sesuai.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t border-slate-200">
        {{ $workOrders->links() }}
    </div>
</div>
@endsection
