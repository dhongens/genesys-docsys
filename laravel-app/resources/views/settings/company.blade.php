@extends('layouts.app')

@section('content')
    <section class="hero-band">
        <div class="grid-x grid-margin-x align-middle">
            <div class="cell small-12">
                <span class="hero-kicker">Settings</span>
                <h2 class="page-title">Company</h2>
                <p class="lead">Configure global company information used across the application.</p>
            </div>
        </div>
    </section>

    @if (session('status'))
        <div class="callout success soft-callout">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="callout alert">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('settings.company.update') }}" enctype="multipart/form-data" class="callout dashboard-panel form-panel">
        @csrf
        @method('PUT')

        <div class="grid-x grid-margin-x">
            <div class="cell small-12 medium-6">
                <label for="company_name">Company Name</label>
                <input id="company_name" type="text" name="company_name" value="{{ old('company_name', $company->company_name) }}">
            </div>

            <div class="cell small-12 medium-6">
                <label for="telephone">Telephone Number</label>
                <input id="telephone" type="text" name="telephone" value="{{ old('telephone', $company->telephone) }}">
            </div>

            <div class="cell small-12">
                <label for="address">Address</label>
                <textarea id="address" name="address" rows="3" class="company-textarea">{{ old('address', $company->address) }}</textarea>
            </div>

            <div class="cell small-12 medium-6">
                <label for="contact_person_name">Contact Person Full Name</label>
                <input id="contact_person_name" type="text" name="contact_person_name" value="{{ old('contact_person_name', $company->contact_person_name) }}">
            </div>

            <div class="cell small-12 medium-6">
                <label for="contact_person_email">Contact Person Email</label>
                <input id="contact_person_email" type="email" name="contact_person_email" value="{{ old('contact_person_email', $company->contact_person_email) }}">
            </div>

            <div class="cell small-12">
                <label>Logo / Icon</label>

                @if ($company->logo_path)
                    <div class="company-logo-preview">
                        <img src="{{ asset($company->logo_path) }}" alt="Company Logo">
                        <p class="section-copy company-logo-hint">Current logo. Upload a new file below to replace it.</p>
                    </div>
                @endif

                <label for="logo" class="button">Upload Logo / Icon</label>
                <input type="file" id="logo" name="logo" accept="image/jpeg,image/png,image/gif,image/webp,image/svg+xml" class="show-for-sr">
                <p class="section-copy company-logo-hint">Accepted formats: JPEG, PNG, GIF, WebP, SVG. Max size: 2 MB.</p>
            </div>
        </div>

        <div class="button-group">
            <button type="submit" class="button">Save Settings</button>
        </div>
    </form>
@endsection
