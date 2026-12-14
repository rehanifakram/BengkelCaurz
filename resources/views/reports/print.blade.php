<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pendapatan BengkelCaurz</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="p-8 text-slate-800" onload="window.print()">
    <div class="max-w-3xl mx-auto">
        <h1 class="text-2xl font-bold">Laporan Pendapatan — BengkelCaurz</h1>
        <p class="text-sm text-slate-500 mb-6">Periode: {{ $from }} s/d {{ $to }}</p>

        <table class="w-full text-sm border border-slate-300 mb-6">
            <thead class="bg-slate-100">
                <tr>
                    <th class="border border-slate-300 px-3 py-2 text-left">Tanggal Bayar</th>
                    <th class="border border-slate-300 px-3 py-2 text-left">Pelanggan</th>
                    <th class="border border-slate-300 px-3 py-2 text-left">Motor</th>
                    <th class="border border-slate-300 px-3 py-2 text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($paidOrders as $o)
                <tr>
                    <td class="border border-slate-300 px-3 py-2">{{ optional($o->paid_at)->format('d/m/Y') }}</td>
                    <td class="border border-slate-300 px-3 py-2">{{ $o->customer->name }}</td>
                    <td class="border border-slate-300 px-3 py-2">{{ $o->motorcycle->plate_number }} ({{ $o->motorcycle->model }})</td>
                    <td class="border border-slate-300 px-3 py-2 text-right">Rp {{ number_format($o->total_amount, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="font-bold bg-slate-50">
                    <td colspan="3" class="border border-slate-300 px-3 py-2 text-right">Total Pendapatan</td>
                    <td class="border border-slate-300 px-3 py-2 text-right">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
</body>
</html>
