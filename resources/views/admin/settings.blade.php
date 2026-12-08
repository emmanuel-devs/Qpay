@extends('layouts.admin')

@section('title', 'Settings')
@section('admin_title', 'SYSTEM SETTINGS')

@section('content')
    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
            <div class="admin-card">
                <h3 style="margin-bottom: 2rem;">GENERAL CONFIGURATION</h3>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                    <div class="input-group">
                        <label style="color: #444; font-size: 0.7rem;" class="mono">WEBSITE NAME</label>
                        <input type="text" name="site_name" value="{{ $settings->site_name }}" style="width: 100%; background: #000; border: 1px solid #333; padding: 1rem; color: #fff;" class="mono" required>
                    </div>
                    <div class="input-group">
                        <label style="color: #444; font-size: 0.7rem;" class="mono">CONTACT EMAIL</label>
                        <input type="email" name="contact_email" value="{{ $settings->contact_email }}" style="width: 100%; background: #000; border: 1px solid #333; padding: 1rem; color: #fff;" class="mono" required>
                    </div>
                    <div class="input-group">
                        <label style="color: #444; font-size: 0.7rem;" class="mono">CONTACT PHONE</label>
                        <input type="text" name="contact_phone" value="{{ $settings->contact_phone }}" style="width: 100%; background: #000; border: 1px solid #333; padding: 1rem; color: #fff;" class="mono" placeholder="+1 (555) 000-0000">
                    </div>
                    <div class="input-group">
                        <label style="color: #444; font-size: 0.7rem;" class="mono">SYSTEM MODE</label>
                        <select name="system_mode" style="width: 100%; background: #000; border: 1px solid #333; padding: 1rem; color: #fff;" class="mono">
                            <option value="PRODUCTION" {{ $settings->system_mode == 'PRODUCTION' ? 'selected' : '' }}>LIVE (PRODUCTION)</option>
                            <option value="DEVELOPMENT" {{ $settings->system_mode == 'DEVELOPMENT' ? 'selected' : '' }}>TEST (DEVELOPMENT)</option>
                            <option value="MAINTENANCE" {{ $settings->system_mode == 'MAINTENANCE' ? 'selected' : '' }}>MAINTENANCE</option>
                        </select>
                    </div>
                    <div class="input-group">
                        <label style="color: #444; font-size: 0.7rem;" class="mono">MAINTENANCE MODE</label>
                        <select name="maintenance_mode" style="width: 100%; background: #000; border: 1px solid #333; padding: 1rem; color: #fff;" class="mono">
                            <option value="0" {{ !$settings->maintenance_mode ? 'selected' : '' }}>OFF (ACCESSIBLE)</option>
                            <option value="1" {{ $settings->maintenance_mode ? 'selected' : '' }}>ON (LOCKED)</option>
                        </select>
                    </div>
                </div>

                <div style="margin-top: 3rem; border-top: 1px solid #222; padding-top: 2rem;">
                    <h3 style="margin-bottom: 2rem;">BRANDING ASSETS</h3>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                        <div>
                            <label style="color: #444; font-size: 0.7rem;" class="mono">PLATFORM LOGO (PNG/SVG)</label>
                            <input type="file" name="logo" style="width: 100%; background: #000; border: 1px solid #333; padding: 0.75rem; color: #fff;" class="mono">
                            @if($settings->logo)
                                <div style="margin-top: 1rem; padding: 1rem; background: #111; border: 1px solid #222; display: inline-block;">
                                    <img src="{{ asset('storage/' . $settings->logo) }}" style="max-height: 40px; filter: brightness(0) invert(1);">
                                </div>
                            @endif
                        </div>
                        <div>
                            <label style="color: #444; font-size: 0.7rem;" class="mono">FAVICON (ICO/PNG)</label>
                            <input type="file" name="favicon" style="width: 100%; background: #000; border: 1px solid #333; padding: 0.75rem; color: #fff;" class="mono">
                            @if($settings->favicon)
                                <div style="margin-top: 1rem; padding: 0.5rem; background: #111; border: 1px solid #222; display: inline-block;">
                                    <img src="{{ asset('storage/' . $settings->favicon) }}" style="width: 24px; height: 24px;">
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div style="margin-top: 3rem;">
                    <button type="submit" class="cyber-btn" style="width: 100%; justify-content: center; background: var(--admin-primary); color: white; font-weight: bold;">
                        SAVE ALL CHANGES
                    </button>
                </div>
            </div>

            <div class="admin-card">
                <h3 style="margin-bottom: 2rem;">SERVER HEALTH</h3>
                <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span class="mono" style="font-size: 0.8rem;">FIREWALL</span>
                        <span style="color: #00ff9d;">[ ACTIVE ]</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span class="mono" style="font-size: 0.8rem;">DATABASE</span>
                        <span style="color: #00ff9d;">[ OPTIMIZED ]</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span class="mono" style="font-size: 0.8rem;">STORAGE</span>
                        <span style="color: #ffcc00;">[ 42% USED ]</span>
                    </div>
                    <div style="margin-top: 2rem; padding: 1rem; border: 1px solid #333; background: #000;">
                        <div class="mono" style="font-size: 0.6rem; color: #444; margin-bottom: 0.5rem;">LAST CONFIG SYNC</div>
                        <div class="mono" style="font-size: 0.8rem; color: var(--admin-primary);">{{ $settings->updated_at->format('Y.m.d H:i:s') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
