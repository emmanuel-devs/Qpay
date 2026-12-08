@extends('layouts.admin')

@section('title', 'Closure Requests')

@section('content')
<div class="stat-card">
    <h3 style="margin-bottom: 2rem;"><i class="fa-solid fa-user-slash" style="color: #ff3e3e; margin-right: 15px;"></i> ACCOUNT TERMINATION REQUESTS</h3>
    
    @if($users->count() > 0)
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="text-align: left; border-bottom: 1px solid var(--border);">
                        <th class="mono" style="padding: 1rem; color: var(--text-dim); font-size: 0.7rem;">USER_IDENTITY</th>
                        <th class="mono" style="padding: 1rem; color: var(--text-dim); font-size: 0.7rem;">CURRENT_BALANCE</th>
                        <th class="mono" style="padding: 1rem; color: var(--text-dim); font-size: 0.7rem;">REQUEST_DATE</th>
                        <th class="mono" style="padding: 1rem; color: var(--text-dim); font-size: 0.7rem; text-align: right;">OPERATIONS</th>
                    </tr>
                </thead>
                <tbody class="mono" style="font-size: 0.85rem;">
                    @foreach($users as $user)
                        <tr style="border-bottom: 1px solid #111;">
                            <td style="padding: 1.5rem 1rem;">
                                <div style="color: #fff; font-weight: bold;">{{ strtoupper($user->name) }}</div>
                                <div style="font-size: 0.6rem; color: var(--text-dim);">{{ $user->email }}</div>
                            </td>
                            <td style="padding: 1.5rem 1rem; color: {{ $user->balance > 0 ? '#ffcc00' : 'var(--text-dim)' }};">
                                ${{ number_format($user->balance, 2) }}
                            </td>
                            <td style="padding: 1.5rem 1rem; color: var(--text-dim);">
                                {{ $user->updated_at->format('Y-m-d H:i') }}
                            </td>
                            <td style="padding: 1.5rem 1rem; text-align: right;">
                                <div style="display: flex; gap: 0.75rem; justify-content: flex-end;">
                                    <form action="{{ route('admin.users.closure.approve', $user) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="cyber-btn" style="padding: 0.5rem 1rem; background: #ff3e3e; color: #fff; border-color: #ff3e3e; font-size: 0.7rem;">
                                            APPROVE_CLOSURE
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.users.closure.reject', $user) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="cyber-btn" style="padding: 0.5rem 1rem; font-size: 0.7rem;">
                                            REJECT
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div style="margin-top: 2rem;">
            {{ $users->links() }}
        </div>
    @else
        <div style="text-align: center; padding: 5rem 0; color: #222;">
            <i class="fa-solid fa-check-double" style="font-size: 3rem; margin-bottom: 1.5rem;"></i>
            <p class="mono" style="font-size: 0.7rem;">[ NO PENDING TERMINATION REQUESTS ]</p>
        </div>
    @endif
</div>
@endsection
