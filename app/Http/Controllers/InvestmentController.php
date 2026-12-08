<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Investment;
use App\Models\Transaction;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class InvestmentController extends Controller
{
    private $prices = [
        'BTC' => 64230.50,
        'ETH' => 3412.20,
        'SOL' => 145.80,
        'BNB' => 580.40
    ];

    public function index()
    {
        $investments = Auth::user()->investments;
        $prices = $this->prices;
        
        $portfolioValue = 0;
        foreach ($investments as $inv) {
            $portfolioValue += $inv->quantity * ($prices[$inv->asset_name] ?? 0);
        }

        return view('invest', compact('investments', 'prices', 'portfolioValue'));
    }

    public function buy(Request $request)
    {
        $request->validate([
            'asset' => 'required|in:BTC,ETH,SOL,BNB',
            'amount' => 'required|numeric|min:10',
        ]);

        $user = Auth::user();
        if ($user->balance < $request->amount) {
            return back()->with('error', 'Insufficient funds for this purchase.');
        }

        $price = $this->prices[$request->asset];
        $quantity = $request->amount / $price;

        // Deduct balance
        $user->balance -= $request->amount;
        $user->save();

        // Update/Create Investment
        $investment = Investment::firstOrNew([
            'user_id' => $user->id,
            'asset_name' => $request->asset
        ]);

        $totalCost = ($investment->quantity * $investment->average_price) + $request->amount;
        $investment->quantity += $quantity;
        $investment->average_price = $totalCost / $investment->quantity;
        $investment->save();

        // Log Transaction
        Transaction::create([
            'user_id' => $user->id,
            'reference' => 'BUY_' . strtoupper(Str::random(8)),
            'description' => 'Crypto Purchase: ' . number_format($quantity, 8) . ' ' . $request->asset . ' @ $' . number_format($price, 2),
            'amount' => $request->amount,
            'type' => 'DEBIT',
            'status' => 'DONE'
        ]);

        AuditLog::quickLog($user->id, 'CRYPTO_BUY', 'Purchased ' . number_format($quantity, 8) . ' ' . $request->asset . ' @ $' . number_format($price, 2));

        return back()->with('success', "Successfully purchased " . number_format($quantity, 8) . " " . $request->asset);
    }

    public function sell(Request $request)
    {
        $request->validate([
            'asset' => 'required|exists:investments,asset_name,user_id,' . Auth::id(),
            'quantity' => 'required|numeric|min:0.00000001',
        ]);

        $user = Auth::user();
        $investment = Investment::where('user_id', $user->id)
            ->where('asset_name', $request->asset)
            ->firstOrFail();

        if ($investment->quantity < $request->quantity) {
            return back()->with('error', 'Insufficient asset quantity for this sale.');
        }

        $price = $this->prices[$request->asset];
        $creditAmount = $request->quantity * $price;

        // Add to balance
        $user->balance += $creditAmount;
        $user->save();

        // Update Investment
        $investment->quantity -= $request->quantity;
        if ($investment->quantity <= 0.00000001) {
            $investment->delete();
        } else {
            $investment->save();
        }

        // Log Transaction
        Transaction::create([
            'user_id' => $user->id,
            'reference' => 'SELL_' . strtoupper(Str::random(8)),
            'description' => 'Crypto Liquidation: ' . number_format($request->quantity, 8) . ' ' . $request->asset . ' @ $' . number_format($price, 2),
            'amount' => $creditAmount,
            'type' => 'CREDIT',
            'status' => 'DONE'
        ]);

        AuditLog::quickLog($user->id, 'CRYPTO_SELL', 'Sold ' . number_format($request->quantity, 8) . ' ' . $request->asset . ' @ $' . number_format($price, 2));

        return back()->with('success', "Successfully sold " . number_format($request->quantity, 8) . " " . $request->asset . " for $" . number_format($creditAmount, 2));
    }
}
