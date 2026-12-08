<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\AuditLog;
use App\Models\Transaction;
use Illuminate\Support\Str;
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
            AuditLog::quickLog(Auth::id(), 'LOGIN', 'User successfully logged into the system.');
            return redirect()->intended('dashboard')->with('success', 'Session initialized successfully. Welcome back!');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'referral_code' => 'nullable|string|exists:users,referral_code'
        ]);

        $referrer = null;
        if ($request->referral_code) {
            $referrer = User::where('referral_code', $request->referral_code)->first();
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'balance' => $referrer ? 10.00 : 0.00, // New user bonus
            'referred_by' => $referrer ? $referrer->id : null
        ]);

        if ($referrer) {
            // Credit Referrer
            $referrer->increment('balance', 10.00);
            
            // Transaction for Referrer
            Transaction::create([
                'user_id' => $referrer->id,
                'reference' => 'REF_' . strtoupper(Str::random(10)),
                'description' => 'Referral Bonus for inviting ' . $user->name,
                'amount' => 10.00,
                'type' => 'CREDIT',
                'status' => 'DONE'
            ]);

            // Transaction for New User
            Transaction::create([
                'user_id' => $user->id,
                'reference' => 'REFN_' . strtoupper(Str::random(10)),
                'description' => 'Referral Sign-up Bonus',
                'amount' => 10.00,
                'type' => 'CREDIT',
                'status' => 'DONE'
            ]);

            AuditLog::quickLog($referrer->id, 'REFERRAL_SUCCESS', 'Earned $10 for inviting ' . $user->email);
        }

        Auth::login($user);
        AuditLog::quickLog($user->id, 'REGISTER', 'New account registered' . ($referrer ? ' via referral.' : '.'));

        return redirect()->route('dashboard');
    }

    public function logout(Request $request)
    {
        $userId = Auth::id();
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        if ($userId) {
            AuditLog::quickLog($userId, 'LOGOUT', 'User logged out of the system.');
        }

        return redirect('/')->with('success', 'Session terminated. See you soon!');
    }
}
