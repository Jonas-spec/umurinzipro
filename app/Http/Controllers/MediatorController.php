<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Client;
use App\Models\Feedback;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class MediatorController extends Controller
{
    public function mediatorDashboard()
    {
        $mediator_id = Auth::id(); // Logged-in mediator ID

        // Stats
        $scheduledMeetings = Booking::where('assigned_id', $mediator_id)
                                    ->where('status', 'Confirmed')
                                    ->count();

        $newClients = Client::where('mediator_id', $mediator_id)
                            ->whereDate('created_at', '>=', Carbon::now()->subMonth())
                            ->count();

        $unreadFeedback = Feedback::where('user_type', 'mediator')
                                  ->where('created_at', '>=', Carbon::now()->subMonth())
                                  ->count();

        // Recent bookings
        $recentBookings = Booking::with('client')
                                 ->where('assigned_id', $mediator_id)
                                 ->orderBy('preferred_date', 'desc')
                                 ->limit(5)
                                 ->get();

        // Bookings overview (monthly)
        $bookingsByMonth = Booking::selectRaw("strftime('%m', preferred_date) as month, COUNT(*) as count")
                                  ->where('assigned_id', $mediator_id)
                                  ->groupBy('month')
                                  ->pluck('count', 'month')
                                  ->toArray();

        $months = range(1, 7); // Jan-Jul
        $bookingsData = [];
        foreach ($months as $m) {
            $monthKey = str_pad($m, 2, '0', STR_PAD_LEFT); // Convert 1 to "01", 2 to "02", etc.
            $bookingsData[] = $bookingsByMonth[$monthKey] ?? 0;
        }

        // Notification reach chart
        $notificationData = Notification::where('user_id', $mediator_id)
                                        ->selectRaw("SUM(CASE WHEN type='Email' THEN 1 ELSE 0 END) as email_count,
                                                    SUM(CASE WHEN type='SMS' THEN 1 ELSE 0 END) as sms_count,
                                                    SUM(CASE WHEN type='App' THEN 1 ELSE 0 END) as app_count")
                                        ->first();

        return view('mediator.index', compact(
            'scheduledMeetings',
            'newClients',
            'unreadFeedback',
            'recentBookings',
            'bookingsData',
            'notificationData'
        ));
    }
}
