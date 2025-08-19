<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Activity;
use App\Events\ActivityCreated;

class NotificationController extends Controller
{
    /**
     * Show the SMS notifications page
     */
    public function notificationsSms()
    {
        // Example notifications, replace with DB query if needed
        $notifications = [
            ['id' => 1, 'recipient' => '+250788123456', 'message' => 'Your order has been shipped.', 'sent_at' => '2025-08-12 10:45:00'],
            ['id' => 2, 'recipient' => '+250788654321', 'message' => 'Payment received successfully.', 'sent_at' => '2025-08-12 11:20:00'],
        ];

        // Broadcast activity example
        $activity = Activity::create([
            'message' => 'SMS notifications page viewed.',
            'icon' => 'fas fa-sms',
        ]);
        broadcast(new ActivityCreated($activity))->toOthers();

        return view('admin.notifications_sms', compact('notifications'));
    }

    /**
     * Show main notifications page
     */
    public function index()
    {
        // Broadcast activity example
        $activity = Activity::create([
            'message' => 'Notifications page viewed.',
            'icon' => 'fas fa-bell',
        ]);
        broadcast(new ActivityCreated($activity))->toOthers();

        // Fetch or process notifications data here if needed
        return view('admin.notifications');
    }
}
