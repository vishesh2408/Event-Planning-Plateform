<?php



namespace App\Http\Controllers;
use Carbon\Carbon;

use App\Models\Event;
use App\Models\Vendor; // ✅ Add Vendor import at the top
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(Request $request) // ✅ Updated index method
    {
        $this->authorize('viewAny', Event::class);
        
        // Fetch all vendors to populate the dropdown/filter in the view
        $vendors = Vendor::all();
        
        // Build the query for fetching events
        $query = Event::query();
        
        // Non-admins only see their own events
        if (auth()->user()->role !== 'admin') {
            $query->where('user_id', auth()->id());
        }

        // If there's a vendor filter in the request, apply it
        if ($request->vendor) {
            $query->where('vendor_id', $request->vendor);
        }

        // Fetch events with pagination (10 per page)
        $events = $query->latest()->paginate(10);

        // Pass events and vendors to the view
        return view('events.index', compact('events', 'vendors'));
    }

    public function create()
    {
        $this->authorize('create', Event::class);
        
        $vendors = Vendor::all(); // Fetch all vendors
        return view('events.create', compact('vendors')); // Pass vendors to create view
    }


    public function store(\App\Http\Requests\EventStoreRequest $request)
    {
        $this->authorize('create', Event::class);
        
        $validated = $this->hydrateEventDates($request->validated());

        // Optional duration/cost calculation when start/end present
        $totalCost = null;
        if (!empty($validated['start_time']) && !empty($validated['end_time'])) {
            $start = Carbon::parse($validated['start_time']);
            $end = Carbon::parse($validated['end_time']);
            $durationHours = $end->diffInHours($start);

            $vendor = isset($validated['vendor_id']) ? Vendor::find($validated['vendor_id']) : null;
            $vendorCost = $vendor && isset($vendor->cost) ? $vendor->cost : 0;
            $totalCost = $vendorCost * max(1, ($durationHours / 2));
        }

        $event = Event::create(array_merge($validated, [
            'user_id' => auth()->id(),
            'total_cost' => $totalCost,
        ]));

        return redirect()->route('events.index')->with('success', 'Event created successfully!');
    }
    
    

    public function edit(Event $event)
    {
        $this->authorize('update', $event);
        $vendors = Vendor::all(); // Fetch all vendors
        return view('events.edit', compact('event', 'vendors')); // Pass vendors to edit view
    }

    public function show(Event $event)
    {
        $this->authorize('view', $event);
        
        // eager load guests, rsvps, vendor, budgets and expenses
        $event->load(['guests', 'guests.rsvps', 'vendor', 'budgets', 'expenses']);

        // calculate expenses summary (safe if expenses table exists)
        $spent = 0;
        try {
            $spent = $event->expenses()->sum('amount');
        } catch (\Throwable $e) {
            $spent = 0;
        }

        $budget = $event->budget ?? $event->budgets->sum('allocated_amount') ?? 0;
        $remaining = $budget - $spent;

        // load communications related to assigned vendor (if any)
        $vendorCommunications = collect();
        try {
            if ($event->vendor) {
                $vendorCommunications = $event->communications()
                    ->where(function($q) use ($event) {
                        // messages sent to vendor OR messages sent from vendor (two-way)
                        $q->where(function($q2) use ($event) {
                            $q2->where('recipient_type', 'vendor')
                                ->where('recipient_id', $event->vendor->id);
                        })->orWhere(function($q3) use ($event) {
                            $q3->where('sender_type', 'vendor')
                                ->where('sender_id', $event->vendor->id);
                        });
                    })
                    ->latest()
                    ->get();
            }
        } catch (\Throwable $e) {
            $vendorCommunications = collect();
        }

        return view('events.show', compact('event', 'spent', 'remaining', 'vendorCommunications'));
    }

    public function update(\App\Http\Requests\EventUpdateRequest $request, Event $event)
    {
        $this->authorize('update', $event);
        $validated = $this->hydrateEventDates($request->validated());

        // Recalculate total cost if times or vendor present
        $totalCost = $event->total_cost;
        if (!empty($validated['start_time']) && !empty($validated['end_time'])) {
            $start = Carbon::parse($validated['start_time']);
            $end = Carbon::parse($validated['end_time']);
            $durationHours = $end->diffInHours($start);

            $vendor = isset($validated['vendor_id']) ? Vendor::find($validated['vendor_id']) : $event->vendor;
            $vendorCost = $vendor && isset($vendor->cost) ? $vendor->cost : 0;
            $totalCost = $vendorCost * max(1, ($durationHours / 2));
        }

        $event->update(array_merge($validated, ['total_cost' => $totalCost]));

        return redirect()->route('events.index')->with('success', 'Event updated.');
    }

    public function destroy(Event $event)
    {
        $this->authorize('delete', $event);

        $event->delete();

        return redirect()->route('events.index')->with('success', 'Event deleted successfully!');
    }
    
    private function hydrateEventDates(array $data): array
    {
        $date = $data['date'] ?? null;

        if (empty($date)) {
            if (!empty($data['event_date'])) {
                $date = $data['event_date'];
            } elseif (!empty($data['start_time'])) {
                $date = Carbon::parse($data['start_time'])->toDateString();
            } else {
                $date = now()->toDateString();
            }
        }

        $data['date'] = $date;

        if (empty($data['event_date'])) {
            $data['event_date'] = $date;
        }

        return $data;
    }
}
