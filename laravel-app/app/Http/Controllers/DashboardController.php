<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('dashboard.index', [
            'totalUsers' => User::count(),
            'superUserCount' => User::where('role', 'super_user')->count(),
            'administratorCount' => User::where('role', 'administrator')->count(),
            'managerCount' => User::where('role', 'manager')->count(),
            'userCount' => User::where('role', 'user')->count(),
            'recentUsers' => User::query()->latest()->limit(5)->get(),
        ]);
    }
}
