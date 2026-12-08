@extends('layouts.admin')

@section('title', 'Payments')
@section('admin_title', 'ALL PAYMENTS')

@section('content')
    <style>
        .tx-card {
            background: #0a0a0a;
            border: 1px solid #222;
            padding: 2rem;
        }
        
        .tx-table {
            width: 100%;
            border-collapse: collapse;
        }

        .tx-table th {
            text-align: left;
            font-size: 0.65rem;
            color: #444;
            padding: 1rem;
            border-bottom: 2px solid #1a1a1a;
            font-family: 'JetBrains Mono', monospace;
        }

        .tx-table td {
            padding: 1.25rem 1rem;
            font-size: 0.85rem;
            border-bottom: 1px solid #111;
            color: #eee;
        }

        .status-badge {
            font-size: 0.6rem;
            padding: 0.2rem 0.5rem;
            border-radius: 2px;
            font-family: 'JetBrains Mono', monospace;
            font-weight: bold;
        }

        .status-done { background: rgba(0, 255, 157, 0.1); color: #00ff9d; border: 1px solid rgba(0, 255, 157, 0.2); }
        .status-pending { background: rgba(255, 204, 0, 0.1); color: #ffcc00; border: 1px solid rgba(255, 204, 0, 0.2); }
        .status-failed { background: rgba(255, 62, 62, 0.1); color: #ff3e3e; border: 1px solid rgba(255, 62, 62, 0.2); }

        .pagination-container {
            margin-top: 3rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: #666;
            font-size: 0.75rem;
            font-family: 'JetBrains Mono', monospace;
            border-top: 1px solid #111;
            padding-top: 2rem;
        }

        .pagination-container nav {
            display: flex;
            align-items: center;
        }

        .pagination-container ul {
            display: flex;
            list-style: none;
            padding: 0;
            margin: 0;
            gap: 5px;
        }

        .pagination-container li {
            display: inline-flex;
        }

        .pagination-container a, .pagination-container span {
            background: #111;
            border: 1px solid #222;
            color: #888;
            padding: 0.6rem 1.25rem;
            text-decoration: none;
            transition: 0.3s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 100px;
        }

        .pagination-container a:hover {
            border-color: var(--admin-primary);
            color: var(--admin-primary);
            background: var(--admin-primary-dim);
        }

        .pagination-container .active span {
            background: var(--admin-primary);
            color: white;
            border-color: var(--admin-primary);
        }

        .pagination-container .disabled span {
            opacity: 0.3;
            cursor: not-allowed;
        }

        /* Hide the default Laravel text that often breaks layout */
        .pagination-container p {
            margin: 0;
        }

        /* Responsive Fixes */
        @media (max-width: 1024px) {
            .pagination-container {
                flex-direction: column;
                gap: 1.5rem;
                text-align: center;
            }
        }

        @media (max-width: 768px) {
            .tx-table th:nth-child(2), .tx-table td:nth-child(2),
            .tx-table th:nth-child(4), .tx-table td:nth-child(4),
            .tx-table th:nth-child(3), .tx-table td:nth-child(3) {
                display: none;
            }
        }
    </style>

    <div class="tx-card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2.5rem;">
            <div>
                <h3 style="margin: 0; color: #fff; font-family: 'Syne', sans-serif;">GLOBAL TRANSACTION LEDGER</h3>
                <p class="mono" style="font-size: 0.6rem; color: #444; margin-top: 5px;">[ TOTAL_RECORDS: {{ $transactions->total() }} ]</p>
            </div>
            <button class="action-btn mono" style="font-size: 0.7rem; padding: 0.75rem 1.25rem;">
                <i class="fa-solid fa-file-csv" style="margin-right: 8px;"></i> EXPORT_CSV
            </button>
        </div>

        <table class="tx-table">
            <thead>
                <tr>
                    <th>REFERENCE</th>
                    <th>USER / ACCOUNT</th>
                    <th>DESCRIPTION</th>
                    <th>TYPE</th>
                    <th>STATUS</th>
                    <th style="text-align: right;">AMOUNT</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transactions as $tx)
                <tr>
                    <td class="mono" style="color: var(--admin-primary); font-size: 0.7rem;">{{ $tx->reference }}</td>
                    <td>
                        <div style="font-weight: 600;">{{ $tx->user->name }}</div>
                        <div class="mono" style="font-size: 0.65rem; color: #555;">{{ $tx->user->email }}</div>
                    </td>
                    <td style="color: #888; font-size: 0.75rem;">{{ $tx->description }}</td>
                    <td>
                        <span class="mono" style="font-size: 0.65rem; color: #666;">[{{ $tx->type }}]</span>
                    </td>
                    <td>
                        <span class="status-badge {{ $tx->status == 'DONE' ? 'status-done' : ($tx->status == 'PENDING' ? 'status-pending' : 'status-failed') }}">
                            {{ $tx->status }}
                        </span>
                    </td>
                    <td style="text-align: right; font-weight: bold; color: {{ $tx->type == 'CREDIT' ? '#00ff9d' : '#fff' }}">
                        {{ $tx->type == 'CREDIT' ? '+' : '-' }}${{ number_format($tx->amount, 2) }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="pagination-container">
            {{ $transactions->links() }}
        </div>
    </div>
@endsection
