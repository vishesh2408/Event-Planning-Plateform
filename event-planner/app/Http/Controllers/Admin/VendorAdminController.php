<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use Illuminate\Http\Request;

class VendorAdminController extends Controller
{
    public function index()
    {
        $vendors = Vendor::latest()->get();
        return view('admin.vendors.index', compact('vendors'));
    }

    /**
     * Show vendor detail page for admins.
     */
    public function show(Vendor $vendor)
    {
        $logs = \App\Models\ActivityLog::where('subject_type', Vendor::class)->where('subject_id', $vendor->id)->latest()->get();
        $vendor->load('ratings.user');

        // communications where vendor is sender or recipient
        $communications = \App\Models\Communication::where(function($q) use ($vendor){
            $q->where('sender_type', Vendor::class)->where('sender_id', $vendor->id);
        })->orWhere(function($q) use ($vendor){
            $q->where('recipient_type', Vendor::class)->where('recipient_id', $vendor->id);
        })->latest()->limit(25)->get();

        // events assigned to vendor (if any relationship exists; fallback to events where vendor_id exists)
        $events = $vendor->events()->latest()->get();

        return view('admin.vendors.show', compact('vendor', 'logs', 'communications', 'events'));
    }
}
