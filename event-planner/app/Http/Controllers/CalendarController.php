<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Event;

class CalendarController extends Controller
{
    public function index()
    {
        $events = Event::all();

        $calendarEvents = $events->map(function ($event) {
            return [
                'title' => $event->title ?? 'Untitled Event',
                'start' => optional($event->date)->toDateString(),
                'end' => optional($event->end_time)->toIso8601String(),
            ];
        });

        return view('calendar', compact('calendarEvents'));
    }
}
