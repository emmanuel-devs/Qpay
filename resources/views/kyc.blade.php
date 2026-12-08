@extends('layouts.dashboard')

@section('title', 'Identity Verification')
@section('page_title', 'IDENTITY VERIFICATION (KYC)')

@section('content')
    <div style="max-width: 800px; margin: 0 auto;">
        @if(Auth::user()->kyc_status === 'VERIFIED' || Auth::user()->is_verified)
            <div class="stat-card" style="text-align: center; padding: 5rem 2rem; border-color: #00ff9d;">
                <div style="font-size: 4rem; color: #00ff9d; margin-bottom: 2rem;">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <h2 class="mono">ACCOUNT VERIFIED</h2>
                <p style="color: var(--text-dim); margin-top: 1rem;">Your identity has been confirmed. You have full access to all Qpay features.</p>
                <div style="margin-top: 3rem;">
                    <a href="{{ route('dashboard') }}" class="cyber-btn" style="display: inline-flex;">RETURN TO DASHBOARD</a>
                </div>
            </div>
        @elseif(Auth::user()->kyc_status === 'PENDING')
            <div class="stat-card" style="text-align: center; padding: 5rem 2rem; border-color: #ffcc00;">
                <div style="font-size: 4rem; color: #ffcc00; margin-bottom: 2rem;">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>
                <h2 class="mono">VERIFICATION PENDING</h2>
                <p style="color: var(--text-dim); margin-top: 1rem;">We have received your documents. Our compliance team is currently reviewing your application.</p>
                <p style="font-size: 0.8rem; color: #666; margin-top: 1rem;">This usually takes 24-48 hours. We will notify you once completed.</p>
                <div style="margin-top: 3rem;">
                    <a href="{{ route('dashboard') }}" class="cyber-btn" style="display: inline-flex;">RETURN TO DASHBOARD</a>
                </div>
            </div>
        @else
            <div class="stat-card" style="margin-bottom: 3rem;">
                <h3 style="margin-bottom: 2rem;"><i class="fa-solid fa-shield-halved" style="color: var(--primary); margin-right: 15px;"></i> WHY VERIFY?</h3>
                <p style="color: var(--text-dim); line-height: 1.6; font-size: 0.9rem;">
                    To comply with international financial regulations and ensure the highest level of security for your funds, we require all users to verify their identity. Verification unlocks higher transfer limits and premium virtual card tiers.
                </p>
            </div>

            <div class="stat-card">
                <h3 style="margin-bottom: 2rem;"><i class="fa-solid fa-file-arrow-up" style="color: var(--primary); margin-right: 15px;"></i> SUBMIT DOCUMENTS</h3>
                
                <form action="{{ route('kyc.submit') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem;">
                        <div class="input-group">
                            <label class="mono" style="font-size: 0.7rem; color: var(--text-dim); display: block; margin-bottom: 0.5rem;">DOCUMENT TYPE</label>
                            <select name="kyc_type" style="width: 100%; padding: 1rem; background: var(--bg-black); border: 1px solid var(--border); color: #fff; outline: none;" required>
                                <option value="PASSPORT">International Passport</option>
                                <option value="NATIONAL_ID">National Identity Card</option>
                                <option value="DRIVERS_LICENSE">Driver's License</option>
                            </select>
                        </div>
                        <div class="input-group">
                            <label class="mono" style="font-size: 0.7rem; color: var(--text-dim); display: block; margin-bottom: 0.5rem;">UPLOAD FILE (JPG, PNG, PDF)</label>
                            <input type="file" name="kyc_document" style="width: 100%; padding: 0.8rem; background: var(--bg-black); border: 1px solid var(--border); color: #fff;" required>
                        </div>
                    </div>

                    <div style="background: #111; padding: 1.5rem; border-left: 3px solid var(--primary); margin-bottom: 2rem;">
                        <p style="font-size: 0.8rem; color: var(--text-dim); margin: 0;">
                            <strong>Note:</strong> Please ensure the document is clear, all corners are visible, and the information matches your profile exactly. Poor quality uploads will be rejected.
                        </p>
                    </div>

                    <button type="submit" class="cyber-btn" style="width: 100%; justify-content: center; padding: 1.5rem; background: var(--primary); color: black;">
                        SUBMIT FOR REVIEW
                    </button>
                </form>
            </div>
        @endif
    </div>
@endsection
