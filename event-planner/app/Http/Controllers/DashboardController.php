<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\User;
use App\Models\Vendor;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use App\Models\RSVP;
use App\Models\Expense;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        switch ($user->role) {
            case 'admin':
                return redirect()->route('admin.dashboard');
            case 'planner':
                return redirect()->route('planner.dashboard');
            case 'user':
                return redirect()->route('planner.dashboard'); // Treat 'user' as planner
            case 'vendor':
                return redirect()->route('vendor.dashboard');
            case 'guest':
                return redirect()->route('guest.dashboard');
            default:
                abort(403, 'Unauthorized Access');
        }
    }
    public function adminDashboard()
    {
        $totalEvents = Event::count();
        $totalBudget = Event::sum('budget');
        $totalUsers = User::where('role', 'user')->count();
        $totalVendors = Vendor::count();

        // RSVPs: attempt to use RSVP model/table if present
        $totalRsvps = 0;
        $confirmedRsvps = 0;
        $pendingRsvps = 0;

        try {
            $rsvpTable = (new RSVP())->getTable();
            if (Schema::hasTable($rsvpTable)) {
                $totalRsvps = RSVP::count();
                if (Schema::hasColumn($rsvpTable, 'status')) {
                    $confirmedRsvps = RSVP::where('status', 'confirmed')->count();
                    $pendingRsvps = RSVP::where('status', 'pending')->count();
                }
            }
        } catch (\Throwable $e) {
            // ignore and leave zeros
        }

        // Spent amount: sum expenses.amount if column exists
        $spentAmount = 0;
        try {
            $expenseTable = (new Expense())->getTable();
            if (Schema::hasTable($expenseTable) && Schema::hasColumn($expenseTable, 'amount')) {
                $spentAmount = Expense::sum('amount');
            }
        } catch (\Throwable $e) {
            // ignore
        }

        $remainingAmount = $totalBudget - $spentAmount;

        $recentEvents = Event::latest()->take(5)->get();

        // Aggregate types with counts and budget sums in one query for consistent ordering
        $typeAgg = Event::select('type', \DB::raw('count(*) as total_count'), \DB::raw('coalesce(sum(budget),0) as total_budget'))
            ->groupBy('type')
            ->get();

        $eventTypeLabels = $typeAgg->pluck('type');
        $eventTypeCounts = $typeAgg->pluck('total_count');
        $eventTypeBudgets = $typeAgg->pluck('total_budget');

        // Fix monthly data - get last 6 months of events with proper counts
        $monthsData = collect();
        $monthlyEventCountsData = collect();
        
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthsData->push($date->format('M Y'));
            $count = Event::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
            $monthlyEventCountsData->push($count);
        }
        
        $months = $monthsData;
        $monthlyEventCounts = $monthlyEventCountsData;
        
        // monthly budget sums for trend sparklines
        $monthlyBudgetSums = collect();
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $sum = Event::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->sum('budget');
            $monthlyBudgetSums->push($sum);
        }

        // Add Upcoming Events (based on future dates)
        $upcomingEvents = Event::whereDate('event_date', '>=', now())->orderBy('event_date')->take(5)->get();

        return view('admin.dashboard', compact(
            'totalEvents', 'totalBudget', 'totalUsers', 'totalVendors',
            'recentEvents', 'eventTypeLabels', 'eventTypeCounts',
            'months', 'monthlyEventCounts', 'monthlyBudgetSums',
            'eventTypeBudgets',
            'totalRsvps', 'confirmedRsvps', 'pendingRsvps',
            'spentAmount', 'remainingAmount',
            'upcomingEvents'
        ));
    }




    protected function userDashboard()
    {
        $user = Auth::user();
        // Show only events owned by the user
        $myEvents = Event::where('user_id', $user->id)->with('guests')->get();

        $totalEvents = $myEvents->count();
        $totalBudget = $myEvents->sum('budget');
        $totalGuests = $myEvents->sum(function($event) {
            return $event->guests->count();
        });
        
        // Count assigned vendors
        $assignedVendors = 0;
        try {
            $assignedVendors = \App\Models\EventVendor::whereIn('event_id', $myEvents->pluck('id'))->distinct('vendor_id')->count('vendor_id');
        } catch (\Throwable $e) {
            // Ignore if table doesn't exist
        }

        $upcomingEvents = $myEvents->filter(function ($event) {
            return $event->event_date && \Carbon\Carbon::parse($event->event_date)->isFuture();
        })->sortBy('event_date')->take(5);

        // RSVP stats
        $totalRsvps = 0;
        $confirmedRsvps = 0;
        $pendingRsvps = 0;
        $declinedRsvps = 0;
        
        try {
            $eventIds = $myEvents->pluck('id');
            if (Schema::hasTable('rsvps')) {
                $rsvps = RSVP::whereIn('event_id', $eventIds)->get();
                $totalRsvps = $rsvps->count();
                $confirmedRsvps = $rsvps->where('status', 'confirmed')->count();
                $pendingRsvps = $rsvps->where('status', 'pending')->count();
                $declinedRsvps = $rsvps->where('status', 'declined')->count();
            }
        } catch (\Throwable $e) {
            // Ignore
        }

        return view('planner.dashboard', compact(
            'myEvents', 'totalBudget', 'totalGuests', 'assignedVendors',
            'upcomingEvents', 'totalRsvps', 'confirmedRsvps', 'pendingRsvps', 'declinedRsvps'
        ));
    }

    /**
     * Planner-specific dashboard (alias for userDashboard)
     */
    public function plannerDashboard()
    {
        return $this->userDashboard();
    }
    
    /**
     * Dashboard view for vendors.
     */
    public function vendorDashboard()
    {
        $user = Auth::user();

        // Try to find a Vendor entry matching this user's email (common pattern in this app)
        $vendor = null;
        try {
            $vendor = Vendor::where('email', $user->email)->first();
        } catch (\Throwable $e) {
            $vendor = null;
        }

        $totalVendors = Vendor::count();
        
        // Get vendor's assigned events
        $vendorEvents = collect([]);
        $vendorEventsCount = 0;
        if ($vendor) {
            try {
                $vendorEvents = $vendor->events()->with('user')->get();
                $vendorEventsCount = $vendorEvents->count();
            } catch (\Throwable $e) {
                $vendorEvents = collect([]);
            }
        }
        
        // Get vendor's average rating
        $avgRating = $vendor ? $vendor->averageRating() : null;
        
        // Get vendor's ratings/reviews
        $ratings = collect([]);
        if ($vendor) {
            try {
                $ratings = \App\Models\VendorRating::with('event')
                    ->where('vendor_id', $vendor->id)
                    ->latest()
                    ->take(5)
                    ->get();
            } catch (\Throwable $e) {
                $ratings = collect([]);
            }
        }

        // Mock tasks data (in a real app, you'd have a Task model)
        // For now, we'll create some sample data
        $tasks = collect([]);
        $pendingTasks = 0;
        
        // Mock uploaded files count
        $filesUploaded = 0;
        if ($vendor) {
            try {
                $filesUploaded = \App\Models\Attachment::where('vendor_id', $vendor->id)->count();
            } catch (\Throwable $e) {
                $filesUploaded = 0;
            }
        }

        return view('vendor.dashboard', compact(
            'user', 
            'vendor', 
            'totalVendors', 
            'vendorEvents',
            'vendorEventsCount', 
            'avgRating',
            'ratings',
            'tasks',
            'pendingTasks',
            'filesUploaded'
        ));
    }

    /**
     * Dashboard view for guests.
     */
    public function guestDashboard()
    {
        $user = Auth::user();

        // Find guest records matching this user's email
        $guestInvites = [];
        try {
            $guestInvites = \App\Models\Guest::with('event')->where('email', $user->email)->get();
        } catch (\Throwable $e) {
            $guestInvites = collect([]);
        }

        return view('guest.dashboard', compact('user', 'guestInvites'));
    }

    /**
     * Guest Events - View all event invitations
     */
    public function guestEvents()
    {
        $user = Auth::user();

        // Find guest records matching this user's email
        $guestInvites = [];
        try {
            $guestInvites = \App\Models\Guest::with(['event', 'rsvp'])->where('email', $user->email)->get();
        } catch (\Throwable $e) {
            $guestInvites = collect([]);
        }

        return view('guest.events', compact('user', 'guestInvites'));
    }

    /**
     * Guest RSVP - Manage RSVP responses
     */
    public function guestRsvp()
    {
        $user = Auth::user();

        // Find guest records matching this user's email
        $guestInvites = [];
        try {
            $guestInvites = \App\Models\Guest::with(['event', 'rsvp'])->where('email', $user->email)->get();
        } catch (\Throwable $e) {
            $guestInvites = collect([]);
        }

        return view('guest.rsvp', compact('user', 'guestInvites'));
    }

    /**
     * Update RSVP status
     */
    public function updateRsvp(\Illuminate\Http\Request $request, $guestId)
    {
        $user = Auth::user();

        try {
            $guest = \App\Models\Guest::where('id', $guestId)->where('email', $user->email)->firstOrFail();
            
            // Find or create RSVP
            $rsvp = \App\Models\RSVP::firstOrCreate(
                ['guest_id' => $guest->id, 'event_id' => $guest->event_id],
                ['status' => 'pending']
            );
            
            $rsvp->status = $request->input('status');
            $rsvp->response_message = $request->input('message', null);
            $rsvp->save();

            return redirect()->back()->with('success', 'RSVP updated successfully!');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Failed to update RSVP.');
        }
    }

    /**
     * Guest Seating - View assigned seating
     */
    public function guestSeating()
    {
        $user = Auth::user();

        // Find guest records with seating info
        $guestSeating = [];
        try {
            $guestSeating = \App\Models\Guest::with(['event', 'tableGuest.table'])
                ->where('email', $user->email)
                ->get();
        } catch (\Throwable $e) {
            $guestSeating = collect([]);
        }

        return view('guest.seating', compact('user', 'guestSeating'));
    }

    /**
     * Guest Notifications - View event notifications
     */
    public function guestNotifications()
    {
        $user = Auth::user();

        // Find guest records
        $guests = [];
        $notifications = collect([]);
        
        try {
            $guests = \App\Models\Guest::where('email', $user->email)->pluck('id');
            
            // Get notifications (communications) for guest's events
            $guestEventIds = \App\Models\Guest::where('email', $user->email)->pluck('event_id');
            
            if ($guestEventIds->isNotEmpty()) {
                $notifications = \App\Models\Communication::with('event')
                    ->whereIn('event_id', $guestEventIds)
                    ->where(function($query) use ($user) {
                        $query->whereNull('recipient_email')
                            ->orWhere('recipient_email', $user->email);
                    })
                    ->latest()
                    ->get();
            }
        } catch (\Throwable $e) {
            $notifications = collect([]);
        }

        return view('guest.notifications', compact('user', 'notifications'));
    }

    /**
     * Vendor Events - View assigned events
     */
    public function vendorEvents()
    {
        $user = Auth::user();
        $vendor = Vendor::where('email', $user->email)->first();
        
        $vendorEvents = collect([]);
        if ($vendor) {
            try {
                $vendorEvents = $vendor->events()->with('user')->latest()->get();
            } catch (\Throwable $e) {
                $vendorEvents = collect([]);
            }
        }

        return view('vendor.events', compact('user', 'vendor', 'vendorEvents'));
    }

    /**
     * Vendor Tasks - View and manage tasks
     */
    public function vendorTasks()
    {
        $user = Auth::user();
        $vendor = Vendor::where('email', $user->email)->first();
        
        // Mock tasks - in real app, create Task model
        $tasks = collect([]);
        
        return view('vendor.tasks', compact('user', 'vendor', 'tasks'));
    }

    /**
     * Vendor Uploads - File upload interface
     */
    public function vendorUploads()
    {
        $user = Auth::user();
        $vendor = Vendor::where('email', $user->email)->first();
        
        $vendorEvents = collect([]);
        $uploads = collect([]);
        
        if ($vendor) {
            try {
                $vendorEvents = $vendor->events()->get();
                $uploads = \App\Models\Attachment::where('vendor_id', $vendor->id)
                    ->with('event')
                    ->latest()
                    ->get();
            } catch (\Throwable $e) {
                //
            }
        }

        return view('vendor.uploads', compact('user', 'vendor', 'vendorEvents', 'uploads'));
    }

    /**
     * Store vendor upload
     */
    public function vendorStoreUpload(\Illuminate\Http\Request $request)
    {
        $user = Auth::user();
        $vendor = Vendor::where('email', $user->email)->first();

        if (!$vendor) {
            return redirect()->back()->with('error', 'Vendor profile not found.');
        }

        $request->validate([
            'event_id' => 'required|exists:events,id',
            'file_type' => 'required|string',
            'file' => 'required|file|max:10240', // 10MB max
        ]);

        try {
            $file = $request->file('file');
            $path = $file->store('vendor-uploads', 'public');

            \App\Models\Attachment::create([
                'event_id' => $request->event_id,
                'vendor_id' => $vendor->id,
                'file_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'file_type' => $request->file_type,
                'uploaded_by' => $user->id,
            ]);

            return redirect()->back()->with('success', 'File uploaded successfully!');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Failed to upload file.');
        }
    }

    /**
     * Vendor Ratings - View ratings and reviews
     */
    public function vendorRatings()
    {
        $user = Auth::user();
        $vendor = Vendor::where('email', $user->email)->first();
        
        $ratings = collect([]);
        $avgRating = null;
        
        if ($vendor) {
            try {
                $ratings = \App\Models\VendorRating::with('event')
                    ->where('vendor_id', $vendor->id)
                    ->latest()
                    ->get();
                $avgRating = $vendor->averageRating();
            } catch (\Throwable $e) {
                //
            }
        }

        return view('vendor.ratings', compact('user', 'vendor', 'ratings', 'avgRating'));
    }

    /**
     * Vendor Messages - Communication center
     */
    public function vendorMessages()
    {
        $user = Auth::user();
        $vendor = Vendor::where('email', $user->email)->first();
        
        $messages = collect([]);
        
        if ($vendor) {
            try {
                // Get messages from events vendor is assigned to
                $eventIds = $vendor->events()->pluck('events.id');
                
                $messages = \App\Models\Communication::with('event')
                    ->whereIn('event_id', $eventIds)
                    ->latest()
                    ->get();
            } catch (\Throwable $e) {
                //
            }
        }

        return view('vendor.messages', compact('user', 'vendor', 'messages'));
    }

    /**
     * Planner Budgets Overview - View all event budgets
     */
    public function plannerBudgets()
    {
        $user = Auth::user();
        $myEvents = Event::where('user_id', $user->id)->with('budgets', 'expenses')->get();
        
        $totalBudget = $myEvents->sum('budget');
        $totalExpenses = 0;
        
        try {
            foreach ($myEvents as $event) {
                $totalExpenses += $event->expenses->sum('amount');
            }
        } catch (\Throwable $e) {
            //
        }
        
        $remainingBudget = $totalBudget - $totalExpenses;

        return view('planner.budgets', compact('myEvents', 'totalBudget', 'totalExpenses', 'remainingBudget'));
    }

    /**
     * Planner Seating Overview - View all seating arrangements
     */
    public function plannerSeating()
    {
        $user = Auth::user();
        $myEvents = Event::where('user_id', $user->id)->with('tables.tableGuests.guest')->get();
        
        $totalTables = 0;
        $totalSeats = 0;
        $assignedSeats = 0;
        
        try {
            foreach ($myEvents as $event) {
                $totalTables += $event->tables->count();
                $totalSeats += $event->tables->sum('capacity');
                foreach ($event->tables as $table) {
                    $assignedSeats += $table->tableGuests->count();
                }
            }
        } catch (\Throwable $e) {
            //
        }

        return view('planner.seating', compact('myEvents', 'totalTables', 'totalSeats', 'assignedSeats'));
    }

    /**
     * Planner Timelines Overview - View all event timelines
     */
    public function plannerTimelines()
    {
        $user = Auth::user();
        $myEvents = Event::where('user_id', $user->id)->with('timelines')->get();
        
        $totalTimelines = 0;
        $upcomingMilestones = collect([]);
        
        try {
            foreach ($myEvents as $event) {
                $totalTimelines += $event->timelines->count();
                foreach ($event->timelines as $timeline) {
                    if (\Carbon\Carbon::parse($timeline->scheduled_date)->isFuture()) {
                        $upcomingMilestones->push($timeline);
                    }
                }
            }
        } catch (\Throwable $e) {
            //
        }
        
        $upcomingMilestones = $upcomingMilestones->sortBy('scheduled_date')->take(10);

        return view('planner.timelines', compact('myEvents', 'totalTimelines', 'upcomingMilestones'));
    }

    /**
     * Admin Users - View all users
     */
    public function adminUsers()
    {
        $users = User::where('role', '!=', 'admin')->latest()->get();
        $totalUsers = $users->count();
        $planners = $users->where('role', 'planner')->count();
        $vendors = $users->where('role', 'vendor')->count();
        $guests = $users->where('role', 'guest')->count();

        return view('admin.users', compact('users', 'totalUsers', 'planners', 'vendors', 'guests'));
    }

    /**
     * Admin User Details - View individual user details
     */
    public function adminUserDetails(User $user)
    {
        // Load relationships based on role
        if ($user->role === 'planner') {
            $user->load(['events.guests', 'events.vendors']);
        } elseif ($user->role === 'guest') {
            $user->load(['guestRecords' => function($query) {
                $query->with('event');
            }]);
        } elseif ($user->role === 'vendor') {
            $user->load(['vendorRecords' => function($query) {
                $query->with('event');
            }]);
        }

        return view('admin.user-details', compact('user'));
    }

    /**
     * Admin Planners - View all planners
     */
    public function adminPlanners()
    {
        $planners = User::where('role', 'planner')->with('events')->latest()->get();
        $totalPlanners = $planners->count();
        $totalEvents = Event::count();

        return view('admin.planners', compact('planners', 'totalPlanners', 'totalEvents'));
    }

    /**
     * Admin Guests - View all guests
     */
    public function adminGuests()
    {
        $guestUsers = User::where('role', 'guest')->latest()->get();
        $guestRecords = \App\Models\Guest::with(['event', 'user'])->latest()->get();
        $totalGuests = $guestUsers->count();
        $totalInvitations = $guestRecords->count();
        $acceptedCount = $guestRecords->where('rsvp_status', 'accepted')->count();
        $declinedCount = $guestRecords->where('rsvp_status', 'declined')->count();
        $pendingCount = $guestRecords->whereNull('rsvp_status')->count();

        return view('admin.guests', compact('guestUsers', 'guestRecords', 'totalGuests', 'totalInvitations', 'acceptedCount', 'declinedCount', 'pendingCount'));
    }

    /**
     * Admin Events - View all events
     */
    public function adminEvents()
    {
        $events = Event::with('user')->latest()->get();
        $totalEvents = $events->count();
        $upcomingEvents = $events->filter(function($event) {
            return \Carbon\Carbon::parse($event->event_date)->isFuture();
        })->count();
        $pastEvents = $events->filter(function($event) {
            return \Carbon\Carbon::parse($event->event_date)->isPast();
        })->count();

        return view('admin.events', compact('events', 'totalEvents', 'upcomingEvents', 'pastEvents'));
    }

    /**
     * Admin Reports - View system reports
     */
    public function adminReports()
    {
        $totalEvents = Event::count();
        $totalUsers = User::count();
        $totalVendors = Vendor::count();
        $totalBudget = Event::sum('budget');
        
        // Monthly stats
        $monthlyEvents = collect(range(0, 5))->map(function($i) {
            $month = now()->subMonths($i);
            return [
                'month' => $month->format('M Y'),
                'events' => Event::whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)
                    ->count()
            ];
        })->reverse();

        // Event types breakdown
        $eventTypes = Event::select('type', \DB::raw('count(*) as count'))
            ->groupBy('type')
            ->get();

        return view('admin.reports', compact(
            'totalEvents', 
            'totalUsers', 
            'totalVendors', 
            'totalBudget',
            'monthlyEvents',
            'eventTypes'
        ));
    }
    
}




