@extends('layouts.app')

@section('content')
    <section class="hero-band">
        <div class="grid-x grid-margin-x align-middle">
            <div class="cell small-12">
                <span class="hero-kicker">Command Center</span>
                <h2 class="page-title">Dashboard</h2>
                <p class="lead">Monitor identity operations, review access distribution, and respond quickly to user activity.</p>
            </div>
        </div>
    </section>

    <div class="grid-x grid-margin-x">
        <div class="cell small-12 medium-6 large-3">
            <div class="callout stat-card">
                <span class="stat-label">Total Users</span>
                <strong class="stat-value">{{ $totalUsers }}</strong>
            </div>
        </div>
        <div class="cell small-12 medium-6 large-3">
            <div class="callout stat-card">
                <span class="stat-label">Super Users</span>
                <strong class="stat-value">{{ $superUserCount }}</strong>
            </div>
        </div>
        <div class="cell small-12 medium-6 large-3">
            <div class="callout stat-card">
                <span class="stat-label">Administrators</span>
                <strong class="stat-value">{{ $administratorCount }}</strong>
            </div>
        </div>
        <div class="cell small-12 medium-6 large-3">
            <div class="callout stat-card">
                <span class="stat-label">Managers</span>
                <strong class="stat-value">{{ $managerCount }}</strong>
            </div>
        </div>
    </div>

    <div class="grid-x grid-margin-x">
        <div class="cell small-12 large-8">
            <div class="callout dashboard-panel">
                <h4>Recent Users</h4>
                <p class="section-copy">Latest accounts provisioned in the system.</p>
                <div class="table-scroll">
                    <table class="stack hover">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Role</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentUsers as $user)
                                <tr>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->username }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td><span class="label">{{ ucwords(str_replace('_', ' ', $user->role)) }}</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4">No users available.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="cell small-12 large-4">
            <div class="callout dashboard-panel">
                <h4>Role Mix</h4>
                <p class="section-copy">Current spread of access tiers across the platform.</p>
                <ul class="no-bullet role-list">
                    <li><span>Super User</span><strong>{{ $superUserCount }}</strong></li>
                    <li><span>Administrator</span><strong>{{ $administratorCount }}</strong></li>
                    <li><span>Manager</span><strong>{{ $managerCount }}</strong></li>
                    <li><span>User</span><strong>{{ $userCount }}</strong></li>
                </ul>
            </div>
        </div>
    </div>
@endsection
