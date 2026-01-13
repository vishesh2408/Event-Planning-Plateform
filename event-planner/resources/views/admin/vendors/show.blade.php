@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Vendor: {{ $vendor->name }}</h2>
        <div>
            <a href="{{ route('admin.vendors.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card mb-3">
        <div class="card-body">
            <p><strong>Service:</strong> {{ $vendor->service_type }}</p>
            <p><strong>Phone:</strong> {{ $vendor->phone }}</p>
            <p><strong>Cost:</strong> ₹{{ number_format($vendor->cost ?? 0, 2) }}</p>
            <p>
                <strong>Secret:</strong>
                <code>{{ $vendor->vendor_secret ? str_repeat('*', max(8, strlen($vendor->vendor_secret)-6)) . substr($vendor->vendor_secret, -6) : '(none)' }}</code>
            </p>

            @if(!empty($events) && $events->count())
                <p><strong>Assigned events:</strong></p>
                <ul>
                    @foreach($events as $ev)
                        <li><a href="{{ route('events.show', $ev) }}">{{ $ev->title ?? 'Event #' . $ev->id }}</a> — {{ $ev->date ? $ev->date->toDateString() : '' }}</li>
                    @endforeach
                </ul>
            @endif

            @if(!empty($communications) && $communications->count())
                <p><strong>Recent communications:</strong></p>
                <ul>
                    @foreach($communications as $c)
                        <li>{{ $c->created_at->toDateTimeString() }} — {{ $c->subject ?? '(no subject)' }} — {{ Str::limit($c->message, 80) }}</li>
                    @endforeach
                </ul>
            @endif

            <div class="mt-3">
                <form id="rotate-form" action="{{ route('admin.vendors.secret.rotate', $vendor) }}" method="POST" style="display:inline-block">
                    @csrf
                    <button type="button" id="rotate-confirm" class="btn btn-warning">Rotate secret</button>
                </form>

                <form id="revoke-form" action="{{ route('admin.vendors.secret.revoke', $vendor) }}" method="POST" style="display:inline-block; margin-left:8px;">
                    @csrf
                    <button type="button" id="revoke-confirm" class="btn btn-danger">Revoke secret</button>
                </form>
            </div>
        </div>
    </div>

    <h4>Activity</h4>
    <ul class="list-group mb-4">
        @forelse($logs as $log)
            <li class="list-group-item">{{ $log->created_at->toDateTimeString() }} — {{ $log->action }} @if($log->user) by {{ $log->user->name }} @endif</li>
        @empty
            <li class="list-group-item">No activity recorded for this vendor.</li>
        @endforelse
    </ul>

    <h4>Ratings</h4>
    <ul class="list-group">
        @forelse($vendor->ratings as $rating)
            <li class="list-group-item">{{ $rating->rating }} / 5 — {{ $rating->review ?? '' }} <small class="text-muted">by {{ $rating->user->name ?? 'unknown' }}</small></li>
        @empty
            <li class="list-group-item">No ratings yet.</li>
        @endforelse
    </ul>
</div>

@push('scripts')
<script>
document.getElementById('rotate-confirm')?.addEventListener('click', function(){
    if(!confirm('Rotate vendor secret? This will invalidate the current secret. Continue?')) return;
    const form = document.getElementById('rotate-form');
    let input = form.querySelector('input[name="confirmed"]');
    if(!input){ input = document.createElement('input'); input.type = 'hidden'; input.name = 'confirmed'; input.value = '1'; form.appendChild(input); }
    form.submit();
});

document.getElementById('revoke-confirm')?.addEventListener('click', function(){
    if(!confirm('Revoke vendor secret? This will clear secret and vendors will not be able to authenticate inbound replies. Continue?')) return;
    const form = document.getElementById('revoke-form');
    let input = form.querySelector('input[name="confirmed"]');
    if(!input){ input = document.createElement('input'); input.type = 'hidden'; input.name = 'confirmed'; input.value = '1'; form.appendChild(input); }
    form.submit();
});
</script>
@endpush

@endsection
