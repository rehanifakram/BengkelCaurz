@extends('layouts.app')

@section('title', 'Sparepart & Stok Oli — BengkelCaurz')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-slate-900">Sparepart & Stok Oli</h2>
    <p class="text-sm text-slate-500">Kelola stok oli dan catat pembelian sparepart dari rekanan atau online</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <!-- Record Purchase (Pemilik & Staf) -->
    <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
        <h3 class="font-semibold text-slate-800 mb-3">Catat Pembelian Sparepart</h3>
        <form method="POST" action="{{ route('purchases.store') }}" class="space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Supplier / Rekanan</label>
                <select name="supplier_id" required class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm">
                    @foreach($suppliers as $sup)
                        <option value="{{ $sup->id }}">{{ $sup->name }} ({{ $sup->type }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Sparepart</label>
                <select name="sparepart_id" required class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm">
                    @foreach($spareparts as $sp)
                        <option value="{{ $sp->id }}">{{ $sp->name }} ({{ $sp->type }})</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Qty</label>
                    <input type="number" name="qty" value="1" min="1" required class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Harga Beli (Satuan)</label>
                    <input type="number" name="buy_price" min="0" required class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm">
                </div>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Tanggal Beli</label>
                <input type="date" name="purchase_date" value="{{ now()->toDateString() }}" required class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm">
            </div>
            <button type="submit" class="w-full py-2 bg-amber-500 hover:bg-amber-600 text-slate-950 font-semibold rounded-lg text-sm">
                Catat Pembelian
            </button>
        </form>
    </div>

    <!-- Sparepart List -->
    <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200">
            <h3 class="font-semibold text-slate-800">Daftar Sparepart & Stok Oli</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                    <tr>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Tipe</th>
                        <th class="px-4 py-3 text-center">Stok</th>
                        <th class="px-4 py-3 text-right">Harga Jual</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach($spareparts as $sp)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $sp->name }}</td>
                        <td class="px-4 py-3 uppercase text-xs">{{ $sp->type }}</td>
                        <td class="px-4 py-3 text-center">
                            @if($sp->isOil())
                                <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $sp->stock <= 5 ? 'bg-red-100 text-red-700' : 'bg-emerald-100 text-emerald-700' }}">
                                    {{ $sp->stock }}
                                </span>
                            @else
                                <span class="text-slate-400 text-xs">By Order</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right">Rp {{ number_format($sp->sell_price, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if(auth()->user()->isPemilik())
        <form method="POST" action="{{ route('spareparts.store') }}" class="p-4 bg-slate-50 border-t border-slate-200 grid grid-cols-1 sm:grid-cols-5 gap-2">
            @csrf
            <input type="text" name="name" placeholder="Nama sparepart baru" required class="sm:col-span-2 px-3 py-1.5 border border-slate-300 rounded text-xs">
            <select name="type" class="px-2 py-1.5 border border-slate-300 rounded text-xs">
                <option value="non-oli">Non-Oli</option>
                <option value="oli">Oli</option>
            </select>
            <input type="number" name="stock" value="0" min="0" placeholder="Stok" required class="px-2 py-1.5 border border-slate-300 rounded text-xs">
            <div class="flex gap-1">
                <input type="number" name="sell_price" placeholder="Harga Jual" min="0" required class="w-full px-2 py-1.5 border border-slate-300 rounded text-xs">
                <button type="submit" class="px-3 py-1.5 bg-slate-900 text-white rounded text-xs font-medium">+</button>
            </div>
        </form>
        @endif
    </div>
</div>

<!-- Recent Purchases -->
<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-200">
        <h3 class="font-semibold text-slate-800">Riwayat Pembelian Sparepart</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3">Supplier</th>
                    <th class="px-4 py-3">Sparepart</th>
                    <th class="px-4 py-3 text-center">Qty</th>
                    <th class="px-4 py-3 text-right">Harga Beli</th>
                    <th class="px-4 py-3 text-right">Total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($purchases as $p)
                <tr>
                    <td class="px-4 py-3">{{ $p->purchase_date->format('d/m/Y') }}</td>
                    <td class="px-4 py-3">{{ $p->supplier->name }}</td>
                    <td class="px-4 py-3 font-medium">{{ $p->sparepart->name }}</td>
                    <td class="px-4 py-3 text-center">{{ $p->qty }}</td>
                    <td class="px-4 py-3 text-right">Rp {{ number_format($p->buy_price, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-right font-semibold">Rp {{ number_format($p->buy_price * $p->qty, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-4 py-6 text-center text-slate-500">Belum ada riwayat pembelian.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t border-slate-200">{{ $purchases->links() }}</div>
</div>
@endsection
