@extends('layouts.app')

@section('content')
    <section class="hero-band">
        <div class="grid-x grid-margin-x align-middle">
            <div class="cell small-12 medium-8">
                <span class="hero-kicker">Profile</span>
                <h2 class="page-title">Change Password</h2>
                <p class="lead">Set a new password for your account. Use at least 8 characters.</p>
            </div>
            <div class="cell small-12 medium-4 text-right">
                <a href="{{ route('profile.edit') }}" class="button back-list-btn">
                    <i class="fa-solid fa-arrow-left"></i>
                    <span>Back to Profile</span>
                </a>
            </div>
        </div>
    </section>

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

            <div class="cell small-12 password-mode-panel">
                <label class="password-mode-title">New Password Setup</label>

                <input id="profile_password_mode_manual" type="radio" name="password_mode" value="manual" @checked(old('password_mode', 'manual') === 'manual')>
                <label for="profile_password_mode_manual">Type password manually</label>

                <input id="profile_password_mode_generate" type="radio" name="password_mode" value="generate" @checked(old('password_mode') === 'generate')>
                <label for="profile_password_mode_generate">Generate a secure password automatically</label>
            </div>

            <div class="cell small-12 medium-6 profile-manual-password-fields">
                <label for="password">New Password</label>
                <input id="password" type="password" name="password" autocomplete="new-password">
            </div>

            <div class="cell small-12 medium-6 profile-manual-password-fields">
                <label for="password_confirmation">Confirm New Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password">
            </div>

            <div class="cell small-12 profile-generate-password-panel">
                <label for="profile_generated_password">Generated Password</label>
                <div class="generated-password-row">
                    <input
                        id="profile_generated_password"
                        type="text"
                        name="generated_password"
                        value="{{ old('generated_password') }}"
                        readonly
                    >
                    <button type="button" class="button secondary generator-action" id="profile_refresh_generated_password">Refresh</button>
                    <button type="button" class="button generator-action" id="profile_copy_generated_password">Copy</button>
                </div>
                <p class="section-copy" id="profile_generated_password_status">Use Refresh to create a new secure password, then Copy to keep it before submitting.</p>
            </div>
        </div>

        <div class="button-group profile-password-actions">
            <button type="submit" class="button">Update Password</button>
        </div>
    </form>
@endsection
