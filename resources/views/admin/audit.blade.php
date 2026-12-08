@extends('layouts.admin')

@section('title', 'Audit Logs')

@section('content')
<div class="stat-card">
    <h3 style="margin-bottom: 2rem;"><i class="fa-solid fa-fingerprint" style="color: var(--primary); margin-right: 15px;"></i> SYSTEM AUDIT TRAIL</h3>
    
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="text-align: left; border-bottom: 1px solid var(--border);">
                    <th class="mono" style="padding: 1rem; color: var(--text-dim); font-size: 0.7rem;">TIMESTAMP</th>
                    <th class="mono" style="padding: 1rem; color: var(--text-dim); font-size: 0.7rem;">USER_IDENTITY</th>
                    <th class="mono" style="padding: 1rem; color: var(--text-dim); font-size: 0.7rem;">ACTION_TYPE</th>
                    <th class="mono" style="padding: 1rem; color: var(--text-dim); font-size: 0.7rem;">EVENT_DESCRIPTION</th>
                    <th class="mono" style="padding: 1rem; color: var(--text-dim); font-size: 0.7rem; text-align: right;">IP_ADDRESS</th>
                </tr>
            </thead>
            <tbody class="mono" style="font-size: 0.8rem;">
                @foreach($logs as $log)
                    <tr style="border-bottom: 1px solid #111;">
                        <td style="padding: 1.25rem 1rem; color: var(--text-dim);">
                            {{ $log->created_at->format('Y-m-d H:i:s') }}
                        </td>
                        <td style="padding: 1.25rem 1rem;">
                            @if($log->user)
                                <div style="color: #fff;">{{ strtoupper($log->user->name) }}</div>
                                <div style="font-size: 0.6rem; color: #333;">{{ $log->user->email }}</div>
                            @else
                                <div style="color: #333;">[DELETED_USER]</div>
                            @endif
                        </td>
                        <td style="padding: 1.25rem 1rem;">
                            <span style="color: var(--primary); font-weight: bold;">[{{ $log->action }}]</span>
                        </td>
                        <td style="padding: 1.25rem 1rem; color: #fff;">
                            {{ $log->description }}
                        </td>
                        <td style="padding: 1.25rem 1rem; text-align: right; color: #444;">
                            {{ $log->ip_address }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <div style="margin-top: 2rem;">
        {{ $logs->links() }}
    </div>
</div>
@endsection
