<?php

namespace Tests\Feature;

use App\Models\Shipment;
use App\Models\User;
use App\Services\ShipmentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class ShipmentLifecycleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_valid_shipment_lifecycle_progression()
    {
        $service = app(ShipmentService::class);
        $admin = User::where('role', 'admin')->first();

        $shipment = Shipment::where('current_status', 'CREATED')->first() 
            ?? Shipment::first();
        $shipment->update(['current_status' => 'CREATED']);

        // 1. CREATED -> BOOKED
        $service->transitionStatus($shipment, 'BOOKED', $admin->id);
        $this->assertEquals('BOOKED', $shipment->fresh()->current_status);

        // 2. BOOKED -> PICKED_UP
        $service->transitionStatus($shipment, 'PICKED_UP', $admin->id);
        $this->assertEquals('PICKED_UP', $shipment->fresh()->current_status);

        // 3. PICKED_UP -> IN_TRANSIT
        $service->transitionStatus($shipment, 'IN_TRANSIT', $admin->id);
        $this->assertEquals('IN_TRANSIT', $shipment->fresh()->current_status);

        // 4. IN_TRANSIT -> DELIVERED
        $service->transitionStatus($shipment, 'DELIVERED', $admin->id);
        $this->assertEquals('DELIVERED', $shipment->fresh()->current_status);
        $this->assertNotNull($shipment->fresh()->actual_arrival);
    }

    public function test_terminal_status_cannot_transition_backwards()
    {
        $service = app(ShipmentService::class);
        $admin = User::where('role', 'admin')->first();

        $shipment = Shipment::first();
        $shipment->update(['current_status' => 'DELIVERED']);

        $this->expectException(ValidationException::class);
        $service->transitionStatus($shipment, 'IN_TRANSIT', $admin->id);
    }

    public function test_invalid_lifecycle_transition_is_blocked()
    {
        $service = app(ShipmentService::class);
        $admin = User::where('role', 'admin')->first();

        $shipment = Shipment::first();
        $shipment->update(['current_status' => 'CREATED']);

        $this->expectException(ValidationException::class);
        // Illegal jump: CREATED -> DELIVERED
        $service->transitionStatus($shipment, 'DELIVERED', $admin->id);
    }

    public function test_customer_cannot_access_foreign_shipment()
    {
        $customer1 = User::where('email', 'customer@cargotrace.com')->first();
        $customer2 = User::where('email', 'aerotech@client.com')->first();

        // Shipment owned by customer2
        $shipment = Shipment::where('customer_id', $customer2->id)->first();

        $response = $this->actingAs($customer1)->get("/shipments/{$shipment->id}");
        $response->assertStatus(403);
    }
}
