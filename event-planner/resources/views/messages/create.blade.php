@extends('layouts.app')

@section('title', 'New Message')

@section('content')
<div class="max-w-3xl mx-auto">
    <header class="mb-6">
        <h1 class="text-2xl font-semibold text-white">Compose Message</h1>
        <p class="text-sm text-gray-400">Create a quick message to a recipient.</p>
    </header>

    <section class="rounded-2xl bg-gray-900/70 p-6 shadow-xl shadow-gray-900/40">
        <form method="POST" action="{{ route('messages.store') }}">
            @csrf

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-300">Recipient</label>
                <select name="recipient_type" id="recipient_type" class="mt-1 block w-full rounded-md bg-gray-800 border border-gray-700 px-3 py-2 text-gray-100">
                    <option value="user">User</option>
                    <option value="guest">Guest</option>
                    <option value="vendor">Vendor</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-300">Select recipient</label>
                <select name="recipient_id" id="recipient_id" class="mt-1 block w-full rounded-md bg-gray-800 border border-gray-700 px-3 py-2 text-gray-100">
                    <optgroup label="Users">
                        @foreach($users as $u)
                            <option data-type="user" value="{{ $u->id }}">{{ $u->name }} &lt;{{ $u->email }}&gt;</option>
                        @endforeach
                    </optgroup>
                    <optgroup label="Guests">
                        @foreach($guests as $g)
                            <option data-type="guest" value="{{ $g->id }}">{{ $g->name }} &lt;{{ $g->email }}&gt;</option>
                        @endforeach
                    </optgroup>
                    <optgroup label="Vendors">
                        @foreach($vendors as $v)
                            <option data-type="vendor" value="{{ $v->id }}">{{ $v->name }}</option>
                        @endforeach
                    </optgroup>
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-300">Subject</label>
                <input name="subject" class="mt-1 block w-full rounded-md bg-gray-800 border border-gray-700 px-3 py-2 text-gray-100">
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-300">Message</label>
                <textarea name="message" rows="6" class="mt-1 block w-full rounded-md bg-gray-800 border border-gray-700 px-3 py-2 text-gray-100"></textarea>
            </div>

            <div class="flex items-center gap-3">
                <button class="inline-flex items-center gap-2 rounded-full bg-emerald-500 px-4 py-2 text-sm font-semibold text-white">Send</button>
                <a href="{{ route('messages.index') }}" class="text-sm text-gray-400">Cancel</a>
            </div>
        </form>
    </section>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const recipientSelect = document.getElementById('recipient_id');
    const typeSelect = document.getElementById('recipient_type');
    if (!recipientSelect || !typeSelect) return;

    recipientSelect.addEventListener('change', function () {
        const opt = recipientSelect.selectedOptions[0];
        if (opt && opt.dataset && opt.dataset.type) {
            typeSelect.value = opt.dataset.type;
        }
    });
});
</script>
@endpush
