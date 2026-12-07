<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — CargoTrace</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        navy: {
                            950: '#081224',
                            900: '#0D1E3A',
                            800: '#132B52',
                            700: '#1D3C6E',
                            600: '#274F8F',
                        },
                        ice: {
                            50: '#F4F8FF',
                            100: '#E8F1FD',
                            200: '#D2E2FA',
                        },
                        royal: {
                            500: '#2563EB',
                            600: '#1D4ED8',
                            700: '#1E40AF',
                        },
                        blush: {
                            50: '#FFF1F6',
                            100: '#FDE2EC',
                            200: '#F9BED5',
                            300: '#F48FB6',
                            400: '#EC6498',
                        }
                    }
                }
            }
        }
    </script>

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.css" crossorigin=""/>
    <script src="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <style>
        .leaflet-container { font-family: 'Inter', sans-serif; z-index: 1; background: #E8F1FD; cursor: grab; }
        .leaflet-container:active { cursor: grabbing; }
        .leaflet-tile { max-width: none !important; max-height: none !important; }
    </style>

    @stack('styles')
</head>
<body class="bg-[#FDF4F7] text-slate-800 font-sans antialiased" x-data="{ sidebarOpen: false }">
@php
    $user = auth()->user();
    $unreadCount = $user ? \App\Models\Notification::where('user_id', $user->id)->where('read', false)->count() : 0;
@endphp

<div class="min-h-screen flex">
    <!-- Mobile Sidebar Overlay -->
    <div x-show="sidebarOpen" x-transition.opacity @click="sidebarOpen = false"
         class="fixed inset-0 bg-navy-950/60 z-30 lg:hidden" style="display: none;"></div>

    <!-- Navy Sidebar -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
           class="fixed inset-y-0 left-0 z-40 w-64 bg-navy-900 text-slate-100 flex flex-col justify-between transition-transform duration-200 ease-in-out lg:translate-x-0 lg:static lg:inset-auto shadow-xl">
        <div class="overflow-y-auto flex-1">
            <!-- Brand -->
            <div class="h-16 flex items-center justify-between px-5 border-b border-navy-800">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                    <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-blue-400 to-navy-600 flex items-center justify-center shadow-sm">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M3 17l6-6 4 4 8-8M14 7h7v7"/>
                        </svg>
                    </span>
                    <div>
                        <span class="font-bold text-lg tracking-tight text-white">CargoTrace</span>
                        <span class="block text-[10px] uppercase tracking-widest text-blush-200/90">Global Visibility</span>
                    </div>
                </a>
                <button @click="sidebarOpen = false" class="lg:hidden text-slate-300 hover:text-white">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Navigation -->
            <nav class="p-4 space-y-1 text-sm">
                <p class="px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-2">Operations</p>

                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('dashboard') ? 'bg-navy-700 text-white font-semibold shadow-sm border-l-4 border-blush-300' : 'text-slate-300 hover:bg-navy-800 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('shipments.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('shipments.*') ? 'bg-navy-700 text-white font-semibold shadow-sm border-l-4 border-blush-300' : 'text-slate-300 hover:bg-navy-800 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                    <span>Shipments</span>
                </a>

                <a href="{{ route('tracking.map') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('tracking.*') ? 'bg-navy-700 text-white font-semibold shadow-sm border-l-4 border-blush-300' : 'text-slate-300 hover:bg-navy-800 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                    </svg>
                    <span>Tracking & Map</span>
                </a>

                <a href="{{ route('exceptions.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('exceptions.*') ? 'bg-navy-700 text-white font-semibold shadow-sm border-l-4 border-blush-300' : 'text-slate-300 hover:bg-navy-800 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <span>Exceptions</span>
                </a>

                <a href="{{ route('notifications.index') }}"
                   class="flex items-center justify-between px-3 py-2.5 rounded-xl transition {{ request()->routeIs('notifications.*') ? 'bg-navy-700 text-white font-semibold shadow-sm border-l-4 border-blush-300' : 'text-slate-300 hover:bg-navy-800 hover:text-white' }}">
                    <span class="flex items-center gap-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        <span>Notifications</span>
                    </span>
                    @if($unreadCount > 0)
                        <span class="px-2 py-0.5 text-xs font-bold rounded-full bg-blush-200 text-navy-950">{{ $unreadCount }}</span>
                    @endif
                </a>

                @if($user && in_array($user->role, ['admin', 'operator']))
                    <a href="{{ route('reports.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('reports.*') ? 'bg-navy-700 text-white font-semibold shadow-sm border-l-4 border-blush-300' : 'text-slate-300 hover:bg-navy-800 hover:text-white' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                        <span>Reports & Analytics</span>
                    </a>
                @endif

                @if($user && $user->isAdmin())
                    <p class="px-3 pt-4 text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-2">Administration</p>

                    <a href="{{ route('admin.users.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-xl transition {{ request()->routeIs('admin.users.*') ? 'bg-navy-700 text-white font-semibold border-l-4 border-blush-300' : 'text-slate-300 hover:bg-navy-800 hover:text-white' }}">
                        <span>User Management</span>
                    </a>
                    <a href="{{ route('admin.carriers.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-xl transition {{ request()->routeIs('admin.carriers.*') ? 'bg-navy-700 text-white font-semibold border-l-4 border-blush-300' : 'text-slate-300 hover:bg-navy-800 hover:text-white' }}">
                        <span>Carrier Management</span>
                    </a>
                    <a href="{{ route('admin.locations.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-xl transition {{ request()->routeIs('admin.locations.*') ? 'bg-navy-700 text-white font-semibold border-l-4 border-blush-300' : 'text-slate-300 hover:bg-navy-800 hover:text-white' }}">
                        <span>Location Management</span>
                    </a>
                    <a href="{{ route('admin.audit-logs.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-xl transition {{ request()->routeIs('admin.audit-logs.*') ? 'bg-navy-700 text-white font-semibold border-l-4 border-blush-300' : 'text-slate-300 hover:bg-navy-800 hover:text-white' }}">
                        <span>Audit Logs</span>
                    </a>
                    <a href="{{ route('admin.settings.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-xl transition {{ request()->routeIs('admin.settings.*') ? 'bg-navy-700 text-white font-semibold border-l-4 border-blush-300' : 'text-slate-300 hover:bg-navy-800 hover:text-white' }}">
                        <span>Settings</span>
                    </a>
                @endif
            </nav>
        </div>

        <!-- Sidebar Bottom Pastel Accent -->
        <div class="relative overflow-hidden border-t border-navy-800 p-4">
            <div class="relative z-10 flex items-center justify-between text-xs text-slate-300">
                <div>
                    <p class="font-semibold text-white">{{ $user->name ?? 'Guest' }}</p>
                    <span class="inline-block mt-1 px-2 py-0.5 rounded-full text-[10px] font-semibold uppercase tracking-wider bg-blush-100 text-navy-900">
                        {{ $user->role ?? 'user' }}
                    </span>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" title="Sign Out" class="p-2 rounded-lg bg-navy-800 hover:bg-navy-700 text-slate-200 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                    </button>
                </form>
            </div>
            <svg class="absolute bottom-0 left-0 w-full h-4 text-blush-300/20 pointer-events-none" viewBox="0 0 400 24" preserveAspectRatio="none">
                <path d="M0,12 Q100,24 200,12 T400,12 L400,24 L0,24 Z" fill="currentColor"/>
            </svg>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col min-w-0 bg-gradient-to-br from-[#FFF7FA] via-[#FDF2F6] to-[#F4F8FF]">
        <!-- Top Header -->
        <header class="h-16 bg-white border-b-2 border-blush-200/80 px-4 sm:px-6 flex items-center justify-between sticky top-0 z-20 shadow-xs">
            <div class="flex items-center gap-3">
                <button @click="sidebarOpen = true" class="lg:hidden p-2 rounded-lg text-navy-800 hover:bg-ice-100">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <div class="flex items-center gap-2.5">
                    <span class="hidden sm:inline-block w-2 h-6 rounded-full bg-gradient-to-b from-royal-500 to-blush-400"></span>
                    <h1 class="text-lg font-bold text-navy-900">@yield('header', 'CargoTrace')</h1>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <form action="{{ route('shipments.index') }}" method="GET" class="hidden md:flex items-center">
                    <div class="relative">
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="Quick search tracking #..."
                               class="w-56 pl-9 pr-3 py-1.5 text-sm bg-ice-50 border border-ice-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-royal-500">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                </form>

                <a href="{{ route('notifications.index') }}" class="relative p-2 rounded-xl bg-ice-50 hover:bg-blush-50 border border-ice-200 text-navy-800 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    @if($unreadCount > 0)
                        <span class="absolute -top-1 -right-1 w-4 h-4 rounded-full bg-blush-300 text-navy-950 text-[10px] font-bold flex items-center justify-center">{{ $unreadCount }}</span>
                    @endif
                </a>

                <a href="{{ route('landing') }}" class="hidden sm:inline-flex items-center px-3.5 py-1.5 text-xs font-semibold rounded-xl border border-blush-300 bg-blush-50 text-navy-900 hover:bg-blush-100 transition">
                    Public Site
                </a>
            </div>
        </header>

        <!-- Page Content -->
        <main class="flex-1 p-4 sm:p-6 space-y-6">
            @if(session('success'))
                <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 flex items-center justify-between shadow-sm">
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800 shadow-sm">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800 shadow-sm">
                    <p class="font-semibold mb-1">Please fix the following errors:</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>

        <!-- Subtle Pastel Wave Footer -->
        <footer class="relative bg-white border-t border-ice-200 px-6 py-4 text-xs text-slate-500 flex flex-col sm:flex-row items-center justify-between gap-2 overflow-hidden">
            <div class="relative z-10 flex items-center gap-2">
                <span class="font-semibold text-navy-900">CargoTrace</span>
                <span>• Global Shipment Visibility & Tracking Platform</span>
            </div>
            <div class="relative z-10 flex items-center gap-3">
                <span class="px-2 py-0.5 rounded-full bg-blush-50 border border-blush-200 text-navy-800 font-medium">SEA → EU Demo Corridor</span>
                <span>© {{ date('Y') }}</span>
            </div>
        </footer>
    </div>
</div>

@stack('scripts')
</body>
</html>
