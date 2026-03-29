<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Schedule extends Model
{
    protected $fillable = [
        'user_id',
        'patient_name',
        'scheduled_at',
        'diagnostic_details',
        'status',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeInMonth($query, $year, $month)
    {
        return $query->whereYear('scheduled_at', $year)
                     ->whereMonth('scheduled_at', $month);
    }

    public function scopeInWeek($query, $year, $week)
    {
        $startOfWeek = now()->setISODate($year, $week)->startOfWeek();
        $endOfWeek = $startOfWeek->copy()->endOfWeek();

        return $query->whereBetween('scheduled_at', [$startOfWeek, $endOfWeek]);
    }

    public function scopeOnDate($query, $date)
    {
        return $query->whereDate('scheduled_at', $date);
    }

    public function getHourAttribute()
    {
        return $this->scheduled_at->format('H');
    }

    public function getTimeStringAttribute()
    {
        return $this->scheduled_at->format('H:i');
    }
}
