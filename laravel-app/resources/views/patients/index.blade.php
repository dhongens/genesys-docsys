@extends('layouts.app')

@section('content')
    <div class="patients-container">
        <div class="patients-header">
            <section class="hero-band">
                <div class="grid-x grid-margin-x align-middle">
                    <div class="cell small-12 medium-8">
                        <span class="hero-kicker">Records</span>
                        <h2 class="page-title">Patients</h2>
                        <p class="lead">View, update, and manage your patient records.</p>
                    </div>
                    <div class="cell small-12 medium-4 text-right">
                        <a href="{{ route('patients.create') }}" class="button add-action-btn">
                            <i class="fa-solid fa-person-circle-plus"></i>
                            <span>Add Patient</span>
                        </a>
                    </div>
                </div>
            </section>
        </div>

        <div class="patients-controls">
            <div class="status-tabs">
                <a href="{{ route('patients.index', ['status' => 'active']) }}" 
                   class="button {{ $status === 'active' ? 'is-active' : '' }}">
                    Active Patients
                </a>
                <a href="{{ route('patients.index', ['status' => 'inactive']) }}" 
                   class="button {{ $status === 'inactive' ? 'is-active' : '' }}">
                    Archived
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="callout success" role="alert">
                {{ session('success') }}
            </div>
        @endif

        @if ($patients->count() > 0)
            <div class="patients-table">
                <table class="patients-list-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Age</th>
                            <th class="actions-col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($patients as $patient)
                            <tr>
                                <td>
                                    <strong>{{ $patient->display_name }}</strong>
                                </td>
                                <td>{{ $patient->email ?: '-' }}</td>
                                <td>{{ $patient->phone ?: '-' }}</td>
                                <td>{{ $patient->age ?: '-' }}</td>
                                <td class="actions-cell">
                                    <a href="{{ route('patients.show', $patient) }}" class="button small patients-row-action view">View</a>
                                    <a href="{{ route('patients.edit', $patient) }}" class="button small patients-row-action edit">Edit</a>
                                    @if ($status === 'active')
                                        <form method="POST" action="{{ route('patients.destroy', $patient) }}" class="inline-form" onsubmit="return confirm('Archive this patient?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="button small patients-row-action archive">Archive</button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('patients.restore', $patient) }}" class="inline-form" onsubmit="return confirm('Restore this patient?');">
                                            @csrf
                                            <button type="submit" class="button small patients-row-action restore">Restore</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="pagination-wrap">
                {{ $patients->links() }}
            </div>
        @else
            <div class="patients-empty-state">
                <p>No patients found.</p>
                <a href="{{ route('patients.create') }}" class="button">Add your first patient</a>
            </div>
        @endif
    </div>
@endsection
