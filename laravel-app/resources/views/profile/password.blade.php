@extends('layouts.app')

@section('content')
    <div class="section-header">
        <span class="hero-kicker">Profile</span>
        <h3 class="page-title">Change Password</h3>
        <p class="section-copy">Set a new password for your account. Use at least 8 characters.</p>
    </div>

    @if (session('status'))
        <div class="callout success soft-callout">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="callout alert">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('profile.password.update') }}" class="callout dashboard-panel form-panel">
        @csrf
        @method('PUT')

        <div class="grid-x grid-margin-x">
            <div class="cell small-12 medium-6">
                <label for="current_password">Current Password</label>
                <input id="current_password" type="password" name="current_password" autocomplete="current-password" required>
            </div>

            <div class="cell small-12 medium-6"></div>

            <div class="cell small-12 medium-6">
                <label for="password">New Password</label>
                <input id="password" type="password" name="password" autocomplete="new-password" required>
            </div>

            <div class="cell small-12 medium-6">
                <label for="password_confirmation">Confirm New Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" required>
            </div>
        </div>

        <div class="button-group">
            <button type="submit" class="button">Update Password</button>
            <a href="{{ route('profile.edit') }}" class="button secondary">Back to Profile</a>
        </div>
    </form>
@endsection
