<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View|RedirectResponse
    {
        if (auth()->check()) {
            $role = strtolower(auth()->user()->role);

            // If user is client (hasn't selected yet), go to register2
            if ($role === 'client') {
                return redirect()->route('auth.register2');
            }

            return match ($role) {
                'admin' => redirect()->route('admin.dashboard'),
                'manager' => redirect()->route('manager.dashboard'),
                'supervisor' => redirect()->route('supervisor.dashboard'),
                'businessperson' => redirect()->route('businessperson.dashboard'),
                'technician' => redirect()->route('technician.dashboard'),
                'mechanic' => redirect()->route('mechanic.dashboard'),
                'tailor' => redirect()->route('tailor.dashboard'),
                'craftsperson' => redirect()->route('craftsperson.dashboard'),
                'mediator' => redirect()->route('mediator.index'),
                'client' => redirect()->route('client.dashboard'),
                default => redirect()->route('auth.register2'),
            };
        }

        return view('auth.login');
    }

    public function showLogin(): View|RedirectResponse
    {
        return $this->create();
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();
        $request->session()->regenerate();

        $user = $request->user();
        $role = strtolower($user->role);

        if ($role === 'client') {
            return redirect()->route('auth.register2');
        }

        return match ($role) {
            'admin' => redirect()->route('admin.dashboard'),
            'manager' => redirect()->route('manager.dashboard'),
            'supervisor' => redirect()->route('supervisor.dashboard'),
            'businessperson' => redirect()->route('businessperson.dashboard'),
            'technician' => redirect()->route('technician.dashboard'),
            'mechanic' => redirect()->route('mechanic.dashboard'),
            'tailor' => redirect()->route('tailor.dashboard'),
            'craftsperson' => redirect()->route('craftsperson.dashboard'),
            'mediator' => redirect()->route('mediator.index'),
            'client' => redirect()->route('client.dashboard'),
            default => redirect()->route('auth.register2'),
        };
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
