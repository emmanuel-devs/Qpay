@extends('layouts.admin')

@section('title', 'Dashboard')
@section('admin_title', 'SYSTEM HOME')

@section('content')
    <style>
        .admin-stat-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.5rem;
            margin-bottom: 3rem;
        }

        .admin-main-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 1.5rem;
        }

        .quick-stat {
            background: #0a0a0a;
            border: 1px solid #222;
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .quick-stat .label {
            font-size: 0.65rem;
            color: #666;
            font-family: 'JetBrains Mono', monospace;
            letter-spacing: 1px;
            font-weight: bold;
        }

        .quick-stat .value {
            font-size: 1.75rem;
            font-weight: 800;
            color: #fff;
        }

        .activity-card {
            background: #0a0a0a;
            border: 1px solid #222;
            padding: 2rem;
        }

        .activity-card h3 {
            font-size: 1rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
            color: #fff;
        }

        .admin-table {
            width: 100%;
            border-collapse: collapse;
        }

        .admin-table th {
            text-align: left;
            font-size: 0.65rem;
            color: #444;
            padding: 1rem;
            border-bottom: 2px solid #1a1a1a;
            font-family: 'JetBrains Mono', monospace;
        }

        .admin-table td {
            padding: 1rem;
            font-size: 0.85rem;
            border-bottom: 1px solid #111;
            color: #eee;
        }

        .tx-type {
            font-size: 0.6rem;
            padding: 0.2rem 0.5rem;
            border-radius: 2px;
            font-family: 'JetBrains Mono', monospace;
        }

        .tx-credit { background: rgba(0, 255, 157, 0.1); color: #00ff9d; }
        .tx-debit { background: rgba(255, 62, 62, 0.1); color: #ff3e3e; }

        @media (max-width: 1200px) {
            .admin-stat-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 992px) {
            .admin-main-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            .admin-stat-grid {
                grid-template-columns: 1fr;
            }
            .admin-table th:nth-child(2), 
            .admin-table td:nth-child(2),
            .admin-table th:nth-child(4),
            .admin-table td:nth-child(4) {
                display: none;
            }
        }
    </style>

    <div class="admin-stat-grid">
        <div class="quick-stat" style="border-top: 4px solid var(--admin-primary);">
            <span class="label">TOTAL USERS</span>
            <span class="value">{{ number_format($stats['total_users']) }}</span>
            <div class="mono" style="font-size: 0.6rem; color: #00ff9d;">+ ACTIVE_SESSIONS</div>
        </div>
        <div class="quick-stat" style="border-top: 4px solid #ffcc00;">
            <span class="label">PENDING VERIFICATION</span>
            <span class="value">{{ number_format($stats['pending_verifications']) }}</span>
            <div class="mono" style="font-size: 0.6rem; color: #ffcc00;">AWAITING_APPROVAL</div>
        </div>
        <div class="quick-stat" style="border-top: 4px solid #0055ff;">
            <span class="label">TOTAL TRANSACTIONS</span>
            <span class="value">{{ number_format($stats['total_transactions']) }}</span>
            <div class="mono" style="font-size: 0.6rem; color: #0055ff;">SYSTEM_VOLUME</div>
        </div>
        <div class="quick-stat" style="border-top: 4px solid #7c3aed;">
            <span class="label">TOTAL VOLUME</span>
            <span class="value">${{ number_format($stats['total_volume'], 2) }}</span>
            <div class="mono" style="font-size: 0.6rem; color: #7c3aed;">CURRENCY_CIRCULATION</div>
        </div>
    </div>

    <div class="admin-main-grid">
        <div class="activity-card">
            <h3><i class="fa-solid fa-clock-rotate-left"></i> RECENT TRANSACTION MONITOR</h3>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>USER</th>
                        <th>REFERENCE</th>
                        <th>TYPE</th>
                        <th>AMOUNT</th>
                        <th>STATUS</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($stats['recent_transactions'] as $tx)
                    <tr>
                        <td>
                            <div style="font-weight: 600;">{{ $tx->user->name }}</div>
                            <div class="mono" style="font-size: 0.65rem; color: #999;">{{ $tx->user->email }}</div>
                        </td>
                        <td class="mono" style="font-size: 0.7rem;">{{ $tx->reference }}</td>
                        <td>
                            <span class="tx-type {{ $tx->type == 'CREDIT' ? 'tx-credit' : 'tx-debit' }}">
                                {{ $tx->type }}
                            </span>
                        </td>
                        <td class="mono" style="font-weight: bold; color: {{ $tx->type == 'CREDIT' ? '#008672' : '#c53030' }}">
                            {{ $tx->type == 'CREDIT' ? '+' : '-' }}${{ number_format($tx->amount, 2) }}
                        </td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 5px; font-size: 0.7rem; color: #008672;">
                                <i class="fa-solid fa-circle-check"></i> {{ $tx->status }}
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div style="margin-top: 2rem; text-align: center;">
                <a href="{{ route('admin.transactions') }}" class="mono" style="color: var(--admin-primary); text-decoration: none; font-size: 0.7rem; font-weight: bold;">
                    [ ACCESS FINANCIAL ARCHIVES ]
                </a>
            </div>
        </div>

        <div style="display: flex; flex-direction: column; gap: 1.5rem;">
            <div class="activity-card">
                <h3><i class="fa-solid fa-user-plus"></i> NEW RECRUITS</h3>
                <div style="display: flex; flex-direction: column; gap: 1.25rem;">
                    @foreach($stats['recent_users'] as $user)
                    <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #f5f5f5; padding-bottom: 0.75rem;">
                        <div>
                            <div style="font-size: 0.85rem; font-weight: 600;">{{ $user->name }}</div>
                            <div class="mono" style="font-size: 0.65rem; color: #999;">{{ $user->created_at->diffForHumans() }}</div>
                        </div>
                        <a href="{{ route('admin.users') }}" style="color: var(--admin-primary); font-size: 0.8rem;"><i class="fa-solid fa-chevron-right"></i></a>
                    </div>
                    @endforeach
                </div>
                <div style="margin-top: 1.5rem;">
                    <a href="{{ route('admin.users') }}" class="cyber-btn" style="width: 100%; justify-content: center; font-size: 0.7rem; padding: 0.75rem;">VIEW REGISTRY</a>
                </div>
            </div>

            <div class="activity-card" style="background: var(--admin-primary); color: white; border: none;">
                <h3 style="color: white; margin-bottom: 1rem;"><i class="fa-solid fa-shield-halved"></i> SYSTEM STABILITY</h3>
                <div style="font-size: 2.5rem; font-weight: 800; margin-bottom: 0.5rem;">99.9%</div>
                <div class="mono" style="font-size: 0.65rem; opacity: 0.8;">ALL SYSTEMS NOMINAL</div>
                <div style="margin-top: 1.5rem; height: 4px; background: rgba(255,255,255,0.2); position: relative;">
                    <div style="position: absolute; left: 0; top: 0; height: 100%; width: 99.9%; background: #fff;"></div>
                </div>
            </div>
        </div>
    </div>
@endsection
