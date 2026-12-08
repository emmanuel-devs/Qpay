@extends('layouts.admin')

@section('title', 'Loans')
@section('admin_title', 'LOAN APPROVALS')

@section('content')
    <div class="admin-card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h3 style="margin: 0;">PENDING LOANS</h3>
            <div class="badge-admin mono" style="background: #ffcc0022; color: #ffcc00; border-color: #ffcc00;">URGENT</div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>USER</th>
                    <th>PURPOSE</th>
                    <th>MONTHLY</th>
                    <th>AMOUNT</th>
                    <th>STATUS</th>
                    <th style="text-align: right;">ACTION</th>
                </tr>
            </thead>
            <tbody>
                @foreach($loans as $loan)
                <tr>
                    <td>
                        <div style="font-weight: bold;">{{ $loan->user->name }}</div>
                        <div class="mono" style="font-size: 0.7rem; color: var(--text-dim);">{{ $loan->user->email }}</div>
                    </td>
                    <td class="mono" style="font-size: 0.75rem;">{{ strtoupper($loan->purpose) }}</td>
                    <td class="mono">
                        <div style="color: var(--admin-primary);">${{ number_format($loan->monthly_repayment, 2) }}</div>
                        <div style="font-size: 0.6rem; color: var(--text-dim);">{{ $loan->duration_months }} MONTHS</div>
                    </td>
                    <td style="font-weight: bold; color: #fff;">${{ number_format($loan->amount, 2) }}</td>
                    <td>
                        <span class="mono" style="font-size: 0.7rem; color: {{ $loan->status === 'APPROVED' ? '#00ff9d' : ($loan->status === 'PENDING' ? '#ffcc00' : '#ff3e3e') }}">
                            [{{ $loan->status }}]
                        </span>
                    </td>
                    <td style="text-align: right;">
                        @if($loan->status === 'PENDING')
                        <div style="display: flex; gap: 5px; justify-content: flex-end;">
                            <form action="{{ route('admin.loans.approve', $loan) }}" method="POST">
                                @csrf
                                <button class="action-btn" style="color: #00ff9d; border-color: #00ff9d;" title="Approve"><i class="fa-solid fa-check"></i></button>
                            </form>
                            <form action="{{ route('admin.loans.reject', $loan) }}" method="POST">
                                @csrf
                                <button class="action-btn" style="color: #ff3e3e; border-color: #ff3e3e;" title="Reject"><i class="fa-solid fa-xmark"></i></button>
                            </form>
                        </div>
                        @else
                            <div class="mono" style="font-size: 0.6rem; color: #444;">[ PROCESSED ]</div>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div style="margin-top: 2rem;">
            {{ $loans->links() }}
        </div>
    </div>
@endsection
