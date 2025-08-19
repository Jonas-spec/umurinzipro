<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mediator;
use App\Models\Transaction;
use App\Models\Activity;
use App\Events\ActivityCreated;
use Illuminate\Support\Facades\Auth;

class ConnectionController extends Controller
{
    /**
     * Redirect dashboard route to mediatorDashboard.
     */
    public function index()
    {
        $user = auth()->user();

        // Get mediator profile
        $mediator = Mediator::where('user_id', $user->id)->first();

        // Optional fallback
        if (!$mediator) {
            $mediator = (object) [
                'level' => 'N/A',
                'total_transactions' => 0,
                'commission_percentage' => 0,
                'status' => 'inactive',
            ];
        }

        // Get mediator's transactions
        $transactions = Transaction::where('mediator_id', $mediator->id ?? 0)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('mediator.connections', compact('mediator', 'transactions'));
    }

    public function dashboard()
    {
        return $this->mediatorDashboard();
    }

    public function adminConnections()
    {
        $transactions = Transaction::with('mediator.user', 'client')->get();
        $totalTransactions = $transactions->count();
        $totalMediators = Mediator::count();
        $totalClients = \App\Models\Client::count();
        $mediators = Mediator::with('user')->get();

        return view('admin.connections', compact(
            'transactions',
            'totalTransactions',
            'totalMediators',
            'totalClients',
            'mediators'
        ));
    }

    public function mediatorDashboard()
    {
        $mediator = Auth::user()->mediator; // One-to-one relation

        if (!$mediator) {
            return redirect()->back()->with('error', 'No mediator profile found.');
        }

        $totalClients = $mediator->total_clients ?? Transaction::where('mediator_id', $mediator->id)
            ->distinct('client_id')
            ->count('client_id');

        $totalTransactions = $mediator->total_transactions ?? Transaction::where('mediator_id', $mediator->id)
            ->count();

        $level = ucfirst($mediator->level ?? 'junior');

        return view('mediator.dashboard', compact('mediator', 'totalClients', 'totalTransactions', 'level'));
    }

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

    public function connections()
    {
        $mediators = Mediator::with('user')->get();
        $transactions = Transaction::with(['mediator.user', 'client'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.connections', compact('mediators', 'transactions'));
    }

    public function mediators()
    {
        $mediators = Mediator::with('user')->get();
        $transactions = Transaction::with(['mediator','client'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.mediators', compact('mediators', 'transactions'));
    }

    public function approveMediator($id)
    {
        $mediator = Mediator::findOrFail($id);
        $mediator->status = 'active';
        $mediator->save();

        // Log activity
        $activity = Activity::create([
            'message' => 'Mediator approved: ' . $mediator->user->name,
            'icon'    => 'fas fa-user-check',
        ]);
        broadcast(new ActivityCreated($activity))->toOthers();

        return redirect()->back()->with('success','Mediator activated successfully.');
    }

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

        // Log activity
        $activity = Activity::create([
            'message' => 'Transaction approved (ID: ' . $transaction->id . ') by admin',
            'icon'    => 'fas fa-check-circle',
        ]);
        broadcast(new ActivityCreated($activity))->toOthers();

        return redirect()->back()->with('success','Transaction approved successfully.');
    }

    public function updateCommission(Request $request, $id)
    {
        $request->validate([
            'commission_percentage' => 'required|numeric|min:0|max:100',
        ]);

        $transaction = Transaction::findOrFail($id);
        $transaction->commission_percentage = $request->commission_percentage;
        $transaction->commission_amount = ($transaction->amount * $transaction->commission_percentage) / 100;
        $transaction->save();

        // Log activity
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

    public function markPaid($id)
    {
        $transaction = Transaction::findOrFail($id);
        $transaction->status = 'paid';
        $transaction->paid_at = now();
        $transaction->save();

        // Log activity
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
}
