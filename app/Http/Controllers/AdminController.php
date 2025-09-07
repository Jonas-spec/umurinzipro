<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Order;
use App\Models\Repair;
use App\Models\Technician;
use App\Models\Transaction;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Product;
use App\Models\Activity; // Activity model
use App\Models\Message;   // Messaging model
use App\Models\Connection; // Connection model for adminConnections
use Spatie\Permission\Models\Role;
use Carbon\Carbon;

class AdminController extends Controller
{
    // --- Dashboard Method ---
    public function dashboard()
    {
        // --- Simple Stats ---
        $stats = [
            'earnings' => 15000,
            'balance'  => 5000,
            'sales'    => 1200
        ];

        // --- Chart Data ---
        $chartData = [
            'months' => ['Jan','Feb','Mar','Apr'],
            'earnings' => [3000,4000,3500,4500],
            'customers' => [
                'labels' => ['New','Returning','VIP'],
                'data'   => [40,35,25]
            ]
        ];

        // --- Products & Activities ---
        $products   = Product::all();
        $activities = Activity::latest()->take(10)->get(); // Last 10 activities

        return view('admin.dashboard', compact('stats','chartData','products','activities'));
    }

    // --- User Management ---
    public function users()
    {
        if (!auth()->user()->hasRole('admin')) {
            abort(403, 'Unauthorized');
        }

        $users = User::with('roles')->get();
        $roles = Role::all();

        return view('admin.users', compact('users', 'roles'));
    }

    // --- Send Message & Notification to a User ---
    public function sendMessage(Request $request)
    {
        $validated = $request->validate([
            'recipient_id' => 'required|exists:users,id',
            'message'      => 'required|string|min:5',
        ]);

        // Create Message
        $message = Message::create([
            'user_id'      => auth()->id(),
            'recipient_id' => $validated['recipient_id'],
            'message'      => $validated['message'],
        ]);

        // Create Notification
        createNotification(
            'message',
            'You have received a new message from ' . auth()->user()->name,
            $validated['recipient_id'],
            $message->id,
            'App\Models\Message'
        );

        // Log Activity
        Activity::create([
            'message' => 'Sent a message to user ID: ' . $validated['recipient_id'],
            'icon'    => 'fas fa-envelope',
        ]);

        return redirect()->back()->with('success', 'Message sent successfully!');
    }

    // --- Approve Order & Send Notification ---
    public function approveOrder($id)
    {
        $order = Order::findOrFail($id);
        $order->status = 'approved';
        $order->save();

        // Send notification to the user
        createNotification(
            'order',
            'Your order #' . $order->id . ' has been ' . $order->status,
            $order->user_id,
            $order->id,
            'App\Models\Order'
        );

        // Log Activity
        Activity::create([
            'message' => 'Order #' . $order->id . ' approved by admin.',
            'icon'    => 'fas fa-check-circle',
        ]);

        return redirect()->back()->with('success', 'Order approved and user notified.');
    }

    // --- Admin Connections Page ---
    public function adminConnections()
    {
        $connections = Connection::with(['mediator','client'])->get();
        return view('admin.connections', compact('connections'));
    }
}
