<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Services\ExceptionService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ExceptionController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $query = ShipmentException::with(['shipment.origin', 'shipment.destination', 'handler']);

        if ($user->isCustomer()) {
            $query->whereHas('shipment', fn ($q) => $q->where('customer_id', $user->id));
        }

        if ($type = $request->query('type')) {
            $query->where('type', $type);
        }
        if ($priority = $request->query('priority')) {
            $query->where('priority', $priority);
        }
        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        $exceptions = $query->latest()->paginate(12)->withQueryString();

        return view('exceptions.index', [
            'exceptions' => $exceptions,
            'types' => ShipmentException::TYPES,
            'priorities' => ShipmentException::PRIORITIES,
            'statuses' => ShipmentException::STATUSES,
        ]);
    }

    public function store(Request $request, Shipment $shipment, ExceptionService $exceptionService)
    {
        if ($request->user()->isCustomer()) {
            abort(403, 'Customers cannot create exception records.');
        }

        $validated = $request->validate([
            'type' => ['required', Rule::in(array_keys(ShipmentException::TYPES))],
            'priority' => ['required', Rule::in(ShipmentException::PRIORITIES)],
            'description' => ['required', 'string', 'max:255'],
            'estimated_arrival' => ['nullable', 'date'],
        ]);

        $exceptionService->create($shipment, $validated, $request->user()->id);

        return redirect()
            ->back()
            ->with('success', 'Exception reported and stakeholders notified.');
    }

    public function updateStatus(Request $request, ShipmentException $exception, ExceptionService $exceptionService)
    {
        if ($request->user()->isCustomer()) {
            abort(403, 'Customers cannot update exception status.');
        }

        $validated = $request->validate([
            'status' => ['required', Rule::in(ShipmentException::STATUSES)],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $exceptionService->updateStatus(
            $exception,
            $validated['status'],
            $validated['description'] ?? null,
            $request->user()->id
        );

        return redirect()
            ->back()
            ->with('success', 'Exception status updated to ' . strtoupper(str_replace('_', ' ', $validated['status'])) . '.');
    }
}
