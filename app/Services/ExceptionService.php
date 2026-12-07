<?php

namespace App\Services;

use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\TrackingEvent;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ExceptionService
{
    private AuditService $auditService;
    private NotificationService $notificationService;
    private EtaService $etaService;

    public function __construct(
        AuditService $auditService,
        NotificationService $notificationService,
        EtaService $etaService
    ) {
        $this->auditService = $auditService;
        $this->notificationService = $notificationService;
        $this->etaService = $etaService;
    }

    public function create(Shipment $shipment, array $data, ?int $actorId = null): ShipmentException
    {
        return DB::transaction(function () use ($shipment, $data, $actorId) {
            $exception = ShipmentException::create([
                'shipment_id' => $shipment->id,
                'type' => $data['type'],
                'priority' => $data['priority'] ?? 'medium',
                'status' => 'open',
                'description' => $data['description'] ?? null,
            ]);

            $latestEvent = $shipment->trackingEvents()->reorder('event_at', 'desc')->first();
            $eventAt = now();
            if ($latestEvent && $eventAt->lt($latestEvent->event_at)) {
                $eventAt = $latestEvent->event_at->copy()->addMinute();
            }

            TrackingEvent::create([
                'shipment_id' => $shipment->id,
                'status' => $shipment->status,
                'location_id' => $latestEvent ? $latestEvent->location_id : $shipment->origin_id,
                'location_name' => $latestEvent ? $latestEvent->location_name : optional($shipment->origin)->name,
                'latitude' => $latestEvent ? $latestEvent->latitude : optional($shipment->origin)->latitude,
                'longitude' => $latestEvent ? $latestEvent->longitude : optional($shipment->origin)->longitude,
                'created_by' => $actorId,
                'event_at' => $eventAt,
                'note' => '[EXCEPTION: ' . $exception->typeLabel() . '] ' . ($exception->description ?? 'Issue reported.'),
                'is_exception' => true,
            ]);

            if (!empty($data['estimated_arrival'])) {
                $shipment->estimated_arrival = Carbon::parse($data['estimated_arrival']);
                $shipment->eta = $shipment->estimated_arrival;
                $this->etaService->evaluate($shipment, $exception->typeLabel() . ': ' . ($exception->description ?? ''));
                $shipment->save();
            }

            $this->auditService->log(
                'exception_created',
                'ShipmentException',
                $exception->id,
                "Reported {$exception->typeLabel()} ({$exception->priority}) for {$shipment->tracking_number}",
                ['shipment_id' => $shipment->id, 'type' => $exception->type, 'priority' => $exception->priority],
                $actorId
            );

            $this->notificationService->notifyShipmentStakeholders(
                $shipment,
                "Exception Alert: {$shipment->tracking_number}",
                "{$exception->typeLabel()} ({$exception->priority} priority): " . ($exception->description ?? 'Attention required.'),
                $exception->priority === 'high' ? 'danger' : 'warning',
                $actorId
            );

            return $exception;
        });
    }

    public function updateStatus(ShipmentException $exception, string $status, ?string $description = null, ?int $actorId = null): ShipmentException
    {
        return DB::transaction(function () use ($exception, $status, $description, $actorId) {
            $oldStatus = $exception->status;
            $exception->status = $status;

            if ($description !== null && $description !== '') {
                $exception->description = $description;
            }

            if ($status === 'resolved') {
                $exception->handled_at = now();
                $exception->handled_by = $actorId;
            } elseif (!$exception->handled_by && $actorId) {
                $exception->handled_by = $actorId;
            }

            $exception->save();

            $this->auditService->log(
                'exception_updated',
                'ShipmentException',
                $exception->id,
                "Updated exception #{$exception->id} status from {$oldStatus} to {$status}",
                ['shipment_id' => $exception->shipment_id, 'old_status' => $oldStatus, 'new_status' => $status],
                $actorId
            );

            $shipment = $exception->shipment;
            if ($shipment) {
                $this->notificationService->notifyShipmentStakeholders(
                    $shipment,
                    "Exception " . ucwords(str_replace('_', ' ', $status)) . ": {$shipment->tracking_number}",
                    "{$exception->typeLabel()} is now " . strtoupper(str_replace('_', ' ', $status)) . ".",
                    $status === 'resolved' ? 'success' : 'info',
                    $actorId
                );
            }

            return $exception;
        });
    }
}
