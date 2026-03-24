@extends('layouts.app')

@section('content')
    <section class="auth-surface">
        <div class="auth-header-block">
            <span class="auth-eyebrow">Account Recovery</span>
            <h2 class="auth-title">Forgot your password?</h2>
            <p class="auth-subtitle">Enter your email address and we will send you a secure password reset link.</p>
        </div>

        @if (session('status'))
            <div class="callout success soft-callout">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="callout alert soft-callout">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="auth-form">
            @csrf

            <label for="email">Email Address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>

            <button type="submit" class="button expanded auth-button">Send Reset Link</button>
        </form>

        <div class="auth-meta-links">
            <a href="{{ route('login') }}">Back to sign in</a>
        </div>
    </section>
@endsection
