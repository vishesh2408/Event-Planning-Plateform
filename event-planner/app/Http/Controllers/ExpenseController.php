<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Budget;
use App\Models\Event;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index(Event $event)
    {
        $expenses = Expense::where('event_id', $event->id)->latest()->get();
        $budgets = Budget::where('event_id', $event->id)->get();
        return view('expenses.index', compact('event','expenses','budgets'));
    }

    public function store(Request $request, Event $event)
    {
        // Only event owner can record expenses
        if (auth()->id() !== $event->user_id) {
            abort(403);
        }

        $request->validate([
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'budget_id' => 'nullable|exists:budgets,id',
            'vendor_id' => 'nullable|exists:vendors,id',
            'expense_date' => 'nullable|date',
        ]);

        $expense = Expense::create([
            'event_id' => $event->id,
            'budget_id' => $request->input('budget_id'),
            'vendor_id' => $request->input('vendor_id'),
            'amount' => $request->input('amount'),
            'description' => $request->input('description'),
            'expense_date' => $request->input('expense_date'),
        ]);

        // If associated to a budget, increment spent_amount
        if ($expense->budget_id) {
            $budget = Budget::find($expense->budget_id);
            if ($budget) {
                $budget->increment('spent_amount', $expense->amount);
            }
        }

        return redirect()->route('expenses.index', $event)->with('success', 'Expense recorded.');
    }

    public function destroy(Event $event, Expense $expense)
    {
        if (auth()->id() !== $event->user_id) {
            abort(403);
        }
        // adjust budget spent_amount if linked
        if ($expense->budget_id) {
            $budget = Budget::find($expense->budget_id);
            if ($budget) {
                $budget->decrement('spent_amount', $expense->amount);
            }
        }

        $expense->delete();
        return redirect()->route('expenses.index', $event)->with('success', 'Expense removed.');
    }
}

