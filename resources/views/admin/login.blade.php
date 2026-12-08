@extends('layouts.auth')

@section('content')
    <div style="text-align: center; margin-bottom: 2rem;">
        <span class="mono" style="background: var(--primary); color: black; padding: 0.2rem 0.5rem; font-size: 0.7rem; font-weight: bold;">ADMIN_ACCESS_ONLY</span>
    </div>
    <h2 style="font-size: 2rem; margin-bottom: 2rem;"><i class="fa-solid fa-shield-halved" style="margin-right: 15px; color: var(--primary);"></i> ADMIN_LOGIN</h2>

    <form action="{{ route('admin.login') }}" method="POST">
        @csrf
        
        <div class="input-group">
            <label for="email"><i class="fa-solid fa-user-shield" style="margin-right: 8px;"></i> ADMIN_ID</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus placeholder="Admin email">
            @error('email')
                <div class="error-msg">{{ $message }}</div>
            @enderror
        </div>

        <div class="input-group">
            <label for="password"><i class="fa-solid fa-key" style="margin-right: 8px;"></i> SECURITY_KEY</label>
            <div class="password-wrapper">
                <input type="password" name="password" id="password" required placeholder="Admin password">
                <i class="fa-solid fa-eye toggle-password" id="eye-icon" onclick="togglePassword('password', 'eye-icon')"></i>
            </div>
            @error('password')
                <div class="error-msg">{{ $message }}</div>
            @enderror
        </div>

        <div style="margin-top: 2.5rem;">
            <button type="submit" class="cyber-btn" style="width: 100%; justify-content: center; background: var(--primary); color: black;">
                <i class="fa-solid fa-unlock" style="margin-right: 10px;"></i> AUTHORIZE_ACCESS
            </button>
        </div>
    </form>
@endsection

@section('footer')
    <a href="/" style="color: var(--text-dim); text-decoration: none;"><i class="fa-solid fa-arrow-left"></i> Back to Home</a>
@endsection
