<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactMessageController extends Controller
{
    public function index()
    {
        return ContactMessage::with('user')->latest()->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:191'],
            'email' => ['required', 'email', 'max:191'],
            'subject' => ['required', 'string', 'max:191'],
            'message' => ['required', 'string'],
        ]);

        $message = ContactMessage::create([
            ...$validated,
            'user_id' => auth()->id(),
            'status' => 'new',
        ]);

        return response()->json([
            'message' => 'Contact message sent successfully',
            'data' => $message,
        ], 201);
    }

    public function show(ContactMessage $contactMessage)
    {
        return $contactMessage->load('user');
    }

    public function update(Request $request, ContactMessage $contactMessage)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:new,read,answered'],
        ]);

        $contactMessage->update($validated);

        return response()->json($contactMessage);
    }

    public function destroy(ContactMessage $contactMessage)
    {
        $contactMessage->delete();

        return response()->json([
            'message' => 'Contact message deleted successfully',
        ]);
    }
}