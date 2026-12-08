@extends('layouts.admin')

@section('title', 'Virtual Cards')
@section('admin_title', 'CARDS CONTROL')

@section('content')
    <style>
        .card-management-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 2rem;
        }

        @media (max-width: 1024px) {
            .card-management-grid {
                grid-template-columns: 1fr;
            }
        }

        .issue-card-form input, .issue-card-form select {
            width: 100%;
            padding: 1rem;
            background: #111;
            border: 1px solid #222;
            color: #fff;
            margin-bottom: 1.5rem;
            outline: none;
        }

        .issue-card-form label {
            display: block;
            margin-bottom: 0.5rem;
            font-size: 0.7rem;
            color: #666;
            font-family: 'JetBrains Mono', monospace;
        }

        .status-pill {
            font-size: 0.6rem;
            padding: 0.2rem 0.5rem;
            border-radius: 2px;
            font-weight: bold;
        }

        .status-active { background: rgba(0, 255, 157, 0.1); color: #00ff9d; }
        .status-blocked { background: rgba(255, 62, 62, 0.1); color: #ff3e3e; }
    </style>

    <div class="card-management-grid">
        <div class="admin-card">
            <h3 style="margin-bottom: 2.5rem;">GLOBAL CARD REGISTRY</h3>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>OWNER</th>
                        <th>CARD_DETAILS</th>
                        <th>STATUS</th>
                        <th style="text-align: right;">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cards as $card)
                    <tr>
                        <td>
                            <div style="font-weight: 600;">{{ $card->user->name }}</div>
                            <div class="mono" style="font-size: 0.65rem; color: #555;">{{ $card->user->email }}</div>
                        </td>
                        <td>
                            <div class="mono" style="font-size: 0.85rem; color: var(--admin-primary);">{{ $card->card_number }}</div>
                            <div style="display: flex; gap: 1rem; margin-top: 5px;">
                                <span class="mono" style="font-size: 0.65rem; color: #666;">TYPE: {{ $card->type }}</span>
                                <span class="mono" style="font-size: 0.65rem; color: #666;">EXP: {{ $card->expiry }}</span>
                                <span class="mono" style="font-size: 0.65rem; color: #666;">CVV: {{ $card->cvv }}</span>
                            </div>
                        </td>
                        <td>
                            <span class="status-pill {{ $card->status === 'ACTIVE' ? 'status-active' : 'status-blocked' }}">
                                {{ $card->status }}
                            </span>
                        </td>
                        <td style="text-align: right;">
                            <div style="display: flex; justify-content: flex-end; gap: 0.5rem;">
                                <form action="{{ route('admin.cards.toggle', $card) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="action-btn" title="{{ $card->status === 'ACTIVE' ? 'Block Card' : 'Activate Card' }}">
                                        <i class="fa-solid {{ $card->status === 'ACTIVE' ? 'fa-lock' : 'fa-lock-open' }}"></i>
                                    </button>
                                </form>
                                <form action="{{ route('admin.cards.delete', $card) }}" method="POST" onsubmit="return confirm('PERMANENTLY DELETE THIS CARD?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="action-btn" style="color: #ff3e3e; border-color: #331111;">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div style="margin-top: 2rem;">
                {{ $cards->links() }}
            </div>
        </div>

        <div class="admin-card">
            <h3 style="margin-bottom: 2rem;"><i class="fa-solid fa-plus-circle"></i> ISSUE_NEW_CARD</h3>
            <form action="{{ route('admin.cards.issue') }}" method="POST" class="issue-card-form">
                @csrf
                <div class="input-group">
                    <label>SELECT CARD OWNER</label>
                    <select name="user_id" required>
                        <option value="" disabled selected>Choose a user...</option>
                        @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="input-group">
                    <label>CARD LABEL</label>
                    <input type="text" name="card_name" placeholder="e.g. Shopping Card, Travel Card" required>
                </div>
                <div class="input-group">
                    <label>PROVIDER TYPE</label>
                    <select name="type" required>
                        <option value="VISA">VISA PLATINUM</option>
                        <option value="MASTERCARD">MASTERCARD GOLD</option>
                    </select>
                </div>
                <button type="submit" class="cyber-btn" style="width: 100%; justify-content: center; padding: 1.25rem; background: var(--admin-primary); color: white;">
                    GENERATE VIRTUAL CARD
                </button>
            </form>
            
            <div style="margin-top: 3rem; padding: 1.5rem; background: #050505; border-left: 3px solid var(--admin-primary);">
                <div class="mono" style="font-size: 0.65rem; color: #666; margin-bottom: 10px;">[ SYSTEM_ALERT ]</div>
                <p style="font-size: 0.75rem; color: #888; line-height: 1.5;">New cards are issued with a default $5,000 monthly limit and 3-year expiration period.</p>
            </div>
        </div>
    </div>
@endsection
