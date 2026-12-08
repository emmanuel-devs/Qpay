@extends('layouts.dashboard')

@section('title', 'Locked Savings')
@section('page_title', 'INVESTMENT PORTFOLIO')

@section('content')
    <div style="display: flex; flex-direction: column; gap: 3rem;">
        
        <!-- Portfolio Overview -->
        <div class="stat-card">
            <h3 style="margin-bottom: 2rem;">PORTFOLIO OVERVIEW</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
                <div style="background: #050505; padding: 2rem; border: 1px solid #111;">
                    <div class="mono" style="font-size: 0.6rem; color: var(--text-dim); margin-bottom: 0.5rem;">TOTAL LOCKED CAPITAL</div>
                    <div style="font-size: 2rem; color: var(--primary); font-weight: bold;">${{ number_format($totalSavings, 2) }}</div>
                </div>
                <div style="background: #050505; padding: 2rem; border: 1px solid #111;">
                    <div class="mono" style="font-size: 0.6rem; color: var(--text-dim); margin-bottom: 0.5rem;">ACTIVE INVESTMENTS</div>
                    <div style="font-size: 2rem; color: #fff; font-weight: bold;">{{ $savings->where('status', 'LOCKED')->count() }}</div>
                </div>
                <div style="background: #050505; padding: 2rem; border: 1px solid #111;">
                    <div class="mono" style="font-size: 0.6rem; color: var(--text-dim); margin-bottom: 0.5rem;">PROJECTED YIELD</div>
                    <div style="font-size: 2rem; color: #00ff9d; font-weight: bold;">+{{ $savings->where('status', 'LOCKED')->avg('interest_rate') ?? '0.00' }}%</div>
                </div>
            </div>
        </div>

        <!-- Lock Capital Form -->
        <div class="stat-card">
            <h3 style="margin-bottom: 2rem;"><i class="fa-solid fa-lock" style="color: var(--primary); margin-right: 15px;"></i> LOCK NEW CAPITAL</h3>
            <form action="{{ route('savings.store') }}" method="POST">
                @csrf
                <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem; margin-bottom: 2rem;">
                    <div>
                        <label class="mono" style="display: block; font-size: 0.7rem; color: var(--text-dim); margin-bottom: 0.75rem;">INVESTMENT AMOUNT (USD)</label>
                        <input type="number" name="amount" min="100" step="0.01" placeholder="Enter amount to lock..." style="width: 100%; padding: 1.25rem; background: var(--bg-black); border: 1px solid var(--border); color: #fff; outline: none; font-family: 'JetBrains Mono', monospace;" required>
                    </div>
                    <div>
                        <label class="mono" style="display: block; font-size: 0.7rem; color: var(--text-dim); margin-bottom: 0.75rem;">LOCK DURATION</label>
                        <select name="duration" style="width: 100%; padding: 1.25rem; background: var(--bg-black); border: 1px solid var(--border); color: #fff; outline: none; font-family: 'JetBrains Mono', monospace;" required>
                            <option value="3">3 MONTHS @ 5.5% APY</option>
                            <option value="6">6 MONTHS @ 8.0% APY</option>
                            <option value="12">12 MONTHS @ 15.0% APY</option>
                        </select>
                    </div>
                </div>

                <div style="background: var(--bg-surface); padding: 1.5rem; border: 1px solid var(--border); margin-bottom: 2rem;">
                    <p class="mono" style="font-size: 0.7rem; color: var(--text-dim); line-height: 1.6; margin: 0;">
                        <i class="fa-solid fa-circle-info" style="color: var(--primary); margin-right: 8px;"></i>
                        NOTE: Locked capital cannot be withdrawn before the maturity date. Interest is calculated based on the selected duration and added to your balance upon completion.
                    </p>
                </div>

                <button type="submit" class="cyber-btn" style="width: 100%; justify-content: center; padding: 1.5rem; background: var(--primary); color: black;">
                    INITIALIZE LOCKED SAVINGS
                </button>
            </form>
        </div>

        <!-- Active Investments List -->
        <div class="stat-card">
            <h3 style="margin-bottom: 2rem;"><i class="fa-solid fa-vault" style="color: var(--primary); margin-right: 15px;"></i> INVESTMENT LEDGER</h3>
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="text-align: left; border-bottom: 1px solid var(--border);">
                        <th class="mono" style="padding: 1rem; color: var(--text-dim); font-size: 0.7rem;">DATE</th>
                        <th class="mono" style="padding: 1rem; color: var(--text-dim); font-size: 0.7rem;">CAPITAL</th>
                        <th class="mono" style="padding: 1rem; color: var(--text-dim); font-size: 0.7rem;">YIELD</th>
                        <th class="mono" style="padding: 1rem; color: var(--text-dim); font-size: 0.7rem;">MATURITY</th>
                        <th class="mono" style="padding: 1rem; color: var(--text-dim); font-size: 0.7rem;">STATUS</th>
                    </tr>
                </thead>
                <tbody class="mono" style="font-size: 0.85rem;">
                    @forelse($savings as $item)
                        <tr style="border-bottom: 1px solid var(--border);">
                            <td style="padding: 1.5rem 1rem;">{{ $item->created_at->format('Y.m.d') }}</td>
                            <td style="padding: 1.5rem 1rem;">${{ number_format($item->amount, 2) }}</td>
                            <td style="padding: 1.5rem 1rem; color: #00ff9d;">{{ $item->interest_rate }}%</td>
                            <td style="padding: 1.5rem 1rem;">{{ $item->unlocks_at->format('Y.m.d') }}</td>
                            <td style="padding: 1.5rem 1rem;">
                                <span class="status-pill {{ $item->status === 'LOCKED' ? 'status-pending' : 'status-done' }}">
                                    {{ $item->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="padding: 5rem; text-align: center; color: var(--text-dim);">
                                <i class="fa-solid fa-lock-open" style="font-size: 2rem; display: block; margin-bottom: 1rem; opacity: 0.2;"></i>
                                [ NO ACTIVE INVESTMENTS FOUND ]
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
@endsection
