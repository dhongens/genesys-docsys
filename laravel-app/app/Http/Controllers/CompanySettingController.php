<?php

namespace App\Http\Controllers;

use App\Models\CompanySetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CompanySettingController extends Controller
{
    public function edit(): View
    {
        $company = CompanySetting::instance();

        return view('settings.company', compact('company'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'company_name'         => ['nullable', 'string', 'max:255'],
            'telephone'            => ['nullable', 'string', 'max:50'],
            'address'              => ['nullable', 'string', 'max:1000'],
            'contact_person_name'  => ['nullable', 'string', 'max:255'],
            'contact_person_email' => ['nullable', 'email', 'max:255'],
            'logo'                 => ['nullable', 'image', 'mimes:jpeg,png,gif,webp,svg', 'max:2048'],
        ]);

        $company = CompanySetting::instance();

        if ($request->hasFile('logo')) {
            $file     = $request->file('logo');
            $filename = 'company-logo.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/company'), $filename);
            $validated['logo_path'] = 'uploads/company/' . $filename;
        }

        unset($validated['logo']);
        $company->update($validated);

        return redirect()->route('settings.company.edit')->with('status', 'Company settings saved successfully.');
    }
}
