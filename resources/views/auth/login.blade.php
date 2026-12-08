@extends('layouts.auth')

@section('content')
    <h2 style="font-size: 2rem; margin-bottom: 2rem;"><i class="fa-solid fa-lock" style="margin-right: 15px; color: var(--primary);"></i> SIGN IN</h2>

    <form action="{{ route('login') }}" method="POST">
        @csrf
        
        <div class="input-group">
            <label for="email"><i class="fa-solid fa-envelope" style="margin-right: 8px;"></i> EMAIL ADDRESS</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus placeholder="Enter your email">
            @error('email')
                <div class="error-msg">{{ $message }}</div>
            @enderror
        </div>

        <div class="input-group">
            <label for="password"><i class="fa-solid fa-key" style="margin-right: 8px;"></i> PASSWORD</label>
            <div class="password-wrapper">
                <input type="password" name="password" id="password" required placeholder="Enter your password">
                <i class="fa-solid fa-eye toggle-password" id="eye-icon" onclick="togglePassword('password', 'eye-icon')"></i>
            </div>
            @error('password')
                <div class="error-msg">{{ $message }}</div>
            @enderror
        </div>

        <div style="margin-top: 2.5rem;">
            <button type="submit" class="cyber-btn" style="width: 100%; justify-content: center;">
                <i class="fa-solid fa-right-to-bracket" style="margin-right: 10px;"></i> SIGN IN
            </button>
        </div>
    </form>
@endsection

@section('footer')
    <span style="color: var(--text-dim);">Don't have an account?</span> 
    <a href="{{ route('register') }}" style="color: var(--primary); text-decoration: none;"><i class="fa-solid fa-user-plus"></i> Create Account</a>
@endsection
