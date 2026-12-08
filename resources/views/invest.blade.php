@extends('layouts.dashboard')

@section('title', 'Grow Money')
@section('page_title', 'CRYPTO PORTFOLIO')

@section('content')
    <div style="display: flex; flex-direction: column; gap: 3rem;">
        
        <!-- Portfolio Status -->
        <div class="stat-card">
            <h3 style="margin-bottom: 2rem;">MY INVESTMENTS</h3>
            <div style="display: grid; grid-template-columns: 1fr; gap: 2rem;">
                <div style="background: #050505; padding: 2rem; border: 1px solid #111;">
                    <div class="mono" style="font-size: 0.6rem; color: var(--text-dim); margin-bottom: 0.5rem;">TOTAL VALUE</div>
                    <div style="font-size: 2rem; color: #00ff9d; font-weight: bold;">${{ number_format($portfolioValue, 2) }}</div>
                </div>
                <div style="background: #050505; padding: 2rem; border: 1px solid #111;">
                    <div class="mono" style="font-size: 0.6rem; color: var(--text-dim); margin-bottom: 0.5rem;">ASSETS I OWN</div>
                    <div style="font-size: 2rem; color: #fff; font-weight: bold;">{{ $investments->count() }}</div>
                </div>
            </div>
        </div>

        <!-- Execute Trade -->
        <div style="display: flex; flex-direction: column; gap: 3rem;">
            <!-- Buy Asset -->
            <div class="stat-card">
                <h3 style="margin-bottom: 2rem;"><i class="fa-solid fa-cart-shopping" style="color: var(--primary); margin-right: 15px;"></i> BUY ASSETS</h3>
                <form action="{{ route('invest.buy') }}" method="POST">
                    @csrf
                    <div style="margin-bottom: 1.5rem;">
                        <label class="mono" style="display: block; font-size: 0.7rem; color: var(--text-dim); margin-bottom: 0.75rem;">SELECT ASSET</label>
                        <select name="asset" style="width: 100%; padding: 1.25rem; background: var(--bg-black); border: 1px solid var(--border); color: #fff; outline: none; font-family: 'JetBrains Mono', monospace;" required>
                            @foreach($prices as $symbol => $price)
                                <option value="{{ $symbol }}">{{ $symbol }} - ${{ number_format($price, 2) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div style="margin-bottom: 2rem;">
                        <label class="mono" style="display: block; font-size: 0.7rem; color: var(--text-dim); margin-bottom: 0.75rem;">HOW MUCH (USD)</label>
                        <input type="number" name="amount" min="10" step="0.01" placeholder="Minimum $10.00" style="width: 100%; padding: 1.25rem; background: var(--bg-black); border: 1px solid var(--border); color: #fff; outline: none; font-family: 'JetBrains Mono', monospace;" required>
                    </div>
                    <button type="submit" class="cyber-btn" style="width: 100%; justify-content: center; padding: 1.5rem; background: var(--primary); color: black;">
                        BUY NOW
                    </button>
                </form>
            </div>

            <!-- Sell Asset -->
            <div class="stat-card">
                <h3 style="margin-bottom: 2rem;"><i class="fa-solid fa-hand-holding-dollar" style="color: #ff3e3e; margin-right: 15px;"></i> SELL ASSETS</h3>
                <form action="{{ route('invest.sell') }}" method="POST">
                    @csrf
                    <div style="margin-bottom: 1.5rem;">
                        <label class="mono" style="display: block; font-size: 0.7rem; color: var(--text-dim); margin-bottom: 0.75rem;">SELECT WHAT TO SELL</label>
                        <select name="asset" style="width: 100%; padding: 1.25rem; background: var(--bg-black); border: 1px solid var(--border); color: #fff; outline: none; font-family: 'JetBrains Mono', monospace;" required>
                            @forelse($investments as $inv)
                                <option value="{{ $inv->asset_name }}">{{ $inv->asset_name }} (I have: {{ number_format($inv->quantity, 8) }})</option>
                            @empty
                                <option value="" disabled>NOTHING TO SELL</option>
                            @endforelse
                        </select>
                    </div>
                    <div style="margin-bottom: 2rem;">
                        <label class="mono" style="display: block; font-size: 0.7rem; color: var(--text-dim); margin-bottom: 0.75rem;">HOW MANY TO SELL</label>
                        <input type="number" name="quantity" step="0.00000001" placeholder="0.00" style="width: 100%; padding: 1.25rem; background: var(--bg-black); border: 1px solid var(--border); color: #fff; outline: none; font-family: 'JetBrains Mono', monospace;" required>
                    </div>
                    <button type="submit" class="cyber-btn" style="width: 100%; justify-content: center; padding: 1.5rem; background: #ff3e3e; color: white; border-color: #ff3e3e;">
                        SELL NOW
                    </button>
                </form>
            </div>
        </div>

        <!-- Holding Ledger -->
        <div class="stat-card">
            <h3 style="margin-bottom: 2rem;"><i class="fa-solid fa-coins" style="color: var(--primary); margin-right: 15px;"></i> WHAT I OWN</h3>
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="text-align: left; border-bottom: 1px solid var(--border);">
                        <th class="mono" style="padding: 1rem; color: var(--text-dim); font-size: 0.7rem;">ASSET</th>
                        <th class="mono" style="padding: 1rem; color: var(--text-dim); font-size: 0.7rem;">QUANTITY</th>
                        <th class="mono" style="padding: 1rem; color: var(--text-dim); font-size: 0.7rem;">AVG. PRICE</th>
                        <th class="mono" style="padding: 1rem; color: var(--text-dim); font-size: 0.7rem;">CURRENT PRICE</th>
                        <th class="mono" style="padding: 1rem; color: var(--text-dim); font-size: 0.7rem;">PROFIT/LOSS</th>
                        <th class="mono" style="padding: 1rem; color: var(--text-dim); font-size: 0.7rem; text-align: right;">CURRENT VALUE</th>
                    </tr>
                </thead>
                <tbody class="mono" style="font-size: 0.85rem;">
                    @forelse($investments as $inv)
                        @php
                            $currentPrice = $prices[$inv->asset_name] ?? 0;
                            $currentValue = $inv->quantity * $currentPrice;
                            $pl = (($currentPrice - $inv->average_price) / $inv->average_price) * 100;
                        @endphp
                        <tr style="border-bottom: 1px solid var(--border);">
                            <td style="padding: 1.5rem 1rem; font-weight: bold; color: var(--primary);">{{ $inv->asset_name }}</td>
                            <td style="padding: 1.5rem 1rem;">{{ number_format($inv->quantity, 8) }}</td>
                            <td style="padding: 1.5rem 1rem;">${{ number_format($inv->average_price, 2) }}</td>
                            <td style="padding: 1.5rem 1rem;">${{ number_format($currentPrice, 2) }}</td>
                            <td style="padding: 1.5rem 1rem; color: {{ $pl >= 0 ? '#00ff9d' : '#ff3e3e' }};">
                                {{ $pl >= 0 ? '+' : '' }}{{ number_format($pl, 2) }}%
                            </td>
                            <td style="padding: 1.5rem 1rem; text-align: right; font-weight: bold;">${{ number_format($currentValue, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="padding: 5rem; text-align: center; color: var(--text-dim);">
                                <i class="fa-solid fa-chart-pie" style="font-size: 2rem; display: block; margin-bottom: 1rem; opacity: 0.2;"></i>
                                [ NO ACTIVE HOLDINGS FOUND ]
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
@endsection
