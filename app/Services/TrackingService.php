<?php

namespace App\Services;

use App\Models\Location;
use App\Models\Shipment;
use App\Models\TrackingEvent;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TrackingService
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

    /**
     * Add a tracking event and validate strict shipment status transitions & chronology.
     */
    public function addEvent(Shipment $shipment, array $data, ?int $actorId = null): TrackingEvent
    {
        $newStatus = $data['status'];
        if (!Shipment::canTransition($shipment->status, $newStatus)) {
            throw ValidationException::withMessages([
                'status' => "Invalid status transition from '{$shipment->status}' to '{$newStatus}'. Required sequence: Created -> Booked -> Picked Up -> In Transit -> Delivered.",
            ]);
        }

        $eventAt = isset($data['event_at']) ? Carbon::parse($data['event_at']) : now();
        $latestEvent = $shipment->trackingEvents()->reorder('event_at', 'desc')->orderBy('id', 'desc')->first();

        if ($latestEvent && $eventAt->lt($latestEvent->event_at)) {
            throw ValidationException::withMessages([
                'event_at' => 'Tracking event timestamp cannot be earlier than the previous event (' . $latestEvent->event_at->format('Y-m-d H:i') . ').',
            ]);
        }

        return DB::transaction(function () use ($shipment, $data, $newStatus, $eventAt, $actorId) {
            $location = !empty($data['location_id']) ? Location::find($data['location_id']) : null;

            $event = TrackingEvent::create([
                'shipment_id' => $shipment->id,
                'status' => $newStatus,
                'location_id' => $location ? $location->id : null,
                'location_name' => $data['location_name'] ?? ($location ? $location->name : null),
                'latitude' => $data['latitude'] ?? ($location ? $location->latitude : null),
                'longitude' => $data['longitude'] ?? ($location ? $location->longitude : null),
                'created_by' => $actorId,
                'event_at' => $eventAt,
                'note' => $data['note'] ?? null,
                'is_exception' => (bool) ($data['is_exception'] ?? false),
            ]);

            $oldStatus = $shipment->status;
            $shipment->status = $newStatus;

            if ($newStatus === Shipment::STATUS_DELIVERED && !$shipment->delivered_at) {
                $shipment->delivered_at = $eventAt;
            }

            if (!empty($data['estimated_arrival'])) {
                $shipment->estimated_arrival = Carbon::parse($data['estimated_arrival']);
                $shipment->eta = $shipment->estimated_arrival;
            }

            $wasDelayed = $shipment->is_delayed;
            $this->etaService->evaluate($shipment, $data['delay_reason'] ?? null);
            $shipment->save();

            $this->auditService->log(
                'tracking_event_added',
                'Shipment',
                $shipment->id,
                "Added tracking event '{$newStatus}' for {$shipment->tracking_number}" . ($oldStatus !== $newStatus ? " (status changed from {$oldStatus} to {$newStatus})" : ''),
                ['event_id' => $event->id, 'old_status' => $oldStatus, 'new_status' => $newStatus],
                $actorId
            );

            $statusLabel = ucwords(str_replace('_', ' ', $newStatus));
            $this->notificationService->notifyShipmentStakeholders(
                $shipment,
                "Shipment {$shipment->tracking_number}: {$statusLabel}",
                $data['note'] ?? "Status updated to {$statusLabel} at " . ($event->location_name ?? 'Transit Point'),
                $newStatus === Shipment::STATUS_DELIVERED ? 'success' : 'info',
                $actorId
            );

            if (!$wasDelayed && $shipment->is_delayed) {
                $this->notificationService->notifyShipmentStakeholders(
                    $shipment,
                    "Delay Alert: {$shipment->tracking_number}",
                    "Shipment is delayed by {$shipment->delay_hours} hours. {$shipment->delay_reason}",
                    'warning',
                    $actorId
                );
            }

            return $event;
        });
    }
}
