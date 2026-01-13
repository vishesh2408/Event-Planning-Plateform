@extends('layouts.app')

@section('title', 'Messages')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <header class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-white">Messages</h1>
            <p class="text-sm text-gray-400">All communications and inbox items.</p>
        </div>
        <div>
            <a href="{{ route('messages.create') }}" class="inline-flex items-center gap-2 rounded-full bg-emerald-500 px-4 py-2 text-sm font-semibold text-white">New Message</a>
        </div>
    </header>

    <section class="rounded-2xl bg-gray-900/70 p-6 shadow-xl shadow-gray-900/40">
        @if($messages->count())
            <ul class="space-y-4">
                @foreach($messages as $m)
                    <li class="flex items-start justify-between gap-4 rounded-lg border border-gray-800 p-4">
                        <div>
                            <div class="text-sm text-gray-300 font-medium">{{ $m->subject ?? '(no subject)' }}</div>
                            <div class="text-xs text-gray-500">From: {{ $m->sender_type }} #{{ $m->sender_id }} · {{ $m->created_at->diffForHumans() }}</div>
                            <div class="mt-2 text-sm text-gray-300">{{ \Illuminate\Support\Str::limit($m->message, 200) }}</div>
                        </div>
                        <div class="flex-shrink-0">
                            <a href="{{ route('messages.show', $m) }}" class="text-sky-400 hover:underline">Open</a>
                        </div>
                    </li>
                @endforeach
            </ul>

            <div class="mt-6">
                {{ $messages->links() }}
            </div>
        @else
            <div class="text-center text-gray-400">No messages yet.</div>
        @endif
    </section>
</div>
@endsection
