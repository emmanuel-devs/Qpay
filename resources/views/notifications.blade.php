@extends('layouts.dashboard')

@section('title', 'Notification Center')
@section('page_title', 'NOTIFICATIONS')

@section('content')
<div style="display: flex; flex-direction: column; gap: 2rem;">
    
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
        <div class="mono" style="font-size: 0.7rem; color: var(--text-dim);">[ {{ Auth::user()->notifications()->where('is_read', false)->count() }} NEW MESSAGES ]</div>
        @if(Auth::user()->notifications()->where('is_read', false)->count() > 0)
            <form action="{{ route('notifications.markRead') }}" method="POST">
                @csrf
                <button type="submit" class="cyber-btn" style="padding: 0.5rem 1rem; font-size: 0.7rem;">
                    CLEAR_ALL
                </button>
            </form>
        @endif
    </div>

    <div style="display: flex; flex-direction: column; gap: 1rem;">
        @forelse($notifications as $noti)
            <div class="stat-card" style="padding: 1.5rem; border-left: 4px solid {{ $noti->type === 'success' ? '#00ff9d' : ($noti->type === 'danger' ? '#ff3e3e' : ($noti->type === 'warning' ? '#ffcc00' : 'var(--primary)')) }}; opacity: {{ $noti->is_read ? '0.7' : '1' }}; position: relative; transition: 0.3s;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='{{ $noti->is_read ? '0.7' : '1' }}'">
                @if(!$noti->is_read)
                    <div style="position: absolute; top: 1rem; right: 1rem; width: 8px; height: 8px; background: #ff3e3e; border-radius: 50%;"></div>
                @endif
                
                <div style="display: flex; gap: 1.5rem; align-items: flex-start;">
                    <div style="font-size: 1.5rem; color: {{ $noti->type === 'success' ? '#00ff9d' : ($noti->type === 'danger' ? '#ff3e3e' : ($noti->type === 'warning' ? '#ffcc00' : 'var(--primary)')) }};">
                        <i class="fa-solid {{ $noti->type === 'success' ? 'fa-circle-check' : ($noti->type === 'danger' ? 'fa-triangle-exclamation' : 'fa-circle-info') }}"></i>
                    </div>
                    <div style="flex: 1;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                            <h4 style="color: #fff; font-size: 1rem; margin: 0;">{{ strtoupper($noti->title) }}</h4>
                            <span class="mono" style="font-size: 0.6rem; color: var(--text-dim);">{{ $noti->created_at->diffForHumans() }}</span>
                        </div>
                        <p style="font-size: 0.85rem; color: var(--text-dim); line-height: 1.5; margin: 0;">{{ $noti->message }}</p>
                    </div>
                </div>
            </div>
        @empty
            <div style="text-align: center; padding: 6rem 0; background: var(--bg-surface); border: 1px dashed var(--border);">
                <i class="fa-solid fa-bell-slash" style="font-size: 3rem; color: #111; margin-bottom: 2rem;"></i>
                <p class="mono" style="font-size: 0.7rem; color: #333;">[ NO MESSAGES ]</p>
            </div>
        @endforelse
    </div>

    <div style="margin-top: 2rem;">
        {{ $notifications->links() }}
    </div>

</div>
@endsection
