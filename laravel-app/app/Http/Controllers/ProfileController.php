<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', Rule::unique('users', 'username')->ignore($user->id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'profile_picture' => ['nullable', 'image', 'mimes:jpeg,png,gif,webp', 'max:2048'],
        ]);

        if ($request->hasFile('profile_picture')) {
            $file = $request->file('profile_picture');
            $filename = 'user-' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/users'), $filename);
            $validated['profile_picture'] = 'uploads/users/' . $filename;
        }

        $user->update($validated);

        return redirect()->route('profile.edit')->with('status', 'Profile updated successfully.');
    }

    public function editPassword(): View
    {
        return view('profile.password');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password_mode' => ['required', 'in:manual,generate'],
            'generated_password' => ['nullable', 'string', Password::min(8)],
        ]);

        if ($validated['password_mode'] === 'manual') {
            $passwordData = $request->validate([
                'password' => ['required', 'confirmed', Password::min(8)],
            ]);

            $plainPassword = $passwordData['password'];
        } else {
            $plainPassword = $validated['generated_password'] ?: Str::password(16);
        }

        $request->user()->update([
            'password' => Hash::make($plainPassword),
        ]);

        return redirect()->route('profile.password.edit')->with('status', 'Password changed successfully.');
    }
}
