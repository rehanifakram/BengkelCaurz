@extends('layouts.app')

@section('title', 'Buat Booking — BengkelCaurz')

@section('content')
<div class="max-w-xl">
    <div class="mb-6">
        <a href="{{ route('work-orders.index') }}" class="text-sm text-slate-500 hover:underline">&larr; Kembali</a>
        <h2 class="text-2xl font-bold text-slate-900 mt-1">Buat Booking Pengerjaan</h2>
    </div>

    <form method="POST" action="{{ route('work-orders.store') }}" class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 space-y-4">
        @csrf
        <div>
            <label for="motorcycle_id" class="block text-sm font-medium text-slate-700 mb-1">Motor Pelanggan</label>
            <select id="motorcycle_id" name="motorcycle_id" required class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm">
                <option value="">-- Pilih Motor --</option>
                @foreach($motorcycles as $moto)
                    <option value="{{ $moto->id }}" @selected(old('motorcycle_id') == $moto->id)>
                        {{ $moto->plate_number }} — {{ $moto->brand }} {{ $moto->model }} ({{ $moto->customer->name }})
                    </option>
                @endforeach
            </select>
            <p class="text-xs text-slate-500 mt-1">Belum ada? Tambahkan di menu <a href="{{ route('customers.index') }}" class="text-amber-600 underline">Pelanggan & Motor</a>.</p>
        </div>

        <div>
            <label for="booking_date" class="block text-sm font-medium text-slate-700 mb-1">Tanggal Booking</label>
            <input type="date" id="booking_date" name="booking_date" value="{{ old('booking_date', now()->toDateString()) }}" required
                class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm">
        </div>

        <div>
            <label for="notes" class="block text-sm font-medium text-slate-700 mb-1">Catatan Keluhan / Permintaan</label>
            <textarea id="notes" name="notes" rows="3" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm">{{ old('notes') }}</textarea>
        </div>

        <button type="submit" class="px-5 py-2.5 bg-amber-500 hover:bg-amber-600 text-slate-950 font-semibold rounded-lg text-sm">
            Simpan Booking
        </button>
    </form>
</div>
@endsection
