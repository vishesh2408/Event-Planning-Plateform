@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Vendor Secret Management</h2>

    <div class="mt-3 border border-gray-200 p-3 rounded-md max-w-2xl">
        <h4>{{ $vendor->name }}</h4>
        <p>Service: {{ $vendor->service_type }}</p>

        @if(session('new_secret'))
            <div class="bg-gray-100 p-2 rounded mb-2">
                <strong>New secret (copy this now):</strong>
                <div class="mt-2 flex gap-2 items-center">
                    <code id="new-secret" class="px-2 py-1 bg-white border">{{ session('new_secret') }}</code>
                    <button class="btn" id="copy-new">Copy</button>
                </div>
                <small class="text-muted">This secret will not be shown again. Store it securely or share with the vendor.</small>
            </div>
        @endif

        <div class="mb-2">
            <label>Current secret</label>
            <div class="flex gap-2 items-center mt-2">
                <code id="current-secret" class="px-2 py-1 bg-white border">{{ $vendor->vendor_secret ? str_repeat('*', max(8, strlen($vendor->vendor_secret)-6)) . ($vendor->vendor_secret ? substr($vendor->vendor_secret, -6) : '') : '(none)' }}</code>
                <button class="btn" id="reveal">Show</button>
                    <form id="rotate-vendor-form" method="POST" action="{{ route('admin.vendors.secret.rotate', $vendor) }}" class="inline">
                        @csrf
                        <!-- Rotation requires a confirmation to proceed. A small client-side confirmation will attach the required 'confirmed' value. -->
                        <button id="rotate-vendor-button" class="danger-button" type="button">Rotate secret</button>
                    </form>

                    <script>
                        (function(){
                            const btn = document.getElementById('rotate-vendor-button');
                            const form = document.getElementById('rotate-vendor-form');
                            btn && btn.addEventListener('click', function(){
                                const ok = confirm('Rotate vendor secret? This will invalidate the current secret and cannot be undone. Are you sure?');
                                if(!ok) return;
                                // attach confirmation token expected by server
                                let input = form.querySelector('input[name="confirmed"]');
                                if(!input){ input = document.createElement('input'); input.type = 'hidden'; input.name = 'confirmed'; input.value = '1'; form.appendChild(input); }
                                form.submit();
                            });
                        })();
                    </script>
            </div>
        </div>

        <div class="mt-3">
            <a href="{{ route('vendors.index') }}" class="btn btn-secondary">Back to vendors</a>
        </div>
    </div>
</div>

<script>
document.getElementById('reveal')?.addEventListener('click', function(){
    const el = document.getElementById('current-secret');
    @if($vendor->vendor_secret)
        el.textContent = '{{ $vendor->vendor_secret }}';
    @else
        el.textContent = '(none)';
    @endif
});

document.getElementById('copy-new')?.addEventListener('click', function(){
    const el = document.getElementById('new-secret');
    if(!el) return;
    navigator.clipboard?.writeText(el.textContent || '');
    alert('Copied to clipboard');
});
</script>

@endsection
