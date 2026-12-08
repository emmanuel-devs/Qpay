@extends('layouts.dashboard')

@section('title', 'Dashboard')
@section('page_title', 'DASHBOARD')

@section('content')
    <style>
        .hero-section {
            background: linear-gradient(135deg, #0a0a0a 0%, #111 100%);
            border: 1px solid var(--border);
            padding: 3rem;
            margin-bottom: 3rem;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, var(--primary-dim) 0%, transparent 70%);
            opacity: 0.3;
            pointer-events: none;
        }

        .balance-label {
            font-family: 'JetBrains Mono', monospace;
            color: var(--text-dim);
            font-size: 0.8rem;
            letter-spacing: 2px;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .balance-amount {
            font-size: 4rem;
            font-weight: 800;
            color: #fff;
            letter-spacing: -2px;
            text-shadow: 0 0 30px var(--primary-dim);
        }

        .quick-action-card {
            background: var(--bg-surface);
            border: 1px solid var(--border);
            padding: 2rem;
            transition: 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
            color: inherit;
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .quick-action-card:hover {
            border-color: var(--primary);
            transform: translateY(-5px);
            background: linear-gradient(180deg, var(--bg-surface) 0%, var(--primary-dim) 100%);
        }

        .quick-action-card i {
            font-size: 2rem;
            color: var(--primary);
        }

        .data-table tr {
            transition: 0.3s;
        }

        .data-table tr:hover {
            background: rgba(255, 255, 255, 0.02);
        }

        .status-pill {
            padding: 0.25rem 0.75rem;
            font-size: 0.65rem;
            border-radius: 2px;
            font-family: 'JetBrains Mono', monospace;
            text-transform: uppercase;
        }

        .status-done { background: rgba(0, 255, 157, 0.1); color: #00ff9d; border: 1px solid #00ff9d; }
        .status-pending { background: rgba(255, 204, 0, 0.1); color: #ffcc00; border: 1px solid #ffcc00; }

        .chart-sim {
            height: 100px;
            display: flex;
            align-items: flex-end;
            gap: 8px;
            margin-top: 2rem;
        }

        .chart-bar {
            flex: 1;
            background: var(--primary-dim);
            border-top: 1px solid var(--primary);
            transition: 0.6s ease;
        }

        @media (max-width: 1024px) {
            .hero-section { padding: 1.5rem; margin-bottom: 1.5rem; }
            .balance-amount { font-size: 2.5rem; letter-spacing: -1px; }
            .chart-sim { display: none; }
            
            .stat-card { padding: 1.5rem; }
            
            .data-table th:nth-child(2), .data-table td:nth-child(2) {
                display: none;
            }
        }

        @media (max-width: 480px) {
            .balance-amount { font-size: 2rem; }
        }
    </style>

    <!-- Hero Balance Section -->
    <div class="hero-section">
        <div style="display: flex; flex-direction: column; gap: 2.5rem; align-items: flex-start;">
            <div>
                <div class="balance-label">
                    <span style="width: 8px; height: 8px; background: var(--primary); display: inline-block;"></span>
                    MY BALANCE
                </div>
                <div class="balance-amount">${{ number_format(Auth::user()->balance ?? 0, 2) }}</div>
                <div class="mono" style="font-size: 0.7rem; color: #00ff9d;">
                    <i class="fa-solid fa-caret-up"></i> +${{ number_format($monthlyEarnings, 2) }} MONEY IN THIS MONTH
                </div>
                <div class="mono" style="font-size: 0.7rem; color: var(--text-dim);">
                    ACCOUNT STATUS: <span style="color: #fff;">ACTIVE</span>
                </div>
            </div>

            <div>
                <div class="mono" style="font-size: 0.7rem; color: var(--text-dim); margin-bottom: 1rem;">VERIFY ME</div>
                @if(Auth::user()->is_verified)
                    <div class="status-pill status-done" style="display: inline-block; font-size: 0.8rem; padding: 0.5rem 1rem;">
                        <i class="fa-solid fa-circle-check"></i> VERIFIED
                    </div>
                @else
                    <div class="status-pill status-pending" style="display: inline-block; font-size: 0.8rem; padding: 0.5rem 1rem;">
                        <i class="fa-solid fa-clock"></i> CHECKING MY ID
                    </div>
                @endif
            </div>
        </div>

        <div class="chart-sim">
            @foreach($chartData as $height)
                <div class="chart-bar" style="height: {{ max(10, $height) }}%;"></div>
            @endforeach
        </div>
    </div>

    <!-- Stats Row Grid -->
    <div class="grid-dashboard">
        <!-- Card 1 -->
        <div class="stat-card">
            <div class="mono" style="font-size: 0.6rem; color: var(--text-dim); margin-bottom: 0.5rem;">TOTAL MONEY IN (THIS MONTH)</div>
            <div style="font-size: 2rem; color: #00ff9d; font-weight: bold;">+${{ number_format($monthlyEarnings, 2) }}</div>
        </div>
        <!-- Card 2 -->
        <div class="stat-card">
            <div class="mono" style="font-size: 0.6rem; color: var(--text-dim); margin-bottom: 0.5rem;">ACCOUNT LEVEL</div>
            <div style="font-size: 2rem; color: #fff; font-weight: bold;">PREMIUM</div>
        </div>
        <!-- Card 3 -->
        <div class="stat-card">
            <div class="mono" style="font-size: 0.6rem; color: var(--text-dim); margin-bottom: 0.5rem;">VERIFY STATUS</div>
            <div style="font-size: 2rem; color: {{ Auth::user()->is_verified ? '#00ff9d' : '#ffcc00' }}; font-weight: bold;">
                {{ Auth::user()->is_verified ? 'VERIFIED' : 'PENDING' }}
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid-main-content">
        <!-- Left: Latest Payments -->
        <div class="stat-card" style="height: fit-content;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2.5rem;">
                <h3 style="margin: 0; font-size: 1.25rem;">LATEST PAYMENTS</h3>
                <a href="{{ route('transactions') }}" class="mono" style="font-size: 0.7rem; color: var(--primary); text-decoration: none;">[ SEE ALL ]</a>
            </div>
            <table class="data-table" style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="text-align: left; border-bottom: 1px solid var(--border);">
                        <th class="mono" style="padding: 1rem; color: var(--text-dim); font-size: 0.7rem;">DATE</th>
                        <th class="mono" style="padding: 1rem; color: var(--text-dim); font-size: 0.7rem;">WHO AND WHY</th>
                        <th class="mono" style="padding: 1rem; color: var(--text-dim); font-size: 0.7rem;">STATUS</th>
                        <th class="mono" style="padding: 1rem; color: var(--text-dim); font-size: 0.7rem; text-align: right;">AMOUNT</th>
                    </tr>
                </thead>
                <tbody class="mono" style="font-size: 0.85rem;">
                    @forelse($recentTransactions as $transaction)
                        <tr style="border-bottom: 1px solid var(--border);">
                            <td style="padding: 1.5rem 1rem;">{{ $transaction->created_at->format('Y.m.d H:i') }}</td>
                            <td style="padding: 1.5rem 1rem;">{{ $transaction->description }}</td>
                            <td style="padding: 1.5rem 1rem;">
                                <span class="status-pill status-done">DONE</span>
                            </td>
                            <td style="padding: 1.5rem 1rem; text-align: right; color: {{ $transaction->type === 'DEBIT' ? '#ff3e3e' : '#00ff9d' }};">
                                {{ $transaction->type === 'DEBIT' ? '-' : '+' }}${{ number_format($transaction->amount, 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="padding: 5rem; text-align: center; color: var(--text-dim);">
                                <i class="fa-solid fa-receipt" style="font-size: 2rem; display: block; margin-bottom: 1rem; opacity: 0.2;"></i>
                                [ NO PAYMENTS FOUND IN RECENT LOGS ]
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Right: Actions & Help -->
        <div style="display: flex; flex-direction: column; gap: 2rem;">
            <!-- Quick Actions -->
            <div class="stat-card">
                <h3 style="margin-bottom: 2rem; font-size: 1.1rem;">QUICK ACTIONS</h3>
                <div style="display: flex; flex-direction: column; gap: 1rem;">
                    <a href="{{ route('transfer') }}" class="cyber-btn" style="justify-content: center; padding: 1rem; font-size: 0.8rem;">
                        <i class="fa-solid fa-paper-plane" style="margin-right: 10px;"></i> SEND MONEY
                    </a>
                    <a href="{{ route('wire') }}" class="cyber-btn" style="justify-content: center; padding: 1rem; font-size: 0.8rem;">
                        <i class="fa-solid fa-globe" style="margin-right: 10px;"></i> SEND WORLDWIDE
                    </a>
                    <a href="{{ route('kyc') }}" class="cyber-btn" style="justify-content: center; padding: 1rem; font-size: 0.8rem;">
                        <i class="fa-solid fa-id-card-clip" style="margin-right: 10px;"></i> PROVE WHO I AM
                    </a>
                    <a href="{{ route('loans') }}" class="cyber-btn" style="justify-content: center; padding: 1rem; font-size: 0.8rem;">
                        <i class="fa-solid fa-hand-holding-dollar" style="margin-right: 10px;"></i> GET A LOAN
                    </a>
                </div>
            </div>

            <!-- Get Help -->
            <div class="stat-card" style="border-color: var(--primary-dim); background: var(--primary-dim);">
                <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem;">
                    <i class="fa-solid fa-headset" style="font-size: 1.5rem; color: var(--primary);"></i>
                    <h3 style="margin: 0; font-size: 1.1rem;">GET HELP</h3>
                </div>
                <p style="font-size: 0.8rem; color: var(--text-dim); line-height: 1.5; margin-bottom: 1.5rem;">
                    Need help with a transfer or something else? Our team is ready to talk.
                </p>
                <a href="{{ route('support') }}" class="cyber-btn" style="width: 100%; justify-content: center; background: var(--primary); color: var(--bg-black); padding: 1rem; font-size: 0.8rem;">
                    OPEN SUPPORT CHAT
                </a>
            </div>
        </div>
    </div>
@endsection
