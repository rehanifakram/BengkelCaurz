<?php

namespace App\Http\Controllers;

use App\Models\Sparepart;
use App\Models\WorkOrder;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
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
