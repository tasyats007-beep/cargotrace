@extends('layouts.app')

@section('title', 'Exceptions')
@section('header', 'Shipment Exceptions Management')

@section('content')
<div class="bg-white rounded-2xl p-6 border border-ice-200 shadow-sm space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="text-lg font-bold text-navy-900">Exceptions & Incident Queue</h2>
            <p class="text-xs text-slate-500">Track Customs Hold, Weather Delay, Port Congestion, Damaged, Misrouted, and Documentation issues.</p>
        </div>
    </div>

    <!-- Filters -->
    <form method="GET" action="{{ route('exceptions.index') }}" class="bg-ice-50 rounded-2xl p-4 border border-ice-200 grid grid-cols-1 sm:grid-cols-4 gap-3 text-sm">
        <select name="type" class="px-3 py-2 rounded-xl border border-ice-200 bg-white">
            <option value="">All Exception Types</option>
            @foreach($types as $key => $label)
                <option value="{{ $key }}" {{ request('type') === $key ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>

        <select name="priority" class="px-3 py-2 rounded-xl border border-ice-200 bg-white">
            <option value="">All Priorities</option>
            @foreach($priorities as $p)
                <option value="{{ $p }}" {{ request('priority') === $p ? 'selected' : '' }}>{{ ucfirst($p) }}</option>
            @endforeach
        </select>

        <select name="status" class="px-3 py-2 rounded-xl border border-ice-200 bg-white">
            <option value="">All Handling Statuses</option>
            @foreach($statuses as $st)
                <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ ucwords(str_replace('_', ' ', $st)) }}</option>
            @endforeach
        </select>

        <div class="flex items-center gap-2 justify-end">
            <a href="{{ route('exceptions.index') }}" class="px-3 py-2 rounded-xl bg-white border border-ice-200 text-xs font-semibold text-slate-600">Reset</a>
            <button type="submit" class="px-4 py-2 rounded-xl bg-royal-600 text-white text-xs font-semibold">Filter</button>
        </div>
    </form>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="text-xs uppercase text-slate-400 border-b border-ice-200">
                <tr>
                    <th class="py-3 pr-4">Shipment</th>
                    <th class="py-3 pr-4">Type & Description</th>
                    <th class="py-3 pr-4">Priority</th>
                    <th class="py-3 pr-4">Status</th>
                    <th class="py-3 pr-4">Reported</th>
                    @if(!auth()->user()->isCustomer())
                        <th class="py-3 text-right">Update Handling</th>
                    @endif
                </tr>
            </thead>
            <tbody class="divide-y divide-ice-100">
                @forelse($exceptions as $ex)
                    <tr class="hover:bg-ice-50/70">
                        <td class="py-3.5 pr-4">
                            <a href="{{ route('shipments.show', $ex->shipment) }}" class="font-bold text-navy-900 hover:underline">
                                {{ optional($ex->shipment)->tracking_number }}
                            </a>
                            <span class="block text-xs text-slate-400">
                                {{ optional(optional($ex->shipment)->origin)->code }} → {{ optional(optional($ex->shipment)->destination)->code }}
                            </span>
                        </td>
                        <td class="py-3.5 pr-4">
                            <span class="font-semibold text-navy-900">{{ $ex->typeLabel() }}</span>
                            <p class="text-xs text-slate-600 mt-0.5">{{ $ex->description }}</p>
                        </td>
                        <td class="py-3.5 pr-4">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold border
                                {{ $ex->priority === 'high' ? 'bg-red-50 text-red-700 border-red-200' : ($ex->priority === 'medium' ? 'bg-amber-50 text-amber-700 border-amber-200' : 'bg-slate-100 text-slate-700 border-slate-200') }}">
                                {{ strtoupper($ex->priority) }}
                            </span>
                        </td>
                        <td class="py-3.5 pr-4">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold border
                                {{ $ex->status === 'resolved' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : ($ex->status === 'in_progress' ? 'bg-blue-50 text-blue-700 border-blue-200' : 'bg-red-50 text-red-700 border-red-200') }}">
                                {{ ucwords(str_replace('_', ' ', $ex->status)) }}
                            </span>
                        </td>
                        <td class="py-3.5 pr-4 text-xs text-slate-500">
                            {{ $ex->created_at->format('d M Y, H:i') }}
                            @if($ex->handled_at)
                                <span class="block text-emerald-600">Resolved: {{ $ex->handled_at->format('d M Y') }}</span>
                            @endif
                        </td>
                        @if(!auth()->user()->isCustomer())
                            <td class="py-3.5 text-right">
                                <form method="POST" action="{{ route('exceptions.update-status', $ex) }}" class="inline-flex items-center gap-1.5">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="px-2 py-1 rounded-lg border border-ice-200 bg-white text-xs">
                                        @foreach($statuses as $st)
                                            <option value="{{ $st }}" {{ $ex->status === $st ? 'selected' : '' }}>
                                                {{ ucwords(str_replace('_', ' ', $st)) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="px-3 py-1 rounded-lg bg-royal-600 text-white text-xs font-semibold hover:bg-royal-700">
                                        Update
                                    </button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-10 text-center text-slate-500">No exceptions found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>{{ $exceptions->links() }}</div>
</div>
@endsection
