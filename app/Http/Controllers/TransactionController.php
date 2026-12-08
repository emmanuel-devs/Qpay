<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Setting;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $settings = Setting::first();

        $query = Transaction::where('user_id', Auth::id());

        if ($startDate && $endDate) {
            $query->whereBetween('created_at', [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay()
            ]);
        }

        $transactions = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        return view('transactions', compact('transactions', 'startDate', 'endDate', 'settings'));
    }

    /**
     * Generate a full printable statement based on user filters
     */
    public function statement(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $settings = Setting::first();

        $query = Transaction::where('user_id', Auth::id());

        if ($startDate && $endDate) {
            $query->whereBetween('created_at', [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay()
            ]);
        }

        // Fetch ALL transactions for the filtered range (no pagination for statement)
        $transactions = $query->orderBy('created_at', 'desc')->get();

        return view('user_statement_print', compact('transactions', 'startDate', 'endDate', 'settings'));
    }
}
