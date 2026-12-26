@extends('layouts.app')

@section('title', "Nota Servis #{$workOrder->id} | BengkelCaurz")

@section('content')
@php
    $currentStepIndex = array_search($workOrder->status, $statuses, true);
    $currentStepIndex = $currentStepIndex === false ? 0 : $currentStepIndex;
    $canCancel = $workOrder->status === 'Booking'
        && $workOrder->services->isEmpty()
        && $workOrder->spareparts->isEmpty();
@endphp
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
        <div>
            <a href="{{ route('customer.bookings.index') }}" class="inline-flex items-center gap-1.5 min-h-9 text-sm text-muted-foreground hover:text-foreground mb-1">
                <i data-lucide="arrow-left" class="w-4 h-4" aria-hidden="true"></i>
                <span>Kembali ke daftar booking</span>
            </a>
            <div class="flex flex-wrap items-center gap-2.5">
                <h1 class="text-xl font-bold tracking-tight">Nota Servis #{{ $workOrder->id }}</h1>
                <span class="px-2.5 py-1 rounded bg-foreground text-background font-semibold tracking-wider text-xs tabular-nums">
                    {{ $workOrder->motorcycle->plate_number }}
                </span>
            </div>
            <p class="text-sm text-muted-foreground mt-1">
                {{ $workOrder->motorcycle->brand }} {{ $workOrder->motorcycle->model }}
                @if($workOrder->motorcycle->year)
                    ({{ $workOrder->motorcycle->year }})
                @endif
                &bull; Jadwal {{ $workOrder->booking_date->format('d/m/Y') }}
            </p>
        </div>

        @if($canCancel)
            <form method="POST" action="{{ route('customer.bookings.cancel', $workOrder) }}" onsubmit="return confirm('Batalkan jadwal booking servis ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" data-loading-text="Membatalkan..."
                    class="inline-flex items-center justify-center min-h-11 px-4 rounded-md border border-destructive/40 bg-destructive/5 text-destructive hover:bg-destructive/10 active:bg-destructive/20 text-sm font-medium transition-colors">
                    Batalkan Booking
                </button>
            </form>
        @endif
    </div>

    <section aria-labelledby="progress-heading" class="rounded-lg border border-border bg-card shadow-sm p-5 space-y-3">
        <h2 id="progress-heading" class="text-sm font-semibold">Tahap Pengerjaan Bengkel</h2>
        <ol class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-2">
            @foreach($statuses as $idx => $stepName)
                @php
                    $isCompleted = $idx < $currentStepIndex;
                    $isCurrent = $idx === $currentStepIndex;
                @endphp
                <li class="rounded-md border px-3 py-2 text-xs {{ $isCurrent ? 'border-primary bg-primary/10 text-primary font-semibold' : ($isCompleted ? 'border-border bg-muted text-foreground font-medium' : 'border-border bg-background text-muted-foreground') }}">
                    <div class="flex items-center justify-between gap-1">
                        <span class="tabular-nums">{{ $idx + 1 }}. {{ $stepName }}</span>
                        @if($isCompleted)
                            <i data-lucide="check" class="w-3.5 h-3.5 text-primary shrink-0" aria-hidden="true"></i>
                        @elseif($isCurrent)
                            <span class="text-[10px] uppercase tracking-wide">Aktif</span>
                        @endif
                    </div>
                </li>
            @endforeach
        </ol>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            @if($workOrder->notes)
                <section aria-labelledby="notes-heading" class="rounded-lg border border-border bg-card shadow-sm p-5 space-y-1.5">
                    <h2 id="notes-heading" class="text-sm font-semibold">Keluhan / Permintaan Pelanggan</h2>
                    <p class="text-sm text-muted-foreground">{{ $workOrder->notes }}</p>
                </section>
            @endif

            <section aria-labelledby="services-heading" class="rounded-lg border border-border bg-card shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-border flex items-center justify-between">
                    <h2 id="services-heading" class="text-base font-semibold tracking-tight">Rincian Jasa Layanan</h2>
                    <span class="text-xs text-muted-foreground tabular-nums">{{ $workOrder->services->count() }} item</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-muted/60 text-muted-foreground text-xs uppercase border-b border-border">
                            <tr>
                                <th class="px-6 py-3 font-medium">Layanan</th>
                                <th class="px-6 py-3 font-medium text-right">Biaya</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border">
                            @forelse($workOrder->services as $item)
                                <tr>
                                    <td class="px-6 py-3.5 font-medium">{{ $item->service->name }}</td>
                                    <td class="px-6 py-3.5 text-right tabular-nums whitespace-nowrap">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="px-6 py-6 text-muted-foreground text-center text-sm">
                                        Rincian jasa belum diinput mekanik. Item jasa akan muncul setelah motor diperiksa di bengkel.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section aria-labelledby="parts-heading" class="rounded-lg border border-border bg-card shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-border flex items-center justify-between">
                    <h2 id="parts-heading" class="text-base font-semibold tracking-tight">Sparepart &amp; Oli</h2>
                    <span class="text-xs text-muted-foreground tabular-nums">{{ $workOrder->spareparts->count() }} item</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-muted/60 text-muted-foreground text-xs uppercase border-b border-border">
                            <tr>
                                <th class="px-6 py-3 font-medium">Item</th>
                                <th class="px-6 py-3 font-medium text-center">Qty</th>
                                <th class="px-6 py-3 font-medium text-right">Harga Satuan</th>
                                <th class="px-6 py-3 font-medium text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border">
                            @forelse($workOrder->spareparts as $item)
                                <tr>
                                    <td class="px-6 py-3.5 font-medium">{{ $item->sparepart->name }}</td>
                                    <td class="px-6 py-3.5 text-center tabular-nums">{{ $item->qty }}</td>
                                    <td class="px-6 py-3.5 text-right tabular-nums whitespace-nowrap">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                    <td class="px-6 py-3.5 text-right font-medium tabular-nums whitespace-nowrap">Rp {{ number_format($item->price * $item->qty, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-6 text-muted-foreground text-center text-sm">
                                        Belum ada penggantian sparepart atau oli yang tercatat pada nota ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <aside aria-labelledby="payment-summary-heading" class="space-y-6">
            <div class="rounded-lg border border-border bg-card shadow-sm p-6">
                <h2 id="payment-summary-heading" class="text-xs font-semibold uppercase tracking-wider text-muted-foreground">Ringkasan Tagihan</h2>
                <p class="text-3xl font-bold text-primary tabular-nums whitespace-nowrap mt-1">
                    Rp {{ number_format($workOrder->total_amount, 0, ',', '.') }}
                </p>

                <dl class="mt-4 pt-4 border-t border-border text-sm space-y-2.5 tabular-nums">
                    <div class="flex items-center justify-between gap-2">
                        <dt class="text-muted-foreground">Status Pengerjaan</dt>
                        <dd>
                            <span class="inline-flex items-center px-2.5 py-0.5 text-xs rounded-md font-medium {{ $workOrder->status === 'Dibayar' ? 'bg-primary/10 text-primary' : 'bg-secondary text-secondary-foreground border border-border' }}">
                                {{ $workOrder->status }}
                            </span>
                        </dd>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <dt class="text-muted-foreground">Biaya Bubutan</dt>
                        <dd class="font-medium whitespace-nowrap">Rp {{ number_format($workOrder->machining_fee, 0, ',', '.') }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <dt class="text-muted-foreground">Penanggung Jawab</dt>
                        <dd class="font-medium">{{ $workOrder->staff?->name ?? 'Menunggu staf' }}</dd>
                    </div>
                    @if($workOrder->paid_at)
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-muted-foreground">Waktu Pelunasan</dt>
                            <dd class="font-medium whitespace-nowrap">{{ $workOrder->paid_at->format('d/m/Y H:i') }}</dd>
                        </div>
                    @endif
                </dl>
            </div>
        </aside>
    </div>
</div>
@endsection
