@extends('layouts.app')

@section('header')
    <div class="space-y-1 px-4 sm:px-0">
        <p class="text-xs uppercase tracking-[0.3em] text-sky-400">Admin Panel</p>
        <h1 class="text-2xl sm:text-3xl font-semibold text-white">Users Management</h1>
        <p class="text-sm text-gray-400">Manage all platform users</p>
    </div>
@endsection

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <!-- User Stats -->
        <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-4 sm:p-6 shadow-xl shadow-gray-900/40">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs sm:text-sm text-gray-400">Total Users</p>
                        <p class="text-2xl sm:text-3xl font-bold text-white mt-1 sm:mt-2">{{ $totalUsers }}</p>
                    </div>
                    <div class="w-10 h-10 sm:w-14 sm:h-14 bg-sky-500/10 rounded-xl flex items-center justify-center">
                        <i class="bi bi-people text-2xl sm:text-3xl text-sky-400"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-6 shadow-xl shadow-gray-900/40">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-400">Planners</p>
                        <p class="text-3xl font-bold text-emerald-400 mt-2">{{ $planners }}</p>
                    </div>
                    <div class="w-14 h-14 bg-emerald-500/10 rounded-xl flex items-center justify-center">
                        <i class="bi bi-person-badge text-3xl text-emerald-400"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-6 shadow-xl shadow-gray-900/40">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-400">Vendors</p>
                        <p class="text-3xl font-bold text-purple-400 mt-2">{{ $vendors }}</p>
                    </div>
                    <div class="w-14 h-14 bg-purple-500/10 rounded-xl flex items-center justify-center">
                        <i class="bi bi-building text-3xl text-purple-400"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-6 shadow-xl shadow-gray-900/40">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-400">Guests</p>
                        <p class="text-3xl font-bold text-amber-400 mt-2">{{ $guests }}</p>
                    </div>
                    <div class="w-14 h-14 bg-amber-500/10 rounded-xl flex items-center justify-center">
                        <i class="bi bi-person text-3xl text-amber-400"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Users Table -->
        @if($users->isNotEmpty())
            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 shadow-xl shadow-gray-900/40 overflow-hidden">
                <div class="p-6 border-b border-gray-800">
                    <h3 class="text-lg font-semibold text-white">All Users</h3>
                </div>

                <div class="overflow-x-auto -mx-4 sm:mx-0">
                    <table class="w-full min-w-[640px]">
                        <thead class="bg-gray-800/50">
                            <tr>
                                <th class="px-4 sm:px-6 py-3 sm:py-4 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">User</th>
                                <th class="px-4 sm:px-6 py-3 sm:py-4 text-left text-xs font-medium text-gray-400 uppercase tracking-wider hidden sm:table-cell">Email</th>
                                <th class="px-4 sm:px-6 py-3 sm:py-4 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Role</th>
                                <th class="px-4 sm:px-6 py-3 sm:py-4 text-left text-xs font-medium text-gray-400 uppercase tracking-wider hidden md:table-cell">Joined</th>
                                <th class="px-4 sm:px-6 py-3 sm:py-4 text-right text-xs font-medium text-gray-400 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-800">
                            @foreach($users as $user)
                                <tr class="hover:bg-gray-800/30 transition-colors">
                                    <td class="px-4 sm:px-6 py-3 sm:py-4">
                                        <div class="flex items-center">
                                            <div class="w-8 h-8 sm:w-10 sm:h-10 bg-gradient-to-br from-sky-500 to-purple-500 rounded-full flex items-center justify-center text-white font-semibold text-sm">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </div>
                                            <div class="ml-2 sm:ml-3 min-w-0">
                                                <p class="text-xs sm:text-sm font-medium text-white truncate">{{ $user->name }}</p>
                                                <p class="text-xs text-gray-400 truncate sm:hidden">{{ $user->email }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 sm:px-6 py-3 sm:py-4 hidden sm:table-cell">
                                        <p class="text-sm text-gray-300 truncate max-w-[200px]">{{ $user->email }}</p>
                                    </td>
                                    <td class="px-4 sm:px-6 py-3 sm:py-4">
                                        @if($user->role === 'planner')
                                            <span class="px-2 sm:px-3 py-1 bg-emerald-500/10 text-emerald-400 text-xs font-medium rounded-full">Planner</span>
                                        @elseif($user->role === 'vendor')
                                            <span class="px-2 sm:px-3 py-1 bg-purple-500/10 text-purple-400 text-xs font-medium rounded-full">Vendor</span>
                                        @elseif($user->role === 'guest')
                                            <span class="px-2 sm:px-3 py-1 bg-amber-500/10 text-amber-400 text-xs font-medium rounded-full">Guest</span>
                                        @else
                                            <span class="px-2 sm:px-3 py-1 bg-gray-500/10 text-gray-400 text-xs font-medium rounded-full">{{ ucfirst($user->role) }}</span>
                                        @endif
                                    </td>
                                    <td class="px-4 sm:px-6 py-3 sm:py-4 hidden md:table-cell">
                                        <p class="text-sm text-gray-400">{{ \Carbon\Carbon::parse($user->created_at)->format('M j, Y') }}</p>
                                    </td>
                                    <td class="px-4 sm:px-6 py-3 sm:py-4 text-right">
                                        <a href="{{ route('admin.users.show', $user) }}" class="text-sky-400 hover:text-sky-300 text-xs sm:text-sm font-medium transition-colors">
                                            View Details
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-16 shadow-xl shadow-gray-900/40">
                <div class="text-center">
                    <div class="inline-flex items-center justify-center w-20 h-20 bg-gray-800/50 rounded-full mb-4">
                        <i class="bi bi-people text-4xl text-gray-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-white mb-2">No Users Found</h3>
                    <p class="text-gray-400">No users registered on the platform yet.</p>
                </div>
            </div>
        @endif
    </div>
@endsection
