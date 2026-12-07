@extends('layouts.app')

@section('title', 'Carrier Management')
@section('header', 'Carrier Management')

@section('content')
<div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-white rounded-2xl p-6 border border-ice-200 shadow-sm">
        <h2 class="font-bold text-navy-900 mb-4">Logistics Carriers</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs uppercase text-slate-400 border-b border-ice-200">
                    <tr>
                        <th class="py-2.5 pr-3">Carrier</th>
                        <th class="py-2.5 pr-3">Code</th>
                        <th class="py-2.5 pr-3">Mode</th>
                        <th class="py-2.5 pr-3">Shipments</th>
                        <th class="py-2.5 text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ice-100">
                    @foreach($carriers as $c)
                        <tr>
                            <td class="py-3 pr-3 font-semibold text-navy-900">
                                {{ $c->name }}
                                <span class="block text-xs font-normal text-slate-400">{{ $c->contact_email }}</span>
                            </td>
                            <td class="py-3 pr-3 font-mono text-xs">{{ $c->code }}</td>
                            <td class="py-3 pr-3 uppercase text-xs">{{ $c->service_type }}</td>
                            <td class="py-3 pr-3">{{ $c->shipments_count }}</td>
                            <td class="py-3 text-right">
                                <form method="POST" action="{{ route('admin.carriers.toggle', $c) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-3 py-1 rounded-full text-xs font-semibold border
                                        {{ $c->is_active ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-100 text-slate-600 border-slate-200' }}">
                                        {{ $c->is_active ? 'Active' : 'Inactive' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $carriers->links() }}</div>
    </div>

    <div class="bg-white rounded-2xl p-6 border border-ice-200 shadow-sm h-fit">
        <h2 class="font-bold text-navy-900 mb-4">Add Carrier</h2>
        <form method="POST" action="{{ route('admin.carriers.store') }}" class="space-y-3 text-sm">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-navy-900 mb-1">Carrier Name *</label>
                <input type="text" name="name" required class="w-full px-3 py-2 rounded-xl border border-ice-200 bg-ice-50/50">
            </div>
            <div>
                <label class="block text-xs font-semibold text-navy-900 mb-1">Code (e.g. HLCU) *</label>
                <input type="text" name="code" required class="w-full px-3 py-2 rounded-xl border border-ice-200 bg-ice-50/50">
            </div>
            <div>
                <label class="block text-xs font-semibold text-navy-900 mb-1">Service Type *</label>
                <select name="service_type" class="w-full px-3 py-2 rounded-xl border border-ice-200 bg-ice-50/50">
                    <option value="sea">Sea Freight</option>
                    <option value="air">Air Freight</option>
                    <option value="land">Land Freight</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-navy-900 mb-1">Contact Email</label>
                <input type="email" name="contact_email" class="w-full px-3 py-2 rounded-xl border border-ice-200 bg-ice-50/50">
            </div>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-royal-600 hover:bg-royal-700 text-white font-semibold text-xs">
                Save Carrier
            </button>
        </form>
    </div>
</div>
@endsection
