@extends('layouts.app')

@section('content')
    <section class="hero-band">
        <div class="grid-x grid-margin-x align-middle">
            <div class="cell small-12 medium-8">
                <span class="hero-kicker">Access Control</span>
                <h2 class="page-title">Edit User</h2>
                <p class="lead">Update role, credentials, and profile details for this account.</p>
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

    <form method="POST" action="{{ route('users.update', $user) }}" enctype="multipart/form-data" class="callout dashboard-panel form-panel">
        @csrf
        @method('PUT')

        <div class="grid-x grid-margin-x">
            <div class="cell small-12 medium-6">
                <label for="name">Name</label>
                <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required>
            </div>

            <div class="cell small-12 medium-6">
                <label for="username">Username</label>
                <input id="username" type="text" name="username" value="{{ old('username', $user->username) }}" required>
            </div>

            <div class="cell small-12 medium-6">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required>
            </div>

            <div class="cell small-12 medium-6">
                <label for="role">Type</label>
                <select id="role" name="role" required>
                    @foreach ($roles as $role)
                        <option value="{{ $role }}" @selected(old('role', $user->role) === $role)>{{ ucwords(str_replace('_', ' ', $role)) }}</option>
                    @endforeach
                </select>
            </div>

            <div class="cell small-12">
                <label>Profile Picture</label>
                <label for="profile_picture" class="button">Upload Picture</label>
                <input type="file" id="profile_picture" name="profile_picture" accept="image/jpeg,image/png,image/gif,image/webp" class="show-for-sr">
                <p class="section-copy user-picture-hint">Accepted formats: JPEG, PNG, GIF, WebP. Max size: 2 MB.</p>
            </div>
        </div>

        <div class="button-group">
            <button type="submit" class="button">Update User</button>
        </div>
    </form>
@endsection
