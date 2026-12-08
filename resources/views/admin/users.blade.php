@extends('layouts.admin')

@section('title', 'Users')
@section('admin_title', 'USER LIST')

@section('content')
    <!-- Admin Top Navbar / Stats Strip -->
    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.5rem; margin-bottom: 2rem;">
        <div class="admin-card" style="margin-bottom: 0; padding: 1.25rem; border-left: 3px solid var(--admin-primary);">
            <div class="mono" style="color: #444; font-size: 0.6rem; letter-spacing: 1px;">TOTAL_USERS</div>
            <div style="font-size: 1.5rem; font-weight: bold; margin-top: 0.5rem;">{{ $users->total() }}</div>
        </div>
        <div class="admin-card" style="margin-bottom: 0; padding: 1.25rem; border-left: 3px solid #00ff9d;">
            <div class="mono" style="color: #444; font-size: 0.6rem; letter-spacing: 1px;">ACTIVE_ACCOUNTS</div>
            <div style="font-size: 1.5rem; font-weight: bold; margin-top: 0.5rem;">{{ \App\Models\User::where('is_active', true)->count() }}</div>
        </div>
        <div class="admin-card" style="margin-bottom: 0; padding: 1.25rem; border-left: 3px solid #0055ff;">
            <div class="mono" style="color: #444; font-size: 0.6rem; letter-spacing: 1px;">VERIFIED_IDENTITY</div>
            <div style="font-size: 1.5rem; font-weight: bold; margin-top: 0.5rem;">{{ \App\Models\User::where('is_verified', true)->count() }}</div>
        </div>
        <div class="admin-card" style="margin-bottom: 0; padding: 1.25rem; border-left: 3px solid #ff3e3e;">
            <div class="mono" style="color: #444; font-size: 0.6rem; letter-spacing: 1px;">CLOSURE_REQUESTS</div>
            <div style="font-size: 1.5rem; font-weight: bold; margin-top: 0.5rem;">{{ \App\Models\User::where('status', 'CLOSURE_PENDING')->count() }}</div>
        </div>
    </div>

    <div class="admin-card" style="padding: 1rem 2rem; margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: center; border-radius: 4px;">
        <div style="display: flex; align-items: center; gap: 2rem;">
            <div class="mono" style="font-size: 0.8rem; color: var(--admin-primary); font-weight: bold;">
                <i class="fa-solid fa-filter" style="margin-right: 8px;"></i> FILTER_ENGINE
            </div>
            <div style="display: flex; gap: 1rem;">
                <a href="#" class="mono" style="font-size: 0.7rem; color: #fff; text-decoration: none; border-bottom: 1px solid var(--admin-primary); padding-bottom: 2px;">ALL</a>
                <a href="#" class="mono" style="font-size: 0.7rem; color: #555; text-decoration: none;">ACTIVE</a>
                <a href="#" class="mono" style="font-size: 0.7rem; color: #555; text-decoration: none;">BLOCKED</a>
                <a href="#" class="mono" style="font-size: 0.7rem; color: #555; text-decoration: none;">ADMINS</a>
            </div>
        </div>
        <div style="display: flex; gap: 1rem; align-items: center;">
            <div style="position: relative;">
                <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: #444; font-size: 0.8rem;"></i>
                <input type="text" placeholder="SEARCH_DATABASE..." class="mono" style="background: #000; border: 1px solid #222; padding: 0.6rem 1rem 0.6rem 2.5rem; color: #fff; font-size: 0.75rem; width: 300px; outline: none; transition: 0.3s; border-radius: 2px;" onfocus="this.style.borderColor='var(--admin-primary)'" onblur="this.style.borderColor='#222'">
            </div>
            <button class="action-btn" style="background: var(--admin-primary); color: #fff; border: none; padding: 0.6rem 1.5rem; font-weight: bold; font-size: 0.7rem;">EXECUTE_QUERY</button>
        </div>
    </div>

    <div class="admin-card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h3 style="margin: 0; font-family: 'Syne', sans-serif; letter-spacing: -1px;">USER DIRECTORY</h3>
        </div>

        <table>
            <thead>
                <tr>
                    <th>NAME</th>
                    <th>EMAIL</th>
                    <th>STATUS</th>
                    <th>VERIFIED</th>
                    <th>BALANCE</th>
                    <th style="text-align: right;">ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        @if($user->status === 'CLOSURE_PENDING')
                            <span class="mono" style="font-size: 0.6rem; background: #ff3e3e22; color: #ff3e3e; padding: 2px 6px; border: 1px solid #ff3e3e;">CLOSURE_PENDING</span>
                        @elseif($user->status === 'CLOSED')
                            <span class="mono" style="font-size: 0.6rem; background: #444; color: #999; padding: 2px 6px; border: 1px solid #666;">CLOSED</span>
                        @else
                            <span class="mono" style="font-size: 0.7rem; color: {{ ($user->is_active ?? true) ? '#00ff9d' : '#ff3e3e' }};">
                                {{ ($user->is_active ?? true) ? 'ACTIVE' : 'BLOCKED' }}
                            </span>
                        @endif
                    </td>
                    <td>
                        <i class="fa-solid {{ ($user->is_verified ?? false) ? 'fa-circle-check' : 'fa-circle-xmark' }}" 
                           style="color: {{ ($user->is_verified ?? false) ? '#00ff9d' : '#444' }};"></i>
                    </td>
                    <td class="mono" style="font-weight: bold; color: var(--admin-primary);">
                        ${{ number_format($user->balance ?? 0, 2) }}
                    </td>
                    <td style="text-align: right; display: flex; justify-content: flex-end; gap: 0.5rem;">
                        @if($user->status === 'CLOSURE_PENDING')
                            <!-- Closure Actions -->
                            <form action="{{ route('admin.users.closure.approve', $user) }}" method="POST" onsubmit="return confirm('APPROVE CLOSURE FOR {{ $user->name }}?')">
                                @csrf
                                <button type="submit" class="action-btn" style="color: #ff3e3e; border-color: #ff3e3e; background: #ff3e3e11;" title="Approve Account Closure">
                                    <i class="fa-solid fa-user-xmark"></i>
                                </button>
                            </form>
                            <form action="{{ route('admin.users.closure.reject', $user) }}" method="POST">
                                @csrf
                                <button type="submit" class="action-btn" style="color: #00ff9d; border-color: #00ff9d; background: #00ff9d11;" title="Reject Closure Request">
                                    <i class="fa-solid fa-user-check"></i>
                                </button>
                            </form>
                        @endif

                        <!-- Edit User Info -->
                        <button class="action-btn" style="color: #fff; border-color: #555;" title="Edit Profile" 
                                onclick="openUserEditModal('{{ $user->id }}', '{{ $user->name }}', '{{ $user->email }}', '{{ route('admin.users.update', $user) }}')">
                            <i class="fa-solid fa-user-pen"></i>
                        </button>

                        <!-- Auto Populate Account -->
                        <button class="action-btn" style="color: #ffcc00; background: rgba(255,204,0,0.1);" title="Auto Populate Account History" 
                                onclick="openPopulateModal('{{ $user->name }}', '{{ route('admin.users.populate', $user) }}')">
                            <i class="fa-solid fa-wand-sparkles"></i>
                        </button>

                        <!-- Auto Generate Statement -->
                        <button class="action-btn" style="color: #fff; background: #333;" title="Auto Generate Account Statement" 
                                onclick="openStatementModal('{{ $user->name }}', '{{ route('admin.users.statement', $user) }}')">
                            <i class="fa-solid fa-file-invoice-dollar"></i>
                        </button>

                        <!-- Status Toggle (Block/Unblock) -->
                        <form action="{{ route('admin.users.status', $user) }}" method="POST">
                            @csrf
                            <button type="submit" class="action-btn" style="color: {{ ($user->is_active ?? true) ? '#ffcc00' : '#00ff9d' }};" title="{{ ($user->is_active ?? true) ? 'Block User' : 'Unblock User' }}">
                                <i class="fa-solid {{ ($user->is_active ?? true) ? 'fa-user-slash' : 'fa-user-check' }}"></i>
                            </button>
                        </form>

                        <!-- Verification Toggle -->
                        <form action="{{ route('admin.users.verify', $user) }}" method="POST">
                            @csrf
                            <button type="submit" class="action-btn" style="color: #0055ff;" title="Toggle Verification">
                                <i class="fa-solid fa-user-shield"></i>
                            </button>
                        </form>

                        <!-- Reset Password -->
                        <form action="{{ route('admin.users.reset', $user) }}" method="POST" onsubmit="return confirm('Reset this user\'s password to password123?')">
                            @csrf
                            <button type="submit" class="action-btn" style="color: #ff00ff;" title="Reset Password">
                                <i class="fa-solid fa-key"></i>
                            </button>
                        </form>

                        <!-- Edit Balance -->
                        <button class="action-btn" style="color: #00ff9d;" title="Edit Balance" 
                                onclick="openBalanceModal('{{ $user->name }}', '{{ route('admin.users.balance', $user) }}')">
                            <i class="fa-solid fa-money-bill-trend-up"></i>
                        </button>
                        
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div style="margin-top: 3rem;">
            {{ $users->links() }}
        </div>
    </div>

    <!-- Edit User Profile Modal -->
    <div id="userEditModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.9); z-index: 1000; justify-content: center; align-items: center;">
        <div class="admin-card" style="width: 450px; position: relative;">
            <h3 style="margin-bottom: 2rem; color: #fff;">EDIT USER PROFILE</h3>
            <form id="userEditForm" method="POST" action="">
                @csrf
                <div class="input-group" style="margin-bottom: 1.5rem;">
                    <label class="mono" style="font-size: 0.7rem; color: #444; display: block; margin-bottom: 0.5rem;">FULL NAME</label>
                    <input type="text" name="name" id="editUserName" required style="width: 100%; background: #000; border: 1px solid #333; padding: 0.75rem; color: #fff;" class="mono">
                </div>
                <div class="input-group" style="margin-bottom: 2rem;">
                    <label class="mono" style="font-size: 0.7rem; color: #444; display: block; margin-bottom: 0.5rem;">EMAIL ADDRESS</label>
                    <input type="email" name="email" id="editUserEmail" required style="width: 100%; background: #000; border: 1px solid #333; padding: 0.75rem; color: #fff;" class="mono">
                </div>
                <div style="display: flex; gap: 1rem;">
                    <button type="button" class="action-btn" style="flex: 1;" onclick="closeUserEditModal()">CANCEL</button>
                    <button type="submit" class="cyber-btn" style="flex: 1; justify-content: center; background: var(--admin-primary); color: #fff; font-weight: bold;">UPDATE PROFILE</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Balance Adjustment Modal -->
    <div id="balanceModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.9); z-index: 1000; justify-content: center; align-items: center;">
        <div class="admin-card" style="width: 400px; position: relative;">
            <h3 style="margin-bottom: 2rem;">EDIT BALANCE</h3>
            <div class="mono" style="font-size: 0.8rem; color: #666; margin-bottom: 1rem;" id="modalUserName">USER: ---</div>
            
            <form id="balanceForm" method="POST" action="">
                @csrf
                <div class="input-group" style="margin-bottom: 1.5rem;">
                    <label class="mono" style="font-size: 0.7rem; color: #444; display: block; margin-bottom: 0.5rem;">AMOUNT TO ADD/SUBTRACT ($)</label>
                    <input type="number" step="0.01" name="amount" placeholder="e.g. 500 or -200" required style="width: 100%; background: #000; border: 1px solid #333; padding: 1rem; color: #00ff9d; font-family: 'JetBrains Mono', monospace; font-size: 1.2rem;">
                </div>
                <div class="input-group" style="margin-bottom: 1.5rem;">
                    <label class="mono" style="font-size: 0.7rem; color: #444; display: block; margin-bottom: 0.5rem;">TRANSACTION DESCRIPTION</label>
                    <input type="text" name="description" placeholder="e.g. Compensation for downtime" style="width: 100%; background: #000; border: 1px solid #333; padding: 0.75rem; color: #fff;" class="mono">
                </div>
                <div class="input-group">
                    <label class="mono" style="font-size: 0.7rem; color: #444; display: block; margin-bottom: 0.5rem;">TRANSACTION DATE (OPTIONAL)</label>
                    <input type="date" name="date" style="width: 100%; background: #000; border: 1px solid #333; padding: 0.75rem; color: #fff;" class="mono">
                    <small class="mono" style="color: #444; font-size: 0.6rem; display: block; margin-top: 0.5rem;">LEAVE BLANK FOR CURRENT TIME.</small>
                </div>
                <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                    <button type="button" class="action-btn" style="flex: 1;" onclick="closeBalanceModal()">CANCEL</button>
                    <button type="submit" class="cyber-btn" style="flex: 1; justify-content: center; background: var(--admin-primary); color: white;">APPLY</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Statement Generation Modal -->
    <div id="statementModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.9); z-index: 1000; justify-content: center; align-items: center;">
        <div class="admin-card" style="width: 450px; position: relative;">
            <h3 style="margin-bottom: 1rem; color: #fff;">GENERATE STATEMENT</h3>
            <div class="mono" style="font-size: 0.8rem; color: var(--admin-primary); margin-bottom: 2rem;" id="statementUserName">USER: ---</div>
            
            <form id="statementForm" method="GET" action="" target="_blank">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 2rem;">
                    <div>
                        <label class="mono" style="font-size: 0.7rem; color: #444; display: block; margin-bottom: 0.5rem;">START DATE</label>
                        <input type="date" name="start_date" required style="width: 100%; background: #000; border: 1px solid #333; padding: 0.75rem; color: #fff;" class="mono">
                    </div>
                    <div>
                        <label class="mono" style="font-size: 0.7rem; color: #444; display: block; margin-bottom: 0.5rem;">END DATE</label>
                        <input type="date" name="end_date" required style="width: 100%; background: #000; border: 1px solid #333; padding: 0.75rem; color: #fff;" class="mono">
                    </div>
                </div>
                <div style="display: flex; gap: 1rem;">
                    <button type="button" class="action-btn" style="flex: 1;" onclick="closeStatementModal()">CANCEL</button>
                    <button type="submit" class="cyber-btn" style="flex: 1; justify-content: center; background: #fff; color: #000; font-weight: bold;" onclick="closeStatementModal()">GENERATE PDF</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Auto Populate Modal -->
    <div id="populateModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.9); z-index: 1000; justify-content: center; align-items: center;">
        <div class="admin-card" style="width: 450px; position: relative;">
            <h3 style="margin-bottom: 1rem; color: #ffcc00;">AUTO POPULATE HISTORY</h3>
            <div class="mono" style="font-size: 0.8rem; color: #666; margin-bottom: 2rem;" id="populateUserName">USER: ---</div>
            
            <form id="populateForm" method="POST" action="">
                @csrf
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
                    <div>
                        <label class="mono" style="font-size: 0.7rem; color: #444; display: block; margin-bottom: 0.5rem;">START DATE</label>
                        <input type="date" name="start_date" required style="width: 100%; background: #000; border: 1px solid #333; padding: 0.75rem; color: #fff;" class="mono">
                    </div>
                    <div>
                        <label class="mono" style="font-size: 0.7rem; color: #444; display: block; margin-bottom: 0.5rem;">END DATE</label>
                        <input type="date" name="end_date" required style="width: 100%; background: #000; border: 1px solid #333; padding: 0.75rem; color: #fff;" class="mono">
                    </div>
                </div>
                <div class="input-group" style="margin-bottom: 2rem;">
                    <label class="mono" style="font-size: 0.7rem; color: #444;">NUMBER OF TRANSACTIONS (MAX 50)</label>
                    <input type="number" name="count" value="10" min="1" max="50" required style="width: 100%; background: #000; border: 1px solid #333; padding: 1rem; color: #fff;" class="mono">
                    <small class="mono" style="color: #444; font-size: 0.6rem; display: block; margin-top: 0.5rem;">SYSTEM WILL GENERATE RANDOM CREDITS AND DEBITS WITHIN THIS RANGE.</small>
                </div>
                <div style="display: flex; gap: 1rem;">
                    <button type="button" class="action-btn" style="flex: 1;" onclick="closePopulateModal()">CANCEL</button>
                    <button type="submit" class="cyber-btn" style="flex: 1; justify-content: center; background: #ffcc00; color: #000; font-weight: bold;">POPULATE NOW</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openUserEditModal(id, name, email, actionUrl) {
            const modal = document.getElementById('userEditModal');
            const form = document.getElementById('userEditForm');
            document.getElementById('editUserName').value = name;
            document.getElementById('editUserEmail').value = email;
            form.action = actionUrl;
            modal.style.display = 'flex';
        }

        function closeUserEditModal() {
            document.getElementById('userEditModal').style.display = 'none';
        }

        function openBalanceModal(userName, actionUrl) {
            const modal = document.getElementById('balanceModal');
            const form = document.getElementById('balanceForm');
            const nameDisp = document.getElementById('modalUserName');
            
            form.action = actionUrl;
            nameDisp.innerText = `USER: ${userName}`;
            modal.style.display = 'flex';
        }

        function closeBalanceModal() {
            document.getElementById('balanceModal').style.display = 'none';
        }

        function openStatementModal(userName, actionUrl) {
            const modal = document.getElementById('statementModal');
            const form = document.getElementById('statementForm');
            const nameDisp = document.getElementById('statementUserName');
            
            form.action = actionUrl;
            nameDisp.innerText = `USER: ${userName}`;
            modal.style.display = 'flex';
        }

        function closeStatementModal() {
            document.getElementById('statementModal').style.display = 'none';
        }

        function openPopulateModal(userName, actionUrl) {
            const modal = document.getElementById('populateModal');
            const form = document.getElementById('populateForm');
            const nameDisp = document.getElementById('populateUserName');
            
            form.action = actionUrl;
            nameDisp.innerText = `USER: ${userName}`;
            modal.style.display = 'flex';
        }

        function closePopulateModal() {
            document.getElementById('populateModal').style.display = 'none';
        }
    </script>
@endsection
