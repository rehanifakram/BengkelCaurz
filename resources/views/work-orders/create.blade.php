@extends('layouts.app')

@section('title', 'Buat Booking | BengkelCaurz')

@section('content')
<div class="max-w-xl space-y-6">
    <div>
        <a href="{{ route('work-orders.index') }}" class="inline-flex items-center gap-1.5 text-sm text-muted-foreground hover:text-foreground mb-2">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Kembali</span>
        </a>
        <h1 class="text-xl font-bold tracking-tight">Buat Booking Pengerjaan</h1>
        <p class="text-sm text-muted-foreground">Tambahkan antrean servis atau pengerjaan baru</p>
    </div>

    <form method="POST" action="{{ route('work-orders.store') }}" class="rounded-lg border border-border bg-card shadow-sm p-6 space-y-4">
        @csrf
        <div class="space-y-1.5">
            <label for="motorcycle_id" class="block text-sm font-medium">Motor Pelanggan</label>
            <select id="motorcycle_id" name="motorcycle_id" required
                class="w-full h-10 px-3 bg-background border border-input rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-ring">
                <option value="">-- Pilih Motor --</option>
                @foreach($motorcycles as $moto)
                    <option value="{{ $moto->id }}" @selected(old('motorcycle_id') == $moto->id)>
                        {{ $moto->plate_number }} ({{ $moto->brand }} {{ $moto->model }}, {{ $moto->customer->name }})
                    </option>
                @endforeach
            </select>
            <p class="text-xs text-muted-foreground">
                Belum ada? Tambahkan di menu <a href="{{ route('customers.index') }}" class="text-primary hover:underline font-medium">Pelanggan &amp; Motor</a>.
            </p>
        </div>

        <div class="space-y-1.5">
            <label for="booking_date" class="block text-sm font-medium">Tanggal Booking</label>
            <input type="date" id="booking_date" name="booking_date" value="{{ old('booking_date', now()->toDateString()) }}" required
                class="w-full h-10 px-3 bg-background border border-input rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-ring tabular-nums">
        </div>

        <div class="space-y-1.5">
            <label for="notes" class="block text-sm font-medium">Catatan Keluhan / Permintaan</label>
            <textarea id="notes" name="notes" rows="3" placeholder="Contoh: Ganti oli, servis CVT, bubut..."
                class="w-full px-3 py-2 bg-background border border-input rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-ring">{{ old('notes') }}</textarea>
        </div>

        <div class="flex items-center gap-2 pt-2">
            <button type="submit" class="inline-flex items-center justify-center h-10 px-5 rounded-md bg-primary text-primary-foreground hover:bg-primary/90 text-sm font-medium transition-colors">
                Simpan Booking
            </button>
            <a href="{{ route('work-orders.index') }}" class="inline-flex items-center justify-center h-10 px-4 rounded-md border border-input bg-background hover:bg-accent text-sm font-medium transition-colors">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
