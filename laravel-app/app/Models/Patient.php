<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Patient extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'last_name',
        'first_name',
        'middle_name',
        'suffix',
        'email',
        'phone',
        'date_of_birth',
        'gender',
        'address',
        'medical_history',
        'emergency_contact',
        'emergency_phone',
        'is_active',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class, 'patient_id');
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getAgeAttribute()
    {
        if ($this->date_of_birth) {
            return $this->date_of_birth->age;
        }
        return null;
    }

    public function getDisplayNameAttribute(): string
    {
        if ($this->last_name || $this->first_name || $this->middle_name || $this->suffix) {
            $middle = $this->middle_name ? ' ' . $this->middle_name : '';
            $suffix = $this->suffix ? ' ' . $this->suffix : '';

            return trim(sprintf('%s, %s%s%s', $this->last_name, $this->first_name, $middle, $suffix), ', ');
        }

        return (string) $this->name;
    }
}
