<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Notifications\ResetPasswordNotification;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'username', 'email', 'role', 'password', 'profile_picture', 'is_active'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isSuperUser(): bool
    {
        return $this->role === 'super_user';
    }

    public function isAdministrator(): bool
    {
        return $this->role === 'administrator';
    }

    public function isManager(): bool
    {
        return $this->role === 'manager';
    }

    public function canAccessUserManagement(): bool
    {
        return in_array($this->role, ['super_user', 'administrator', 'manager'], true);
    }

    public function canAccessCompanySettings(): bool
    {
        return in_array($this->role, ['super_user', 'administrator'], true);
    }

    public function getProfilePictureUrl(): string
    {
        if ($this->profile_picture && file_exists(public_path($this->profile_picture))) {
            return asset($this->profile_picture);
        }

        return asset('img/user.png');
    }

    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new ResetPasswordNotification($token));
    }
}
