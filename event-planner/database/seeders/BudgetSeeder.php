<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Budget;
use App\Models\Expense;
use App\Models\Event;
use App\Models\User;

class BudgetSeeder extends Seeder
{
    public function run(): void
    {
        $event = Event::first();
        $user = User::first();

        if (! $event || ! $user) {
            return;
        }

        $budget = Budget::create([
            'user_id' => $user->id,
            'event_id' => $event->id,
            'category' => 'Catering',
            'allocated_amount' => 2000,
            'spent_amount' => 500,
            'note' => 'Initial catering deposit',
        ]);

        Expense::create([
            'event_id' => $event->id,
            'budget_id' => $budget->id,
            'amount' => 500,
            'description' => 'Deposit for caterer',
            'expense_date' => now(),
        ]);
    }
}
