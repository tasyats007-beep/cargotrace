@extends('layouts.app')

@section('title', 'Operations Dashboard')
@section('header', 'Operations Dashboard')

@section('content')
<!-- KPI Summary Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-4">
    <div class="bg-white rounded-2xl p-5 border border-ice-200 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Shipments</p>
        <p class="text-3xl font-extrabold text-navy-900 mt-2">{{ $stats['total'] }}</p>
        <p class="text-xs text-slate-500 mt-1">All active & completed</p>
    </div>

    <div class="bg-white rounded-2xl p-5 border border-ice-200 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">In Transit</p>
        <p class="text-3xl font-extrabold text-blue-700 mt-2">{{ $stats['in_transit'] }}</p>
        <p class="text-xs text-slate-500 mt-1">Currently on route</p>
    </div>

    <div class="bg-white rounded-2xl p-5 border border-ice-200 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wider text-emerald-600">Delivered</p>
        <p class="text-3xl font-extrabold text-emerald-700 mt-2">{{ $stats['delivered'] }}</p>
        <p class="text-xs text-slate-500 mt-1">Completed deliveries</p>
    </div>

    <div class="bg-white rounded-2xl p-5 border border-ice-200 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wider text-amber-600">Delayed</p>
        <p class="text-3xl font-extrabold text-amber-600 mt-2">{{ $stats['delayed'] }}</p>
        <p class="text-xs text-slate-500 mt-1">Threshold: ≥ {{ $delayThreshold }}h</p>
    </div>

    <div class="bg-white rounded-2xl p-5 border border-ice-200 shadow-sm relative overflow-hidden">
        <p class="text-xs font-semibold uppercase tracking-wider text-red-600">Open Exceptions</p>
        <p class="text-3xl font-extrabold text-red-600 mt-2">{{ $stats['open_exceptions'] }}</p>
        <p class="text-xs text-slate-500 mt-1">Needs follow-up</p>
        <span class="absolute top-3 right-3 w-2.5 h-2.5 rounded-full bg-blush-300"></span>
    </div>
</div>

<!-- Chart + Shipments Needing Attention -->
<div class="grid lg:grid-cols-3 gap-6">
    <div class="bg-white rounded-2xl p-6 border border-ice-200 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-bold text-navy-900">Shipments by Status</h2>
            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-blush-100 text-navy-900 border border-blush-300">Live DB</span>
        </div>
        <div class="h-64 flex items-center justify-center">
            <canvas id="statusChart"></canvas>
        </div>
    </div>

    <div class="lg:col-span-2 bg-white rounded-2xl p-6 border border-ice-200 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="font-bold text-navy-900">Shipments Needing Attention</h2>
                <p class="text-xs text-slate-500">Delayed shipments or active exceptions requiring operator action</p>
            </div>
            <a href="{{ route('exceptions.index') }}" class="text-xs font-semibold text-royal-600 hover:underline">View Exceptions →</a>
        </div>

        @if($attentionShipments->isEmpty())
            <p class="text-sm text-slate-500 py-8 text-center">All shipments are currently on schedule with no open exceptions.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs uppercase text-slate-400 border-b border-ice-200">
                        <tr>
                            <th class="py-2.5 pr-4">Tracking #</th>
                            <th class="py-2.5 pr-4">Route</th>
                            <th class="py-2.5 pr-4">Issue / Delay</th>
                            <th class="py-2.5 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-ice-100">
                        @foreach($attentionShipments as $ship)
                            <tr class="hover:bg-ice-50/70">
                                <td class="py-3 pr-4 font-semibold text-navy-900">
                                    <a href="{{ route('shipments.show', $ship) }}" class="hover:underline">{{ $ship->tracking_number }}</a>
                                    <span class="block text-xs font-normal text-slate-500">{{ optional($ship->customer)->name }}</span>
                                </td>
                                <td class="py-3 pr-4 text-xs text-slate-600">
                                    {{ optional($ship->origin)->code }} → {{ optional($ship->destination)->code }}
                                </td>
                                <td class="py-3 pr-4 space-y-1">
                                    @if($ship->is_delayed)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                            Delayed +{{ $ship->delay_hours }}h
                                        </span>
                                    @endif
                                    @foreach($ship->exceptions as $ex)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold {{ $ex->priority === 'high' ? 'bg-red-50 text-red-700 border-red-200' : 'bg-orange-50 text-orange-700 border-orange-200' }} border">
                                            {{ $ex->typeLabel() }}
                                        </span>
                                    @endforeach
                                </td>
                                <td class="py-3 text-right">
                                    <a href="{{ route('shipments.show', $ship) }}" class="px-3 py-1 rounded-lg bg-royal-600 text-white text-xs font-semibold hover:bg-royal-700">
                                        Inspect
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

<!-- Recent Shipments + Recent Activity -->
<div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-white rounded-2xl p-6 border border-ice-200 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-bold text-navy-900">Recent Shipments</h2>
            <a href="{{ route('shipments.index') }}" class="text-xs font-semibold text-royal-600 hover:underline">All Shipments →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs uppercase text-slate-400 border-b border-ice-200">
                    <tr>
                        <th class="py-2.5 pr-3">Tracking #</th>
                        <th class="py-2.5 pr-3">Customer</th>
                        <th class="py-2.5 pr-3">Carrier</th>
                        <th class="py-2.5 pr-3">Status</th>
                        <th class="py-2.5">ETA</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ice-100">
                    @foreach($recentShipments as $ship)
                        <tr class="hover:bg-ice-50/70">
                            <td class="py-3 pr-3 font-semibold text-navy-900">
                                <a href="{{ route('shipments.show', $ship) }}" class="hover:underline">{{ $ship->tracking_number }}</a>
                            </td>
                            <td class="py-3 pr-3 text-slate-600">{{ optional($ship->customer)->name }}</td>
                            <td class="py-3 pr-3 text-slate-600">{{ optional($ship->carrier)->code }}</td>
                            <td class="py-3 pr-3">@include('partials.status-badge', ['status' => $ship->status])</td>
                            <td class="py-3 text-xs text-slate-500">{{ optional($ship->estimated_arrival ?? $ship->eta)->format('d M Y') ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 border border-ice-200 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-bold text-navy-900">Recent Activity</h2>
            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.audit-logs.index') }}" class="text-xs font-semibold text-royal-600 hover:underline">Audit Logs →</a>
            @endif
        </div>
        <ul class="space-y-3 text-xs">
            @forelse($recentActivities as $log)
                <li class="p-3 rounded-xl bg-ice-50 border border-ice-100">
                    <div class="flex items-center justify-between font-semibold text-navy-900">
                        <span>{{ ucwords(str_replace('_', ' ', $log->action)) }}</span>
                        <span class="text-slate-400 font-normal">{{ $log->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="text-slate-600 mt-1">{{ $log->description ?? ($log->model . ' #' . $log->model_id) }}</p>
                    <p class="text-slate-400 mt-0.5">By {{ optional($log->user)->name ?? 'System' }}</p>
                </li>
            @empty
                <li class="text-slate-500">No recent activity logged yet.</li>
            @endforelse
        </ul>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('statusChart');
    if (!ctx) return;
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Created', 'Booked', 'Picked Up', 'In Transit', 'Delivered'],
            datasets: [{
                data: [
                    {{ $statusCounts['created'] ?? 0 }},
                    {{ $statusCounts['booked'] ?? 0 }},
                    {{ $statusCounts['picked_up'] ?? 0 }},
                    {{ $statusCounts['in_transit'] ?? 0 }},
                    {{ $statusCounts['delivered'] ?? 0 }}
                ],
                backgroundColor: ['#94A3B8', '#6366F1', '#0EA5E9', '#2563EB', '#10B981'],
                borderWidth: 2,
                borderColor: '#FFFFFF'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 11 } } }
            }
        }
    });
});
</script>
@endpush
