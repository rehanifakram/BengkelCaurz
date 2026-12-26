@extends('layouts.app')

@section('title', 'Ringkasan Servis | BengkelCaurz')

@section('content')
<div class="space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold tracking-tight">Halo, {{ $customer->name }}</h1>
            <p class="text-sm text-muted-foreground">Pantau progres pengerjaan motor dan jadwal booking servis Anda</p>
        </div>
        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <a href="{{ route('customer.motorcycles.index') }}"
                class="inline-flex items-center justify-center gap-2 min-h-11 px-3.5 rounded-md border border-input bg-card hover:bg-accent active:bg-border text-sm font-medium transition-colors">
                <i data-lucide="bike" class="w-4 h-4" aria-hidden="true"></i>
                <span>Kelola Motor ({{ $motorcycles->count() }})</span>
            </a>
            <a href="{{ route('customer.bookings.create') }}"
                class="inline-flex items-center justify-center gap-2 min-h-11 px-4 rounded-md bg-primary text-primary-foreground hover:bg-primary/90 active:bg-primary/80 text-sm font-medium transition-colors shadow-sm">
                <i data-lucide="calendar-plus" class="w-4 h-4" aria-hidden="true"></i>
                <span>Booking Servis Baru</span>
            </a>
        </div>
    </div>

    <section aria-labelledby="active-service-heading" class="space-y-4">
        <div class="flex items-center justify-between gap-4">
            <h2 id="active-service-heading" class="text-base font-semibold tracking-tight">Pengerjaan &amp; Booking Aktif</h2>
            <a href="{{ route('customer.bookings.index') }}" class="min-h-9 inline-flex items-center text-sm font-medium text-primary hover:underline">
                Semua riwayat
            </a>
        </div>

        @forelse($activeOrders as $order)
            @php
                $currentStepIndex = array_search($order->status, $statuses, true);
                $currentStepIndex = $currentStepIndex === false ? 0 : $currentStepIndex;
            @endphp
            <article class="rounded-lg border border-border bg-card text-card-foreground shadow-sm p-5 md:p-6 space-y-5">
                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                    <div class="space-y-1.5">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="px-2.5 py-1 rounded bg-foreground text-background font-semibold tracking-wider text-xs tabular-nums">
                                {{ $order->motorcycle->plate_number }}
                            </span>
                            <span class="text-sm font-semibold">
                                {{ $order->motorcycle->brand }} {{ $order->motorcycle->model }}
                            </span>
                            <span class="text-xs text-muted-foreground tabular-nums">Nota #{{ $order->id }}</span>
                        </div>
                        <p class="text-sm text-muted-foreground">
                            Jadwal: <span class="font-medium text-foreground tabular-nums">{{ $order->booking_date->format('d/m/Y') }}</span>
                            @if($order->notes)
                                &bull; Keluhan: {{ $order->notes }}
                            @endif
                        </p>
                    </div>

                    <div class="flex sm:flex-col sm:items-end items-center justify-between gap-2 shrink-0">
                        <div class="text-right">
                            <p class="text-xs text-muted-foreground">Estimasi / Tagihan Saat Ini</p>
                            <p class="text-lg font-bold tabular-nums whitespace-nowrap">
                                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                            </p>
                        </div>
                        <a href="{{ route('customer.bookings.show', $order) }}"
                            class="inline-flex items-center justify-center min-h-11 px-3.5 rounded-md border border-input bg-background hover:bg-accent active:bg-border text-xs font-medium transition-colors">
                            Lihat Rincian Nota
                        </a>
                    </div>
                </div>

                <ol class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-2" aria-label="Tahapan servis motor">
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
            </article>
        @empty
            <div class="rounded-lg border border-border bg-card p-6 md:p-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="space-y-1">
                    <h3 class="text-sm font-semibold">Tidak ada motor yang sedang diservis</h3>
                    @if($motorcycles->isEmpty())
                        <p class="text-sm text-muted-foreground">Daftarkan motor Anda terlebih dahulu sebelum membuat jadwal booking servis.</p>
                    @else
                        <p class="text-sm text-muted-foreground">Semua pengerjaan sebelumnya sudah selesai. Buat booking baru jika motor perlu diservis.</p>
                    @endif
                </div>
                @if($motorcycles->isEmpty())
                    <a href="{{ route('customer.motorcycles.index') }}"
                        class="inline-flex items-center justify-center min-h-11 px-4 rounded-md bg-primary text-primary-foreground hover:bg-primary/90 active:bg-primary/80 text-sm font-medium transition-colors shrink-0">
                        Tambah Motor Pertama
                    </a>
                @else
                    <a href="{{ route('customer.bookings.create') }}"
                        class="inline-flex items-center justify-center min-h-11 px-4 rounded-md bg-primary text-primary-foreground hover:bg-primary/90 active:bg-primary/80 text-sm font-medium transition-colors shrink-0">
                        Jadwalkan Servis
                    </a>
                @endif
            </div>
        @endforelse
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <section aria-labelledby="garage-heading" class="lg:col-span-5 rounded-lg border border-border bg-card shadow-sm overflow-hidden h-fit">
            <div class="px-5 py-4 border-b border-border flex items-center justify-between gap-2">
                <h2 id="garage-heading" class="text-base font-semibold tracking-tight">Motor Terdaftar</h2>
                <a href="{{ route('customer.motorcycles.index') }}" class="min-h-9 inline-flex items-center text-xs font-medium text-primary hover:underline">
                    Tambah / Kelola
                </a>
            </div>
            <div class="divide-y divide-border">
                @forelse($motorcycles as $moto)
                    <div class="p-4 flex items-center justify-between gap-3">
                        <div class="min-w-0 space-y-1">
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded bg-foreground text-background font-semibold tracking-wider text-xs tabular-nums">
                                    {{ $moto->plate_number }}
                                </span>
                                @if($moto->year)
                                    <span class="text-xs text-muted-foreground tabular-nums">{{ $moto->year }}</span>
                                @endif
                            </div>
                            <p class="text-sm font-medium truncate">{{ $moto->brand }} {{ $moto->model }}</p>
                        </div>
                        <a href="{{ route('customer.bookings.create', ['motorcycle_id' => $moto->id]) }}"
                            class="inline-flex items-center justify-center min-h-11 px-3 rounded-md border border-input bg-background hover:bg-accent active:bg-border text-xs font-medium transition-colors shrink-0">
                            Booking
                        </a>
                    </div>
                @empty
                    <div class="p-6 text-sm text-muted-foreground space-y-3">
                        <p>Belum ada kendaraan di akun Anda.</p>
                        <a href="{{ route('customer.motorcycles.index') }}" class="inline-flex items-center min-h-9 text-xs font-medium text-primary hover:underline">
                            Daftarkan nomor polisi motor
                        </a>
                    </div>
                @endforelse
            </div>
        </section>

        <section aria-labelledby="paid-history-heading" class="lg:col-span-7 rounded-lg border border-border bg-card shadow-sm overflow-hidden h-fit">
            <div class="px-5 py-4 border-b border-border flex items-center justify-between gap-2">
                <h2 id="paid-history-heading" class="text-base font-semibold tracking-tight">Nota Selesai Terakhir</h2>
                <a href="{{ route('customer.bookings.index', ['status' => 'Dibayar']) }}" class="min-h-9 inline-flex items-center text-xs font-medium text-primary hover:underline">
                    Lihat arsip
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-muted/60 text-muted-foreground text-xs uppercase border-b border-border">
                        <tr>
                            <th class="px-3 py-3 font-medium">Nota</th>
                            <th class="px-3 py-3 font-medium">Kendaraan</th>
                            <th class="px-3 py-3 font-medium">Selesai</th>
                            <th class="px-3 py-3 font-medium text-right">Total</th>
                            <th class="px-3 py-3 font-medium text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @forelse($paidOrders as $paid)
                            <tr class="hover:bg-muted/40 transition-colors">
                                <td class="px-3 py-3 text-muted-foreground tabular-nums">#{{ $paid->id }}</td>
                                <td class="px-3 py-3">
                                    <span class="font-semibold tabular-nums whitespace-nowrap">{{ $paid->motorcycle->plate_number }}</span>
                                    <span class="text-xs text-muted-foreground block sm:inline">({{ $paid->motorcycle->model }})</span>
                                </td>
                                <td class="px-3 py-3 text-muted-foreground tabular-nums whitespace-nowrap">
                                    {{ ($paid->paid_at ?? $paid->booking_date)->format('d/m/Y') }}
                                </td>
                                <td class="px-3 py-3 text-right font-semibold tabular-nums whitespace-nowrap">
                                    Rp {{ number_format($paid->total_amount, 0, ',', '.') }}
                                </td>
                                <td class="px-3 py-3 text-right">
                                    <a href="{{ route('customer.bookings.show', $paid) }}"
                                        class="inline-flex items-center min-h-9 px-2.5 rounded-md border border-input bg-background hover:bg-accent active:bg-border text-xs font-medium transition-colors">
                                        Nota
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-8 text-center text-sm text-muted-foreground">
                                    Belum ada nota servis yang selesai dibayar. Riwayat pembayaran akan tersimpan otomatis di sini setelah servis rampung.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>
@endsection
