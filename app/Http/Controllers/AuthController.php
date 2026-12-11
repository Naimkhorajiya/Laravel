<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    // Direct Quick-Login for Demo Testing (Admin, Doctor, Patient, Pharmacist)
    public function quickLogin(string $role)
    {
        $user = match ($role) {
            'admin' => User::where('role', 'admin')->first(),
            'doctor' => User::where('role', 'doctor')->first(),
            'patient' => User::where('role', 'patient')->first(),
            'pharmacist' => User::where('role', 'pharmacist')->first(),
            default => null,
        };

        if ($user) {
            Auth::login($user);
            request()->session()->regenerate();
            return redirect()->route('dashboard')->with('success', 'Logged in successfully as ' . ucfirst($role) . ' (' . $user->name . ')');
        }

        return redirect()->route('login')->with('error', 'User for specified role not found.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
