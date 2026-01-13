<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Vendor;
use App\Models\ActivityLog;
use Illuminate\Support\Str;

class VendorSecretController extends Controller
{
    /**
     * Show the vendor secret management UI.
     */
    public function show(Vendor $vendor)
    {
        return view('admin.vendor-secret', compact('vendor'));
    }

    /**
     * Rotate/generate a new vendor secret.
     */
    public function rotate(Request $request, Vendor $vendor)
    {
        // require explicit confirmation flag from the client
        $request->validate(['confirmed' => 'accepted']);

        $oldSecret = $vendor->vendor_secret;
        $old = (bool) $oldSecret;

        // Clear any previous temp secret info (we are doing a full rotate)
        $vendor->previous_vendor_secret = null;
        $vendor->previous_vendor_secret_expires_at = null;

        $secret = Str::random(60);
        $vendor->vendor_secret = $secret;
        $vendor->save();

        // Record activity (do not store the secret in logs). Include contextual metadata.
        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'vendor.secret.rotated',
            'subject_type' => Vendor::class,
            'subject_id' => $vendor->id,
            'data' => json_encode([
                'previous_exists' => $old,
                'ip' => $request->ip(),
                'user_agent' => substr($request->userAgent() ?? '', 0, 1000),
            ]),
        ]);

        // For security, only show the new secret once in the session
        return redirect()->route('admin.vendors.index')->with('new_secret', $secret);
    }

    /**
     * Rotate vendor secret but keep the previous secret valid for a short grace period.
     */
    public function rotatePartial(Request $request, Vendor $vendor)
    {
        $request->validate(['confirmed' => 'accepted', 'grace_minutes' => 'nullable|integer|min:1|max:1440']);

        $grace = (int) ($request->input('grace_minutes', 15));

        $old = (bool) $vendor->vendor_secret;
        $oldSecret = $vendor->vendor_secret;

        // store old secret and expiry
        $vendor->previous_vendor_secret = $oldSecret;
        $vendor->previous_vendor_secret_expires_at = now()->addMinutes($grace);

        // set new secret
        $secret = Str::random(60);
        $vendor->vendor_secret = $secret;
        $vendor->save();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'vendor.secret.rotated_partial',
            'subject_type' => Vendor::class,
            'subject_id' => $vendor->id,
            'data' => json_encode([
                'previous_exists' => $old,
                'grace_minutes' => $grace,
                'ip' => $request->ip(),
            ]),
        ]);

        return redirect()->route('admin.vendors.show', $vendor->id)->with('new_secret', $secret);
    }

    /**
     * Revoke (clear) the vendor secret and record an activity entry.
     */
    public function revoke(Request $request, Vendor $vendor)
    {
        // require explicit confirmation
        $request->validate(['confirmed' => 'accepted']);

        $had = (bool) $vendor->vendor_secret;
        $vendor->vendor_secret = null;
        $vendor->save();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'vendor.secret.revoked',
            'subject_type' => Vendor::class,
            'subject_id' => $vendor->id,
            'data' => json_encode([
                'previous_exists' => $had,
                'ip' => $request->ip(),
                'user_agent' => substr($request->userAgent() ?? '', 0, 1000),
            ]),
        ]);

        return redirect()->route('admin.vendors.index')->with('success', 'Vendor secret revoked.');
    }
}
