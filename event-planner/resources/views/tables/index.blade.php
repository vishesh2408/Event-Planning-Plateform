@extends('layouts.app')

@section('content')
<div class="space-y-10">
    <section class="rounded-2xl bg-slate-900/70 p-6 text-white shadow-xl shadow-slate-900/40">
        <h1 class="text-2xl font-semibold">Table Management</h1>
        <p class="mt-2 text-sm text-slate-300">
            Pick an event to open the seating builder, create new tables, or rebalance guests.
        </p>
    </section>

    @if($events->isEmpty())
        <div class="rounded-2xl border border-dashed border-slate-800 bg-slate-950/40 p-10 text-center text-slate-300">
            <p class="text-lg font-medium">No events available</p>
            <p class="mt-2 text-sm">Create an event first to configure seating layouts.</p>
            <a
                href="{{ route('events.create') }}"
                class="mt-6 inline-flex items-center justify-center rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-600/30 transition hover:bg-indigo-500"
            >
                Create Event
            </a>
        </div>
    @else
        <div class="grid gap-6 lg:grid-cols-2">
            @foreach($events as $event)
                <div class="rounded-2xl bg-slate-900/60 p-6 text-white shadow-lg shadow-slate-900/40 transition hover:-translate-y-1 hover:shadow-indigo-500/30">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs uppercase tracking-[0.2em] text-slate-500">Event</p>
                            <h2 class="text-xl font-semibold">{{ $event->title }}</h2>
                        </div>
                        <span class="rounded-full bg-slate-800 px-3 py-1 text-xs text-slate-300">
                            {{ $event->tables_count ?? 0 }} tables
                        </span>
                    </div>

                    <dl class="mt-5 grid grid-cols-2 gap-4 text-sm text-slate-300">
                        <div>
                            <dt class="text-slate-500">Date</dt>
                            <dd>
                                {{ optional($event->event_date ?? $event->date)->format('M d, Y') ?? 'No date set' }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-slate-500">Capacity</dt>
                            <dd>{{ $event->seating_capacity ?? '—' }}</dd>
                        </div>
                    </dl>

                    <div class="mt-6 flex flex-wrap gap-3">
                        <a
                            href="{{ route('events.seating.index', $event) }}"
                            class="inline-flex flex-1 items-center justify-center rounded-xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-md shadow-indigo-600/30 transition hover:bg-indigo-500"
                        >
                            Open Seating Builder
                        </a>
                        <a
                            href="{{ route('events.edit', $event) }}"
                            class="inline-flex items-center justify-center rounded-xl border border-slate-700 px-4 py-2 text-sm font-semibold text-slate-200 transition hover:border-indigo-500 hover:text-white"
                        >
                            Edit Event
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
