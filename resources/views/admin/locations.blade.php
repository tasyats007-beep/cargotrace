@extends('layouts.app')

@section('title', 'Location Management')
@section('header', 'Location & Port Management')

@section('content')
<div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-white rounded-2xl p-6 border border-ice-200 shadow-sm">
        <h2 class="font-bold text-navy-900 mb-4">Ports & Logistics Hubs</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs uppercase text-slate-400 border-b border-ice-200">
                    <tr>
                        <th class="py-2.5 pr-3">Location</th>
                        <th class="py-2.5 pr-3">Code</th>
                        <th class="py-2.5 pr-3">Type</th>
                        <th class="py-2.5">Coordinates</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ice-100">
                    @foreach($locations as $loc)
                        <tr>
                            <td class="py-3 pr-3 font-semibold text-navy-900">
                                {{ $loc->name }}
                                <span class="block text-xs font-normal text-slate-500">{{ $loc->city }}, {{ $loc->country }}</span>
                            </td>
                            <td class="py-3 pr-3 font-mono text-xs">{{ $loc->code }}</td>
                            <td class="py-3 pr-3 text-xs uppercase">{{ $loc->type }} {{ $loc->is_hub ? '• HUB' : '' }}</td>
                            <td class="py-3 text-xs font-mono text-slate-500">
                                {{ $loc->latitude ?? '-' }}, {{ $loc->longitude ?? '-' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $locations->links() }}</div>
    </div>

    <div class="bg-white rounded-2xl p-6 border border-ice-200 shadow-sm h-fit">
        <h2 class="font-bold text-navy-900 mb-4">Add Location</h2>
        <form method="POST" action="{{ route('admin.locations.store') }}" class="space-y-3 text-sm">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-navy-900 mb-1">Port / Facility Name *</label>
                <input type="text" name="name" required class="w-full px-3 py-2 rounded-xl border border-ice-200 bg-ice-50/50">
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">City *</label>
                    <input type="text" name="city" required class="w-full px-3 py-2 rounded-xl border border-ice-200 bg-ice-50/50">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Country *</label>
                    <input type="text" name="country" required class="w-full px-3 py-2 rounded-xl border border-ice-200 bg-ice-50/50">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">UN/LOCODE *</label>
                    <input type="text" name="code" required placeholder="e.g. IDSUB" class="w-full px-3 py-2 rounded-xl border border-ice-200 bg-ice-50/50">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Type *</label>
                    <select name="type" class="w-full px-3 py-2 rounded-xl border border-ice-200 bg-ice-50/50">
                        <option value="origin">Origin</option>
                        <option value="destination">Destination</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Latitude</label>
                    <input type="number" step="0.000001" name="latitude" class="w-full px-3 py-2 rounded-xl border border-ice-200 bg-ice-50/50">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Longitude</label>
                    <input type="number" step="0.000001" name="longitude" class="w-full px-3 py-2 rounded-xl border border-ice-200 bg-ice-50/50">
                </div>
            </div>
            <label class="flex items-center gap-2 text-xs text-slate-600">
                <input type="checkbox" name="auto_geocode" value="1" class="rounded border-ice-200">
                Auto-geocode via Nominatim API if coordinates blank
            </label>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-royal-600 hover:bg-royal-700 text-white font-semibold text-xs">
                Save Location
            </button>
        </form>
    </div>
</div>
@endsection
