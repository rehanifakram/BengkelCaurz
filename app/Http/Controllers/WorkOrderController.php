<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Motorcycle;
use App\Models\Service;
use App\Models\Sparepart;
use App\Models\WorkOrder;
use App\Models\WorkOrderService;
use App\Models\WorkOrderSparepart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class WorkOrderController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $status = $request->string('status')->trim()->toString();
        $date = $request->string('date')->trim()->toString();
        $sort = $request->string('sort', 'latest')->toString();

        $workOrders = WorkOrder::with(['customer', 'motorcycle', 'staff'])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->whereHas('customer', fn ($q) => $q->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('motorcycle', fn ($q) => $q->where('plate_number', 'like', "%{$search}%"));
                });
            })
            ->when($status, fn ($query) => $query->where('status', $status))
            ->when($date, fn ($query) => $query->whereDate('booking_date', $date))
            ->when($sort === 'oldest', fn ($q) => $q->oldest('booking_date'), fn ($q) => $q->latest('booking_date')->latest('id'))
            ->paginate(10)
            ->withQueryString();

        $statuses = WorkOrder::STATUSES;

        return view('work-orders.index', compact('workOrders', 'statuses', 'search', 'status', 'date', 'sort'));
    }

    public function create(): View
    {
        $customers = Customer::with('motorcycles')->orderBy('name')->get();
        $motorcycles = Motorcycle::with('customer')->orderBy('plate_number')->get();

        return view('work-orders.create', compact('customers', 'motorcycles'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'motorcycle_id' => ['required', 'exists:motorcycles,id'],
            'booking_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ], [
            'motorcycle_id.required' => 'Pilih motor pelanggan terlebih dahulu.',
            'booking_date.required' => 'Tanggal booking wajib diisi.',
        ]);

        $motorcycle = Motorcycle::findOrFail($data['motorcycle_id']);

        $workOrder = WorkOrder::create([
            'customer_id' => $motorcycle->customer_id,
            'motorcycle_id' => $motorcycle->id,
            'user_id' => $request->user()->id,
            'status' => 'Booking',
            'machining_fee' => 0,
            'total_amount' => 0,
            'booking_date' => $data['booking_date'],
            'notes' => $data['notes'] ?? null,
        ]);

        return redirect()->route('work-orders.show', $workOrder)
            ->with('success', 'Booking pengerjaan berhasil dibuat.');
    }

    public function show(WorkOrder $workOrder): View
    {
        $workOrder->load(['customer', 'motorcycle', 'staff', 'services.service', 'spareparts.sparepart']);
        $services = Service::orderBy('name')->get();
        $spareparts = Sparepart::orderBy('name')->get();
        $statuses = WorkOrder::STATUSES;

        return view('work-orders.show', compact('workOrder', 'services', 'spareparts', 'statuses'));
    }

    public function updateStatus(Request $request, WorkOrder $workOrder): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:' . implode(',', WorkOrder::STATUSES)],
        ]);

        if (! $workOrder->user_id) {
            $workOrder->user_id = $request->user()->id;
        }
        $workOrder->status = $data['status'];
        if ($data['status'] === 'Dibayar' && ! $workOrder->paid_at) {
            $workOrder->paid_at = now();
        }
        $workOrder->save();

        return redirect()->route('work-orders.show', $workOrder)
            ->with('success', "Status diperbarui menjadi {$data['status']}.");
    }

    public function updateMachiningFee(Request $request, WorkOrder $workOrder): RedirectResponse
    {
        $data = $request->validate([
            'machining_fee' => ['required', 'integer', 'min:0'],
        ], [
            'machining_fee.min' => 'Biaya bubutan tidak boleh negatif.',
        ]);

        if (! $workOrder->user_id) {
            $workOrder->user_id = $request->user()->id;
        }
        $workOrder->machining_fee = $data['machining_fee'];
        $workOrder->recalculateTotal();

        return redirect()->route('work-orders.show', $workOrder)
            ->with('success', 'Biaya bubutan diperbarui.');
    }

    public function addService(Request $request, WorkOrder $workOrder): RedirectResponse
    {
        $data = $request->validate([
            'service_id' => ['required', 'exists:services,id'],
            'price' => ['nullable', 'integer', 'min:0'],
        ]);

        $service = Service::findOrFail($data['service_id']);
        $price = $data['price'] ?? $service->base_price;

        if (! $workOrder->user_id) {
            $workOrder->user_id = $request->user()->id;
        }
        $workOrder->services()->create([
            'service_id' => $service->id,
            'price' => $price,
        ]);

        $workOrder->recalculateTotal();

        return redirect()->route('work-orders.show', $workOrder)
            ->with('success', 'Layanan ditambahkan ke nota.');
    }

    public function removeService(WorkOrder $workOrder, WorkOrderService $workOrderService): RedirectResponse
    {
        $workOrderService->delete();
        $workOrder->recalculateTotal();

        return redirect()->route('work-orders.show', $workOrder)
            ->with('success', 'Layanan dihapus dari nota.');
    }

    public function addSparepart(Request $request, WorkOrder $workOrder): RedirectResponse
    {
        $data = $request->validate([
            'sparepart_id' => ['required', 'exists:spareparts,id'],
            'qty' => ['required', 'integer', 'min:1'],
            'price' => ['nullable', 'integer', 'min:0'],
        ], [
            'qty.min' => 'Jumlah minimal 1.',
        ]);

        $sparepart = Sparepart::findOrFail($data['sparepart_id']);

        if ($sparepart->isOil() && $sparepart->stock < $data['qty']) {
            return back()->withErrors([
                'qty' => "Stok {$sparepart->name} tidak mencukupi (tersedia: {$sparepart->stock}).",
            ]);
        }

        DB::transaction(function () use ($request, $workOrder, $sparepart, $data) {
            if (! $workOrder->user_id) {
                $workOrder->user_id = $request->user()->id;
            }
            $workOrder->spareparts()->create([
                'sparepart_id' => $sparepart->id,
                'qty' => $data['qty'],
                'price' => $data['price'] ?? $sparepart->sell_price,
            ]);

            if ($sparepart->isOil()) {
                $sparepart->decrement('stock', $data['qty']);
            }

            $workOrder->recalculateTotal();
        });

        return redirect()->route('work-orders.show', $workOrder)
            ->with('success', 'Sparepart ditambahkan ke nota.');
    }

    public function removeSparepart(WorkOrder $workOrder, WorkOrderSparepart $workOrderSparepart): RedirectResponse
    {
        DB::transaction(function () use ($workOrder, $workOrderSparepart) {
            $sparepart = $workOrderSparepart->sparepart;
            if ($sparepart && $sparepart->isOil()) {
                $sparepart->increment('stock', $workOrderSparepart->qty);
            }

            $workOrderSparepart->delete();
            $workOrder->recalculateTotal();
        });

        return redirect()->route('work-orders.show', $workOrder)
            ->with('success', 'Sparepart dihapus dari nota.');
    }
}
