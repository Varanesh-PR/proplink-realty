<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ContactMessageController extends Controller
{
    public function store(Request $request, Property $property)
    {
        if ((int) $property->user_id === (int) Auth::id()) {
            return back()->with('error', 'You cannot contact yourself.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:30',
            'message' => 'required|string|max:2000',
        ]);

        ContactMessage::create([
            'property_id' => $property->id,
            'sender_id' => Auth::id(),
            'seller_id' => $property->user_id,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'message' => $validated['message'],
        ]);

        return back()->with('success', 'Your message has been sent to the seller!');
    }
}
