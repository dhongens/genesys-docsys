@extends('layouts.app')

@section('content')
    <div class="grid-x grid-margin-x align-middle section-header">
        <div class="cell small-12 medium-8">
            <span class="hero-kicker">Access Control</span>
            <h3 class="page-title">User Management</h3>
            <p class="section-copy">Create, review, and audit the people who can access Genesys Docsys.</p>
        </div>
        <div class="cell small-12 medium-4 text-right">
            <a href="{{ route('users.create') }}" class="button success">Add User</a>
        </div>
    </div>

    @if (session('status'))
        <div class="callout success">{{ session('status') }}</div>
    @endif

    @if (session('generated_password'))
        <div class="callout warning">
            <strong>Generated password for {{ session('generated_username') }}:</strong>
            {{ session('generated_password') }}
            <br>
            Save it now. This value is only shown once.
        </div>
    @endif

    <div class="callout dashboard-panel">
        <div class="table-scroll">
        <table class="stack hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->username }}</td>
                        <td>{{ $user->email }}</td>
                        <td><span class="label">{{ ucwords(str_replace('_', ' ', $user->role)) }}</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">No users found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </div>
@endsection
