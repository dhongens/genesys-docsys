@extends('layouts.app')

@section('content')
    <div class="schedule-container">
        <section class="hero-band schedule-hero">
            <div class="grid-x grid-margin-x align-middle">
                <div class="cell small-12 medium-8">
                    <span class="hero-kicker">Planning</span>
                    <h2 class="page-title">Schedule</h2>
                    <p class="lead">Track appointments and manage diagnostic schedules.</p>
                </div>
                <div class="cell small-12 medium-4 text-right">
                    <a href="{{ route('schedule.create') }}" class="button add-action-btn">
                        <i class="fa-solid fa-calendar-plus"></i>
                        <span>Add Schedule</span>
                    </a>
                </div>
            </div>
        </section>

        <div class="schedule-controls">
            <div class="view-switcher">
                <a href="{{ route('schedule.index', ['view' => 'daily']) }}" 
                   class="button {{ request()->query('view', 'monthly') === 'daily' ? 'is-active' : '' }}">
                    Daily
                </a>
                <a href="{{ route('schedule.index', ['view' => 'weekly']) }}" 
                   class="button {{ request()->query('view') === 'weekly' ? 'is-active' : '' }}">
                    Weekly
                </a>
                <a href="{{ route('schedule.index', ['view' => 'monthly']) }}" 
                   class="button {{ request()->query('view') === 'monthly' || request()->query('view') === '' ? 'is-active' : '' }}">
                    Monthly
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="callout success" role="alert">
                {{ session('success') }}
            </div>
        @endif

        @yield('schedule-content')
    </div>

@endsection
