<?php

namespace App\Http\Controllers;

use App\Models\SparepartPurchase;
use App\Models\WorkOrder;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $from = $request->string('from', now()->startOfMonth()->toDateString())->toString();
        $to = $request->string('to', now()->toDateString())->toString();

        $paidOrders = WorkOrder::with(['customer', 'motorcycle'])
            ->where('status', 'Dibayar')
            ->whereDate('paid_at', '>=', $from)
            ->whereDate('paid_at', '<=', $to)
            ->latest('paid_at')
            ->get();

        $totalRevenue = $paidOrders->sum('total_amount');

        $purchases = SparepartPurchase::with(['supplier', 'sparepart'])
            ->whereDate('purchase_date', '>=', $from)
            ->whereDate('purchase_date', '<=', $to)
            ->latest('purchase_date')
            ->get();

        $totalPurchases = $purchases->sum(fn ($p) => $p->buy_price * $p->qty);

        return view('reports.index', compact(
            'from',
            'to',
            'paidOrders',
            'totalRevenue',
            'purchases',
            'totalPurchases'
        ));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $from = $request->string('from', now()->startOfMonth()->toDateString())->toString();
        $to = $request->string('to', now()->toDateString())->toString();

        $orders = WorkOrder::with(['customer', 'motorcycle'])
            ->where('status', 'Dibayar')
            ->whereDate('paid_at', '>=', $from)
            ->whereDate('paid_at', '<=', $to)
            ->latest('paid_at')
            ->get();

        $filename = "laporan-pendapatan-{$from}-sd-{$to}.csv";

        return response()->streamDownload(function () use ($orders) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['ID', 'Tanggal Bayar', 'Pelanggan', 'No Polisi', 'Motor', 'Biaya Bubutan', 'Total']);

            foreach ($orders as $order) {
                fputcsv($handle, [
                    $order->id,
                    optional($order->paid_at)->format('Y-m-d H:i'),
                    $order->customer->name,
                    $order->motorcycle->plate_number,
                    "{$order->motorcycle->brand} {$order->motorcycle->model}",
                    $order->machining_fee,
                    $order->total_amount,
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv',
        ]);
    }

    public function printPdf(Request $request): View
    {
        $from = $request->string('from', now()->startOfMonth()->toDateString())->toString();
        $to = $request->string('to', now()->toDateString())->toString();

        $paidOrders = WorkOrder::with(['customer', 'motorcycle'])
            ->where('status', 'Dibayar')
            ->whereDate('paid_at', '>=', $from)
            ->whereDate('paid_at', '<=', $to)
            ->latest('paid_at')
            ->get();

        $totalRevenue = $paidOrders->sum('total_amount');

        return view('reports.print', compact('from', 'to', 'paidOrders', 'totalRevenue'));
    }
}
