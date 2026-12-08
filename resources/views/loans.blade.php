@extends('layouts.dashboard')

@section('title', 'Loans')
@section('page_title', 'QUICK CASH')

@section('content')
    <style>
        .loan-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 2rem;
        }

        @media (max-width: 1024px) {
            .grid-dashboard {
                grid-template-columns: repeat(2, 1fr) !important;
            }
        }

        @media (max-width: 768px) {
            .loan-grid, .grid-dashboard {
                grid-template-columns: 1fr !important;
                gap: 1.5rem !important;
            }
            
            .stat-card {
                padding: 1.5rem !important;
            }
        }
    </style>

    <div style="display: flex; flex-direction: column; gap: 3rem;">
        <!-- Stats Row -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
            <div class="stat-card">
                <div class="mono" style="color: var(--text-dim); font-size: 0.75rem; margin-bottom: 1rem;">MAXIMUM CREDIT LIMIT</div>
                <div style="font-size: 2.5rem; font-weight: bold; color: var(--primary);">${{ number_format($loanLimit, 2) }}</div>
                <div class="mono" style="font-size: 0.7rem; margin-top: 1rem;">[ BASED ON YOUR SYSTEM FLOW ]</div>
            </div>
            <div class="stat-card">
                <div class="mono" style="color: var(--text-dim); font-size: 0.75rem; margin-bottom: 1rem;">TOTAL OUTSTANDING DEBT</div>
                <div style="font-size: 2.5rem; font-weight: bold;">${{ number_format($loans->where('status', 'APPROVED')->sum(fn($l) => ($l->monthly_repayment * $l->duration_months) - $l->paid_amount), 2) }}</div>
                <div class="mono" style="font-size: 0.7rem; margin-top: 1rem; color: {{ $loans->where('status', 'APPROVED')->count() > 0 ? '#ff3e3e' : '#00ff00' }};">
                    [ {{ $loans->where('status', 'APPROVED')->count() }} ACTIVE LOANS ]
                </div>
            </div>
        </div>

        <!-- Request Section -->
        <div class="stat-card">
            <h3 style="margin-bottom: 2rem;"><i class="fa-solid fa-file-invoice-dollar" style="color: var(--primary); margin-right: 15px;"></i> REQUEST NEW FUNDING</h3>
            <form action="{{ route('loans.apply') }}" method="POST">
                @csrf
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; margin-bottom: 2rem;">
                    <div>
                        <label class="mono" style="display: block; font-size: 0.7rem; color: var(--text-dim); margin-bottom: 0.75rem;">LOAN AMOUNT (MAX ${{ number_format($loanLimit, 0) }})</label>
                        <input type="number" id="loanAmount" name="amount" min="100" max="{{ $loanLimit }}" placeholder="Enter amount..." style="width: 100%; padding: 1.25rem; background: var(--bg-black); border: 1px solid var(--border); color: #fff; outline: none; font-family: 'JetBrains Mono', monospace;" required>
                    </div>
                    <div>
                        <label class="mono" style="display: block; font-size: 0.7rem; color: var(--text-dim); margin-bottom: 0.75rem;">REPAYMENT DURATION</label>
                        <select id="loanDuration" name="duration" style="width: 100%; padding: 1.25rem; background: var(--bg-black); border: 1px solid var(--border); color: #fff; outline: none; font-family: 'JetBrains Mono', monospace;" required>
                            <option value="3">3 MONTHS (5% INTEREST)</option>
                            <option value="6">6 MONTHS (5% INTEREST)</option>
                            <option value="12">12 MONTHS (5% INTEREST)</option>
                            <option value="24">24 MONTHS (5% INTEREST)</option>
                        </select>
                    </div>
                </div>

                <div style="background: #050505; padding: 2rem; border: 1px dashed var(--border); margin-bottom: 2rem; display: flex; gap: 3rem;">
                    <div>
                        <span class="mono" style="font-size: 0.6rem; color: var(--text-dim); display: block; margin-bottom: 0.5rem;">MONTHLY INSTALLMENT</span>
                        <span id="monthlyDisplay" style="font-size: 1.5rem; font-weight: bold; color: var(--primary);">$0.00</span>
                    </div>
                    <div>
                        <span class="mono" style="font-size: 0.6rem; color: var(--text-dim); display: block; margin-bottom: 0.5rem;">TOTAL INTEREST PAYABLE</span>
                        <span id="interestDisplay" style="font-size: 1.5rem; font-weight: bold; color: #fff;">$0.00</span>
                    </div>
                </div>

                <div style="margin-bottom: 2rem;">
                    <label class="mono" style="display: block; font-size: 0.7rem; color: var(--text-dim); margin-bottom: 0.75rem;">PURPOSE OF FUNDING</label>
                    <input type="text" name="purpose" placeholder="Describe how you will use these funds..." style="width: 100%; padding: 1.25rem; background: var(--bg-black); border: 1px solid var(--border); color: #fff; outline: none; font-family: 'JetBrains Mono', monospace;" required>
                </div>

                <button type="submit" class="cyber-btn" style="width: 100%; justify-content: center; padding: 1.5rem; background: var(--primary); color: black;">
                    SUBMIT FUNDING REQUEST
                </button>
            </form>
        </div>

        <!-- History Ledger -->
        <div class="stat-card">
            <h3 style="margin-bottom: 2rem;"><i class="fa-solid fa-clock-rotate-left" style="color: var(--primary); margin-right: 15px;"></i> FUNDING LEDGER</h3>
            @if($loans->count() > 0)
                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="text-align: left; border-bottom: 1px solid var(--border);">
                                <th style="padding: 1rem;" class="mono; font-size: 0.7rem; color: var(--text-dim);">DETAILS</th>
                                <th style="padding: 1rem;" class="mono; font-size: 0.7rem; color: var(--text-dim);">PROGRESS</th>
                                <th style="padding: 1rem;" class="mono; font-size: 0.7rem; color: var(--text-dim);">MATURITY</th>
                                <th style="padding: 1rem;" class="mono; font-size: 0.7rem; color: var(--text-dim);">STATUS</th>
                                <th style="padding: 1rem; text-align: right;" class="mono; font-size: 0.7rem; color: var(--text-dim);">ACTION</th>
                            </tr>
                        </thead>
                        <tbody class="mono" style="font-size: 0.85rem;">
                            @foreach($loans as $loan)
                                @php
                                    $totalDue = $loan->monthly_repayment * $loan->duration_months;
                                    $remaining = $totalDue - $loan->paid_amount;
                                    $percent = ($loan->paid_amount / $totalDue) * 100;
                                @endphp
                                <tr style="border-bottom: 1px solid #111;">
                                    <td style="padding: 1.5rem 1rem;">
                                        <div style="font-weight: bold; color: #fff; font-size: 1rem;">${{ number_format($loan->amount, 2) }}</div>
                                        <div style="font-size: 0.6rem; color: var(--text-dim);">{{ $loan->duration_months }} MONTHS @ {{ $loan->interest_rate }}%</div>
                                    </td>
                                    <td style="padding: 1.5rem 1rem;">
                                        <div style="display: flex; justify-content: space-between; font-size: 0.6rem; margin-bottom: 0.4rem;">
                                            <span>PAID: ${{ number_format($loan->paid_amount, 2) }}</span>
                                            <span>LEFT: ${{ number_format($remaining, 2) }}</span>
                                        </div>
                                        <div style="width: 100%; height: 4px; background: #111; border: 1px solid #222;">
                                            <div style="width: {{ $percent }}%; height: 100%; background: var(--primary);"></div>
                                        </div>
                                    </td>
                                    <td style="padding: 1.5rem 1rem;">
                                        <div style="color: #fff;">${{ number_format($loan->monthly_repayment, 2) }}</div>
                                        <div style="font-size: 0.6rem; color: var(--text-dim);">MONTHLY</div>
                                    </td>
                                    <td style="padding: 1.5rem 1rem;">
                                        <span class="mono" style="font-size: 0.6rem; padding: 0.3rem 0.6rem; border: 1px solid {{ $loan->status === 'APPROVED' ? '#00ff9d44' : ($loan->status === 'PENDING' ? '#ffcc0044' : ($loan->status === 'PAID' ? '#00d2ff44' : '#ff3e3e44')) }}; color: {{ $loan->status === 'APPROVED' ? '#00ff9d' : ($loan->status === 'PENDING' ? '#ffcc00' : ($loan->status === 'PAID' ? '#00d2ff' : '#ff3e3e')) }}">
                                            [{{ $loan->status }}]
                                        </span>
                                    </td>
                                    <td style="padding: 1.5rem 1rem; text-align: right;">
                                        @if($loan->status === 'APPROVED' && $remaining > 0)
                                            <button onclick="document.getElementById('repayModal-{{ $loan->id }}').style.display='flex'" class="cyber-btn" style="padding: 0.5rem 1rem; font-size: 0.65rem;">
                                                <i class="fa-solid fa-hand-holding-dollar" style="margin-right: 5px;"></i> REPAY
                                            </button>

                                            <!-- Repay Modal -->
                                            <div id="repayModal-{{ $loan->id }}" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.95); z-index: 9999; align-items: center; justify-content: center; backdrop-filter: blur(10px); text-align: left;">
                                                <div class="stat-card" style="width: 100%; max-width: 450px; position: relative;">
                                                    <button onclick="document.getElementById('repayModal-{{ $loan->id }}').style.display='none'" style="position: absolute; top: 1.5rem; right: 1.5rem; background: none; border: none; color: #666; cursor: pointer; font-size: 1.5rem;">&times;</button>
                                                    <h3 style="margin-bottom: 2rem;">REPAY FUNDING</h3>
                                                    
                                                    <div style="margin-bottom: 2rem; padding: 1.5rem; background: #050505; border: 1px solid #111;">
                                                        <div class="mono" style="font-size: 0.6rem; color: var(--text-dim); margin-bottom: 0.5rem;">REMAINING BALANCE</div>
                                                        <div style="font-size: 1.5rem; font-weight: bold; color: var(--primary);">${{ number_format($remaining, 2) }}</div>
                                                    </div>

                                                    <form action="{{ route('loans.repay', $loan) }}" method="POST">
                                                        @csrf
                                                        <div style="margin-bottom: 2rem;">
                                                            <label class="mono" style="display: block; font-size: 0.7rem; color: var(--text-dim); margin-bottom: 0.75rem;">REPAYMENT AMOUNT (USD)</label>
                                                            <input type="number" name="amount" min="1" max="{{ $remaining }}" step="0.01" value="{{ min($remaining, $loan->monthly_repayment) }}" style="width: 100%; padding: 1.25rem; background: var(--bg-black); border: 1px solid var(--border); color: #fff; outline: none; font-family: 'JetBrains Mono', monospace;" required>
                                                        </div>
                                                        <button type="submit" class="cyber-btn" style="width: 100%; justify-content: center; padding: 1.5rem; background: var(--primary); color: black;">
                                                            EXECUTE REPAYMENT
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        @else
                                            <span class="mono" style="color: #222; font-size: 0.6rem;">[ N/A ]</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div style="text-align: center; padding: 5rem 0; border: 1px dashed #111;">
                    <i class="fa-solid fa-inbox" style="font-size: 3rem; color: #111; margin-bottom: 1.5rem;"></i>
                    <p class="mono" style="color: #444; font-size: 0.8rem;">[ NO ACTIVE FUNDING RECORDS FOUND ]</p>
                </div>
            @endif
        </div>
    </div>

    <script>
        const amountInput = document.getElementById('loanAmount');
        const durationInput = document.getElementById('loanDuration');
        const monthlyDisplay = document.getElementById('monthlyDisplay');
        const interestDisplay = document.getElementById('interestDisplay');

        function updateProjection() {
            const amount = parseFloat(amountInput.value) || 0;
            const duration = parseInt(durationInput.value);
            const interestRate = 0.05; // 5%
            
            const totalInterest = amount * interestRate;
            const totalToPay = amount + totalInterest;
            const monthly = totalToPay / duration;

            monthlyDisplay.textContent = '$' + monthly.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
            interestDisplay.textContent = '$' + totalInterest.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
        }

        if(amountInput) {
            amountInput.addEventListener('input', updateProjection);
            durationInput.addEventListener('change', updateProjection);
        }
    </script>
@endsection
