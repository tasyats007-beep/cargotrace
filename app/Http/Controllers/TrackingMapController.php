<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use Illuminate\Http\Request;

class TrackingMapController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $query = Shipment::with(['origin', 'destination', 'carrier', 'customer', 'trackingEvents']);

        if ($user->isCustomer()) {
            $query->where('customer_id', $user->id);
        }

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        if ($search = trim((string) $request->query('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('tracking_number', 'like', "%{$search}%")
                  ->orWhere('cargo_type', 'like', "%{$search}%");
            });
        }

        $shipments = $query->latest()->get();

        $mapShipments = $shipments->map(function (Shipment $s) {
            $events = $s->trackingEvents;
            $latest = $events->last();

            $waypoints = $events->filter(fn ($ev) => $ev->latitude !== null && $ev->longitude !== null)
                ->map(fn ($ev) => [
                    'status' => ucwords(str_replace('_', ' ', $ev->status)),
                    'location_name' => $ev->location_name ?? 'Transit Checkpoint',
                    'lat' => (float) $ev->latitude,
                    'lng' => (float) $ev->longitude,
                    'event_at' => $ev->event_at->format('d M Y, H:i'),
                    'note' => $ev->note,
                    'is_exception' => (bool) $ev->is_exception,
                ])
                ->values();

            $originLat = optional($s->origin)->latitude ? (float) $s->origin->latitude : null;
            $originLng = optional($s->origin)->longitude ? (float) $s->origin->longitude : null;
            $destLat = optional($s->destination)->latitude ? (float) $s->destination->latitude : null;
            $destLng = optional($s->destination)->longitude ? (float) $s->destination->longitude : null;

            return [
                'id' => $s->id,
                'tracking_number' => $s->tracking_number,
                'status' => $s->status,
                'status_label' => $s->statusLabel(),
                'cargo_type' => $s->cargo_type,
                'is_delayed' => (bool) $s->is_delayed,
                'delay_hours' => (int) $s->delay_hours,
                'eta' => optional($s->estimated_arrival ?? $s->eta)->format('d M Y, H:i') ?? '-',
                'carrier' => optional($s->carrier)->name,
                'carrier_code' => optional($s->carrier)->code,
                'origin' => [
                    'name' => optional($s->origin)->name,
                    'code' => optional($s->origin)->code,
                    'lat' => $originLat,
                    'lng' => $originLng,
                ],
                'destination' => [
                    'name' => optional($s->destination)->name,
                    'code' => optional($s->destination)->code,
                    'lat' => $destLat,
                    'lng' => $destLng,
                ],
                'current' => [
                    'name' => $latest ? ($latest->location_name ?? optional($s->origin)->name) : optional($s->origin)->name,
                    'lat' => $latest && $latest->latitude ? (float) $latest->latitude : $originLat,
                    'lng' => $latest && $latest->longitude ? (float) $latest->longitude : $originLng,
                    'event_at' => $latest ? $latest->event_at->format('d M Y, H:i') : '-',
                    'note' => $latest ? $latest->note : 'Registered at origin',
                ],
                'waypoints' => $waypoints,
                'detail_url' => route('shipments.show', $s),
            ];
        })->values();

        return view('tracking.map', [
            'shipments' => $shipments,
            'mapShipments' => $mapShipments,
            'statuses' => Shipment::STATUS_FLOW,
        ]);
    }
}
