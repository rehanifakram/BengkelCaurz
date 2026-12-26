<?php

namespace App\Http\Controllers;

use App\Models\Sparepart;
use App\Models\WorkOrder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        if ($request->user()->isPelanggan()) {
            $customer = $request->user()->ensureCustomerProfile();

            $activeOrders = $customer->workOrders()
                ->with(['motorcycle', 'services.service', 'spareparts.sparepart'])
                ->where('status', '!=', 'Dibayar')
                ->latest('booking_date')
                ->latest('id')
                ->get();

            $motorcycles = $customer->motorcycles()
                ->withCount('workOrders')
                ->latest()
                ->get();

            $paidOrders = $customer->workOrders()
                ->with('motorcycle')
                ->where('status', 'Dibayar')
                ->latest('paid_at')
                ->latest('id')
                ->take(5)
                ->get();

            $statuses = WorkOrder::STATUSES;

            return view('customer-portal.dashboard', compact(
                'customer',
                'activeOrders',
                'motorcycles',
                'paidOrders',
                'statuses'
            ));
        }

        $ongoingCount = WorkOrder::whereNotIn('status', ['Dibayar'])->count();
        $todayBookings = WorkOrder::whereDate('booking_date', today())->count();
        $monthlyRevenue = WorkOrder::where('status', 'Dibayar')
            ->whereMonth('paid_at', now()->month)
            ->whereYear('paid_at', now()->year)
            ->sum('total_amount');

        $lowStockOils = Sparepart::where('type', 'oli')->where('stock', '<=', 5)->get();
        $recentWorkOrders = WorkOrder::with(['customer', 'motorcycle'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'ongoingCount',
            'todayBookings',
            'monthlyRevenue',
            'lowStockOils',
            'recentWorkOrders'
        ));
    }
}
