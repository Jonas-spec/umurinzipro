<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;

class ClientController extends Controller
{
    // Show client registration form (optional, if you want a separate page)
    public function index()
    {
        return view('client.index'); // Create this view if needed, or remove this method if unused
    }

        public function dashboard()
    {
        $client = auth()->user(); // get logged-in client

        // Optional: fetch client-related data if needed
        $transactions = $client->transactions()->orderBy('created_at', 'desc')->get();

        return view('client.index', compact('client', 'transactions'));
    }



    // Handle form submission and save client data, then redirect to step 2
    public function store(Request $request)
    {
        // Validate incoming request
        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'phone'         => 'required|string|max:25',
            'email'         => 'nullable|email|max:255',
            'address'       => 'nullable|string|max:255',
            'city'          => 'nullable|string|max:100',
            'country'       => 'nullable|string|max:100',
            'national_id'   => 'nullable|string|max:100',
            'gender'        => 'nullable|in:Male,Female,Other',
            'date_of_birth' => 'nullable|date',
            'notes'         => 'nullable|string|max:500',
        ]);

        // Create client record in database
        $client = Client::create($validated);

        // Save client ID in session for use in next step (device registration)
        session(['client_id' => $client->id]);

        // Redirect to step 2 with success message
        return redirect()->route('register.step', ['step' => 2])
                         ->with('success', 'Client saved successfully! Now register Device.');
    }
}
