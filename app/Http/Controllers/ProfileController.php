<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use App\Models\Payment;
use App\Models\User;
use App\Models\Profile;
use App\Models\Subscription;

class ProfileController extends Controller
{
    /**
     * Show the user's profile.
     */
    public function show(): View
    {
        $profile = auth()->user();
        return view('profile.show', compact('profile'));
    }

    /**
     * Display the user's profile edit form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $user->fill($request->validated());

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    /**
     * Display the client's profile settings page.
     */
    public function profileSettings(): View
    {
        $user = auth()->user();

        $payments = Payment::where('client_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('client.profile_settings', compact('user', 'payments'));
    }

    /**
     * Update the client's profile via AJAX.
     */
    public function profileUpdateAjax(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|unique:users,email,'.$user->id,
            'phone'         => 'nullable|string|max:20',
            'address'       => 'required|string|max:500',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'password'      => 'nullable|confirmed|min:6',
        ]);

        $user->name    = $request->name;
        $user->email   = $request->email;
        $user->phone   = $request->phone;
        $user->address = $request->address;

        // Handle profile photo upload
        if ($request->hasFile('profile_photo')) {
            if ($user->profile_photo) {
                Storage::disk('public')->delete($user->profile_photo);
            }
            $path = $request->file('profile_photo')->store('profile_photos', 'public');
            $user->profile_photo = $path;
        }

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        Profile::updateOrCreate(
            ['user_id' => $user->id],
            [
                'phone'          => $request->phone,
                'address'        => $request->address,
                'profile_photo'  => $user->profile_photo ?? null,
            ]
        );

        return response()->json([
            'message'       => 'Profile updated successfully!',
            'profile_photo' => $user->profile_photo ? asset('storage/'.$user->profile_photo) : null,
        ]);
    }

    /**
     * Upgrade client's subscription plan via AJAX.
     */
    public function upgradeSubscription(Request $request)
    {
        $request->validate([
            'plan'           => 'required|string|in:basic,pro,enterprise',
            'payment_method' => 'required|string|in:card,paypal',
        ]);

        $user = auth()->user();

        $plans = [
            'basic'      => 10,
            'pro'        => 25,
            'enterprise' => 50,
        ];
        $amount = $plans[$request->plan];

        $subscription = Subscription::updateOrCreate(
            ['user_id' => $user->id],
            [
                'client_id'  => $user->id,
                'plan'       => $request->plan,
                'price'      => $amount,
                'start_date' => now(),
                'end_date'   => now()->addMonth(),
                'status'     => 'active',
            ]
        );

        Payment::create([
            'client_id'      => $user->id,
            'plan'           => $request->plan,
            'payment_method' => $request->payment_method,
            'amount'         => $amount,
            'transaction_id' => 'TXN' . strtoupper(uniqid()),
            'status'         => 'success',
            'paid_at'        => now(),
        ]);

        Profile::updateOrCreate(
            ['user_id' => $user->id],
            [
                'subscription_plan' => $request->plan,
                'next_billing_date' => now()->addMonth(),
            ]
        );

        return response()->json([
            'message'  => 'Subscription upgraded successfully',
            'new_plan' => ucfirst($request->plan),
        ]);
    }

    /**
     * Client profile edit view.
     */
    public function clientEdit()
    {
        return view('client.profile');
    }

    /**
     * Client profile update (with Profile table support).
     */
    public function clientUpdate(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|unique:users,email,' . $user->id,
            'phone'         => 'nullable|string|max:20',
            'address'       => 'nullable|string|max:255',
            'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'password'      => 'nullable|confirmed|min:6',
        ]);

        $user->update([
            'name'  => $request->name,
            'email' => $request->email,
        ]);

        if ($request->filled('password')) {
            $user->update(['password' => Hash::make($request->password)]);
        }

        if ($request->hasFile('profile_photo')) {
            $path = $request->file('profile_photo')->store('profiles', 'public');
            $user->profile_photo = $path;
            $user->save();
        }

        Profile::updateOrCreate(
            ['user_id' => $user->id],
            [
                'phone'          => $request->phone,
                'address'        => $request->address,
                'profile_photo'  => $user->profile_photo ?? null,
            ]
        );

        return response()->json([
            'message'       => 'Profile updated successfully',
            'profile_photo' => $user->profile_photo ? asset('storage/'.$user->profile_photo) : null,
        ]);
    }
}
