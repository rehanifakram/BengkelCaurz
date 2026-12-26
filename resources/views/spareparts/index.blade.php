@extends('layouts.app')

@section('title', 'Sparepart & Stok Oli | BengkelCaurz')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-xl font-bold tracking-tight">Sparepart &amp; Stok Oli</h1>
        <p class="text-sm text-muted-foreground">Kelola stok oli dan catat pembelian sparepart dari rekanan atau online</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Record Purchase (Pemilik & Staf) -->
        <div class="rounded-lg border border-border bg-card shadow-sm p-6 h-fit">
            <h3 class="text-base font-semibold tracking-tight mb-4">Catat Pembelian Sparepart</h3>
            <form method="POST" action="{{ route('purchases.store') }}" class="space-y-3.5">
                @csrf
                <div class="space-y-1">
                    <label for="pur-supplier" class="text-xs font-medium text-muted-foreground">Supplier / Rekanan</label>
                    <select id="pur-supplier" name="supplier_id" required
                        class="w-full h-9 px-3 bg-background border border-input rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-ring">
                        @foreach($suppliers as $sup)
                            <option value="{{ $sup->id }}">{{ $sup->name }} ({{ $sup->type }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="space-y-1">
                    <label for="pur-part" class="text-xs font-medium text-muted-foreground">Sparepart</label>
                    <select id="pur-part" name="sparepart_id" required
                        class="w-full h-9 px-3 bg-background border border-input rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-ring">
                        @foreach($spareparts as $sp)
                            <option value="{{ $sp->id }}">{{ $sp->name }} ({{ $sp->type }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div class="space-y-1">
                        <label for="pur-qty" class="text-xs font-medium text-muted-foreground">Qty</label>
                        <input id="pur-qty" type="number" name="qty" value="1" min="1" required
                            class="w-full h-9 px-3 bg-background border border-input rounded-md text-sm tabular-nums focus:outline-none focus:ring-2 focus:ring-ring">
                    </div>
                    <div class="space-y-1">
                        <label for="pur-price" class="text-xs font-medium text-muted-foreground">Harga Beli</label>
                        <input id="pur-price" type="number" name="buy_price" min="0" required placeholder="Rp"
                            class="w-full h-9 px-3 bg-background border border-input rounded-md text-sm tabular-nums focus:outline-none focus:ring-2 focus:ring-ring">
                    </div>
                </div>
                <div class="space-y-1">
                    <label for="pur-date" class="text-xs font-medium text-muted-foreground">Tanggal Beli</label>
                    <input id="pur-date" type="date" name="purchase_date" value="{{ now()->toDateString() }}" required
                        class="w-full h-9 px-3 bg-background border border-input rounded-md text-sm tabular-nums focus:outline-none focus:ring-2 focus:ring-ring">
                </div>
                <button type="submit" class="w-full h-9 bg-primary text-primary-foreground hover:bg-primary/90 font-medium rounded-md text-sm transition-colors">
                    Catat Pembelian
                </button>
            </form>
        </div>

        <!-- Sparepart List -->
        <div class="lg:col-span-2 rounded-lg border border-border bg-card shadow-sm overflow-hidden flex flex-col">
            <div class="px-6 py-4 border-b border-border flex items-center justify-between">
                <h3 class="text-base font-semibold tracking-tight">Daftar Sparepart &amp; Stok Oli</h3>
                <span class="text-xs text-muted-foreground tabular-nums">{{ $spareparts->count() }} item</span>
            </div>
            <div class="overflow-x-auto flex-1">
                <table class="w-full text-sm text-left">
                    <thead class="bg-muted/60 text-muted-foreground uppercase text-xs border-b border-border">
                        <tr>
                            <th class="px-6 py-3 font-medium">Nama</th>
                            <th class="px-6 py-3 font-medium">Tipe</th>
                            <th class="px-6 py-3 font-medium text-center">Stok</th>
                            <th class="px-6 py-3 font-medium text-right">Harga Jual</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @foreach($spareparts as $sp)
                        <tr class="hover:bg-muted/40 transition-colors">
                            <td class="px-6 py-3 font-medium">{{ $sp->name }}</td>
                            <td class="px-6 py-3">
                                <span class="px-2 py-0.5 rounded-full text-xs uppercase font-medium bg-secondary text-secondary-foreground border border-border">
                                    {{ $sp->type }}
                                </span>
                            </td>
                            <td class="px-6 py-3 text-center tabular-nums">
                                @if($sp->isOil())
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $sp->stock <= 5 ? 'bg-destructive/10 text-destructive' : 'bg-primary/10 text-primary' }}">
                                        {{ $sp->stock }}
                                    </span>
                                @else
                                    <span class="text-muted-foreground text-xs">By Order</span>
                                @endif
                            </td>
                            <td class="px-6 py-3 text-right font-medium tabular-nums">Rp {{ number_format($sp->sell_price, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if(auth()->user()->isPemilik())
            <form method="POST" action="{{ route('spareparts.store') }}" class="p-4 bg-muted/30 border-t border-border grid grid-cols-1 sm:grid-cols-12 gap-2 items-end">
                @csrf
                <div class="sm:col-span-4 space-y-1">
                    <label for="sp-name" class="text-[11px] font-medium text-muted-foreground">Item Baru</label>
                    <input id="sp-name" type="text" name="name" placeholder="Nama sparepart" required
                        class="w-full h-8 px-2.5 bg-background border border-input rounded-md text-xs focus:outline-none focus:ring-2 focus:ring-ring">
                </div>
                <div class="sm:col-span-2 space-y-1">
                    <label for="sp-type" class="text-[11px] font-medium text-muted-foreground">Tipe</label>
                    <select id="sp-type" name="type"
                        class="w-full h-8 px-2 bg-background border border-input rounded-md text-xs focus:outline-none focus:ring-2 focus:ring-ring">
                        <option value="non-oli">Non-Oli</option>
                        <option value="oli">Oli</option>
                    </select>
                </div>
                <div class="sm:col-span-2 space-y-1">
                    <label for="sp-stock" class="text-[11px] font-medium text-muted-foreground">Stok</label>
                    <input id="sp-stock" type="number" name="stock" value="0" min="0" required
                        class="w-full h-8 px-2.5 bg-background border border-input rounded-md text-xs tabular-nums focus:outline-none focus:ring-2 focus:ring-ring">
                </div>
                <div class="sm:col-span-3 space-y-1">
                    <label for="sp-sell" class="text-[11px] font-medium text-muted-foreground">Harga Jual</label>
                    <input id="sp-sell" type="number" name="sell_price" placeholder="Rp" min="0" required
                        class="w-full h-8 px-2.5 bg-background border border-input rounded-md text-xs tabular-nums focus:outline-none focus:ring-2 focus:ring-ring">
                </div>
                <div class="sm:col-span-1">
                    <button type="submit" aria-label="Tambah sparepart" class="w-full h-8 bg-primary text-primary-foreground hover:bg-primary/90 rounded-md text-xs font-medium transition-colors">
                        +
                    </button>
                </div>
            </form>
            @endif
        </div>
    </div>

    <!-- Recent Purchases -->
    <div class="rounded-lg border border-border bg-card shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-border">
            <h3 class="text-base font-semibold tracking-tight">Riwayat Pembelian Sparepart</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-muted/60 text-muted-foreground uppercase text-xs border-b border-border">
                    <tr>
                        <th class="px-6 py-3 font-medium">Tanggal</th>
                        <th class="px-6 py-3 font-medium">Supplier</th>
                        <th class="px-6 py-3 font-medium">Sparepart</th>
                        <th class="px-6 py-3 font-medium text-center">Qty</th>
                        <th class="px-6 py-3 font-medium text-right">Harga Beli</th>
                        <th class="px-6 py-3 font-medium text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @forelse($purchases as $p)
                    <tr class="hover:bg-muted/40 transition-colors">
                        <td class="px-6 py-3 text-muted-foreground tabular-nums">{{ $p->purchase_date->format('d/m/Y') }}</td>
                        <td class="px-6 py-3">{{ $p->supplier->name }}</td>
                        <td class="px-6 py-3 font-medium">{{ $p->sparepart->name }}</td>
                        <td class="px-6 py-3 text-center tabular-nums">{{ $p->qty }}</td>
                        <td class="px-6 py-3 text-right tabular-nums">Rp {{ number_format($p->buy_price, 0, ',', '.') }}</td>
                        <td class="px-6 py-3 text-right font-semibold tabular-nums">Rp {{ number_format($p->buy_price * $p->qty, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-muted-foreground text-sm">
                            Belum ada riwayat pembelian.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-border">{{ $purchases->links() }}</div>
    </div>
</div>
@endsection
