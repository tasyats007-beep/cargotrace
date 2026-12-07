@php
    $map = [
        'created' => 'bg-slate-100 text-slate-700 border-slate-200',
        'booked' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
        'picked_up' => 'bg-sky-50 text-sky-700 border-sky-200',
        'in_transit' => 'bg-blue-50 text-blue-700 border-blue-200',
        'delivered' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
    ];
    $style = $map[$status ?? 'created'] ?? 'bg-slate-100 text-slate-700 border-slate-200';
@endphp
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $style }}">
    {{ ucwords(str_replace('_', ' ', $status ?? 'unknown')) }}
</span>
