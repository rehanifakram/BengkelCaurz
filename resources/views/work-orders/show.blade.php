@extends('layouts.app')

@section('title', "Nota #{$workOrder->id} | BengkelCaurz")

@section('content')
<div class="space-y-6">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <a href="{{ route('work-orders.index') }}" class="inline-flex items-center gap-1.5 text-sm text-muted-foreground hover:text-foreground mb-2">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                <span>Kembali ke daftar</span>
            </a>
            <h1 class="text-xl font-bold tracking-tight">Nota Pengerjaan #{{ $workOrder->id }}</h1>
            <p class="text-sm text-muted-foreground mt-0.5">
                {{ $workOrder->customer->name }} ({{ $workOrder->customer->phone }}) &bull;
                {{ $workOrder->motorcycle->plate_number }} ({{ $workOrder->motorcycle->brand }} {{ $workOrder->motorcycle->model }})
            </p>
        </div>

        <form method="POST" action="{{ route('work-orders.status', $workOrder) }}" class="flex items-center gap-2 shrink-0">
            @csrf
            @method('PATCH')
            <select name="status" aria-label="Status pengerjaan"
                class="h-9 px-3 bg-background border border-input rounded-md text-sm font-medium focus:outline-none focus:ring-2 focus:ring-ring">
                @foreach($statuses as $st)
                    <option value="{{ $st }}" @selected($workOrder->status === $st)>{{ $st }}</option>
                @endforeach
            </select>
            <button type="submit" class="h-9 px-4 bg-primary text-primary-foreground hover:bg-primary/90 text-sm font-medium rounded-md transition-colors">
                Update Status
            </button>
        </form>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            @if($workOrder->notes)
            <div class="rounded-lg border border-border bg-card shadow-sm p-5 space-y-1">
                <h2 class="text-sm font-semibold tracking-tight">Catatan Keluhan / Permintaan Pelanggan</h2>
                <p class="text-sm text-muted-foreground">{{ $workOrder->notes }}</p>
            </div>
            @endif

            <div class="rounded-lg border border-border bg-card shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-border flex items-center justify-between">
                    <h3 class="text-base font-semibold tracking-tight">Jasa Layanan</h3>
                    <span class="text-xs text-muted-foreground tabular-nums">{{ $workOrder->services->count() }} item</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-muted/60 text-muted-foreground text-xs uppercase border-b border-border">
                            <tr>
                                <th class="px-6 py-3 font-medium">Layanan</th>
                                <th class="px-6 py-3 font-medium text-right">Biaya</th>
                                <th class="px-6 py-3"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border">
                            @forelse($workOrder->services as $item)
                            <tr class="hover:bg-muted/40">
                                <td class="px-6 py-3 font-medium">{{ $item->service->name }}</td>
                                <td class="px-6 py-3 text-right tabular-nums">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                <td class="px-6 py-3 text-right">
                                    <form method="POST" action="{{ route('work-orders.services.remove', [$workOrder, $item]) }}">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-destructive hover:underline text-xs font-medium">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="3" class="px-6 py-6 text-muted-foreground text-center text-sm">Belum ada layanan.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <form method="POST" action="{{ route('work-orders.services.add', $workOrder) }}" class="p-4 border-t border-border bg-muted/30 flex flex-col sm:flex-row gap-2">
                    @csrf
                    <select name="service_id" required aria-label="Pilih layanan"
                        class="flex-1 h-9 px-3 bg-background border border-input rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-ring">
                        <option value="">-- Pilih Layanan --</option>
                        @foreach($services as $svc)
                            <option value="{{ $svc->id }}">{{ $svc->name }} (Rp {{ number_format($svc->base_price, 0, ',', '.') }})</option>
                        @endforeach
                    </select>
                    <button type="submit" class="h-9 px-4 bg-primary text-primary-foreground hover:bg-primary/90 font-medium rounded-md text-sm transition-colors shrink-0">
                        + Tambah Jasa
                    </button>
                </form>
            </div>

            <!-- Spareparts -->
            <div class="rounded-lg border border-border bg-card shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-border flex items-center justify-between">
                    <h3 class="text-base font-semibold tracking-tight">Sparepart &amp; Oli</h3>
                    <span class="text-xs text-muted-foreground tabular-nums">{{ $workOrder->spareparts->count() }} item</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-muted/60 text-muted-foreground text-xs uppercase border-b border-border">
                            <tr>
                                <th class="px-6 py-3 font-medium">Item</th>
                                <th class="px-6 py-3 font-medium text-center">Qty</th>
                                <th class="px-6 py-3 font-medium text-right">Harga</th>
                                <th class="px-6 py-3 font-medium text-right">Subtotal</th>
                                <th class="px-6 py-3"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border">
                            @forelse($workOrder->spareparts as $item)
                            <tr class="hover:bg-muted/40">
                                <td class="px-6 py-3 font-medium">{{ $item->sparepart->name }}</td>
                                <td class="px-6 py-3 text-center tabular-nums">{{ $item->qty }}</td>
                                <td class="px-6 py-3 text-right tabular-nums">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                <td class="px-6 py-3 text-right font-medium tabular-nums">Rp {{ number_format($item->price * $item->qty, 0, ',', '.') }}</td>
                                <td class="px-6 py-3 text-right">
                                    <form method="POST" action="{{ route('work-orders.spareparts.remove', [$workOrder, $item]) }}">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-destructive hover:underline text-xs font-medium">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="px-6 py-6 text-muted-foreground text-center text-sm">Belum ada sparepart.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <form method="POST" action="{{ route('work-orders.spareparts.add', $workOrder) }}" class="p-4 border-t border-border bg-muted/30 flex flex-col sm:flex-row gap-2">
                    @csrf
                    <select name="sparepart_id" required aria-label="Pilih sparepart"
                        class="flex-1 h-9 px-3 bg-background border border-input rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-ring">
                        <option value="">-- Pilih Sparepart --</option>
                        @foreach($spareparts as $sp)
                            <option value="{{ $sp->id }}">
                                {{ $sp->name }} (Rp {{ number_format($sp->sell_price, 0, ',', '.') }})
                                @if($sp->isOil()) | Stok: {{ $sp->stock }} @endif
                            </option>
                        @endforeach
                    </select>
                    <input type="number" name="qty" value="1" min="1" required aria-label="Qty"
                        class="sm:w-20 h-9 px-3 bg-background border border-input rounded-md text-sm tabular-nums focus:outline-none focus:ring-2 focus:ring-ring">
                    <button type="submit" class="h-9 px-4 bg-primary text-primary-foreground hover:bg-primary/90 font-medium rounded-md text-sm transition-colors shrink-0">
                        + Tambah Part
                    </button>
                </form>
            </div>
        </div>

        <!-- Right: Machining Fee & Summary -->
        <div class="space-y-6">
            <div class="rounded-lg border border-border bg-card shadow-sm p-6">
                <h3 class="text-base font-semibold tracking-tight mb-3">Biaya Bubutan</h3>
                <form method="POST" action="{{ route('work-orders.machining', $workOrder) }}" class="space-y-3">
                    @csrf @method('PATCH')
                    <div class="space-y-1.5">
                        <label for="machining_fee" class="text-xs font-medium text-muted-foreground">Nominal (Rp)</label>
                        <input id="machining_fee" type="number" name="machining_fee" value="{{ $workOrder->machining_fee }}" min="0" required
                            class="w-full h-9 px-3 bg-background border border-input rounded-md text-sm tabular-nums focus:outline-none focus:ring-2 focus:ring-ring">
                    </div>
                    <button type="submit" class="w-full h-9 border border-input bg-secondary text-secondary-foreground hover:bg-accent text-sm font-medium rounded-md transition-colors">
                        Simpan Biaya Bubutan
                    </button>
                </form>
            </div>

            <div class="rounded-lg border border-border bg-card shadow-sm p-6">
                <p class="text-xs font-medium uppercase tracking-wider text-muted-foreground">Total Pembayaran</p>
                <p class="text-3xl font-bold text-primary tabular-nums mt-1">Rp {{ number_format($workOrder->total_amount, 0, ',', '.') }}</p>
                <div class="mt-4 pt-4 border-t border-border text-sm space-y-2 tabular-nums">
                    <div class="flex items-center justify-between">
                        <span class="text-muted-foreground">Status</span>
                        <span class="inline-flex items-center px-2.5 py-0.5 text-xs rounded-full font-medium {{ $workOrder->status === 'Dibayar' ? 'bg-primary/10 text-primary' : 'bg-secondary text-secondary-foreground border border-border' }}">
                            {{ $workOrder->status }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-muted-foreground">Tanggal Booking</span>
                        <span class="font-medium">{{ $workOrder->booking_date->format('d/m/Y') }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-muted-foreground">Penanggung Jawab</span>
                        <span class="font-medium">{{ $workOrder->staff?->name ?? 'Belum ditugaskan' }}</span>
                    </div>
                    @if($workOrder->paid_at)
                        <div class="flex items-center justify-between">
                            <span class="text-muted-foreground">Dibayar pada</span>
                            <span class="font-medium">{{ $workOrder->paid_at->format('d/m/Y H:i') }}</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
