<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Route;

class RegisteredUserController extends Controller
{
    /**
     * Show the registration form
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Handle user registration
     */
    public function register(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:50', 'unique:users,username'],
            'country_code' => ['required', 'string', 'max:10'],
            'phone' => ['required', 'string', 'max:20', 'unique:users,phone'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'country_code' => $request->country_code,
            'phone' => $request->phone,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'client', // default role on registration
        ]);

        event(new Registered($user));

        Auth::login($user);

        // Redirect to the business type selection page
        return redirect()->route('auth.register2')->with('success', 'User registered successfully!');
    }

    /**
     * Show the second registration step (business type selection)
     */
    public function showRegister2()
    {
        return view('auth.register2');
    }

    /**
     * Show the business type selection page if user is client.
     */
    public function selectBusinessType()
    {
        $user = Auth::user();

        // If user already selected a role, go directly to their dashboard
        if ($user->role !== 'client') {
            $role = strtolower($user->role);
            if (Route::has($role . '.dashboard')) {
                return redirect()->route($role . '.dashboard');
            }
            return redirect('/dashboard');
        }

        // Show the select business type page
        return view('auth.select-business-type');
    }

    /**
     * Save selected business type permanently (only first time)
     */
    public function saveBusinessType(Request $request)
    {
        $request->validate([
            'business_type' => 'required|string',
        ]);

        $user = auth()->user();

        // Update only if the user is still client (first time)
        if ($user->role === 'client') {
            $user->role = $request->business_type;
            $user->save();
        }

        // Redirect automatically to their dashboard
        $role = strtolower($user->role);

        if (Route::has($role . '.dashboard')) {
            return redirect()->route($role . '.dashboard');
        }

        // Fallback route
        return redirect('/dashboard');
    }
}
