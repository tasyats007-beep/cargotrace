@extends('layouts.app')

@section('title', 'Create Shipment')
@section('header', 'Create New Shipment')

@section('content')
<div class="max-w-4xl bg-white rounded-2xl p-6 sm:p-8 border border-ice-200 shadow-sm"
     x-data="{ items: [{ name: '', sku: '', quantity: 1, weight_kg: '' }] }">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-lg font-bold text-navy-900">Register Shipment</h2>
            <p class="text-xs text-slate-500">Initial status will be set to <strong>Created</strong> automatically.</p>
        </div>
        <a href="{{ route('shipments.index') }}" class="text-sm font-semibold text-royal-600 hover:underline">← Back to List</a>
    </div>

    <form method="POST" action="{{ route('shipments.store') }}" class="space-y-6">
        @csrf

        <div class="grid sm:grid-cols-2 gap-4 text-sm">
            <div>
                <label class="block font-semibold text-navy-900 mb-1">Tracking Number (Optional)</label>
                <input type="text" name="tracking_number" value="{{ old('tracking_number') }}" placeholder="Auto-generated if blank"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-ice-200 bg-ice-50/50">
            </div>

            <div>
                <label class="block font-semibold text-navy-900 mb-1">Customer *</label>
                <select name="customer_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-ice-200 bg-ice-50/50">
                    <option value="">Select customer...</option>
                    @foreach($customers as $customer)
                        <option value="{{ $customer->id }}" {{ (string) old('customer_id') === (string) $customer->id ? 'selected' : '' }}>
                            {{ $customer->name }} ({{ $customer->email }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-semibold text-navy-900 mb-1">Carrier *</label>
                <select name="carrier_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-ice-200 bg-ice-50/50">
                    <option value="">Select carrier...</option>
                    @foreach($carriers as $carrier)
                        <option value="{{ $carrier->id }}" {{ (string) old('carrier_id') === (string) $carrier->id ? 'selected' : '' }}>
                            {{ $carrier->name }} ({{ $carrier->code }} - {{ strtoupper($carrier->service_type) }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-semibold text-navy-900 mb-1">Cargo Type *</label>
                <input type="text" name="cargo_type" value="{{ old('cargo_type', 'General Cargo') }}" required
                       class="w-full px-3.5 py-2.5 rounded-xl border border-ice-200 bg-ice-50/50">
            </div>

            <div>
                <label class="block font-semibold text-navy-900 mb-1">Origin Location *</label>
                <select name="origin_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-ice-200 bg-ice-50/50">
                    <option value="">Select origin...</option>
                    @foreach($origins as $loc)
                        <option value="{{ $loc->id }}" {{ (string) old('origin_id') === (string) $loc->id ? 'selected' : '' }}>
                            {{ $loc->name }} ({{ $loc->code }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-semibold text-navy-900 mb-1">Destination Location *</label>
                <select name="destination_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-ice-200 bg-ice-50/50">
                    <option value="">Select destination...</option>
                    @foreach($destinations as $loc)
                        <option value="{{ $loc->id }}" {{ (string) old('destination_id') === (string) $loc->id ? 'selected' : '' }}>
                            {{ $loc->name }} ({{ $loc->code }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-semibold text-navy-900 mb-1">Total Weight (kg) *</label>
                <input type="number" step="0.01" name="weight" value="{{ old('weight', '1000') }}" required
                       class="w-full px-3.5 py-2.5 rounded-xl border border-ice-200 bg-ice-50/50">
            </div>

            <div>
                <label class="block font-semibold text-navy-900 mb-1">Volume (CBM)</label>
                <input type="number" step="0.01" name="volume_cbm" value="{{ old('volume_cbm') }}"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-ice-200 bg-ice-50/50">
            </div>

            <div>
                <label class="block font-semibold text-navy-900 mb-1">Expected Departure *</label>
                <input type="datetime-local" name="expected_departure" value="{{ old('expected_departure', now()->addDay()->format('Y-m-d\TH:i')) }}" required
                       class="w-full px-3.5 py-2.5 rounded-xl border border-ice-200 bg-ice-50/50">
            </div>

            <div>
                <label class="block font-semibold text-navy-900 mb-1">Expected Arrival (Baseline) *</label>
                <input type="datetime-local" name="expected_arrival" value="{{ old('expected_arrival', now()->addDays(14)->format('Y-m-d\TH:i')) }}" required
                       class="w-full px-3.5 py-2.5 rounded-xl border border-ice-200 bg-ice-50/50">
            </div>

            <div class="sm:col-span-2">
                <label class="block font-semibold text-navy-900 mb-1">Initial Estimated Arrival (Optional — defaults to Expected Arrival)</label>
                <input type="datetime-local" name="estimated_arrival" value="{{ old('estimated_arrival') }}"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-ice-200 bg-ice-50/50">
            </div>
        </div>

        <!-- Shipment Items -->
        <div class="border-t border-ice-200 pt-5">
            <div class="flex items-center justify-between mb-3">
                <h3 class="font-bold text-navy-900 text-sm">Shipment Items (Cargo Manifest)</h3>
                <button type="button" @click="items.push({ name: '', sku: '', quantity: 1, weight_kg: '' })"
                        class="px-3 py-1 rounded-lg bg-ice-100 text-navy-900 text-xs font-semibold hover:bg-ice-200">
                    + Add Item
                </button>
            </div>

            <div class="space-y-2.5">
                <template x-for="(item, index) in items" :key="index">
                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 items-center bg-ice-50 p-3 rounded-xl border border-ice-200">
                        <div class="sm:col-span-5">
                            <input type="text" :name="`items[${index}][name]`" x-model="item.name" placeholder="Item description"
                                   class="w-full px-3 py-1.5 rounded-lg border border-ice-200 bg-white text-xs">
                        </div>
                        <div class="sm:col-span-2">
                            <input type="text" :name="`items[${index}][sku]`" x-model="item.sku" placeholder="SKU"
                                   class="w-full px-3 py-1.5 rounded-lg border border-ice-200 bg-white text-xs">
                        </div>
                        <div class="sm:col-span-2">
                            <input type="number" :name="`items[${index}][quantity]`" x-model="item.quantity" placeholder="Qty" min="1"
                                   class="w-full px-3 py-1.5 rounded-lg border border-ice-200 bg-white text-xs">
                        </div>
                        <div class="sm:col-span-2">
                            <input type="number" step="0.01" :name="`items[${index}][weight_kg]`" x-model="item.weight_kg" placeholder="Weight (kg)"
                                   class="w-full px-3 py-1.5 rounded-lg border border-ice-200 bg-white text-xs">
                        </div>
                        <div class="sm:col-span-1 text-right">
                            <button type="button" @click="items.length > 1 ? items.splice(index, 1) : null"
                                    class="text-xs text-red-600 hover:underline">Remove</button>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <div class="flex justify-end gap-3 pt-4">
            <a href="{{ route('shipments.index') }}" class="px-5 py-2.5 rounded-xl border border-ice-200 text-sm font-semibold text-slate-600 hover:bg-ice-50">Cancel</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-royal-600 hover:bg-royal-700 text-white text-sm font-semibold shadow-sm">
                Create Shipment
            </button>
        </div>
    </form>
</div>
@endsection
