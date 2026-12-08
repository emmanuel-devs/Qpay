@extends('layouts.admin')

@section('title', 'Help Chats')
@section('admin_title', 'SUPPORT CENTER')

@section('content')
    <div style="display: grid; grid-template-columns: 1fr; gap: 2rem;">
        <div class="admin-card">
            <h3 style="margin-bottom: 2rem;">SUPPORT TICKETS</h3>
            <table>
                <thead>
                    <tr>
                        <th>USER</th>
                        <th>SUBJECT / CATEGORY</th>
                        <th>MESSAGE</th>
                        <th>STATUS</th>
                        <th style="text-align: right;">ACTION</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tickets as $ticket)
                    <tr>
                        <td>
                            <div style="font-weight: bold;">{{ $ticket->user->name }}</div>
                            <div class="mono" style="font-size: 0.7rem; color: var(--text-dim);">{{ $ticket->user->email }}</div>
                        </td>
                        <td>
                            <div style="font-weight: bold;">{{ $ticket->subject }}</div>
                            <span class="mono" style="font-size: 0.6rem; color: {{ 
                                $ticket->category === 'SECURITY' ? '#ff3e3e' : 
                                ($ticket->category === 'BILLING' ? '#00d2ff' : 
                                ($ticket->category === 'TECHNICAL' ? '#ffcc00' : '#00ff9d')) 
                            }};">
                                [{{ $ticket->category }}]
                            </span>
                        </td>
                        <td style="max-width: 300px;">
                            <div style="font-size: 0.8rem; line-height: 1.4;">{{ $ticket->message }}</div>
                            @if($ticket->attachment)
                                <div style="margin-top: 1rem;">
                                    <a href="{{ asset('storage/' . $ticket->attachment) }}" target="_blank" class="mono" style="font-size: 0.65rem; color: var(--admin-primary); text-decoration: none;">
                                        <i class="fa-solid fa-paperclip" style="margin-right: 5px;"></i> VIEW_DOCUMENT
                                    </a>
                                </div>
                            @endif
                        </td>
                        <td>
                            <span class="mono" style="font-size: 0.7rem; color: {{ $ticket->status === 'OPEN' ? '#ffcc00' : ($ticket->status === 'RESOLVED' ? '#00ff9d' : '#fff') }}">
                                [{{ $ticket->status }}]
                            </span>
                        </td>
                        <td style="text-align: right;">
                            <div style="display: flex; gap: 10px; justify-content: flex-end;">
                                <button onclick="document.getElementById('replyModal-{{ $ticket->id }}').style.display='flex'" class="action-btn" title="Reply"><i class="fa-solid fa-reply"></i></button>
                                @if($ticket->status !== 'RESOLVED')
                                    <form action="{{ route('admin.support.resolve', $ticket) }}" method="POST">
                                        @csrf
                                        <button class="action-btn" style="color: #00ff9d; border-color: #00ff9d;" title="Resolve"><i class="fa-solid fa-check-double"></i></button>
                                    </form>
                                @endif
                            </div>

                            <!-- Reply Modal -->
                            <div id="replyModal-{{ $ticket->id }}" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.9); z-index: 1000; align-items: center; justify-content: center; backdrop-filter: blur(10px); text-align: left;">
                                <div class="admin-card" style="width: 100%; max-width: 500px; position: relative; border-color: var(--admin-primary);">
                                    <button onclick="document.getElementById('replyModal-{{ $ticket->id }}').style.display='none'" style="position: absolute; top: 1.5rem; right: 1.5rem; background: none; border: none; color: #666; cursor: pointer; font-size: 1.5rem;">&times;</button>
                                    <h3 style="margin-bottom: 2rem;">REPLY TO TICKET #{{ str_pad($ticket->id, 5, '0', STR_PAD_LEFT) }}</h3>
                                    
                                    <div style="margin-bottom: 1.5rem; padding: 1rem; background: #000; border: 1px solid #222; font-size: 0.85rem;">
                                        <strong>User Message:</strong><br>
                                        {{ $ticket->message }}
                                        @if($ticket->attachment)
                                            <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid #111;">
                                                <a href="{{ asset('storage/' . $ticket->attachment) }}" target="_blank" style="color: var(--admin-primary); text-decoration: none; font-size: 0.75rem;">
                                                    <i class="fa-solid fa-paperclip"></i> View User Attachment
                                                </a>
                                            </div>
                                        @endif
                                    </div>

                                    <form action="{{ route('admin.support.reply', $ticket) }}" method="POST">
                                        @csrf
                                        <textarea name="reply" rows="4" placeholder="Type your response here..." style="width: 100%; padding: 1rem; background: #000; border: 1px solid #333; color: #fff; font-family: 'JetBrains Mono', monospace; margin-bottom: 1.5rem;"></textarea>
                                        <button type="submit" class="cyber-btn" style="width: 100%; justify-content: center; background: var(--admin-primary); color: #000;">SEND REPLY</button>
                                    </form>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div style="margin-top: 2rem;">
                {{ $tickets->links() }}
            </div>
        </div>
    </div>
@endsection
