<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CardController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SupportController;
use App\Http\Controllers\WalletController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\SavingsController;
use App\Http\Controllers\InvestmentController;
use App\Http\Controllers\BeneficiaryController;

Route::get('/', function () {
    return view('welcome');
});

// User Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// User Dashboard
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () { 
        $user = Auth::user();
        $recentTransactions = $user->transactions()->latest()->limit(5)->get();
        $monthlyEarnings = $user->transactions()
            ->where('type', 'CREDIT')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('amount');
        
        // Calculate dynamic chart data (last 8 days)
        $activityChart = [];
        for ($i = 7; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $volume = $user->transactions()
                ->whereDate('created_at', $date)
                ->sum('amount');
            $activityChart[] = $volume;
        }

        // Normalize heights for the bars (max volume = 100%)
        $maxVolume = max($activityChart) ?: 1;
        $chartData = array_map(function($v) use ($maxVolume) {
            return ($v / $maxVolume) * 100;
        }, $activityChart);
        
        return view('dashboard', compact('recentTransactions', 'monthlyEarnings', 'chartData')); 
    })->name('dashboard');
    
    // Wallet Routes
    Route::get('/wallet', function () { return view('wallet'); })->name('wallet');
    Route::post('/wallet/deposit', [WalletController::class, 'deposit'])->name('wallet.deposit');
    Route::post('/wallet/withdraw', [WalletController::class, 'withdraw'])->name('wallet.withdraw');
    Route::post('/wallet/activate', [WalletController::class, 'activate'])->name('wallet.activate');
    Route::post('/wallet/exchange', [WalletController::class, 'exchange'])->name('wallet.exchange');
    Route::get('/wallet/lookup', [WalletController::class, 'lookupUser'])->name('wallet.lookup');
    
    Route::get('/transfer', [WalletController::class, 'transferView'])->name('transfer');
    Route::post('/transfer', [WalletController::class, 'transfer'])->name('transfer.post');
    Route::get('/wire', function () { return view('wire'); })->name('wire');
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions');
    Route::get('/transactions/statement', [TransactionController::class, 'statement'])->name('transactions.statement');
    Route::get('/cards', function () { return view('cards'); })->name('cards');
    Route::post('/cards/request', [CardController::class, 'request'])->name('cards.request');
    Route::post('/cards/{card}/freeze', [CardController::class, 'toggleFreeze'])->name('cards.freeze');
    Route::post('/cards/{card}/block', [CardController::class, 'toggleBlock'])->name('cards.block');
    Route::post('/cards/{card}/pin', [CardController::class, 'updatePin'])->name('cards.pin');
    Route::get('/invest', [InvestmentController::class, 'index'])->name('invest');
    Route::post('/invest/buy', [InvestmentController::class, 'buy'])->name('invest.buy');
    Route::post('/invest/sell', [InvestmentController::class, 'sell'])->name('invest.sell');
    Route::get('/loans', [LoanController::class, 'index'])->name('loans');
    Route::post('/loans/apply', [LoanController::class, 'apply'])->name('loans.apply');
    Route::post('/loans/{loan}/repay', [LoanController::class, 'repay'])->name('loans.repay');
    Route::get('/support', [SupportController::class, 'index'])->name('support');
    Route::post('/support/ticket', [SupportController::class, 'store'])->name('support.ticket');
    
    Route::get('/savings', [SavingsController::class, 'index'])->name('savings');
    Route::post('/savings/store', [SavingsController::class, 'store'])->name('savings.store');
    
    Route::post('/beneficiaries', [BeneficiaryController::class, 'store'])->name('beneficiaries.store');
    Route::delete('/beneficiaries/{beneficiary}', [BeneficiaryController::class, 'destroy'])->name('beneficiaries.destroy');

    Route::get('/kyc', function () { return view('kyc'); })->name('kyc');
    Route::post('/kyc', [ProfileController::class, 'kycSubmit'])->name('kyc.submit');
    Route::get('/settings', [ProfileController::class, 'settingsView'])->name('settings');
    Route::get('/referral', [ProfileController::class, 'referralView'])->name('referral');
    Route::get('/notifications', [ProfileController::class, 'notificationsView'])->name('notifications');
    Route::post('/notifications/mark-read', [ProfileController::class, 'markRead'])->name('notifications.markRead');
    Route::post('/settings/profile', [ProfileController::class, 'update'])->name('settings.profile');
    Route::post('/settings/password', [ProfileController::class, 'updatePassword'])->name('settings.password');
    Route::post('/settings/closure', [ProfileController::class, 'requestClosure'])->name('settings.closure');
});

// Admin Auth
Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [AdminController::class, 'login']);
    
    Route::middleware(['admin'])->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        
        // Advanced User Management
        Route::get('/users', [AdminController::class, 'users'])->name('admin.users');
        Route::post('/users/{user}/toggle-admin', [AdminController::class, 'toggleAdmin'])->name('admin.users.toggle');
        Route::post('/users/{user}/toggle-status', [AdminController::class, 'toggleStatus'])->name('admin.users.status');
        Route::post('/users/{user}/toggle-verify', [AdminController::class, 'toggleVerification'])->name('admin.users.verify');
        Route::post('/users/{user}/update-balance', [AdminController::class, 'updateBalance'])->name('admin.users.balance');
        Route::post('/users/{user}/update', [AdminController::class, 'updateUser'])->name('admin.users.update');
        Route::get('/users/{user}/statement', [AdminController::class, 'generateStatement'])->name('admin.users.statement');
        Route::post('/users/{user}/populate', [AdminController::class, 'populateTransactions'])->name('admin.users.populate');
        Route::post('/users/{user}/reset-password', [AdminController::class, 'resetPassword'])->name('admin.users.reset');
        Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('admin.users.delete');
        
        Route::get('/transactions', [AdminController::class, 'transactions'])->name('admin.transactions');
        
        Route::get('/cards', [AdminController::class, 'cards'])->name('admin.cards');
        Route::post('/cards/issue', [AdminController::class, 'issueCard'])->name('admin.cards.issue');
        Route::post('/cards/{card}/toggle', [AdminController::class, 'toggleCardStatus'])->name('admin.cards.toggle');
        Route::delete('/cards/{card}', [AdminController::class, 'deleteCard'])->name('admin.cards.delete');
        Route::get('/loans', [AdminController::class, 'loans'])->name('admin.loans');
        Route::post('/loans/{loan}/approve', [AdminController::class, 'approveLoan'])->name('admin.loans.approve');
        Route::post('/loans/{loan}/reject', [AdminController::class, 'rejectLoan'])->name('admin.loans.reject');
        Route::get('/support', [AdminController::class, 'support'])->name('admin.support');
        Route::post('/support/{ticket}/reply', [AdminController::class, 'replyTicket'])->name('admin.support.reply');
        Route::post('/support/{ticket}/resolve', [AdminController::class, 'resolveTicket'])->name('admin.support.resolve');
        
        Route::get('/settings', [AdminController::class, 'settings'])->name('admin.settings');
        Route::post('/settings', [AdminController::class, 'updateSettings'])->name('admin.settings.update');
        
        Route::get('/investments', [AdminController::class, 'investments'])->name('admin.investments');
        Route::get('/verification', [AdminController::class, 'verification'])->name('admin.verification');
        Route::post('/users/{user}/kyc/approve', [AdminController::class, 'approveKyc'])->name('admin.users.kyc.approve');
        Route::post('/users/{user}/kyc/reject', [AdminController::class, 'rejectKyc'])->name('admin.users.kyc.reject');
        Route::get('/revenue', [AdminController::class, 'revenue'])->name('admin.revenue');
        Route::get('/audit', [AdminController::class, 'audit'])->name('admin.audit');
        Route::get('/broadcast', [AdminController::class, 'broadcast'])->name('admin.broadcast');
        Route::post('/broadcast', [AdminController::class, 'storeBroadcast'])->name('admin.broadcast.store');
        Route::patch('/broadcast/{broadcast}/toggle', [AdminController::class, 'toggleBroadcast'])->name('admin.broadcast.toggle');
        Route::delete('/broadcast/{broadcast}', [AdminController::class, 'deleteBroadcast'])->name('admin.broadcast.delete');
        Route::get('/closures', [AdminController::class, 'closures'])->name('admin.closures');
        Route::post('/users/{user}/closure/approve', [AdminController::class, 'approveClosure'])->name('admin.users.closure.approve');
        Route::post('/users/{user}/closure/reject', [AdminController::class, 'rejectClosure'])->name('admin.users.closure.reject');
    });
});
