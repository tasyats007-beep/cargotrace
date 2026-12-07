<?php

namespace App\Services;

use App\Models\Location;
use App\Models\Shipment;
use App\Models\ShipmentItem;
use App\Models\TrackingEvent;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ShipmentService
{
    private EtaService $etaService;
    private AuditService $auditService;
    private NotificationService $notificationService;

    public function __construct(
        EtaService $etaService,
        AuditService $auditService,
        NotificationService $notificationService
    ) {
        $this->etaService = $etaService;
        $this->auditService = $auditService;
        $this->notificationService = $notificationService;
    }

    public function generateTrackingNumber(): string
    {
        do {
            $number = 'CT-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));
        } while (Shipment::where('tracking_number', $number)->exists());

        return $number;
    }

    public function create(array $data, ?int $actorId = null): Shipment
    {
        return DB::transaction(function () use ($data, $actorId) {
            $expectedArrival = !empty($data['expected_arrival']) ? Carbon::parse($data['expected_arrival']) : now()->addDays(14);
            $estimatedArrival = !empty($data['estimated_arrival']) ? Carbon::parse($data['estimated_arrival']) : $expectedArrival->copy();

            $shipment = new Shipment([
                'tracking_number' => !empty($data['tracking_number']) ? strtoupper(trim($data['tracking_number'])) : $this->generateTrackingNumber(),
                'customer_id' => $data['customer_id'],
                'carrier_id' => $data['carrier_id'],
                'origin_id' => $data['origin_id'],
                'destination_id' => $data['destination_id'],
                'weight' => $data['weight'] ?? 0,
                'cargo_type' => $data['cargo_type'] ?? 'General Cargo',
                'volume_cbm' => $data['volume_cbm'] ?? null,
                'status' => Shipment::STATUS_CREATED,
                'expected_departure' => !empty($data['expected_departure']) ? Carbon::parse($data['expected_departure']) : now()->addDay(),
                'expected_arrival' => $expectedArrival,
                'estimated_arrival' => $estimatedArrival,
                'eta' => $estimatedArrival,
            ]);

            $this->etaService->evaluate($shipment, $data['delay_reason'] ?? null);
            $shipment->save();

            if (!empty($data['items']) && is_array($data['items'])) {
                foreach ($data['items'] as $item) {
                    if (empty($item['name'])) {
                        continue;
                    }
                    ShipmentItem::create([
                        'shipment_id' => $shipment->id,
                        'name' => $item['name'],
                        'sku' => $item['sku'] ?? null,
                        'quantity' => (int) ($item['quantity'] ?? 1),
                        'weight_kg' => (float) ($item['weight_kg'] ?? 0),
                        'volume_cbm' => $item['volume_cbm'] ?? null,
                        'notes' => $item['notes'] ?? null,
                    ]);
                }
            }

            $origin = Location::find($shipment->origin_id);
            TrackingEvent::create([
                'shipment_id' => $shipment->id,
                'status' => Shipment::STATUS_CREATED,
                'location_id' => $origin ? $origin->id : null,
                'location_name' => $origin ? $origin->name : null,
                'latitude' => $origin ? $origin->latitude : null,
                'longitude' => $origin ? $origin->longitude : null,
                'created_by' => $actorId,
                'event_at' => now(),
                'note' => 'Shipment record created and registered in CargoTrace.',
                'is_exception' => false,
            ]);

            $this->auditService->log(
                'shipment_created',
                'Shipment',
                $shipment->id,
                "Created shipment {$shipment->tracking_number}",
                ['tracking_number' => $shipment->tracking_number],
                $actorId
            );

            $this->notificationService->notifyShipmentStakeholders(
                $shipment,
                "New Shipment Created: {$shipment->tracking_number}",
                "Your shipment from " . optional($origin)->name . " has been registered.",
                'info',
                $actorId
            );

            return $shipment;
        });
    }

    public function update(Shipment $shipment, array $data, ?int $actorId = null): Shipment
    {
        return DB::transaction(function () use ($shipment, $data, $actorId) {
            $shipment->fill([
                'customer_id' => $data['customer_id'] ?? $shipment->customer_id,
                'carrier_id' => $data['carrier_id'] ?? $shipment->carrier_id,
                'origin_id' => $data['origin_id'] ?? $shipment->origin_id,
                'destination_id' => $data['destination_id'] ?? $shipment->destination_id,
                'weight' => $data['weight'] ?? $shipment->weight,
                'cargo_type' => $data['cargo_type'] ?? $shipment->cargo_type,
                'volume_cbm' => array_key_exists('volume_cbm', $data) ? $data['volume_cbm'] : $shipment->volume_cbm,
            ]);

            if (!empty($data['expected_departure'])) {
                $shipment->expected_departure = Carbon::parse($data['expected_departure']);
            }
            if (!empty($data['expected_arrival'])) {
                $shipment->expected_arrival = Carbon::parse($data['expected_arrival']);
            }
            if (!empty($data['estimated_arrival'])) {
                $shipment->estimated_arrival = Carbon::parse($data['estimated_arrival']);
                $shipment->eta = $shipment->estimated_arrival;
            }

            $this->etaService->evaluate($shipment, $data['delay_reason'] ?? null);
            $shipment->save();

            $this->auditService->log(
                'shipment_updated',
                'Shipment',
                $shipment->id,
                "Updated shipment {$shipment->tracking_number}",
                ['is_delayed' => $shipment->is_delayed, 'delay_hours' => $shipment->delay_hours],
                $actorId
            );

            return $shipment;
        });
    }
}
