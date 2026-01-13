@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Expenses for {{ $event->title }}</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        <div class="col-md-6">
            <h4>Record Expense</h4>
            <form method="POST" action="{{ route('expenses.store', $event) }}">
                @csrf

                <div class="form-group">
                    <label>Amount</label>
                    <input name="amount" type="number" step="0.01" class="form-control" value="{{ old('amount') }}" required>
                </div>

                <div class="form-group">
                    <label>Budget (optional)</label>
                    <select name="budget_id" class="form-control">
                        <option value="">-- None --</option>
                        @foreach($budgets as $b)
                            <option value="{{ $b->id }}">{{ $b->category }} (Allocated: ₹{{ number_format($b->allocated_amount,2) }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" class="form-control">{{ old('description') }}</textarea>
                </div>

                <div class="form-group">
                    <label>Date</label>
                    <input name="expense_date" type="date" class="form-control" value="{{ old('expense_date') }}">
                </div>

                <button class="btn btn-primary mt-2">Save Expense</button>
            </form>
        </div>

        <div class="col-md-6">
            <h4>Recent Expenses</h4>
            <table class="table">
                <thead>
                    <tr>
                        <th>Amount</th>
                        <th>Budget</th>
                        <th>Description</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($expenses as $expense)
                        <tr>
                            <td>₹{{ number_format($expense->amount,2) }}</td>
                            <td>{{ $expense->budget?->category ?? '-' }}</td>
                            <td>{{ $expense->description }}</td>
                            <td>{{ $expense->expense_date?->toDateString() ?? '-' }}</td>
                            <td>
                                <form method="POST" action="{{ route('expenses.destroy', [$event, $expense]) }}" style="display:inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" onclick="return confirm('Remove expense?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5">No expenses yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
