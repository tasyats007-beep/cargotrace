<x-guest-layout>
    <div class="mb-6">
        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blush-100 text-navy-900">Customer Registration</span>
        <h1 class="text-2xl font-bold text-navy-900 mt-2">Create your account</h1>
        <p class="text-sm text-slate-500 mt-1">Track your shipments and receive delay alerts.</p>
    </div>

    @if($errors->any())
        <div class="mb-4 rounded-xl bg-red-50 border border-red-200 p-3 text-sm text-red-700">
            <ul class="list-disc list-inside space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="block text-sm font-semibold text-navy-900 mb-1">Full Name / Company</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                   class="w-full px-3.5 py-2.5 rounded-xl border border-ice-200 bg-ice-50/50 text-sm focus:outline-none focus:ring-2 focus:ring-navy-600">
        </div>

        <div>
            <label for="email" class="block text-sm font-semibold text-navy-900 mb-1">Email Address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required
                   class="w-full px-3.5 py-2.5 rounded-xl border border-ice-200 bg-ice-50/50 text-sm focus:outline-none focus:ring-2 focus:ring-navy-600">
        </div>

        <div>
            <label for="password" class="block text-sm font-semibold text-navy-900 mb-1">Password</label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                   class="w-full px-3.5 py-2.5 rounded-xl border border-ice-200 bg-ice-50/50 text-sm focus:outline-none focus:ring-2 focus:ring-navy-600">
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-semibold text-navy-900 mb-1">Confirm Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required
                   class="w-full px-3.5 py-2.5 rounded-xl border border-ice-200 bg-ice-50/50 text-sm focus:outline-none focus:ring-2 focus:ring-navy-600">
        </div>

        <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-royal-600 hover:bg-royal-700 text-white font-semibold text-sm transition shadow-sm">
            Register Account
        </button>
    </form>

    <div class="mt-6 pt-5 border-t border-ice-200 text-center text-sm text-slate-600">
        Already registered?
        <a href="{{ route('login') }}" class="font-semibold text-royal-600 hover:underline">Sign In</a>
    </div>
</x-guest-layout>
