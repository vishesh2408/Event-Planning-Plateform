<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Event;
use App\Models\Guest;
use App\Models\Vendor;
use App\Models\Communication;
use Illuminate\Support\Facades\Auth;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->input('q', '');
        $user = Auth::user();
        
        if (strlen($query) < 2) {
            return response()->json([
                'success' => false,
                'message' => 'Please enter at least 2 characters',
                'results' => []
            ]);
        }

        $results = [];

        switch ($user->role) {
            case 'admin':
                $results = $this->searchAdmin($query);
                break;
            case 'planner':
                $results = $this->searchPlanner($query, $user);
                break;
            case 'vendor':
                $results = $this->searchVendor($query, $user);
                break;
            case 'guest':
                $results = $this->searchGuest($query, $user);
                break;
        }

        return response()->json([
            'success' => true,
            'query' => $query,
            'results' => $results
        ]);
    }

    private function searchAdmin($query)
    {
        $results = [];

        // Search Users
        $users = User::where('role', '!=', 'admin')
            ->where(function($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('email', 'like', "%{$query}%");
            })
            ->limit(5)
            ->get();

        foreach ($users as $user) {
            $results[] = [
                'type' => 'user',
                'title' => $user->name,
                'subtitle' => $user->email . ' • ' . ucfirst($user->role),
                'url' => route('admin.users.show', $user->id),
                'icon' => 'person'
            ];
        }

        // Search Events
        $events = Event::where('name', 'like', "%{$query}%")
            ->orWhere('location', 'like', "%{$query}%")
            ->limit(5)
            ->get();

        foreach ($events as $event) {
            $results[] = [
                'type' => 'event',
                'title' => $event->name,
                'subtitle' => $event->location . ' • ' . \Carbon\Carbon::parse($event->event_date)->format('M j, Y'),
                'url' => route('admin.events'),
                'icon' => 'calendar-event'
            ];
        }

        // Search Planners
        $planners = User::where('role', 'planner')
            ->where(function($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('email', 'like', "%{$query}%");
            })
            ->limit(3)
            ->get();

        foreach ($planners as $planner) {
            $results[] = [
                'type' => 'planner',
                'title' => $planner->name,
                'subtitle' => 'Planner • ' . $planner->events->count() . ' events',
                'url' => route('admin.planners'),
                'icon' => 'person-badge'
            ];
        }

        return $results;
    }

    private function searchPlanner($query, $user)
    {
        $results = [];

        // Search My Events
        $events = Event::where('user_id', $user->id)
            ->where(function($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('location', 'like', "%{$query}%");
            })
            ->limit(5)
            ->get();

        foreach ($events as $event) {
            $results[] = [
                'type' => 'event',
                'title' => $event->name,
                'subtitle' => $event->location . ' • ' . \Carbon\Carbon::parse($event->event_date)->format('M j, Y'),
                'url' => route('events.show', $event->id),
                'icon' => 'calendar-event'
            ];
        }

        // Search Guests
        $guests = Guest::whereHas('event', function($q) use ($user) {
            $q->where('user_id', $user->id);
        })
        ->where(function($q) use ($query) {
            $q->where('name', 'like', "%{$query}%")
              ->orWhere('email', 'like', "%{$query}%");
        })
        ->with('event')
        ->limit(5)
        ->get();

        foreach ($guests as $guest) {
            $results[] = [
                'type' => 'guest',
                'title' => $guest->name,
                'subtitle' => 'Guest • ' . $guest->event->name,
                'url' => route('guests.index'),
                'icon' => 'person'
            ];
        }

        // Search Vendors
        $vendors = Vendor::where(function($q) use ($query) {
            $q->where('name', 'like', "%{$query}%")
              ->orWhere('service_type', 'like', "%{$query}%");
        })
        ->limit(5)
        ->get();

        foreach ($vendors as $vendor) {
            $results[] = [
                'type' => 'vendor',
                'title' => $vendor->name,
                'subtitle' => $vendor->service_type,
                'url' => route('vendors.index'),
                'icon' => 'building'
            ];
        }

        return $results;
    }

    private function searchVendor($query, $user)
    {
        $results = [];

        // Search Assigned Events
        $vendorRecords = Vendor::where('email', $user->email)
            ->whereHas('event', function($q) use ($query) {
                $q->where('name', 'like', "%{$query}%");
            })
            ->with('event')
            ->limit(5)
            ->get();

        foreach ($vendorRecords as $record) {
            $results[] = [
                'type' => 'event',
                'title' => $record->event->name,
                'subtitle' => 'Event • ' . \Carbon\Carbon::parse($record->event->event_date)->format('M j, Y'),
                'url' => route('vendor.events'),
                'icon' => 'calendar-event'
            ];
        }

        // Search Tasks
        $tasks = Vendor::where('email', $user->email)
            ->where('service_type', 'like', "%{$query}%")
            ->with('event')
            ->limit(5)
            ->get();

        foreach ($tasks as $task) {
            $results[] = [
                'type' => 'task',
                'title' => $task->service_type,
                'subtitle' => 'Task for ' . $task->event->name,
                'url' => route('vendor.tasks'),
                'icon' => 'list-check'
            ];
        }

        return $results;
    }

    private function searchGuest($query, $user)
    {
        $results = [];

        // Search Invited Events
        $guestRecords = Guest::where('email', $user->email)
            ->whereHas('event', function($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('location', 'like', "%{$query}%");
            })
            ->with('event')
            ->limit(5)
            ->get();

        foreach ($guestRecords as $record) {
            $results[] = [
                'type' => 'event',
                'title' => $record->event->name,
                'subtitle' => $record->event->location . ' • ' . \Carbon\Carbon::parse($record->event->event_date)->format('M j, Y'),
                'url' => route('guest.events'),
                'icon' => 'calendar-event'
            ];
        }

        // Search Notifications
        $notifications = Communication::whereHas('event.guests', function($q) use ($user) {
            $q->where('email', $user->email);
        })
        ->where('message', 'like', "%{$query}%")
        ->with('event')
        ->limit(5)
        ->get();

        foreach ($notifications as $notification) {
            $results[] = [
                'type' => 'notification',
                'title' => substr($notification->message, 0, 50) . '...',
                'subtitle' => 'Notification • ' . $notification->event->name,
                'url' => route('guest.notifications'),
                'icon' => 'bell'
            ];
        }

        return $results;
    }
}
