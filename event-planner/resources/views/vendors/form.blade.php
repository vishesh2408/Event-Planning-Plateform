<div class="form-group mb-3">
    <label>Name</label>
    <input type="text" name="name" value="{{ old('name', $vendor->name ?? '') }}" class="form-control" required>
</div>

<div class="form-group mb-3">
    <label>Service Type</label>
    <input type="text" name="service_type" value="{{ old('service_type', $vendor->service_type ?? '') }}" class="form-control" required>
</div>

<div class="form-group mb-3">
    <label>Phone</label>
    <input type="text" name="phone" value="{{ old('phone', $vendor->phone ?? '') }}" class="form-control">
</div>

<div class="form-group mb-3">
    <label>Cost (₹)</label>
    <input type="number" step="0.01" name="cost" value="{{ old('cost', $vendor->cost ?? '') }}" class="form-control">
</div>

<div class="form-group mb-3">
    <label>Notes</label>
    <textarea name="notes" class="form-control">{{ old('notes', $vendor->notes ?? '') }}</textarea>
</div>
