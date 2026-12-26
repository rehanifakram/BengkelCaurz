@extends('layouts.app')

@section('title', 'Kelola Pengguna | BengkelCaurz')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-xl font-bold tracking-tight">Kelola Pengguna</h1>
        <p class="text-sm text-muted-foreground">Tambah atau hapus akun Pemilik, Staf, dan Pelanggan</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="rounded-lg border border-border bg-card shadow-sm p-6 h-fit">
            <h2 class="text-base font-semibold tracking-tight mb-4">Tambah Pengguna</h2>
            <form method="POST" action="{{ route('users.store') }}" class="space-y-3.5">
                @csrf
                <div class="space-y-1">
                    <label for="usr-name" class="text-xs font-medium text-muted-foreground">Nama</label>
                    <input id="usr-name" type="text" name="name" value="{{ old('name') }}" required placeholder="Nama lengkap"
                        class="w-full h-11 px-3 bg-background border border-input rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-ring">
                </div>
                <div class="space-y-1">
                    <label for="usr-email" class="text-xs font-medium text-muted-foreground">Email</label>
                    <input id="usr-email" type="email" name="email" value="{{ old('email') }}" required placeholder="nama@bengkelcaurz.test"
                        class="w-full h-11 px-3 bg-background border border-input rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-ring">
                </div>
                <div class="space-y-1">
                    <label for="usr-password" class="text-xs font-medium text-muted-foreground">Password</label>
                    <input id="usr-password" type="password" name="password" minlength="6" required placeholder="Minimal 6 karakter"
                        class="w-full h-11 px-3 bg-background border border-input rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-ring">
                </div>
                <div class="space-y-1">
                    <label for="usr-role" class="text-xs font-medium text-muted-foreground">Peran</label>
                    <select id="usr-role" name="role"
                        class="w-full h-11 px-3 bg-background border border-input rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-ring">
                        <option value="staf" @selected(old('role') === 'staf')>Staf / Asisten</option>
                        <option value="pemilik" @selected(old('role') === 'pemilik')>Pemilik</option>
                        <option value="pelanggan" @selected(old('role') === 'pelanggan')>Pelanggan</option>
                    </select>
                </div>
                <div class="space-y-1">
                    <label for="usr-phone" class="text-xs font-medium text-muted-foreground">No. Telepon (opsional, untuk Pelanggan)</label>
                    <input id="usr-phone" type="text" name="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx"
                        class="w-full h-11 px-3 bg-background border border-input rounded-md text-sm tabular-nums focus:outline-none focus:ring-2 focus:ring-ring">
                </div>
                <button type="submit" class="w-full h-11 bg-primary text-primary-foreground hover:bg-primary/90 active:bg-primary/80 font-medium rounded-md text-sm transition-colors">
                    Simpan Pengguna
                </button>
            </form>
        </div>

        <div class="lg:col-span-2 rounded-lg border border-border bg-card shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-border flex items-center justify-between">
                <h2 class="text-base font-semibold tracking-tight">Daftar Pengguna</h2>
                <span class="text-xs text-muted-foreground tabular-nums">{{ $users->count() }} akun</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-muted/60 text-muted-foreground uppercase text-xs border-b border-border">
                        <tr>
                            <th class="px-6 py-3 font-medium">Nama</th>
                            <th class="px-6 py-3 font-medium">Email</th>
                            <th class="px-6 py-3 font-medium">Peran</th>
                            <th class="px-6 py-3 text-right font-medium">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @forelse($users as $u)
                        <tr class="hover:bg-muted/40 transition-colors">
                            <td class="px-6 py-3.5 font-medium">
                                <div>{{ $u->name }}</div>
                                @if($u->customer && $u->customer->phone && $u->customer->phone !== '-')
                                    <div class="text-xs text-muted-foreground tabular-nums">{{ $u->customer->phone }}</div>
                                @endif
                            </td>
                            <td class="px-6 py-3.5 text-muted-foreground">{{ $u->email }}</td>
                            <td class="px-6 py-3.5">
                                <span class="px-2.5 py-0.5 rounded-md text-xs uppercase font-medium {{ $u->role === 'pemilik' ? 'bg-primary/10 text-primary' : 'bg-secondary text-secondary-foreground border border-border' }}">
                                    {{ $u->role }}
                                </span>
                            </td>
                            <td class="px-6 py-3.5 text-right">
                                @if(auth()->id() !== $u->id)
                                <form method="POST" action="{{ route('users.destroy', $u) }}" onsubmit="return confirm('Hapus pengguna ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="min-h-9 px-2.5 rounded-md text-xs font-medium text-destructive hover:bg-destructive/10 active:bg-destructive/20 transition-colors">Hapus</button>
                                </form>
                                @else
                                <span class="text-xs text-muted-foreground">Akun aktif</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-muted-foreground text-sm">Belum ada akun pengguna. Tambah pengguna pertama melalui formulir di samping.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
