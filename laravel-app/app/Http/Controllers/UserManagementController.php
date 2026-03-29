<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserManagementController extends Controller
{
    public function index(Request $request): View
    {
        $actor = Auth::user();

        if (! $actor instanceof User) {
            abort(403);
        }

        $this->ensureUserStatusColumn();

        $supportsUserStatus = Schema::hasColumn('users', 'is_active');
        $canViewSuperUserStats = $actor->isSuperUser();

        $allowedFilters = ['all', 'archived', 'active', 'administrator', 'user', 'manager'];
        if ($canViewSuperUserStats) {
            $allowedFilters[] = 'super_user';
        }
        $currentFilter = $request->query('filter', 'all');

        if (! in_array($currentFilter, $allowedFilters, true)) {
            $currentFilter = 'all';
        }

        $users = User::query()
            ->when(! $actor->isSuperUser(), fn ($query) => $query->where('role', '!=', 'super_user'))
            ->when($supportsUserStatus && $currentFilter !== 'archived', fn ($query) => $query->where('is_active', true))
            ->when($currentFilter === 'archived' && $supportsUserStatus, fn ($query) => $query->where('is_active', false))
            ->when(in_array($currentFilter, ['super_user', 'administrator', 'user', 'manager'], true), fn ($query) => $query->where('role', $currentFilter))
            ->orderBy('id')
            ->get();

        return view('users.index', [
            'users' => $users,
            'supportsUserStatus' => $supportsUserStatus,
            'currentFilter' => $currentFilter,
            'canViewSuperUserStats' => $canViewSuperUserStats,
            'totalUsers' => User::where('is_active', true)->count(),
            'superUserCount' => User::where('role', 'super_user')->where('is_active', true)->count(),
            'administratorCount' => User::where('role', 'administrator')->where('is_active', true)->count(),
            'managerCount' => User::where('role', 'manager')->where('is_active', true)->count(),
            'userCount' => User::where('role', 'user')->where('is_active', true)->count(),
            'archivedUserCount' => $supportsUserStatus ? User::where('is_active', false)->count() : 0,
        ]);
    }

    public function create(): View
    {
        $actor = Auth::user();

        if (! $actor instanceof User) {
            abort(403);
        }

        return view('users.create', [
            'roles' => $this->assignableRoles($actor),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $actor = Auth::user();

        if (! $actor instanceof User) {
            abort(403);
        }

        $assignableRoles = $this->assignableRoles($actor);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in($assignableRoles)],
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

        $createData = [
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'password' => Hash::make($plainPassword),
            'profile_picture' => $profilePicturePath,
            'email_verified_at' => now(),
        ];

        if (Schema::hasColumn('users', 'is_active')) {
            $createData['is_active'] = true;
        }

        User::create($createData);

        $redirect = redirect()
            ->route('users.index')
            ->with('status', 'User created successfully.');

        if ($validated['password_mode'] === 'generate') {
            $redirect->with('generated_password', $plainPassword)
                ->with('generated_username', $validated['username']);
        }

        return $redirect;
    }

    public function edit(User $user): View
    {
        $actor = Auth::user();

        if (! $actor instanceof User) {
            abort(403);
        }

        if ($user->isSuperUser() && ! $actor->isSuperUser()) {
            abort(403, 'You do not have permission to edit this user.');
        }

        return view('users.edit', [
            'user' => $user,
            'roles' => $this->assignableRoles($actor),
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $actor = Auth::user();

        if (! $actor instanceof User) {
            abort(403);
        }

        if ($user->isSuperUser() && ! $actor->isSuperUser()) {
            abort(403, 'You do not have permission to update this user.');
        }

        $assignableRoles = $this->assignableRoles($actor);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:users,username,' . $user->id],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'role' => ['required', Rule::in($assignableRoles)],
            'profile_picture' => ['nullable', 'image', 'mimes:jpeg,png,gif,webp', 'max:2048'],
        ]);

        $updateData = [
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'role' => $validated['role'],
        ];

        if ($request->hasFile('profile_picture')) {
            $file = $request->file('profile_picture');
            $filename = 'user-' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/users'), $filename);
            $updateData['profile_picture'] = 'uploads/users/' . $filename;
        }

        $user->update($updateData);

        return redirect()
            ->route('users.index')
            ->with('status', 'User updated successfully.');
    }

    public function toggleActive(User $user): RedirectResponse
    {
        $actor = Auth::user();

        if (! $actor instanceof User) {
            abort(403);
        }

        $this->ensureUserStatusColumn();

        if (! Schema::hasColumn('users', 'is_active')) {
            return back()->with('status', 'User status column is not available in the current database.');
        }

        if ($user->isSuperUser() && ! $actor->isSuperUser()) {
            return back()->with('status', 'You do not have permission to modify this user.');
        }

        if (Auth::id() === $user->id) {
            return back()->with('status', 'You cannot deactivate your own account.');
        }

        $user->update([
            'is_active' => ! $user->is_active,
        ]);

        return back()->with('status', $user->is_active ? 'User activated successfully.' : 'User deactivated successfully.');
    }

    public function destroy(User $user): RedirectResponse
    {
        $actor = Auth::user();

        if (! $actor instanceof User) {
            abort(403);
        }

        $this->ensureUserStatusColumn();

        if ($user->isSuperUser() && ! $actor->isSuperUser()) {
            return back()->with('status', 'You do not have permission to archive this user.');
        }

        if (Auth::id() === $user->id) {
            return back()->with('status', 'You cannot archive your own account.');
        }

        if (! Schema::hasColumn('users', 'is_active')) {
            return back()->with('status', 'Archive is unavailable because user status is not configured.');
        }

        $user->update(['is_active' => false]);

        return back()->with('status', 'User archived successfully. The account is now inactive.');
    }

    /**
     * @return array<int, string>
     */
    private function assignableRoles(User $actor): array
    {
        if ($actor->isSuperUser()) {
            return ['super_user', 'administrator', 'manager', 'user'];
        }

        if ($actor->isAdministrator()) {
            return ['administrator', 'manager', 'user'];
        }

        if ($actor->isManager()) {
            return ['manager', 'user'];
        }

        return ['user'];
    }

    private function ensureUserStatusColumn(): void
    {
        if (Schema::hasColumn('users', 'is_active')) {
            return;
        }

        try {
            Schema::table('users', function (Blueprint $table) {
                $table->boolean('is_active')->default(true);
            });
        } catch (\Throwable $exception) {
            // Ignore schema update errors; caller handles missing-column fallback messaging.
        }
    }
}
