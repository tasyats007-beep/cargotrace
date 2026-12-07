@extends('layouts.app')

@section('title', 'Reports & Analytics')
@section('header', 'Reports & Operational Analytics')

@section('content')
<div class="bg-white rounded-2xl p-5 border border-ice-200 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
    <form method="GET" action="{{ route('reports.index') }}" class="flex flex-wrap items-center gap-3 text-sm">
        <div>
            <label class="text-xs text-slate-500 mr-1">From:</label>
            <input type="date" name="date_from" value="{{ $dateFrom }}" class="px-3 py-1.5 rounded-xl border border-ice-200 bg-ice-50 text-xs">
        </div>
        <div>
            <label class="text-xs text-slate-500 mr-1">To:</label>
            <input type="date" name="date_to" value="{{ $dateTo }}" class="px-3 py-1.5 rounded-xl border border-ice-200 bg-ice-50 text-xs">
        </div>
        <button type="submit" class="px-4 py-2 rounded-xl bg-royal-600 text-white text-xs font-semibold">Apply Period</button>
        <a href="{{ route('reports.index') }}" class="px-3 py-2 rounded-xl border border-ice-200 text-xs text-slate-600">Reset</a>
    </form>

    <a href="{{ route('reports.export', ['date_from' => $dateFrom, 'date_to' => $dateTo]) }}"
       class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-sm">
        Export CSV Report
    </a>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="bg-white rounded-2xl p-5 border border-ice-200 shadow-sm">
        <p class="text-xs font-semibold uppercase text-slate-400">Shipments in Period</p>
        <p class="text-3xl font-extrabold text-navy-900 mt-2">{{ $totalShipments }}</p>
    </div>
    <div class="bg-white rounded-2xl p-5 border border-ice-200 shadow-sm">
        <p class="text-xs font-semibold uppercase text-emerald-600">On-Time Delivery Rate</p>
        <p class="text-3xl font-extrabold text-emerald-700 mt-2">{{ $onTimeRate }}%</p>
        <p class="text-xs text-slate-500 mt-1">{{ $deliveredCount }} delivered</p>
    </div>
    <div class="bg-white rounded-2xl p-5 border border-ice-200 shadow-sm">
        <p class="text-xs font-semibold uppercase text-amber-600">Avg Delay Duration</p>
        <p class="text-3xl font-extrabold text-amber-600 mt-2">{{ $avgDelayHours }}h</p>
    </div>
    <div class="bg-white rounded-2xl p-5 border border-ice-200 shadow-sm">
        <p class="text-xs font-semibold uppercase text-royal-600">Avg Exception Resolution</p>
        <p class="text-3xl font-extrabold text-navy-900 mt-2">{{ $avgResolutionHours }}h</p>
    </div>
</div>

<div class="grid lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-2xl p-6 border border-ice-200 shadow-sm">
        <h3 class="font-bold text-navy-900 mb-4">Shipments by Status</h3>
        <div class="h-64"><canvas id="reportStatusChart"></canvas></div>
    </div>

    <div class="bg-white rounded-2xl p-6 border border-ice-200 shadow-sm">
        <h3 class="font-bold text-navy-900 mb-4">Shipments by Carrier</h3>
        <div class="h-64"><canvas id="reportCarrierChart"></canvas></div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    new Chart(document.getElementById('reportStatusChart'), {
        type: 'bar',
        data: {
            labels: ['Created', 'Booked', 'Picked Up', 'In Transit', 'Delivered'],
            datasets: [{
                label: 'Shipments',
                data: [
                    {{ $statusBreakdown['created'] ?? 0 }},
                    {{ $statusBreakdown['booked'] ?? 0 }},
                    {{ $statusBreakdown['picked_up'] ?? 0 }},
                    {{ $statusBreakdown['in_transit'] ?? 0 }},
                    {{ $statusBreakdown['delivered'] ?? 0 }}
                ],
                backgroundColor: ['#94A3B8', '#6366F1', '#0EA5E9', '#2563EB', '#10B981'],
                borderRadius: 8
            }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
    });

    new Chart(document.getElementById('reportCarrierChart'), {
        type: 'bar',
        data: {
            labels: @json($carrierBreakdown->pluck('name')),
            datasets: [{
                label: 'Shipments',
                data: @json($carrierBreakdown->pluck('shipments_count')),
                backgroundColor: '#132B52',
                borderRadius: 8
            }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
    });
});
</script>
@endpush
