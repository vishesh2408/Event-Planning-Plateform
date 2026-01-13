{{-- @extends('layouts.app')

@section('content')
<div class="container">
    <h2>Create Event</h2>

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

    <form action="{{ route('events.store') }}" method="POST">
        @csrf

        {{-- Include reusable form fields --}}
        {{-- @include('events.partials.form', ['buttonText' => 'Create Event']) --}}

        {{-- Vendor selection dropdown --}}
        {{-- <div class="form-group mb-3">
            <label for="vendor_id">Select Vendor</label>
            <select name="vendor_id" id="vendor_id" class="form-control">
                <option value="">-- None --</option>
                @foreach($vendors as $vendor)
                    <option value="{{ $vendor->id }}"
                        {{ old('vendor_id') == $vendor->id ? 'selected' : '' }}>
                        {{ $vendor->name }} ({{ $vendor->service_type }})
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Create Event</button>
    </form>
</div>
@endsection --}} 


@extends('layouts.app')

@section('content')

<div class="form-container">
    <h2 class="form-title">Create Event</h2>

    @if ($errors->any())
        <div class="error-box">
            <strong>Whoops!</strong> Please fix the following errors:
            <ul>
                @foreach ($errors->all() as $error)
                    <li>• {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('events.store') }}" method="POST">
        @csrf
        @include('events.form', ['buttonText' => 'Create Event'])
    </form>
</div>

@include('vendors._inline_modal')

<!-- Background animation removed -->
</script>
@endsection

