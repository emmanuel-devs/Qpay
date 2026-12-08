@extends('layouts.dashboard')

@section('title', 'Ledger')
@section('page_title', 'MY TRANSACTIONS')

@section('content')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=JetBrains+Mono:wght@400;700&display=swap');

        :root {
            --neon-glow: 0 0 30px rgba(0, 255, 157, 0.15);
            --neon-border: rgba(255, 255, 255, 0.2);
            --text-bright: #ffffff;
            --text-muted: #888888;
        }

        @media print {
            .sidebar, .top-bar, .cyber-btn, form, .hamburger, .no-print, .custom-pagination, .timeline-container, .stat-grid-premium, .terminal-header { display: none !important; }
        }

        .terminal-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 3rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            padding-bottom: 2rem;
        }

        .terminal-header h1 {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 2.5rem;
            margin: 0;
            line-height: 1;
            letter-spacing: -1px;
            color: var(--text-bright);
        }

        .stat-grid-premium {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }

        .stat-panel {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--neon-border);
            padding: 1.5rem 2rem;
            border-radius: 4px;
            min-width: 0;
        }

        .stat-panel .label {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.65rem;
            color: var(--text-muted);
            letter-spacing: 2px;
            margin-bottom: 0.75rem;
            display: block;
        }

        .stat-panel .value {
            font-family: 'Syne', sans-serif;
            font-size: 1.6rem;
            font-weight: 800;
            color: var(--text-bright);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            display: block;
        }

        .control-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 3rem;
            background: rgba(255, 255, 255, 0.05);
            padding: 1.25rem 2rem;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 4px;
        }

        .timeline-container {
            position: relative;
            padding-left: 2.5rem;
        }

        .timeline-container::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 2px;
            background: var(--primary);
            box-shadow: 0 0 10px var(--primary);
        }

        .transaction-item {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.05);
            margin-bottom: 1rem;
            padding: 1.25rem 2rem;
            display: grid;
            grid-template-columns: 80px 1fr auto 180px;
            align-items: center;
            gap: 2rem;
            position: relative;
            border-radius: 4px;
        }

        .transaction-item::before {
            content: '';
            position: absolute;
            left: -2.85rem;
            top: 50%;
            width: 10px;
            height: 10px;
            background: #000;
            border: 2px solid var(--primary);
            border-radius: 50%;
            transform: translateY(-50%);
            z-index: 2;
        }

        .tx-date { text-align: center; }
        .tx-date .day { font-size: 1.25rem; font-weight: 800; color: #fff; line-height: 1; font-family: 'Syne', sans-serif; }
        .tx-date .month { font-size: 0.65rem; color: #888; text-transform: uppercase; font-family: 'JetBrains Mono', monospace; display: block; margin-top: 2px; }
        .tx-date .year { font-size: 0.55rem; color: #444; font-family: 'JetBrains Mono', monospace; display: block; margin-top: 1px; border-top: 1px solid #222; padding-top: 1px; }

        .tx-info h4 { margin: 0 0 0.25rem 0; font-size: 1rem; color: #fff; font-weight: 700; }
        .tx-info p { margin: 0; font-size: 0.7rem; color: #555; font-family: 'JetBrains Mono', monospace; }

        .tx-amount {
            font-family: 'JetBrains Mono', monospace;
            font-size: 1.2rem;
            font-weight: 800;
            text-align: right;
        }

        .status-badge {
            padding: 0.4rem 0.8rem;
            font-size: 0.6rem;
            font-family: 'JetBrains Mono', monospace;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #fff;
            border-radius: 2px;
        }

        .custom-pagination {
            margin-top: 5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid rgba(255,255,255,0.05);
            padding-top: 2.5rem;
            font-family: 'JetBrains Mono', monospace;
        }

        .pag-info { font-size: 0.7rem; color: #444; letter-spacing: 2px; text-transform: uppercase; }
        .pag-links { display: flex; align-items: center; gap: 0.5rem; }
        .pag-btn { display: flex; align-items: center; justify-content: center; width: 40px; height: 40px; background: rgba(255,255,255,0.02); border: 1px solid #222; color: #666; text-decoration: none; font-size: 0.8rem; transition: 0.3s; }
        .pag-btn:hover:not(.disabled) { border-color: var(--primary); color: #fff; }
        .pag-btn.active { background: rgba(0, 255, 157, 0.1); border-color: var(--primary); color: var(--primary); font-weight: bold; }
        .pag-btn.disabled { opacity: 0.2; cursor: not-allowed; }

        @media (max-width: 1100px) {
            .stat-panel .value { font-size: 1.4rem; }
            .custom-pagination { flex-direction: column; gap: 1.5rem; text-align: center; }
        }

        @media (max-width: 900px) {
            .transaction-item { grid-template-columns: 1fr; gap: 1rem; padding: 1.5rem; }
            .tx-amount { text-align: left; font-size: 1.4rem; }
            .stat-grid-premium { grid-template-columns: 1fr; }
            .terminal-header { flex-direction: column; align-items: flex-start; gap: 1rem; }
        }
    </style>

    <!-- SCREEN CONTENT -->
    <div class="terminal-header no-print">
        <div>
            <h1>PAYMENT HISTORY</h1>
            <div class="mono" style="color: var(--primary); font-size: 0.8rem; margin-top: 0.5rem; letter-spacing: 2px; font-weight: bold;">
                VIEW AND MANAGE YOUR RECENT ACCOUNT ACTIVITY
            </div>
        </div>
        <div class="no-print">
            <a href="{{ route('transactions.statement', ['start_date' => $startDate, 'end_date' => $endDate]) }}" target="_blank" class="cyber-btn" style="background: #fff; color: #000; border: none; font-weight: bold; padding: 0.8rem 2rem; text-decoration: none; display: inline-block; font-size: 0.75rem;">
                <i class="fa-solid fa-file-pdf" style="margin-right: 10px;"></i> DOWNLOAD STATEMENT
            </a>
        </div>
    </div>

    <div class="stat-grid-premium no-print">
        <div class="stat-panel">
            <span class="label">TOTAL MONEY IN</span>
            <div class="value" style="color: #00ff9d;">+${{ number_format($transactions->where('type', 'CREDIT')->sum('amount'), 2) }}</div>
        </div>
        <div class="stat-panel">
            <span class="label">TOTAL MONEY OUT</span>
            <div class="value" style="color: #ff3e3e;">-${{ number_format($transactions->where('type', 'DEBIT')->sum('amount'), 2) }}</div>
        </div>
        <div class="stat-panel" style="border-color: var(--primary);">
            <span class="label">ACCOUNT BALANCE</span>
            <div class="value" style="color: #ffffff;">${{ number_format(Auth::user()->balance, 2) }}</div>
        </div>
    </div>

    <div class="control-bar no-print">
        <div class="mono" style="font-size: 0.65rem; color: #888; font-weight: bold;">FILTER BY DATE</div>
        <form action="{{ route('transactions') }}" method="GET" style="display: flex; gap: 1.25rem; align-items: center; flex-wrap: wrap;">
            <input type="date" name="start_date" value="{{ $startDate ?? '' }}" style="background: #000; border: 1px solid #333; color: #fff; padding: 0.5rem; font-family: 'JetBrains Mono', monospace; outline: none; font-size: 0.75rem;">
            <div class="mono" style="color: #333;">TO</div>
            <input type="date" name="end_date" value="{{ $endDate ?? '' }}" style="background: #000; border: 1px solid #333; color: #fff; padding: 0.5rem; font-family: 'JetBrains Mono', monospace; outline: none; font-size: 0.75rem;">
            <button type="submit" class="cyber-btn" style="padding: 0.5rem 1.5rem; background: var(--primary); color: #000; font-weight: bold; border: none; font-size: 0.75rem;">SEARCH</button>
            @if(isset($startDate) && ($startDate || $endDate))
                <a href="{{ route('transactions') }}" class="mono" style="color: #ff3e3e; text-decoration: none; font-size: 0.65rem; border-bottom: 1px solid #ff3e3e;">CLEAR</a>
            @endif
        </form>
    </div>

    <div class="timeline-container no-print">
        @forelse($transactions as $tx)
            @php $dt = \Carbon\Carbon::parse($tx->created_at); @endphp
            <div class="transaction-item">
                <div class="tx-date">
                    <div class="day">{{ $dt->format('d') }}</div>
                    <div class="month">{{ $dt->format('M') }}</div>
                    <div class="year">{{ $dt->format('Y') }}</div>
                </div>
                <div class="tx-info">
                    <h4>{{ strtoupper($tx->description) }}</h4>
                    <p>REF: {{ $tx->reference }} // {{ $dt->format('H:i') }}</p>
                </div>
                <div>
                    <span class="status-badge" style="color: {{ $tx->status == 'DONE' ? '#00ff9d' : '#ffcc00' }}; border-color: {{ $tx->status == 'DONE' ? '#00ff9d33' : '#ffcc0033' }};">
                        {{ $tx->status }}
                    </span>
                </div>
                <div class="tx-amount" style="color: {{ $tx->type == 'CREDIT' ? '#00ff9d' : '#fff' }};">
                    {{ $tx->type == 'CREDIT' ? '+' : '-' }}${{ number_format($tx->amount, 2) }}
                </div>
            </div>
        @empty
            <div style="text-align: center; padding: 5rem 0; border: 1px dashed #333;">
                <div class="mono" style="color: #333; font-size: 0.8rem; letter-spacing: 5px;">NO TRANSACTIONS FOUND</div>
            </div>
        @endforelse
    </div>

    @if($transactions->hasPages())
        <div class="custom-pagination no-print">
            <div class="pag-info">
                SHOWING {{ $transactions->firstItem() }}-{{ $transactions->lastItem() }} // TOTAL: {{ $transactions->total() }}
            </div>
            <div class="pag-links">
                @if ($transactions->onFirstPage())
                    <span class="pag-btn disabled"><i class="fa-solid fa-chevron-left"></i></span>
                @else
                    <a href="{{ $transactions->previousPageUrl() }}" class="pag-btn"><i class="fa-solid fa-chevron-left"></i></a>
                @endif
                @foreach ($transactions->getUrlRange(1, $transactions->lastPage()) as $page => $url)
                    @if ($page == $transactions->currentPage())
                        <span class="pag-btn active">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="pag-btn">{{ $page }}</a>
                    @endif
                @endforeach
                @if ($transactions->hasMorePages())
                    <a href="{{ $transactions->nextPageUrl() }}" class="pag-btn"><i class="fa-solid fa-chevron-right"></i></a>
                @else
                    <span class="pag-btn disabled"><i class="fa-solid fa-chevron-right"></i></span>
                @endif
            </div>
        </div>
    @endif
@endsection
