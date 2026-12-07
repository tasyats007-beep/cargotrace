@extends('layouts.app')

@section('title', 'Tracking & Map')
@section('header', 'Interactive Tracking & World Map')

@section('content')
@php
    $totalCount = $shipments->count();
    $inTransitCount = $shipments->where('status', 'in_transit')->count();
    $deliveredCount = $shipments->where('status', 'delivered')->count();
    $delayedCount = $shipments->where('is_delayed', true)->count();
@endphp

<!-- Top Status Strip + Demo Notice -->
<div class="grid grid-cols-2 lg:grid-cols-5 gap-3">
    <div class="bg-white/95 rounded-2xl p-4 border border-blush-200/80 shadow-sm">
        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Visible Routes</p>
        <p class="text-2xl font-extrabold text-navy-900 mt-1">{{ $totalCount }}</p>
    </div>
    <div class="bg-white/95 rounded-2xl p-4 border border-ice-200 shadow-sm">
        <p class="text-[11px] font-semibold uppercase tracking-wider text-royal-600">In Transit</p>
        <p class="text-2xl font-extrabold text-royal-600 mt-1">{{ $inTransitCount }}</p>
    </div>
    <div class="bg-white/95 rounded-2xl p-4 border border-emerald-200/70 shadow-sm">
        <p class="text-[11px] font-semibold uppercase tracking-wider text-emerald-600">Delivered</p>
        <p class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $deliveredCount }}</p>
    </div>
    <div class="bg-white/95 rounded-2xl p-4 border border-amber-200/70 shadow-sm">
        <p class="text-[11px] font-semibold uppercase tracking-wider text-amber-600">Delayed</p>
        <p class="text-2xl font-extrabold text-amber-600 mt-1">{{ $delayedCount }}</p>
    </div>
    <div class="col-span-2 lg:col-span-1 bg-blush-100/80 rounded-2xl p-4 border-2 border-blush-300 shadow-sm flex flex-col justify-center">
        <div class="flex items-center gap-2">
            <span class="w-2.5 h-2.5 rounded-full bg-blush-400 shrink-0"></span>
            <p class="text-xs font-bold text-navy-900">Demo Corridor Data</p>
        </div>
        <p class="text-[11px] text-slate-700 mt-1 leading-snug">Simulated port checkpoints, not live hardware GPS.</p>
    </div>
</div>

<!-- Main Map & Shipment List Card -->
<div class="bg-white/95 rounded-2xl p-4 sm:p-6 border border-blush-200/80 shadow-sm space-y-5">
    <!-- Filter & Map Controls Bar -->
    <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4 pb-4 border-b border-blush-200/80">
        <div>
            <h2 class="text-base sm:text-lg font-bold text-navy-900">Global Shipment World Map</h2>
            <p class="text-xs text-slate-500 mt-0.5">
                Drag anywhere to pan the world map, scroll or use <strong class="text-navy-800">+ / −</strong> to zoom, or click a shipment to follow its route checkpoints.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <form method="GET" action="{{ route('tracking.map') }}" class="flex flex-wrap items-center gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search tracking #..."
                       class="px-3.5 py-2 rounded-xl border border-ice-200 bg-ice-50 text-xs font-medium text-navy-900 focus:outline-none focus:ring-2 focus:ring-royal-500">
                <select name="status" class="px-3.5 py-2 rounded-xl border border-ice-200 bg-ice-50 text-xs font-medium text-navy-900 focus:outline-none focus:ring-2 focus:ring-royal-500">
                    <option value="">All Statuses</option>
                    @foreach($statuses as $st)
                        <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>
                            {{ ucwords(str_replace('_', ' ', $st)) }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="px-4 py-2 rounded-xl bg-royal-600 hover:bg-royal-700 text-white text-xs font-semibold transition shadow-sm">
                    Apply Filter
                </button>
                @if(request('search') || request('status'))
                    <a href="{{ route('tracking.map') }}" class="px-3 py-2 rounded-xl border border-ice-200 text-xs font-semibold text-slate-600 hover:bg-ice-50">
                        Reset
                    </a>
                @endif
            </form>

            <div class="h-6 w-px bg-blush-200 hidden sm:block mx-1"></div>

            <select id="tileProviderSelect" onchange="switchTileProvider(this.value)"
                    class="px-3 py-2 rounded-xl border border-blush-200 bg-blush-50 text-xs font-semibold text-navy-900">
                <option value="osm">OpenStreetMap</option>
                <option value="voyager">CartoDB Voyager</option>
            </select>

            <button type="button" onclick="globalMap && globalMap.zoomIn()" title="Zoom In"
                    class="px-3 py-2 rounded-xl bg-white hover:bg-ice-100 border border-ice-200 text-navy-900 text-xs font-bold transition">
                +
            </button>
            <button type="button" onclick="globalMap && globalMap.zoomOut()" title="Zoom Out"
                    class="px-3 py-2 rounded-xl bg-white hover:bg-ice-100 border border-ice-200 text-navy-900 text-xs font-bold transition">
                −
            </button>
            <button type="button" onclick="fitAllRoutes()"
                    class="px-3.5 py-2 rounded-xl bg-royal-600 hover:bg-royal-700 text-white text-xs font-semibold transition shadow-sm">
                Fit All Routes
            </button>
            <button type="button" onclick="resetWorldView()"
                    class="px-3.5 py-2 rounded-xl bg-blush-100 hover:bg-blush-200 text-navy-900 border border-blush-300 text-xs font-semibold transition">
                World View
            </button>
        </div>
    </div>

    <!-- Focused Route Checkpoint Stepper (Visible when a shipment is selected) -->
    <div id="routeStepperBar" class="hidden rounded-2xl bg-gradient-to-r from-blush-50 via-white to-ice-50 border border-blush-300 px-4 py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
        <div>
            <span class="font-bold text-navy-900" id="stepperTitle">Route Focused</span>
            <span class="text-slate-600 ml-2" id="stepperDetail"></span>
        </div>
        <div class="flex items-center gap-2">
            <button type="button" onclick="stepCheckpoint(-1)" class="px-3 py-1.5 rounded-lg bg-white border border-ice-200 hover:bg-ice-50 font-semibold text-navy-900">
                ◀ Prev Checkpoint
            </button>
            <button type="button" onclick="stepCheckpoint(1)" class="px-3 py-1.5 rounded-lg bg-royal-600 hover:bg-royal-700 text-white font-semibold">
                Next Checkpoint ▶
            </button>
            <button type="button" onclick="resetWorldView()" class="px-3 py-1.5 rounded-lg bg-blush-100 hover:bg-blush-200 text-navy-900 font-semibold">
                Exit Focus
            </button>
        </div>
    </div>

    <!-- Tile Error Fallback Banner (hidden unless tiles fail to load) -->
    <div id="mapTileFallback" class="hidden rounded-xl bg-amber-50 border border-amber-200 px-4 py-3 text-xs text-amber-900 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
        <div>
            <strong class="font-bold">Map tiles could not be loaded from the current provider.</strong>
            <span>Check your internet connection or switch to CartoDB Voyager / Retry.</span>
        </div>
        <button type="button" onclick="retryMapTiles()" class="px-3 py-1.5 rounded-lg bg-amber-600 hover:bg-amber-700 text-white font-semibold shrink-0">
            Retry Map Tiles
        </button>
    </div>

    <!-- Map + Sidebar List -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
        <!-- Map Container -->
        <div class="lg:col-span-8 flex flex-col gap-3">
            <div class="relative rounded-2xl overflow-hidden border-2 border-blush-200 shadow-inner bg-ice-100">
                <div id="globalTrackingMap" class="w-full h-[380px] sm:h-[460px] lg:h-[540px]"></div>
            </div>

            <!-- Clear Map Legend -->
            <div class="flex flex-wrap items-center justify-between gap-3 px-4 py-2.5 rounded-xl bg-blush-50/70 border border-blush-200 text-xs text-slate-700">
                <div class="flex flex-wrap items-center gap-4">
                    <span class="inline-flex items-center gap-1.5 font-medium">
                        <span class="w-3 h-3 rounded-full bg-navy-900 border-2 border-white shadow-sm"></span> Origin
                    </span>
                    <span class="inline-flex items-center gap-1.5 font-medium">
                        <span class="w-3 h-3 rounded-full bg-royal-500 border-2 border-white shadow-sm"></span> Checkpoint / In Transit
                    </span>
                    <span class="inline-flex items-center gap-1.5 font-medium">
                        <span class="w-3 h-3 rounded-full bg-amber-600 border-2 border-white shadow-sm"></span> Delayed
                    </span>
                    <span class="inline-flex items-center gap-1.5 font-medium">
                        <span class="w-3 h-3 rounded-full bg-red-600 border-2 border-white shadow-sm"></span> Exception
                    </span>
                    <span class="inline-flex items-center gap-1.5 font-medium">
                        <span class="w-3 h-3 rounded-full bg-emerald-500 border-2 border-white shadow-sm"></span> Destination / Delivered
                    </span>
                </div>
                <span id="selectedRouteBadge" class="hidden px-2.5 py-0.5 rounded-full bg-blush-200 border border-blush-300 text-navy-900 font-semibold">
                    Focused Route
                </span>
            </div>
        </div>

        <!-- Shipment Selector Panel -->
        <div class="lg:col-span-4 bg-gradient-to-b from-blush-50/70 to-ice-50 rounded-2xl p-4 border border-blush-200 flex flex-col h-[440px] lg:h-[592px]">
            <div class="flex items-center justify-between mb-3 pb-2 border-b border-blush-200">
                <h3 class="font-bold text-navy-900 text-sm">Shipments ({{ $totalCount }})</h3>
                <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-blush-100 text-navy-900 border border-blush-300">
                    Click to Track
                </span>
            </div>

            <div class="space-y-2.5 overflow-y-auto pr-1 flex-1" id="shipmentCardsContainer">
                @forelse($shipments as $ship)
                    <div id="shipment-card-{{ $ship->id }}"
                         onclick="focusShipment({{ $ship->id }})"
                         class="shipment-card bg-white rounded-xl p-3.5 border border-ice-200 hover:border-royal-500 hover:shadow-sm transition cursor-pointer">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-bold text-xs text-navy-900">{{ $ship->tracking_number }}</span>
                            @include('partials.status-badge', ['status' => $ship->status])
                        </div>

                        <div class="mt-2 flex items-center gap-1.5 text-xs font-semibold text-navy-800">
                            <span>{{ optional($ship->origin)->code ?? 'ORG' }}</span>
                            <span class="text-blush-400">━━▶</span>
                            <span>{{ optional($ship->destination)->code ?? 'DST' }}</span>
                            @if($ship->is_delayed)
                                <span class="ml-auto px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                    +{{ $ship->delay_hours }}h Delay
                                </span>
                            @endif
                        </div>

                        <p class="text-[11px] text-slate-500 mt-1 truncate">
                            {{ optional($ship->carrier)->name }} • {{ $ship->cargo_type }}
                        </p>

                        <div class="mt-2.5 pt-2 border-t border-ice-100 flex items-center justify-between text-[11px]">
                            <span class="text-slate-500 truncate max-w-[165px]" title="{{ optional($ship->latestTrackingEvent)->location_name ?? optional($ship->origin)->name }}">
                                📍 {{ optional($ship->latestTrackingEvent)->location_name ?? optional($ship->origin)->name }}
                            </span>
                            <a href="{{ route('shipments.show', $ship) }}"
                               onclick="event.stopPropagation()"
                               class="font-semibold text-royal-600 hover:text-royal-700 hover:underline shrink-0">
                                Detail →
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-10">
                        <p class="text-sm font-semibold text-navy-900">No shipments match this filter.</p>
                        <p class="text-xs text-slate-500 mt-1">Try resetting the search or status filter.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const shipmentsData = @json($mapShipments);
let globalMap = null;
let currentTileLayer = null;
let currentProvider = 'osm';
let tileErrorCount = 0;
let autoFallbackTriggered = false;

const routeLayers = {};
const routeBoundsById = {};
const routeCheckpointsById = {};
const primaryMarkerById = {};
let allRoutesBounds = [];
let activeShipmentId = null;
let activeCheckpointIndex = 0;

function createTileLayer(provider) {
    tileErrorCount = 0;
    const url = provider === 'voyager'
        ? 'https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png'
        : 'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png';
    const attribution = provider === 'voyager'
        ? '&copy; OpenStreetMap contributors &copy; CARTO'
        : '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors';

    const layer = L.tileLayer(url, {
        attribution,
        maxZoom: 18,
        minZoom: 2,
        noWrap: false
    });

    layer.on('tileerror', function () {
        tileErrorCount++;
        if (tileErrorCount >= 3) {
            if (!autoFallbackTriggered && provider === 'osm') {
                autoFallbackTriggered = true;
                const sel = document.getElementById('tileProviderSelect');
                if (sel) sel.value = 'voyager';
                switchTileProvider('voyager');
                return;
            }
            const fallback = document.getElementById('mapTileFallback');
            if (fallback) fallback.classList.remove('hidden');
        }
    });

    layer.on('tileload', function () {
        const fallback = document.getElementById('mapTileFallback');
        if (fallback && !fallback.classList.contains('hidden')) {
            fallback.classList.add('hidden');
        }
    });

    return layer;
}

function switchTileProvider(provider) {
    if (!globalMap) return;
    currentProvider = provider;
    if (currentTileLayer) {
        globalMap.removeLayer(currentTileLayer);
    }
    currentTileLayer = createTileLayer(provider).addTo(globalMap);
}

function retryMapTiles() {
    document.getElementById('mapTileFallback')?.classList.add('hidden');
    switchTileProvider(currentProvider);
}

function renderShipmentsOnMap() {
    allRoutesBounds = [];

    shipmentsData.forEach(s => {
        const group = L.layerGroup().addTo(globalMap);
        const pts = [];
        const checkpoints = [];

        // 1. Origin Marker
        if (s.origin.lat !== null && s.origin.lng !== null) {
            pts.push([s.origin.lat, s.origin.lng]);
            checkpoints.push({ lat: s.origin.lat, lng: s.origin.lng, label: `Origin: ${s.origin.name}` });
            L.circleMarker([s.origin.lat, s.origin.lng], {
                radius: 7, fillColor: '#0D1E3A', color: '#FFFFFF', weight: 2, fillOpacity: 0.95
            }).addTo(group).bindPopup(`
                <div style="min-width:180px">
                    <div style="font-weight:700;color:#0D1E3A">${s.tracking_number}</div>
                    <div style="font-size:12px;color:#475569;margin-top:2px"><strong>Origin:</strong> ${s.origin.name} (${s.origin.code || ''})</div>
                </div>
            `);
        }

        // 2. Recorded Waypoints (Tracking Events)
        if (Array.isArray(s.waypoints)) {
            s.waypoints.forEach((wp, idx) => {
                const isLast = idx === s.waypoints.length - 1;
                pts.push([wp.lat, wp.lng]);
                checkpoints.push({ lat: wp.lat, lng: wp.lng, label: `${wp.status}: ${wp.location_name} (${wp.event_at})` });

                if (!isLast) {
                    L.circleMarker([wp.lat, wp.lng], {
                        radius: 6,
                        fillColor: wp.is_exception ? '#DC2626' : '#2563EB',
                        color: '#FFFFFF',
                        weight: 2,
                        fillOpacity: 0.9
                    }).addTo(group).bindPopup(`
                        <div style="min-width:190px">
                            <div style="font-weight:700;color:#0D1E3A">${s.tracking_number}</div>
                            <div style="font-size:12px;margin-top:2px"><strong>${wp.status}</strong> — ${wp.location_name}</div>
                            <div style="font-size:11px;color:#64748B">${wp.event_at}</div>
                            <div style="font-size:11px;margin-top:4px">${wp.note || ''}</div>
                        </div>
                    `);
                }
            });
        }

        // 3. Destination Marker
        if (s.destination.lat !== null && s.destination.lng !== null) {
            pts.push([s.destination.lat, s.destination.lng]);
            checkpoints.push({ lat: s.destination.lat, lng: s.destination.lng, label: `Destination: ${s.destination.name}` });
            L.circleMarker([s.destination.lat, s.destination.lng], {
                radius: 7, fillColor: '#10B981', color: '#FFFFFF', weight: 2, fillOpacity: 0.95
            }).addTo(group).bindPopup(`
                <div style="min-width:180px">
                    <div style="font-weight:700;color:#0D1E3A">${s.tracking_number}</div>
                    <div style="font-size:12px;color:#047857;margin-top:2px"><strong>Destination:</strong> ${s.destination.name} (${s.destination.code || ''})</div>
                    <div style="font-size:11px;color:#64748B;margin-top:2px">ETA: ${s.eta}</div>
                </div>
            `);
        }

        // 4. Current / Latest Checkpoint Marker
        if (s.current.lat !== null && s.current.lng !== null) {
            const currentColor = s.status === 'delivered'
                ? '#10B981'
                : (s.is_delayed ? '#D97706' : '#2563EB');

            const currentMarker = L.circleMarker([s.current.lat, s.current.lng], {
                radius: 9, fillColor: currentColor, color: '#FFFFFF', weight: 3, fillOpacity: 1
            }).addTo(group).bindPopup(`
                <div style="min-width:210px">
                    <div style="font-weight:800;color:#0D1E3A;font-size:13px">${s.tracking_number}</div>
                    <div style="font-size:11px;color:#64748B;margin-bottom:4px">${s.carrier || ''} • ${s.status_label}</div>
                    <div style="font-size:12px"><strong>Latest Checkpoint:</strong> ${s.current.name}</div>
                    <div style="font-size:11px;color:#475569">${s.current.event_at}</div>
                    ${s.is_delayed ? `<div style="font-size:11px;color:#B45309;font-weight:700;margin-top:3px">Delayed +${s.delay_hours}h</div>` : ''}
                    <div style="margin-top:6px"><a href="${s.detail_url}" style="color:#1D4ED8;font-weight:700;font-size:12px;text-decoration:underline">Open Shipment Detail →</a></div>
                </div>
            `);

            primaryMarkerById[s.id] = currentMarker;
        }

        // 5. Polyline Route
        let polyline = null;
        if (pts.length >= 2) {
            polyline = L.polyline(pts, {
                color: s.is_delayed ? '#D97706' : '#1D3C6E',
                weight: 2.8,
                dashArray: s.status === 'delivered' ? null : '6 6',
                opacity: 0.78
            }).addTo(group);
        }

        pts.forEach(p => allRoutesBounds.push(p));
        routeLayers[s.id] = { group, polyline, data: s };
        routeBoundsById[s.id] = pts;
        routeCheckpointsById[s.id] = checkpoints;
    });
}

function updateCardSelectionUI(selectedId) {
    document.querySelectorAll('.shipment-card').forEach(el => {
        el.classList.remove('border-l-4', 'border-l-blush-400', 'bg-blush-50/60', 'ring-2', 'ring-royal-500/30');
        el.classList.add('bg-white');
    });

    const badge = document.getElementById('selectedRouteBadge');
    const stepperBar = document.getElementById('routeStepperBar');

    if (selectedId && routeLayers[selectedId]) {
        const card = document.getElementById(`shipment-card-${selectedId}`);
        if (card) {
            card.classList.remove('bg-white');
            card.classList.add('border-l-4', 'border-l-blush-400', 'bg-blush-50/60', 'ring-2', 'ring-royal-500/30');
        }
        if (badge) {
            badge.textContent = `Focused: ${routeLayers[selectedId].data.tracking_number}`;
            badge.classList.remove('hidden');
        }
        if (stepperBar) {
            stepperBar.classList.remove('hidden');
        }
    } else {
        if (badge) badge.classList.add('hidden');
        if (stepperBar) stepperBar.classList.add('hidden');
    }
}

function focusShipment(id) {
    activeShipmentId = id;
    const cps = routeCheckpointsById[id] || [];
    activeCheckpointIndex = Math.max(0, cps.length - 1);
    updateCardSelectionUI(id);

    Object.entries(routeLayers).forEach(([sid, entry]) => {
        if (!entry.polyline) return;
        if (Number(sid) === Number(id)) {
            entry.polyline.setStyle({ weight: 4.5, opacity: 1, color: '#EC6498', dashArray: null });
            entry.polyline.bringToFront();
        } else {
            entry.polyline.setStyle({ weight: 2, opacity: 0.22, color: '#64748B', dashArray: '6 6' });
        }
    });

    const pts = routeBoundsById[id];
    if (pts && pts.length > 0 && globalMap) {
        globalMap.flyToBounds(pts, { padding: [55, 55], maxZoom: 6, duration: 0.7 });
    }

    if (cps.length > 0) {
        const cp = cps[activeCheckpointIndex];
        document.getElementById('stepperTitle').textContent = `${routeLayers[id].data.tracking_number} (${activeCheckpointIndex + 1}/${cps.length})`;
        document.getElementById('stepperDetail').textContent = cp.label;
    }

    if (primaryMarkerById[id]) {
        setTimeout(() => primaryMarkerById[id].openPopup(), 350);
    }
}

function stepCheckpoint(delta) {
    if (!activeShipmentId) return;
    const cps = routeCheckpointsById[activeShipmentId] || [];
    if (cps.length === 0) return;

    activeCheckpointIndex = (activeCheckpointIndex + delta + cps.length) % cps.length;
    const cp = cps[activeCheckpointIndex];

    document.getElementById('stepperTitle').textContent = `${routeLayers[activeShipmentId].data.tracking_number} (${activeCheckpointIndex + 1}/${cps.length})`;
    document.getElementById('stepperDetail').textContent = cp.label;

    if (globalMap) {
        globalMap.flyTo([cp.lat, cp.lng], 5, { duration: 0.6 });
    }
}

function fitAllRoutes() {
    activeShipmentId = null;
    updateCardSelectionUI(null);

    Object.values(routeLayers).forEach(entry => {
        if (!entry.polyline) return;
        const s = entry.data;
        entry.polyline.setStyle({
            weight: 2.8,
            opacity: 0.78,
            color: s.is_delayed ? '#D97706' : '#1D3C6E',
            dashArray: s.status === 'delivered' ? null : '6 6'
        });
    });

    if (globalMap) {
        globalMap.closePopup();
        if (allRoutesBounds.length > 0) {
            globalMap.flyToBounds(allRoutesBounds, { padding: [40, 40], maxZoom: 6, duration: 0.6 });
        } else {
            resetWorldView();
        }
    }
}

function resetWorldView() {
    activeShipmentId = null;
    updateCardSelectionUI(null);

    Object.values(routeLayers).forEach(entry => {
        if (!entry.polyline) return;
        const s = entry.data;
        entry.polyline.setStyle({
            weight: 2.8,
            opacity: 0.78,
            color: s.is_delayed ? '#D97706' : '#1D3C6E',
            dashArray: s.status === 'delivered' ? null : '6 6'
        });
    });

    if (globalMap) {
        globalMap.closePopup();
        globalMap.setView([20, 10], 2, { animate: true });
    }
}

document.addEventListener('DOMContentLoaded', function () {
    if (typeof L === 'undefined') {
        document.getElementById('mapTileFallback')?.classList.remove('hidden');
        return;
    }

    globalMap = L.map('globalTrackingMap', {
        center: [20, 10],
        zoom: 2,
        minZoom: 2,
        maxZoom: 18,
        dragging: true,
        touchZoom: true,
        scrollWheelZoom: true,
        doubleClickZoom: true,
        boxZoom: true,
        keyboard: true,
        zoomControl: true,
        worldCopyJump: true
    });

    currentTileLayer = createTileLayer('osm').addTo(globalMap);
    renderShipmentsOnMap();

    setTimeout(() => globalMap.invalidateSize(), 200);
    window.addEventListener('resize', () => {
        if (globalMap) globalMap.invalidateSize();
    });
});
</script>
@endpush
