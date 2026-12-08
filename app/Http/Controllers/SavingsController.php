<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Savings;
use App\Models\Transaction;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Carbon\Carbon;

class SavingsController extends Controller
{
    public function index()
    {
        $savings = Auth::user()->savings()->latest()->get();
        $totalSavings = Auth::user()->savings()->where('status', 'LOCKED')->sum('amount');
        return view('savings', compact('savings', 'totalSavings'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:100',
            'duration' => 'required|in:3,6,12',
        ]);

        $user = Auth::user();
        if ($user->balance < $request->amount) {
            return back()->with('error', 'Insufficient funds for this investment.');
        }

        $interestRates = [
            '3' => 5.5,
            '6' => 8.0,
            '12' => 15.0
        ];

        $rate = $interestRates[$request->duration];
        $unlocksAt = now()->addMonths((int)$request->duration);

        // Deduct balance
        $user->balance -= $request->amount;
        $user->save();

        // Create Savings Record
        Savings::create([
            'user_id' => $user->id,
            'amount' => $request->amount,
            'interest_rate' => $rate,
            'duration_months' => $request->duration,
            'status' => 'LOCKED',
            'unlocks_at' => $unlocksAt
        ]);

        // Log Transaction
        Transaction::create([
            'user_id' => $user->id,
            'reference' => 'SAV_' . strtoupper(Str::random(8)),
            'description' => 'Capital Allocation: ' . $request->duration . '-Month Locked Savings @ ' . $rate . '% APY',
            'amount' => $request->amount,
            'type' => 'DEBIT',
            'status' => 'DONE'
        ]);

        AuditLog::quickLog($user->id, 'SAVINGS_LOCK', 'Locked $' . number_format($request->amount, 2) . ' for ' . $request->duration . ' months.');

        return back()->with('success', 'Capital successfully locked in the vault.');
    }
}
