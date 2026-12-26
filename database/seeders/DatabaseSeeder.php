<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Motorcycle;
use App\Models\Service;
use App\Models\Sparepart;
use App\Models\SparepartPurchase;
use App\Models\Supplier;
use App\Models\User;
use App\Models\WorkOrder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $pemilik = User::create([
            'name' => 'Pemilik BengkelCaurz',
            'email' => 'pemilik@bengkelcaurz.test',
            'password' => Hash::make('password'),
            'role' => 'pemilik',
        ]);

        $staf = User::create([
            'name' => 'Asisten Mekanik',
            'email' => 'staf@bengkelcaurz.test',
            'password' => Hash::make('password'),
            'role' => 'staf',
        ]);

        $pelanggan = User::create([
            'name' => 'Budi Santoso',
            'email' => 'pelanggan@bengkelcaurz.test',
            'password' => Hash::make('password'),
            'role' => 'pelanggan',
        ]);

        $boreUp = Service::create(['name' => 'Bore Up', 'base_price' => 500000]);
        Service::create(['name' => 'Tune Up', 'base_price' => 150000]);
        $remap = Service::create(['name' => 'Remap ECU', 'base_price' => 350000]);
        $cvt = Service::create(['name' => 'Custom CVT', 'base_price' => 200000]);
        $servis = Service::create(['name' => 'Servis Rutin', 'base_price' => 75000]);

        Supplier::create(['name' => 'Bengkel Bubut Jaya', 'type' => 'rekanan', 'contact' => '081234567890']);
        $sup2 = Supplier::create(['name' => 'Toko Sparepart Maju', 'type' => 'rekanan', 'contact' => '081298765432']);
        Supplier::create(['name' => 'Tokopedia Racing Store', 'type' => 'online', 'contact' => 'tokopedia.com/racingstore']);

        $oliMotul = Sparepart::create(['name' => 'Oli Motul 5100 1L', 'type' => 'oli', 'stock' => 15, 'sell_price' => 135000]);
        Sparepart::create(['name' => 'Oli Shell Advance AX7 0.8L', 'type' => 'oli', 'stock' => 20, 'sell_price' => 65000]);
        $piston = Sparepart::create(['name' => 'Piston Kit 58mm', 'type' => 'non-oli', 'stock' => 0, 'sell_price' => 450000]);
        $roller = Sparepart::create(['name' => 'Roller CVT 10gr', 'type' => 'non-oli', 'stock' => 0, 'sell_price' => 95000]);
        Sparepart::create(['name' => 'Kampas Rem Depan', 'type' => 'non-oli', 'stock' => 0, 'sell_price' => 60000]);

        SparepartPurchase::create([
            'supplier_id' => $sup2->id,
            'sparepart_id' => $oliMotul->id,
            'qty' => 15,
            'buy_price' => 105000,
            'purchase_date' => now()->subDays(5),
            'notes' => 'Stok awal oli Motul',
        ]);

        $cust1 = Customer::create([
            'user_id' => $pelanggan->id,
            'name' => 'Budi Santoso',
            'phone' => '081311112222',
            'address' => 'Jakarta Barat',
        ]);
        $cust2 = Customer::create(['name' => 'Andi Pratama', 'phone' => '081333334444', 'address' => 'Jakarta Selatan']);
        $cust3 = Customer::create(['name' => 'Rizky Ramadhan', 'phone' => '081355556666', 'address' => 'Tangerang']);

        $moto1 = Motorcycle::create(['customer_id' => $cust1->id, 'plate_number' => 'B 1234 XYZ', 'brand' => 'Yamaha', 'model' => 'NMAX 155', 'year' => 2022]);
        $moto2 = Motorcycle::create(['customer_id' => $cust2->id, 'plate_number' => 'B 5678 ABC', 'brand' => 'Honda', 'model' => 'Vario 150', 'year' => 2021]);
        $moto3 = Motorcycle::create(['customer_id' => $cust3->id, 'plate_number' => 'B 9012 DEF', 'brand' => 'Yamaha', 'model' => 'Aerox 155', 'year' => 2023]);

        $wo1 = WorkOrder::create([
            'customer_id' => $cust1->id,
            'motorcycle_id' => $moto1->id,
            'user_id' => $staf->id,
            'status' => 'Dibayar',
            'machining_fee' => 150000,
            'notes' => 'Bore up harian + ganti oli',
            'booking_date' => now()->subDays(2),
            'paid_at' => now()->subDay(),
        ]);
        $wo1->services()->create(['service_id' => $boreUp->id, 'price' => $boreUp->base_price]);
        $wo1->spareparts()->create(['sparepart_id' => $piston->id, 'qty' => 1, 'price' => $piston->sell_price]);
        $wo1->spareparts()->create(['sparepart_id' => $oliMotul->id, 'qty' => 1, 'price' => $oliMotul->sell_price]);
        $wo1->recalculateTotal();

        $wo2 = WorkOrder::create([
            'customer_id' => $cust2->id,
            'motorcycle_id' => $moto2->id,
            'user_id' => $staf->id,
            'status' => 'Pengerjaan',
            'machining_fee' => 0,
            'notes' => 'Custom CVT biar tarikan bawah enteng',
            'booking_date' => now(),
        ]);
        $wo2->services()->create(['service_id' => $cvt->id, 'price' => $cvt->base_price]);
        $wo2->spareparts()->create(['sparepart_id' => $roller->id, 'qty' => 1, 'price' => $roller->sell_price]);
        $wo2->recalculateTotal();

        $wo3 = WorkOrder::create([
            'customer_id' => $cust3->id,
            'motorcycle_id' => $moto3->id,
            'user_id' => $pemilik->id,
            'status' => 'Booking',
            'machining_fee' => 0,
            'notes' => 'Booking servis rutin + remap ECU',
            'booking_date' => now(),
        ]);
        $wo3->services()->create(['service_id' => $servis->id, 'price' => $servis->base_price]);
        $wo3->services()->create(['service_id' => $remap->id, 'price' => $remap->base_price]);
        $wo3->recalculateTotal();
    }
}
