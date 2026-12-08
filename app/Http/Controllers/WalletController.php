<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Transaction;
use App\Models\AuditLog;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class WalletController extends Controller
{
    public function deposit(Request $request)
    {
        $request->validate(['amount' => 'required|numeric|min:1']);
        $user = Auth::user();
        $user->balance += $request->amount;
        $user->save();

        Transaction::create([
            'user_id' => $user->id,
            'reference' => 'DEP_' . strtoupper(Str::random(8)),
            'description' => 'Wallet Deposit',
            'amount' => $request->amount,
            'type' => 'CREDIT',
            'status' => 'DONE',
            'created_at' => now()
        ]);
        AuditLog::quickLog($user->id, 'DEPOSIT', 'User deposited $' . number_format($request->amount, 2) . ' into wallet.');
        Notification::send($user->id, 'Deposit Successful', 'Your wallet has been credited with $' . number_format($request->amount, 2), 'success');
        return back()->with('success', 'Deposit processed and logged successfully.');
    }

    public function withdraw(Request $request)
    {
        $request->validate(['amount' => 'required|numeric|min:1']);
        $user = Auth::user();

        if ($user->balance < $request->amount) {
            return back()->with('error', 'Insufficient funds in USD wallet.');
        }

        $user->balance -= $request->amount;
        $user->save();

        Transaction::create([
            'user_id' => $user->id,
            'reference' => 'WDW_' . strtoupper(Str::random(8)),
            'description' => 'Wallet Withdrawal',
            'amount' => $request->amount,
            'type' => 'DEBIT',
            'status' => 'DONE',
            'created_at' => now()
        ]);
        AuditLog::quickLog($user->id, 'WITHDRAWAL', 'User requested withdrawal of $' . number_format($request->amount, 2));
        Notification::send($user->id, 'Withdrawal Processed', 'Your withdrawal request of $' . number_format($request->amount, 2) . ' has been processed.', 'info');
        return back()->with('success', 'Withdrawal completed and logged.');
    }

    public function activate(Request $request)
    {
        $request->validate(['currency' => 'required|in:EUR,GBP']);
        $user = Auth::user();

        if ($request->currency === 'EUR') $user->eur_active = true;
        if ($request->currency === 'GBP') $user->gbp_active = true;

        $user->save();
        return back()->with('success', $request->currency . ' wallet activated.');
    }

    public function exchange(Request $request)
    {
        $request->validate([
            'from' => 'required|in:USD,EUR,GBP',
            'to' => 'required|in:USD,EUR,GBP',
            'amount' => 'required|numeric|min:1'
        ]);

        $user = Auth::user();
        $rates = ['USD' => 1, 'EUR' => 0.92, 'GBP' => 0.79];

        // Ensure source wallet is active and has funds
        $fromField = strtolower($request->from) === 'usd' ? 'balance' : 'balance_' . strtolower($request->from);
        $toField = strtolower($request->to) === 'usd' ? 'balance' : 'balance_' . strtolower($request->to);

        if ($user->$fromField < $request->amount) {
            return back()->with('error', 'Insufficient funds in ' . $request->from . ' wallet.');
        }

        // Check if destination is active
        $activeField = strtolower($request->to) . '_active';
        if (strtolower($request->to) !== 'usd' && !$user->$activeField) {
            return back()->with('error', $request->to . ' wallet is not active.');
        }

        // Calculate
        $usdAmount = $request->amount / $rates[$request->from];
        $targetAmount = $usdAmount * $rates[$request->to];

        $user->$fromField -= $request->amount;
        $user->$toField += $targetAmount;
        $user->save();

        // Log double entry for exchange
        Transaction::create([
            'user_id' => $user->id,
            'reference' => 'EXC_' . strtoupper(Str::random(8)),
            'description' => "Currency Exchange: {$request->from} to {$request->to}",
            'amount' => $usdAmount, // Log in base USD for simplicity in the main ledger
            'type' => 'DEBIT',
            'status' => 'DONE',
            'created_at' => now()
        ]);
        AuditLog::quickLog($user->id, 'EXCHANGE', "Exchanged {$request->amount} {$request->from} to {$request->to}");
        return back()->with('success', "Exchanged {$request->amount} {$request->from} to " . number_format($targetAmount, 2) . " {$request->to}");
    }

    public function transferView()
    {
        $beneficiaries = Auth::user()->beneficiaries;
        return view('transfer', compact('beneficiaries'));
    }

    public function transfer(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'amount' => 'required|numeric|min:1',
            'note' => 'nullable|string|max:255'
        ]);

        $sender = Auth::user();
        $recipient = User::where('email', $request->email)->first();

        if ($recipient->id === $sender->id) {
            return back()->with('error', 'You cannot send money to yourself.');
        }

        if ($sender->balance < $request->amount) {
            return back()->with('error', 'Insufficient funds in your wallet.');
        }

        // Execute Transfer
        $sender->balance -= $request->amount;
        $recipient->balance += $request->amount;
        
        $sender->save();
        $recipient->save();

        $ref = strtoupper(Str::random(10));

        // Sender Transaction
        Transaction::create([
            'user_id' => $sender->id,
            'reference' => 'TXS_' . $ref,
            'description' => 'Internal Transfer to ' . $recipient->name . ($request->note ? ' (' . $request->note . ')' : ''),
            'amount' => $request->amount,
            'type' => 'DEBIT',
            'status' => 'DONE'
        ]);

        // Recipient Transaction
        Transaction::create([
            'user_id' => $recipient->id,
            'reference' => 'TXR_' . $ref,
            'description' => 'Internal Transfer from ' . $sender->name . ($request->note ? ' (' . $request->note . ')' : ''),
            'amount' => $request->amount,
            'type' => 'CREDIT',
            'status' => 'DONE'
        ]);

        AuditLog::quickLog($sender->id, 'TRANSFER_SENT', 'Sent $' . number_format($request->amount, 2) . ' to ' . $recipient->email);
        AuditLog::quickLog($recipient->id, 'TRANSFER_RECEIVED', 'Received $' . number_format($request->amount, 2) . ' from ' . $sender->email);

        Notification::send($sender->id, 'Transfer Sent', 'You successfully sent $' . number_format($request->amount, 2) . ' to ' . $recipient->name, 'success');
        Notification::send($recipient->id, 'Funds Received', 'You received $' . number_format($request->amount, 2) . ' from ' . $sender->name, 'success');

        return back()->with('success', 'Transfer of $' . number_format($request->amount, 2) . ' to ' . $recipient->name . ' was successful.');
    }

    public function lookupUser(Request $request)
    {
        $query = $request->query('query');
        if (!$query) return response()->json(['success' => false]);

        $user = User::where('email', $query)->first();
        
        if ($user) {
            return response()->json([
                'success' => true,
                'name' => $user->name,
                'is_self' => $user->id === Auth::id()
            ]);
        }

        return response()->json(['success' => false]);
    }
}
