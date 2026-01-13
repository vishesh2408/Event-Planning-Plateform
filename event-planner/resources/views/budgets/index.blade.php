@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <h2 class="text-xl sm:text-2xl font-semibold text-white">Budgets for {{ $event->title }}</h2>
        <a href="{{ route('budgets.create', $event) }}" class="w-full sm:w-auto px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded text-center">Add Budget Item</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success mt-2">{{ session('success') }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-6">
        <div class="lg:col-span-1">
            <h5 class="text-lg font-semibold text-white mb-4">Summary</h5>
            @php
                $totalAllocated = $budgets->sum('allocated_amount');
                $totalSpent = $budgets->sum('spent_amount');
            @endphp
            <p><strong>Total Allocated:</strong> ₹{{ number_format($totalAllocated,2) }}</p>
            <p><strong>Total Spent:</strong> ₹{{ number_format($totalSpent,2) }}</p>
            <p><strong>Remaining:</strong> ₹{{ number_format($totalAllocated - $totalSpent,2) }}</p>
            <a href="{{ route('expenses.index', $event) }}" class="btn btn-sm btn-outline-primary mt-2">Manage Expenses</a>
        </div>

        <div class="lg:col-span-2">
            <div class="overflow-x-auto -mx-4 sm:mx-0">
                <table class="min-w-full bg-gray-800 rounded-lg">
                    <thead>
                        <tr class="bg-gray-700">
                            <th class="px-3 sm:px-4 py-2 text-left text-xs sm:text-sm text-gray-300">Category</th>
                            <th class="px-3 sm:px-4 py-2 text-left text-xs sm:text-sm text-gray-300">Allocated</th>
                            <th class="px-3 sm:px-4 py-2 text-left text-xs sm:text-sm text-gray-300 hidden sm:table-cell">Spent</th>
                            <th class="px-3 sm:px-4 py-2 text-left text-xs sm:text-sm text-gray-300 hidden md:table-cell">Note</th>
                            <th class="px-3 sm:px-4 py-2 text-left text-xs sm:text-sm text-gray-300">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($budgets as $budget)
                        <tr>
                            <td>{{ $budget->category }}</td>
                            <td>₹{{ number_format($budget->allocated_amount, 2) }}</td>
                            <td>₹{{ number_format($budget->spent_amount, 2) }}</td>
                            <td>{{ $budget->note }}</td>
                            <td>
                                <a href="{{ route('budgets.edit', [$event, $budget]) }}" class="btn btn-sm btn-secondary">Edit</a>
                                <form method="POST" action="{{ route('budgets.destroy', [$event, $budget]) }}" style="display:inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this budget?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5">No budget items yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Budget Overview</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>
    <div class="container">
        <h2>Budget for Event: {{ $event->name }}</h2>

        <a href="{{ route('budgets.create', $event) }}" class="add-budget-button">
            <i class="bi bi-plus-circle"></i> Add Budget Item
        </a>

        @if($budgets->isEmpty())
            <div class="no-items-message">
                No budget items available for this event.
            </div>
        @else
            <div class="table-container">
                <table class="budget-table">
                    <thead>
                        <tr>
                            <th class="px-4 py-2">Category</th>
                            <th class="px-4 py-2">Allocated</th>
                            <th class="px-4 py-2">Spent</th>
                            <th class="px-4 py-2">Note</th>
                            <th class="px-4 py-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($budgets as $budget)
                            <tr>
                                <td class="border px-4 py-2">{{ $budget->category }}</td>
                                <td class="border px-4 py-2">₹{{ number_format($budget->allocated_amount, 2) }}</td>
                                <td class="border px-4 py-2">₹{{ number_format($budget->spent_amount, 2) }}</td>
                                <td class="border px-4 py-2">{{ $budget->note }}</td>
                                <td class="border px-4 py-2 actions">
                                    <a href="{{ route('budgets.edit', [$event, $budget]) }}" class="edit-button">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <form action="{{ route('budgets.destroy', [$event, $budget]) }}" method="POST" class="delete-form">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="delete-button" onclick="return confirm('Delete this item?')">
                                            <i class="bi bi-trash3-fill"></i> Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</body>
</html>









{{-- @extends('layouts.app')

@section('title', 'Budget Overview')

@section('content')
    <h2 class="text-xl font-bold mb-4">Budget for Event: {{ $event->name }}</h2>

    <a href="{{ route('budgets.create', $event) }}" class="bg-blue-600 text-white px-4 py-2 rounded mb-4 inline-block hover:bg-blue-700">
        <i class="bi bi-plus-circle mr-1"></i> Add Budget Item
    </a>

    @if($budgets->isEmpty())
        <div class="bg-yellow-100 text-yellow-800 px-4 py-3 rounded shadow mb-4">
            No budget items available for this event.
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="table-auto w-full bg-white shadow rounded-lg">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="px-4 py-2">Category</th>
                        <th class="px-4 py-2">Allocated</th>
                        <th class="px-4 py-2">Spent</th>
                        <th class="px-4 py-2">Note</th>
                        <th class="px-4 py-2">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($budgets as $budget)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="border px-4 py-2">{{ $budget->category }}</td>
                            <td class="border px-4 py-2">₹{{ number_format($budget->allocated_amount, 2) }}</td>
                            <td class="border px-4 py-2">₹{{ number_format($budget->spent_amount, 2) }}</td>
                            <td class="border px-4 py-2">{{ $budget->note }}</td>
                            <td class="border px-4 py-2">
                                <a href="{{ route('budgets.edit', [$event, $budget]) }}" class="text-blue-600 hover:underline inline-flex items-center">
                                    <i class="bi bi-pencil-square mr-1"></i> Edit
                                </a>
                                <form action="{{ route('budgets.destroy', [$event, $budget]) }}" method="POST" class="inline ml-3">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline inline-flex items-center" onclick="return confirm('Delete this item?')">
                                        <i class="bi bi-trash3-fill mr-1"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection --}}


{{-- @extends('layouts.app')

@section('content')
<div class="container">
    <h2>Budget Overview</h2>

    <a href="{{ route('budgets.create') }}" class="btn btn-primary mb-3">Add New Budget</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Category</th>
                <th>Allocated</th>
                <th>Spent</th>
                <th>Note</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($budgets as $budget)
                <tr>
                    <td>{{ $budget->category }}</td>
                    <td>₹{{ number_format($budget->allocated_amount, 2) }}</td>
                    <td>₹{{ number_format($budget->spent_amount, 2) }}</td>
                    <td>{{ $budget->note }}</td>
                    <td>
                        <a href="{{ route('budgets.edit', $budget->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('budgets.destroy', $budget->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center">No budgets available.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection --}}
