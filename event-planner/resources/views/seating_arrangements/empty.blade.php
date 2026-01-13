@extends('layouts.app')

@section('content')
<div class="rounded-2xl bg-slate-900/70 p-10 text-center text-white shadow-xl shadow-slate-900/40">
    <p class="text-lg font-semibold">No events available yet</p>
    <p class="mt-2 text-sm text-slate-300">Create your first event to unlock seating arrangements.</p>
    <a
        href="{{ route('events.create') }}"
        class="mt-6 inline-flex items-center justify-center rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-600/30 transition hover:bg-indigo-500"
    >
        Create Event
    </a>
</div>
@endsection
