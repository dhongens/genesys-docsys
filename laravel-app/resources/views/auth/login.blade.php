@extends('layouts.app')

@section('content')
    <section class="auth-surface">
        <div class="auth-header-block">
            <span class="auth-eyebrow">Secure Workspace</span>
            <h2 class="auth-title">Welcome to Genesys Docsys</h2>
            <p class="auth-subtitle">Sign in to manage accounts, review dashboard activity, and maintain secure user access.</p>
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

        <form method="POST" action="{{ route('login.attempt') }}" class="auth-form">
            @csrf

            <label for="login">Email or Username</label>
            <input id="login" type="text" name="login" value="{{ old('login') }}" required autofocus>

            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>

            <div class="grid-x align-middle auth-helpers">
                <div class="cell shrink">
                    <input id="remember" type="checkbox" name="remember" value="1">
                    <label for="remember">Remember me</label>
                </div>
                <div class="cell auto text-right">
                    <a href="{{ route('password.request') }}">Forgot password?</a>
                </div>
            </div>

            <button type="submit" class="button expanded auth-button">Sign In</button>
        </form>
    </section>
@endsection
