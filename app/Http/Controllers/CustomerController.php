<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Motorcycle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();

        $customers = Customer::with(['motorcycles', 'user'])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhereHas('motorcycles', fn ($q) => $q->where('plate_number', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('customers.index', compact('customers', 'search'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['nullable', 'string'],
        ], [
            'name.required' => 'Nama pelanggan wajib diisi.',
            'phone.required' => 'Nomor telepon wajib diisi.',
        ]);

        Customer::create($data);

        return redirect()->route('customers.index')->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    public function update(Request $request, Customer $customer): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['nullable', 'string'],
        ]);

        $customer->update($data);
        if ($customer->user) {
            $customer->user->update(['name' => $data['name']]);
        }

        return redirect()->route('customers.index')->with('success', 'Data pelanggan diperbarui.');
    }

    public function destroy(Customer $customer): RedirectResponse
    {
        $customer->delete();

        return redirect()->route('customers.index')->with('success', 'Pelanggan dihapus.');
    }

    public function storeMotorcycle(Request $request, Customer $customer): RedirectResponse
    {
        $data = $request->validate([
            'plate_number' => ['required', 'string', 'max:20', 'unique:motorcycles,plate_number'],
            'brand' => ['required', 'string', 'max:60'],
            'model' => ['required', 'string', 'max:80'],
            'year' => ['nullable', 'integer', 'min:1980', 'max:2030'],
        ], [
            'plate_number.required' => 'Nomor polisi wajib diisi.',
            'plate_number.unique' => 'Nomor polisi sudah terdaftar.',
            'brand.required' => 'Merek motor wajib diisi.',
            'model.required' => 'Model motor wajib diisi.',
        ]);

        $customer->motorcycles()->create($data);

        return redirect()->route('customers.index')->with('success', 'Motor berhasil ditambahkan.');
    }

    public function destroyMotorcycle(Motorcycle $motorcycle): RedirectResponse
    {
        $motorcycle->delete();

        return redirect()->route('customers.index')->with('success', 'Motor dihapus.');
    }
}
