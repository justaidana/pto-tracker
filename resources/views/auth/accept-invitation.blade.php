@extends('layouts.auth')

@section('title', 'Accept Invitation')
@section('subtitle', 'Set up your account')

@section('content')
    <div style="margin-bottom: 1.5rem; padding: 1rem; background: rgba(99, 102, 241, 0.1); border-radius: 0.5rem; font-size: 0.875rem;">
        <p><strong>Welcome, {{ $user->name }}!</strong></p>
        <p style="color: var(--text-muted); margin-top: 0.25rem;">Choose a password to activate your account.</p>
    </div>

    <form method="POST" action="{{ route('invitation.accept', $token) }}">
        @csrf

        <div class="form-group">
            <label for="email" class="form-label">Email Address</label>
            <input type="email" class="form-input" value="{{ $user->email }}" disabled style="opacity: 0.7;">
        </div>

        <div class="form-group">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" id="password" class="form-input" required autofocus>
            @error('password')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="password_confirmation" class="form-label">Confirm Password</label>
            <input type="password" name="password_confirmation" id="password_confirmation" class="form-input" required>
        </div>

        <button type="submit" class="btn">Activate Account</button>
    </form>
@endsection
