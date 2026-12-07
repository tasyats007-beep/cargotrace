<?php

namespace App\Http\Controllers;

use App\Models\Carrier;
use App\Models\Shipment;
use App\Models\ShipmentException;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $dateFrom = $request->query('date_from');
        $dateTo = $request->query('date_to');

        $shipmentQuery = Shipment::query();
        if ($dateFrom) {
            $shipmentQuery->whereDate('created_at', '>=', $dateFrom);
        }
        if ($dateTo) {
            $shipmentQuery->whereDate('created_at', '<=', $dateTo);
        }

        $totalShipments = (clone $shipmentQuery)->count();
        $deliveredCount = (clone $shipmentQuery)->where('status', Shipment::STATUS_DELIVERED)->count();
        $onTimeDelivered = (clone $shipmentQuery)
            ->where('status', Shipment::STATUS_DELIVERED)
            ->where('is_delayed', false)
            ->count();

        $onTimeRate = $deliveredCount > 0 ? round(($onTimeDelivered / $deliveredCount) * 100, 1) : 100.0;
        $avgDelayHours = round((float) ((clone $shipmentQuery)->where('is_delayed', true)->avg('delay_hours') ?? 0), 1);

        $resolvedExceptions = ShipmentException::where('status', 'resolved')
            ->whereNotNull('handled_at')
            ->when($dateFrom, fn ($q) => $q->whereDate('created_at', '>=', $dateFrom))
            ->when($dateTo, fn ($q) => $q->whereDate('created_at', '<=', $dateTo))
            ->get();

        $avgResolutionHours = $resolvedExceptions->isNotEmpty()
            ? round($resolvedExceptions->avg(fn ($ex) => $ex->created_at->diffInMinutes($ex->handled_at) / 60), 1)
            : 0.0;

        $statusBreakdown = [];
        foreach (Shipment::STATUS_FLOW as $st) {
            $statusBreakdown[$st] = (clone $shipmentQuery)->where('status', $st)->count();
        }

        $carrierBreakdown = Carrier::withCount(['shipments' => function ($q) use ($dateFrom, $dateTo) {
            if ($dateFrom) {
                $q->whereDate('created_at', '>=', $dateFrom);
            }
            if ($dateTo) {
                $q->whereDate('created_at', '<=', $dateTo);
            }
        }])->get();

        return view('reports.index', compact(
            'totalShipments',
            'deliveredCount',
            'onTimeRate',
            'avgDelayHours',
            'avgResolutionHours',
            'statusBreakdown',
            'carrierBreakdown',
            'dateFrom',
            'dateTo'
        ));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $dateFrom = $request->query('date_from');
        $dateTo = $request->query('date_to');

        $shipments = Shipment::with(['customer', 'carrier', 'origin', 'destination'])
            ->when($dateFrom, fn ($q) => $q->whereDate('created_at', '>=', $dateFrom))
            ->when($dateTo, fn ($q) => $q->whereDate('created_at', '<=', $dateTo))
            ->latest()
            ->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="cargotrace-report-' . now()->format('Ymd-His') . '.csv"',
        ];

        return response()->stream(function () use ($shipments) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Tracking Number', 'Customer', 'Carrier', 'Origin', 'Destination', 'Status', 'Delayed', 'Delay Hours', 'Expected Arrival', 'Estimated Arrival']);

            foreach ($shipments as $s) {
                fputcsv($handle, [
                    $s->tracking_number,
                    optional($s->customer)->name,
                    optional($s->carrier)->name,
                    optional($s->origin)->code,
                    optional($s->destination)->code,
                    $s->status,
                    $s->is_delayed ? 'Yes' : 'No',
                    $s->delay_hours,
                    optional($s->expected_arrival)->toDateTimeString(),
                    optional($s->estimated_arrival ?? $s->eta)->toDateTimeString(),
                ]);
            }

            fclose($handle);
        }, 200, $headers);
    }
}
