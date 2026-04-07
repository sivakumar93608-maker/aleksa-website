<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    public function register(Request $request, Event $event): RedirectResponse
    {
        if (!$event->published) {
            abort(404);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
        ]);

        // Check for duplicate registration
        $existingRegistration = Registration::where('event_id', $event->id)
            ->where('email', $validated['email'])
            ->first();

        if ($existingRegistration) {
            return back()->with('error', 'You have already registered for this event.');
        }

        $validated['event_id'] = $event->id;

        Registration::create($validated);

        return back()->with('registration_success', 'Thank you for registering! You will receive a confirmation email shortly.');
    }
}
