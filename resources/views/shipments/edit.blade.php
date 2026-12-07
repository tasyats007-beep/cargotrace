@extends('layouts.app')

@section('title', 'Edit Shipment ' . $shipment->tracking_number)
@section('header', 'Edit Shipment')

@section('content')
<div class="max-w-3xl bg-white rounded-2xl p-6 sm:p-8 border border-ice-200 shadow-sm">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-lg font-bold text-navy-900">{{ $shipment->tracking_number }}</h2>
            <p class="text-xs text-slate-500">Update route, schedule, or ETA. Status transitions are managed on the Shipment Detail page.</p>
        </div>
        <a href="{{ route('shipments.show', $shipment) }}" class="text-sm font-semibold text-royal-600 hover:underline">← Back to Detail</a>
    </div>

    <form method="POST" action="{{ route('shipments.update', $shipment) }}" class="space-y-4 text-sm">
        @csrf
        @method('PUT')

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block font-semibold text-navy-900 mb-1">Customer *</label>
                <select name="customer_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-ice-200 bg-ice-50/50">
                    @foreach($customers as $customer)
                        <option value="{{ $customer->id }}" {{ $shipment->customer_id === $customer->id ? 'selected' : '' }}>
                            {{ $customer->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-semibold text-navy-900 mb-1">Carrier *</label>
                <select name="carrier_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-ice-200 bg-ice-50/50">
                    @foreach($carriers as $carrier)
                        <option value="{{ $carrier->id }}" {{ $shipment->carrier_id === $carrier->id ? 'selected' : '' }}>
                            {{ $carrier->name }} ({{ $carrier->code }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-semibold text-navy-900 mb-1">Origin *</label>
                <select name="origin_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-ice-200 bg-ice-50/50">
                    @foreach($locations as $loc)
                        <option value="{{ $loc->id }}" {{ $shipment->origin_id === $loc->id ? 'selected' : '' }}>
                            {{ $loc->name }} ({{ $loc->code }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-semibold text-navy-900 mb-1">Destination *</label>
                <select name="destination_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-ice-200 bg-ice-50/50">
                    @foreach($locations as $loc)
                        <option value="{{ $loc->id }}" {{ $shipment->destination_id === $loc->id ? 'selected' : '' }}>
                            {{ $loc->name }} ({{ $loc->code }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-semibold text-navy-900 mb-1">Cargo Type *</label>
                <input type="text" name="cargo_type" value="{{ old('cargo_type', $shipment->cargo_type) }}" required
                       class="w-full px-3.5 py-2.5 rounded-xl border border-ice-200 bg-ice-50/50">
            </div>

            <div>
                <label class="block font-semibold text-navy-900 mb-1">Weight (kg) *</label>
                <input type="number" step="0.01" name="weight" value="{{ old('weight', $shipment->weight) }}" required
                       class="w-full px-3.5 py-2.5 rounded-xl border border-ice-200 bg-ice-50/50">
            </div>

            <div>
                <label class="block font-semibold text-navy-900 mb-1">Volume (CBM)</label>
                <input type="number" step="0.01" name="volume_cbm" value="{{ old('volume_cbm', $shipment->volume_cbm) }}"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-ice-200 bg-ice-50/50">
            </div>

            <div>
                <label class="block font-semibold text-navy-900 mb-1">Expected Departure *</label>
                <input type="datetime-local" name="expected_departure"
                       value="{{ old('expected_departure', optional($shipment->expected_departure)->format('Y-m-d\TH:i')) }}" required
                       class="w-full px-3.5 py-2.5 rounded-xl border border-ice-200 bg-ice-50/50">
            </div>

            <div>
                <label class="block font-semibold text-navy-900 mb-1">Expected Arrival (Baseline) *</label>
                <input type="datetime-local" name="expected_arrival"
                       value="{{ old('expected_arrival', optional($shipment->expected_arrival)->format('Y-m-d\TH:i')) }}" required
                       class="w-full px-3.5 py-2.5 rounded-xl border border-ice-200 bg-ice-50/50">
            </div>

            <div>
                <label class="block font-semibold text-navy-900 mb-1">Estimated Arrival (Updated ETA)</label>
                <input type="datetime-local" name="estimated_arrival"
                       value="{{ old('estimated_arrival', optional($shipment->estimated_arrival ?? $shipment->eta)->format('Y-m-d\TH:i')) }}"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-ice-200 bg-ice-50/50">
            </div>

            <div class="sm:col-span-2">
                <label class="block font-semibold text-navy-900 mb-1">Delay Reason (Optional)</label>
                <input type="text" name="delay_reason" value="{{ old('delay_reason', $shipment->delay_reason) }}"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-ice-200 bg-ice-50/50">
            </div>
        </div>

        <div class="flex justify-end gap-3 pt-4">
            <a href="{{ route('shipments.show', $shipment) }}" class="px-5 py-2.5 rounded-xl border border-ice-200 font-semibold text-slate-600">Cancel</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-royal-600 hover:bg-royal-700 text-white font-semibold">Save Changes</button>
        </div>
    </form>
</div>
@endsection
