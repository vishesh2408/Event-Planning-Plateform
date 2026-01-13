<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\TimelineController;
use App\Http\Controllers\SeatingArrangementController;
use App\Http\Controllers\CommunicationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\RSVPController;
use App\Http\Controllers\TableController;
use App\Http\Controllers\TableGuestController;
use App\Http\Controllers\EventNoteController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GuestImportController;
use App\Http\Controllers\PublicRsvpController;
use App\Http\Controllers\SearchController;

// Landing Page (No auth required)
Route::get('/', function () {
    return view('landing');
})->name('landing');

// Include auth routes (handles login, register, logout, password reset)
require __DIR__.'/auth.php';

// Main dashboard redirect (role-based routing)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Global Search Route
    Route::get('/search', [SearchController::class, 'search'])->name('search');
    
    // Profile Management (all roles)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// === GUEST ROUTES === (Most restricted - can only view their invitations)
Route::middleware(['auth', 'role:guest'])->prefix('guest')->name('guest.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'guestDashboard'])->name('dashboard');
    Route::get('/events', [DashboardController::class, 'guestEvents'])->name('events');
    Route::get('/rsvp', [DashboardController::class, 'guestRsvp'])->name('rsvp');
    Route::post('/rsvp/{guest}', [DashboardController::class, 'updateRsvp'])->name('rsvp.update');
    Route::get('/seating', [DashboardController::class, 'guestSeating'])->name('seating');
    Route::get('/notifications', [DashboardController::class, 'guestNotifications'])->name('notifications');
});

// === VENDOR ROUTES === (Work-focused - assigned events, tasks, uploads)
Route::middleware(['auth', 'role:vendor'])->prefix('vendor')->name('vendor.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'vendorDashboard'])->name('dashboard');
    Route::get('/events', [DashboardController::class, 'vendorEvents'])->name('events');
    Route::get('/tasks', [DashboardController::class, 'vendorTasks'])->name('tasks');
    Route::get('/uploads', [DashboardController::class, 'vendorUploads'])->name('uploads');
    Route::post('/uploads', [DashboardController::class, 'vendorStoreUpload'])->name('uploads.store');
    Route::get('/ratings', [DashboardController::class, 'vendorRatings'])->name('ratings');
    Route::get('/messages', [DashboardController::class, 'vendorMessages'])->name('messages');
});

// === PLANNER ROUTES === (Event management - create events, manage guests, vendors, budgets)
Route::middleware(['auth', 'role:planner,user'])->prefix('planner')->name('planner.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'plannerDashboard'])->name('dashboard');
    Route::get('/budgets', [DashboardController::class, 'plannerBudgets'])->name('budgets');
    Route::get('/seating', [DashboardController::class, 'plannerSeating'])->name('seating');
    Route::get('/timelines', [DashboardController::class, 'plannerTimelines'])->name('timelines');
});

// Planner event management routes (without prefix for backward compatibility)
Route::middleware(['auth', 'role:planner,user'])->group(function () {
    // Core resources
    Route::resources([
        'events' => EventController::class,
        'guests' => GuestController::class,
        'vendors' => VendorController::class,
        'budgets' => BudgetController::class,
        'timelines' => TimelineController::class,
        'seating-arrangements' => SeatingArrangementController::class,
        'communications' => CommunicationController::class,
        'messages' => MessageController::class,
        'rsvps' => RSVPController::class,
        'tables' => TableController::class,
        'table-guests' => TableGuestController::class,
        'event-notes' => EventNoteController::class,
        'expenses' => ExpenseController::class,
    ]);

    // Guest import (CSV)
    Route::get('events/{event}/guests/import', [GuestImportController::class, 'show'])->name('events.guests.import.form');
    Route::post('events/{event}/guests/import', [GuestImportController::class, 'import'])->name('events.guests.import');

    // Vendor ratings (planners can rate vendors)
    Route::get('vendors/{vendor}/ratings', [\App\Http\Controllers\VendorRatingController::class, 'index'])->name('vendors.ratings.index');
    Route::post('vendors/{vendor}/ratings', [\App\Http\Controllers\VendorRatingController::class, 'store'])->name('vendors.ratings.store');

    // Budgets and expenses nested under events
    Route::get('events/{event}/budgets', [\App\Http\Controllers\BudgetController::class, 'index'])->name('budgets.index');
    Route::get('events/{event}/budgets/create', [\App\Http\Controllers\BudgetController::class, 'create'])->name('budgets.create');
    Route::post('events/{event}/budgets', [\App\Http\Controllers\BudgetController::class, 'store'])->name('budgets.store');
    Route::get('events/{event}/budgets/{budget}/edit', [\App\Http\Controllers\BudgetController::class, 'edit'])->name('budgets.edit');
    Route::patch('events/{event}/budgets/{budget}', [\App\Http\Controllers\BudgetController::class, 'update'])->name('budgets.update');
    Route::delete('events/{event}/budgets/{budget}', [\App\Http\Controllers\BudgetController::class, 'destroy'])->name('budgets.destroy');

    // Expenses
    Route::get('events/{event}/expenses', [\App\Http\Controllers\ExpenseController::class, 'index'])->name('expenses.index');
    Route::post('events/{event}/expenses', [\App\Http\Controllers\ExpenseController::class, 'store'])->name('expenses.store');
    Route::delete('events/{event}/expenses/{expense}', [\App\Http\Controllers\ExpenseController::class, 'destroy'])->name('expenses.destroy');

    // Seating assignments
    Route::get('events/{event}/seating', [\App\Http\Controllers\SeatingArrangementController::class, 'index'])->name('events.seating.index');
    Route::post('events/{event}/seating', [\App\Http\Controllers\SeatingArrangementController::class, 'store'])->name('events.seating.store');
    Route::post('events/{event}/seating/remove', [\App\Http\Controllers\SeatingArrangementController::class, 'remove'])->name('events.seating.remove');

    // Table management
    Route::post('events/{event}/tables', [\App\Http\Controllers\TableController::class, 'store'])->name('events.tables.store');
    Route::patch('events/{event}/tables/{table}', [\App\Http\Controllers\TableController::class, 'update'])->name('events.tables.update');
    Route::delete('events/{event}/tables/{table}', [\App\Http\Controllers\TableController::class, 'destroy'])->name('events.tables.destroy');
    Route::patch('events/{event}/tables/{table}/restore', [\App\Http\Controllers\TableController::class, 'restore'])->name('events.tables.restore');

    // Backwards-compatible seating routes
    Route::get('events/{event}/seating/create', [\App\Http\Controllers\SeatingArrangementController::class, 'create'])->name('seating_arrangements.create');
    Route::post('events/{event}/seating/store', [\App\Http\Controllers\SeatingArrangementController::class, 'store'])->name('seating_arrangements.store');

    // Timelines
    Route::get('events/{event}/timelines', [\App\Http\Controllers\TimelineController::class, 'index'])->name('timelines.index');
    Route::get('events/{event}/timelines/create', [\App\Http\Controllers\TimelineController::class, 'create'])->name('timelines.create');
    Route::post('events/{event}/timelines', [\App\Http\Controllers\TimelineController::class, 'store'])->name('timelines.store');
    Route::get('timelines/{timeline}/edit', [\App\Http\Controllers\TimelineController::class, 'edit'])->name('timelines.edit');
    Route::patch('timelines/{timeline}', [\App\Http\Controllers\TimelineController::class, 'update'])->name('timelines.update');
    Route::delete('timelines/{timeline}', [\App\Http\Controllers\TimelineController::class, 'destroy'])->name('timelines.destroy');

    // Communications
    Route::get('events/{event}/communications/create', [\App\Http\Controllers\CommunicationController::class, 'create'])->name('events.communications.create');
    Route::post('events/{event}/communications', [\App\Http\Controllers\CommunicationController::class, 'store'])->name('events.communications.store');
    Route::post('events/{event}/communications/inbound', [\App\Http\Controllers\CommunicationController::class, 'inbound'])->name('events.communications.inbound');

    // Calendar
    Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar');
    Route::view('/settings', 'settings.index')->name('settings.index');
});

// === ADMIN ROUTES === (Platform management - all users, all events, system settings)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'adminDashboard'])->name('dashboard');
    Route::get('/users', [DashboardController::class, 'adminUsers'])->name('users');
    Route::get('/users/{user}', [DashboardController::class, 'adminUserDetails'])->name('users.show');
    Route::get('/planners', [DashboardController::class, 'adminPlanners'])->name('planners');
    Route::get('/guests', [DashboardController::class, 'adminGuests'])->name('guests');
    Route::get('/events', [DashboardController::class, 'adminEvents'])->name('events');
    Route::get('/reports', [DashboardController::class, 'adminReports'])->name('reports');

    // Admin pages
    Route::get('/vendors', [\App\Http\Controllers\Admin\VendorAdminController::class, 'index'])->name('vendors.index');
    Route::get('/vendors/{vendor}', [\App\Http\Controllers\Admin\VendorAdminController::class, 'show'])->name('vendors.show');
    Route::get('/activity-logs', [\App\Http\Controllers\Admin\ActivityLogController::class, 'index'])->name('activity-logs');
    Route::view('/upload', 'admin.upload')->name('upload');
    Route::view('/vendor-rating', 'admin.vendor-rating')->name('vendor-rating');
    Route::view('/qr-checkin', 'admin.qr-checkin')->name('qr-checkin');
    
    // Admin settings
    Route::get('/settings', [\App\Http\Controllers\Admin\SettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings', [\App\Http\Controllers\Admin\SettingsController::class, 'update'])->name('settings.update');
    
    // Vendor secret management
    Route::get('vendors/{vendor}/secret', [\App\Http\Controllers\Admin\VendorSecretController::class, 'show'])->name('vendors.secret.show');
    Route::post('vendors/{vendor}/secret/rotate', [\App\Http\Controllers\Admin\VendorSecretController::class, 'rotate'])->name('vendors.secret.rotate');
    Route::post('vendors/{vendor}/secret/revoke', [\App\Http\Controllers\Admin\VendorSecretController::class, 'revoke'])->name('vendors.secret.revoke');
    Route::post('vendors/{vendor}/secret/rotate-partial', [\App\Http\Controllers\Admin\VendorSecretController::class, 'rotatePartial'])->name('vendors.secret.rotate.partial');
});

// Public RSVP endpoints (no auth)
Route::get('rsvp/{token}', [PublicRsvpController::class, 'show'])->name('rsvp.show');
Route::post('rsvp/{token}', [PublicRsvpController::class, 'submit'])->name('rsvp.submit');

// Public endpoint for vendor inbound replies (simulated). In production secure this (signed URL or token).
Route::post('public/events/{event}/communications/inbound', [\App\Http\Controllers\CommunicationController::class, 'inbound'])->name('public.events.communications.inbound');






// use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\AuthController;
// use App\Http\Controllers\DashboardController;
// use App\Http\Controllers\EventController;
// use App\Http\Controllers\GuestController;
// use App\Http\Controllers\VendorController;
// use App\Http\Controllers\BudgetController;
// use App\Http\Controllers\TimelineController;
// use App\Http\Controllers\SeatingArrangementController;
// use App\Http\Controllers\CommunicationController;
// use App\Http\Controllers\ProfileController;
// use App\Http\Controllers\CalendarController;
// use App\Http\Controllers\MessageController;
// use App\Http\Controllers\RSVPController;
// use App\Http\Controllers\TableController;
// use App\Http\Controllers\TableGuestController;
// use App\Http\Controllers\EventNoteController;
// use App\Http\Controllers\ExpenseController;


// // Landing Page (No auth required)
// Route::get('/', function () {
//     return view('landing');
// })->name('landing');



// // Include auth routes (Login/Register/Forgot Password etc.)
// require __DIR__.'/auth.php';



// // Auth routes
// Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
// Route::post('/login', [AuthController::class, 'login']);

// Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
// Route::post('/register', [AuthController::class, 'register']);

// Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboards (you will create these later)
// Route::get('/admin/dashboard', function () {
//     return 'dashboard';  // Replace with actual admin dashboard view
// })->name('admin.dashboard');

// // Planner Dashboard (directly inside views folder)
// Route::get('/dashboard', function () {
//     return view('dashboard');  // Replace with actual view name, e.g., 'planner-dashboard'
// })->name('dashboard');




// User routes
// Route::middleware(['auth', 'role:user'])->group(function () {
//     // Route::get('/dashboard', [DashboardController::class, 'userDashboard'])->name('dashboard');
//     Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('auth');
//     // User-specific routes
// });

// // Admin routes
// Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
//     // Route::get('/admin/dashboard', [DashboardController::class, 'adminDashboard'])->name('admin.dashboard');
//     Route::get('/admin/dashboard', [DashboardController::class, 'index'])->middleware('auth');
//     // Admin-specific routes
// });



// Authenticated routes
//Route::middleware(['auth'])->group(function () {
    
    // Common user dashboard (role: user)
   // Route::middleware('role:user')->group(function () {
     //   Route::get('/dashboard', [DashboardController::class, 'userDashboard'])->name('dashboard');
        
//         // User-specific routes
//         Route::resource('events', EventController::class);
//         Route::resource('guests', GuestController::class);
//         Route::resource('vendors', VendorController::class);
//         Route::resource('budgets', BudgetController::class);
//         Route::resource('timelines', TimelineController::class);
//         Route::resource('seating-arrangements', SeatingArrangementController::class);
//         Route::resource('communications', CommunicationController::class);
//         Route::resource('messages', MessageController::class);
//         Route::resource('rsvps', RSVPController::class);
//         Route::resource('tables', TableController::class);
//         Route::resource('table-guests', TableGuestController::class);
//         Route::resource('event-notes', EventNoteController::class);
//         Route::resource('expenses', ExpenseController::class);
//         Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar');
//    // });

//     // Admin dashboard (role: admin)
//    // Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
//     //    Route::get('/dashboard', [DashboardController::class, 'adminDashboard'])->name('dashboard');

//         // Admin-specific routes
//         Route::get('/activity-logs', function () {
//             return view('admin.activity-logs');
//         })->name('activity-logs');

//         Route::get('/calendar', function () {
//             return view('admin.calendar');
//         })->name('calendar');

//         Route::get('/upload', function () {
//             return view('admin.upload');
//         })->name('upload');

//         Route::get('/vendor-rating', function () {
//             return view('admin.vendor-rating');
//         })->name('vendor-rating');

//         Route::get('/qr-checkin', function () {
//             return view('admin.qr-checkin');
//         })->name('qr-checkin');
//    // });

//     // Profile Management
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// //});






// // Dashboards
// Route::get('/admin/dashboard', [DashboardController::class, 'adminDashboard'])->name('admin.dashboard');
// Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');  // Calls index(), which handles both planner and user
// //Route::get('/user/dashboard', [DashboardController::class, 'index'])->name('user.dashboard'); // Same as planner dashboard







 















// use App\Http\Controllers\ProfileController;
// use Illuminate\Support\Facades\Route;

// use App\Http\Controllers\AdminController;
// use App\Http\Controllers\EventController;

// use App\Http\Controllers\VendorController;

// use App\Http\Controllers\DashboardController;

// use App\Http\Controllers\BudgetController;

// use App\Http\Controllers\TimelineController;

// use App\Http\Controllers\SeatingArrangementController;






// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });


// // routes/web.php

// Route::middleware(['auth', 'role:admin'])->group(function () {
//     Route::get('/admin-dashboard', function () {
//         return view('admin.dashboard');
//     });
// });

// Route::middleware(['auth', 'role:planner'])->group(function () {
//     Route::get('/planner-dashboard', function () {
//         return view('planner.dashboard');
//     });
// });

// Route::middleware(['auth', 'role:admin'])->group(function () {
//     Route::get('/admin/dashboard', [AdminController::class, 'index']);
// });

// Route::middleware(['auth', 'role:planner,vendor'])->group(function () {
//     Route::get('/events', [EventController::class, 'index']);
// });


// // In web.php (routes)

// Route::middleware(['auth', 'role:admin'])->group(function () {
//     Route::get('/admin/dashboard', [AdminController::class, 'index']);
// });

// Route::middleware(['auth', 'role:planner,vendor'])->group(function () {
//     Route::get('/events', [EventController::class, 'index']);
// });


// // use App\Http\Controllers\EventController;

// Route::middleware(['auth'])->group(function () {
//     Route::resource('events', EventController::class);
// });


// Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar');


// Route::resource('vendors', VendorController::class);

// Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth'])->name('dashboard');




// Route::resource('budgets', BudgetController::class)->middleware('auth');

// // routes/web.php


// Route::resource('events.{event}/timelines', TimelineController::class);


// Route::resource('events/{event}/seating-arrangements', SeatingArrangementController::class);


// Route::get('events/{event}/communications/create', [CommunicationController::class, 'create'])->name('communications.create');
// Route::post('events/{event}/communications', [CommunicationController::class, 'store'])->name('communications.store');


// Route::prefix('events/{event}')->group(function () {
//     Route::resource('budgets', BudgetController::class)->except(['show']);
// });



// require __DIR__.'/auth.php';


// arrange and update with new route logic to run this whole website use my file organization


// add this

// use App\Http\Controllers\DashboardController;

// Route::middleware(['auth'])->group(function () {
//     // Normal user dashboard
//     Route::get('/dashboard', [DashboardController::class, 'userDashboard'])->name('dashboard');
// });

// // Admin routes
// Route::middleware(['auth', 'role:admin'])->group(function () {
//     Route::get('/admin/dashboard', [DashboardController::class, 'adminDashboard'])->name('admin.dashboard');
// });
