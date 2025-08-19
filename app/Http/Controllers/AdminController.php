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
use App\Models\Activity; // Make sure you have an Activity model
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
}
