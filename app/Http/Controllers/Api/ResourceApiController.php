<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Services\ExceptionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ResourceApiController extends Controller
{
    public function carriers(): JsonResponse
    {
        return response()->json(['data' => Carrier::orderBy('name')->get()]);
    }

    public function storeCarrier(Request $request): JsonResponse
    {
        if (!$request->user()->isAdmin()) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'code' => ['required', 'string', 'max:20', 'unique:carriers,code'],
            'service_type' => ['required', Rule::in(['sea', 'air', 'land'])],
            'contact_email' => ['nullable', 'email'],
        ]);

        $carrier = Carrier::create($validated + ['code' => strtoupper($validated['code'])]);
        return response()->json(['message' => 'Carrier created.', 'data' => $carrier], 201);
    }

    public function locations(): JsonResponse
    {
        return response()->json(['data' => Location::orderBy('name')->get()]);
    }

    public function storeLocation(Request $request): JsonResponse
    {
        if (!$request->user()->isAdmin()) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'city' => ['required', 'string', 'max:100'],
            'country' => ['required', 'string', 'max:100'],
            'code' => ['required', 'string', 'max:20', 'unique:locations,code'],
            'type' => ['required', Rule::in(['origin', 'destination'])],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
        ]);

        $location = Location::create($validated + ['code' => strtoupper($validated['code'])]);
        return response()->json(['message' => 'Location created.', 'data' => $location], 201);
    }

    public function exceptions(Request $request, Shipment $shipment): JsonResponse
    {
        if ($request->user()->isCustomer() && $shipment->customer_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        return response()->json(['data' => $shipment->exceptions()->get()]);
    }

    public function storeException(Request $request, Shipment $shipment, ExceptionService $exceptionService): JsonResponse
    {
        if ($request->user()->isCustomer()) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $validated = $request->validate([
            'type' => ['required', Rule::in(array_keys(ShipmentException::TYPES))],
            'priority' => ['required', Rule::in(ShipmentException::PRIORITIES)],
            'description' => ['required', 'string', 'max:255'],
            'estimated_arrival' => ['nullable', 'date'],
        ]);

        $exception = $exceptionService->create($shipment, $validated, $request->user()->id);
        return response()->json(['message' => 'Exception created.', 'data' => $exception], 201);
    }

    public function updateException(Request $request, ShipmentException $exception, ExceptionService $exceptionService): JsonResponse
    {
        if ($request->user()->isCustomer()) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $validated = $request->validate([
            'status' => ['required', Rule::in(ShipmentException::STATUSES)],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $updated = $exceptionService->updateStatus($exception, $validated['status'], $validated['description'] ?? null, $request->user()->id);
        return response()->json(['message' => 'Exception updated.', 'data' => $updated]);
    }
}
