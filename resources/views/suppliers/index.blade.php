@extends('layouts.app')

@section('title', 'Supplier / Rekanan | BengkelCaurz')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-xl font-bold tracking-tight">Supplier &amp; Bengkel Rekanan</h1>
        <p class="text-sm text-muted-foreground">Kelola daftar toko rekanan dan toko online</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="rounded-lg border border-border bg-card shadow-sm p-6 h-fit">
            <h3 class="text-base font-semibold tracking-tight mb-4">Tambah Supplier</h3>
            <form method="POST" action="{{ route('suppliers.store') }}" class="space-y-3.5">
                @csrf
                <div class="space-y-1">
                    <label for="sup-name" class="text-xs font-medium text-muted-foreground">Nama Supplier</label>
                    <input id="sup-name" type="text" name="name" required placeholder="Nama toko"
                        class="w-full h-9 px-3 bg-background border border-input rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-ring">
                </div>
                <div class="space-y-1">
                    <label for="sup-type" class="text-xs font-medium text-muted-foreground">Tipe</label>
                    <select id="sup-type" name="type"
                        class="w-full h-9 px-3 bg-background border border-input rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-ring">
                        <option value="rekanan">Rekanan</option>
                        <option value="online">Online</option>
                    </select>
                </div>
                <div class="space-y-1">
                    <label for="sup-contact" class="text-xs font-medium text-muted-foreground">Kontak / Link</label>
                    <input id="sup-contact" type="text" name="contact" placeholder="No. WA atau link toko"
                        class="w-full h-9 px-3 bg-background border border-input rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-ring">
                </div>
                <button type="submit" class="w-full h-9 bg-primary text-primary-foreground hover:bg-primary/90 font-medium rounded-md text-sm transition-colors">
                    Simpan Supplier
                </button>
            </form>
        </div>

        <div class="lg:col-span-2 rounded-lg border border-border bg-card shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-border flex items-center justify-between">
                <h3 class="text-base font-semibold tracking-tight">Daftar Supplier</h3>
                <span class="text-xs text-muted-foreground tabular-nums">{{ $suppliers->count() }} item</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-muted/60 text-muted-foreground uppercase text-xs border-b border-border">
                        <tr>
                            <th class="px-6 py-3 font-medium">Nama</th>
                            <th class="px-6 py-3 font-medium">Tipe</th>
                            <th class="px-6 py-3 font-medium">Kontak</th>
                            <th class="px-6 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @foreach($suppliers as $sup)
                        <tr class="hover:bg-muted/40 transition-colors">
                            <td class="px-6 py-3.5 font-medium">{{ $sup->name }}</td>
                            <td class="px-6 py-3.5">
                                <span class="px-2 py-0.5 rounded-full text-xs uppercase font-medium bg-secondary text-secondary-foreground border border-border">
                                    {{ $sup->type }}
                                </span>
                            </td>
                            <td class="px-6 py-3.5 text-muted-foreground">{{ $sup->contact ?? '-' }}</td>
                            <td class="px-6 py-3.5 text-right">
                                <form method="POST" action="{{ route('suppliers.destroy', $sup) }}" onsubmit="return confirm('Hapus supplier?')">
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
