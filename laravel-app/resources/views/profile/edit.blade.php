@extends('layouts.app')

@section('content')
    <div class="hero-band section-header">
        <div class="grid-x grid-margin-x align-middle">
            <div class="cell small-12 medium-8">
                <span class="hero-kicker">Profile</span>
                <h3 class="page-title">Your Profile</h3>
                <p class="section-copy">Update your account information used to sign in and identify you in the workspace.</p>
            </div>
            <div class="cell small-12 medium-4 text-right">
                <a href="{{ route('profile.password.edit') }}" class="button add-action-btn">
                    <i class="fa-solid fa-key"></i> Change Password
                </a>
            </div>
        </div>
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

    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="callout dashboard-panel form-panel">
        @csrf
        @method('PUT')

        <div class="grid-x grid-margin-x">
            <div class="cell small-12">
                <div class="profile-picture-row">
                    <div class="user-picture-container">
                        <img src="{{ $user->getProfilePictureUrl() }}" alt="{{ $user->name }}" class="user-picture-display">
                    </div>

                    <div class="profile-picture-controls">
                        <label>Profile Picture</label>
                        <label for="profile_picture" class="button">Upload Picture</label>
                        <input type="file" id="profile_picture" name="profile_picture" accept="image/jpeg,image/png,image/gif,image/webp" class="show-for-sr">
                        <p class="section-copy user-picture-hint">Accepted formats: JPEG, PNG, GIF, WebP. Max size: 2 MB.</p>
                    </div>
                </div>
            </div>

            <div class="cell small-12 medium-6">
                <label for="name">Full Name</label>
                <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required>
            </div>

            <div class="cell small-12 medium-6">
                <label for="username">Username</label>
                <input id="username" type="text" name="username" value="{{ old('username', $user->username) }}" required>
            </div>

            <div class="cell small-12 medium-6">
                <label for="email">Email Address</label>
                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required>
            </div>

            <div class="cell small-12 medium-6">
                <label for="role_display">Role</label>
                <input id="role_display" type="text" value="{{ ucwords(str_replace('_', ' ', $user->role)) }}" disabled>
            </div>
        </div>

        <div class="button-group">
            <button type="submit" class="button">Save Profile</button>
        </div>
    </form>
@endsection
