@extends('layouts.app')

@section('title', 'Platform Settings')
@section('header', 'Platform Settings')

@section('content')
<div class="max-w-2xl bg-white rounded-2xl p-6 sm:p-8 border border-ice-200 shadow-sm">
    <div class="mb-6">
        <h2 class="text-lg font-bold text-navy-900">Operational Rules & Settings</h2>
        <p class="text-xs text-slate-500">Configure the delay threshold used by EtaService across all active shipments.</p>
    </div>

    <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-4 text-sm">
        @csrf
        @method('PUT')

        <div>
            <label class="block font-semibold text-navy-900 mb-1">Delay Threshold (Hours) *</label>
            <input type="number" name="delay_threshold_hours" min="1" max="168"
                   value="{{ old('delay_threshold_hours', $settings['delay_threshold_hours']) }}" required
                   class="w-full px-3.5 py-2.5 rounded-xl border border-ice-200 bg-ice-50/50">
            <p class="text-xs text-slate-500 mt-1">Default: 12 hours. Shipments whose ETA exceeds Planned Arrival by at least this many hours are marked Delayed.</p>
        </div>

        <div>
            <label class="block font-semibold text-navy-900 mb-1">Platform / Company Name *</label>
            <input type="text" name="company_name" value="{{ old('company_name', $settings['company_name']) }}" required
                   class="w-full px-3.5 py-2.5 rounded-xl border border-ice-200 bg-ice-50/50">
        </div>

        <div>
            <label class="block font-semibold text-navy-900 mb-1">Support Email *</label>
            <input type="email" name="support_email" value="{{ old('support_email', $settings['support_email']) }}" required
                   class="w-full px-3.5 py-2.5 rounded-xl border border-ice-200 bg-ice-50/50">
        </div>

        <button type="submit" class="px-6 py-2.5 rounded-xl bg-royal-600 hover:bg-royal-700 text-white font-semibold text-sm">
            Save Settings & Re-evaluate Shipments
        </button>
    </form>
</div>
@endsection
