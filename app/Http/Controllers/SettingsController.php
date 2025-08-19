<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Setting;
use App\Models\Activity;
use App\Events\ActivityCreated;

class SettingsController extends Controller
{
    /**
     * Show settings page
     */
    public function index()
    {
        // Load current settings from DB (or defaults)
        $settings = DB::table('settings')->pluck('value', 'key')->toArray();

        // Broadcast activity for page access
        $activity = Activity::create([
            'message' => 'Accessed settings page.',
            'icon' => 'fas fa-cogs',
        ]);
        broadcast(new ActivityCreated($activity))->toOthers();

        return view('admin.settings', compact('settings'));
    }

    /**
     * Update settings (handles AJAX + Form submissions)
     */
    public function update(Request $request)
    {
        // Common validation for language + direction
        $request->validate([
            'language'  => 'nullable|in:en,rw,sw,fr',
            'direction' => 'nullable|in:ltr,rtl',
        ]);

        // Extended validation for other settings
        $validated = $request->validate([
            'name'               => 'nullable|string|max:255',
            'role'               => 'nullable|string|max:255',
            'email'              => 'nullable|email|max:255',
            'phone'              => 'nullable|string|max:20',
            'subscription_type'  => 'nullable|string',
            'payment_status'     => 'nullable|string',
            'business_name'      => 'nullable|string|max:255',
            'team_members'       => 'nullable|integer',
            'track_stolen'       => 'nullable|string',
            'repair_tracking'    => 'nullable|string',
            'notification_type'  => 'nullable|string',
            'mediator_commission'=> 'nullable|numeric',
            'report_frequency'   => 'nullable|string',
            'elearning'          => 'nullable|string',
            'meeting_alert'      => 'nullable|string',
            'stock_alerts'       => 'nullable|string',
            'deactivate_days'    => 'nullable|integer',
            'feedback_enabled'   => 'nullable|string',
        ]);

        // Save into settings table
        foreach ($validated as $key => $value) {
            if (!is_null($value)) {
                Setting::updateOrCreate(
                    ['key' => $key],
                    ['value' => $value]
                );
            }
        }

        // Broadcast activity for settings update
        $activity = Activity::create([
            'message' => 'Settings updated successfully.',
            'icon' => 'fas fa-check-circle',
        ]);
        broadcast(new ActivityCreated($activity))->toOthers();

        // Detect request type: AJAX or normal form
        if ($request->ajax()) {
            return response()->json([
                'status'  => 'success',
                'message' => 'Settings updated successfully!',
            ]);
        }

        return redirect()->back()->with('success', 'Settings saved successfully!');
    }

    /**
     * Edit settings page
     */
    public function edit()
    {
        $settings = DB::table('settings')->pluck('value', 'key')->toArray();
        return view('settings', compact('settings'));
    }
}
