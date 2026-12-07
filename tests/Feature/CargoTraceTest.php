<?php

namespace Tests\Feature;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Setting;
use App\Models\Shipment;
use App\Models\User;
use App\Services\EtaService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CargoTraceTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $operator;
    private User $customer1;
    private User $customer2;
    private Carrier $carrier;
    private Location $origin;
    private Location $destination;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $this->operator = User::factory()->create(['role' => User::ROLE_OPERATOR]);
        $this->customer1 = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $this->customer2 = User::factory()->create(['role' => User::ROLE_CUSTOMER]);

        $this->carrier = Carrier::create([
            'name' => 'Maersk Demo',
            'code' => 'MAEU',
            'service_type' => 'sea',
            'is_active' => true,
        ]);

        $this->origin = Location::create([
            'name' => 'Tanjung Priok Port',
            'city' => 'Jakarta',
            'country' => 'Indonesia',
            'code' => 'IDJKT',
            'type' => 'origin',
            'latitude' => -6.1045,
            'longitude' => 106.8805,
        ]);

        $this->destination = Location::create([
            'name' => 'Port of Rotterdam',
            'city' => 'Rotterdam',
            'country' => 'Netherlands',
            'code' => 'NLRTM',
            'type' => 'destination',
            'latitude' => 51.9495,
            'longitude' => 4.0285,
        ]);

        Setting::setValue('delay_threshold_hours', '12');
    }

    public function test_landing_page_renders_and_tracks_shipment(): void
    {
        $shipment = Shipment::create([
            'tracking_number' => 'CT-TEST-001',
            'customer_id' => $this->customer1->id,
            'carrier_id' => $this->carrier->id,
            'origin_id' => $this->origin->id,
            'destination_id' => $this->destination->id,
            'weight' => 1000,
            'cargo_type' => 'Electronics',
            'status' => Shipment::STATUS_CREATED,
        ]);

        $this->get('/')->assertStatus(200)->assertSee('Every Shipment.');
        $this->get('/?tracking_number=CT-TEST-001')->assertStatus(200)->assertSee('CT-TEST-001');
    }

    public function test_customer_cannot_view_other_customers_shipment_or_access_admin(): void
    {
        $shipment2 = Shipment::create([
            'tracking_number' => 'CT-CUST2-001',
            'customer_id' => $this->customer2->id,
            'carrier_id' => $this->carrier->id,
            'origin_id' => $this->origin->id,
            'destination_id' => $this->destination->id,
            'weight' => 500,
            'cargo_type' => 'Textiles',
            'status' => Shipment::STATUS_CREATED,
        ]);

        $this->actingAs($this->customer1)
            ->get(route('shipments.show', $shipment2))
            ->assertStatus(403);

        $this->actingAs($this->customer1)
            ->get(route('admin.users.index'))
            ->assertStatus(403);

        $this->actingAs($this->customer1)
            ->post(route('shipments.store'), [])
            ->assertStatus(403);
    }

    public function test_operator_can_create_shipment_and_strict_status_transition_is_enforced(): void
    {
        $response = $this->actingAs($this->operator)->post(route('shipments.store'), [
            'tracking_number' => 'CT-OP-100',
            'customer_id' => $this->customer1->id,
            'carrier_id' => $this->carrier->id,
            'origin_id' => $this->origin->id,
            'destination_id' => $this->destination->id,
            'cargo_type' => 'Coffee Beans',
            'weight' => 2500,
            'expected_departure' => now()->addDay()->toDateTimeString(),
            'expected_arrival' => now()->addDays(10)->toDateTimeString(),
        ]);

        $response->assertRedirect();
        $shipment = Shipment::where('tracking_number', 'CT-OP-100')->firstOrFail();
        $this->assertEquals(Shipment::STATUS_CREATED, $shipment->status);

        // Invalid jump: created -> delivered
        $this->actingAs($this->operator)
            ->post(route('shipments.tracking.store', $shipment), [
                'status' => Shipment::STATUS_DELIVERED,
                'event_at' => now()->addMinutes(5)->toDateTimeString(),
                'note' => 'Trying to skip steps',
            ])
            ->assertSessionHasErrors('status');

        $this->assertEquals(Shipment::STATUS_CREATED, $shipment->fresh()->status);

        // Valid step: created -> booked
        $this->actingAs($this->operator)
            ->post(route('shipments.tracking.store', $shipment), [
                'status' => Shipment::STATUS_BOOKED,
                'location_id' => $this->origin->id,
                'event_at' => now()->addMinutes(10)->toDateTimeString(),
                'note' => 'Carrier booking confirmed.',
            ])
            ->assertRedirect();

        $this->assertEquals(Shipment::STATUS_BOOKED, $shipment->fresh()->status);
    }

    public function test_eta_delay_rule_evaluates_12_hour_threshold(): void
    {
        $etaService = app(EtaService::class);

        $onTime = new Shipment([
            'status' => Shipment::STATUS_IN_TRANSIT,
            'expected_arrival' => now()->addDays(5),
            'estimated_arrival' => now()->addDays(5)->addHours(6),
        ]);
        $etaService->evaluate($onTime);
        $this->assertFalse($onTime->is_delayed);
        $this->assertEquals(6, $onTime->delay_hours);

        $delayed = new Shipment([
            'status' => Shipment::STATUS_IN_TRANSIT,
            'expected_arrival' => now()->addDays(5),
            'estimated_arrival' => now()->addDays(5)->addHours(18),
        ]);
        $etaService->evaluate($delayed);
        $this->assertTrue($delayed->is_delayed);
        $this->assertEquals(18, $delayed->delay_hours);
    }

    public function test_rest_api_authentication_authorization_and_tracking_validation(): void
    {
        // Unauthenticated
        $this->getJson('/api/shipments')->assertStatus(401);

        // Customer cannot create shipment via API
        Sanctum::actingAs($this->customer1);
        $this->postJson('/api/shipments', [])->assertStatus(403);

        // Operator creates shipment via API
        Sanctum::actingAs($this->operator);
        $create = $this->postJson('/api/shipments', [
            'tracking_number' => 'CT-API-999',
            'customer_id' => $this->customer1->id,
            'carrier_id' => $this->carrier->id,
            'origin_id' => $this->origin->id,
            'destination_id' => $this->destination->id,
            'cargo_type' => 'Machinery',
            'weight' => 5000,
            'expected_departure' => now()->addDay()->toDateTimeString(),
            'expected_arrival' => now()->addDays(12)->toDateTimeString(),
        ]);

        $create->assertStatus(201)->assertJsonPath('data.tracking_number', 'CT-API-999');
        $shipmentId = $create->json('data.id');

        // Invalid status transition via API returns 422
        $this->postJson("/api/shipments/{$shipmentId}/tracking", [
            'status' => Shipment::STATUS_IN_TRANSIT,
            'event_at' => now()->addMinutes(5)->toDateTimeString(),
            'note' => 'Invalid skip',
        ])->assertStatus(422);

        // Customer 2 cannot view Customer 1's shipment via API
        Sanctum::actingAs($this->customer2);
        $this->getJson("/api/shipments/{$shipmentId}")->assertStatus(403);
    }

    public function test_tracking_map_page_renders_world_map_controls_and_waypoints(): void
    {
        $shipment = Shipment::create([
            'tracking_number' => 'CT-MAP-001',
            'customer_id' => $this->customer1->id,
            'carrier_id' => $this->carrier->id,
            'origin_id' => $this->origin->id,
            'destination_id' => $this->destination->id,
            'weight' => 1200,
            'cargo_type' => 'Electronics',
            'status' => Shipment::STATUS_IN_TRANSIT,
        ]);

        $this->actingAs($this->operator)
            ->get(route('tracking.map'))
            ->assertStatus(200)
            ->assertSee('globalTrackingMap')
            ->assertSee('World View')
            ->assertSee('Fit All Routes')
            ->assertSee('CT-MAP-001');
    }
}
