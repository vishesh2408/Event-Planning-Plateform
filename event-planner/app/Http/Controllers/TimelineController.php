<?php

// app/Http/Controllers/TimelineController.php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Timeline;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TimelineController extends Controller
{
    public function index(Event $event)
    {
        $timelines = $event->timelines;
        return view('timelines.index', compact('timelines', 'event'));
    }

    public function create(Event $event)
    {
        return view('timelines.create', compact('event'));
    }

    public function store(Request $request, Event $event)
    {
        // Only the event owner may create timeline items
        if (Auth::id() !== $event->user_id) {
            abort(403);
        }

        $request->validate([
            'task' => 'required|string|max:255',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'note' => 'nullable|string',
        ]);

        Timeline::create([
            'event_id' => $event->id,
            'task' => $request->task,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'note' => $request->note,
        ]);

        return redirect()->route('timelines.index', $event)->with('success', 'Timeline task added successfully!');
    }

    public function edit(Timeline $timeline)
    {
        // Only the event owner may edit timeline items
        if (Auth::id() !== $timeline->event->user_id) {
            abort(403);
        }

        return view('timelines.edit', compact('timeline'));
    }

    public function update(Request $request, Timeline $timeline)
    {
        // Only the event owner may update timeline items
        if (Auth::id() !== $timeline->event->user_id) {
            abort(403);
        }

        $request->validate([
            'task' => 'required|string|max:255',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'note' => 'nullable|string',
        ]);

        $timeline->update([
            'task' => $request->task,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'note' => $request->note,
        ]);

        return redirect()->route('timelines.index', $timeline->event_id)->with('success', 'Timeline task updated successfully!');
    }

    public function destroy(Timeline $timeline)
    {
        // Only the event owner may delete timeline items
        if (Auth::id() !== $timeline->event->user_id) {
            abort(403);
        }

        $timeline->delete();
        return redirect()->route('timelines.index', $timeline->event_id)->with('success', 'Timeline task deleted successfully!');
    }
}
