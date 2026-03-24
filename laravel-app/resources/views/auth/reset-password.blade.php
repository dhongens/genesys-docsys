@extends('layouts.app')

@section('content')
    <section class="auth-surface">
        <div class="auth-header-block">
            <span class="auth-eyebrow">Credential Update</span>
            <h2 class="auth-title">Create a new password</h2>
            <p class="auth-subtitle">Use a strong password with at least 8 characters to secure your account.</p>
        </div>

        @if ($errors->any())
            <div class="callout alert soft-callout">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('password.update') }}" class="auth-form">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <label for="email">Email Address</label>
            <input id="email" type="email" name="email" value="{{ old('email', $email) }}" required autofocus>

            <label for="password">New Password</label>
            <input id="password" type="password" name="password" required>

            <label for="password_confirmation">Confirm Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required>

            <button type="submit" class="button expanded auth-button">Reset Password</button>
        </form>

        <div class="auth-meta-links">
            <a href="{{ route('login') }}">Back to sign in</a>
        </div>
    </section>
@endsection
