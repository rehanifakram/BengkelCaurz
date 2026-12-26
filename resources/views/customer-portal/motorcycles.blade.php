@extends('layouts.app')

@section('title', 'Motor Saya | BengkelCaurz')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold tracking-tight">Motor Saya</h1>
            <p class="text-sm text-muted-foreground">Daftarkan motor Anda untuk memudahkan booking servis dan pencatatan riwayat</p>
        </div>
        @if($motorcycles->isNotEmpty())
            <a href="{{ route('customer.bookings.create') }}"
                class="inline-flex items-center justify-center gap-2 min-h-11 px-4 rounded-md bg-primary text-primary-foreground hover:bg-primary/90 active:bg-primary/80 text-sm font-medium transition-colors shrink-0">
                <i data-lucide="calendar-plus" class="w-4 h-4" aria-hidden="true"></i>
                <span>Booking Servis</span>
            </a>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <section aria-labelledby="add-moto-heading" class="lg:col-span-5 rounded-lg border border-border bg-card shadow-sm p-6 h-fit">
            <h2 id="add-moto-heading" class="text-base font-semibold tracking-tight mb-4">Daftarkan Motor Baru</h2>
            <form method="POST" action="{{ route('customer.motorcycles.store') }}" class="space-y-4">
                @csrf
                <div class="space-y-1.5">
                    <label for="plate_number" class="block text-sm font-medium">Nomor Polisi</label>
                    <input id="plate_number" type="text" name="plate_number" value="{{ old('plate_number') }}" required placeholder="Contoh: B 4567 KLM"
                        class="w-full h-11 px-3 bg-background border border-input rounded-md text-sm uppercase tabular-nums focus:outline-none focus:ring-2 focus:ring-ring">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div class="space-y-1.5">
                        <label for="brand" class="block text-sm font-medium">Merek</label>
                        <input id="brand" type="text" name="brand" value="{{ old('brand') }}" required placeholder="Honda / Yamaha"
                            class="w-full h-11 px-3 bg-background border border-input rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-ring">
                    </div>

                    <div class="space-y-1.5">
                        <label for="year" class="block text-sm font-medium">Tahun (Opsional)</label>
                        <input id="year" type="number" name="year" value="{{ old('year') }}" min="1980" max="2030" placeholder="2023"
                            class="w-full h-11 px-3 bg-background border border-input rounded-md text-sm tabular-nums focus:outline-none focus:ring-2 focus:ring-ring">
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label for="model" class="block text-sm font-medium">Tipe / Model Motor</label>
                    <input id="model" type="text" name="model" value="{{ old('model') }}" required placeholder="Contoh: Vario 160 / NMAX 155"
                        class="w-full h-11 px-3 bg-background border border-input rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-ring">
                </div>

                <button type="submit" data-loading-text="Menyimpan motor..."
                    class="w-full h-11 inline-flex items-center justify-center rounded-md bg-primary text-primary-foreground hover:bg-primary/90 active:bg-primary/80 text-sm font-medium transition-colors">
                    Simpan Kendaraan
                </button>
            </form>
        </section>

        <section aria-labelledby="list-moto-heading" class="lg:col-span-7 rounded-lg border border-border bg-card shadow-sm overflow-hidden h-fit">
            <div class="px-6 py-4 border-b border-border flex items-center justify-between">
                <h2 id="list-moto-heading" class="text-base font-semibold tracking-tight">Daftar Kendaraan Anda</h2>
                <span class="text-xs text-muted-foreground tabular-nums">{{ $motorcycles->count() }} unit</span>
            </div>

            <div class="divide-y divide-border">
                @forelse($motorcycles as $moto)
                    <div class="p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div class="space-y-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="px-2.5 py-1 rounded bg-foreground text-background font-semibold tracking-wider text-xs tabular-nums">
                                    {{ $moto->plate_number }}
                                </span>
                                <span class="text-sm font-semibold">{{ $moto->brand }} {{ $moto->model }}</span>
                            </div>
                            <p class="text-xs text-muted-foreground tabular-nums">
                                Tahun: {{ $moto->year ?? 'Tidak dicantumkan' }} &bull; {{ $moto->work_orders_count }} riwayat servis
                            </p>
                        </div>

                        <div class="flex items-center gap-2 shrink-0">
                            <a href="{{ route('customer.bookings.create', ['motorcycle_id' => $moto->id]) }}"
                                class="inline-flex items-center justify-center min-h-11 px-3.5 rounded-md border border-input bg-background hover:bg-accent active:bg-border text-xs font-medium transition-colors">
                                Booking Servis
                            </a>

                            @if($moto->work_orders_count === 0)
                                <form method="POST" action="{{ route('customer.motorcycles.destroy', $moto) }}" onsubmit="return confirm('Hapus motor ini dari akun Anda?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center justify-center min-h-11 px-3 rounded-md text-xs font-medium text-destructive hover:bg-destructive/10 active:bg-destructive/20 transition-colors">
                                        Hapus
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center space-y-2">
                        <p class="text-sm font-medium">Belum ada motor yang terdaftar</p>
                        <p class="text-xs text-muted-foreground">Isi formulir di sebelah kiri untuk menambahkan motor pertama Anda sebelum membuat booking servis.</p>
                    </div>
                @endforelse
            </div>
        </section>
    </div>
</div>
@endsection
