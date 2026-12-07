@extends('layouts.app')

@section('title', 'Shipments')
@section('header', 'Shipments Management')

@section('content')
<div class="bg-white rounded-2xl p-6 border border-ice-200 shadow-sm space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-navy-900">All Shipments</h2>
            <p class="text-xs text-slate-500">Search, filter, and monitor shipment progress across corridors.</p>
        </div>

        @if(!auth()->user()->isCustomer())
            <a href="{{ route('shipments.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-royal-600 hover:bg-royal-700 text-white text-sm font-semibold transition shadow-sm">
                <span>+ Add Shipment</span>
            </a>
        @endif
    </div>

    <!-- Search & Filter Form -->
    <form method="GET" action="{{ route('shipments.index') }}" class="bg-ice-50 rounded-2xl p-4 border border-ice-200 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 text-sm">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Tracking # or customer..."
               class="px-3 py-2 rounded-xl border border-ice-200 bg-white focus:outline-none focus:ring-2 focus:ring-navy-600">

        <select name="status" class="px-3 py-2 rounded-xl border border-ice-200 bg-white">
            <option value="">All Statuses</option>
            @foreach($statuses as $st)
                <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>
                    {{ ucwords(str_replace('_', ' ', $st)) }}
                </option>
            @endforeach
        </select>

        <select name="carrier_id" class="px-3 py-2 rounded-xl border border-ice-200 bg-white">
            <option value="">All Carriers</option>
            @foreach($carriers as $carrier)
                <option value="{{ $carrier->id }}" {{ (string) request('carrier_id') === (string) $carrier->id ? 'selected' : '' }}>
                    {{ $carrier->name }} ({{ $carrier->code }})
                </option>
            @endforeach
        </select>

        <select name="origin_id" class="px-3 py-2 rounded-xl border border-ice-200 bg-white">
            <option value="">All Origins</option>
            @foreach($locations as $loc)
                <option value="{{ $loc->id }}" {{ (string) request('origin_id') === (string) $loc->id ? 'selected' : '' }}>
                    {{ $loc->name }}
                </option>
            @endforeach
        </select>

        <select name="destination_id" class="px-3 py-2 rounded-xl border border-ice-200 bg-white">
            <option value="">All Destinations</option>
            @foreach($locations as $loc)
                <option value="{{ $loc->id }}" {{ (string) request('destination_id') === (string) $loc->id ? 'selected' : '' }}>
                    {{ $loc->name }}
                </option>
            @endforeach
        </select>

        <input type="date" name="date_from" value="{{ request('date_from') }}" title="From Date"
               class="px-3 py-2 rounded-xl border border-ice-200 bg-white">

        <input type="date" name="date_to" value="{{ request('date_to') }}" title="To Date"
               class="px-3 py-2 rounded-xl border border-ice-200 bg-white">

        <div class="flex items-center justify-between gap-2">
            <label class="inline-flex items-center gap-1.5 text-xs font-semibold text-navy-900">
                <input type="checkbox" name="delayed_only" value="1" {{ request()->boolean('delayed_only') ? 'checked' : '' }}
                       class="rounded border-ice-200 text-navy-800">
                Delayed Only
            </label>
            <div class="flex items-center gap-2">
                <a href="{{ route('shipments.index') }}" class="px-3 py-2 rounded-xl bg-white border border-ice-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">Reset</a>
                <button type="submit" class="px-4 py-2 rounded-xl bg-royal-600 text-white text-xs font-semibold hover:bg-royal-700">Filter</button>
            </div>
        </div>
    </form>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="text-xs uppercase text-slate-400 border-b border-ice-200">
                <tr>
                    <th class="py-3 pr-4">Tracking #</th>
                    @if(!auth()->user()->isCustomer())
                        <th class="py-3 pr-4">Customer</th>
                    @endif
                    <th class="py-3 pr-4">Carrier</th>
                    <th class="py-3 pr-4">Origin → Destination</th>
                    <th class="py-3 pr-4">Status</th>
                    <th class="py-3 pr-4">ETA & Delay</th>
                    <th class="py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-ice-100">
                @forelse($shipments as $shipment)
                    <tr class="hover:bg-ice-50/70">
                        <td class="py-3.5 pr-4">
                            <a href="{{ route('shipments.show', $shipment) }}" class="font-bold text-navy-900 hover:underline">
                                {{ $shipment->tracking_number }}
                            </a>
                            <span class="block text-xs text-slate-500">{{ $shipment->cargo_type }} ({{ number_format($shipment->weight, 0) }} kg)</span>
                        </td>
                        @if(!auth()->user()->isCustomer())
                            <td class="py-3.5 pr-4 text-slate-700">{{ optional($shipment->customer)->name }}</td>
                        @endif
                        <td class="py-3.5 pr-4 text-slate-700">
                            <span class="font-medium">{{ optional($shipment->carrier)->code }}</span>
                            <span class="block text-xs text-slate-400 uppercase">{{ optional($shipment->carrier)->service_type }}</span>
                        </td>
                        <td class="py-3.5 pr-4 text-xs text-slate-600">
                            <span class="font-semibold text-navy-900">{{ optional($shipment->origin)->code }}</span>
                            →
                            <span class="font-semibold text-navy-900">{{ optional($shipment->destination)->code }}</span>
                            <span class="block text-slate-400">{{ optional($shipment->origin)->city }} to {{ optional($shipment->destination)->city }}</span>
                        </td>
                        <td class="py-3.5 pr-4">@include('partials.status-badge', ['status' => $shipment->status])</td>
                        <td class="py-3.5 pr-4 text-xs">
                            <span class="font-medium text-navy-900">{{ optional($shipment->estimated_arrival ?? $shipment->eta)->format('d M Y, H:i') ?? '-' }}</span>
                            @if($shipment->is_delayed)
                                <span class="block mt-0.5 text-amber-700 font-semibold">Delayed +{{ $shipment->delay_hours }}h</span>
                            @else
                                <span class="block mt-0.5 text-emerald-600">On Schedule</span>
                            @endif
                        </td>
                        <td class="py-3.5 text-right whitespace-nowrap space-x-1.5">
                            <a href="{{ route('shipments.show', $shipment) }}"
                               class="inline-block px-3 py-1.5 rounded-lg bg-royal-600 text-white text-xs font-semibold hover:bg-royal-700">
                                View Detail
                            </a>
                            @if(!auth()->user()->isCustomer())
                                <a href="{{ route('shipments.edit', $shipment) }}"
                                   class="inline-block px-3 py-1.5 rounded-lg bg-ice-100 text-navy-900 text-xs font-semibold hover:bg-ice-200">
                                    Edit
                                </a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-10 text-center text-slate-500">No shipments match your search or filter criteria.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>
        {{ $shipments->links() }}
    </div>
</div>
@endsection
