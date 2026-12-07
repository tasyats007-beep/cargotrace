<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\Shipment;
use App\Models\User;

class NotificationService
{
    public function notifyUser(
        int $userId,
        string $title,
        string $body,
        string $type = 'info',
        ?int $shipmentId = null
    ): Notification {
        return Notification::create([
            'user_id' => $userId,
            'shipment_id' => $shipmentId,
            'title' => $title,
            'body' => $body,
            'type' => $type,
            'read' => false,
        ]);
    }

    public function notifyShipmentStakeholders(
        Shipment $shipment,
        string $title,
        string $body,
        string $type = 'info',
        ?int $excludeUserId = null
    ): void {
        $recipientIds = collect([$shipment->customer_id])
            ->merge(User::whereIn('role', [User::ROLE_ADMIN, User::ROLE_OPERATOR])->pluck('id'))
            ->unique()
            ->filter(fn ($id) => $id && $id !== $excludeUserId);

        foreach ($recipientIds as $userId) {
            $this->notifyUser((int) $userId, $title, $body, $type, $shipment->id);
        }
    }
}
