<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Activity;
use App\Events\ActivityCreated;

class BookingController extends Controller
{
    /**
     * Show the booking form.
     */
    public function create()
    {
        // Make sure this Blade file exists:
        // resources/views/web/bookings.blade.php
        return view('web.bookings');
    }

    /**
     * Store the booking data.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name'       => 'required|string|max:255',
            'id_number'       => 'required|string|max:255',
            'country_code'    => 'required|string|max:5',
            'phone'           => 'required|string|max:20',
            'site'            => 'required|string',
            'preferred_date'  => 'required|date',
            'age'             => 'required|integer|min:2',
            'consent'         => 'accepted',
        ]);

        // Combine country code + phone for saving (optional)
        $validated['phone'] = $validated['country_code'] . $validated['phone'];

        // Convert consent to integer 1 (checkbox is accepted)
        $validated['consent'] = 1;

        // Save booking
        $booking = Booking::create($validated);

        // Log activity
        $activity = Activity::create([
            'message' => 'New booking created by: ' . $booking->full_name,
            'icon'    => 'fas fa-calendar-check',
        ]);

        // Broadcast activity to others
        broadcast(new ActivityCreated($activity))->toOthers();

        return redirect()
            ->back()
            ->with('success', 'Your booking has been received. We will contact you soon.');
    }
}
