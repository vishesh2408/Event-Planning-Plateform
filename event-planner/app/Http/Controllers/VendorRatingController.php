<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use App\Models\VendorRating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VendorRatingController extends Controller
{
    public function index(Vendor $vendor)
    {
        $ratings = $vendor->ratings()->with('user')->latest()->paginate(10);
        return view('vendors.ratings.index', compact('vendor','ratings'));
    }

    public function store(Request $request, Vendor $vendor)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'notes' => 'nullable|string|max:2000',
        ]);

        $rating = VendorRating::create([
            'vendor_id' => $vendor->id,
            'user_id' => Auth::id(),
            'rating' => $request->input('rating'),
            'notes' => $request->input('notes'),
        ]);

        return redirect()->route('vendors.show', $vendor->id)->with('success', 'Rating saved.');
    }
}
