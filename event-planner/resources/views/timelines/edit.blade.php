@extends('layouts.app')

@section('title', 'Edit Timeline Task')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <a href="{{ route('timelines.index', $timeline->event) }}" class="text-sm text-gray-500 hover:text-gray-700">&larr; Back to timeline</a>
        <h1 class="mt-2 text-2xl font-semibold text-gray-900">Edit Timeline Task for {{ $timeline->event->name }}</h1>
        <p class="text-sm text-gray-500">Update the schedule details and keep your event plan accurate.</p>
    </div>

    @if($errors->any())
        <div class="mb-6 rounded-md border border-red-200 bg-red-50 p-4">
            <p class="text-sm font-semibold text-red-800">Please fix the following:</p>
            <ul class="mt-2 list-disc space-y-1 pl-5 text-sm text-red-700">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="rounded-xl border border-gray-200 bg-white shadow-sm">
        <form action="{{ route('timelines.update', $timeline) }}" method="POST" class="p-6 space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="task" class="block text-sm font-medium text-gray-700">Task</label>
                <input
                    type="text"
                    id="task"
                    name="task"
                    value="{{ old('task', $timeline->task) }}"
                    required
                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                >
            </div>

            <div class="grid gap-6 md:grid-cols-2">
                <div>
                    <label for="start_time" class="block text-sm font-medium text-gray-700">Start Time</label>
                    <input
                        type="datetime-local"
                        id="start_time"
                        name="start_time"
                        value="{{ old('start_time', $timeline->start_time->format('Y-m-d\TH:i')) }}"
                        required
                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                    >
                </div>
                <div>
                    <label for="end_time" class="block text-sm font-medium text-gray-700">End Time</label>
                    <input
                        type="datetime-local"
                        id="end_time"
                        name="end_time"
                        value="{{ old('end_time', $timeline->end_time->format('Y-m-d\TH:i')) }}"
                        required
                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                    >
                </div>
            </div>

            <div>
                <label for="note" class="block text-sm font-medium text-gray-700">Note</label>
                <textarea
                    id="note"
                    name="note"
                    rows="4"
                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">{{ old('note', $timeline->note) }}</textarea>
            </div>

            <div class="flex items-center justify-end gap-3">
                <a href="{{ route('timelines.index', $timeline->event) }}" class="text-sm font-medium text-gray-500 hover:text-gray-700">Cancel</a>
                <button type="submit" class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    Update Task
                </button>
            </div>
        </form>
    </div>
</div>
@endsection









{{-- @extends('layouts.app')

@section('title', 'Edit Timeline Task')

@section('content')
    <h1 class="text-2xl font-semibold mb-4">Edit Timeline Task for Event: {{ $timeline->event->name }}</h1>

    <form action="{{ route('timelines.update', $timeline) }}" method="POST">
        @csrf
        @extends('layouts.app')

        @section('title', 'Edit Timeline Task')

        @section('content')
        <div class="max-w-3xl mx-auto px-4 py-8">
            <h1 class="text-2xl font-semibold mb-4">Edit Timeline Task for Event: {{ $timeline->event->name }}</h1>

            <form action="{{ route('timelines.update', $timeline) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <label for="task" class="block text-gray-700 mb-1">Task</label>
                    <input type="text" id="task" name="task" class="w-full p-2 border border-gray-300 rounded" value="{{ old('task', $timeline->task) }}" required>
                </div>
                <div class="mb-4">
                    <label for="start_time" class="block text-gray-700 mb-1">Start Time</label>
                    <input type="datetime-local" id="start_time" name="start_time" class="w-full p-2 border border-gray-300 rounded" value="{{ old('start_time', $timeline->start_time->format('Y-m-d\\TH:i')) }}" required>
                </div>
                <div class="mb-4">
                    <label for="end_time" class="block text-gray-700 mb-1">End Time</label>
                    <input type="datetime-local" id="end_time" name="end_time" class="w-full p-2 border border-gray-300 rounded" value="{{ old('end_time', $timeline->end_time->format('Y-m-d\\TH:i')) }}" required>
                </div>
                <div class="mb-4">
                    <label for="note" class="block text-gray-700 mb-1">Note</label>
                    <textarea id="note" name="note" class="w-full p-2 border border-gray-300 rounded">{{ old('note', $timeline->note) }}</textarea>
                </div>
                <button type="submit" class="bg-indigo-600 text-white py-2 px-4 rounded">Update Task</button>
            </form>
        </div>
        @endsection
