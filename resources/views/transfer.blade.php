@extends('layouts.dashboard')

@section('title', 'Transfer')
@section('page_title', 'SEND MONEY')

@section('content')
    <style>
        .transfer-card {
            max-width: 650px;
            margin: 0 auto;
        }
        
        .input-group {
            margin-bottom: 2rem;
        }

        .input-group label {
            display: block;
            margin-bottom: 0.75rem;
            font-size: 0.75rem;
            color: var(--text-dim);
            letter-spacing: 0.1em;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-wrapper i {
            position: absolute;
            left: 1.25rem;
            color: var(--primary);
            font-size: 1.1rem;
            opacity: 0.8;
            pointer-events: none;
            z-index: 5;
        }

        .input-wrapper input {
            width: 100%;
            padding: 1.25rem 1.25rem 1.25rem 3.5rem !important;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--border);
            color: var(--text-main);
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.95rem;
            transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .input-wrapper input:focus {
            outline: none;
            border-color: var(--primary);
            background: rgba(var(--primary-rgb), 0.05);
            box-shadow: 0 0 20px var(--primary-dim);
        }

        .balance-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 0.75rem;
            font-size: 0.7rem;
            color: var(--text-dim);
        }

        .amount-input {
            font-size: 1.5rem !important;
            font-weight: bold;
            color: var(--primary) !important;
        }

        @media (max-width: 768px) {
            .transfer-card {
                padding: 0;
            }
            .stat-card {
                padding: 1.5rem !important;
            }
            .cyber-btn {
                padding: 1.25rem !important;
            }
            h3 {
                font-size: 1.2rem !important;
            }
        }
    </style>

    <div style="display: flex; flex-direction: column; gap: 3rem;">
        
        <!-- Transfer Section -->
        <div class="stat-card">
            <h3 style="margin-bottom: 2.5rem;"><i class="fa-solid fa-paper-plane" style="color: var(--primary); margin-right: 15px;"></i> INITIATE INSTANT TRANSFER</h3>
            <form action="{{ route('transfer.post') }}" method="POST">
                @csrf
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-bottom: 2rem;">
                    <div>
                        <label class="mono" style="display: block; font-size: 0.7rem; color: var(--text-dim); margin-bottom: 0.75rem;">RECIPIENT EMAIL</label>
                        <div class="input-wrapper" style="position: relative; display: flex; align-items: center;">
                            <i class="fa-solid fa-at" style="position: absolute; left: 1.25rem; color: var(--primary); z-index: 5;"></i>
                            <input type="email" name="email" id="recipientInput" placeholder="recipient@qpay.com" style="width: 100%; padding: 1.25rem 1.25rem 1.25rem 3.5rem; background: var(--bg-black); border: 1px solid var(--border); color: #fff; outline: none; font-family: 'JetBrains Mono', monospace;" required>
                        </div>
                        <div id="validationStatus" class="mono" style="margin-top: 0.75rem; font-size: 0.6rem; display: none; font-weight: bold;"></div>
                    </div>
                    <div>
                        <label class="mono" style="display: block; font-size: 0.7rem; color: var(--text-dim); margin-bottom: 0.75rem;">SEND AMOUNT (USD)</label>
                        <div class="input-wrapper" style="position: relative; display: flex; align-items: center;">
                            <i class="fa-solid fa-dollar-sign" style="position: absolute; left: 1.25rem; color: var(--primary); z-index: 5;"></i>
                            <input type="number" name="amount" step="0.01" min="1" placeholder="0.00" style="width: 100%; padding: 1.25rem 1.25rem 1.25rem 3.5rem; background: var(--bg-black); border: 1px solid var(--border); color: var(--primary); font-size: 1.2rem; font-weight: bold; outline: none; font-family: 'JetBrains Mono', monospace;" required>
                        </div>
                        <div class="mono" style="font-size: 0.6rem; color: var(--text-dim); margin-top: 0.5rem;">AVAILABLE: ${{ number_format(Auth::user()->balance, 2) }}</div>
                    </div>
                </div>

                <div style="margin-bottom: 2.5rem;">
                    <label class="mono" style="display: block; font-size: 0.7rem; color: var(--text-dim); margin-bottom: 0.75rem;">TRANSACTION NOTE (OPTIONAL)</label>
                    <input type="text" name="note" placeholder="What is this transfer for?" style="width: 100%; padding: 1.25rem; background: var(--bg-black); border: 1px solid var(--border); color: #fff; outline: none; font-family: 'JetBrains Mono', monospace;">
                </div>

                <button type="submit" class="cyber-btn" style="width: 100%; justify-content: center; padding: 1.5rem; background: var(--primary); color: black;">
                    EXECUTE CAPITAL MIGRATION
                </button>
            </form>
        </div>

        <!-- Beneficiaries Grid -->
        <div class="stat-card">
            <h3 style="margin-bottom: 2.5rem;"><i class="fa-solid fa-users-gear" style="color: var(--primary); margin-right: 15px;"></i> SAVED BENEFICIARIES</h3>
            @if($beneficiaries->count() > 0)
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 1.5rem;">
                    @foreach($beneficiaries as $ben)
                        <div style="background: #050505; border: 1px solid #111; padding: 1.5rem; position: relative; cursor: pointer; transition: 0.3s;" 
                             onclick="fillRecipient('{{ $ben->email }}')"
                             onmouseover="this.style.borderColor='var(--primary)'" 
                             onmouseout="this.style.borderColor='#111'">
                            <form action="{{ route('beneficiaries.destroy', $ben) }}" method="POST" style="position: absolute; top: 0.5rem; right: 0.5rem;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="event.stopPropagation();" style="background: none; border: none; color: #333; cursor: pointer; font-size: 0.8rem;" onmouseover="this.style.color='#ff3e3e'" onmouseout="this.style.color='#333'">&times;</button>
                            </form>
                            <div style="width: 50px; height: 50px; background: var(--bg-black); border: 1px solid #222; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--primary); font-size: 1.2rem; margin: 0 auto 1rem;">
                                {{ substr($ben->name, 0, 1) }}
                            </div>
                            <div style="text-align: center;">
                                <div style="font-weight: bold; color: #fff; font-size: 0.9rem; margin-bottom: 0.25rem;">{{ strtoupper($ben->name) }}</div>
                                <div class="mono" style="font-size: 0.6rem; color: var(--text-dim);">{{ $ben->email }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div style="text-align: center; padding: 4rem 2rem; border: 1px dashed #111;">
                    <p class="mono" style="color: #333; font-size: 0.7rem; margin: 0;">[ NO SAVED PAYEES FOUND ]</p>
                </div>
            @endif
        </div>

        <!-- Add Beneficiary -->
        <div class="stat-card">
            <h3 style="margin-bottom: 2.5rem;"><i class="fa-solid fa-user-plus" style="color: var(--primary); margin-right: 15px;"></i> ADD NEW PAYEE</h3>
            <form action="{{ route('beneficiaries.store') }}" method="POST">
                @csrf
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; margin-bottom: 2rem;">
                    <div>
                        <label class="mono" style="display: block; font-size: 0.7rem; color: var(--text-dim); margin-bottom: 0.75rem;">PAYEE FULL NAME</label>
                        <input type="text" name="name" placeholder="John Doe" style="width: 100%; padding: 1.25rem; background: var(--bg-black); border: 1px solid var(--border); color: #fff; outline: none; font-family: 'JetBrains Mono', monospace;" required>
                    </div>
                    <div>
                        <label class="mono" style="display: block; font-size: 0.7rem; color: var(--text-dim); margin-bottom: 0.75rem;">PAYEE EMAIL ADDRESS</label>
                        <input type="email" name="email" placeholder="john@example.com" style="width: 100%; padding: 1.25rem; background: var(--bg-black); border: 1px solid var(--border); color: #fff; outline: none; font-family: 'JetBrains Mono', monospace;" required>
                    </div>
                </div>
                <button type="submit" class="cyber-btn" style="width: 100%; justify-content: center; padding: 1.25rem; background: var(--bg-black); border-color: var(--border); color: #fff;">
                    REGISTER BENEFICIARY
                </button>
            </form>
        </div>

    </div>

    <script>
        function fillRecipient(email) {
            const input = document.getElementById('recipientInput');
            input.value = email;
            // Trigger validation
            input.dispatchEvent(new Event('input'));
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        const recipientInput = document.getElementById('recipientInput');
        const validationStatus = document.getElementById('validationStatus');
        let lookupTimer;

        recipientInput.addEventListener('input', function() {
            clearTimeout(lookupTimer);
            const query = this.value.trim();
            
            if (query.length < 3) {
                validationStatus.style.display = 'none';
                return;
            }

            validationStatus.style.display = 'block';
            validationStatus.innerHTML = '[ VERIFYING_IDENTITY... ]';
            validationStatus.style.color = '#444';

            lookupTimer = setTimeout(() => {
                fetch(`{{ route('wallet.lookup') }}?query=${encodeURIComponent(query)}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            if (data.is_self) {
                                validationStatus.innerHTML = '[ ERROR: CANNOT SEND TO SELF ]';
                                validationStatus.style.color = '#ff3e3e';
                            } else {
                                validationStatus.innerHTML = `[ SUCCESS: RECIPIENT IS ${data.name.toUpperCase()} ]`;
                                validationStatus.style.color = 'var(--primary)';
                            }
                        } else {
                            validationStatus.innerHTML = '[ ERROR: RECIPIENT NOT FOUND ]';
                            validationStatus.style.color = '#ff3e3e';
                        }
                    })
                    .catch(error => {
                        validationStatus.innerHTML = '[ ERROR: SYSTEM_OFFLINE ]';
                        validationStatus.style.color = '#ff3e3e';
                    });
            }, 500);
        });
    </script>
@endsection
