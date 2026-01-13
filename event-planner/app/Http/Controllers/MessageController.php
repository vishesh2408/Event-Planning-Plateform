<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use App\Models\Guest;
use App\Models\Vendor;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $messages = Message::orderBy('created_at', 'desc')->paginate(20);

        return view('messages.index', compact('messages'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::orderBy('name')->get();
        $guests = Guest::orderBy('name')->get();
        $vendors = Vendor::orderBy('name')->get();
        return view('messages.create', compact('users', 'guests', 'vendors'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'recipient_type' => 'required|in:user,guest,vendor',
            'recipient_id' => 'required|integer',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        // verify the recipient exists
        $exists = false;
        switch ($data['recipient_type']) {
            case 'user':
                $exists = User::where('id', $data['recipient_id'])->exists();
                break;
            case 'guest':
                $exists = Guest::where('id', $data['recipient_id'])->exists();
                break;
            case 'vendor':
                $exists = Vendor::where('id', $data['recipient_id'])->exists();
                break;
        }

        if (! $exists) {
            return back()->withErrors(['recipient_id' => 'Selected recipient not found.'])->withInput();
        }

        $message = Message::create([
            'recipient_type' => $data['recipient_type'],
            'recipient_id' => $data['recipient_id'],
            'subject' => $data['subject'] ?? null,
            'message' => $data['message'],
            'sender_type' => 'user',
            'sender_id' => auth()->id(),
        ]);

        return redirect()->route('messages.index')->with('success', 'Message sent.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Message $message)
    {
        return view('messages.show', compact('message'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Message $message)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Message $message)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Message $message)
    {
        //
    }
}
