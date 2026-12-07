@extends('layouts.app')

@section('title', 'My Shipments Dashboard')
@section('header', 'Customer Shipment Portal')

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="bg-white rounded-2xl p-5 border border-ice-200 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">My Shipments</p>
        <p class="text-3xl font-extrabold text-navy-900 mt-2">{{ $stats['total'] }}</p>
    </div>
    <div class="bg-white rounded-2xl p-5 border border-ice-200 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">In Transit</p>
        <p class="text-3xl font-extrabold text-blue-700 mt-2">{{ $stats['in_transit'] }}</p>
    </div>
    <div class="bg-white rounded-2xl p-5 border border-ice-200 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wider text-emerald-600">Delivered</p>
        <p class="text-3xl font-extrabold text-emerald-700 mt-2">{{ $stats['delivered'] }}</p>
    </div>
    <div class="bg-white rounded-2xl p-5 border border-ice-200 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wider text-amber-600">Delayed</p>
        <p class="text-3xl font-extrabold text-amber-600 mt-2">{{ $stats['delayed'] }}</p>
    </div>
</div>

<div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-white rounded-2xl p-6 border border-ice-200 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-bold text-navy-900">Your Active & Past Shipments</h2>
            <a href="{{ route('tracking.map') }}" class="text-xs font-semibold text-royal-600 hover:underline">Open Live Map →</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs uppercase text-slate-400 border-b border-ice-200">
                    <tr>
                        <th class="py-2.5 pr-3">Tracking #</th>
                        <th class="py-2.5 pr-3">Route</th>
                        <th class="py-2.5 pr-3">Status</th>
                        <th class="py-2.5 pr-3">ETA</th>
                        <th class="py-2.5 text-right">Detail</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ice-100">
                    @forelse($shipments as $ship)
                        <tr class="hover:bg-ice-50/70">
                            <td class="py-3 pr-3 font-semibold text-navy-900">
                                {{ $ship->tracking_number }}
                                @if($ship->is_delayed)
                                    <span class="block text-[11px] font-semibold text-amber-600">Delayed +{{ $ship->delay_hours }}h</span>
                                @endif
                            </td>
                            <td class="py-3 pr-3 text-xs text-slate-600">
                                {{ optional($ship->origin)->name }} → {{ optional($ship->destination)->name }}
                            </td>
                            <td class="py-3 pr-3">@include('partials.status-badge', ['status' => $ship->status])</td>
                            <td class="py-3 pr-3 text-xs text-slate-600">{{ optional($ship->estimated_arrival ?? $ship->eta)->format('d M Y, H:i') ?? '-' }}</td>
                            <td class="py-3 text-right">
                                <a href="{{ route('shipments.show', $ship) }}" class="px-3 py-1.5 rounded-lg bg-royal-600 text-white text-xs font-semibold hover:bg-royal-700">
                                    Track
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-8 text-center text-slate-500">No shipments assigned to your account yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $shipments->links() }}</div>
    </div>

    <div class="bg-white rounded-2xl p-6 border border-ice-200 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-bold text-navy-900">Recent Notifications</h2>
            <a href="{{ route('notifications.index') }}" class="text-xs font-semibold text-royal-600 hover:underline">View All</a>
        </div>
        <div class="space-y-3">
            @forelse($notifications as $note)
                <div class="p-3 rounded-xl {{ $note->read ? 'bg-ice-50' : 'bg-blush-50 border border-blush-200' }} text-xs">
                    <p class="font-bold text-navy-900">{{ $note->title }}</p>
                    <p class="text-slate-600 mt-1">{{ $note->body }}</p>
                    <p class="text-slate-400 mt-1">{{ $note->created_at->diffForHumans() }}</p>
                </div>
            @empty
                <p class="text-sm text-slate-500">No notifications yet.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
