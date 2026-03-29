@extends('layouts.app')

@section('content')
    <div class="patient-detail-container">
        <div class="patient-detail-header">
            <section class="hero-band patient-detail-hero">
                <div class="grid-x grid-margin-x align-middle">
                    <div class="cell small-12 medium-8">
                        <span class="hero-kicker">Patients</span>
                        <h2 class="page-title">{{ $patient->display_name }}</h2>
                        <p class="lead">Review patient profile, emergency contact, and diagnostics.</p>
                    </div>
                    <div class="cell small-12 medium-4 text-right">
                        <div class="patient-detail-actions">
                            <a href="{{ route('patients.index') }}" class="button back-list-btn">
                                <i class="fa-solid fa-arrow-left"></i>
                                <span>Back to Patients List</span>
                            </a>
                            <a href="{{ route('patients.edit', $patient) }}" class="button patient-detail-action edit">Edit</a>
                            <form method="POST" action="{{ route('patients.destroy', $patient) }}" onsubmit="return confirm('Archive this patient?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="button patient-detail-action-btn archive">Archive</button>
                            </form>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <div class="patient-details-grid">
            <div class="patient-details-columns">
                <div>
                <h3 class="patient-section-title">Personal Information</h3>

                <div class="patient-field">
                    <label class="patient-field-label">Last Name</label>
                    <p class="patient-field-value">{{ $patient->last_name ?: 'Not provided' }}</p>
                </div>

                <div class="patient-field">
                    <label class="patient-field-label">First Name</label>
                    <p class="patient-field-value">{{ $patient->first_name ?: 'Not provided' }}</p>
                </div>

                <div class="patient-field">
                    <label class="patient-field-label">Middle Name</label>
                    <p class="patient-field-value">{{ $patient->middle_name ?: 'Not provided' }}</p>
                </div>

                <div class="patient-field">
                    <label class="patient-field-label">Suffix</label>
                    <p class="patient-field-value">{{ $patient->suffix ?: 'Not provided' }}</p>
                </div>
                
                <div class="patient-field">
                    <label class="patient-field-label">Email</label>
                    <p class="patient-field-value">{{ $patient->email ?: 'Not provided' }}</p>
                </div>

                <div class="patient-field">
                    <label class="patient-field-label">Phone</label>
                    <p class="patient-field-value">{{ $patient->phone ?: 'Not provided' }}</p>
                </div>

                <div class="patient-field">
                    <label class="patient-field-label">Date of Birth</label>
                    <p class="patient-field-value">
                        @if ($patient->date_of_birth)
                            {{ $patient->date_of_birth->format('M d, Y') }} (Age: {{ $patient->age }})
                        @else
                            Not provided
                        @endif
                    </p>
                </div>

                <div class="patient-field">
                    <label class="patient-field-label">Gender</label>
                    <p class="patient-field-value">{{ $patient->gender ? ucfirst($patient->gender) : 'Not provided' }}</p>
                </div>

                <div class="patient-field">
                    <label class="patient-field-label">Address</label>
                    <p class="patient-field-value">{{ $patient->address ?: 'Not provided' }}</p>
                </div>

                <div class="patient-member-since">
                    <label class="patient-field-label">Member Since</label>
                    <p class="patient-field-value">{{ $patient->created_at->format('M d, Y') }}</p>
                </div>
                </div>

                <div>
                <h3 class="patient-section-title">Emergency Contact</h3>

                <div class="patient-field">
                    <label class="patient-field-label">Contact Name</label>
                    <p class="patient-field-value">{{ $patient->emergency_contact ?: 'Not provided' }}</p>
                </div>

                <div class="patient-field">
                    <label class="patient-field-label">Phone</label>
                    <p class="patient-field-value">{{ $patient->emergency_phone ?: 'Not provided' }}</p>
                </div>
                </div>
            </div>

            <div>
                <h3 class="patient-section-title">General Diagnotics</h3>
                <div class="patient-diagnostics-card">
                    @if ($patient->medical_history)
                        <p class="patient-diagnostics-text">{{ $patient->medical_history }}</p>
                    @else
                        <p class="patient-diagnostics-empty">No general diagnotics provided</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
