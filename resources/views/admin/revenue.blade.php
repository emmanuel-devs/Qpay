@extends('layouts.admin')

@section('title', 'Revenue Analytics')

@section('content')
<div style="display: flex; flex-direction: column; gap: 3rem;">
    
    <!-- Top Stats -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
        <div class="stat-card">
            <div class="mono" style="color: var(--text-dim); font-size: 0.7rem; margin-bottom: 0.75rem;">TOTAL_PLATFORM_CAPITAL</div>
            <div style="font-size: 2rem; font-weight: bold; color: var(--primary);">${{ number_format($totalPlatformBalance, 2) }}</div>
            <div class="mono" style="font-size: 0.6rem; color: #333; margin-top: 1rem;">[ AGGREGATED USER BALANCES ]</div>
        </div>
        <div class="stat-card">
            <div class="mono" style="color: var(--text-dim); font-size: 0.7rem; margin-bottom: 0.75rem;">ESTIMATED_SYSTEM_REVENUE</div>
            <div style="font-size: 2rem; font-weight: bold; color: #00ff9d;">${{ number_format($estimatedLoanRevenue, 2) }}</div>
            <div class="mono" style="font-size: 0.6rem; color: #333; margin-top: 1rem;">[ 5.0% AVG LOAN INTEREST ]</div>
        </div>
        <div class="stat-card">
            <div class="mono" style="color: var(--text-dim); font-size: 0.7rem; margin-bottom: 0.75rem;">USER_ADOPTION_RATE</div>
            <div style="font-size: 2rem; font-weight: bold; color: #fff;">{{ $userCount }}</div>
            <div class="mono" style="font-size: 0.6rem; color: #00ff9d; margin-top: 1rem;">[ {{ $verifiedUserCount }} VERIFIED IDENTITIES ]</div>
        </div>
    </div>

    <!-- Volume Charts -->
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
        <div class="stat-card">
            <h3 style="margin-bottom: 2.5rem;"><i class="fa-solid fa-chart-line" style="color: var(--primary); margin-right: 15px;"></i> TRANSACTION VOLUME (6-MONTH)</h3>
            <div style="height: 300px; display: flex; align-items: flex-end; gap: 1rem; padding-bottom: 2rem; border-bottom: 1px solid #111;">
                @foreach($chartData as $index => $val)
                    @php
                        $max = max($chartData) ?: 1;
                        $height = ($val / $max) * 100;
                    @endphp
                    <div style="flex: 1; display: flex; flex-direction: column; align-items: center; gap: 1rem;">
                        <div class="mono" style="font-size: 0.6rem; color: var(--primary);">{{ number_format($val/1000, 1) }}k</div>
                        <div style="width: 100%; height: {{ $height }}%; background: linear-gradient(to top, var(--primary-dim), var(--primary)); border: 1px solid var(--primary); transition: 0.5s;"></div>
                        <div class="mono" style="font-size: 0.6rem; color: var(--text-dim);">{{ $chartLabels[$index] }}</div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="stat-card">
            <h3 style="margin-bottom: 2.5rem;"><i class="fa-solid fa-scale-balanced" style="color: var(--primary); margin-right: 15px;"></i> CAPITAL FLOW</h3>
            <div style="display: flex; flex-direction: column; gap: 2rem;">
                <div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.75rem;">
                        <span class="mono" style="font-size: 0.7rem; color: var(--text-dim);">GROSS DEPOSITS</span>
                        <span style="font-weight: bold; color: #00ff9d;">+${{ number_format($totalDeposits, 0) }}</span>
                    </div>
                    <div style="width: 100%; height: 4px; background: #111;">
                        <div style="width: 100%; height: 100%; background: #00ff9d;"></div>
                    </div>
                </div>
                <div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.75rem;">
                        <span class="mono" style="font-size: 0.7rem; color: var(--text-dim);">TOTAL WITHDRAWALS</span>
                        <span style="font-weight: bold; color: #ff3e3e;">-${{ number_format($totalWithdrawals, 0) }}</span>
                    </div>
                    @php
                        $withdrawPercent = $totalDeposits > 0 ? ($totalWithdrawals / $totalDeposits) * 100 : 0;
                    @endphp
                    <div style="width: 100%; height: 4px; background: #111;">
                        <div style="width: {{ min(100, $withdrawPercent) }}%; height: 100%; background: #ff3e3e;"></div>
                    </div>
                </div>
                <div style="margin-top: 1rem; padding: 1.5rem; background: #050505; border: 1px dashed #222; text-align: center;">
                    <div class="mono" style="font-size: 0.6rem; color: var(--text-dim); margin-bottom: 0.5rem;">RETENTION_RATIO</div>
                    <div style="font-size: 1.5rem; font-weight: bold; color: var(--primary);">{{ number_format(100 - $withdrawPercent, 1) }}%</div>
                </div>
            </div>
        </div>
    </div>

    <!-- User Growth Table -->
    <div class="stat-card">
        <h3 style="margin-bottom: 2rem;"><i class="fa-solid fa-users" style="color: var(--primary); margin-right: 15px;"></i> ADOPTION METRICS</h3>
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="text-align: left; border-bottom: 1px solid var(--border);">
                    <th class="mono" style="padding: 1rem; font-size: 0.7rem; color: var(--text-dim);">METRIC_KEY</th>
                    <th class="mono" style="padding: 1rem; font-size: 0.7rem; color: var(--text-dim);">CURRENT_VALUE</th>
                    <th class="mono" style="padding: 1rem; font-size: 0.7rem; color: var(--text-dim); text-align: right;">SYSTEM_BENCHMARK</th>
                </tr>
            </thead>
            <tbody class="mono" style="font-size: 0.85rem;">
                <tr style="border-bottom: 1px solid #111;">
                    <td style="padding: 1.5rem 1rem;">AVERAGE_USER_LTV</td>
                    <td style="padding: 1.5rem 1rem;">${{ number_format($totalPlatformBalance / max(1, $userCount), 2) }}</td>
                    <td style="padding: 1.5rem 1rem; text-align: right; color: var(--primary);">[ HIGH_VALUE ]</td>
                </tr>
                <tr style="border-bottom: 1px solid #111;">
                    <td style="padding: 1.5rem 1rem;">IDENTITY_VERIFICATION_RATE</td>
                    <td style="padding: 1.5rem 1rem;">{{ number_format(($verifiedUserCount / max(1, $userCount)) * 100, 1) }}%</td>
                    <td style="padding: 1.5rem 1rem; text-align: right; color: #00ff9d;">[ COMPLIANT ]</td>
                </tr>
                <tr>
                    <td style="padding: 1.5rem 1rem;">CAPITAL_REVENUE_RATIO</td>
                    <td style="padding: 1.5rem 1rem;">{{ number_format(($estimatedLoanRevenue / max(1, $totalPlatformBalance)) * 100, 2) }}%</td>
                    <td style="padding: 1.5rem 1rem; text-align: right; color: #ffcc00;">[ OPTIMIZING ]</td>
                </tr>
            </tbody>
        </table>
    </div>

</div>
@endsection
