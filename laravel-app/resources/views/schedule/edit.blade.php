@extends('layouts.app')

@section('content')
    <div class="schedule-form-container">
        <div class="section-header">
            <span class="hero-kicker">Schedule</span>
            <h3 class="page-title">Edit Schedule</h3>
            <p class="section-copy">Update appointment timing, status, and details.</p>
        </div>

        @if ($errors->any())
            <div class="callout alert">
                <h5>There were some errors with your input:</h5>
                <ul class="schedule-error-list">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('schedule.update', $schedule) }}" class="schedule-form">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="patient_name">
                    Patient Name <span class="schedule-required">*</span>
                </label>
                <input type="text" id="patient_name" name="patient_name" 
                       value="{{ old('patient_name', $schedule->patient_name) }}"
                       placeholder="Enter patient name"
                       class="form-control"
                       required>
                @error('patient_name')
                    <span class="schedule-error-text">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="date">
                    Date <span class="schedule-required">*</span>
                </label>
                <input type="date" id="date" name="date" 
                       value="{{ old('date', $schedule->scheduled_at->format('Y-m-d')) }}"
                       class="form-control"
                       required>
                @error('date')
                    <span class="schedule-error-text">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="time">
                    Time <span class="schedule-required">*</span>
                </label>
                <input type="time" id="time" name="time" 
                       value="{{ old('time', $schedule->scheduled_at->format('H:i')) }}"
                       class="form-control"
                       required>
                @error('time')
                    <span class="schedule-error-text">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="status">
                    Status <span class="schedule-required">*</span>
                </label>
                <select id="status" name="status" 
                        class="form-control"
                        required>
                    <option value="pending" {{ old('status', $schedule->status) === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="completed" {{ old('status', $schedule->status) === 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="cancelled" {{ old('status', $schedule->status) === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
                @error('status')
                    <span class="schedule-error-text">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="diagnostic_details">
                    Diagnostic Details
                </label>
                <textarea id="diagnostic_details" name="diagnostic_details" 
                          placeholder="Enter short diagnostic details"
                          rows="5"
                          class="form-control">{{ old('diagnostic_details', $schedule->diagnostic_details) }}</textarea>
                @error('diagnostic_details')
                    <span class="schedule-error-text">{{ $message }}</span>
                @enderror
            </div>

            <div class="schedule-form-actions">
                <button type="submit" class="button">Update Schedule</button>
                <a href="{{ route('schedule.index') }}" class="button secondary button-link">Cancel</a>
                <form method="POST" action="{{ route('schedule.destroy', $schedule) }}" class="inline-form" onsubmit="return confirm('Are you sure you want to delete this schedule?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="button alert">Delete</button>
                </form>
            </div>
        </form>
    </div>
@endsection
