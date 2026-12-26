@extends('layouts.app')

@section('title', 'Buat Booking Servis | BengkelCaurz')

@section('content')
<div class="space-y-6">
    <div>
        <a href="{{ route('customer.bookings.index') }}" class="inline-flex items-center gap-1.5 min-h-9 text-sm text-muted-foreground hover:text-foreground mb-1">
            <i data-lucide="arrow-left" class="w-4 h-4" aria-hidden="true"></i>
            <span>Kembali ke daftar booking</span>
        </a>
        <h1 class="text-xl font-bold tracking-tight">Buat Booking Servis</h1>
        <p class="text-sm text-muted-foreground">Pilih motor, tanggal kedatangan, dan sampaikan keluhan kendaraan Anda</p>
    </div>

    @if($motorcycles->isEmpty())
        <div class="rounded-lg border border-border bg-card shadow-sm p-6 max-w-xl space-y-4">
            <div class="space-y-1">
                <h2 class="text-base font-semibold">Tambahkan Motor Terlebih Dahulu</h2>
                <p class="text-sm text-muted-foreground">Anda belum memiliki kendaraan terdaftar. Daftarkan motor Anda di bawah ini untuk langsung lanjut memilih jadwal servis.</p>
            </div>

            <form method="POST" action="{{ route('customer.motorcycles.store') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="redirect_booking" value="1">
                <div class="space-y-1.5">
                    <label for="first_plate" class="block text-sm font-medium">Nomor Polisi</label>
                    <input id="first_plate" type="text" name="plate_number" value="{{ old('plate_number') }}" required placeholder="Contoh: B 4567 KLM"
                        class="w-full h-11 px-3 bg-background border border-input rounded-md text-sm uppercase tabular-nums focus:outline-none focus:ring-2 focus:ring-ring">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div class="space-y-1.5">
                        <label for="first_brand" class="block text-sm font-medium">Merek</label>
                        <input id="first_brand" type="text" name="brand" value="{{ old('brand') }}" required placeholder="Honda / Yamaha"
                            class="w-full h-11 px-3 bg-background border border-input rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-ring">
                    </div>
                    <div class="space-y-1.5">
                        <label for="first_year" class="block text-sm font-medium">Tahun (Opsional)</label>
                        <input id="first_year" type="number" name="year" value="{{ old('year') }}" min="1980" max="2030" placeholder="2023"
                            class="w-full h-11 px-3 bg-background border border-input rounded-md text-sm tabular-nums focus:outline-none focus:ring-2 focus:ring-ring">
                    </div>
                </div>
                <div class="space-y-1.5">
                    <label for="first_model" class="block text-sm font-medium">Tipe / Model Motor</label>
                    <input id="first_model" type="text" name="model" value="{{ old('model') }}" required placeholder="Contoh: Vario 160"
                        class="w-full h-11 px-3 bg-background border border-input rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-ring">
                </div>
                <button type="submit" data-loading-text="Menyimpan motor..."
                    class="inline-flex items-center justify-center h-11 px-5 rounded-md bg-primary text-primary-foreground hover:bg-primary/90 active:bg-primary/80 text-sm font-medium transition-colors">
                    Simpan &amp; Lanjut Booking
                </button>
            </form>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <form method="POST" action="{{ route('customer.bookings.store') }}" class="lg:col-span-7 rounded-lg border border-border bg-card shadow-sm p-6 space-y-4 h-fit">
                @csrf
                <h2 class="text-base font-semibold tracking-tight">Formulir Jadwal Servis</h2>

                <div class="space-y-1.5">
                    <label for="motorcycle_id" class="block text-sm font-medium">Pilih Kendaraan</label>
                    <select id="motorcycle_id" name="motorcycle_id" required
                        class="w-full h-11 px-3 bg-background border border-input rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-ring">
                        <option value="">-- Pilih Motor Anda --</option>
                        @foreach($motorcycles as $moto)
                            <option value="{{ $moto->id }}" @selected((int) old('motorcycle_id', $selectedMotorcycleId) === $moto->id)>
                                {{ $moto->plate_number }} ({{ $moto->brand }} {{ $moto->model }})
                            </option>
                        @endforeach
                    </select>
                    <p class="text-xs text-muted-foreground">
                        Ingin servis motor lain? <a href="{{ route('customer.motorcycles.index') }}" class="text-primary font-medium hover:underline">Tambah di Motor Saya</a>.
                    </p>
                </div>

                <div class="space-y-1.5">
                    <label for="booking_date" class="block text-sm font-medium">Tanggal Rencana Kedatangan</label>
                    <input type="date" id="booking_date" name="booking_date" min="{{ now()->toDateString() }}" value="{{ old('booking_date', now()->toDateString()) }}" required
                        class="w-full h-11 px-3 bg-background border border-input rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-ring tabular-nums">
                </div>

                <div class="space-y-1.5">
                    <label for="notes" class="block text-sm font-medium">Keluhan / Permintaan Servis</label>
                    <textarea id="notes" name="notes" rows="4" required placeholder="Contoh: Servis rutin + ganti oli, tarikan awal bergetar di bagian CVT..."
                        class="w-full px-3 py-2.5 bg-background border border-input rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-ring">{{ old('notes') }}</textarea>
                </div>

                <div class="flex flex-wrap items-center gap-2 pt-2">
                    <button type="submit" data-loading-text="Mengirim booking..."
                        class="inline-flex items-center justify-center h-11 px-5 rounded-md bg-primary text-primary-foreground hover:bg-primary/90 active:bg-primary/80 text-sm font-medium transition-colors">
                        Kirim Booking Servis
                    </button>
                    <a href="{{ route('customer.bookings.index') }}"
                        class="inline-flex items-center justify-center h-11 px-4 rounded-md border border-input bg-background hover:bg-accent active:bg-border text-sm font-medium transition-colors">
                        Batal
                    </a>
                </div>
            </form>

            <aside aria-labelledby="tariff-ref-heading" class="lg:col-span-5 rounded-lg border border-border bg-card shadow-sm overflow-hidden h-fit">
                <div class="px-5 py-4 border-b border-border">
                    <h2 id="tariff-ref-heading" class="text-base font-semibold tracking-tight">Referensi Tarif Dasar Jasa</h2>
                    <p class="text-xs text-muted-foreground mt-0.5">Biaya akhir ditentukan mekanik sesuai pengecekan dan pemakaian part</p>
                </div>
                <div class="divide-y divide-border text-sm">
                    @forelse($services as $svc)
                        <div class="px-5 py-3 flex items-center justify-between gap-3">
                            <span class="font-medium">{{ $svc->name }}</span>
                            <span class="text-muted-foreground tabular-nums whitespace-nowrap">Rp {{ number_format($svc->base_price, 0, ',', '.') }}</span>
                        </div>
                    @empty
                        <div class="px-5 py-6 text-xs text-muted-foreground">Daftar tarif dasar jasa belum dipublikasikan oleh bengkel.</div>
                    @endforelse
                </div>
            </aside>
        </div>
    @endif
</div>
@endsection
