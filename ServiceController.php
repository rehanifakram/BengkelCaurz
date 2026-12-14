<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        $services = Service::orderBy('name')->get();

        return view('services.index', compact('services'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'base_price' => ['required', 'integer', 'min:0'],
        ], [
            'name.required' => 'Nama layanan wajib diisi.',
            'base_price.required' => 'Harga dasar wajib diisi.',
            'base_price.min' => 'Harga tidak boleh negatif.',
        ]);

        Service::create($data);

        return redirect()->route('services.index')->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'base_price' => ['required', 'integer', 'min:0'],
        ]);

        $service->update($data);

        return redirect()->route('services.index')->with('success', 'Layanan diperbarui.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        $service->delete();

        return redirect()->route('services.index')->with('success', 'Layanan dihapus.');
    }
}
