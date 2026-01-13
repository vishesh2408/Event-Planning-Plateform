@csrf

<div class="mb-4">
    <label>Category</label>
    <input type="text" name="category" value="{{ old('category', $budget->category ?? '') }}" required class="w-full p-2 border rounded">
</div>

<div class="mb-4">
    <label>Allocated Amount</label>
    <input type="number" step="0.01" name="allocated_amount" value="{{ old('allocated_amount', $budget->allocated_amount ?? '') }}" required class="w-full p-2 border rounded">
</div>

<div class="mb-4">
    <label>Spent Amount</label>
    <input type="number" step="0.01" name="spent_amount" value="{{ old('spent_amount', $budget->spent_amount ?? '') }}" class="w-full p-2 border rounded">
</div>

<div class="mb-4">
    <label>Note</label>
    <textarea name="note" class="w-full p-2 border rounded">{{ old('note', $budget->note ?? '') }}</textarea>
</div>

<button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">
    {{ isset($budget) ? 'Update' : 'Create' }}
</button>
