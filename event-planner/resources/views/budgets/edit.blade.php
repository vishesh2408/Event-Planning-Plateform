@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Budget for {{ $event->title }}</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('budgets.update', [$event, $budget]) }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Category</label>
            <input name="category" class="form-control" value="{{ old('category', $budget->category) }}" required>
        </div>

        <div class="form-group">
            <label>Allocated Amount</label>
            <input name="allocated_amount" type="number" step="0.01" class="form-control" value="{{ old('allocated_amount', $budget->allocated_amount) }}" required>
        </div>

        <div class="form-group">
            <label>Spent Amount</label>
            <input name="spent_amount" type="number" step="0.01" class="form-control" value="{{ old('spent_amount', $budget->spent_amount) }}">
        </div>

        <div class="form-group">
            <label>Note</label>
            <textarea name="note" class="form-control">{{ old('note', $budget->note) }}</textarea>
        </div>

        <button class="btn btn-primary mt-2">Update</button>
    </form>
</div>
@endsection
@extends('layouts.app')

@section('title', 'Edit Budget Item')

@section('content')
<div class="max-w-xl mx-auto" style="background-color: #fff; padding: 24px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);">
    <h2 class="text-2xl font-semibold mb-4" style="font-size: 1.5rem; font-weight: 600; margin-bottom: 1rem;">Edit Budget Item</h2>

    <form action="{{ route('budgets.update', [$event, $budget]) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4" style="margin-bottom: 1rem;">
            <label class="block text-gray-700 font-medium mb-1" style="display: block; color: #4a5568; font-weight: 500; margin-bottom: 0.25rem;">Category</label>
            <input type="text" name="category" value="{{ old('category', $budget->category) }}"
                   class="w-full border border-gray-300 px-4 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                   style="width: 100%; border-color: #e2e8f0; padding: 0.5rem 1rem; border-radius: 0.375rem; outline: none; box-sizing: border-box; focus-outline: none; focus-ring-width: 2px; focus-ring-color: #3b82f6;"
                   required>
        </div>

        <div class="mb-4" style="margin-bottom: 1rem;">
            <label class="block text-gray-700 font-medium mb-1" style="display: block; color: #4a5568; font-weight: 500; margin-bottom: 0.25rem;">Allocated Amount</label>
            <input type="number" name="allocated_amount" step="0.01"
                   value="{{ old('allocated_amount', $budget->allocated_amount) }}"
                   class="w-full border border-gray-300 px-4 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                   style="width: 100%; border-color: #e2e8f0; padding: 0.5rem 1rem; border-radius: 0.375rem; outline: none; box-sizing: border-box; focus-outline: none; focus-ring-width: 2px; focus-ring-color: #3b82f6;"
                   required>
        </div>

        <div class="mb-4" style="margin-bottom: 1rem;">
            <label class="block text-gray-700 font-medium mb-1" style="display: block; color: #4a5568; font-weight: 500; margin-bottom: 0.25rem;">Spent Amount</label>
            <input type="number" name="spent_amount" step="0.01"
                   value="{{ old('spent_amount', $budget->spent_amount) }}"
                   class="w-full border border-gray-300 px-4 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                   style="width: 100%; border-color: #e2e8f0; padding: 0.5rem 1rem; border-radius: 0.375rem; outline: none; box-sizing: border-box; focus-outline: none; focus-ring-width: 2px; focus-ring-color: #3b82f6;">
        </div>

        <div class="mb-4" style="margin-bottom: 1rem;">
            <label class="block text-gray-700 font-medium mb-1" style="display: block; color: #4a5568; font-weight: 500; margin-bottom: 0.25rem;">Note</label>
            <textarea name="note" rows="3"
                      class="w-full border border-gray-300 px-4 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                      style="width: 100%; border-color: #e2e8f0; padding: 0.5rem 1rem; border-radius: 0.375rem; outline: none; box-sizing: border-box; focus-outline: none; focus-ring-width: 2px; focus-ring-color: #3b82f6;">{{ old('note', $budget->note) }}</textarea>
        </div>

        <div class="flex justify-between" style="display: flex; justify-content: space-between;">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700" style="background-color: #2563eb; color: #fff; padding: 0.5rem 1rem; border-radius: 0.375rem; transition: background-color 0.3s ease; cursor: pointer; hover-background-color: #1e40af; display: flex; align-items: center;">
                <i class="bi bi-save mr-1" style="margin-right: 0.25rem;"></i> Update
            </button>
            <a href="{{ route('budgets.index', $event) }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600" style="background-color: #6b7280; color: #fff; padding: 0.5rem 1rem; border-radius: 0.375rem; transition: background-color 0.3s ease; text-decoration: none; hover-background-color: #4b5563; display: flex; align-items: center;">
                <i class="bi bi-x-circle mr-1" style="margin-right: 0.25rem;"></i> Cancel
            </a>
        </div>
    </form>
</div>
<!-- inline styles removed; use Tailwind utilities instead -->
@endsection














{{-- @extends('layouts.app')

@section('title', 'Edit Budget Item')

@section('content')
<div class="max-w-xl mx-auto bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-2xl font-semibold mb-4">Edit Budget Item</h2>

    <form action="{{ route('budgets.update', [$event, $budget]) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-1">Category</label>
            <input type="text" name="category" value="{{ old('category', $budget->category) }}"
                   class="w-full border border-gray-300 px-4 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                   required>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-1">Allocated Amount</label>
            <input type="number" name="allocated_amount" step="0.01"
                   value="{{ old('allocated_amount', $budget->allocated_amount) }}"
                   class="w-full border border-gray-300 px-4 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                   required>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-1">Spent Amount</label>
            <input type="number" name="spent_amount" step="0.01"
                   value="{{ old('spent_amount', $budget->spent_amount) }}"
                   class="w-full border border-gray-300 px-4 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-1">Note</label>
            <textarea name="note" rows="3"
                      class="w-full border border-gray-300 px-4 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('note', $budget->note) }}</textarea>
        </div>

        <div class="flex justify-between">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                <i class="bi bi-save mr-1"></i> Update
            </button>
            <a href="{{ route('budgets.index', $event) }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                <i class="bi bi-x-circle mr-1"></i> Cancel
            </a>
        </div>
    </form>
</div>
@endsection --}}













{{-- @extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Budget</h2>

    <form action="{{ route('budgets.update', $budget->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Category</label>
            <input type="text" name="category" value="{{ $budget->category }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Allocated Amount</label>
            <input type="number" name="allocated_amount" step="0.01" value="{{ $budget->allocated_amount }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Spent Amount</label>
            <input type="number" name="spent_amount" step="0.01" value="{{ $budget->spent_amount }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Note</label>
            <textarea name="note" class="form-control">{{ $budget->note }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('budgets.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection --}}
