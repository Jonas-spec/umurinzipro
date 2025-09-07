<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Task;
use App\Models\Booking;
use App\Models\Activity;
use App\Models\Device;
use App\Models\Repair;
use App\Models\RegisterRepair;
use App\Models\Service;
use App\Models\Technician;
use App\Models\Feedback;
use App\Models\Transaction;
use App\Models\Sale;

class SupervisorController extends Controller
{
    /**
     * Supervisor dashboard home
     */
    public function index()
    {
        return view('supervisor.index');
    }

    /**
     * Task oversight page (main view)
     */
    public function task_oversight()
    {
        return view('supervisor.task_oversight', [
            'tasks'       => Task::latest()->get(),
            'users'       => User::all(),
            'bookings'    => Booking::latest()->get(),
            'activities'  => Activity::latest()->get(),
            'devices'     => Device::latest()->get(),
            'repairs'     => Repair::latest()->get(),
            'register_repairs' => RegisterRepair::latest()->get(),
            'services'    => Service::where('is_active', 1)->get(),
            'technicians' => Technician::where('status', 'active')->get(),
            'feedbacks'   => Feedback::latest()->get(),
            'transactions'=> Transaction::latest()->get(),
            'sales'       => Sale::latest()->get(),
        ]);
    }

    /**
     * Store a new task
     */
    public function storeTask(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'user_id'     => 'required|exists:users,id',
            'status'      => 'required|in:pending,in_progress,completed',
        ]);

        Task::create([
            'title'       => $request->title,
            'description' => $request->description,
            'assigned_to' => $request->user_id,
            'status'      => $request->status,
            'created_by'  => auth()->id(),
        ]);

        return redirect()->route('supervisor.task_oversight')
                         ->with('success', 'Task created successfully!');
    }

    /**
     * Update an existing task
     */
    public function updateTask(Request $request, $id)
    {
        $task = Task::findOrFail($id);

        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'user_id'     => 'required|exists:users,id',
            'status'      => 'required|in:pending,in_progress,completed',
        ]);

        $task->update([
            'title'       => $request->title,
            'description' => $request->description,
            'assigned_to' => $request->user_id,
            'status'      => $request->status,
        ]);

        return redirect()->route('supervisor.task_oversight')
                         ->with('success', 'Task updated successfully!');
    }

    /**
     * Delete a task
     */
    public function deleteTask($id)
    {
        $task = Task::findOrFail($id);
        $task->delete();

        return redirect()->route('supervisor.task_oversight')
                         ->with('success', 'Task deleted successfully!');
    }
}
