@extends('layouts.app')

@section('content')
    <div class="patient-form-nav">
        <a href="{{ route('patients.index') }}" class="button back-list-btn">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Back to Patients List</span>
        </a>
    </div>

    <div class="patient-form-container">
        <div class="section-header">
            <span class="hero-kicker">Patients</span>
            <h3 class="page-title">Edit Patient</h3>
            <p class="section-copy">Update personal, medical, and emergency information.</p>
        </div>

        @if ($errors->any())
            <div class="callout alert patient-error-callout">
                <h5>There were some errors with your input:</h5>
                <ul class="patient-error-list">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('patients.update', $patient) }}" class="patient-form">
            @csrf
            @method('PUT')

            <div class="form-row name-row">
                <div class="form-group">
                    <label for="last_name">
                        Last Name <span class="field-required">*</span>
                    </label>
                    <input type="text" id="last_name" name="last_name" 
                           value="{{ old('last_name', $patient->last_name) }}"
                           placeholder="Enter last name"
                           class="form-control"
                           required>
                    @error('last_name')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="first_name">
                        First Name <span class="field-required">*</span>
                    </label>
                    <input type="text" id="first_name" name="first_name" 
                           value="{{ old('first_name', $patient->first_name) }}"
                           placeholder="Enter first name"
                           class="form-control"
                           required>
                    @error('first_name')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="middle_name">
                        Middle Name
                    </label>
                    <input type="text" id="middle_name" name="middle_name" 
                           value="{{ old('middle_name', $patient->middle_name) }}"
                           placeholder="Enter middle name"
                           class="form-control">
                    @error('middle_name')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="suffix">
                        Suffix
                    </label>
                    <input type="text" id="suffix" name="suffix" 
                           value="{{ old('suffix', $patient->suffix) }}"
                           minlength="5"
                           maxlength="10"
                           placeholder="e.g. SR123"
                           class="form-control">
                    @error('suffix')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-row top-gap">
                <div class="form-group">
                    <label for="email">
                        Email
                    </label>
                    <input type="email" id="email" name="email" 
                           value="{{ old('email', $patient->email) }}"
                           placeholder="example@email.com"
                           class="form-control">
                    @error('email')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="phone">
                        Phone
                    </label>
                    <input type="tel" id="phone" name="phone" 
                           value="{{ old('phone', $patient->phone) }}"
                           placeholder="+1 (555) 000-0000"
                           class="form-control">
                    @error('phone')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-row top-gap">
                <div class="form-group">
                    <label for="date_of_birth">
                        Date of Birth
                    </label>
                    <input type="date" id="date_of_birth" name="date_of_birth" 
                               value="{{ old('date_of_birth', $patient->date_of_birth ? $patient->date_of_birth->format('Y-m-d') : now()->format('Y-m-d')) }}"
                                   max="{{ now()->format('Y-m-d') }}"
                               onfocus="if (typeof this.showPicker === 'function') this.showPicker()"
                               onclick="if (typeof this.showPicker === 'function') this.showPicker()"
                               autocomplete="off" data-lpignore="true" data-1p-ignore="true"
                               class="form-control">
                    @error('date_of_birth')
                            <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group">
                        <label for="gender">
                        Gender
                    </label>
                    <select id="gender" name="gender" 
                                class="form-control patient-gender-select">
                        <option value="prefer_not_to_say" {{ old('gender', $patient->gender ?: 'prefer_not_to_say') === 'prefer_not_to_say' ? 'selected' : '' }}>Prefer not to say</option>
                        <option value="male" {{ old('gender', $patient->gender) === 'male' ? 'selected' : '' }}>Male</option>
                        <option value="female" {{ old('gender', $patient->gender) === 'female' ? 'selected' : '' }}>Female</option>
                        <option value="other" {{ old('gender', $patient->gender) === 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                    @error('gender')
                            <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

                <div class="form-group top-gap">
                    <label for="address">
                    Address
                </label>
                <textarea id="address" name="address" 
                          placeholder="Street address, city, state, zip"
                          rows="3"
                              class="form-control">{{ old('address', $patient->address) }}</textarea>
                @error('address')
                        <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

                <div class="form-group top-gap">
                    <label for="medical_history">
                    General Diagnotics
                </label>
                <textarea id="medical_history" name="medical_history" 
                          placeholder="Previous conditions, medications, allergies, etc."
                          rows="4"
                              class="form-control">{{ old('medical_history', $patient->medical_history) }}</textarea>
                @error('medical_history')
                        <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

                <div class="form-row top-gap">
                <div class="form-group">
                        <label for="emergency_contact">
                        Emergency Contact Name
                    </label>
                    <input type="text" id="emergency_contact" name="emergency_contact" 
                           value="{{ old('emergency_contact', $patient->emergency_contact) }}"
                           placeholder="Contact person name"
                               class="form-control">
                    @error('emergency_contact')
                            <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                        <label for="emergency_phone">
                        Emergency Phone
                    </label>
                    <input type="tel" id="emergency_phone" name="emergency_phone" 
                           value="{{ old('emergency_phone', $patient->emergency_phone) }}"
                           placeholder="+1 (555) 000-0000"
                               class="form-control">
                    @error('emergency_phone')
                            <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

                <div class="patient-form-actions">
                    <button type="submit" class="button">Update Patient</button>
                    <a href="{{ route('patients.index') }}" class="button secondary button-link">Cancel</a>
            </div>
        </form>
    </div>
@endsection
