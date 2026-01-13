@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Add Budget for {{ $event->title }}</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('budgets.store', $event) }}">
        @csrf

        <div class="form-group">
            <label>Category</label>
            <input name="category" class="form-control" value="{{ old('category') }}" required>
        </div>

        <div class="form-group">
            <label>Allocated Amount</label>
            <input name="allocated_amount" type="number" step="0.01" class="form-control" value="{{ old('allocated_amount') }}" required>
        </div>

        <div class="form-group">
            <label>Note</label>
            <textarea name="note" class="form-control">{{ old('note') }}</textarea>
        </div>

        <button class="btn btn-primary mt-2">Save</button>
    </form>
</div>
@endsection
@extends('layouts.app')

@section('title', 'Create Budget Item')

@section('content')
<!-- small inline style removed; use Tailwind utilities instead -->
<div style="max-width: 576px; margin: 0 auto; background-color: #fff; padding: 24px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);">
    <h2 style="font-size: 24px; font-weight: 600; margin-bottom: 16px;">Create Budget Item</h2>

    <form action="{{ route('budgets.store', $event) }}" method="POST">
        @csrf

        <div style="margin-bottom: 16px;">
            <label style="display: block; color: #4a5568; font-weight: 500; margin-bottom: 4px;">Category</label>
            <input type="text" name="category" value="{{ old('category') }}"
                   style="width: 100%; border: 1px solid #e2e8f0; padding: 8px 16px; border-radius: 4px; outline: none; box-sizing: border-box;
                          focus: ring-2; focus: ring-blue-500;"
                   required>
        </div>

        <div style="margin-bottom: 16px;">
            <label style="display: block; color: #4a5568; font-weight: 500; margin-bottom: 4px;">Allocated Amount</label>
            <input type="number" name="allocated_amount" value="{{ old('allocated_amount') }}" step="0.01"
                   style="width: 100%; border: 1px solid #e2e8f0; padding: 8px 16px; border-radius: 4px; outline: none; box-sizing: border-box;
                          focus: ring-2; focus: ring-blue-500;"
                   required>
        </div>

        <div style="margin-bottom: 16px;">
            <label style="display: block; color: #4a5568; font-weight: 500; margin-bottom: 4px;">Note (optional)</label>
            <textarea name="note"
                      style="width: 100%; border: 1px solid #e2e8f0; padding: 8px 16px; border-radius: 4px; outline: none; box-sizing: border-box;
                             focus: ring-2; focus: ring-blue-500; height: 64px; resize: vertical;">{{ old('note') }}</textarea>
        </div>

        <div style="display: flex; justify-content: space-between;">
            <button type="submit" style="background-color: #48bb78; color: #fff; padding: 8px 16px; border-radius: 4px; cursor: pointer;
                                         hover: background-color: #38a169; border: none;">
                <i class="bi bi-check2-circle mr-1"></i> Save Budget
            </button>
            <a href="{{ route('budgets.index', $event) }}" style="background-color: #718096; color: #fff; padding: 8px 16px; border-radius: 4px;
                       text-decoration: none; hover: background-color: #4a5568; display: inline-flex; align-items: center;">
                <i class="bi bi-x-circle mr-1"></i> Cancel
            </a>
        </div>
    </form>
</div>
@endsection



{{-- @extends('layouts.app')

@section('title', 'Create Budget Item')

@section('content')
<div class="max-w-xl mx-auto bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-2xl font-semibold mb-4">Create Budget Item</h2>

    <form action="{{ route('budgets.store', $event) }}" method="POST">
        @csrf

        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-1">Category</label>
            <input type="text" name="category" value="{{ old('category') }}"
                   class="w-full border border-gray-300 px-4 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                   required>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-1">Allocated Amount</label>
            <input type="number" name="allocated_amount" value="{{ old('allocated_amount') }}" step="0.01"
                   class="w-full border border-gray-300 px-4 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                   required>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-1">Note (optional)</label>
            <textarea name="note"
                      class="w-full border border-gray-300 px-4 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                      rows="3">{{ old('note') }}</textarea>
        </div>

        <div class="flex justify-between">
            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                <i class="bi bi-check2-circle mr-1"></i> Save Budget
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
    <h2>Add New Budget</h2>

    <form action="{{ route('budgets.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Category</label>
            <input type="text" name="category" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Allocated Amount</label>
            <input type="number" name="allocated_amount" step="0.01" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Note (optional)</label>
            <textarea name="note" class="form-control"></textarea>
        </div>

        <button type="submit" class="btn btn-success">Save Budget</button>
        <a href="{{ route('budgets.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection --}}
