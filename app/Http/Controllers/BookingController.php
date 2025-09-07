<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Booking;
use App\Models\User;
use App\Models\Activity;
use App\Models\Notification;
use App\Models\Device;
use App\Models\Subscription;
use App\Models\Service;
use App\Events\ActivityCreated;

class BookingController extends Controller
{
    /**
     * Show booking form (public/web)
     */
    public function create()
    {
        return view('web.bookings');
    }

    /**
     * Store booking (public/web)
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

        $validated['phone'] = $validated['country_code'] . $validated['phone'];
        $validated['consent'] = 1;

        $booking = Booking::create($validated);

        Activity::create([
            'message' => 'New booking created by: ' . $booking->full_name,
            'icon'    => 'fas fa-calendar-check',
        ]);

        broadcast(new ActivityCreated($booking))->toOthers();

        return redirect()->back()->with('success', 'Your booking has been received. We will contact you soon.');
    }

    /**
     * Supervisor: list all bookings
     */
    public function supervisorBookings()
    {
        $bookings = Booking::with(['client', 'employee'])
            ->orderBy('preferred_date', 'desc')
            ->get();

        $employees = User::whereIn('role', ['employee', 'technician', 'mechanician'])->get();

        return view('supervisor.bookings', compact('bookings', 'employees'));
    }

    /**
     * Supervisor: update booking status or assigned employee
     */
    public function updateStatus(Request $request, Booking $booking)
    {
        $booking->status = $request->input('status', $booking->status);
        $booking->employee_id = $request->input('employee_id', $booking->employee_id);
        $booking->save();

        Activity::create([
            'message' => 'Booking ID ' . $booking->id . ' updated by supervisor.',
            'icon'    => 'fas fa-edit',
        ]);

        return redirect()->back()->with('success', 'Booking updated successfully.');
    }

    /**
     * Supervisor: delete booking
     */
    public function destroy(Booking $booking)
    {
        $booking->delete();

        Activity::create([
            'message' => 'Booking ID ' . $booking->id . ' deleted by supervisor.',
            'icon'    => 'fas fa-trash',
        ]);

        return redirect()->back()->with('success', 'Booking deleted successfully.');
    }

    /**
     * Client: view dashboard with bookings, devices, notifications, subscriptions
     */
    public function clientBookings(Request $request)
    {
        $clientId = Auth::id();
        $client = Auth::user();

        // Bookings query with optional filters
        $query = Booking::with(['client', 'employee'])
            ->where('client_id', $clientId);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }
        if ($request->filled('start_date')) {
            $query->whereDate('preferred_date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('preferred_date', '<=', $request->end_date);
        }

        $bookings = $query->orderBy('preferred_date', 'desc')->get();

        // Employees for optional assignment
        $employees = User::whereIn('role', ['employee', 'technician', 'mechanician'])->get();

        // Devices owned by client
        $devices = Device::where('client_id', $clientId)->orderBy('brand')->get();

        // Latest 20 notifications
        $notifications = Notification::where('client_id', $clientId)
            ->orderBy('created_at', 'desc')
            ->take(20)
            ->get();

        // Subscriptions of the client
        $subscriptions = Subscription::where('client_id', $clientId)
            ->orderBy('created_at', 'desc') // changed from start_date to created_at
            ->get();

        // Services list for booking form
        $services = Service::all();

        return view('client.bookings', compact(
            'client',
            'bookings',
            'employees',
            'devices',
            'notifications',
            'subscriptions',
            'services'
        ));
    }

    /**
     * Client: update booking
     */
    public function updateBooking(Request $request, $id)
    {
        $booking = Booking::where('client_id', Auth::id())->findOrFail($id);

        $booking->status = $request->status ?? $booking->status;
        $booking->employee_id = $request->employee_id ?? $booking->employee_id;
        $booking->save();

        return redirect()->route('client.bookings')->with('success', 'Booking updated successfully.');
    }

    /**
     * Client: delete booking
     */
    public function deleteBooking($id)
    {
        $booking = Booking::where('client_id', Auth::id())->findOrFail($id);
        $booking->delete();

        return redirect()->route('client.bookings')->with('success', 'Booking deleted successfully.');
    }

    /**
     * Client: Book a service (new)
     */
    public function index()
    {
        $services = Service::all();
        $bookings = auth()->user()->bookings()->with('service')->get();
        return view('client.bookings', compact('services', 'bookings'));
    }

    /**
     * Client: Store service booking
     */
    public function storeServiceBooking(Request $request)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'scheduled_time' => 'required|date|after:now',
        ]);

        Booking::create([
            'client_id' => auth()->id(),
            'service_id' => $request->service_id,
            'scheduled_time' => $request->scheduled_time,
            'status' => 'Pending',
        ]);

        return redirect()->route('bookings.index')->with('success', 'Booking confirmed!');
    }

        public function adminBookings(){
              $bookings = Booking::with('service', 'client')->get();
              $services = Service::all();
              return view('admin.bookings', compact('bookings', 'services'));
        }
}
