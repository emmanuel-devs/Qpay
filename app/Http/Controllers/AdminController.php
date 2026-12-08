<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Card;
use App\Models\Loan;
use App\Models\Broadcast;
use App\Models\Ticket;
use App\Models\Setting;
use App\Models\Transaction;
use App\Models\AuditLog;
use App\Models\Notification;
use App\Models\Investment;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function showLogin()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            if (Auth::user()->is_admin) {
                $request->session()->regenerate();
                return redirect()->intended('admin/dashboard')->with('success', 'Administrative session active.');
            }
            Auth::logout();
            return back()->withErrors(['email' => 'Access denied. Administrator privileges required.']);
        }

        return back()->withErrors(['email' => 'Invalid administrative credentials.'])->onlyInput('email');
    }

    public function dashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'total_admins' => User::where('is_admin', true)->count(),
            'pending_verifications' => User::where('kyc_status', 'PENDING')->count(),
            'total_transactions' => Transaction::count(),
            'total_volume' => Transaction::sum('amount'),
            'recent_users' => User::latest()->take(5)->get(),
            'recent_transactions' => Transaction::with('user')->latest()->take(5)->get(),
        ];
        return view('admin.dashboard', compact('stats'));
    }

    public function users()
    {
        $users = User::latest()->paginate(10);
        return view('admin.users', compact('users'));
    }

    public function toggleAdmin(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Cannot modify your own administrative status.');
        }

        $user->update(['is_admin' => !$user->is_admin]);
        return back()->with('success', 'User privileges updated.');
    }

    public function toggleStatus(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Cannot block your own account.');
        }
        
        $user->is_active = !($user->is_active ?? true);
        $user->save();
        return back()->with('success', 'User access status updated.');
    }

    public function toggleVerification(User $user)
    {
        $user->is_verified = !($user->is_verified ?? false);
        $user->save();
        return back()->with('success', 'User verification status updated.');
    }

    public function updateBalance(Request $request, User $user)
    {
        $request->validate([
            'amount' => 'required|numeric',
            'description' => 'nullable|string|max:255',
            'date' => 'nullable|date'
        ]);

        $amount = $request->amount;
        $description = $request->description ?? 'Administrative Adjustment by ' . Auth::user()->name;
        $date = $request->date ? Carbon::parse($request->date) : now();
        
        $user->balance = ($user->balance ?? 0) + $amount;
        $user->save();

        Transaction::create([
            'user_id' => $user->id,
            'reference' => 'TX_' . strtoupper(Str::random(8)),
            'description' => $description,
            'amount' => abs($amount),
            'type' => $amount > 0 ? 'CREDIT' : 'DEBIT',
            'status' => 'DONE',
            'created_at' => $date
        ]);

        return back()->with('success', 'User balance updated and logged in ledger.');
    }

    public function resetPassword(User $user)
    {
        $user->password = bcrypt('password123');
        $user->save();
        return back()->with('success', 'Password reset to default: password123');
    }

    public function deleteUser(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Cannot delete active administrator session.');
        }

        $user->delete();
        return back()->with('success', 'User account permanently removed.');
    }

    public function populateTransactions(Request $request, User $user)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'count' => 'required|integer|min:1|max:50'
        ]);

        $start = Carbon::parse($request->start_date);
        $end = Carbon::parse($request->end_date);
        $count = $request->count;

        $credits = ['Salary Deposit from Solchem Ltd', 'Internal Transfer Received', 'Global Wire Inflow - JP Morgan', 'Dividend Payout - Apple Inc'];
        $debits = ['Amazon.com Marketplace Purchase', 'Spotify Premium Subscription', 'Monthly Rent Payment', 'Utility Bill'];

        for ($i = 0; $i < $count; $i++) {
            $isCredit = rand(0, 10) > 6; 
            $desc = $isCredit ? $credits[array_rand($credits)] : $debits[array_rand($debits)];
            $amount = $isCredit ? rand(1000, 15000) : rand(10, 2000);
            $txDate = $start->copy()->addSeconds(rand(0, $end->diffInSeconds($start)));

            Transaction::create([
                'user_id' => $user->id,
                'reference' => 'TX_' . strtoupper(Str::random(8)),
                'description' => $desc,
                'amount' => $amount,
                'type' => $isCredit ? 'CREDIT' : 'DEBIT',
                'status' => 'DONE',
                'created_at' => $txDate
            ]);

            $isCredit ? $user->balance += $amount : $user->balance -= $amount;
        }

        $user->save();
        return back()->with('success', "Account successfully populated with $count transactions.");
    }

    public function generateStatement(Request $request, User $user)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $settings = Setting::first();
        $query = Transaction::where('user_id', $user->id);

        if ($startDate && $endDate) {
            $query->whereBetween('created_at', [Carbon::parse($startDate)->startOfDay(), Carbon::parse($endDate)->endOfDay()]);
        }

        $transactions = $query->orderBy('created_at', 'desc')->get();
        return view('admin.user_statement', compact('user', 'transactions', 'startDate', 'endDate', 'settings'));
    }

    public function transactions()
    {
        $transactions = Transaction::with('user')->latest()->paginate(20);
        return view('admin.transactions', compact('transactions'));
    }

    public function cards()
    {
        $cards = Card::with('user')->latest()->paginate(20);
        $users = User::orderBy('name')->get();
        return view('admin.cards', compact('cards', 'users'));
    }

    public function issueCard(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'card_name' => 'required|string|max:50',
            'type' => 'required|in:VISA,MASTERCARD',
        ]);

        Card::create([
            'user_id' => $request->user_id,
            'card_name' => $request->card_name,
            'card_number' => rand(4000, 4999) . ' ' . rand(1000, 9999) . ' ' . rand(1000, 9999) . ' ' . rand(1000, 9999),
            'expiry' => now()->addYears(3)->format('m/y'),
            'cvv' => rand(100, 999),
            'type' => $request->type,
            'status' => 'ACTIVE'
        ]);

        return back()->with('success', 'Virtual card issued successfully.');
    }

    public function toggleCardStatus(Card $card)
    {
        $card->status = $card->status === 'ACTIVE' ? 'BLOCKED' : 'ACTIVE';
        $card->save();
        return back()->with('success', 'Card status updated.');
    }

    public function deleteCard(Card $card)
    {
        $card->delete();
        return back()->with('success', 'Card permanently removed from system.');
    }

    public function loans()
    {
        $loans = Loan::with('user')->latest()->paginate(20);
        return view('admin.loans', compact('loans'));
    }

    public function approveLoan(Loan $loan)
    {
        if ($loan->status !== 'PENDING') return back()->with('error', 'Only pending loans can be approved.');
        $loan->update(['status' => 'APPROVED']);
        $user = $loan->user;
        $user->increment('balance', $loan->amount);
        Transaction::create([
            'user_id' => $user->id,
            'reference' => 'LOAN_' . strtoupper(Str::random(8)),
            'description' => 'Loan Disbursement: ' . $loan->purpose,
            'amount' => $loan->amount,
            'type' => 'CREDIT',
            'status' => 'DONE'
        ]);
        Notification::send($user->id, 'Loan Approved', 'Your loan application for $' . number_format($loan->amount, 2) . ' has been approved and funded.', 'success');
        return back()->with('success', 'Loan approved and funds disbursed.');
    }

    public function rejectLoan(Loan $loan)
    {
        $loan->update(['status' => 'REJECTED']);
        Notification::send($loan->user_id, 'Loan Rejected', 'Your loan application for $' . number_format($loan->amount, 2) . ' has been rejected.', 'danger');
        return back()->with('success', 'Loan application rejected.');
    }

    public function support()
    {
        $tickets = Ticket::with('user')->latest()->paginate(20);
        return view('admin.support', compact('tickets'));
    }

    public function replyTicket(Request $request, Ticket $ticket)
    {
        $request->validate(['reply' => 'required|string']);
        $ticket->update(['admin_reply' => $request->reply, 'status' => 'PENDING']);
        return back()->with('success', 'Reply sent successfully.');
    }

    public function resolveTicket(Ticket $ticket)
    {
        $ticket->update(['status' => 'RESOLVED']);
        return back()->with('success', 'Ticket marked as resolved.');
    }

    public function updateUser(Request $request, User $user)
    {
        $request->validate(['name' => 'required|string|max:255', 'email' => 'required|email|unique:users,email,' . $user->id]);
        $user->update($request->only(['name', 'email']));
        return back()->with('success', 'User profile information updated.');
    }

    public function settings()
    {
        $settings = Setting::first();
        return view('admin.settings', compact('settings'));
    }

    public function updateSettings(Request $request)
    {
        $settings = Setting::first();
        $data = $request->except(['logo', 'favicon']);
        if ($request->hasFile('logo')) {
            if ($settings->logo) Storage::delete('public/' . $settings->logo);
            $data['logo'] = $request->file('logo')->store('branding', 'public');
        }
        $settings->update($data);
        return back()->with('success', 'System settings updated.');
    }

    public function verification()
    {
        $users = User::where('kyc_status', 'PENDING')->latest()->paginate(20);
        return view('admin.verification', compact('users'));
    }

    public function approveKyc(User $user)
    {
        $user->update(['kyc_status' => 'VERIFIED', 'is_verified' => true]);
        Notification::send($user->id, 'Identity Verified', 'Your KYC documents have been approved. Your account is now fully verified.', 'success');
        return back()->with('success', "KYC for {$user->name} APPROVED.");
    }

    public function rejectKyc(User $user)
    {
        $user->update(['kyc_status' => 'REJECTED']);
        Notification::send($user->id, 'Identity Rejected', 'Your KYC documents have been rejected. Please re-submit valid documents.', 'danger');
        return back()->with('success', "KYC for {$user->name} REJECTED.");
    }

    public function broadcast()
    {
        $broadcasts = Broadcast::latest()->get();
        return view('admin.broadcast', compact('broadcasts'));
    }

    public function storeBroadcast(Request $request)
    {
        $request->validate(['title' => 'required', 'content' => 'required', 'type' => 'required']);
        Broadcast::create($request->all());
        return back()->with('success', 'Broadcast dispatched.');
    }

    public function toggleBroadcast(Broadcast $broadcast)
    {
        $broadcast->update(['is_active' => !$broadcast->is_active]);
        return back()->with('success', 'Broadcast status updated.');
    }

    public function deleteBroadcast(Broadcast $broadcast)
    {
        $broadcast->delete();
        return back()->with('success', 'Broadcast removed.');
    }

    public function closures()
    {
        $users = User::where('status', 'CLOSURE_PENDING')->latest()->paginate(20);
        return view('admin.closures', compact('users'));
    }

    public function approveClosure(User $user)
    {
        $user->update(['status' => 'CLOSED', 'is_active' => false]);
        return back()->with('success', "Account for {$user->name} CLOSED.");
    }

    public function rejectClosure(User $user)
    {
        $user->update(['status' => 'ACTIVE']);
        return back()->with('success', "Closure request for {$user->name} REJECTED.");
    }

    public function audit()
    {
        $logs = AuditLog::with('user')->latest()->paginate(30);
        return view('admin.audit', compact('logs'));
    }

    public function investments()
    {
        $investments = Investment::with('user')->latest()->paginate(20);
        return view('admin.investments', compact('investments'));
    }

    public function revenue()
    {
        $totalPlatformBalance = User::sum('balance');
        $totalDeposits = Transaction::where('type', 'CREDIT')->where('description', 'like', '%Deposit%')->sum('amount');
        $totalWithdrawals = Transaction::where('type', 'DEBIT')->where('description', 'like', '%Withdrawal%')->sum('amount');
        $totalLoansApproved = Loan::where('status', 'APPROVED')->sum('amount');
        $estimatedLoanRevenue = $totalLoansApproved * 0.05;
        $userCount = User::count();
        $verifiedUserCount = User::where('is_verified', true)->count();

        $chartLabels = []; $chartData = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $chartLabels[] = $month->format('M Y');
            $chartData[] = Transaction::whereMonth('created_at', $month->month)->whereYear('created_at', $month->year)->sum('amount');
        }

        return view('admin.revenue', compact('totalPlatformBalance', 'totalDeposits', 'totalWithdrawals', 'estimatedLoanRevenue', 'userCount', 'verifiedUserCount', 'chartLabels', 'chartData'));
    }
}
