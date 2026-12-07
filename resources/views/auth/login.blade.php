<x-guest-layout>
    <div class="mb-6">
        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blush-100 text-navy-900">CargoTrace Portal</span>
        <h1 class="text-2xl font-bold text-navy-900 mt-2">Sign in to your account</h1>
        <p class="text-sm text-slate-500 mt-1">Access shipment tracking, analytics, and operations.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    @if($errors->any())
        <div class="mb-4 rounded-xl bg-red-50 border border-red-200 p-3 text-sm text-red-700">
            <ul class="list-disc list-inside space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-sm font-semibold text-navy-900 mb-1">Email Address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                   class="w-full px-3.5 py-2.5 rounded-xl border border-ice-200 bg-ice-50/50 text-sm focus:outline-none focus:ring-2 focus:ring-navy-600">
        </div>

        <div>
            <label for="password" class="block text-sm font-semibold text-navy-900 mb-1">Password</label>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                   class="w-full px-3.5 py-2.5 rounded-xl border border-ice-200 bg-ice-50/50 text-sm focus:outline-none focus:ring-2 focus:ring-navy-600">
        </div>

        <div class="flex items-center justify-between text-sm">
            <label for="remember_me" class="inline-flex items-center gap-2 text-slate-600">
                <input id="remember_me" type="checkbox" name="remember" class="rounded border-ice-200 text-navy-800 focus:ring-navy-600">
                <span>Remember me</span>
            </label>
        </div>

        <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-royal-600 hover:bg-royal-700 text-white font-semibold text-sm transition shadow-sm">
            Sign In
        </button>
    </form>

    <div class="mt-6 pt-5 border-t border-ice-200 text-center text-sm text-slate-600">
        Don't have an account?
        <a href="{{ route('register') }}" class="font-semibold text-royal-600 hover:underline">Register as Customer</a>
    </div>

    <!-- Demo Credentials Helper -->
    <div class="mt-5 rounded-xl bg-blush-50 border border-blush-200 p-3.5 text-xs text-slate-700 space-y-1">
        <p class="font-bold text-navy-900">Demo Accounts (Password: <code class="bg-white px-1.5 py-0.5 rounded">password</code>)</p>
        <p>• Admin: <code class="text-navy-800">admin@cargotrace.test</code></p>
        <p>• Operator: <code class="text-navy-800">operator@cargotrace.test</code></p>
        <p>• Customer: <code class="text-navy-800">customer@cargotrace.test</code></p>
    </div>
</x-guest-layout>
