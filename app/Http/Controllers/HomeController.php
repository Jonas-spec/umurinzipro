<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Device;
use App\Models\Technician;
use App\Models\RegisterRepair;
use App\Models\Order; // For stats
use App\Models\User;  // If you also want to count users later

class ManagerController extends Controller
{
    /**
     * Dashboard (Manager Home)
     */
    public function index()
    {
        // === Dashboard Stats ===
        // Adjust based on your DB schema
        $earnings = Order::where('status', 'completed')->sum('total_amount');
        $balance  = $earnings - Order::where('status', 'paid')->sum('total_amount'); 
        $sales    = Order::count();

        $stats = [
            'earnings' => $earnings,
            'balance'  => $balance,
            'sales'    => $sales,
        ];

        return view('manager.index', compact('stats'));
    }

    /**
     * Show Register Repair form
     */
    public function registerRepair()
    {
        return view('manager.register_repair');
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
