@extends('schedule.index')

@section('schedule-content')
    <div class="navigation-buttons">
        <form method="GET" action="{{ route('schedule.index') }}" class="inline-form">
            <input type="hidden" name="view" value="weekly">
            <input type="hidden" name="year" value="{{ $year }}">
            <input type="hidden" name="week" value="{{ $week - 1 }}">
            <button type="submit" class="button secondary">← Previous Week</button>
        </form>
        <span class="schedule-nav-title">{{ $weekRange }}</span>
        <form method="GET" action="{{ route('schedule.index') }}" class="inline-form">
            <input type="hidden" name="view" value="weekly">
            <input type="hidden" name="year" value="{{ $year }}">
            <input type="hidden" name="week" value="{{ $week + 1 }}">
            <button type="submit" class="button secondary">Next Week →</button>
        </form>
    </div>

    <div class="weekly-grid">
        @foreach ($weekDays as $dayInfo)
            <div class="weekly-day-column {{ $dayInfo['date']->isWeekend() ? 'weekend-day' : '' }} {{ $dayInfo['date']->isToday() ? 'today-day' : '' }}">
                <div class="weekly-day-header {{ $dayInfo['date']->isWeekend() ? 'weekend-day' : '' }}">
                    <div>{{ $dayInfo['dayName'] }}</div>
                    <div class="weekly-day-number {{ $dayInfo['date']->isToday() ? 'today-date' : '' }}">{{ $dayInfo['dayNumber'] }}</div>
                </div>
                <div class="weekly-day-body">
                    @if ($dayInfo['schedules']->count() > 0)
                        @foreach ($dayInfo['schedules'] as $hour => $scheduleGroup)
                            @foreach ($scheduleGroup as $schedule)
                                <div class="hourly-schedule">
                                    <div class="time">{{ $schedule->getTimeStringAttribute() }}</div>
                                    <div class="patient"><strong>{{ $schedule->patient_name }}</strong></div>
                                    @if ($schedule->diagnostic_details)
                                        <div class="patient weekly-diagnostic-text">
                                            {{ Str::limit($schedule->diagnostic_details, 40) }}
                                        </div>
                                    @endif
                                    <div class="weekly-actions">
                                        <a href="{{ route('schedule.edit', $schedule) }}" class="edit-link">Edit</a> |
                                        <form method="POST" action="{{ route('schedule.destroy', $schedule) }}" class="inline-form" onsubmit="return confirm('Delete this schedule?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="weekly-delete-btn">Delete</button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        @endforeach
                    @else
                        <div class="schedule-grid-empty">
                            No schedules
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
@endsection
