<?php

namespace App\Http\Controllers;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\User;
use App\Services\AuditService;
use App\Services\EtaService;
use App\Services\ExternalLogisticsService;
use App\Services\ShipmentService;
use App\Services\TrackingService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ShipmentController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $query = Shipment::with(['customer', 'carrier', 'origin', 'destination']);

        if ($user->isCustomer()) {
            $query->where('customer_id', $user->id);
        }

        if ($search = trim((string) $request->query('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('tracking_number', 'like', "%{$search}%")
                  ->orWhere('cargo_type', 'like', "%{$search}%")
                  ->orWhereHas('customer', fn ($c) => $c->where('name', 'like', "%{$search}%"));
            });
        }

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }
        if ($carrierId = $request->query('carrier_id')) {
            $query->where('carrier_id', $carrierId);
        }
        if ($originId = $request->query('origin_id')) {
            $query->where('origin_id', $originId);
        }
        if ($destinationId = $request->query('destination_id')) {
            $query->where('destination_id', $destinationId);
        }
        if ($dateFrom = $request->query('date_from')) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }
        if ($dateTo = $request->query('date_to')) {
            $query->whereDate('created_at', '<=', $dateTo);
        }
        if ($request->boolean('delayed_only')) {
            $query->where('is_delayed', true);
        }

        $sort = $request->query('sort', 'latest');
        if ($sort === 'eta_asc') {
            $query->orderBy('estimated_arrival', 'asc');
        } else {
            $query->latest();
        }

        $shipments = $query->paginate(10)->withQueryString();

        return view('shipments.index', [
            'shipments' => $shipments,
            'carriers' => Carrier::orderBy('name')->get(),
            'locations' => Location::orderBy('name')->get(),
            'statuses' => Shipment::STATUS_FLOW,
        ]);
    }

    public function create(Request $request)
    {
        if ($request->user()->isCustomer()) {
            abort(403, 'Only administrators or operators can create shipments.');
        }

        return view('shipments.create', [
            'customers' => User::where('role', User::ROLE_CUSTOMER)->orderBy('name')->get(),
            'carriers' => Carrier::where('is_active', true)->orderBy('name')->get(),
            'origins' => Location::orderBy('name')->get(),
            'destinations' => Location::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request, ShipmentService $shipmentService)
    {
        if ($request->user()->isCustomer()) {
            abort(403, 'Only administrators or operators can create shipments.');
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
            'delay_reason' => ['nullable', 'string', 'max:255'],
            'items' => ['nullable', 'array'],
            'items.*.name' => ['nullable', 'string', 'max:150'],
            'items.*.sku' => ['nullable', 'string', 'max:60'],
            'items.*.quantity' => ['nullable', 'integer', 'min:1'],
            'items.*.weight_kg' => ['nullable', 'numeric', 'min:0'],
        ]);

        $shipment = $shipmentService->create($validated, $request->user()->id);

        return redirect()
            ->route('shipments.show', $shipment)
            ->with('success', "Shipment {$shipment->tracking_number} created successfully.");
    }

    public function show(
        Request $request,
        Shipment $shipment,
        EtaService $etaService,
        ExternalLogisticsService $externalService
    ) {
        $user = $request->user();
        if ($user->isCustomer() && $shipment->customer_id !== $user->id) {
            abort(403, 'You are not authorized to view another customer\'s shipment.');
        }

        $shipment->load([
            'customer',
            'carrier',
            'origin',
            'destination',
            'items',
            'trackingEvents.location',
            'trackingEvents.creator',
            'exceptions.handler',
        ]);

        $latestEvent = $shipment->trackingEvents->last();
        $weatherLat = $latestEvent->latitude ?? optional($shipment->destination)->latitude;
        $weatherLng = $latestEvent->longitude ?? optional($shipment->destination)->longitude;
        $weather = ($weatherLat && $weatherLng)
            ? $externalService->getWeather((float) $weatherLat, (float) $weatherLng)
            : ['ok' => false, 'message' => 'No coordinates available.'];

        return view('shipments.show', [
            'shipment' => $shipment,
            'locations' => Location::orderBy('name')->get(),
            'delayThreshold' => $etaService->getDelayThresholdHours(),
            'delaySeverity' => $etaService->getDelaySeverity((int) $shipment->delay_hours),
            'weather' => $weather,
            'allowedNextStatuses' => array_filter([$shipment->status, $shipment->nextStatus()]),
        ]);
    }

    public function edit(Request $request, Shipment $shipment)
    {
        if ($request->user()->isCustomer()) {
            abort(403);
        }

        return view('shipments.edit', [
            'shipment' => $shipment,
            'customers' => User::where('role', User::ROLE_CUSTOMER)->orderBy('name')->get(),
            'carriers' => Carrier::orderBy('name')->get(),
            'locations' => Location::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Shipment $shipment, ShipmentService $shipmentService)
    {
        if ($request->user()->isCustomer()) {
            abort(403);
        }

        $validated = $request->validate([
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
            'delay_reason' => ['nullable', 'string', 'max:255'],
        ]);

        $shipmentService->update($shipment, $validated, $request->user()->id);

        return redirect()
            ->route('shipments.show', $shipment)
            ->with('success', "Shipment {$shipment->tracking_number} updated.");
    }

    public function destroy(Request $request, Shipment $shipment, AuditService $auditService)
    {
        if (!$request->user()->isAdmin()) {
            abort(403, 'Only administrators can delete shipments.');
        }

        $number = $shipment->tracking_number;
        $id = $shipment->id;
        $shipment->delete();

        $auditService->log('shipment_deleted', 'Shipment', $id, "Deleted shipment {$number}", [], $request->user()->id);

        return redirect()->route('shipments.index')->with('success', "Shipment {$number} deleted.");
    }

    public function addTrackingEvent(Request $request, Shipment $shipment, TrackingService $trackingService)
    {
        if ($request->user()->isCustomer()) {
            abort(403, 'Customers cannot modify tracking events.');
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
            'delay_reason' => ['nullable', 'string', 'max:255'],
        ]);

        $trackingService->addEvent($shipment, $validated, $request->user()->id);

        return redirect()
            ->route('shipments.show', $shipment)
            ->with('success', 'Tracking event recorded and timeline updated.');
    }
}
