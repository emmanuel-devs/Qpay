@extends('layouts.dashboard')

@section('title', 'Wallet')
@section('page_title', 'MY WALLETS')

@section('content')
    <div style="display: flex; justify-content: flex-end; margin-bottom: 2rem;">
        <button class="cyber-btn" onclick="openExchangeModal()" style="background: var(--primary); color: var(--bg-black); font-weight: bold;">
            <i class="fa-solid fa-right-left" style="margin-right: 10px;"></i> MOVE
        </button>
    </div>

    <div class="grid-dashboard">
        <!-- USD Wallet (Main) -->
        <div class="stat-card" style="border-left: 3px solid var(--primary);">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 2rem;">
                <div class="mono" style="color: var(--text-dim); font-size: 0.75rem;">US DOLLAR (USD)</div>
                <div style="padding: 0.2rem 0.5rem; background: var(--primary-dim); color: var(--primary); font-size: 0.6rem;" class="mono">DEFAULT</div>
            </div>
            <div style="font-size: 2.5rem; font-weight: bold; color: var(--primary);">${{ number_format(Auth::user()->balance ?? 0, 2) }}</div>
            <div class="mono" style="font-size: 0.7rem; margin-top: 1rem; color: var(--text-dim);">READY TO USE</div>
            <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                <button class="cyber-btn" style="flex: 1; justify-content: center; font-size: 0.7rem;" onclick="openTransactionModal('deposit')">ADD MONEY</button>
                <button class="cyber-btn" style="flex: 1; justify-content: center; font-size: 0.7rem;" onclick="openTransactionModal('withdraw')">TAKE OUT</button>
            </div>
        </div>

        <!-- Euro Wallet -->
        <div class="stat-card" style="border-left: 3px solid #0055ff;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 2rem;">
                <div class="mono" style="color: var(--text-dim); font-size: 0.75rem;">EURO (EUR)</div>
                <i class="fa-solid fa-euro-sign" style="color: #0055ff;"></i>
            </div>
            <div style="font-size: 2.5rem; font-weight: bold; color: white;">
                €{{ number_format(Auth::user()->balance_eur ?? 0, 2) }}
            </div>
            <div class="mono" style="font-size: 0.7rem; margin-top: 1rem; color: var(--text-dim);">
                {{ Auth::user()->eur_active ? 'ACTIVE' : 'INACTIVE' }}
            </div>
            <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                @if(Auth::user()->eur_active)
                    <button class="cyber-btn" style="flex: 1; justify-content: center; font-size: 0.7rem; border-color: #0055ff; color: #0055ff;">MANAGE</button>
                @else
                    <form action="{{ route('wallet.activate') }}" method="POST" style="width: 100%;">
                        @csrf
                        <input type="hidden" name="currency" value="EUR">
                        <button type="submit" class="cyber-btn" style="width: 100%; justify-content: center; font-size: 0.7rem;">START</button>
                    </form>
                @endif
            </div>
        </div>

        <!-- GBP Wallet -->
        <div class="stat-card" style="border-left: 3px solid #ff00ff;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 2rem;">
                <div class="mono" style="color: var(--text-dim); font-size: 0.75rem;">BRITISH POUND (GBP)</div>
                <i class="fa-solid fa-sterling-sign" style="color: #ff00ff;"></i>
            </div>
            <div style="font-size: 2.5rem; font-weight: bold; color: white;">
                £{{ number_format(Auth::user()->balance_gbp ?? 0, 2) }}
            </div>
            <div class="mono" style="font-size: 0.7rem; margin-top: 1rem; color: var(--text-dim);">
                {{ Auth::user()->gbp_active ? 'ACTIVE' : 'INACTIVE' }}
            </div>
            <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                @if(Auth::user()->gbp_active)
                    <button class="cyber-btn" style="flex: 1; justify-content: center; font-size: 0.7rem; border-color: #ff00ff; color: #ff00ff;">MANAGE</button>
                @else
                    <form action="{{ route('wallet.activate') }}" method="POST" style="width: 100%;">
                        @csrf
                        <input type="hidden" name="currency" value="GBP">
                        <button type="submit" class="cyber-btn" style="width: 100%; justify-content: center; font-size: 0.7rem;">START</button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    <!-- Move Money (Exchange) Modal -->
    <div id="exchangeModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.9); z-index: 1000; justify-content: center; align-items: center; padding: 1.5rem;">
        <div class="stat-card" style="max-width: 500px; width: 100%;">
            <h3 style="margin-bottom: 2rem; color: var(--primary);">MOVE</h3>
            <form action="{{ route('wallet.exchange') }}" method="POST">
                @csrf
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                    <div>
                        <label class="mono" style="font-size: 0.7rem; color: var(--text-dim); display: block; margin-bottom: 0.5rem;">WHERE FROM</label>
                        <select name="from" style="width: 100%; background: #000; border: 1px solid var(--border); padding: 0.75rem; color: #fff;" class="mono">
                            <option value="USD">USD ($)</option>
                            <option value="EUR" {{ !Auth::user()->eur_active ? 'disabled' : '' }}>EUR (€)</option>
                            <option value="GBP" {{ !Auth::user()->gbp_active ? 'disabled' : '' }}>GBP (£)</option>
                        </select>
                    </div>
                    <div>
                        <label class="mono" style="font-size: 0.7rem; color: var(--text-dim); display: block; margin-bottom: 0.5rem;">WHERE TO</label>
                        <select name="to" style="width: 100%; background: #000; border: 1px solid var(--border); padding: 0.75rem; color: #fff;" class="mono">
                            <option value="EUR" {{ !Auth::user()->eur_active ? 'disabled' : '' }}>EUR (€)</option>
                            <option value="USD">USD ($)</option>
                            <option value="GBP" {{ !Auth::user()->gbp_active ? 'disabled' : '' }}>GBP (£)</option>
                        </select>
                    </div>
                </div>
                <div style="margin-bottom: 2rem;">
                    <label class="mono" style="font-size: 0.7rem; color: var(--text-dim); display: block; margin-bottom: 0.5rem;">HOW MUCH</label>
                    <input type="number" name="amount" step="0.01" min="0.01" required placeholder="0.00" 
                           style="width: 100%; padding: 1rem; background: #000; border: 1px solid var(--border); color: var(--primary); font-family: 'JetBrains Mono', monospace; font-size: 1.25rem;">
                </div>
                <div style="display: flex; gap: 1rem;">
                    <button type="button" class="cyber-btn" style="flex: 1; justify-content: center;" onclick="closeExchangeModal()">CANCEL</button>
                    <button type="submit" class="cyber-btn" style="flex: 1; justify-content: center; background: var(--primary); color: var(--bg-black);">DO IT NOW</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Transaction Modal (Deposit/Withdraw) -->
    <div id="transactionModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.9); z-index: 1000; justify-content: center; align-items: center; padding: 1.5rem;">
        <div class="stat-card" style="max-width: 450px; width: 100%;">
            <h3 id="modalTitle" style="margin-bottom: 2rem; text-transform: uppercase;">ADD FUNDS</h3>
            <form id="transactionForm" method="POST" action="">
                @csrf
                <div style="margin-bottom: 2rem;">
                    <label class="mono" style="font-size: 0.75rem; color: var(--text-dim); display: block; margin-bottom: 0.75rem;">AMOUNT ($)</label>
                    <input type="number" name="amount" step="0.01" min="1" required placeholder="0.00" 
                           style="width: 100%; padding: 1.25rem; background: rgba(255,255,255,0.03); border: 1px solid var(--border); color: var(--primary); font-family: 'JetBrains Mono', monospace; font-size: 1.5rem; font-weight: bold;">
                </div>
                <div style="display: flex; gap: 1.5rem;">
                    <button type="button" class="cyber-btn" style="flex: 1; justify-content: center;" onclick="closeTransactionModal()">CANCEL</button>
                    <button type="submit" id="submitBtn" class="cyber-btn" style="flex: 1; justify-content: center; background: var(--primary); color: var(--bg-black);">CONFIRM</button>
                </div>
            </form>
        </div>
    </div>

    <div style="margin-top: 2rem;">
        <div class="stat-card" style="max-width: 600px; margin: 0 auto;">
            <h3 style="margin-bottom: 2rem;">MY GOALS</h3>
            <div class="mono" style="color: var(--text-dim); font-size: 0.75rem; margin-bottom: 1rem;">SAVED MONEY</div>
            <div style="font-size: 2rem; font-weight: bold;">$5,000.00</div>
            <div style="margin-top: 2rem; height: 6px; background: var(--bg-black); position: relative;">
                <div style="position: absolute; left: 0; top: 0; height: 100%; width: 65%; background: var(--primary); box-shadow: 0 0 10px var(--primary);"></div>
            </div>
            <div style="display: flex; justify-content: space-between; margin-top: 0.5rem; font-size: 0.6rem;" class="mono">
                <span>PROGRESS: 65%</span>
                <span>GOAL: $7,500</span>
            </div>
            <button class="cyber-btn" style="margin-top: 2rem; width: 100%; justify-content: center;">SAVE MONEY</button>
        </div>
    </div>

    <script>
        function openTransactionModal(type) {
            const modal = document.getElementById('transactionModal');
            const form = document.getElementById('transactionForm');
            const title = document.getElementById('modalTitle');
            const submitBtn = document.getElementById('submitBtn');

            if (type === 'deposit') {
                title.innerText = 'ADD FUNDS';
                form.action = "{{ route('wallet.deposit') }}";
                submitBtn.innerText = 'ADD TO WALLET';
            } else {
                title.innerText = 'WITHDRAW FUNDS';
                form.action = "{{ route('wallet.withdraw') }}";
                submitBtn.innerText = 'WITHDRAW NOW';
            }

            modal.style.display = 'flex';
        }

        function closeTransactionModal() {
            document.getElementById('transactionModal').style.display = 'none';
        }

        function openExchangeModal() {
            document.getElementById('exchangeModal').style.display = 'flex';
        }

        function closeExchangeModal() {
            document.getElementById('exchangeModal').style.display = 'none';
        }
    </script>
@endsection
