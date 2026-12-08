@extends('layouts.dashboard')

@section('title', 'Settings')
@section('page_title', 'ACCOUNT SETTINGS')

@section('content')
    <style>
        .settings-grid {
            display: flex;
            flex-direction: column;
            gap: 3rem;
        }

        .settings-form {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }

        .input-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-size: 0.75rem;
            color: var(--text-dim);
            letter-spacing: 1px;
        }

        .input-group input, .input-group select {
            width: 100%;
            padding: 1rem;
            background: var(--bg-black);
            border: 1px solid var(--border);
            color: var(--text-main);
            outline: none;
            transition: 0.3s;
        }

        .input-group input:focus {
            border-color: var(--primary);
        }

        @media (max-width: 1024px) {
            .settings-grid {
                grid-template-columns: 1fr;
                gap: 2rem;
            }
            
            .settings-grid > div:last-child {
                grid-column: span 1 !important;
            }
        }

        @media (max-width: 768px) {
            .settings-form {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }
            .settings-form div {
                grid-column: span 1 !important;
            }
            .stat-card {
                padding: 1.5rem !important;
            }
            
            div[style*="display: flex; justify-content: space-between; align-items: center;"] {
                flex-direction: column;
                align-items: flex-start !important;
                gap: 1.5rem;
            }
            
            button {
                width: 100% !important;
                justify-content: center !important;
            }
        }
    </style>

    <div class="settings-grid">
        <div class="stat-card">
            <div style="display: flex; align-items: center; gap: 3rem;">
                <div style="width: 120px; height: 120px; background: var(--bg-black); border: 2px solid var(--primary); display: flex; align-items: center; justify-content: center; font-size: 3rem; color: var(--primary);">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <div>
                    <h3 style="margin-bottom: 0.5rem;"><i class="fa-solid fa-user-gear" style="color: var(--primary); margin-right: 15px;"></i> ACCOUNT IDENTITY</h3>
                    <div class="mono">
                        <div style="color: #fff; font-size: 1.5rem; font-weight: bold;">{{ Auth::user()->name }}</div>
                        <div style="color: var(--text-dim); font-size: 0.8rem; margin-top: 5px;">{{ Auth::user()->email }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <h3 style="margin-bottom: 2rem;"><i class="fa-solid fa-id-card" style="color: var(--primary); margin-right: 15px;"></i> UPDATE INFO</h3>
            <form action="{{ route('settings.profile') }}" method="POST" class="settings-form">
                @csrf
                <div class="input-group">
                    <label>YOUR NAME</label>
                    <input type="text" name="name" value="{{ Auth::user()->name }}" class="mono" required>
                </div>
                <div class="input-group">
                    <label>YOUR EMAIL</label>
                    <input type="email" name="email" value="{{ Auth::user()->email }}" class="mono" required>
                </div>
                <div style="grid-column: span 2; margin-top: 1rem;">
                    <button type="submit" class="cyber-btn" style="width: 100%; justify-content: center; padding: 1.25rem;">SAVE MY INFO</button>
                </div>
            </form>
        </div>

        <div class="stat-card">
            <h3 style="margin-bottom: 2rem;"><i class="fa-solid fa-lock" style="color: var(--primary); margin-right: 15px;"></i> CHANGE PASSWORD</h3>
            <form action="{{ route('settings.password') }}" method="POST" class="settings-form">
                @csrf
                <div class="input-group" style="grid-column: span 2;">
                    <label>OLD PASSWORD</label>
                    <div style="position: relative;">
                        <input type="password" name="current_password" placeholder="********" class="mono" required id="old_password">
                        <button type="button" onclick="togglePassword('old_password')" style="position: absolute; right: 1rem; top: 50%; transform: translateY(-50%); background: none; border: none; color: var(--text-dim); cursor: pointer;">
                            <i class="fa-solid fa-eye" id="old_password_icon"></i>
                        </button>
                    </div>
                </div>
                <div class="input-group">
                    <label>NEW PASSWORD</label>
                    <div style="position: relative;">
                        <input type="password" name="password" placeholder="********" class="mono" required id="new_password">
                        <button type="button" onclick="togglePassword('new_password')" style="position: absolute; right: 1rem; top: 50%; transform: translateY(-50%); background: none; border: none; color: var(--text-dim); cursor: pointer;">
                            <i class="fa-solid fa-eye" id="new_password_icon"></i>
                        </button>
                    </div>
                </div>
                <div class="input-group">
                    <label>CONFIRM NEW PASSWORD</label>
                    <div style="position: relative;">
                        <input type="password" name="password_confirmation" placeholder="********" class="mono" required id="confirm_password">
                        <button type="button" onclick="togglePassword('confirm_password')" style="position: absolute; right: 1rem; top: 50%; transform: translateY(-50%); background: none; border: none; color: var(--text-dim); cursor: pointer;">
                            <i class="fa-solid fa-eye" id="confirm_password_icon"></i>
                        </button>
                    </div>
                </div>
                <div style="grid-column: span 2; margin-top: 1rem;">
                    <button type="submit" class="cyber-btn" style="width: 100%; justify-content: center; padding: 1.25rem;">UPDATE PASSWORD</button>
                </div>
            </form>
        </div>

        <div class="stat-card">
            <h3 style="margin-bottom: 2rem;"><i class="fa-solid fa-shield-halved" style="color: var(--primary); margin-right: 15px;"></i> SECURITY HISTORY</h3>
            @if($auditLogs->count() > 0)
                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="text-align: left; border-bottom: 1px solid var(--border);">
                                <th class="mono" style="padding: 1rem; color: var(--text-dim); font-size: 0.7rem;">ACTION_TYPE</th>
                                <th class="mono" style="padding: 1rem; color: var(--text-dim); font-size: 0.7rem;">EVENT_DETAILS</th>
                                <th class="mono" style="padding: 1rem; color: var(--text-dim); font-size: 0.7rem; text-align: right;">TIMESTAMP</th>
                            </tr>
                        </thead>
                        <tbody class="mono" style="font-size: 0.8rem;">
                            @foreach($auditLogs as $log)
                                <tr style="border-bottom: 1px solid #111;">
                                    <td style="padding: 1.25rem 1rem;">
                                        <span style="color: var(--primary); font-weight: bold;">[{{ $log->action }}]</span>
                                    </td>
                                    <td style="padding: 1.25rem 1rem;">
                                        <div style="color: #fff;">{{ $log->description }}</div>
                                        <div style="font-size: 0.6rem; color: #333; margin-top: 4px;">IP: {{ $log->ip_address }}</div>
                                    </td>
                                    <td style="padding: 1.25rem 1rem; text-align: right; color: var(--text-dim);">
                                        {{ $log->created_at->format('Y-m-d H:i') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div style="text-align: center; padding: 3rem 0; border: 1px dashed #111;">
                    <p class="mono" style="color: #333; font-size: 0.7rem;">[ NO SECURITY LOGS RECORDED ]</p>
                </div>
            @endif
        </div>

        <div class="stat-card">
            <h3 style="margin-bottom: 2rem; color: #ff3e3e;"><i class="fa-solid fa-triangle-exclamation" style="margin-right: 15px;"></i> CLOSE ACCOUNT</h3>
            @if(Auth::user()->status === 'CLOSURE_PENDING')
                <div style="padding: 1.5rem; background: #ffcc0011; border: 1px solid #ffcc0033; margin-bottom: 1rem;">
                    <p class="mono" style="color: #ffcc00; font-size: 0.8rem; text-align: center;">
                        [ REQUEST PENDING APPROVAL ]
                    </p>
                </div>
                <p style="font-size: 0.8rem; color: var(--text-dim); text-align: center;">
                    You have already asked to close your account. An admin will check this soon.
                </p>
            @else
                <div style="padding: 1.5rem; background: #ff3e3e11; border: 1px solid #ff3e3e33; margin-bottom: 2rem;">
                    <h4 class="mono" style="color: #ff3e3e; margin-bottom: 0.5rem;">STOP USING QPAY</h4>
                    <p style="font-size: 0.8rem; color: var(--text-dim); line-height: 1.4;">
                        If you want to stop using Qpay, you can ask us to close your account. An admin will need to approve this. All your cards and data will be removed.
                    </p>
                </div>
                <button onclick="document.getElementById('deleteModal').style.display='flex'" class="cyber-btn" style="width: 100%; justify-content: center; background: #ff3e3e; color: #fff; border-color: #ff3e3e; padding: 1.25rem;">
                    ASK TO CLOSE ACCOUNT
                </button>
            @endif
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.95); z-index: 2000; align-items: center; justify-content: center; backdrop-filter: blur(20px);">
        <div class="stat-card" style="width: 100%; max-width: 450px; border-color: #ff3e3e; position: relative;">
            <button onclick="document.getElementById('deleteModal').style.display='none'" style="position: absolute; top: 1.5rem; right: 1.5rem; background: none; border: none; color: #666; cursor: pointer; font-size: 1.5rem;">&times;</button>
            <h3 style="margin-bottom: 2rem; color: #ff3e3e; text-align: center;">ARE YOU SURE?</h3>
            <p class="mono" style="font-size: 0.75rem; text-align: center; color: var(--text-dim); margin-bottom: 2.5rem; line-height: 1.6;">
                PLEASE TYPE YOUR PASSWORD TO CONFIRM YOU WANT TO CLOSE YOUR ACCOUNT.
            </p>
            <form action="{{ route('settings.closure') }}" method="POST">
                @csrf
                <div class="input-group" style="margin-bottom: 2rem;">
                    <label style="text-align: center;">YOUR PASSWORD</label>
                    <div style="position: relative;">
                        <input type="password" name="confirm_password" placeholder="********" style="text-align: center; font-size: 1.2rem;" required id="closure_password">
                        <button type="button" onclick="togglePassword('closure_password')" style="position: absolute; right: 1rem; top: 50%; transform: translateY(-50%); background: none; border: none; color: var(--text-dim); cursor: pointer;">
                            <i class="fa-solid fa-eye" id="closure_password_icon"></i>
                        </button>
                    </div>
                </div>
                <button type="submit" class="cyber-btn" style="width: 100%; justify-content: center; background: #ff3e3e; color: #fff; border-color: #ff3e3e; padding: 1.5rem;">
                    SEND CLOSURE REQUEST
                </button>
            </form>
        </div>
    </div>

    <script>
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(inputId + '_icon');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>
@endsection
