{{-- @extends('layouts.app')

@section('content')
<!-- form partial styles removed; use Tailwind utilities/components instead -->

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

        <div class="form-group">
            <label for="title" class="form-label">Title</label>
            <input type="text" name="title" id="title" class="form-input" value="{{ old('title') }}" required>
        </div>
        <div class="form-group-grid">
            <div class="form-group">
                <label for="location" class="form-label">Location</label>
                <input type="text" name="location" id="location" class="form-input" value="{{ old('location') }}">
            </div>

            <div class="form-group">
                <label for="budget" class="form-label">Budget</label>
                <input type="number" step="0.01" name="budget" id="budget" class="form-input" value="{{ old('budget') }}">
            </div>

            <div class="form-group">
                <label for="type" class="form-label">Type</label>
                <input type="text" name="type" id="type" class="form-input" value="{{ old('type') }}">
            </div>
        </div>
        <div class="form-group-grid">
            <div class="form-group">
                <label for="start_time" class="form-label">Start Time</label>
                <input type="datetime-local" name="start_time" class="form-input" required>
            </div>

            <div class="form-group">
                <label for="end_time" class="form-label">End Time</label>
                <input type="datetime-local" name="end_time" class="form-input" required>
            </div>
            <div class="form-group">
                <label for="vendor_id" class="form-label">Select Vendor</label>
                <select name="vendor_id" id="vendor_id" class="form-select">
                    <option value="">-- None --</option>
                    @foreach($vendors as $vendor)
                        <option value="{{ $vendor->id }}" {{ old('vendor_id') == $vendor->id ? 'selected' : '' }}>
                            {{ $vendor->name }} ({{ $vendor->service_type }})
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <button type="submit" class="submit-button">Create Event</button>
    </form>
</div>

<!-- Background animation removed -->
</script>
@endsection --}} 
