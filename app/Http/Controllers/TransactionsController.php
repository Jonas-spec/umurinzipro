<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Activity;
use App\Events\ActivityCreated;

class TransactionsController extends Controller
{
    // Display daily transactions page
    public function index()
    {
        // Example activity broadcast
        $activity = Activity::create([
            'message' => 'Daily transactions page viewed',
            'icon' => 'fas fa-box',
        ]);
        broadcast(new ActivityCreated($activity))->toOthers();

        return view('admin.daily-transactions'); 
    }
}
