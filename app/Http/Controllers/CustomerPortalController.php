<?php

namespace App\Http\Controllers;

use App\Models\Motorcycle;
use App\Models\Service;
use App\Models\WorkOrder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CustomerPortalController extends Controller
{
    public function motorcycles(Request $request): View
    {
        $customer = $request->user()->ensureCustomerProfile();
        $motorcycles = $customer->motorcycles()
            ->withCount('workOrders')
            ->latest()
            ->get();

        return view('customer-portal.motorcycles', compact('customer', 'motorcycles'));
    }

    public function storeMotorcycle(Request $request): RedirectResponse
    {
        $customer = $request->user()->ensureCustomerProfile();

        $request->merge([
            'plate_number' => strtoupper(trim((string) $request->input('plate_number'))),
        ]);

        $data = $request->validate([
            'plate_number' => ['required', 'string', 'max:20', 'unique:motorcycles,plate_number'],
            'brand' => ['required', 'string', 'max:60'],
            'model' => ['required', 'string', 'max:80'],
            'year' => ['nullable', 'integer', 'min:1980', 'max:2030'],
        ], [
            'plate_number.required' => 'Nomor polisi wajib diisi.',
            'plate_number.unique' => 'Nomor polisi ini sudah terdaftar.',
            'brand.required' => 'Merek motor wajib diisi.',
            'model.required' => 'Tipe / model motor wajib diisi.',
            'year.min' => 'Tahun motor tidak valid.',
            'year.max' => 'Tahun motor tidak valid.',
        ]);

        $motorcycle = $customer->motorcycles()->create($data);

        if ($request->boolean('redirect_booking')) {
            return redirect()
                ->route('customer.bookings.create', ['motorcycle_id' => $motorcycle->id])
                ->with('success', 'Motor berhasil didaftarkan. Silakan pilih jadwal servis.');
        }

        return redirect()
            ->route('customer.motorcycles.index')
            ->with('success', "Motor {$motorcycle->plate_number} berhasil ditambahkan.");
    }

    public function destroyMotorcycle(Request $request, Motorcycle $motorcycle): RedirectResponse
    {
        $customer = $request->user()->ensureCustomerProfile();
        abort_unless($motorcycle->customer_id === $customer->id, 403, 'Anda tidak memiliki hak akses atas kendaraan ini.');

        if ($motorcycle->workOrders()->exists()) {
            return back()->withErrors([
                'motorcycle' => 'Motor yang sudah memiliki riwayat servis tidak dapat dihapus agar arsip nota tetap tersimpan.',
            ]);
        }

        $motorcycle->delete();

        return redirect()
            ->route('customer.motorcycles.index')
            ->with('success', 'Data motor berhasil dihapus.');
    }

    public function bookings(Request $request): View
    {
        $customer = $request->user()->ensureCustomerProfile();
        $search = $request->string('search')->trim()->toString();
        $status = $request->string('status')->trim()->toString();

        $workOrders = $customer->workOrders()
            ->with('motorcycle')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('notes', 'like', "%{$search}%")
                        ->orWhereHas('motorcycle', function ($mq) use ($search) {
                            $mq->where('plate_number', 'like', "%{$search}%")
                                ->orWhere('brand', 'like', "%{$search}%")
                                ->orWhere('model', 'like', "%{$search}%");
                        });
                });
            })
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest('booking_date')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $statuses = WorkOrder::STATUSES;

        return view('customer-portal.bookings', compact('workOrders', 'statuses', 'search', 'status'));
    }

    public function createBooking(Request $request): View
    {
        $customer = $request->user()->ensureCustomerProfile();
        $motorcycles = $customer->motorcycles()->orderBy('plate_number')->get();
        $services = Service::orderBy('name')->get();
        $selectedMotorcycleId = $request->integer('motorcycle_id');

        return view('customer-portal.bookings-create', compact(
            'customer',
            'motorcycles',
            'services',
            'selectedMotorcycleId'
        ));
    }

    public function storeBooking(Request $request): RedirectResponse
    {
        $customer = $request->user()->ensureCustomerProfile();

        $data = $request->validate([
            'motorcycle_id' => [
                'required',
                Rule::exists('motorcycles', 'id')->where('customer_id', $customer->id),
            ],
            'booking_date' => ['required', 'date', 'after_or_equal:today'],
            'notes' => ['required', 'string', 'max:1000'],
        ], [
            'motorcycle_id.required' => 'Pilih motor yang ingin diservis.',
            'motorcycle_id.exists' => 'Motor yang dipilih tidak ditemukan pada akun Anda.',
            'booking_date.required' => 'Tanggal rencana servis wajib diisi.',
            'booking_date.after_or_equal' => 'Tanggal booking tidak boleh di masa lalu.',
            'notes.required' => 'Tuliskan keluhan atau permintaan servis motor Anda.',
        ]);

        $workOrder = WorkOrder::create([
            'customer_id' => $customer->id,
            'motorcycle_id' => $data['motorcycle_id'],
            'user_id' => null,
            'status' => 'Booking',
            'machining_fee' => 0,
            'total_amount' => 0,
            'booking_date' => $data['booking_date'],
            'notes' => $data['notes'],
        ]);

        return redirect()
            ->route('customer.bookings.show', $workOrder)
            ->with('success', 'Jadwal booking servis berhasil dikirim.');
    }

    public function showBooking(Request $request, WorkOrder $workOrder): View
    {
        $customer = $request->user()->ensureCustomerProfile();
        abort_unless($workOrder->customer_id === $customer->id, 403, 'Anda tidak memiliki akses ke nota ini.');

        $workOrder->load(['motorcycle', 'staff', 'services.service', 'spareparts.sparepart']);
        $statuses = WorkOrder::STATUSES;

        return view('customer-portal.bookings-show', compact('workOrder', 'statuses'));
    }

    public function cancelBooking(Request $request, WorkOrder $workOrder): RedirectResponse
    {
        $customer = $request->user()->ensureCustomerProfile();
        abort_unless($workOrder->customer_id === $customer->id, 403, 'Anda tidak memiliki akses ke nota ini.');

        if ($workOrder->status !== 'Booking' || $workOrder->services()->exists() || $workOrder->spareparts()->exists()) {
            return back()->withErrors([
                'booking' => 'Booking yang sudah mulai ditangani bengkel tidak dapat dibatalkan sendiri. Silakan hubungi staf bengkel.',
            ]);
        }

        $workOrder->delete();

        return redirect()
            ->route('customer.bookings.index')
            ->with('success', 'Booking servis berhasil dibatalkan.');
    }
}
