<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Communication;
use App\Models\Guest;
use App\Models\Vendor;
use App\Models\Event;
use Illuminate\Support\Facades\Mail;
use App\Mail\EventNotificationMail;

use Illuminate\Support\Facades\Auth;

class CommunicationController extends Controller
{
    //
    public function create(Event $event = null)
    {
        if (!$event || !$event->getKey()) {
            $eventQuery = Event::orderBy('event_date');
            if (auth()->user()?->role !== 'admin') {
                $eventQuery->where('user_id', auth()->id());
            }

            $firstEvent = $eventQuery->first();

            if (!$firstEvent) {
                return redirect()->route('events.index')->with('error', 'Create an event first to send communications.');
            }

            $event = $firstEvent;
        }

        $guests = Guest::where('event_id', $event->id)->get();
        $vendors = Vendor::all();

        // also provide the user's events so the UI can allow choosing a different event
        $events = Event::orderBy('event_date');
        if (auth()->user()?->role !== 'admin') {
            $events->where('user_id', auth()->id());
        }
        $events = $events->get();

        return view('communications.create', compact('event', 'guests', 'vendors', 'events'));
    }

    public function store(Request $request, Event $event = null)
    {
        // Only event owner can send communications
        // Resolve event: prefer route-bound $event, otherwise accept `event_id` from form, or fallback to first event
        if (!$event || !$event->getKey()) {
            $eventId = $request->input('event_id');
            if ($eventId) {
                $event = Event::find($eventId);
            }
            if ((!$event || !$event->getKey())) {
                $eventQuery = Event::orderBy('event_date');
                if ($request->user()?->role !== 'admin') {
                    $eventQuery->where('user_id', $request->user()->id);
                }
                $event = $eventQuery->first();
            }
        }

        if (!$event) {
            abort(404, 'Event not found');
        }

        if (Auth::id() !== $event->user_id) {
            abort(403);
        }

        $request->validate([
            'recipient_type' => 'required|in:guest,vendor,user',
            'recipient_id' => 'required|integer',
            'subject' => 'required|string',
            'message' => 'required|string',
        ]);

        // mark sender as current user (owner) when sending from UI
        $senderType = 'user';
        $senderId = auth()->id();

        $comm = Communication::create([
            'event_id' => $event->id,
            'recipient_type' => $request->recipient_type,
            'recipient_id' => $request->recipient_id,
            'subject' => $request->subject,
            'message' => $request->message,
            'sender_type' => $senderType,
            'sender_id' => $senderId,
        ]);

        // handle attachments (optional)
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                if (!$file->isValid()) continue;
                $path = $file->store('communications', 'public');
                $comm->attachments()->create([
                    'path' => $path,
                    'original_name' => $file->getClientOriginalName(),
                    'mime' => $file->getClientMimeType(),
                    'size' => $file->getSize(),
                ]);
            }
        }

        // Send mail to recipient if email exists
        $recipient = null;
        if ($request->recipient_type === 'guest') {
            $recipient = Guest::find($request->recipient_id);
        } else {
            $recipient = Vendor::find($request->recipient_id);
        }

        if ($recipient && !empty($recipient->email)) {
            Mail::to($recipient->email)->send(new EventNotificationMail($request->subject, $request->message));
        }

        // Return JSON when requested (AJAX inline reply) to support dynamic UI
        if ($request->wantsJson() || $request->ajax() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
            return response()->json(['communication' => $comm], 201);
        }

        return redirect()->back()->with('success', 'Message sent successfully.');
    }

    /**
     * Accept inbound communications from vendors (simulated endpoint).
     * Stores the message as coming from the vendor (sender_type=vendor) and
     * addressed to the event owner (recipient_type=user).
     */
    public function inbound(Request $request, Event $event)
    {
        // Basic validation - in production this should be secured (signed URL or vendor token)
        $request->validate([
            'sender_id' => 'required|integer',
            'vendor_secret' => 'required|string',
            'subject' => 'required|string',
            'message' => 'required|string',
        ]);

        $vendor = Vendor::find($request->sender_id);
        if (!$vendor) {
            abort(404);
        }

        // validate provided secret matches vendor's current secret OR a previous secret that hasn't expired
        $provided = $request->vendor_secret;
        $matchesCurrent = !empty($vendor->vendor_secret) && hash_equals($vendor->vendor_secret, $provided);
        $matchesPrevious = false;
        if (!empty($vendor->previous_vendor_secret) && $vendor->previous_vendor_secret_expires_at) {
            $expiresAt = $vendor->previous_vendor_secret_expires_at;
            // verify not expired and matches
            if ($expiresAt->isFuture() && hash_equals($vendor->previous_vendor_secret, $provided)) {
                $matchesPrevious = true;
            }
        }

        if (!($matchesCurrent || $matchesPrevious)) {
            abort(403, 'Invalid vendor secret.');
        }

        $authUsed = $matchesCurrent ? 'current' : ($matchesPrevious ? 'previous' : null);

        $comm = Communication::create([
            'event_id' => $event->id,
            'recipient_type' => 'user',
            'recipient_id' => $event->user_id,
            'subject' => $request->subject,
            'message' => $request->message,
            'sender_type' => 'vendor',
            'sender_id' => $vendor->id,
            'auth_used' => $authUsed,
        ]);

        // handle optional attachments in inbound (vendors may include files)
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                if (!$file->isValid()) continue;
                // store with public disk
                $path = $file->store('communications', 'public');
                $comm->attachments()->create([
                    'path' => $path,
                    'original_name' => $file->getClientOriginalName(),
                    'mime' => $file->getClientMimeType(),
                    'size' => $file->getSize(),
                ]);
            }
        }

        // notify event owner if email present
        $owner = $event->user;
        if ($owner && !empty($owner->email)) {
            Mail::to($owner->email)->send(new EventNotificationMail($request->subject, $request->message));
        }

        return response()->json(['communication' => $comm], 201);
    }

}


