<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $role = strtolower(Auth::user()->role);

            return match ($role) {
                'admin'         => redirect()->route('admin.dashboard'),
                'manager'       => redirect()->route('manager.dashboard'),
                'supervisor'    => redirect()->route('supervisor.dashboard'),
                'businessperson'=> redirect()->route('businessperson.dashboard'),
                'technician'    => redirect()->route('technician.dashboard'),
                'mechanic'      => redirect()->route('mechanic.dashboard'),
                'tailor'        => redirect()->route('tailor.dashboard'),
                'craftsperson'  => redirect()->route('craftsperson.dashboard'),
                'mediator'      => redirect()->route('mediator.dashboard'),
                'client'        => redirect()->route('client.dashboard'),
                default         => redirect()->route('register2'),
            };
        }

        return $next($request);
    }
}
