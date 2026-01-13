<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use App\Models\Rsvp;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class PublicRsvpController extends Controller
{
    public function show($token)
    {
        $guest = Guest::where('token', $token)->firstOrFail();
        $event = $guest->event;
        return view('guests.rsvp', compact('guest','event'));
    }

    public function submit(Request $request, $token)
    {
        $guest = Guest::where('token', $token)->firstOrFail();

        $v = Validator::make($request->all(), [
            'status' => 'required|in:confirmed,declined',
        ]);

        if ($v->fails()) {
            return redirect()->back()->withErrors($v)->withInput();
        }

        $status = $request->input('status');

        // Upsert RSVP so repeated submissions update existing record instead of creating duplicates
        $rsvp = Rsvp::updateOrCreate(
            ['guest_id' => $guest->id],
            [
                'event_id' => $guest->event_id,
                'token' => $token,
                'email' => $guest->email,
                'name' => $guest->name,
                'status' => $status,
                'responded_at' => Carbon::now(),
            ]
        );

        return view('guests.thanks', compact('guest','rsvp'));
    }
}
