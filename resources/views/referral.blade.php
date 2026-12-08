@extends('layouts.dashboard')

@section('title', 'Refer & Earn')
@section('page_title', 'REFER & EARN')

@section('content')
<div style="display: flex; flex-direction: column; gap: 3rem;">
    
    <!-- Hero Card -->
    <div class="stat-card" style="background: linear-gradient(135deg, var(--bg-surface) 0%, #050505 100%); position: relative; overflow: hidden; padding: 4rem;">
        <div style="position: absolute; top: -50px; right: -50px; font-size: 15rem; color: var(--primary); opacity: 0.03; transform: rotate(15deg);">
            <i class="fa-solid fa-gift"></i>
        </div>
        
        <div style="max-width: 600px; position: relative; z-index: 2;">
            <h2 style="font-size: 2.5rem; margin-bottom: 1.5rem; color: #fff;">INVITE FRIENDS</h2>
            <p style="font-size: 1.1rem; color: var(--text-dim); line-height: 1.6; margin-bottom: 2.5rem;">
                Invite your friends to Qpay. For every friend who signs up with your code, both you and your friend get <span style="color: var(--primary); font-weight: bold;">$10.00 FREE MONEY</span> instantly.
            </p>
            
            <div style="display: flex; gap: 1rem; align-items: stretch;">
                <div style="flex: 1; background: var(--bg-black); border: 1px solid var(--border); padding: 1.25rem; display: flex; align-items: center; justify-content: space-between;">
                    <span class="mono" id="refCode" style="font-size: 1.5rem; font-weight: bold; color: var(--primary); letter-spacing: 5px;">{{ Auth::user()->referral_code }}</span>
                    <button onclick="copyRef()" style="background: none; border: none; color: var(--text-dim); cursor: pointer; font-size: 1.2rem;" onmouseover="this.style.color='var(--primary)'" onmouseout="this.style.color='var(--text-dim)'">
                        <i class="fa-solid fa-copy"></i>
                    </button>
                </div>
                <button class="cyber-btn" style="padding: 0 2rem; background: var(--primary); color: black; font-weight: bold;" onclick="shareRef()">
                    SHARE LINK
                </button>
            </div>
            <div id="copyNotice" class="mono" style="margin-top: 1rem; font-size: 0.7rem; color: #00ff9d; display: none;">[ SUCCESS: IDENTITY_CODE_COPIED_TO_CLIPBOARD ]</div>
        </div>
    </div>

    <!-- Stats -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
        <div class="stat-card">
            <div class="mono" style="color: var(--text-dim); font-size: 0.7rem; margin-bottom: 0.75rem;">TOTAL INVITED</div>
            <div style="font-size: 2.5rem; font-weight: bold; color: #fff;">{{ $referrals->count() }}</div>
        </div>
        <div class="stat-card">
            <div class="mono" style="color: var(--text-dim); font-size: 0.7rem; margin-bottom: 0.75rem;">TOTAL EARNED</div>
            <div style="font-size: 2.5rem; font-weight: bold; color: #00ff9d;">${{ number_format($referrals->count() * 10, 2) }}</div>
        </div>
        <div class="stat-card">
            <div class="mono" style="color: var(--text-dim); font-size: 0.7rem; margin-bottom: 0.75rem;">BONUS LEVEL</div>
            <div style="font-size: 2.5rem; font-weight: bold; color: var(--primary);">1.0x</div>
        </div>
    </div>

    <!-- Referral List -->
    <div class="stat-card">
        <h3 style="margin-bottom: 2rem;"><i class="fa-solid fa-network-wired" style="color: var(--primary); margin-right: 15px;"></i> MY FRIENDS</h3>
        @if($referrals->count() > 0)
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="text-align: left; border-bottom: 1px solid var(--border);">
                            <th class="mono" style="padding: 1rem; font-size: 0.7rem; color: var(--text-dim);">WHO I INVITED</th>
                            <th class="mono" style="padding: 1rem; font-size: 0.7rem; color: var(--text-dim);">STATUS</th>
                            <th class="mono" style="padding: 1rem; font-size: 0.7rem; color: var(--text-dim); text-align: right;">MONEY SENT</th>
                        </tr>
                    </thead>
                    <tbody class="mono" style="font-size: 0.85rem;">
                        @foreach($referrals as $ref)
                            <tr style="border-bottom: 1px solid #111;">
                                <td style="padding: 1.5rem 1rem;">
                                    <div style="color: #fff; font-weight: bold;">{{ strtoupper($ref->name) }}</div>
                                    <div style="font-size: 0.6rem; color: var(--text-dim);">{{ substr($ref->email, 0, 3) }}***@***.com</div>
                                </td>
                                <td style="padding: 1.5rem 1rem;">
                                    <span style="color: #00ff9d;">[ COMPLETED ]</span>
                                </td>
                                <td style="padding: 1.5rem 1rem; text-align: right; color: var(--primary); font-weight: bold;">
                                    +$10.00
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div style="text-align: center; padding: 5rem 0; border: 1px dashed #111;">
                <p class="mono" style="color: #333; font-size: 0.7rem;">[ NO SUCCESSFUL INVITATIONS RECORDED ]</p>
            </div>
        @endif
    </div>

</div>

<script>
    function copyRef() {
        const code = document.getElementById('refCode').innerText;
        navigator.clipboard.writeText(code);
        
        const notice = document.getElementById('copyNotice');
        notice.style.display = 'block';
        setTimeout(() => { notice.style.display = 'none'; }, 3000);
    }

    function shareRef() {
        const url = "{{ route('register') }}?ref={{ Auth::user()->referral_code }}";
        navigator.clipboard.writeText(url);
        
        const notice = document.getElementById('copyNotice');
        notice.innerHTML = '[ SUCCESS: REGISTRATION_LINK_COPIED ]';
        notice.style.display = 'block';
        setTimeout(() => { notice.style.display = 'none'; }, 3000);
    }
</script>
@endsection
