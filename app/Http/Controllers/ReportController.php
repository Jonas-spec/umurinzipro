<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Device;
use App\Models\User;
use App\Models\Inventory;
use App\Models\Subscription;
use DB;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function index()
    {
        $totalRevenue = Subscription::where('status', 'active')->sum('price');
        $totalOrders = DB::table('orders')->count();
        $tasksCompleted = DB::table('tasks')->where('status', 'completed')->count();
        $activeSubscriptions = Subscription::where('status', 'active')->count();

        
        $totalSales = DB::table('sales')->sum('quantity');

        $devices = Device::with(['client', 'technician'])->latest()->take(10)->get();
        $employees = User::all();
        $inventory = Inventory::all();
        $subscriptions = Subscription::with('user')->get();

        return view('admin.reports', compact(
            'totalRevenue',
            'totalOrders',
            'tasksCompleted',
            'activeSubscriptions',
           
            'totalSales',
            'devices',
            'employees',
            'inventory',
            'subscriptions'
        ));
    }

public function exportPdf(Request $request)
{
    $data = [
        'totalRevenue' => $request->input('totalRevenue'),
        'totalOrders' => $request->input('totalOrders'),
        'tasksCompleted' => $request->input('tasksCompleted'),
        'activeSubscriptions' => $request->input('activeSubscriptions'),
        'totalProfits' => $request->input('totalProfits'),
        'totalLosses' => $request->input('totalLosses'),
        'devices' => $request->input('devices', []),
        'employees' => $request->input('employees', []),
        'inventory' => $request->input('inventory', []),
        'subscriptions' => $request->input('subscriptions', []),
        'chartImage' => $request->input('chartImage'),
    ];

    $pdf = Pdf::loadView('admin.pdf_report', $data);
    return $pdf->download('dashboard_full_report.pdf');
}


}
