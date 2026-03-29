@extends('schedule.index')

@section('schedule-content')
    <div class="navigation-buttons">
        <form method="GET" action="{{ route('schedule.index') }}" class="inline-form">
            <input type="hidden" name="view" value="monthly">
            <input type="hidden" name="year" value="{{ $year }}">
            <input type="hidden" name="month" value="{{ max(1, $month - 1) }}">
            <button type="submit" class="button secondary">← Previous</button>
        </form>
        <span class="schedule-nav-title">{{ $monthName }}</span>
        <form method="GET" action="{{ route('schedule.index') }}" class="inline-form">
            <input type="hidden" name="view" value="monthly">
            <input type="hidden" name="year" value="{{ $year }}">
            <input type="hidden" name="month" value="{{ min(12, $month + 1) }}">
            <button type="submit" class="button secondary">Next →</button>
        </form>
    </div>

    <div class="calendar-grid">
        <div class="calendar-header">Sun</div>
        <div class="calendar-header">Mon</div>
        <div class="calendar-header">Tue</div>
        <div class="calendar-header">Wed</div>
        <div class="calendar-header">Thu</div>
        <div class="calendar-header">Fri</div>
        <div class="calendar-header">Sat</div>

        @foreach ($calendarDays as $day)
            @if ($day === null)
                <div class="calendar-day other-month"></div>
            @else
                <div class="calendar-day {{ $day->isWeekend() ? 'weekend-day' : '' }} {{ $day->isToday() ? 'today-day' : '' }}">
                    <div class="calendar-day-number {{ $day->isToday() ? 'today-date' : '' }}">{{ $day->day }}</div>
                    @if (isset($schedule_counts[$day->toDateString()]) && $schedule_counts[$day->toDateString()] > 0)
                        <div class="calendar-day-summary">
                            <span class="schedule-badge">
                                {{ $schedule_counts[$day->toDateString()] }} schedule(s)
                            </span>
                        </div>
                    @endif
                </div>
            @endif
        @endforeach
    </div>

    @if ($schedules->count() > 0)
        <div class="schedule-section">
            <h3>All Schedules for {{ $monthName }}</h3>
            <table class="schedule-list-table">
                <thead>
                    <tr>
                        <th>Date & Time</th>
                        <th>Patient Name</th>
                        <th>Diagnostic Details</th>
                        <th class="actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($schedules as $schedule)
                        <tr>
                            <td>{{ $schedule->scheduled_at->format('M d, Y H:i') }}</td>
                            <td>{{ $schedule->patient_name }}</td>
                            <td>{{ Str::limit($schedule->diagnostic_details, 50) }}</td>
                            <td class="actions">
                                <a href="{{ route('schedule.edit', $schedule) }}" class="button small">Edit</a>
                                <form method="POST" action="{{ route('schedule.destroy', $schedule) }}" class="inline-form" onsubmit="return confirm('Are you sure?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="button small alert">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
