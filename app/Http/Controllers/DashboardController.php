<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Notification;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Services\EtaService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request, EtaService $etaService)
    {
        $user = $request->user();

        if ($user->isCustomer()) {
            $myShipmentsQuery = Shipment::with(['origin', 'destination', 'carrier', 'latestTrackingEvent'])
                ->where('customer_id', $user->id);

            $shipments = (clone $myShipmentsQuery)->latest()->paginate(10);
            $stats = [
                'total' => (clone $myShipmentsQuery)->count(),
                'in_transit' => (clone $myShipmentsQuery)->where('status', Shipment::STATUS_IN_TRANSIT)->count(),
                'delivered' => (clone $myShipmentsQuery)->where('status', Shipment::STATUS_DELIVERED)->count(),
                'delayed' => (clone $myShipmentsQuery)->where('is_delayed', true)->count(),
            ];

            $notifications = Notification::where('user_id', $user->id)
                ->latest()
                ->limit(5)
                ->get();

            return view('dashboard-customer', compact('shipments', 'stats', 'notifications'));
        }

        $stats = [
            'total' => Shipment::count(),
            'in_transit' => Shipment::where('status', Shipment::STATUS_IN_TRANSIT)->count(),
            'delivered' => Shipment::where('status', Shipment::STATUS_DELIVERED)->count(),
            'delayed' => Shipment::where('is_delayed', true)->count(),
            'open_exceptions' => ShipmentException::whereIn('status', ['open', 'in_progress'])->count(),
        ];

        $statusCounts = [];
        foreach (Shipment::STATUS_FLOW as $status) {
            $statusCounts[$status] = Shipment::where('status', $status)->count();
        }

        $recentShipments = Shipment::with(['customer', 'carrier', 'origin', 'destination'])
            ->latest()
            ->limit(6)
            ->get();

        $attentionShipments = Shipment::with(['customer', 'origin', 'destination', 'exceptions' => function ($q) {
            $q->whereIn('status', ['open', 'in_progress']);
        }])
            ->where(function ($q) {
                $q->where('is_delayed', true)
                  ->orWhereHas('exceptions', fn ($ex) => $ex->whereIn('status', ['open', 'in_progress']));
            })
            ->latest()
            ->limit(6)
            ->get();

        $recentActivities = AuditLog::with('user')
            ->latest()
            ->limit(7)
            ->get();

        $delayThreshold = $etaService->getDelayThresholdHours();

        return view('dashboard', compact(
            'stats',
            'statusCounts',
            'recentShipments',
            'attentionShipments',
            'recentActivities',
            'delayThreshold'
        ));
    }
}
