<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Motorcycle;
use App\Models\Service;
use App\Models\Sparepart;
use App\Models\User;
use App\Models\WorkOrder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_register_and_claim_walk_in_profile(): void
    {
        $walkIn = Customer::create([
            'name' => 'Budi Walkin',
            'phone' => '081311112222',
            'address' => 'Jakarta',
        ]);

        $response = $this->post('/register', [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'phone' => '081311112222',
            'address' => 'Jakarta Barat',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();

        $user = User::where('email', 'budi@example.com')->firstOrFail();
        $this->assertTrue($user->isPelanggan());
        $this->assertSame($user->id, $walkIn->fresh()->user_id);
    }

    public function test_customer_is_blocked_from_staff_and_owner_routes_and_other_customer_records(): void
    {
        $customerUser = User::factory()->create(['role' => 'pelanggan']);
        $ownProfile = $customerUser->ensureCustomerProfile('081200001111');

        $otherCustomer = Customer::create(['name' => 'Andi', 'phone' => '081299998888']);
        $otherMoto = Motorcycle::create([
            'customer_id' => $otherCustomer->id,
            'plate_number' => 'B 9999 ZZZ',
            'brand' => 'Honda',
            'model' => 'Vario 150',
        ]);
        $otherOrder = WorkOrder::create([
            'customer_id' => $otherCustomer->id,
            'motorcycle_id' => $otherMoto->id,
            'status' => 'Booking',
            'booking_date' => now()->toDateString(),
        ]);

        $this->actingAs($customerUser)->get('/customers')->assertForbidden();
        $this->actingAs($customerUser)->get('/work-orders')->assertForbidden();
        $this->actingAs($customerUser)->get('/spareparts')->assertForbidden();
        $this->actingAs($customerUser)->get('/users')->assertForbidden();
        $this->actingAs($customerUser)->get("/my-bookings/{$otherOrder->id}")->assertForbidden();
        $this->actingAs($customerUser)->delete("/my-motorcycles/{$otherMoto->id}")->assertForbidden();

        $this->actingAs($customerUser)->post('/my-bookings', [
            'motorcycle_id' => $otherMoto->id,
            'booking_date' => now()->toDateString(),
            'notes' => 'Coba pakai motor orang lain',
        ])->assertSessionHasErrors('motorcycle_id');

        $this->assertSame(0, $ownProfile->workOrders()->count());
    }

    public function test_customer_can_manage_motorcycle_create_and_cancel_booking_and_footer_copyright_is_removed(): void
    {
        $customerUser = User::factory()->create(['name' => 'Siti Pelanggan', 'role' => 'pelanggan']);
        $customerUser->ensureCustomerProfile('081377778888');

        $dash = $this->actingAs($customerUser)->get('/dashboard');
        $dash->assertOk();
        $dash->assertDontSee('Sistem Manajemen Bengkel');

        $this->actingAs($customerUser)->post('/my-motorcycles', [
            'plate_number' => 'b 4321 klm',
            'brand' => 'Yamaha',
            'model' => 'Aerox 155',
            'year' => 2024,
        ])->assertRedirect('/my-motorcycles');

        $moto = Motorcycle::where('plate_number', 'B 4321 KLM')->firstOrFail();

        $this->actingAs($customerUser)->post('/my-bookings', [
            'motorcycle_id' => $moto->id,
            'booking_date' => now()->addDay()->toDateString(),
            'notes' => 'Ganti oli dan cek rem depan',
        ])->assertRedirect();

        $order = WorkOrder::where('motorcycle_id', $moto->id)->firstOrFail();
        $this->assertSame('Booking', $order->status);

        $this->actingAs($customerUser)
            ->delete("/my-motorcycles/{$moto->id}")
            ->assertSessionHasErrors('motorcycle');

        $this->actingAs($customerUser)
            ->delete("/my-bookings/{$order->id}")
            ->assertRedirect('/my-bookings');

        $this->assertDatabaseMissing('work_orders', ['id' => $order->id]);
    }

    public function test_end_to_end_sync_across_customer_staff_and_owner(): void
    {
        $owner = User::factory()->create(['name' => 'Bos Bengkel', 'role' => 'pemilik']);
        $staff = User::factory()->create(['name' => 'Mekanik Rian', 'role' => 'staf']);

        $this->actingAs($owner)->post('/services', [
            'name' => 'Servis CVT Lengkap',
            'base_price' => 175000,
        ])->assertRedirect('/services');
        $service = Service::where('name', 'Servis CVT Lengkap')->firstOrFail();

        $this->actingAs($owner)->post('/spareparts', [
            'name' => 'Oli Gardan 120ml',
            'type' => 'oli',
            'stock' => 5,
            'sell_price' => 25000,
        ])->assertRedirect('/spareparts');
        $oil = Sparepart::where('name', 'Oli Gardan 120ml')->firstOrFail();

        $this->post('/logout');

        $this->post('/register', [
            'name' => 'Dedi Pelanggan',
            'email' => 'dedi@example.com',
            'phone' => '081399990000',
            'address' => 'Depok',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertRedirect('/dashboard');
        $customerUser = User::where('email', 'dedi@example.com')->firstOrFail();

        $this->actingAs($customerUser)->post('/my-motorcycles', [
            'plate_number' => 'B 5544 DDI',
            'brand' => 'Honda',
            'model' => 'PCX 160',
            'year' => 2023,
        ])->assertRedirect('/my-motorcycles');
        $moto = Motorcycle::where('plate_number', 'B 5544 DDI')->firstOrFail();

        $this->actingAs($customerUser)
            ->get('/my-bookings/create')
            ->assertSee('Servis CVT Lengkap');

        $this->actingAs($customerUser)->post('/my-bookings', [
            'motorcycle_id' => $moto->id,
            'booking_date' => now()->toDateString(),
            'notes' => 'Tarikan CVT selip saat tanjakan',
        ])->assertRedirect();
        $wo = WorkOrder::where('motorcycle_id', $moto->id)->firstOrFail();

        $this->actingAs($staff)
            ->get("/work-orders/{$wo->id}")
            ->assertOk()
            ->assertSee('Tarikan CVT selip saat tanjakan');

        $this->actingAs($staff)->post("/work-orders/{$wo->id}/services", [
            'service_id' => $service->id,
        ])->assertRedirect("/work-orders/{$wo->id}");

        $this->actingAs($staff)->post("/work-orders/{$wo->id}/spareparts", [
            'sparepart_id' => $oil->id,
            'qty' => 2,
        ])->assertRedirect("/work-orders/{$wo->id}");

        $this->actingAs($staff)->patch("/work-orders/{$wo->id}/status", [
            'status' => 'Dibayar',
        ])->assertRedirect("/work-orders/{$wo->id}");

        $this->assertSame(3, $oil->fresh()->stock);

        $this->actingAs($customerUser)
            ->get("/my-bookings/{$wo->id}")
            ->assertOk()
            ->assertSee('Mekanik Rian')
            ->assertSee('Servis CVT Lengkap')
            ->assertSee('Oli Gardan 120ml')
            ->assertSee('225.000');

        $this->actingAs($owner)
            ->get('/reports')
            ->assertOk()
            ->assertSee('Dedi Pelanggan')
            ->assertSee('225.000');
    }
}
