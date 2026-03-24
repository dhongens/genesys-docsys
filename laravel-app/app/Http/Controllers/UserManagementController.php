<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Illuminate\Validation\Rules\Password;

class UserManagementController extends Controller
{
    public function index(): View
    {
        return view('users.index', [
            'users' => User::query()->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('users.create', [
            'roles' => ['super_user', 'administrator', 'manager', 'user'],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', 'in:super_user,administrator,manager,user'],
            'password_mode' => ['required', 'in:manual,generate'],
            'generated_password' => ['nullable', 'string', Password::min(8)],
            'profile_picture' => ['nullable', 'image', 'mimes:jpeg,png,gif,webp', 'max:2048'],
        ]);

        $plainPassword = null;

        if ($validated['password_mode'] === 'manual') {
            $passwordData = $request->validate([
                'password' => ['required', 'confirmed', Password::min(8)],
            ]);

            $plainPassword = $passwordData['password'];
        } else {
            $plainPassword = $validated['generated_password'] ?: Str::password(16);
        }

        $profilePicturePath = null;
        if ($request->hasFile('profile_picture')) {
            $file = $request->file('profile_picture');
            $filename = 'user-' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/users'), $filename);
            $profilePicturePath = 'uploads/users/' . $filename;
        }

        User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'password' => Hash::make($plainPassword),
            'profile_picture' => $profilePicturePath,
            'email_verified_at' => now(),
        ]);

        $redirect = redirect()
            ->route('users.index')
            ->with('status', 'User created successfully.');

        if ($validated['password_mode'] === 'generate') {
            $redirect->with('generated_password', $plainPassword)
                ->with('generated_username', $validated['username']);
        }

        return $redirect;
    }
}
