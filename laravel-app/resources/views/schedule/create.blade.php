@extends('layouts.app')

@section('content')
    <div class="schedule-form-container">
        <section class="hero-band schedule-form-hero">
            <div class="grid-x grid-margin-x align-middle">
                <div class="cell small-12 medium-8">
                    <span class="hero-kicker">Schedule</span>
                    <h2 class="page-title">Add New Schedule</h2>
                    <p class="lead">Create a new appointment entry with time and details.</p>
                </div>
                <div class="cell small-12 medium-4 text-right">
                    <a href="{{ route('schedule.index') }}" class="button back-list-btn">
                        <i class="fa-solid fa-arrow-left"></i>
                        <span>Back to Schedule List</span>
                    </a>
                </div>
            </div>
        </section>

        @if ($errors->any())
            <div class="callout alert schedule-error-callout">
                <h5>There were some errors with your input:</h5>
                <ul class="schedule-error-list">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('schedule.store') }}" class="schedule-form">
            @csrf

            <div class="form-group">
                <label for="patient_name">
                    Patient Name <span class="schedule-required">*</span>
                </label>
                <input type="text" id="patient_name" name="patient_name" 
                       value="{{ old('patient_name') }}"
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
                       value="{{ old('date') }}"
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
                       value="{{ old('time') }}"
                       class="form-control"
                       required>
                @error('time')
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
                          class="form-control">{{ old('diagnostic_details') }}</textarea>
                @error('diagnostic_details')
                    <span class="schedule-error-text">{{ $message }}</span>
                @enderror
            </div>

            <div class="schedule-form-actions">
                <button type="submit" class="button">Create Schedule</button>
                <a href="{{ route('schedule.index') }}" class="button secondary button-link">Cancel</a>
            </div>
        </form>
    </div>
@endsection
