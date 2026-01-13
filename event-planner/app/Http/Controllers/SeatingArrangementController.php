<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Guest;
use App\Models\SeatingArrangement;
use App\Models\Table;
use App\Models\TableGuest;
use Illuminate\Http\Request;

class SeatingArrangementController extends Controller
{
    public function index(Request $request, Event $event = null)
    {
        if (!$event || !$event->getKey()) {
            $eventQuery = Event::orderBy('event_date');
            if ($request->user()?->role !== 'admin') {
                $eventQuery->where('user_id', $request->user()?->id);
            }

            $firstEvent = $eventQuery->first();

            if (!$firstEvent) {
                if ($request->wantsJson()) {
                    return response()->json([
                        'message' => 'Create an event to manage seating layouts.',
                    ], 404);
                }

                return view('seating_arrangements.empty');
            }

            $event = $firstEvent;
        }

        $seatingArrangements = SeatingArrangement::where('event_id', $event->id)->get();
        $tables = Table::where('event_id', $event->id)->with(['guests.guest'])->get();
        $guests = Guest::where('event_id', $event->id)->get();

        return view('seating_arrangements.index', compact('event', 'seatingArrangements', 'tables', 'guests'));
    }

    public function create(Event $event)
    {
        $guests = Guest::where('event_id', $event->id)->get();
        return view('seating_arrangements.create', compact('event', 'guests'));
    }

    public function store(Request $request, Event $event)
    {
        // only event owner may assign seats
        if ($request->user()->id !== $event->user_id) {
            abort(403);
        }

        $request->validate([
            'guest_id' => 'required|exists:guests,id',
            'seat_number' => ['required','string'],
        ]);

        // normalize seat label: accept 'Seat 1', 'seat-1', 'table-2-seat-3' etc.
        $provided = trim((string) $request->input('seat_number'));
        $normalized = strtolower(str_replace([' ', '_'], ['-', '-'], $provided));
        // remove duplicate dashes
        $normalized = preg_replace('/-+/', '-', $normalized);

        // canonical forms: seat-<n>  or table-<id>-seat-<n>
        $seatNumber = $normalized;

        // prevent assigning the same seat twice for the event
        $exists = SeatingArrangement::where('event_id', $event->id)
            ->where('seat_number', $seatNumber)
            ->exists();

        if ($exists) {
            return response()->json(['message' => 'Seat already taken'], 422);
        }

        // prevent assigning the same guest to multiple seats
        $guestAssigned = SeatingArrangement::where('event_id', $event->id)
            ->where('guest_id', $request->guest_id)
            ->exists();

        if ($guestAssigned) {
            return response()->json(['message' => 'Guest already assigned a seat'], 422);
        }

        // enforce event seating capacity: seat-<n> must be <= seating_capacity
        // If seatNumber targets a table seat: table-{id}-seat-{n}
        if (preg_match('/^table-(\d+)-seat-(\d+)$/', $seatNumber, $parts)) {
            $tableId = (int) $parts[1];
            $seatIndex = (int) $parts[2];
            $table = Table::where('id', $tableId)->where('event_id', $event->id)->first();
            if (!$table) {
                return response()->json(['message' => 'Table not found for event'], 422);
            }
            if ($seatIndex < 1 || $seatIndex > $table->seats_count) {
                return response()->json(['message' => 'Seat number exceeds table seats count'], 422);
            }

            // prevent duplicate seat at table
            $tgExists = TableGuest::where('table_id', $table->id)->where('seat_number', $seatIndex)->exists();
            if ($tgExists) {
                return response()->json(['message' => 'Seat already taken at table'], 422);
            }

            // prevent guest already assigned at this table
            $tgGuestAssigned = TableGuest::where('table_id', $table->id)->where('guest_id', $request->guest_id)->exists();
            if ($tgGuestAssigned) {
                return response()->json(['message' => 'Guest already assigned a seat at this table'], 422);
            }

            // create TableGuest
            TableGuest::create(['table_id' => $table->id, 'guest_id' => $request->guest_id, 'seat_number' => $seatIndex]);

            // also persist legacy SeatingArrangement record for compatibility
            SeatingArrangement::create(['event_id' => $event->id, 'guest_id' => $request->guest_id, 'seat_number' => $seatNumber]);

            return redirect()->route('events.seating.index', $event)->with('success', 'Seating assigned to table.');
        }

        // handle simple seat-<n> canonical form and enforce event capacity
        if (preg_match('/^seat-(\d+)$/i', $seatNumber, $m)) {
            $seatIndex = (int) $m[1];
            $capacity = (int) ($event->seating_capacity ?? 12);
            if ($seatIndex < 1 || $seatIndex > $capacity) {
                return response()->json(['message' => "Seat number exceeds event capacity ({$capacity})"], 422);
            }
        }

        SeatingArrangement::create([
            'event_id' => $event->id,
            'guest_id' => $request->guest_id,
            'seat_number' => $seatNumber,
        ]);

        return redirect()->route('events.seating.index', $event)->with('success', 'Seating arrangement added.');
    }

    public function edit(SeatingArrangement $seatingArrangement)
    {
        $guests = Guest::where('event_id', $seatingArrangement->event_id)->get();
        return view('seating_arrangements.edit', compact('seatingArrangement', 'guests'));
    }

    public function update(Request $request, SeatingArrangement $seatingArrangement)
    {
        // only event owner may update seating
        if ($request->user()->id !== $seatingArrangement->event->user_id) {
            abort(403);
        }

        $request->validate([
            'guest_id' => 'required|exists:guests,id',
            'seat_number' => 'required|string',
        ]);

        $seatingArrangement->update([
            'guest_id' => $request->guest_id,
            'seat_number' => $request->seat_number,
        ]);

    return redirect()->route('events.seating.index', $seatingArrangement->event)->with('success', 'Seating arrangement updated.');
    }

    public function destroy(SeatingArrangement $seatingArrangement)
    {
        // only event owner may delete seating
        if (request()->user()->id !== $seatingArrangement->event->user_id) {
            abort(403);
        }

        $seatingArrangement->delete();
    return redirect()->route('events.seating.index', $seatingArrangement->event)->with('success', 'Seating arrangement deleted.');
    }

    /**
     * Remove seating assignment by seat_number (AJAX)
     */
    public function remove(Request $request, Event $event)
    {
        // only event owner may remove seats
        if ($request->user()->id !== $event->user_id) {
            abort(403);
        }

        $request->validate([
            'seat_number' => 'required|string',
        ]);

        $provided = trim((string)$request->input('seat_number'));
        $normalized = strtolower(str_replace([' ', '_'], ['-', '-'], $provided));
        $normalized = preg_replace('/-+/', '-', $normalized);

        // if it's a table seat, remove TableGuest and corresponding arrangement
        if (preg_match('/^table-(\d+)-seat-(\d+)$/', $normalized, $parts)) {
            $tableId = (int)$parts[1];
            $seatIdx = (int)$parts[2];
            $tg = TableGuest::where('table_id', $tableId)->where('seat_number', $seatIdx)->first();
            if ($tg) $tg->delete();
            SeatingArrangement::where('event_id', $event->id)->where('seat_number', $normalized)->delete();
        } else {
            $arrangement = SeatingArrangement::where('event_id', $event->id)->where('seat_number', $normalized)->first();
            if ($arrangement) {
                $arrangement->delete();
            }
            // also try matching by provided raw seat_number
            SeatingArrangement::where('event_id', $event->id)->where('seat_number', $request->input('seat_number'))->delete();
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['ok' => true]);
        }

        return redirect()->route('events.seating.index', $event)->with('success', 'Seating cleared.');
    }
}
