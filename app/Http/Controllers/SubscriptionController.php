<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subscription;
use App\Models\Activity;
use App\Events\ActivityCreated;

class SubscriptionController extends Controller
{
    /**
     * Handle new subscription
     */
    public function subscribe(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:subscriptions,email',
        ]);

        $subscription = Subscription::create([
            'email' => $request->email,
        ]);

        // Broadcast activity
        $activity = Activity::create([
            'message' => 'New subscription added: ' . $request->email,
            'icon' => 'fas fa-envelope',
        ]);

        broadcast(new ActivityCreated($activity))->toOthers();

        return redirect()->back()->with('success', 'Thank you for subscribing!');
    }
}
