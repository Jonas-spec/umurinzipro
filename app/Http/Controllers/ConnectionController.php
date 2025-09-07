<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mediator;
use App\Models\Transaction;
use App\Models\Activity;
use App\Events\ActivityCreated;
use Illuminate\Support\Facades\Auth;
use App\Models\Connection;

class ConnectionController extends Controller
{
    /**
     * Show mediator selection page.
     */
    public function showMediatorSelection()
    {
        return view('mediator.select'); 
    }

    /**
     * Handle mediator selection and redirect to dashboard.
     */
    public function goToMediatorDashboard(Request $request)
    {
        $user = Auth::user();

        if (!$user->mediator) {
            $user->mediator()->create([]);
        }

        return redirect()->route('mediator.index');
    }

    /**
     * Mediator dashboard.
     */
    public function mediatorDashboard()
    {
        $mediator = Auth::user()->mediator;

        if (!$mediator) {
            return redirect()->back()->with('error', 'No mediator profile found.');
        }

        $totalClients = $mediator->total_clients ?? Transaction::where('mediator_id', $mediator->id)
            ->distinct('client_id')->count('client_id');

        $totalTransactions = $mediator->total_transactions ?? Transaction::where('mediator_id', $mediator->id)
            ->count();

        $level = ucfirst($mediator->level ?? 'junior');

        return view('mediator.index', compact('mediator', 'totalClients', 'totalTransactions', 'level'));
    }

    /**
     * Mediator's own transactions.
     */
    public function myTransactions()
    {
        $mediator = Auth::user()->mediator;

        if (!$mediator) {
            return redirect()->back()->with('error', 'No mediator profile found.');
        }

        $transactions = Transaction::where('mediator_id', $mediator->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('mediator.transactions', compact('transactions'));
    }

    /**
     * Admin: list all mediators and transactions.
     */
    public function mediators()
    {
        $mediators = Mediator::with('user')->get();
        $transactions = Transaction::with(['mediator','client'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.mediators', compact('mediators', 'transactions'));
    }

    /**
     * Admin approves mediator.
     */
    public function approveMediator($id)
    {
        $mediator = Mediator::findOrFail($id);
        $mediator->status = 'active';
        $mediator->save();

        $activity = Activity::create([
            'message' => 'Mediator approved: ' . $mediator->user->name,
            'icon'    => 'fas fa-user-check',
        ]);
        broadcast(new ActivityCreated($activity))->toOthers();

        return redirect()->back()->with('success','Mediator activated successfully.');
    }

    /**
     * Admin approves transaction and updates mediator stats.
     */
    public function approveTransaction($id)
    {
        $transaction = Transaction::findOrFail($id);
        $transaction->approved_by_admin = 1;
        $transaction->save();

        $mediator = $transaction->mediator;
        $mediator->total_transactions = Transaction::where('mediator_id', $mediator->id)->count();
        $mediator->total_clients = Transaction::where('mediator_id', $mediator->id)
            ->distinct('client_id')
            ->count('client_id');

        if ($mediator->total_transactions < 100) $mediator->level = 'junior';
        elseif ($mediator->total_transactions < 500) $mediator->level = 'mid';
        elseif ($mediator->total_transactions < 1000) $mediator->level = 'senior';
        else $mediator->level = 'super';

        $mediator->save();

        $activity = Activity::create([
            'message' => 'Transaction approved (ID: ' . $transaction->id . ') by admin',
            'icon'    => 'fas fa-check-circle',
        ]);
        broadcast(new ActivityCreated($activity))->toOthers();

        return redirect()->back()->with('success','Transaction approved successfully.');
    }

    /**
     * Update commission for transaction.
     */
    public function updateCommission(Request $request, $id)
    {
        $request->validate([
            'commission_percentage' => 'required|numeric|min:0|max:100',
        ]);

        $transaction = Transaction::findOrFail($id);
        $transaction->commission_percentage = $request->commission_percentage;
        $transaction->commission_amount = ($transaction->amount * $transaction->commission_percentage) / 100;
        $transaction->save();

        $activity = Activity::create([
            'message' => 'Commission updated for transaction ID: ' . $transaction->id,
            'icon'    => 'fas fa-percentage',
        ]);
        broadcast(new ActivityCreated($activity))->toOthers();

        return response()->json([
            'success' => true,
            'message' => 'Commission updated successfully'
        ]);
    }

    /**
     * Mark transaction as paid.
     */
    public function markPaid($id)
    {
        $transaction = Transaction::findOrFail($id);
        $transaction->status = 'paid';
        $transaction->paid_at = now();
        $transaction->save();

        $activity = Activity::create([
            'message' => 'Transaction marked as paid (ID: ' . $transaction->id . ')',
            'icon'    => 'fas fa-money-bill-wave',
        ]);
        broadcast(new ActivityCreated($activity))->toOthers();

        return response()->json([
            'success' => true,
            'message' => 'Transaction marked as paid'
        ]);
    }

    /**
     * Handle generic business type selection for user.
     */
    public function selectBusiness(Request $request)
    {
        $user = Auth::user();
        $type = $request->input('business_type');

        switch ($type) {
            case 'Mediator':
                if (!$user->mediator) $user->mediator()->create([]);
                return redirect()->route('mediator.index');

            case 'Tailor':
                if (!$user->tailor) $user->tailor()->create([]);
                return redirect()->route('tailor.dashboard');

            case 'Technician':
                if (!$user->technician) $user->technician()->create([]);
                return redirect()->route('technician.dashboard');

            case 'BusinessPerson':
                return redirect()->route('businessperson.dashboard');

            case 'Client':
                return redirect()->route('client.dashboard');
        }

        return redirect()->back()->with('error', 'Invalid selection');
    }

    /**
     * Admin: view all connections with pagination.
     */
    public function adminConnections(Request $request)
    {
        $perPage = $request->input('per_page', 15);

        $connections = Connection::with(['mediator','client'])
            ->latest()
            ->paginate($perPage);

        return view('admin.connections', compact('connections'));
    }

    /**
     * Admin: View all mediator activities.
     */
    public function adminMediatorActivities()
    {
        $activities = Activity::with(['mediator','client'])
                      ->orderBy('created_at','desc')
                      ->paginate(20);
        return view('admin.mediator_activities', compact('activities'));
    }

    /**
     * Mediator: View own activities.
     */
    public function mediatorActivities()
    {
        $mediatorId = auth()->id();
        $activities = Activity::with('client')
                      ->where('mediator_id', $mediatorId)
                      ->orderBy('created_at','desc')
                      ->paginate(20);
        return view('mediator.activities', compact('activities'));
    }
    
    /**
     * Manager: View connections.
     */
    public function managerConnections(Request $request)
    {
        $perPage = $request->input('per_page', 15);

        $connections = Connection::with(['mediator','client'])
            ->latest()
            ->paginate($perPage);

        return view('manager.connections', compact('connections'));
    }
}
