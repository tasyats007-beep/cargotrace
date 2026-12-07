<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use App\Services\AuditService;
use App\Services\ShipmentService;
use App\Services\TrackingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ShipmentApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $query = Shipment::with(['customer:id,name,email', 'carrier:id,name,code', 'origin:id,name,code', 'destination:id,name,code']);

        if ($user->isCustomer()) {
            $query->where('customer_id', $user->id);
        }

        if ($search = trim((string) $request->query('search', ''))) {
            $query->where('tracking_number', 'like', "%{$search}%");
        }
        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }
        if ($carrierId = $request->query('carrier_id')) {
            $query->where('carrier_id', $carrierId);
        }

        return response()->json($query->latest()->paginate(15));
    }

    public function store(Request $request, ShipmentService $shipmentService): JsonResponse
    {
        if ($request->user()->isCustomer()) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $validated = $request->validate([
            'tracking_number' => ['nullable', 'string', 'max:50', 'unique:shipments,tracking_number'],
            'customer_id' => ['required', 'exists:users,id'],
            'carrier_id' => ['required', 'exists:carriers,id'],
            'origin_id' => ['required', 'exists:locations,id'],
            'destination_id' => ['required', 'exists:locations,id', 'different:origin_id'],
            'cargo_type' => ['required', 'string', 'max:150'],
            'weight' => ['required', 'numeric', 'min:0.1'],
            'volume_cbm' => ['nullable', 'numeric', 'min:0'],
            'expected_departure' => ['required', 'date'],
            'expected_arrival' => ['required', 'date', 'after:expected_departure'],
            'estimated_arrival' => ['nullable', 'date'],
            'items' => ['nullable', 'array'],
        ]);

        $shipment = $shipmentService->create($validated, $request->user()->id);

        return response()->json([
            'message' => 'Shipment created.',
            'data' => $shipment->load(['origin', 'destination', 'carrier', 'items']),
        ], 201);
    }

    public function show(Request $request, Shipment $shipment): JsonResponse
    {
        if ($request->user()->isCustomer() && $shipment->customer_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        return response()->json([
            'data' => $shipment->load(['customer:id,name,email', 'carrier', 'origin', 'destination', 'items', 'trackingEvents', 'exceptions']),
        ]);
    }

    public function update(Request $request, Shipment $shipment, ShipmentService $shipmentService): JsonResponse
    {
        if ($request->user()->isCustomer()) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $validated = $request->validate([
            'customer_id' => ['sometimes', 'exists:users,id'],
            'carrier_id' => ['sometimes', 'exists:carriers,id'],
            'origin_id' => ['sometimes', 'exists:locations,id'],
            'destination_id' => ['sometimes', 'exists:locations,id'],
            'cargo_type' => ['sometimes', 'string', 'max:150'],
            'weight' => ['sometimes', 'numeric', 'min:0.1'],
            'expected_departure' => ['sometimes', 'date'],
            'expected_arrival' => ['sometimes', 'date'],
            'estimated_arrival' => ['nullable', 'date'],
            'delay_reason' => ['nullable', 'string', 'max:255'],
        ]);

        $updated = $shipmentService->update($shipment, $validated, $request->user()->id);

        return response()->json(['message' => 'Shipment updated.', 'data' => $updated]);
    }

    public function destroy(Request $request, Shipment $shipment, AuditService $auditService): JsonResponse
    {
        if (!$request->user()->isAdmin()) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $id = $shipment->id;
        $num = $shipment->tracking_number;
        $shipment->delete();
        $auditService->log('api_shipment_deleted', 'Shipment', $id, "Deleted shipment {$num} via API", [], $request->user()->id);

        return response()->json(['message' => 'Shipment deleted.']);
    }

    public function tracking(Request $request, Shipment $shipment): JsonResponse
    {
        if ($request->user()->isCustomer() && $shipment->customer_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        return response()->json([
            'tracking_number' => $shipment->tracking_number,
            'current_status' => $shipment->status,
            'events' => $shipment->trackingEvents()->with('location')->get(),
        ]);
    }

    public function storeTracking(Request $request, Shipment $shipment, TrackingService $trackingService): JsonResponse
    {
        if ($request->user()->isCustomer()) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $validated = $request->validate([
            'status' => ['required', Rule::in(Shipment::STATUS_FLOW)],
            'location_id' => ['nullable', 'exists:locations,id'],
            'location_name' => ['nullable', 'string', 'max:150'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'event_at' => ['required', 'date'],
            'note' => ['required', 'string', 'max:255'],
            'estimated_arrival' => ['nullable', 'date'],
        ]);

        $event = $trackingService->addEvent($shipment, $validated, $request->user()->id);

        return response()->json([
            'message' => 'Tracking event added.',
            'data' => $event,
        ], 201);
    }
}
