@extends('layouts.app')

@section('title', 'Audit Logs')
@section('header', 'System Audit Logs')

@section('content')
<div class="bg-white rounded-2xl p-6 border border-ice-200 shadow-sm">
    <div class="mb-4">
        <h2 class="font-bold text-navy-900">Security & Operational Audit Trail</h2>
        <p class="text-xs text-slate-500">Every critical creation, status transition, exception, and configuration change is recorded.</p>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="text-xs uppercase text-slate-400 border-b border-ice-200">
                <tr>
                    <th class="py-2.5 pr-4">Timestamp</th>
                    <th class="py-2.5 pr-4">Actor</th>
                    <th class="py-2.5 pr-4">Action</th>
                    <th class="py-2.5 pr-4">Description</th>
                    <th class="py-2.5">IP</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-ice-100">
                @foreach($logs as $log)
                    <tr class="hover:bg-ice-50/70">
                        <td class="py-3 pr-4 text-xs text-slate-500 whitespace-nowrap">{{ $log->created_at->format('d M Y, H:i:s') }}</td>
                        <td class="py-3 pr-4 font-semibold text-navy-900 text-xs">{{ optional($log->user)->name ?? 'System' }}</td>
                        <td class="py-3 pr-4">
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-ice-100 text-navy-900">
                                {{ $log->action }}
                            </span>
                        </td>
                        <td class="py-3 pr-4 text-xs text-slate-700">{{ $log->description ?? ($log->model . ' #' . $log->model_id) }}</td>
                        <td class="py-3 text-xs font-mono text-slate-400">{{ $log->ip_address }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $logs->links() }}</div>
</div>
@endsection
