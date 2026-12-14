@extends('layouts.app')

@section('title', 'Kelola Pengguna — BengkelCaurz')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-slate-900">Kelola Pengguna</h2>
    <p class="text-sm text-slate-500">Tambah atau hapus akun Pemilik dan Staf</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200 h-fit">
        <h3 class="font-semibold text-slate-800 mb-3">Tambah Pengguna</h3>
        <form method="POST" action="{{ route('users.store') }}" class="space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Nama</label>
                <input type="text" name="name" required class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Email</label>
                <input type="email" name="email" required class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Password</label>
                <input type="password" name="password" minlength="6" required class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Peran</label>
                <select name="role" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm">
                    <option value="staf">Staf / Asisten</option>
                    <option value="pemilik">Pemilik</option>
                </select>
            </div>
            <button type="submit" class="w-full py-2 bg-amber-500 hover:bg-amber-600 text-slate-950 font-semibold rounded-lg text-sm">
                Simpan Pengguna
            </button>
        </form>
    </div>

    <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                <tr>
                    <th class="px-5 py-3">Nama</th>
                    <th class="px-5 py-3">Email</th>
                    <th class="px-5 py-3">Peran</th>
                    <th class="px-5 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @foreach($users as $u)
                <tr>
                    <td class="px-5 py-3 font-medium">{{ $u->name }}</td>
                    <td class="px-5 py-3">{{ $u->email }}</td>
                    <td class="px-5 py-3 uppercase text-xs font-semibold">{{ $u->role }}</td>
                    <td class="px-5 py-3 text-right">
                        @if(auth()->id() !== $u->id)
                        <form method="POST" action="{{ route('users.destroy', $u) }}" onsubmit="return confirm('Hapus pengguna?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs text-red-600 hover:underline">Hapus</button>
                        </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
