<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CargoTrace — Global Shipment Visibility & Tracking Platform</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'] },
                    colors: {
                        navy: { 950: '#081224', 900: '#0D1E3A', 800: '#132B52', 700: '#1D3C6E', 600: '#274F8F' },
                        ice: { 50: '#F4F8FF', 100: '#E8F1FD', 200: '#D2E2FA' },
                        royal: { 500: '#2563EB', 600: '#1D4ED8', 700: '#1E40AF' },
                        blush: { 50: '#FFF1F6', 100: '#FDE2EC', 200: '#F9BED5', 300: '#F48FB6', 400: '#EC6498' }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gradient-to-b from-[#FFF6F9] via-[#FDF2F6] to-[#F4F8FF] text-slate-800 font-sans antialiased">

<!-- Navy Identity Navbar -->
<header class="bg-navy-900 text-white sticky top-0 z-30 shadow-md border-b-2 border-blush-300/60">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
        <a href="{{ route('landing') }}" class="flex items-center gap-2.5">
            <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-royal-500 to-blush-400 flex items-center justify-center shadow-sm">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 17l6-6 4 4 8-8M14 7h7v7"/>
                </svg>
            </span>
            <div>
                <span class="font-bold text-xl tracking-tight">CargoTrace</span>
                <span class="hidden sm:inline-block ml-2 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-blush-200 text-navy-950">SEA → EU</span>
            </div>
        </a>

        <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-slate-200">
            <a href="#about" class="hover:text-blush-200 transition">About</a>
            <a href="#features" class="hover:text-blush-200 transition">Features</a>
            <a href="#contact" class="hover:text-blush-200 transition">Contact</a>
        </nav>

        <div class="flex items-center gap-2.5">
            @auth
                <a href="{{ route('dashboard') }}" class="px-4 py-2 rounded-xl bg-royal-600 hover:bg-royal-500 text-white text-sm font-semibold transition shadow-sm">
                    Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="px-4 py-2 rounded-xl text-sm font-semibold text-slate-100 hover:bg-navy-800 transition">
                    Login
                </a>
                <a href="{{ route('register') }}" class="px-4 py-2 rounded-xl bg-blush-200 hover:bg-blush-300 text-navy-950 text-sm font-bold transition shadow-sm">
                    Register
                </a>
            @endauth
        </div>
    </div>
</header>

<!-- Bright, Balanced Hero Section (Soft Pastel Pink Tint + White + Light Ice Blue) -->
<section class="relative bg-gradient-to-br from-[#FFF5F9] via-white to-blush-100/60 border-b border-blush-200 overflow-hidden">
    <!-- Subtle Decorative Pastel & Ice Blobs -->
    <div class="absolute -top-20 -right-20 w-80 h-80 rounded-full bg-blush-200/40 blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-24 -left-16 w-72 h-72 rounded-full bg-ice-200/60 blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-20 grid lg:grid-cols-2 gap-12 items-center relative z-10">
        <div class="space-y-6">
            <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-blush-100 border border-blush-300 text-navy-900 text-xs font-bold shadow-xs">
                <span class="w-2 h-2 rounded-full bg-blush-400"></span>
                Global Shipment Visibility • Southeast Asia → Europe
            </span>

            <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight leading-tight text-navy-900">
                Every Shipment.<br>
                <span class="text-royal-600">One Clear View.</span>
            </h1>

            <p class="text-slate-600 text-base sm:text-lg max-w-xl leading-relaxed">
                Monitor ocean and air freight from origin booking to final delivery. Track milestones, inspect route coordinates, detect delays early, and resolve exceptions in one unified platform.
            </p>

            <!-- Public Track Shipment Form -->
            <form action="{{ route('landing') }}#track-result" method="GET"
                  class="bg-white p-2.5 rounded-2xl border-2 border-ice-200 shadow-lg flex flex-col sm:flex-row gap-2.5 max-w-xl">
                <input type="text" name="tracking_number" value="{{ $trackingNumber }}"
                       placeholder="Enter shipment number (e.g. CT-20261101-SEA1)"
                       required
                       class="flex-1 px-4 py-3 rounded-xl bg-ice-50 text-navy-950 placeholder-slate-400 text-sm font-medium border border-ice-200 focus:outline-none focus:ring-2 focus:ring-royal-500">
                <button type="submit"
                        class="px-6 py-3 rounded-xl bg-royal-600 hover:bg-royal-700 text-white font-semibold text-sm transition shadow-sm whitespace-nowrap">
                    Track Shipment
                </button>
            </form>

            @if($sampleNumbers->isNotEmpty())
                <div class="flex flex-wrap items-center gap-2 text-xs text-slate-500">
                    <span class="font-semibold text-navy-900">Try demo numbers:</span>
                    @foreach($sampleNumbers as $num)
                        <a href="{{ route('landing', ['tracking_number' => $num]) }}#track-result"
                           class="px-2.5 py-1 rounded-lg bg-white hover:bg-blush-100 border border-ice-200 hover:border-blush-300 text-navy-900 font-mono font-semibold transition">
                            {{ $num }}
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Clean Light Illustration Card -->
        <div class="flex justify-center">
            <div class="w-full max-w-lg bg-white rounded-3xl p-6 border-2 border-ice-200 shadow-xl relative">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-bold text-navy-900">Corridor Route Preview</span>
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-blush-100 text-navy-900 border border-blush-300">
                        Demo Visibility
                    </span>
                </div>

                <div class="rounded-2xl bg-gradient-to-b from-ice-50 to-white border border-ice-200 overflow-hidden shadow-sm">
                    <img src="{{ asset('images/hero-logistics.jpg') }}"
                         alt="Container ship and cargo aircraft along global shipping corridor"
                         class="w-full h-64 sm:h-72 object-cover">
                </div>

                <div class="mt-4 grid grid-cols-3 gap-3 text-center text-xs">
                    <div class="bg-ice-50 border border-ice-200 rounded-xl p-2.5">
                        <p class="text-slate-500">Origin</p>
                        <p class="font-bold text-navy-900">Jakarta / Singapore</p>
                    </div>
                    <div class="bg-blush-50 border border-blush-200 rounded-xl p-2.5">
                        <p class="text-slate-500">Transit Hub</p>
                        <p class="font-bold text-navy-900">Colombo / Suez</p>
                    </div>
                    <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-2.5">
                        <p class="text-slate-500">Destination</p>
                        <p class="font-bold text-emerald-700">Rotterdam / Hamburg</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Public Tracking Result -->
@if($trackingNumber !== '')
<section id="track-result" class="max-w-5xl mx-auto px-4 sm:px-6 -mt-6 relative z-20 mb-12">
    <div class="bg-white rounded-2xl shadow-xl border-2 border-blush-200 p-6 sm:p-8">
        @if($notFound)
            <div class="text-center py-4">
                <p class="text-base font-bold text-red-700">Shipment "{{ $trackingNumber }}" not found.</p>
                <p class="text-sm text-slate-500 mt-1">Please verify the tracking number and try again.</p>
            </div>
        @elseif($trackedShipment)
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-ice-200">
                <div>
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-blush-100 text-navy-900">Demo Tracking Result</span>
                    <h2 class="text-2xl font-bold text-navy-900 mt-1">{{ $trackedShipment->tracking_number }}</h2>
                    <p class="text-sm text-slate-600 mt-0.5">
                        {{ optional($trackedShipment->origin)->name }} → {{ optional($trackedShipment->destination)->name }}
                        • {{ optional($trackedShipment->carrier)->name }}
                    </p>
                </div>
                <div class="flex items-center gap-2">
                    @include('partials.status-badge', ['status' => $trackedShipment->status])
                    @if($trackedShipment->is_delayed)
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                            Delayed +{{ $trackedShipment->delay_hours }}h
                        </span>
                    @endif
                </div>
            </div>

            <div class="mt-5 grid sm:grid-cols-3 gap-4 text-sm">
                <div class="bg-ice-50 rounded-xl p-3.5 border border-ice-200">
                    <p class="text-xs text-slate-500">Cargo Type</p>
                    <p class="font-semibold text-navy-900">{{ $trackedShipment->cargo_type }}</p>
                </div>
                <div class="bg-ice-50 rounded-xl p-3.5 border border-ice-200">
                    <p class="text-xs text-slate-500">Expected Arrival</p>
                    <p class="font-semibold text-navy-900">{{ optional($trackedShipment->expected_arrival)->format('d M Y, H:i') ?? '-' }}</p>
                </div>
                <div class="bg-ice-50 rounded-xl p-3.5 border border-ice-200">
                    <p class="text-xs text-slate-500">Current ETA</p>
                    <p class="font-semibold {{ $trackedShipment->is_delayed ? 'text-amber-700' : 'text-navy-900' }}">
                        {{ optional($trackedShipment->estimated_arrival ?? $trackedShipment->eta)->format('d M Y, H:i') ?? '-' }}
                    </p>
                </div>
            </div>

            <div class="mt-6">
                <h3 class="text-sm font-bold text-navy-900 mb-3">Tracking Timeline</h3>
                <ol class="space-y-3 border-l-2 border-blush-300 ml-2 pl-4">
                    @foreach($trackedShipment->trackingEvents as $event)
                        <li class="relative">
                            <span class="w-2.5 h-2.5 rounded-full {{ $event->is_exception ? 'bg-red-500' : 'bg-royal-600' }} absolute -left-[22px] top-1.5"></span>
                            <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                                <span class="font-bold text-navy-900">{{ ucwords(str_replace('_', ' ', $event->status)) }} — {{ $event->location_name }}</span>
                                <span class="text-slate-400">{{ $event->event_at->format('d M Y, H:i') }}</span>
                            </div>
                            <p class="text-sm text-slate-600 mt-0.5">{{ $event->note }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>
        @endif
    </div>
</section>
@endif

<!-- Features Section -->
<section id="features" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="text-center max-w-2xl mx-auto mb-12">
        <span class="px-3 py-1 rounded-full text-xs font-bold bg-blush-100 border border-blush-300 text-navy-900">Core Capabilities</span>
        <h2 class="text-3xl font-bold text-navy-900 mt-3">Built for End-to-End Logistics Control</h2>
        <p class="text-slate-600 text-sm mt-2">Designed for administrators, logistics operators, and international cargo customers.</p>
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-2xl p-6 border border-ice-200 shadow-sm hover:shadow-md hover:border-royal-500/40 transition">
            <div class="w-11 h-11 rounded-xl bg-ice-100 text-royal-600 flex items-center justify-center mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <h3 class="font-bold text-navy-900">Real-Time Tracking</h3>
            <p class="text-sm text-slate-600 mt-1.5">Strict milestone workflow from Created to Delivered with chronological event history.</p>
        </div>

        <div class="bg-white rounded-2xl p-6 border border-ice-200 shadow-sm hover:shadow-md hover:border-royal-500/40 transition">
            <div class="w-11 h-11 rounded-xl bg-blush-100 text-blush-400 flex items-center justify-center mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
            </div>
            <h3 class="font-bold text-navy-900">Live Map</h3>
            <p class="text-sm text-slate-600 mt-1.5">Interactive Leaflet & OpenStreetMap view showing origin, transit checkpoints, and destination.</p>
        </div>

        <div class="bg-white rounded-2xl p-6 border border-ice-200 shadow-sm hover:shadow-md hover:border-royal-500/40 transition">
            <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </div>
            <h3 class="font-bold text-navy-900">Delay Alerts</h3>
            <p class="text-sm text-slate-600 mt-1.5">Configurable delay threshold rules, automated ETA evaluation, and exception resolution tracking.</p>
        </div>

        <div class="bg-white rounded-2xl p-6 border border-ice-200 shadow-sm hover:shadow-md hover:border-royal-500/40 transition">
            <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <h3 class="font-bold text-navy-900">Global Coverage</h3>
            <p class="text-sm text-slate-600 mt-1.5">Multi-carrier sea and air freight visibility connecting Southeast Asia hubs to Europe.</p>
        </div>
    </div>
</section>

<!-- About & Contact -->
<section id="about" class="bg-white/85 border-y border-blush-200/80 py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid md:grid-cols-2 gap-10 items-center">
        <div>
            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-ice-100 text-royal-600">Platform Architecture</span>
            <h2 class="text-2xl font-bold text-navy-900 mt-2">About CargoTrace</h2>
            <p class="text-slate-600 text-sm leading-relaxed mt-3">
                CargoTrace is a Web Programming 2 Final Project built with Laravel, MySQL, Tailwind CSS, Leaflet, and Chart.js. It centralizes fragmented shipment data, enforces strict backend status transition rules, evaluates ETA delays against configurable thresholds, and isolates customer data via role-based access control.
            </p>
        </div>
        <div id="contact" class="bg-gradient-to-br from-ice-50 to-blush-50 rounded-2xl p-6 border border-blush-200">
            <h3 class="font-bold text-navy-900">Contact & Demo Support</h3>
            <p class="text-sm text-slate-600 mt-1">Need access to test the platform?</p>
            <div class="mt-4 space-y-1.5 text-sm text-navy-800">
                <p><span class="font-semibold">Email:</span> support@cargotrace.test</p>
                <p><span class="font-semibold">Corridor:</span> Southeast Asia (IDJKT, SGSIN) → Europe (NLRTM, DEHAM)</p>
            </div>
        </div>
    </div>
</section>

<!-- Footer with Visible Pastel Pink Wave -->
<footer class="relative bg-navy-900 text-slate-300 pt-10 pb-14 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 relative z-10 text-sm">
        <span class="font-bold text-white">CargoTrace — Global Shipment Visibility</span>
        <span>Web Programming 2 • UAS Final Project</span>
    </div>
    <svg class="absolute bottom-0 left-0 w-full h-10 text-blush-300/35 pointer-events-none" viewBox="0 0 1440 80" preserveAspectRatio="none">
        <path d="M0,40 C360,80 1080,0 1440,48 L1440,80 L0,80 Z" fill="currentColor"/>
    </svg>
</footer>
</body>
</html>
