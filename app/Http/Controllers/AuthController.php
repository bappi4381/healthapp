<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $role = Auth::user()->role;

            if ($role === 'admin') {
                // If admin tries to login via user login, logout and redirect to admin login
                // Or allow them and redirect to /admin/dashboard
                // Requirement said: Admin has SEPARATE login form.
                // So we should enforce that here.
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Admins must login via /admin/login',
                ]);
            }

            return match($role) {
                'doctor' => redirect()->intended('/doctor/dashboard'),
                'patient' => redirect()->intended('/patient/dashboard'),
                default => redirect('/'),
            };
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
