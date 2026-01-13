@extends('layouts.app')

@section('title', 'Timeline for ' . $event->name)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold text-gray-900">Timeline for {{ $event->name }}</h1>
        <a href="{{ route('timelines.create', $event) }}" class="inline-flex items-center text-indigo-600 hover:text-indigo-800">Add Task</a>
    </div>

    @if(session('success'))
        <div class="mb-4 rounded-md bg-green-50 p-4" data-auto-dismiss data-auto-dismiss-delay="4500">
            <p class="text-sm text-green-700">{{ session('success') }}</p>
        </div>
    @endif

    @if($timelines->isEmpty())
        <p>No timeline tasks available for this event.</p>
    @else
        <div class="bg-white border border-gray-200 rounded-lg overflow-hidden shadow-sm">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Task</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Start Time</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">End Time</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Note</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($timelines as $timeline)
                        <tr>
                            <td class="px-4 py-3">{{ $timeline->task }}</td>
                            <td class="px-4 py-3">{{ $timeline->start_time }}</td>
                            <td class="px-4 py-3">{{ $timeline->end_time }}</td>
                            <td class="px-4 py-3">{{ $timeline->note }}</td>
                            <td class="px-4 py-3">
                                <a href="{{ route('timelines.edit', $timeline) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</a>
                                <form action="{{ route('timelines.destroy', $timeline) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection









{{-- @extends('layouts.app')

@section('title', 'Timeline for ' . $event->name)

@section('content')
    <h1 class="text-2xl font-semibold mb-4">Timeline for {{ $event->name }}</h1>

    <a href="{{ route('timelines.create', $event) }}" class="text-blue-500 mb-4 inline-block">Add Timeline Task</a>

    @if($timelines->isEmpty())
        <p>No timeline tasks available for this event.</p>
    @else
        <table class="min-w-full bg-white border border-gray-200 rounded-lg">
            <thead>
                <tr class="text-left bg-gray-100">
                    <th class="px-4 py-2">Task</th>
                    <th class="px-4 py-2">Start Time</th>
                    <th class="px-4 py-2">End Time</th>
                    <th class="px-4 py-2">Note</th>
                    <th class="px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($timelines as $timeline)
                    <tr>
                        <td class="px-4 py-2">{{ $timeline->task }}</td>
                        <td class="px-4 py-2">{{ $timeline->start_time }}</td>
                        <td class="px-4 py-2">{{ $timeline->end_time }}</td>
                        <td class="px-4 py-2">{{ $timeline->note }}</td>
                        <td class="px-4 py-2">
                            <a href="{{ route('timelines.edit', $timeline) }}" class="text-blue-500">Edit</a>
                            <form action="{{ route('timelines.destroy', $timeline) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection --}}
