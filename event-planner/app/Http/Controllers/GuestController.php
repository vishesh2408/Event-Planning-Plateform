<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GuestController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('viewAny', Guest::class);
        
        $user = Auth::user();
        
        // If user has 'guest' role, redirect to guest dashboard
        if ($user->role === 'guest') {
            return redirect()->route('guest.dashboard');
        }
        
        // For planners/admins, show all guests for their events
        $guests = Guest::with('event')
            ->whereHas('event', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        return view('guests.index', compact('guests'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('create', Guest::class);
        
        $user = Auth::user();
        $events = Event::where('user_id', $user->id)
            ->orderBy('event_date', 'desc')
            ->get();
        
        return view('guests.create', compact('events'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Guest::class);
        
        $user = Auth::user();
        
        $data = $request->validate([
            'event_id' => 'required|exists:events,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
        ]);
        
        // Verify the event belongs to the user
        $event = Event::where('id', $data['event_id'])
            ->where('user_id', $user->id)
            ->firstOrFail();
        
        $guest = Guest::create($data);
        
        return redirect()->route('guests.index')
            ->with('success', 'Guest added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Guest $guest)
    {
        $this->authorize('view', $guest);
        
        return view('guests.show', compact('guest'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Guest $guest)
    {
        $this->authorize('update', $guest);
        
        $user = Auth::user();
        $events = Event::where('user_id', $user->id)
            ->orderBy('event_date', 'desc')
            ->get();
        
        return view('guests.edit', compact('guest', 'events'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Guest $guest)
    {
        $this->authorize('update', $guest);
        
        $data = $request->validate([
            'event_id' => 'required|exists:events,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
        ]);
        
        // Verify the event belongs to the user
        $event = Event::where('id', $data['event_id'])
            ->where('user_id', auth()->id())
            ->firstOrFail();
        
        $guest->update($data);
        
        return redirect()->route('guests.index')
            ->with('success', 'Guest updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Guest $guest)
    {
        $this->authorize('delete', $guest);
        
        $guest->delete();
        
        return redirect()->route('guests.index')
            ->with('success', 'Guest deleted successfully.');
    }
}
