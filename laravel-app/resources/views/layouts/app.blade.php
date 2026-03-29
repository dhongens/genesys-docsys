<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Genesys Docsys' }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('img/docsys.svg') }}">
    <link rel="stylesheet" href="{{ asset('css/foundation.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="{{ asset('css/template.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @if (request()->routeIs('dashboard'))
        <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    @endif
    @if (request()->routeIs('profile.*'))
        <link rel="stylesheet" href="{{ asset('css/profile.css') }}">
    @endif
    @if (request()->routeIs('users.*'))
        <link rel="stylesheet" href="{{ asset('css/users.css') }}">
    @endif
    @if (request()->routeIs('settings.*'))
        <link rel="stylesheet" href="{{ asset('css/settings.css') }}">
    @endif
    @if (request()->routeIs('patients.*'))
        <link rel="stylesheet" href="{{ asset('css/patients.css') }}">
    @endif
    @if (request()->routeIs('schedule.*'))
        <link rel="stylesheet" href="{{ asset('css/schedule.css') }}">
    @endif
</head>
<body class="app-shell">
    @auth
        @php
            $company = \App\Models\CompanySetting::query()->first();
            $companyName = $company?->company_name ?: 'GeneSys';
            $companyLogoPath = $company?->logo_path ? asset($company->logo_path) : null;
        @endphp
        <div class="grid-container fluid">
            <div class="app-layout" data-app-layout>
                <aside class="sidebar-shell" id="app-sidebar">
                    <div class="sidebar-brand">
                        <img src="{{ asset('img/docsys.svg') }}" alt="Docsys" class="sidebar-brand-logo">
                        <div class="sidebar-brand-text">
                            <span class="brand-kicker">Genesys</span>
                            <h4>Docsys</h4>
                        </div>
                    </div>

                    <ul class="vertical menu sidebar-menu">
                        <li class="{{ request()->routeIs('dashboard') ? 'is-active' : '' }}">
                            <a href="{{ route('dashboard') }}">Dashboard</a>
                        </li>
                        <li class="sidebar-section-label">Main System</li>
                        <li class="sidebar-submenu-item {{ request()->routeIs('schedule.*') ? 'is-active' : '' }}">
                            <a href="{{ route('schedule.index') }}">Schedule</a>
                        </li>
                        <li class="sidebar-submenu-item {{ request()->routeIs('patients.*') ? 'is-active' : '' }}">
                            <a href="{{ route('patients.index') }}">Patients</a>
                        </li>
                        @if (auth()->user()->canAccessUserManagement())
                            <li class="sidebar-section-label">Settings</li>
                        @endif

                        @if (auth()->user()->canAccessCompanySettings())
                            <li class="sidebar-submenu-item {{ request()->routeIs('settings.company.*') ? 'is-active' : '' }}">
                                <a href="{{ route('settings.company.edit') }}">Company</a>
                            </li>
                        @endif

                        @if (auth()->user()->canAccessUserManagement())
                            <li class="sidebar-submenu-item {{ request()->routeIs('users.*') ? 'is-active' : '' }}">
                                <a href="{{ route('users.index') }}">Users</a>
                            </li>
                        @endif
                    </ul>
                </aside>

                <div class="workspace-shell">
                    <header class="topbar-shell panel-shell">
                        <div class="topbar-left">
                            <button type="button" class="sidebar-toggle" id="sidebar_toggle" aria-controls="app-sidebar" aria-expanded="true" aria-label="Toggle side menu">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M4 7h16M4 12h16M4 17h16" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="2"></path>
                                </svg>
                            </button>

                            <a href="{{ route('dashboard') }}" class="topbar-brand {{ $companyLogoPath ? 'has-logo' : '' }}" @if ($companyLogoPath) data-logo-mode-target @endif>
                                <span class="topbar-brand-mark {{ $companyLogoPath ? 'is-logo' : '' }}" @if ($companyLogoPath) data-brand-mark @endif>
                                    @if ($companyLogoPath)
                                        <img src="{{ $companyLogoPath }}" alt="{{ $companyName }}" class="topbar-brand-logo">
                                    @else
                                        <svg viewBox="0 0 24 24" class="topbar-brand-icon" aria-hidden="true">
                                            <path d="M4 7.5 12 3l8 4.5V16L12 21 4 16V7.5Zm8 0L7 10.3v2.9l5 2.8 5-2.8v-2.9l-5-2.8Z" fill="currentColor"></path>
                                        </svg>
                                    @endif
                                </span>
                                <span class="topbar-brand-copy" data-brand-copy>{{ $companyName }}</span>
                                @if ($companyLogoPath)
                                    <img src="{{ $companyLogoPath }}" alt="{{ $companyName }}" class="topbar-brand-wide-logo" data-brand-wide-logo hidden>
                                @endif
                            </a>
                        </div>

                        <div class="topbar-user">
                            <img src="{{ auth()->user()->getProfilePictureUrl() }}" alt="{{ auth()->user()->name }}" class="topbar-user-avatar">

                            <div class="topbar-user-meta">
                                <strong>{{ auth()->user()->name }}</strong>
                                <span>{{ ucwords(str_replace('_', ' ', auth()->user()->role)) }}</span>
                            </div>

                            <details class="profile-menu">
                                <summary>
                                    <span>Profile</span>
                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="m7 10 5 5 5-5" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                                    </svg>
                                </summary>

                                <div class="profile-menu-panel">
                                    <a href="{{ route('profile.edit') }}">Edit Profile</a>
                                    <a href="{{ route('profile.password.edit') }}">Change Password</a>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="profile-menu-action">Log Out</button>
                                    </form>
                                </div>
                            </details>
                        </div>
                    </header>

                    <main class="content-shell">
                        <div class="callout panel-shell">
                            @yield('content')
                        </div>
                    </main>
                </div>
            </div>
        </div>
    @endauth

    @guest
        <div class="grid-container">
            <div class="callout panel-shell auth-panel">
                @yield('content')
            </div>
        </div>
    @endguest

    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <script src="{{ asset('js/what-input.min.js') }}"></script>
    <script src="{{ asset('js/foundation.min.js') }}"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    @if (request()->routeIs('dashboard'))
        <script src="{{ asset('js/dashboard.js') }}"></script>
    @endif
    @if (request()->routeIs('profile.*'))
        <script src="{{ asset('js/profile.js') }}"></script>
    @endif
    @if (request()->routeIs('users.*'))
        <script src="{{ asset('js/users.js') }}"></script>
    @endif
    @if (request()->routeIs('settings.*'))
        <script src="{{ asset('js/settings.js') }}"></script>
    @endif
    @if (request()->routeIs('patients.*'))
        <script src="{{ asset('js/patients.js') }}"></script>
    @endif
    @if (request()->routeIs('schedule.*'))
        <script src="{{ asset('js/schedule.js') }}"></script>
    @endif
</body>
</html>
