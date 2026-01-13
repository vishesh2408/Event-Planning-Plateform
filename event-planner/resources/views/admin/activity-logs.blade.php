@extends('layouts.app')

@section('header')
    <div class="space-y-1">
        <p class="text-xs uppercase tracking-[0.3em] text-sky-400">Admin Panel</p>
        <h1 class="text-3xl font-semibold text-white">Activity Logs</h1>
        <p class="text-sm text-gray-400">Monitor system activity and user actions</p>
    </div>
@endsection

@section('content')
    <div class="max-w-7xl mx-auto space-y-6">
        <!-- Tab Navigation -->
        <div class="flex gap-2 border-b border-gray-800">
            <a href="{{ route('admin.vendors.index') }}" class="px-4 py-3 text-sm font-medium text-gray-400 hover:text-white transition-colors">
                Vendors
            </a>
            <a href="{{ route('admin.activity-logs') }}" class="px-4 py-3 text-sm font-medium border-b-2 border-sky-500 text-sky-400">
                Activity Logs
            </a>
        </div>

        <!-- Activity Logs Table -->
        @if($logs->isNotEmpty())
            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 shadow-xl shadow-gray-900/40 overflow-hidden">
                <div class="p-6 border-b border-gray-800">
                    <h3 class="text-lg font-semibold text-white">System Activity</h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-800/50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Time</th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">User</th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Action</th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Subject</th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Details</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-800">
                            @foreach($logs as $log)
                                <tr class="hover:bg-gray-800/30 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <p class="text-sm text-gray-300">{{ $log->created_at->format('M j, Y') }}</p>
                                        <p class="text-xs text-gray-500">{{ $log->created_at->format('h:i A') }}</p>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <p class="text-sm font-medium text-white">{{ optional($log->user)->name ?? 'System' }}</p>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-3 py-1 bg-sky-500/10 text-sky-400 text-xs font-medium rounded-full">
                                            {{ $log->action }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <p class="text-sm text-gray-300">
                                            {{ $log->subject_type ? class_basename($log->subject_type) . ' #' . $log->subject_id : '-' }}
                                        </p>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($log->data)
                                            <div class="max-w-md">
                                                <pre class="text-xs text-gray-400 whitespace-pre-wrap font-mono">{{ json_encode($log->data, JSON_PRETTY_PRINT) }}</pre>
                                            </div>
                                        @else
                                            <p class="text-sm text-gray-500">-</p>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($logs->hasPages())
                    <div class="p-6 border-t border-gray-800">
                        {{ $logs->links() }}
                    </div>
                @endif
            </div>
        @else
            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-16 shadow-xl shadow-gray-900/40">
                <div class="text-center">
                    <div class="inline-flex items-center justify-center w-20 h-20 bg-gray-800/50 rounded-full mb-4">
                        <i class="bi bi-clock-history text-4xl text-gray-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-white mb-2">No Activity Logs</h3>
                    <p class="text-gray-400">No system activity has been logged yet.</p>
                </div>
            </div>
        @endif
    </div>
@endsection
