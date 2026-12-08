<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Beneficiary;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class BeneficiaryController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|exists:users,email',
        ]);

        if ($request->email === Auth::user()->email) {
            return back()->with('error', 'You cannot add yourself as a beneficiary.');
        }

        // Check if already exists
        $exists = Beneficiary::where('user_id', Auth::id())
            ->where('email', $request->email)
            ->exists();

        if ($exists) {
            return back()->with('error', 'This beneficiary is already in your list.');
        }

        Beneficiary::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'email' => $request->email,
        ]);

        return back()->with('success', 'Beneficiary added successfully.');
    }

    public function destroy(Beneficiary $beneficiary)
    {
        if ($beneficiary->user_id !== Auth::id()) {
            abort(403);
        }

        $beneficiary->delete();
        return back()->with('success', 'Beneficiary removed successfully.');
    }
}
