{{-- @extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Event</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Whoops!</strong> Please fix the following errors:
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>• {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('events.update', $event->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Vendor Dropdown --}}
        {{-- <div class="form-group mb-3">
            <label for="vendor_id">Select Vendor</label>
            <select name="vendor_id" id="vendor_id" class="form-control">
                <option value="">-- None --</option>
                @foreach($vendors as $vendor)
                    <option value="{{ $vendor->id }}"
                        {{ $event->vendor_id == $vendor->id ? 'selected' : '' }}>
                        {{ $vendor->name }} ({{ $vendor->service_type }})
                    </option>
                @endforeach
            </select>
        </div> --}}

        {{-- Other event fields --}}
        {{-- @include('events.partials.form', ['buttonText' => 'Update Event'])

    </form>
</div>
@endsection --}} 






@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Event</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Whoops!</strong> Please fix the following errors:
            <ul class="error-list">
                @foreach ($errors->all() as $error)
                    <li>• {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('events.update', $event->id) }}" method="POST">
        @csrf
        @method('PUT')

    {{-- All form fields (including vendor select) are in the included partial --}}
    @include('events.form', ['buttonText' => 'Update Event'])

    </form>
</div>
@include('vendors._inline_modal')
<!-- inline styles removed; use Tailwind utilities instead -->
@endsection

