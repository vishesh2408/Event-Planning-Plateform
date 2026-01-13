<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use App\Models\Event;
use App\Mail\GuestInviteMail;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;

class GuestImportController extends Controller
{
    public function show(Event $event)
    {
        return view('guests.import', compact('event'));
    }

    public function import(Request $request, Event $event)
    {
        $request->validate([
            'csv' => 'required|file|mimes:csv,txt',
        ]);

        $path = $request->file('csv')->getRealPath();
        $rows = array_map('str_getcsv', file($path));

        // Expect header row: name,email
        $header = array_map('trim', array_shift($rows));

        foreach ($rows as $row) {
            $data = array_combine($header, $row);
            $name = $data['name'] ?? trim($row[0] ?? '');
            $email = $data['email'] ?? trim($row[1] ?? null);

            // Deduplicate by email when available, otherwise by name+event
            if (!empty($email)) {
                $guest = Guest::updateOrCreate(
                    ['event_id' => $event->id, 'email' => $email],
                    ['name' => $name, 'token' => Str::random(40)]
                );
            } else {
                // fallback: try match by name for same event
                $guest = Guest::firstOrCreate(
                    ['event_id' => $event->id, 'name' => $name],
                    ['email' => null, 'token' => Str::random(40)]
                );
            }

            // queue invite (non-blocking). If queue is not configured this will fall back to sync.
            try {
                Mail::to($guest->email)->queue(new GuestInviteMail($guest, $event));
            } catch (\Throwable $e) {
                // swallow mail errors in import; log if needed
            }
        }

        return redirect()->route('events.show', $event->id)->with('success', 'Guests imported.');
    }
}
