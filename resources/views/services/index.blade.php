@extends('layouts.app')

@section('title', 'Layanan & Harga | BengkelCaurz')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-xl font-bold tracking-tight">Layanan &amp; Harga</h1>
        <p class="text-sm text-muted-foreground">Kelola daftar jasa bengkel dan tarif dasar</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="rounded-lg border border-border bg-card shadow-sm p-6 h-fit">
            <h3 class="text-base font-semibold tracking-tight mb-4">Tambah Layanan</h3>
            <form method="POST" action="{{ route('services.store') }}" class="space-y-3.5">
                @csrf
                <div class="space-y-1">
                    <label for="svc-name" class="text-xs font-medium text-muted-foreground">Nama Layanan</label>
                    <input id="svc-name" type="text" name="name" required placeholder="Contoh: Servis Ringan"
                        class="w-full h-9 px-3 bg-background border border-input rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-ring">
                </div>
                <div class="space-y-1">
                    <label for="svc-price" class="text-xs font-medium text-muted-foreground">Tarif Dasar (Rp)</label>
                    <input id="svc-price" type="number" name="base_price" min="0" required placeholder="0"
                        class="w-full h-9 px-3 bg-background border border-input rounded-md text-sm tabular-nums focus:outline-none focus:ring-2 focus:ring-ring">
                </div>
                <button type="submit" class="w-full h-9 bg-primary text-primary-foreground hover:bg-primary/90 font-medium rounded-md text-sm transition-colors">
                    Simpan Layanan
                </button>
            </form>
        </div>

        <div class="lg:col-span-2 rounded-lg border border-border bg-card shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-border flex items-center justify-between">
                <h3 class="text-base font-semibold tracking-tight">Daftar Tarif Jasa</h3>
                <span class="text-xs text-muted-foreground tabular-nums">{{ $services->count() }} item</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-muted/60 text-muted-foreground uppercase text-xs border-b border-border">
                        <tr>
                            <th class="px-6 py-3 font-medium">Nama Layanan</th>
                            <th class="px-6 py-3 font-medium text-right">Tarif Dasar</th>
                            <th class="px-6 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @foreach($services as $svc)
                        <tr class="hover:bg-muted/40 transition-colors">
                            <td class="px-6 py-3.5 font-medium">{{ $svc->name }}</td>
                            <td class="px-6 py-3.5 text-right font-medium tabular-nums">Rp {{ number_format($svc->base_price, 0, ',', '.') }}</td>
                            <td class="px-6 py-3.5 text-right">
                                <form method="POST" action="{{ route('services.destroy', $svc) }}" onsubmit="return confirm('Hapus layanan?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-xs font-medium text-destructive hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
