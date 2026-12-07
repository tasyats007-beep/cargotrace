@extends('layouts.app')

@section('title', 'User Management')
@section('header', 'User & Role Management')

@section('content')
<div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-white rounded-2xl p-6 border border-ice-200 shadow-sm">
        <h2 class="font-bold text-navy-900 mb-4">Registered Users</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs uppercase text-slate-400 border-b border-ice-200">
                    <tr>
                        <th class="py-2.5 pr-3">Name</th>
                        <th class="py-2.5 pr-3">Email</th>
                        <th class="py-2.5 pr-3">Role</th>
                        <th class="py-2.5 text-right">Update Role</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ice-100">
                    @foreach($users as $u)
                        <tr>
                            <td class="py-3 pr-3 font-semibold text-navy-900">{{ $u->name }}</td>
                            <td class="py-3 pr-3 text-slate-600 text-xs">{{ $u->email }}</td>
                            <td class="py-3 pr-3">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold uppercase
                                    {{ $u->role === 'admin' ? 'bg-blush-100 text-navy-900' : ($u->role === 'operator' ? 'bg-blue-50 text-blue-700' : 'bg-slate-100 text-slate-700') }}">
                                    {{ $u->role }}
                                </span>
                            </td>
                            <td class="py-3 text-right">
                                <form method="POST" action="{{ route('admin.users.role', $u) }}" class="inline-flex items-center gap-1.5">
                                    @csrf
                                    @method('PATCH')
                                    <select name="role" class="px-2 py-1 rounded-lg border border-ice-200 text-xs bg-white">
                                        <option value="admin" {{ $u->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                        <option value="operator" {{ $u->role === 'operator' ? 'selected' : '' }}>Operator</option>
                                        <option value="customer" {{ $u->role === 'customer' ? 'selected' : '' }}>Customer</option>
                                    </select>
                                    <button type="submit" class="px-2.5 py-1 rounded-lg bg-royal-600 text-white text-xs font-semibold">Save</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $users->links() }}</div>
    </div>

    <div class="bg-white rounded-2xl p-6 border border-ice-200 shadow-sm h-fit">
        <h2 class="font-bold text-navy-900 mb-4">Add New User</h2>
        <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-3 text-sm">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-navy-900 mb-1">Full Name *</label>
                <input type="text" name="name" required class="w-full px-3 py-2 rounded-xl border border-ice-200 bg-ice-50/50">
            </div>
            <div>
                <label class="block text-xs font-semibold text-navy-900 mb-1">Email *</label>
                <input type="email" name="email" required class="w-full px-3 py-2 rounded-xl border border-ice-200 bg-ice-50/50">
            </div>
            <div>
                <label class="block text-xs font-semibold text-navy-900 mb-1">Password (min 8 chars) *</label>
                <input type="password" name="password" required minlength="8" class="w-full px-3 py-2 rounded-xl border border-ice-200 bg-ice-50/50">
            </div>
            <div>
                <label class="block text-xs font-semibold text-navy-900 mb-1">Role *</label>
                <select name="role" required class="w-full px-3 py-2 rounded-xl border border-ice-200 bg-ice-50/50">
                    <option value="operator">Logistics Operator</option>
                    <option value="customer">Customer</option>
                    <option value="admin">Administrator</option>
                </select>
            </div>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-royal-600 hover:bg-royal-700 text-white font-semibold text-xs">
                Create User
            </button>
        </form>
    </div>
</div>
@endsection
