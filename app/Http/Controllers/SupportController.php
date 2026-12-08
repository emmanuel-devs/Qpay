<?php
 
namespace App\Http\Controllers;
 
use Illuminate\Http\Request;
use App\Models\Ticket;
use Illuminate\Support\Facades\Auth;
 
class SupportController extends Controller
{
    public function index()
    {
        $tickets = Auth::user()->tickets()->latest()->get();
        return view('support', compact('tickets'));
    }
 
    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'category' => 'required|string|in:GENERAL,TECHNICAL,BILLING,SECURITY',
            'message' => 'required|string',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:10240',
        ]);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('support_attachments', 'public');
        }

        Ticket::create([
            'user_id' => Auth::id(),
            'subject' => $request->subject,
            'category' => $request->category,
            'message' => $request->message,
            'attachment' => $attachmentPath,
            'status' => 'OPEN'
        ]);

        return back()->with('success', 'Your support ticket has been created. An agent will respond shortly.');
    }
}
