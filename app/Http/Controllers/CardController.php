<?php
 
namespace App\Http\Controllers;
 
use Illuminate\Http\Request;
use App\Models\Card;
use Illuminate\Support\Facades\Auth;
 
class CardController extends Controller
{
    public function request(Request $request)
    {
        $request->validate([
            'card_name' => 'required|string|max:50',
            'type' => 'required|in:VISA,MASTERCARD',
        ]);
 
        Card::create([
            'user_id' => Auth::id(),
            'card_name' => $request->card_name,
            'card_number' => rand(4000, 4999) . ' ' . rand(1000, 9999) . ' ' . rand(1000, 9999) . ' ' . rand(1000, 9999),
            'expiry' => now()->addYears(3)->format('m/y'),
            'cvv' => rand(100, 999),
            'type' => $request->type,
            'status' => 'PENDING'
        ]);
 
        return back()->with('success', 'Card request submitted. Our security team will review and activate it shortly.');
    }
    public function toggleFreeze(Card $card)
    {
        if ($card->user_id !== Auth::id()) abort(403);
        if ($card->status === 'BLOCKED') return back()->with('error', 'Blocked cards cannot be frozen.');

        $card->status = $card->status === 'FROZEN' ? 'ACTIVE' : 'FROZEN';
        $card->save();

        return back()->with('success', 'Card ' . ($card->status === 'FROZEN' ? 'frozen' : 'unfrozen') . ' successfully.');
    }

    public function toggleBlock(Card $card)
    {
        if ($card->user_id !== Auth::id()) abort(403);

        $card->status = $card->status === 'BLOCKED' ? 'ACTIVE' : 'BLOCKED';
        $card->save();

        return back()->with('success', 'Card ' . ($card->status === 'BLOCKED' ? 'blocked' : 'activated') . ' successfully.');
    }

    public function updatePin(Request $request, Card $card)
    {
        if ($card->user_id !== Auth::id()) abort(403);

        $request->validate([
            'pin' => 'required|numeric|digits:4'
        ]);

        $card->pin = $request->pin;
        $card->save();

        return back()->with('success', 'Card PIN updated successfully.');
    }
}
