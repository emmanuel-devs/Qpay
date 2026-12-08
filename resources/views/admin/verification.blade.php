@extends('layouts.admin')

@section('title', 'Identity Verification')
@section('admin_title', 'KYC VERIFICATION QUEUE')

@section('content')
    <div class="admin-card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2.5rem;">
            <div>
                <h3 style="margin: 0; font-family: 'Syne', sans-serif;">PENDING VERIFICATIONS</h3>
                <p class="mono" style="font-size: 0.6rem; color: #444; margin-top: 5px;">[ TOTAL_PENDING: {{ $users->total() }} ]</p>
            </div>
        </div>

        <table class="admin-table">
            <thead>
                <tr>
                    <th>USER</th>
                    <th>DOC TYPE</th>
                    <th>SUBMITTED</th>
                    <th>DOCUMENT</th>
                    <th style="text-align: right;">ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td>
                        <div style="font-weight: 600;">{{ $user->name }}</div>
                        <div class="mono" style="font-size: 0.65rem; color: #555;">{{ $user->email }}</div>
                    </td>
                    <td>
                        <span class="mono" style="font-size: 0.7rem; background: #111; padding: 0.3rem 0.6rem; border: 1px solid #222;">
                            {{ $user->kyc_type }}
                        </span>
                    </td>
                    <td style="color: #666; font-size: 0.75rem;">
                        {{ $user->updated_at->format('Y.m.d H:i') }}
                    </td>
                    <td>
                        @if($user->kyc_document)
                            <a href="{{ asset('storage/' . $user->kyc_document) }}" target="_blank" class="mono" style="font-size: 0.7rem; color: var(--admin-primary); text-decoration: none;">
                                <i class="fa-solid fa-file-lines" style="margin-right: 5px;"></i> VIEW_DOCUMENT
                            </a>
                        @else
                            <span class="mono" style="font-size: 0.65rem; color: #333;">NO_FILE</span>
                        @endif
                    </td>
                    <td style="text-align: right;">
                        <div style="display: flex; justify-content: flex-end; gap: 10px;">
                            <form action="{{ route('admin.users.kyc.approve', $user) }}" method="POST">
                                @csrf
                                <button type="submit" class="action-btn" style="color: #00ff9d; border: 1px solid rgba(0, 255, 157, 0.2); padding: 0.5rem 1rem;" title="Approve Verification">
                                    <i class="fa-solid fa-check-double" style="margin-right: 5px;"></i> APPROVE
                                </button>
                            </form>
                            <form action="{{ route('admin.users.kyc.reject', $user) }}" method="POST">
                                @csrf
                                <button type="submit" class="action-btn" style="color: #ff3e3e; border: 1px solid rgba(255, 62, 62, 0.2); padding: 0.5rem 1rem;" title="Reject Verification">
                                    <i class="fa-solid fa-xmark" style="margin-right: 5px;"></i> REJECT
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="padding: 5rem; text-align: center; color: #333;">
                        <i class="fa-solid fa-inbox" style="font-size: 3rem; display: block; margin-bottom: 1.5rem; opacity: 0.1;"></i>
                        <span class="mono">[ VERIFICATION QUEUE IS EMPTY ]</span>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top: 2rem;">
            {{ $users->links() }}
        </div>
    </div>

    <style>
        .admin-card {
            background: #0a0a0a;
            border: 1px solid #1a1a1a;
            padding: 2.5rem;
        }

        .admin-table {
            width: 100%;
            border-collapse: collapse;
        }

        .admin-table th {
            text-align: left;
            font-size: 0.65rem;
            color: #444;
            padding: 1rem;
            border-bottom: 2px solid #151515;
            font-family: 'JetBrains Mono', monospace;
        }

        .admin-table td {
            padding: 1.5rem 1rem;
            border-bottom: 1px solid #111;
            font-size: 0.85rem;
        }

        .action-btn {
            background: #050505;
            border: 1px solid #1a1a1a;
            color: #666;
            cursor: pointer;
            transition: 0.3s;
            display: inline-flex;
            align-items: center;
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.7rem;
        }

        .action-btn:hover {
            background: #111;
            transform: translateY(-2px);
        }
    </style>
@endsection
