<?php

namespace App\Http\Controllers;

use App\Models\Sparepart;
use App\Models\SparepartPurchase;
use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SparepartController extends Controller
{
    public function index(): View
    {
        $spareparts = Sparepart::orderBy('type')->orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();
        $purchases = SparepartPurchase::with(['supplier', 'sparepart'])
            ->latest('purchase_date')
            ->latest()
            ->paginate(10);

        return view('spareparts.index', compact('spareparts', 'suppliers', 'purchases'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:oli,non-oli'],
            'stock' => ['required', 'integer', 'min:0'],
            'sell_price' => ['required', 'integer', 'min:0'],
        ], [
            'name.required' => 'Nama sparepart wajib diisi.',
            'stock.min' => 'Stok tidak boleh minus.',
            'sell_price.min' => 'Harga jual tidak boleh negatif.',
        ]);

        Sparepart::create($data);

        return redirect()->route('spareparts.index')->with('success', 'Sparepart berhasil ditambahkan.');
    }

    public function update(Request $request, Sparepart $sparepart): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:oli,non-oli'],
            'stock' => ['required', 'integer', 'min:0'],
            'sell_price' => ['required', 'integer', 'min:0'],
        ]);

        $sparepart->update($data);

        return redirect()->route('spareparts.index')->with('success', 'Sparepart diperbarui.');
    }

    public function destroy(Sparepart $sparepart): RedirectResponse
    {
        $sparepart->delete();

        return redirect()->route('spareparts.index')->with('success', 'Sparepart dihapus.');
    }

    public function storePurchase(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'sparepart_id' => ['required', 'exists:spareparts,id'],
            'qty' => ['required', 'integer', 'min:1'],
            'buy_price' => ['required', 'integer', 'min:0'],
            'purchase_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ], [
            'qty.min' => 'Jumlah pembelian minimal 1.',
            'buy_price.min' => 'Harga beli tidak boleh negatif.',
        ]);

        DB::transaction(function () use ($data) {
            SparepartPurchase::create($data);

            $sparepart = Sparepart::findOrFail($data['sparepart_id']);
            if ($sparepart->isOil()) {
                $sparepart->increment('stock', $data['qty']);
            }
        });

        return redirect()->route('spareparts.index')->with('success', 'Pembelian sparepart berhasil dicatat.');
    }
}
