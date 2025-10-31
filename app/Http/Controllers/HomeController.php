<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Device;
use App\Models\Technician;
use App\Models\RegisterRepair;
use App\Models\Order;
use App\Models\User;
use App\Models\Update; // 👈 For updates section

class HomeController extends Controller
{
    /**
     * Dashboard (Manager Home)
     */
    public function index()
    {
        // === Dashboard Stats ===
        $earnings = Order::where('status', 'completed')->sum('total_amount');
        $balance  = $earnings - Order::where('status', 'paid')->sum('total_amount'); 
        $sales    = Order::count();
        $totalUsers = User::count();
        $repairsCount = RegisterRepair::count();

        // Recent updates (if you want dynamic updates with images)
        $updates = Update::whereNotNull('image')
                        ->orderBy('date', 'desc')
                        ->take(4)
                        ->get();

        $stats = [
            'earnings' => $earnings,
            'balance'  => $balance,
            'sales'    => $sales,
            'users'    => $totalUsers,
            'repairs'  => $repairsCount,
        ];

        return view('manager.index', compact('stats', 'updates'));
    }

    /**
     * Show Register Repair form
     */
    public function registerRepair()
    {
        $devices = Device::all();
        $technicians = Technician::all();

        return view('manager.register_repair', compact('devices', 'technicians'));
    }

    /**
     * View all registered repairs with relations
     */
    public function registerViewData()
    {
        $repairs = RegisterRepair::with(['client', 'device', 'technician'])->get();

        return view('manager.view_data', compact('repairs'));
    }

    /**
     * Show all devices
     */
    public function device()
    {
        $devices = Device::all();
        return view('manager.device', compact('devices'));
    }

    /**
     * Show all technicians
     */
    public function technicians()
    {
        $technicians = Technician::all();
        return view('manager.technicians', compact('technicians'));
    }
}
