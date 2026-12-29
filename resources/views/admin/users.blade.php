@extends('layouts.admin')

@section('header', 'Users & Roles')

@section('content')
<div class="space-y-6">
    <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-5 shadow-sm flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <search class="flex-1">
            <form action="{{ route('admin.users.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
                <label for="admin-user-search" class="sr-only">Search users</label>
                <input id="admin-user-search" type="search" name="search" value="{{ request('search') }}" placeholder="Search by name or email..."
                       class="flex-1 min-w-48 px-4 py-2 rounded-xl border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-sm text-gray-900 dark:text-white">
                <label for="admin-role-filter" class="sr-only">Filter by role</label>
                <select id="admin-role-filter" name="role" class="px-3 py-2 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-sm text-gray-900 dark:text-white">
                    <option value="all" @selected(($role ?? 'all') === 'all')>All Roles</option>
                    <option value="customer" @selected(($role ?? 'all') === 'customer')>Customers</option>
                    <option value="seller" @selected(($role ?? 'all') === 'seller')>Sellers</option>
                    <option value="admin" @selected(($role ?? 'all') === 'admin')>Admins</option>
                </select>
                <button type="submit" class="px-4 py-2 rounded-xl bg-gray-900 dark:bg-gray-700 text-white text-sm font-medium">Filter</button>
            </form>
        </search>
        <p class="text-xs font-medium text-gray-500 dark:text-gray-400">{{ $users->total() }} registered accounts</p>
    </div>

    <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden">
        <div class="table-region" tabindex="0" role="region" aria-label="User accounts management">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800">
                <caption class="sr-only">Registered platform users and role assignments</caption>
                <thead class="bg-gray-50 dark:bg-gray-800/60">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500 dark:text-gray-400">User</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500 dark:text-gray-400">Activity</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500 dark:text-gray-400">Joined</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500 dark:text-gray-400">Role</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                    @forelse($users as $user)
                        <tr>
                            <th scope="row" class="px-6 py-4 text-left">
                                <p class="text-sm font-semibold text-gray-900 dark:text-white">
                                    {{ $user->name }}
                                    @if($user->id === auth()->id())
                                        <span class="ml-1 text-xs font-normal text-indigo-600 dark:text-indigo-400">(You)</span>
                                    @endif
                                </p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ $user->email }}</p>
                            </th>
                            <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-600 dark:text-gray-400">
                                {{ $user->orders_count }} orders &bull; {{ $user->products_count }} products
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">{{ $user->created_at->format('M d, Y') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <form action="{{ route('admin.users.update-role', $user) }}" method="POST" class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <label for="role-{{ $user->id }}" class="sr-only">Role for {{ $user->name }}</label>
                                    <select id="role-{{ $user->id }}" name="role" @disabled($user->id === auth()->id())
                                            class="px-2.5 py-1.5 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-xs font-semibold text-gray-900 dark:text-white disabled:opacity-60">
                                        @foreach(['customer', 'seller', 'admin'] as $r)
                                            <option value="{{ $r }}" @selected($user->role === $r)>{{ ucfirst($r) }}</option>
                                        @endforeach
                                    </select>
                                    @if($user->id !== auth()->id())
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold transition-colors">
                                            Update
                                        </button>
                                    @endif
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-10 text-center text-sm text-gray-500 dark:text-gray-400">No users found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="flex justify-end">
        {{ $users->links() }}
    </div>
</div>
@endsection
