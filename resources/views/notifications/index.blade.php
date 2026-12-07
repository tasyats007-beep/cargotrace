@extends('layouts.app')

@section('title', 'Notifications')
@section('header', 'Notifications Center')

@section('content')
<div class="max-w-4xl bg-white rounded-2xl p-6 border border-ice-200 shadow-sm space-y-5">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-lg font-bold text-navy-900">Your Alerts & Updates</h2>
            <p class="text-xs text-slate-500">Status transitions, ETA delay alerts, and exception notifications.</p>
        </div>

        <form method="POST" action="{{ route('notifications.read-all') }}">
            @csrf
            <button type="submit" class="px-4 py-2 rounded-xl bg-royal-600 hover:bg-royal-700 text-white text-xs font-semibold">
                Mark All as Read
            </button>
        </form>
    </div>

    <div class="space-y-3">
        @forelse($notifications as $note)
            <div class="p-4 rounded-2xl border transition flex flex-col sm:flex-row sm:items-center justify-between gap-3
                {{ $note->read ? 'bg-ice-50/60 border-ice-200' : 'bg-blush-50 border-blush-200 shadow-sm' }}">
                <div>
                    <div class="flex items-center gap-2">
                        @if(!$note->read)
                            <span class="w-2 h-2 rounded-full bg-royal-600"></span>
                        @endif
                        <h3 class="font-bold text-sm text-navy-900">{{ $note->title }}</h3>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold uppercase bg-white border border-ice-200 text-slate-600">
                            {{ $note->read ? 'Read' : 'Unread' }}
                        </span>
                    </div>
                    <p class="text-sm text-slate-600 mt-1">{{ $note->body }}</p>
                    <div class="flex items-center gap-3 mt-1.5 text-xs text-slate-400">
                        <span>{{ $note->created_at->format('d M Y, H:i') }} ({{ $note->created_at->diffForHumans() }})</span>
                        @if($note->shipment)
                            <a href="{{ route('shipments.show', $note->shipment) }}" class="font-semibold text-royal-600 hover:underline">
                                View {{ $note->shipment->tracking_number }} →
                            </a>
                        @endif
                    </div>
                </div>

                @if(!$note->read)
                    <form method="POST" action="{{ route('notifications.read', $note) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="px-3 py-1.5 rounded-xl bg-white border border-ice-200 text-xs font-semibold text-navy-900 hover:bg-ice-100">
                            Mark Read
                        </button>
                    </form>
                @endif
            </div>
        @empty
            <p class="text-center text-slate-500 py-8 text-sm">You have no notifications yet.</p>
        @endforelse
    </div>

    <div>{{ $notifications->links() }}</div>
</div>
@endsection
