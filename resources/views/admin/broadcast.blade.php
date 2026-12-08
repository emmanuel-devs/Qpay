@extends('layouts.admin')

@section('title', 'System Broadcast')

@section('content')
<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
    <!-- Create Broadcast -->
    <div class="stat-card">
        <h3 style="margin-bottom: 2rem;"><i class="fa-solid fa-bullhorn" style="color: var(--primary); margin-right: 15px;"></i> DISPATCH BROADCAST</h3>
        <form action="{{ route('admin.broadcast.store') }}" method="POST">
            @csrf
            <div style="margin-bottom: 1.5rem;">
                <label class="mono" style="display: block; font-size: 0.7rem; color: var(--text-dim); margin-bottom: 0.75rem;">BROADCAST TITLE</label>
                <input type="text" name="title" placeholder="e.g. Scheduled Maintenance" style="width: 100%; padding: 1rem; background: var(--bg-black); border: 1px solid var(--border); color: #fff; outline: none;" required>
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label class="mono" style="display: block; font-size: 0.7rem; color: var(--text-dim); margin-bottom: 0.75rem;">ALERT SEVERITY</label>
                <select name="type" style="width: 100%; padding: 1rem; background: var(--bg-black); border: 1px solid var(--border); color: #fff; outline: none;" required>
                    <option value="info">INFO (BLUE)</option>
                    <option value="warning">WARNING (AMBER)</option>
                    <option value="danger">DANGER (RED)</option>
                </select>
            </div>
            <div style="margin-bottom: 2rem;">
                <label class="mono" style="display: block; font-size: 0.7rem; color: var(--text-dim); margin-bottom: 0.75rem;">MESSAGE CONTENT</label>
                <textarea name="content" rows="4" placeholder="Enter the broadcast message for all users..." style="width: 100%; padding: 1rem; background: var(--bg-black); border: 1px solid var(--border); color: #fff; outline: none; resize: none;" required></textarea>
            </div>
            <button type="submit" class="cyber-btn" style="width: 100%; justify-content: center; padding: 1.25rem; background: var(--primary); color: black;">
                SEND TO ALL USERS
            </button>
        </form>
    </div>

    <!-- Active Broadcasts -->
    <div class="stat-card">
        <h3 style="margin-bottom: 2rem;"><i class="fa-solid fa-list-check" style="color: var(--primary); margin-right: 15px;"></i> ACTIVE RELEASES</h3>
        <div style="display: flex; flex-direction: column; gap: 1.5rem;">
            @forelse($broadcasts as $bc)
                <div style="background: #050505; border: 1px solid {{ $bc->is_active ? 'var(--border)' : '#222' }}; padding: 1.5rem; opacity: {{ $bc->is_active ? '1' : '0.5' }};">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
                        <div>
                            <span class="mono" style="font-size: 0.6rem; color: {{ $bc->type === 'danger' ? '#ff3e3e' : ($bc->type === 'warning' ? '#ffcc00' : '#00d2ff') }}; margin-bottom: 0.5rem; display: block;">
                                [{{ strtoupper($bc->type) }}]
                            </span>
                            <h4 style="color: #fff; font-size: 1.1rem;">{{ $bc->title }}</h4>
                        </div>
                        <div style="display: flex; gap: 0.5rem;">
                            <form action="{{ route('admin.broadcast.toggle', $bc) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="cyber-btn" style="padding: 0.4rem 0.8rem; font-size: 0.6rem;">
                                    {{ $bc->is_active ? 'DEACTIVATE' : 'ACTIVATE' }}
                                </button>
                            </form>
                            <form action="{{ route('admin.broadcast.delete', $bc) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="cyber-btn" style="padding: 0.4rem 0.8rem; font-size: 0.6rem; background: #ff3e3e; color: #fff; border-color: #ff3e3e;">
                                    DELETE
                                </button>
                            </form>
                        </div>
                    </div>
                    <p style="font-size: 0.85rem; color: var(--text-dim); line-height: 1.5;">{{ $bc->content }}</p>
                    <div class="mono" style="font-size: 0.6rem; color: #222; margin-top: 1rem;">DISPATCHED: {{ $bc->created_at->format('Y-m-d H:i') }}</div>
                </div>
            @empty
                <div style="text-align: center; padding: 4rem 0; color: #222;">
                    <i class="fa-solid fa-volume-xmark" style="font-size: 2.5rem; margin-bottom: 1.5rem;"></i>
                    <p class="mono" style="font-size: 0.7rem;">[ NO_SYSTEM_BROADCASTS_FOUND ]</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
