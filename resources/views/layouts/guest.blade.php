<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sign In') — CargoTrace</title>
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
<body class="min-h-screen bg-gradient-to-br from-[#FFF5F9] via-[#FDEEF4] to-[#F4F8FF] font-sans text-slate-800 flex flex-col justify-between relative overflow-x-hidden">
    <header class="bg-navy-900 text-white py-4 px-6 shadow-sm border-b-2 border-blush-300/70">
        <div class="max-w-5xl mx-auto flex items-center justify-between">
            <a href="{{ route('landing') }}" class="flex items-center gap-2.5">
                <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-royal-500 to-blush-400 flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 17l6-6 4 4 8-8M14 7h7v7"/>
                    </svg>
                </span>
                <span class="font-bold text-lg tracking-tight">CargoTrace</span>
            </a>
            <a href="{{ route('landing') }}" class="text-sm text-blush-100 hover:text-white transition">← Back to Home</a>
        </div>
    </header>

    <main class="flex-1 flex items-center justify-center p-4 sm:p-8 relative z-10">
        <div class="w-full max-w-md bg-white/95 rounded-2xl shadow-xl border-2 border-blush-200 p-6 sm:p-8 relative overflow-hidden">
            <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-navy-900 via-royal-500 to-blush-400"></div>
            {{ $slot }}
        </div>
    </main>

    <!-- Pastel Pink Wave at Bottom -->
    <div class="relative h-20 overflow-hidden pointer-events-none">
        <svg class="absolute bottom-0 w-full h-20 text-blush-200/75" viewBox="0 0 1440 120" preserveAspectRatio="none">
            <path d="M0,64 C320,120 720,0 1440,80 L1440,120 L0,120 Z" fill="currentColor"/>
        </svg>
    </div>
</body>
</html>
