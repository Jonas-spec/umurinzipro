<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Meeting;
use App\Models\Activity;
use App\Events\ActivityCreated;

class MeetingController extends Controller
{
    // ============================
    // Admin: List all meetings
    // ============================
    public function index()
    {
        $meetings = Meeting::orderBy('created_at', 'desc')->get();
        return view('admin.meetings', compact('meetings'));
    }

    // ============================
    // Admin: Store new meeting
    // ============================
    public function store(Request $request)
    {
        $request->validate([
            'time' => 'required',
            'link' => 'required|url',
            'description' => 'nullable|string',
        ]);

        $meeting = Meeting::create($request->all());

        // Broadcast activity
        $activity = Activity::create([
            'message' => 'New meeting scheduled at ' . $meeting->time,
            'icon' => 'fas fa-calendar-plus',
        ]);
        broadcast(new ActivityCreated($activity))->toOthers();

        return redirect()->route('admin.meetings')->with('success', 'Meeting created successfully.');
    }

    // ============================
    // Admin: Edit meeting form
    // ============================
    public function edit(Meeting $meeting)
    {
        return view('admin.meetings-edit', compact('meeting'));
    }

    // ============================
    // Admin: Update meeting
    // ============================
    public function update(Request $request, Meeting $meeting)
    {
        $request->validate([
            'time' => 'required',
            'link' => 'required|url',
            'description' => 'nullable|string',
        ]);

        $meeting->update($request->all());

        // Broadcast activity
        $activity = Activity::create([
            'message' => 'Meeting updated at ' . $meeting->time,
            'icon' => 'fas fa-calendar-edit',
        ]);
        broadcast(new ActivityCreated($activity))->toOthers();

        return redirect()->route('admin.meetings')->with('success', 'Meeting updated successfully.');
    }

    // ============================
    // Admin: Delete meeting
    // ============================
    public function destroy(Meeting $meeting)
    {
        $meetingTime = $meeting->time;
        $meeting->delete();

        // Broadcast activity
        $activity = Activity::create([
            'message' => 'Meeting deleted that was scheduled at ' . $meetingTime,
            'icon' => 'fas fa-calendar-times',
        ]);
        broadcast(new ActivityCreated($activity))->toOthers();

        return redirect()->back()->with('success', 'Meeting deleted successfully.');
    }

    // ============================
    // Admin: Publish meeting
    // ============================
    public function publish(Request $request, $id)
    {
        $request->validate([
            'roles' => 'required|array',
        ]);

        $roles = array_map('trim', $request->roles);

        $meeting = Meeting::findOrFail($id);
        $meeting->update([
            'status' => 'published',
            'roles' => $roles,
        ]);

        // Broadcast activity
        $activity = Activity::create([
            'message' => 'Meeting published for roles: ' . implode(', ', $roles),
            'icon' => 'fas fa-bullhorn',
        ]);
        broadcast(new ActivityCreated($activity))->toOthers();

        return redirect()->back()->with('success', 'Meeting published successfully.');
    }

    // ============================
    // Admin: Unpublish meeting
    // ============================
    public function unpublish($id)
    {
        $meeting = Meeting::findOrFail($id);
        $meeting->update([
            'status' => 'unpublished',
            'roles' => null,
        ]);

        // Broadcast activity
        $activity = Activity::create([
            'message' => 'Meeting unpublished scheduled at ' . $meeting->time,
            'icon' => 'fas fa-bullhorn-slash',
        ]);
        broadcast(new ActivityCreated($activity))->toOthers();

        return redirect()->back()->with('success', 'Meeting unpublished successfully.');
    }

    // ============================
    // Role-based meeting listing
    // ============================
    public function managerMeeting() { return $this->meetingsByRole('Manager', 'manager.meetings'); }
    public function managerMeetingsData()
    {
        $meetings = Meeting::where('status', 'published')
            ->whereJsonContains('roles', 'Manager')
            ->orderBy('created_at', 'desc')
            ->get(['id','time','link','description','created_at']);
        return response()->json($meetings);
    }
    public function supervisorMeeting() { return $this->meetingsByRole('Supervisor', 'supervisor.meetings'); }
    public function mediatorMeeting() { return $this->meetingsByRole('Mediator', 'mediator.meetings'); }
    public function clientMeeting() { return $this->meetingsByRole('Client', 'client.meetings'); }
    public function technicianMeeting() { return $this->meetingsByRole('Technician', 'technician.meetings'); }
    public function mechanicMeeting() { return $this->meetingsByRole('Mechanic', 'mechanic.meetings'); }
    public function tailorMeeting() { return $this->meetingsByRole('Tailor', 'tailor.meetings'); }
    public function businessPersonMeeting() { return $this->meetingsByRole('BusinessPerson', 'business.meetings'); }
    public function craftPersonMeeting() { return $this->meetingsByRole('CraftsPerson', 'craftsperson.meetings'); }

    // ============================
    // Helper: Fetch meetings by role
    // ============================
    private function meetingsByRole(string $role, string $view)
    {
        $meetings = Meeting::where('status', 'published')
            ->whereJsonContains('roles', $role)
            ->orderBy('created_at', 'desc')
            ->get();

        return view($view, compact('meetings'));
    }
}
