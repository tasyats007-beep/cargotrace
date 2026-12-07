@extends('layouts.app')

@section('title', $shipment->tracking_number)
@section('header', 'Shipment Detail: ' . $shipment->tracking_number)

@section('content')
@php
    $steps = \App\Models\Shipment::STATUS_FLOW;
    $currentIdx = array_search($shipment->status, $steps, true);
    $latestEvent = $shipment->trackingEvents->last();
@endphp

<!-- Top Summary Card -->
<div class="bg-white rounded-2xl p-6 border border-ice-200 shadow-sm space-y-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-3 flex-wrap">
                <h2 class="text-2xl font-extrabold text-navy-900">{{ $shipment->tracking_number }}</h2>
                @include('partials.status-badge', ['status' => $shipment->status])
                @if($shipment->is_delayed)
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                        Delayed +{{ $shipment->delay_hours }}h ({{ strtoupper($delaySeverity) }})
                    </span>
                @else
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        On Schedule
                    </span>
                @endif
            </div>
            <p class="text-sm text-slate-600 mt-1">
                Customer: <strong class="text-navy-900">{{ optional($shipment->customer)->name }}</strong>
                • Carrier: <strong class="text-navy-900">{{ optional($shipment->carrier)->name }} ({{ optional($shipment->carrier)->code }})</strong>
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('shipments.index') }}" class="px-4 py-2 rounded-xl border border-ice-200 text-xs font-semibold text-navy-900 hover:bg-ice-50">← All Shipments</a>
            @if(!auth()->user()->isCustomer())
                <a href="{{ route('shipments.edit', $shipment) }}" class="px-4 py-2 rounded-xl bg-royal-600 text-white text-xs font-semibold hover:bg-royal-700">Edit Shipment</a>
            @endif
        </div>
    </div>

    <!-- 5-Step Lifecycle Stepper -->
    <div class="bg-ice-50 rounded-2xl p-4 border border-ice-200">
        <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
            @foreach($steps as $idx => $step)
                @php
                    $completed = $currentIdx !== false && $idx <= $currentIdx;
                    $isCurrent = $idx === $currentIdx;
                @endphp
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold shrink-0
                        {{ $isCurrent ? 'bg-royal-600 text-white ring-4 ring-blush-200' : ($completed ? 'bg-emerald-600 text-white' : 'bg-white text-slate-400 border border-ice-200') }}">
                        {{ $idx + 1 }}
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-bold {{ $completed ? 'text-navy-900' : 'text-slate-400' }}">
                            {{ ucwords(str_replace('_', ' ', $step)) }}
                        </p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Key Details Grid -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
        <div class="p-3.5 rounded-xl bg-ice-50 border border-ice-100">
            <p class="text-xs text-slate-500">Origin</p>
            <p class="font-bold text-navy-900">{{ optional($shipment->origin)->name }}</p>
            <p class="text-xs text-slate-500">{{ optional($shipment->origin)->country }}</p>
        </div>
        <div class="p-3.5 rounded-xl bg-ice-50 border border-ice-100">
            <p class="text-xs text-slate-500">Destination</p>
            <p class="font-bold text-navy-900">{{ optional($shipment->destination)->name }}</p>
            <p class="text-xs text-slate-500">{{ optional($shipment->destination)->country }}</p>
        </div>
        <div class="p-3.5 rounded-xl bg-ice-50 border border-ice-100">
            <p class="text-xs text-slate-500">Cargo & Weight</p>
            <p class="font-bold text-navy-900">{{ $shipment->cargo_type }}</p>
            <p class="text-xs text-slate-500">{{ number_format($shipment->weight, 1) }} kg {{ $shipment->volume_cbm ? '• ' . $shipment->volume_cbm . ' CBM' : '' }}</p>
        </div>
        <div class="p-3.5 rounded-xl bg-ice-50 border border-ice-100">
            <p class="text-xs text-slate-500">Last Known Location</p>
            <p class="font-bold text-navy-900">{{ optional($latestEvent)->location_name ?? optional($shipment->origin)->name }}</p>
            <p class="text-xs text-slate-500">{{ $latestEvent ? $latestEvent->event_at->format('d M Y, H:i') : '-' }}</p>
        </div>
    </div>

    <!-- ETA & Delay Rule Card -->
    <div class="rounded-2xl p-4 border {{ $shipment->is_delayed ? 'bg-amber-50/70 border-amber-200' : 'bg-emerald-50/60 border-emerald-200' }} flex flex-col sm:flex-row sm:items-center justify-between gap-4 text-sm">
        <div class="space-y-1">
            <p class="font-bold text-navy-900">ETA & Delay Evaluation (Configured Threshold: {{ $delayThreshold }} hours)</p>
            <p class="text-xs text-slate-700">
                Planned Arrival: <strong>{{ optional($shipment->expected_arrival)->format('d M Y, H:i') ?? '-' }}</strong>
                • Current ETA: <strong>{{ optional($shipment->estimated_arrival ?? $shipment->eta)->format('d M Y, H:i') ?? '-' }}</strong>
                • Computed Delay: <strong>{{ $shipment->delay_hours }} hours</strong>
            </p>
            @if($shipment->delay_reason)
                <p class="text-xs text-amber-800 font-medium">Reason: {{ $shipment->delay_reason }}</p>
            @endif
        </div>
        @if($weather['ok'])
            <div class="bg-white/90 rounded-xl px-4 py-2.5 border border-ice-200 text-xs shrink-0">
                <p class="font-bold text-navy-900">Checkpoint Weather ({{ $weather['source'] }})</p>
                <p class="text-slate-600">{{ $weather['condition'] }} • {{ $weather['temperature_c'] }}°C • Wind {{ $weather['windspeed_kmh'] }} km/h</p>
            </div>
        @else
            <div class="bg-white/80 rounded-xl px-3.5 py-2 border border-ice-200 text-xs text-slate-500 shrink-0">
                Weather API: {{ $weather['message'] }}
            </div>
        @endif
    </div>
</div>

<!-- Map + Timeline -->
<div class="grid lg:grid-cols-2 gap-6">
    <!-- Route Map -->
    <div class="bg-white rounded-2xl p-6 border border-ice-200 shadow-sm flex flex-col">
        <div class="flex items-center justify-between mb-3">
            <div>
                <h3 class="font-bold text-navy-900">Route & Checkpoint Map</h3>
                <p class="text-xs text-slate-500">Demo corridor coordinates plotted from recorded tracking events</p>
            </div>
            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-blush-50 text-navy-900 border border-blush-200">Demo Coordinates</span>
        </div>
        <div id="shipmentMap" class="w-full h-80 rounded-xl border border-ice-200 z-10"></div>
    </div>

    <!-- Tracking Timeline -->
    <div class="bg-white rounded-2xl p-6 border border-ice-200 shadow-sm">
        <h3 class="font-bold text-navy-900 mb-4">Chronological Tracking History</h3>
        <ol class="space-y-4 border-l-2 border-ice-200 ml-2 pl-5 max-h-80 overflow-y-auto pr-2">
            @forelse($shipment->trackingEvents as $event)
                <li class="relative">
                    <span class="w-3 h-3 rounded-full {{ $event->is_exception ? 'bg-red-500 ring-4 ring-red-100' : 'bg-navy-800 ring-4 ring-ice-100' }} absolute -left-[27px] top-1"></span>
                    <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                        <span class="font-bold {{ $event->is_exception ? 'text-red-700' : 'text-navy-900' }}">
                            {{ ucwords(str_replace('_', ' ', $event->status)) }}
                            @if($event->is_exception) • EXCEPTION @endif
                        </span>
                        <span class="text-slate-400">{{ $event->event_at->format('d M Y, H:i') }}</span>
                    </div>
                    <p class="text-xs font-semibold text-slate-700 mt-0.5">{{ $event->location_name ?? 'Transit Checkpoint' }}</p>
                    <p class="text-sm text-slate-600 mt-0.5">{{ $event->note }}</p>
                </li>
            @empty
                <li class="text-sm text-slate-500">No tracking events recorded yet.</li>
            @endforelse
        </ol>
    </div>
</div>

<!-- Operator/Admin Actions: Add Tracking Event + Report Exception -->
@if(!auth()->user()->isCustomer())
<div class="grid lg:grid-cols-2 gap-6">
    <!-- Add Tracking Event -->
    <div class="bg-white rounded-2xl p-6 border border-ice-200 shadow-sm">
        <h3 class="font-bold text-navy-900 mb-1">Record Tracking Event / Advance Status</h3>
        <p class="text-xs text-slate-500 mb-4">Status strictly follows: Created → Booked → Picked Up → In Transit → Delivered.</p>

        <form method="POST" action="{{ route('shipments.tracking.store', $shipment) }}" class="space-y-3 text-sm">
            @csrf
            <div class="grid sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Next / Current Status *</label>
                    <select name="status" required class="w-full px-3 py-2 rounded-xl border border-ice-200 bg-ice-50/50">
                        @foreach($allowedNextStatuses as $st)
                            <option value="{{ $st }}">{{ ucwords(str_replace('_', ' ', $st)) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Event Timestamp *</label>
                    <input type="datetime-local" name="event_at" value="{{ now()->format('Y-m-d\TH:i') }}" required
                           class="w-full px-3 py-2 rounded-xl border border-ice-200 bg-ice-50/50">
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Checkpoint Location</label>
                    <select name="location_id" class="w-full px-3 py-2 rounded-xl border border-ice-200 bg-ice-50/50">
                        <option value="">Custom / Select Port...</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}">{{ $loc->name }} ({{ $loc->code }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Updated ETA (Optional)</label>
                    <input type="datetime-local" name="estimated_arrival"
                           class="w-full px-3 py-2 rounded-xl border border-ice-200 bg-ice-50/50">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-navy-900 mb-1">Event Note *</label>
                <input type="text" name="note" required placeholder="e.g., Departed Singapore hub on vessel..."
                       class="w-full px-3 py-2 rounded-xl border border-ice-200 bg-ice-50/50">
            </div>

            <button type="submit" class="px-5 py-2.5 rounded-xl bg-royal-600 hover:bg-royal-700 text-white text-xs font-semibold">
                Save Tracking Event
            </button>
        </form>
    </div>

    <!-- Report Exception -->
    <div class="bg-white rounded-2xl p-6 border border-ice-200 shadow-sm">
        <h3 class="font-bold text-navy-900 mb-1">Report Shipment Exception</h3>
        <p class="text-xs text-slate-500 mb-4">Logs an exception record, timeline alert, and stakeholder notification.</p>

        <form method="POST" action="{{ route('exceptions.store', $shipment) }}" class="space-y-3 text-sm">
            @csrf
            <div class="grid sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Exception Type *</label>
                    <select name="type" required class="w-full px-3 py-2 rounded-xl border border-ice-200 bg-ice-50/50">
                        @foreach(\App\Models\ShipmentException::TYPES as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Priority *</label>
                    <select name="priority" required class="w-full px-3 py-2 rounded-xl border border-ice-200 bg-ice-50/50">
                        <option value="low">Low</option>
                        <option value="medium" selected>Medium</option>
                        <option value="high">High</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-navy-900 mb-1">New Estimated Arrival (if delayed)</label>
                <input type="datetime-local" name="estimated_arrival"
                       class="w-full px-3 py-2 rounded-xl border border-ice-200 bg-ice-50/50">
            </div>

            <div>
                <label class="block text-xs font-semibold text-navy-900 mb-1">Description *</label>
                <input type="text" name="description" required placeholder="Describe the issue..."
                       class="w-full px-3 py-2 rounded-xl border border-ice-200 bg-ice-50/50">
            </div>

            <button type="submit" class="px-5 py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-semibold">
                Report Exception
            </button>
        </form>
    </div>
</div>
@endif

<!-- Cargo Items + Exceptions Table -->
<div class="grid lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-2xl p-6 border border-ice-200 shadow-sm">
        <h3 class="font-bold text-navy-900 mb-3">Cargo Items</h3>
        <table class="w-full text-sm text-left">
            <thead class="text-xs uppercase text-slate-400 border-b border-ice-200">
                <tr>
                    <th class="py-2">Item</th>
                    <th class="py-2">SKU</th>
                    <th class="py-2">Qty</th>
                    <th class="py-2 text-right">Weight</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-ice-100">
                @forelse($shipment->items as $item)
                    <tr>
                        <td class="py-2.5 font-medium text-navy-900">{{ $item->name }}</td>
                        <td class="py-2.5 text-xs text-slate-500">{{ $item->sku ?? '-' }}</td>
                        <td class="py-2.5">{{ $item->quantity }}</td>
                        <td class="py-2.5 text-right">{{ number_format($item->weight_kg, 1) }} kg</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="py-4 text-center text-slate-500 text-xs">No itemized manifest recorded.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="bg-white rounded-2xl p-6 border border-ice-200 shadow-sm">
        <h3 class="font-bold text-navy-900 mb-3">Exceptions History</h3>
        <div class="space-y-3">
            @forelse($shipment->exceptions as $ex)
                <div class="p-3.5 rounded-xl border {{ $ex->priority === 'high' ? 'bg-red-50 border-red-200' : 'bg-ice-50 border-ice-200' }} text-xs">
                    <div class="flex items-center justify-between font-bold">
                        <span class="text-navy-900">{{ $ex->typeLabel() }} ({{ strtoupper($ex->priority) }})</span>
                        <span class="uppercase px-2 py-0.5 rounded-full bg-white border border-ice-200">{{ str_replace('_', ' ', $ex->status) }}</span>
                    </div>
                    <p class="text-slate-700 mt-1">{{ $ex->description }}</p>
                    <p class="text-slate-400 mt-1">Detected: {{ $ex->created_at->format('d M Y, H:i') }}</p>
                </div>
            @empty
                <p class="text-sm text-slate-500">No exceptions recorded for this shipment.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const mapEl = document.getElementById('shipmentMap');
    if (!mapEl || typeof L === 'undefined') return;

    const points = [];
    @if(optional($shipment->origin)->latitude && optional($shipment->origin)->longitude)
        points.push({
            lat: {{ $shipment->origin->latitude }},
            lng: {{ $shipment->origin->longitude }},
            label: "Origin: {{ addslashes($shipment->origin->name) }}",
            color: '#0D1E3A'
        });
    @endif

    @foreach($shipment->trackingEvents as $ev)
        @if($ev->latitude && $ev->longitude)
            points.push({
                lat: {{ $ev->latitude }},
                lng: {{ $ev->longitude }},
                label: "{{ ucwords(str_replace('_', ' ', $ev->status)) }} — {{ addslashes($ev->location_name ?? '') }} ({{ $ev->event_at->format('d M H:i') }})",
                color: "{{ $ev->is_exception ? '#DC2626' : '#2563EB' }}"
            });
        @endif
    @endforeach

    @if(optional($shipment->destination)->latitude && optional($shipment->destination)->longitude)
        points.push({
            lat: {{ $shipment->destination->latitude }},
            lng: {{ $shipment->destination->longitude }},
            label: "Destination: {{ addslashes($shipment->destination->name) }}",
            color: '#10B981'
        });
    @endif

    const map = L.map('shipmentMap').setView(points.length ? [points[0].lat, points[0].lng] : [15, 60], 3);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    if (points.length > 0) {
        const latLngs = points.map(p => [p.lat, p.lng]);
        points.forEach(p => {
            L.circleMarker([p.lat, p.lng], {
                radius: 7,
                fillColor: p.color,
                color: '#FFFFFF',
                weight: 2,
                fillOpacity: 0.95
            }).addTo(map).bindPopup(p.label);
        });
        L.polyline(latLngs, { color: '#1D3C6E', weight: 2.5, dashArray: '6 6' }).addTo(map);
        map.fitBounds(latLngs, { padding: [30, 30] });
    }
});
</script>
@endpush
