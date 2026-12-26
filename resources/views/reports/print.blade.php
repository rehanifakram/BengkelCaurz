<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pendapatan BengkelCaurz</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/shadcn-theme.css') }}">
</head>
<body class="p-8 bg-white text-[#1c1917] font-sans" onload="window.print()">
    <div class="max-w-3xl mx-auto">
        <header class="pb-5 mb-6 border-b border-[#e7e5e4] flex items-start justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold tracking-tight">Laporan Pendapatan: BengkelCaurz</h1>
                <p class="text-sm text-[#78716c] mt-1">Periode: {{ $from }} s/d {{ $to }}</p>
            </div>
            <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-[#16a34a]/10 text-[#16a34a]">
                Dokumen Cetak
            </span>
        </header>

        <div class="rounded-lg border border-[#e7e5e4] overflow-hidden">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#f5f5f4] text-[#57534e] text-xs uppercase border-b border-[#e7e5e4]">
                    <tr>
                        <th class="px-4 py-3 font-medium">Tanggal Bayar</th>
                        <th class="px-4 py-3 font-medium">Pelanggan</th>
                        <th class="px-4 py-3 font-medium">Motor</th>
                        <th class="px-4 py-3 font-medium text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#e7e5e4]">
                    @forelse($paidOrders as $o)
                    <tr>
                        <td class="px-4 py-3 tabular-nums">{{ optional($o->paid_at)->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 font-medium">{{ $o->customer->name }}</td>
                        <td class="px-4 py-3">{{ $o->motorcycle->plate_number }} ({{ $o->motorcycle->model }})</td>
                        <td class="px-4 py-3 text-right font-medium tabular-nums">Rp {{ number_format($o->total_amount, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-4 py-6 text-center text-[#78716c]">Tidak ada transaksi pada periode ini.</td>
                    </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="font-semibold bg-[#f5f5f4] border-t border-[#e7e5e4]">
                        <td colspan="3" class="px-4 py-3 text-right">Total Pendapatan</td>
                        <td class="px-4 py-3 text-right tabular-nums text-[#16a34a]">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</body>
</html>
