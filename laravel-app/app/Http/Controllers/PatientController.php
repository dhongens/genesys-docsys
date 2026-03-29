<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $query = Patient::forUser(auth()->id());

        if ($request->query('status') === 'inactive') {
            $query->where('is_active', false);
        } else {
            $query->active();
        }

        $patients = $query->orderBy('last_name')->orderBy('first_name')->paginate(15);

        return view('patients.index', [
            'patients' => $patients,
            'status' => $request->query('status', 'active'),
        ]);
    }

    public function create()
    {
        return view('patients.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'last_name' => 'required|string|max:100',
            'first_name' => 'required|string|max:100',
            'middle_name' => 'nullable|string|max:100',
            'suffix' => 'nullable|string|min:5|max:10',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date|before_or_equal:today',
            'gender' => 'nullable|in:male,female,other,prefer_not_to_say',
            'address' => 'nullable|string',
            'medical_history' => 'nullable|string',
            'emergency_contact' => 'nullable|string|max:255',
            'emergency_phone' => 'nullable|string|max:20',
        ]);

        $validated['name'] = $this->buildFullName($validated);

        Patient::create(array_merge($validated, ['user_id' => auth()->id()]));

        return redirect()->route('patients.index')->with('success', 'Patient created successfully');
    }

    public function show(Patient $patient)
    {
        $this->authorize('view', $patient);
        return view('patients.show', compact('patient'));
    }

    public function edit(Patient $patient)
    {
        $this->authorize('update', $patient);
        return view('patients.edit', compact('patient'));
    }

    public function update(Request $request, Patient $patient)
    {
        $this->authorize('update', $patient);

        $validated = $request->validate([
            'last_name' => 'required|string|max:100',
            'first_name' => 'required|string|max:100',
            'middle_name' => 'nullable|string|max:100',
            'suffix' => 'nullable|string|min:5|max:10',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date|before_or_equal:today',
            'gender' => 'nullable|in:male,female,other,prefer_not_to_say',
            'address' => 'nullable|string',
            'medical_history' => 'nullable|string',
            'emergency_contact' => 'nullable|string|max:255',
            'emergency_phone' => 'nullable|string|max:20',
        ]);

        $validated['name'] = $this->buildFullName($validated);

        $patient->update($validated);

        return redirect()->route('patients.show', $patient)->with('success', 'Patient updated successfully');
    }

    public function destroy(Patient $patient)
    {
        $this->authorize('delete', $patient);

        $patient->update(['is_active' => false]);

        return redirect()->route('patients.index')->with('success', 'Patient archived successfully');
    }

    public function restore(Patient $patient)
    {
        $this->authorize('delete', $patient);

        $patient->update(['is_active' => true]);

        return redirect()->route('patients.index')->with('success', 'Patient restored successfully');
    }

    private function buildFullName(array $validated): string
    {
        $middle = !empty($validated['middle_name']) ? ' ' . trim($validated['middle_name']) : '';
        $suffix = !empty($validated['suffix']) ? ' ' . trim($validated['suffix']) : '';

        return trim(sprintf('%s, %s%s%s', trim($validated['last_name']), trim($validated['first_name']), $middle, $suffix));
    }
}
