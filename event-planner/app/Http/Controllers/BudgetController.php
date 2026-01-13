<?php
namespace App\Http\Controllers;

use App\Models\Budget;
use Illuminate\Support\Facades\Auth;
use App\Models\Event;
use Illuminate\Http\Request;

class BudgetController extends Controller
{
    public function index(Event $event)
    {
        $this->authorize('manageBudget', $event);
        
        $budgets = Budget::where('event_id', $event->id)->get();
        return view('budgets.index', compact('event', 'budgets'));
    }

    public function create(Event $event)
    {
        $this->authorize('manageBudget', $event);
        
        return view('budgets.create', compact('event'));
    }

    public function store(Request $request, Event $event)
    {
        $this->authorize('manageBudget', $event);

        $request->validate([
            'category' => 'required|string|max:255',
            'allocated_amount' => 'required|numeric|min:0',
            'spent_amount' => 'nullable|numeric|min:0',
            'note' => 'nullable|string',
        ]);

        Budget::create([
            'user_id' => Auth::id() ?? $event->user_id,
            'event_id' => $event->id,
            'category' => $request->category,
            'allocated_amount' => $request->allocated_amount,
            'spent_amount' => $request->spent_amount ?? 0,
            'note' => $request->note,
        ]);

        return redirect()->route('budgets.index', $event)->with('success', 'Budget item added.');
    }

    public function edit(Event $event, Budget $budget)
    {
        $this->authorize('manageBudget', $event);

        return view('budgets.edit', compact('event', 'budget'));
    }

    public function update(Request $request, Event $event, Budget $budget)
    {
        $this->authorize('manageBudget', $event);

        $request->validate([
            'category' => 'required|string|max:255',
            'allocated_amount' => 'required|numeric|min:0',
            'spent_amount' => 'nullable|numeric|min:0',
            'note' => 'nullable|string',
        ]);

        $budget->update([
            'category' => $request->category,
            'allocated_amount' => $request->allocated_amount,
            'spent_amount' => $request->spent_amount ?? $budget->spent_amount,
            'note' => $request->note,
        ]);

        return redirect()->route('budgets.index', $event)->with('success', 'Budget updated.');
    }

    public function destroy(Event $event, Budget $budget)
    {
        $this->authorize('manageBudget', $event);

        $budget->delete();
        return redirect()->route('budgets.index', $event)->with('success', 'Budget deleted.');
    }
}
