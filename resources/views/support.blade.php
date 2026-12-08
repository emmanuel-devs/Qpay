@extends('layouts.dashboard')

@section('title', 'Support')
@section('page_title', 'HELP & CHAT')

@section('content')
    <style>
        .support-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 2rem;
        }

        @media (max-width: 1024px) {
            .support-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div style="display: flex; flex-direction: column; gap: 3rem;">
        <!-- Help & Info Section -->
        <div class="stat-card">
            <h3 style="margin-bottom: 2rem;"><i class="fa-solid fa-headset" style="color: var(--primary); margin-right: 15px;"></i> GET IN TOUCH</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
                <div style="display: flex; align-items: center; gap: 1.5rem; padding: 1.5rem; background: var(--bg-black); border: 1px solid var(--border);">
                    <i class="fa-solid fa-envelope" style="color: var(--primary); font-size: 1.5rem;"></i>
                    <div>
                        <div class="mono" style="font-size: 0.6rem; color: var(--text-dim); margin-bottom: 0.25rem;">EMAIL SUPPORT</div>
                        <div class="mono" style="font-size: 1rem; color: #fff;">support@qpay.com</div>
                    </div>
                </div>
                <div style="display: flex; align-items: center; gap: 1.5rem; padding: 1.5rem; background: var(--bg-black); border: 1px solid var(--border);">
                    <i class="fa-solid fa-phone" style="color: var(--primary); font-size: 1.5rem;"></i>
                    <div>
                        <div class="mono" style="font-size: 0.6rem; color: var(--text-dim); margin-bottom: 0.25rem;">24/7 HOTLINE</div>
                        <div class="mono" style="font-size: 1rem; color: #fff;">+1 (800) QPAY-CORE</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Create Ticket Section -->
        <div class="stat-card">
            <h3 style="margin-bottom: 2rem;"><i class="fa-solid fa-paper-plane" style="color: var(--primary); margin-right: 15px;"></i> SUBMIT A NEW HELP REQUEST</h3>
            <form action="{{ route('support.ticket') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem; margin-bottom: 2rem;">
                    <div>
                        <label class="mono" style="display: block; font-size: 0.7rem; color: var(--text-dim); margin-bottom: 0.75rem;">WHAT IS THE ISSUE?</label>
                        <input type="text" name="subject" placeholder="Enter a brief title..." style="width: 100%; padding: 1.25rem; background: var(--bg-black); border: 1px solid var(--border); color: #fff; outline: none; font-family: 'JetBrains Mono', monospace;" required>
                    </div>
                    <div>
                        <label class="mono" style="display: block; font-size: 0.7rem; color: var(--text-dim); margin-bottom: 0.75rem;">SELECT CATEGORY</label>
                        <select name="category" style="width: 100%; padding: 1.25rem; background: var(--bg-black); border: 1px solid var(--border); color: #fff; outline: none; font-family: 'JetBrains Mono', monospace;" required>
                            <option value="GENERAL">GENERAL HELP</option>
                            <option value="TECHNICAL">TECHNICAL ISSUE</option>
                            <option value="BILLING">BILLING & PAYMENTS</option>
                            <option value="SECURITY">ACCOUNT SECURITY</option>
                        </select>
                    </div>
                </div>

                <div style="margin-bottom: 2rem;">
                    <label class="mono" style="display: block; font-size: 0.7rem; color: var(--text-dim); margin-bottom: 0.75rem;">TELL US MORE</label>
                    <textarea name="message" rows="6" placeholder="Please describe your problem in detail so we can help you faster..." style="width: 100%; padding: 1.25rem; background: var(--bg-black); border: 1px solid var(--border); color: #fff; outline: none; font-family: 'JetBrains Mono', monospace; resize: none;" required></textarea>
                </div>

                <div style="margin-bottom: 2.5rem;">
                    <label class="mono" style="display: block; font-size: 0.7rem; color: var(--text-dim); margin-bottom: 0.75rem;">ATTACH IMAGE OR DOCUMENT (OPTIONAL)</label>
                    <input type="file" name="attachment" style="width: 100%; padding: 1.25rem; background: var(--bg-black); border: 1px dashed var(--border); color: #444; font-family: 'JetBrains Mono', monospace;">
                    <p class="mono" style="font-size: 0.55rem; color: #444; margin-top: 5px;">[ MAX_SIZE: 10MB | FORMATS: JPG, PNG, PDF, DOCX ]</p>
                </div>

                <button type="submit" class="cyber-btn" style="width: 100%; justify-content: center; padding: 1.5rem; background: var(--primary); color: black;">
                    SUBMIT REQUEST
                </button>
            </form>
        </div>

        <!-- History Section -->
        <div class="stat-card">
            <h3 style="margin-bottom: 2rem;"><i class="fa-solid fa-clock-rotate-left" style="color: var(--primary); margin-right: 15px;"></i> YOUR RECENT REQUESTS</h3>
            @if($tickets->count() > 0)
                <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                    @foreach($tickets as $ticket)
                        <div style="padding: 2rem; background: #050505; border: 1px solid #111;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                                <div style="display: flex; align-items: center; gap: 15px;">
                                    <span class="mono" style="font-size: 0.8rem; color: var(--primary);">#{{ str_pad($ticket->id, 5, '0', STR_PAD_LEFT) }}</span>
                                    <span class="mono" style="font-size: 0.7rem; background: #111; padding: 0.3rem 0.6rem; border: 1px solid #222;">
                                        {{ $ticket->category }}
                                    </span>
                                </div>
                                <span class="mono" style="font-size: 0.6rem; padding: 0.4rem 0.8rem; background: {{ $ticket->status === 'OPEN' ? '#ffcc0022' : '#00ff9d22' }}; color: {{ $ticket->status === 'OPEN' ? '#ffcc00' : '#00ff9d' }}; border: 1px solid {{ $ticket->status === 'OPEN' ? '#ffcc0044' : '#00ff9d44' }};">
                                    [{{ $ticket->status }}]
                                </span>
                            </div>
                            <div style="font-size: 1.1rem; font-weight: bold; margin-bottom: 0.75rem; color: #fff;">{{ $ticket->subject }}</div>
                            <div style="font-size: 0.9rem; color: var(--text-dim); line-height: 1.6; margin-bottom: 1.5rem;">{{ $ticket->message }}</div>
                            
                            @if($ticket->attachment)
                                <div style="margin-bottom: 1.5rem;">
                                    <a href="{{ asset('storage/' . $ticket->attachment) }}" target="_blank" class="mono" style="font-size: 0.7rem; color: var(--primary); text-decoration: none; display: inline-flex; align-items: center; gap: 8px; padding: 0.5rem 1rem; background: #111; border: 1px solid #222;">
                                        <i class="fa-solid fa-paperclip"></i> VIEW_ATTACHMENT
                                    </a>
                                </div>
                            @endif
                            
                            @if($ticket->admin_reply)
                                <div style="margin-top: 2rem; padding: 1.5rem; background: var(--bg-black); border-left: 3px solid var(--primary);">
                                    <div class="mono" style="font-size: 0.6rem; color: var(--primary); margin-bottom: 0.75rem;">[ OFFICIAL SUPPORT RESPONSE ]</div>
                                    <div style="font-size: 0.9rem; color: #fff; line-height: 1.6;">{{ $ticket->admin_reply }}</div>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <div style="text-align: center; padding: 5rem 2rem; border: 1px dashed #222;">
                    <i class="fa-solid fa-inbox" style="font-size: 3rem; color: #111; margin-bottom: 1.5rem;"></i>
                    <p class="mono" style="color: #444; font-size: 0.8rem; margin: 0;">[ NO ACTIVE SUPPORT REQUESTS FOUND ]</p>
                </div>
            @endif
        </div>
    </div>
@endsection
