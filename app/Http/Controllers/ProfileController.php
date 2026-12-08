<?php
 
namespace App\Http\Controllers;
 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use App\Models\AuditLog;
use Illuminate\Support\Str;
 
class ProfileController extends Controller
{
    public function settingsView()
    {
        $auditLogs = Auth::user()->auditLogs()->latest()->limit(20)->get();
        return view('settings', compact('auditLogs'));
    }

    public function referralView()
    {
        $user = Auth::user();
        if (!$user->referral_code) {
            $user->referral_code = strtoupper(Str::random(8));
            $user->save();
        }
        $referrals = $user->referrals()->latest()->get();
        return view('referral', compact('referrals', 'user'));
    }

    public function notificationsView()
    {
        $notifications = Auth::user()->notifications()->latest()->paginate(15);
        return view('notifications', compact('notifications'));
    }

    public function markRead()
    {
        Auth::user()->notifications()->where('is_read', false)->update(['is_read' => true]);
        return back()->with('success', 'All notifications marked as read.');
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
        ]);
 
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);
 
        AuditLog::quickLog($user->id, 'PROFILE_UPDATE', 'User updated account identity details.');
        return back()->with('success', 'Profile updated successfully.');
    }
 
    public function updatePassword(Request $request)
    {
        $user = Auth::user();
 
        $request->validate([
            'current_password' => 'required|current_password',
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);
 
        $user->update([
            'password' => Hash::make($request->password),
        ]);
 
        AuditLog::quickLog($user->id, 'PASSWORD_CHANGE', 'User successfully changed account security credentials.');
        return back()->with('success', 'Password updated successfully.');
    }
 
    public function requestClosure(Request $request)
    {
        $user = Auth::user();
 
        $request->validate([
            'confirm_password' => 'required|current_password',
        ]);
 
        $user->update([
            'status' => 'CLOSURE_PENDING'
        ]);
 
        AuditLog::quickLog($user->id, 'CLOSURE_REQUEST', 'User submitted a formal request for account termination.');
        return back()->with('success', 'Your request to close your account has been sent. An admin will check it soon.');
    }
    public function kycSubmit(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'kyc_type' => 'required|string|in:PASSPORT,NATIONAL_ID,DRIVERS_LICENSE',
            'kyc_document' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        if ($request->hasFile('kyc_document')) {
            $path = $request->file('kyc_document')->store('kyc_documents', 'public');
            
            $user->update([
                'kyc_type' => $request->kyc_type,
                'kyc_document' => $path,
                'kyc_status' => 'PENDING'
            ]);
        }

        return back()->with('success', 'KYC documents submitted successfully. Our team will review them.');
    }
}
