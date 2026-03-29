@extends('layouts.app')

@section('content')
    <section class="hero-band">
        <div class="grid-x grid-margin-x align-middle">
            <div class="cell small-12 medium-8">
                <span class="hero-kicker">Access Control</span>
                <h2 class="page-title">User Management</h2>
                <p class="lead">Create, review, and audit the people who can access Genesys Docsys.</p>
            </div>
            <div class="cell small-12 medium-4 text-right">
                <a href="{{ route('users.create') }}" class="button add-action-btn">
                    <i class="fa-solid fa-user-plus"></i>
                    <span>Add User</span>
                </a>
            </div>
        </div>
    </section>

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

    <div class="user-stats-scroll">
        <div class="grid-x grid-margin-x user-stats-row">
        <div class="cell small-12 medium-6 large-3">
            <a href="{{ route('users.index', ['filter' => 'all']) }}" class="callout stat-card stat-card-link">
                <span class="stat-label">Active Users</span>
                <strong class="stat-value">{{ $totalUsers }}</strong>
            </a>
        </div>
        @if ($canViewSuperUserStats)
            <div class="cell small-12 medium-6 large-3">
                <a href="{{ route('users.index', ['filter' => 'super_user']) }}" class="callout stat-card stat-card-link">
                    <span class="stat-label">Super Users</span>
                    <strong class="stat-value">{{ $superUserCount }}</strong>
                </a>
            </div>
        @endif
        <div class="cell small-12 medium-6 large-3">
            <a href="{{ route('users.index', ['filter' => 'administrator']) }}" class="callout stat-card stat-card-link">
                <span class="stat-label">Administrators</span>
                <strong class="stat-value">{{ $administratorCount }}</strong>
            </a>
        </div>
        <div class="cell small-12 medium-6 large-3">
            <a href="{{ route('users.index', ['filter' => 'manager']) }}" class="callout stat-card stat-card-link">
                <span class="stat-label">Managers</span>
                <strong class="stat-value">{{ $managerCount }}</strong>
            </a>
        </div>
        <div class="cell small-12 medium-6 large-3">
            <a href="{{ route('users.index', ['filter' => 'user']) }}" class="callout stat-card stat-card-link">
                <span class="stat-label">Users</span>
                <strong class="stat-value">{{ $userCount }}</strong>
            </a>
        </div>
        <div class="cell small-12 medium-6 large-3">
            <a href="{{ route('users.index', ['filter' => 'archived']) }}" class="callout stat-card stat-card-link">
                <span class="stat-label">Archived Users</span>
                <strong class="stat-value">{{ $archivedUserCount }}</strong>
            </a>
        </div>
        </div>
    </div>

    <div class="callout dashboard-panel">
        <form method="GET" action="{{ route('users.index') }}" class="grid-x grid-margin-x align-bottom users-filter-form">
            <div class="cell small-12 medium-4">
                <label for="filter">Show</label>
                <select name="filter" id="filter" onchange="this.form.submit()">
                    <option value="all" {{ $currentFilter === 'all' ? 'selected' : '' }}>All Users</option>
                    <option value="active" {{ $currentFilter === 'active' ? 'selected' : '' }}>Active Users Only</option>
                    <option value="archived" {{ $currentFilter === 'archived' ? 'selected' : '' }}>Archived Users Only</option>
                    @if ($canViewSuperUserStats)
                        <option value="super_user" {{ $currentFilter === 'super_user' ? 'selected' : '' }}>Super User Only</option>
                    @endif
                    <option value="administrator" {{ $currentFilter === 'administrator' ? 'selected' : '' }}>Administrator Only</option>
                    <option value="user" {{ $currentFilter === 'user' ? 'selected' : '' }}>User Only</option>
                    <option value="manager" {{ $currentFilter === 'manager' ? 'selected' : '' }}>Manager Only</option>
                </select>
            </div>
        </form>
    </div>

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
                    <th>Status</th>
                    <th>Actions</th>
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
                        <td>
                            @if ($supportsUserStatus)
                                <span class="label {{ $user->is_active ? 'success' : 'warning' }}">{{ $user->is_active ? 'Active' : 'Inactive' }}</span>
                            @else
                                <span class="label secondary">N/A</span>
                            @endif
                        </td>
                        <td>
                            <div class="user-actions">
                                <a href="{{ route('users.edit', $user) }}" class="button tiny secondary user-action-btn">Edit</a>

                                @if (auth()->id() !== $user->id)
                                    @if ($supportsUserStatus)
                                    <form method="POST" action="{{ route('users.toggle-active', $user) }}" class="inline-form" onsubmit="return confirm('Change this user status?');">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="button tiny {{ $user->is_active ? 'warning' : 'success' }} user-action-btn">
                                            {{ $user->is_active ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>
                                    @endif

                                    <form method="POST" action="{{ route('users.destroy', $user) }}" class="inline-form" onsubmit="return confirm('Archive this user account and set it inactive?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="button tiny alert user-action-btn">Archive</button>
                                    </form>
                                @else
                                    <span class="user-self-note">Current User</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">No users found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </div>
@endsection
