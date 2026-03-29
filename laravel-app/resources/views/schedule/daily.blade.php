@extends('schedule.index')

@section('schedule-content')
    <div class="navigation-buttons">
        <form method="GET" action="{{ route('schedule.index') }}" class="inline-form">
            <input type="hidden" name="view" value="daily">
            <input type="hidden" name="date" value="{{ now()->createFromFormat('Y-m-d', $date->toDateString())->subDay()->toDateString() }}">
            <button type="submit" class="button secondary">← Previous Day</button>
        </form>
        <span class="schedule-nav-title">{{ $dateFormatted }}</span>
        <form method="GET" action="{{ route('schedule.index') }}" class="inline-form">
            <input type="hidden" name="view" value="daily">
            <input type="hidden" name="date" value="{{ now()->createFromFormat('Y-m-d', $date->toDateString())->addDay()->toDateString() }}">
            <button type="submit" class="button secondary">Next Day →</button>
        </form>
    </div>

    <div class="schedule-section">
        @forelse ($hours as $hourKey => $hourSchedules)
            <div class="daily-hour-block">
                <div class="daily-hour-time">{{ $hourKey }}:00</div>
                <div class="daily-hour-schedules">
                    @if ($hourSchedules->count() > 0)
                        @foreach ($hourSchedules as $schedule)
                            <div class="daily-schedule-item">
                                <div class="patient-name">{{ $schedule->patient_name }}</div>
                                <div class="daily-time">{{ $schedule->getTimeStringAttribute() }}</div>
                                @if ($schedule->diagnostic_details)
                                    <div class="diagnostic">{{ Str::limit($schedule->diagnostic_details, 80) }}</div>
                                @endif
                                <div class="schedule-actions">
                                    <a href="{{ route('schedule.edit', $schedule) }}" class="schedule-edit-link">Edit</a>
                                    <form method="POST" action="{{ route('schedule.destroy', $schedule) }}" class="inline-form" onsubmit="return confirm('Delete this schedule?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Delete">✕</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="schedule-muted-note">-</div>
                    @endif
                </div>
            </div>
        @empty
            <p>No schedules for this day</p>
        @endforelse
    </div>
@endsection
