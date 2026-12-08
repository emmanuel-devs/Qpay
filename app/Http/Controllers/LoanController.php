<?php
 
namespace App\Http\Controllers;
 
use Illuminate\Http\Request;
use App\Models\Loan;
use App\Models\Transaction;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
 
class LoanController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $loans = $user->loans()->latest()->get();
        
        // Calculate loan limit based on transaction flow (last 6 months)
        $totalCredits = Transaction::where('user_id', $user->id)
            ->where('type', 'CREDIT')
            ->where('status', 'DONE')
            ->where('created_at', '>=', now()->subMonths(6))
            ->sum('amount');
            
        $loanLimit = $totalCredits * 0.30; // 30% of total credits
        if ($loanLimit < 500) $loanLimit = 500; // Minimum limit for everyone
        
        return view('loans', compact('loans', 'loanLimit'));
    }
 
    public function apply(Request $request)
    {
        $user = Auth::user();
        
        // Recalculate limit to prevent bypass
        $totalCredits = Transaction::where('user_id', $user->id)
            ->where('type', 'CREDIT')
            ->where('status', 'DONE')
            ->where('created_at', '>=', now()->subMonths(6))
            ->sum('amount');
        $loanLimit = $totalCredits * 0.30;
        if ($loanLimit < 500) $loanLimit = 500;
 
        $request->validate([
            'amount' => 'required|numeric|min:100|max:' . $loanLimit,
            'duration' => 'required|integer|in:3,6,12,24',
            'purpose' => 'required|string|max:255',
        ]);
 
        $interestRate = 5.0; // Fixed 5% interest for now
        $totalToPay = $request->amount * (1 + ($interestRate / 100));
        $monthlyRepayment = $totalToPay / $request->duration;
 
        Loan::create([
            'user_id' => $user->id,
            'amount' => $request->amount,
            'duration_months' => $request->duration,
            'interest_rate' => $interestRate,
            'monthly_repayment' => $monthlyRepayment,
            'purpose' => $request->purpose,
            'status' => 'PENDING'
        ]);
 
        AuditLog::quickLog($user->id, 'LOAN_APPLICATION', 'Applied for $' . number_format($request->amount, 2) . ' loan.');

        return back()->with('success', 'Loan application submitted successfully. Our team will review it within 24 hours.');
    }

    public function repay(Request $request, Loan $loan)
    {
        $user = Auth::user();
        if ($loan->user_id !== $user->id) abort(403);

        $remainingBalance = ($loan->monthly_repayment * $loan->duration_months) - $loan->paid_amount;
        
        $request->validate([
            'amount' => 'required|numeric|min:1|max:' . $remainingBalance,
        ]);

        if ($user->balance < $request->amount) {
            return back()->with('error', 'Insufficient funds for this repayment.');
        }

        // Deduct from balance
        $user->balance -= $request->amount;
        $user->save();

        // Update Loan
        $loan->paid_amount += $request->amount;
        if ($loan->paid_amount >= ($loan->monthly_repayment * $loan->duration_months)) {
            $loan->status = 'PAID';
        }
        $loan->save();

        // Log Transaction
        Transaction::create([
            'user_id' => $user->id,
            'reference' => 'REPAY_' . strtoupper(Str::random(8)),
            'description' => 'Loan Repayment: ID #' . str_pad($loan->id, 5, '0', STR_PAD_LEFT),
            'amount' => $request->amount,
            'type' => 'DEBIT',
            'status' => 'DONE'
        ]);

        AuditLog::quickLog($user->id, 'LOAN_REPAYMENT', 'Repaid $' . number_format($request->amount, 2) . ' towards loan ID #' . $loan->id);

        return back()->with('success', 'Repayment processed successfully.');
    }
}
