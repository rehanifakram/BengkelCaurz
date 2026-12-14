@extends('layouts.app')

@section('title', "Nota #{$workOrder->id} — BengkelCaurz")

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <a href="{{ route('work-orders.index') }}" class="text-sm text-slate-500 hover:underline">&larr; Kembali ke daftar</a>
        <h2 class="text-2xl font-bold text-slate-900 mt-1">Nota Pengerjaan #{{ $workOrder->id }}</h2>
        <p class="text-sm text-slate-500">
            {{ $workOrder->customer->name }} ({{ $workOrder->customer->phone }}) &bull;
            {{ $workOrder->motorcycle->plate_number }} — {{ $workOrder->motorcycle->brand }} {{ $workOrder->motorcycle->model }}
        </p>
    </div>

    <form method="POST" action="{{ route('work-orders.status', $workOrder) }}" class="flex items-center gap-2">
        @csrf
        @method('PATCH')
        <select name="status" class="px-3 py-2 border border-slate-300 rounded-lg text-sm font-medium">
            @foreach($statuses as $st)
                <option value="{{ $st }}" @selected($workOrder->status === $st)>{{ $st }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold rounded-lg">
            Update Status
        </button>
    </form>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Left: Services & Spareparts -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Services -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
            <h3 class="font-semibold text-slate-800 mb-3">Jasa Layanan</h3>
            <table class="w-full text-sm mb-4">
                <thead class="bg-slate-50 text-slate-600 text-xs uppercase">
                    <tr>
                        <th class="px-3 py-2 text-left">Layanan</th>
                        <th class="px-3 py-2 text-right">Biaya</th>
                        <th class="px-3 py-2"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($workOrder->services as $item)
                    <tr>
                        <td class="px-3 py-2">{{ $item->service->name }}</td>
                        <td class="px-3 py-2 text-right">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                        <td class="px-3 py-2 text-right">
                            <form method="POST" action="{{ route('work-orders.services.remove', [$workOrder, $item]) }}">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline text-xs">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="3" class="px-3 py-3 text-slate-400 text-center">Belum ada layanan.</td></tr>
                    @endforelse
                </tbody>
            </table>

            <form method="POST" action="{{ route('work-orders.services.add', $workOrder) }}" class="flex flex-col sm:flex-row gap-2">
                @csrf
                <select name="service_id" required class="flex-1 px-3 py-2 border border-slate-300 rounded-lg text-sm">
                    <option value="">-- Pilih Layanan --</option>
                    @foreach($services as $svc)
                        <option value="{{ $svc->id }}">{{ $svc->name }} (Rp {{ number_format($svc->base_price, 0, ',', '.') }})</option>
                    @endforeach
                </select>
                <button type="submit" class="px-4 py-2 bg-amber-500 hover:bg-amber-600 text-slate-950 font-semibold rounded-lg text-sm">
                    + Tambah Jasa
                </button>
            </form>
        </div>

        <!-- Spareparts -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
            <h3 class="font-semibold text-slate-800 mb-3">Sparepart & Oli</h3>
            <table class="w-full text-sm mb-4">
                <thead class="bg-slate-50 text-slate-600 text-xs uppercase">
                    <tr>
                        <th class="px-3 py-2 text-left">Item</th>
                        <th class="px-3 py-2 text-center">Qty</th>
                        <th class="px-3 py-2 text-right">Harga</th>
                        <th class="px-3 py-2 text-right">Subtotal</th>
                        <th class="px-3 py-2"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($workOrder->spareparts as $item)
                    <tr>
                        <td class="px-3 py-2">{{ $item->sparepart->name }}</td>
                        <td class="px-3 py-2 text-center">{{ $item->qty }}</td>
                        <td class="px-3 py-2 text-right">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                        <td class="px-3 py-2 text-right font-medium">Rp {{ number_format($item->price * $item->qty, 0, ',', '.') }}</td>
                        <td class="px-3 py-2 text-right">
                            <form method="POST" action="{{ route('work-orders.spareparts.remove', [$workOrder, $item]) }}">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline text-xs">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="px-3 py-3 text-slate-400 text-center">Belum ada sparepart.</td></tr>
                    @endforelse
                </tbody>
            </table>

            <form method="POST" action="{{ route('work-orders.spareparts.add', $workOrder) }}" class="flex flex-col sm:flex-row gap-2">
                @csrf
                <select name="sparepart_id" required class="flex-1 px-3 py-2 border border-slate-300 rounded-lg text-sm">
                    <option value="">-- Pilih Sparepart --</option>
                    @foreach($spareparts as $sp)
                        <option value="{{ $sp->id }}">
                            {{ $sp->name }} (Rp {{ number_format($sp->sell_price, 0, ',', '.') }})
                            @if($sp->isOil()) — Stok: {{ $sp->stock }} @endif
                        </option>
                    @endforeach
                </select>
                <input type="number" name="qty" value="1" min="1" required class="w-24 px-3 py-2 border border-slate-300 rounded-lg text-sm">
                <button type="submit" class="px-4 py-2 bg-amber-500 hover:bg-amber-600 text-slate-950 font-semibold rounded-lg text-sm">
                    + Tambah Part
                </button>
            </form>
        </div>
    </div>

    <!-- Right: Summary & Machining Fee -->
    <div class="space-y-6">
        <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
            <h3 class="font-semibold text-slate-800 mb-3">Biaya Bubutan</h3>
            <form method="POST" action="{{ route('work-orders.machining', $workOrder) }}" class="space-y-3">
                @csrf @method('PATCH')
                <input type="number" name="machining_fee" value="{{ $workOrder->machining_fee }}" min="0" required
                    class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm">
                <button type="submit" class="w-full py-2 bg-slate-800 hover:bg-slate-900 text-white text-sm font-medium rounded-lg">
                    Simpan Biaya Bubutan
                </button>
            </form>
        </div>

        <div class="bg-slate-900 text-white p-5 rounded-xl shadow-sm">
            <p class="text-xs uppercase tracking-wider text-slate-400">Total Pembayaran</p>
            <p class="text-3xl font-bold text-amber-400 mt-1">Rp {{ number_format($workOrder->total_amount, 0, ',', '.') }}</p>
            <div class="mt-4 pt-4 border-t border-slate-800 text-xs text-slate-300 space-y-1">
                <p>Status: <strong>{{ $workOrder->status }}</strong></p>
                <p>Tanggal Booking: {{ $workOrder->booking_date->format('d/m/Y') }}</p>
                @if($workOrder->paid_at)
                    <p>Dibayar pada: {{ $workOrder->paid_at->format('d/m/Y H:i') }}</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
