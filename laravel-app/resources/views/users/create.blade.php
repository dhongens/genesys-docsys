@extends('layouts.app')

@section('content')
    <section class="hero-band">
        <div class="grid-x grid-margin-x align-middle">
            <div class="cell small-12 medium-8">
                <span class="hero-kicker">Provisioning</span>
                <h2 class="page-title">Create User</h2>
                <p class="lead">Set the role, credentials, and email identity for a new team member.</p>
            </div>
            <div class="cell small-12 medium-4 text-right">
                <a href="{{ route('users.index') }}" class="button back-list-btn">
                    <i class="fa-solid fa-arrow-left"></i>
                    <span>Back to User List</span>
                </a>
            </div>
        </div>
    </section>

    @if ($errors->any())
        <div class="callout alert">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('users.store') }}" enctype="multipart/form-data" class="callout dashboard-panel form-panel">
        @csrf

        <div class="grid-x grid-margin-x">
            <div class="cell small-12 medium-6">
                <label for="name">Name</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required>
            </div>

            <div class="cell small-12 medium-6">
                <label for="username">Username</label>
                <input id="username" type="text" name="username" value="{{ old('username') }}" required>
            </div>

            <div class="cell small-12 medium-6">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required>
            </div>

            <div class="cell small-12 medium-6">
                <label for="role">Type</label>
                <select id="role" name="role" required>
                    @foreach ($roles as $role)
                        <option value="{{ $role }}" @selected(old('role') === $role)>{{ ucwords(str_replace('_', ' ', $role)) }}</option>
                    @endforeach
                </select>
            </div>

            <div class="cell small-12">
                <label>Profile Picture</label>
                <label for="profile_picture" class="button">Upload Picture</label>
                <input type="file" id="profile_picture" name="profile_picture" accept="image/jpeg,image/png,image/gif,image/webp" class="show-for-sr">
                <p class="section-copy user-picture-hint">Accepted formats: JPEG, PNG, GIF, WebP. Max size: 2 MB.</p>
            </div>

            <div class="cell small-12 password-mode-panel">
                <label class="password-mode-title">Password Setup</label>

                <input id="password_mode_manual" type="radio" name="password_mode" value="manual" @checked(old('password_mode', 'manual') === 'manual')>
                <label for="password_mode_manual">Type password manually</label>

                <input id="password_mode_generate" type="radio" name="password_mode" value="generate" @checked(old('password_mode') === 'generate')>
                <label for="password_mode_generate">Generate a secure password automatically</label>
            </div>

            <div class="cell small-12 medium-6 manual-password-fields">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" autocomplete="new-password">
            </div>

            <div class="cell small-12 medium-6 manual-password-fields">
                <label for="password_confirmation">Confirm Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password">
            </div>

            <div class="cell small-12 generate-password-panel">
                <label for="generated_password">Generated Password</label>
                <div class="generated-password-row">
                    <input
                        id="generated_password"
                        type="text"
                        name="generated_password"
                        value="{{ old('generated_password') }}"
                        readonly
                    >
                    <button type="button" class="button secondary generator-action" id="refresh_generated_password">Refresh</button>
                    <button type="button" class="button generator-action" id="copy_generated_password">Copy</button>
                </div>
                <p class="section-copy" id="generated_password_status">Use Refresh to create a new secure password, then Copy to share it safely.</p>
            </div>
        </div>

        <div class="button-group">
            <button type="submit" class="button">Create User</button>
        </div>
    </form>
@endsection
