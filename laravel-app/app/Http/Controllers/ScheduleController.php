<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $view = $request->query('view', 'monthly');
        $year = $request->query('year', now()->year);
        $month = $request->query('month', now()->month);
        $week = $request->query('week', now()->weekOfYear);
        $date = $request->query('date', now()->toDateString());

        $userId = auth()->id();

        if ($view === 'monthly') {
            return $this->monthlyView($userId, $year, $month);
        } elseif ($view === 'weekly') {
            return $this->weeklyView($userId, $year, $week);
        } elseif ($view === 'daily') {
            return $this->dailyView($userId, $date);
        }

        return $this->monthlyView($userId, $year, $month);
    }

    private function monthlyView($userId, $year, $month)
    {
        $schedules = Schedule::forUser($userId)->inMonth($year, $month)->get();

        $firstDay = Carbon::createFromDate($year, $month, 1);
        $lastDay = $firstDay->copy()->endOfMonth();
        $daysInMonth = $lastDay->day;
        $startingDayOfWeek = $firstDay->dayOfWeek; // 0 = Sunday

        $calendarDays = [];
        $schedule_counts = [];

        // Empty cells for days before month starts
        for ($i = 0; $i < $startingDayOfWeek; $i++) {
            $calendarDays[] = null;
        }

        // Days of the month
        for ($day = 1; $day <= $daysInMonth; $day++) {
            $currentDate = Carbon::createFromDate($year, $month, $day);
            $daySchedules = $schedules->filter(function ($s) use ($currentDate) {
                return $s->scheduled_at->toDateString() === $currentDate->toDateString();
            });
            $calendarDays[] = $currentDate;
            $schedule_counts[$currentDate->toDateString()] = $daySchedules->count();
        }

        return view('schedule.monthly', [
            'calendarDays' => $calendarDays,
            'schedule_counts' => $schedule_counts,
            'year' => $year,
            'month' => $month,
            'monthName' => $firstDay->format('F Y'),
            'schedules' => $schedules,
        ]);
    }

    private function weeklyView($userId, $year, $week)
    {
        $startOfWeek = Carbon::now()->setISODate($year, $week)->startOfWeek();
        $endOfWeek = $startOfWeek->copy()->endOfWeek();

        $schedules = Schedule::forUser($userId)
            ->whereBetween('scheduled_at', [$startOfWeek, $endOfWeek])
            ->orderBy('scheduled_at')
            ->get();

        $weekDays = [];
        for ($i = 0; $i < 7; $i++) {
            $day = $startOfWeek->copy()->addDays($i);
            $daySchedules = $schedules->filter(function ($s) use ($day) {
                return $s->scheduled_at->toDateString() === $day->toDateString();
            })->groupBy(function ($s) {
                return $s->scheduled_at->format('H');
            })->sort();

            $weekDays[] = [
                'date' => $day,
                'dayName' => $day->format('l'),
                'dayNumber' => $day->day,
                'schedules' => $daySchedules,
            ];
        }

        return view('schedule.weekly', [
            'weekDays' => $weekDays,
            'year' => $year,
            'week' => $week,
            'weekRange' => $startOfWeek->format('M d') . ' - ' . $endOfWeek->format('M d, Y'),
            'startOfWeek' => $startOfWeek,
        ]);
    }

    private function dailyView($userId, $date)
    {
        $currentDate = Carbon::createFromFormat('Y-m-d', $date);
        $schedules = Schedule::forUser($userId)
            ->onDate($currentDate)
            ->orderBy('scheduled_at')
            ->get()
            ->groupBy(function ($s) {
                return $s->scheduled_at->format('H');
            })
            ->sort();

        $hours = [];
        for ($hour = 0; $hour < 24; $hour++) {
            $hourKey = str_pad($hour, 2, '0', STR_PAD_LEFT);
            $hours[$hourKey] = $schedules->get($hourKey) ?? collect();
        }

        return view('schedule.daily', [
            'date' => $currentDate,
            'dateFormatted' => $currentDate->format('l, F d, Y'),
            'hours' => $hours,
            'schedules' => $schedules,
        ]);
    }

    public function create()
    {
        return view('schedule.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_name' => 'required|string|max:255',
            'date' => 'required|date',
            'time' => 'required|date_format:H:i',
            'diagnostic_details' => 'nullable|string',
        ]);

        $dateTime = Carbon::createFromFormat('Y-m-d H:i', $validated['date'] . ' ' . $validated['time']);

        Schedule::create([
            'user_id' => auth()->id(),
            'patient_name' => $validated['patient_name'],
            'scheduled_at' => $dateTime,
            'diagnostic_details' => $validated['diagnostic_details'],
        ]);

        return redirect()->route('schedule.index')->with('success', 'Schedule created successfully');
    }

    public function edit(Schedule $schedule)
    {
        $this->authorize('update', $schedule);
        return view('schedule.edit', compact('schedule'));
    }

    public function update(Request $request, Schedule $schedule)
    {
        $this->authorize('update', $schedule);

        $validated = $request->validate([
            'patient_name' => 'required|string|max:255',
            'date' => 'required|date',
            'time' => 'required|date_format:H:i',
            'diagnostic_details' => 'nullable|string',
            'status' => 'required|string|in:pending,completed,cancelled',
        ]);

        $dateTime = Carbon::createFromFormat('Y-m-d H:i', $validated['date'] . ' ' . $validated['time']);

        $schedule->update([
            'patient_name' => $validated['patient_name'],
            'scheduled_at' => $dateTime,
            'diagnostic_details' => $validated['diagnostic_details'],
            'status' => $validated['status'],
        ]);

        return redirect()->route('schedule.index')->with('success', 'Schedule updated successfully');
    }

    public function destroy(Schedule $schedule)
    {
        $this->authorize('delete', $schedule);
        $schedule->delete();

        return redirect()->route('schedule.index')->with('success', 'Schedule deleted successfully');
    }
}
