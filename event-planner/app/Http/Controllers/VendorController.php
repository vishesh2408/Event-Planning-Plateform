<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    public function index()
    {
        $vendors = \App\Models\Vendor::all();
        return view('vendors.index', compact('vendors'));
    }
    
    public function create()
    {
        return view('vendors.create');
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'service_type' => 'required',
        ]);
    
        $data = $request->all();
        // generate a vendor secret for inbound auth if not provided
        if (empty($data['vendor_secret'])) {
            $data['vendor_secret'] = \Illuminate\Support\Str::random(40);
        }

        $vendor = \App\Models\Vendor::create($data);

        // record activity (do not log secret)
        if (auth()->check()) {
            ActivityLog::create([
                'user_id' => auth()->id(),
                'action' => 'vendor.created',
                'subject_type' => \App\Models\Vendor::class,
                'subject_id' => $vendor->id,
                'data' => json_encode(['name' => $vendor->name, 'service_type' => $vendor->service_type]),
            ]);
        }

        // If this is an AJAX/JSON request (inline creation), return JSON payload
        if ($request->wantsJson() || $request->ajax() || $request->header('Accept') === 'application/json') {
            // Do not expose vendor_secret in JSON responses
            $payload = $vendor->toArray();
            unset($payload['vendor_secret']);
            return response()->json(['vendor' => $payload], 201);
        }

        return redirect()->route('vendors.index')->with('success', 'Vendor added successfully.');
    }
    
    public function edit($id)
    {
        $vendor = \App\Models\Vendor::findOrFail($id);
        return view('vendors.edit', compact('vendor'));
    }
    
    public function update(Request $request, $id)
    {
        $vendor = \App\Models\Vendor::findOrFail($id);
        $vendor->update($request->all());
    
        return redirect()->route('vendors.index')->with('success', 'Vendor updated successfully.');
    }
    
    public function destroy($id)
    {
        \App\Models\Vendor::findOrFail($id)->delete();
        return redirect()->route('vendors.index')->with('success', 'Vendor deleted.');
    }
    
    public function show($id)
    {
        $vendor = \App\Models\Vendor::with('ratings.user')->findOrFail($id);
        $average = $vendor->averageRating();
        return view('vendors.show', compact('vendor', 'average'));
    }

    /**
     * Admin: show vendor secret management UI
     */
    public function showSecret($id)
    {
        $vendor = \App\Models\Vendor::findOrFail($id);
        return view('admin.vendor-secret', compact('vendor'));
    }

    /**
     * Admin: rotate vendor secret and display it to admin for sharing
     */
    public function rotateSecret(Request $request, $id)
    {
        $vendor = \App\Models\Vendor::findOrFail($id);
        $old = $vendor->vendor_secret;
        $new = \Illuminate\Support\Str::random(40);
        $vendor->vendor_secret = $new;
        $vendor->save();

        // Activity log (do not include secret)
        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'vendor_secret_rotated',
            'subject_type' => Vendor::class,
            'subject_id' => $vendor->id,
            'data' => json_encode(['previous_exists' => (bool)$old]),
        ]);

        // Show the new secret once to the admin via flash (do not log secret value)
        return redirect()->route('admin.vendor.secret.show', $vendor->id)->with('new_secret', $new);
    }
}
