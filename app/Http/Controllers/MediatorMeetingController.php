<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class MediatorMeetingController extends Controller
{
    public function index()
    {
        // Fetch all Published meetings (ignore roles)
        $meetings = DB::table('meetings')
            ->where('status', 'Published')
            ->orderBy('time', 'desc')
            ->get();

        return view('mediator.meetings.index', compact('meetings'));
    }
}
