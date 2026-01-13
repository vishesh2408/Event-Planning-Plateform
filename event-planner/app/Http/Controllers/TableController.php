<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Table;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class TableController extends Controller
{
    /**
     * Display the events the current user can manage tables for.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $tablesTable = (new Table())->getTable();
        $canAggregateTables = Schema::hasTable($tablesTable) && Schema::hasColumn($tablesTable, 'event_id');

        $eventsQuery = Event::query()->orderBy('event_date');
        if ($canAggregateTables) {
            $eventsQuery->withCount('tables');
        }

        if ($user->role !== 'admin') {
            $eventsQuery->where('user_id', $user->id);
        }

        $events = $eventsQuery->get();
        if (!$canAggregateTables) {
            $events->each(function ($event) {
                $event->tables_count = 0;
            });
        }

        return view('tables.index', [
            'events' => $events,
        ]);
    }

    /**
     * Create a table for an event.
     */
    public function store(Request $request, Event $event)
    {
        // only event owner may manage tables
        if ($request->user()->id !== $event->user_id) {
            abort(403);
        }

        $data = $request->validate([
            'name' => 'nullable|string|max:100',
            'seats_count' => 'nullable|integer|min:1|max:200',
        ]);

        $table = Table::create([
            'event_id' => $event->id,
            'name' => $data['name'] ?? null,
            'seats_count' => $data['seats_count'] ?? 8,
        ]);

        return redirect()->route('events.seating.index', $event)->with('success', 'Table created.');
    }

    /**
     * Update a table (name or seats_count).
     */
    public function update(Request $request, Event $event, Table $table)
    {
        if ($request->user()->id !== $event->user_id || $table->event_id !== $event->id) {
            abort(403);
        }

        $data = $request->validate([
            'name' => 'nullable|string|max:100',
            'seats_count' => 'nullable|integer|min:1|max:200',
        ]);

        $table->update([
            'name' => $data['name'] ?? $table->name,
            'seats_count' => $data['seats_count'] ?? $table->seats_count,
        ]);

        return redirect()->route('events.seating.index', $event)->with('success', 'Table updated.');
    }

    /**
     * Delete a table.
     */
    public function destroy(Request $request, Event $event, Table $table)
    {
        if ($request->user()->id !== $event->user_id || $table->event_id !== $event->id) {
            abort(403);
        }

        // soft-delete the table to allow undo/restore
        $table->delete();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['ok' => true]);
        }

        return redirect()->route('events.seating.index', $event)->with('success', 'Table deleted.');
    }

    /**
     * Restore a soft-deleted table (AJAX)
     */
    public function restore(Request $request, Event $event, $id)
    {
        if ($request->user()->id !== $event->user_id) {
            abort(403);
        }

        $table = Table::withTrashed()->where('id', $id)->where('event_id', $event->id)->first();
        if (!$table) {
            return response()->json(['message' => 'Table not found'], 404);
        }

        if ($table->trashed()) {
            $table->restore();
        }

        return response()->json(['ok' => true]);
    }
}
