<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ExchangeRequest;
use App\Models\Message;
use App\Models\Skill;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'students' => User::where('role', 'student')->count(),
            'active' => User::where('role', 'student')->where('is_active', true)->count(),
            'skills' => Skill::count(),
            'requests' => ExchangeRequest::count(),
            'pending' => ExchangeRequest::where('status', 'pending')->count(),
            'accepted' => ExchangeRequest::where('status', 'accepted')->count(),
            'declined' => ExchangeRequest::where('status', 'declined')->count(),
            'messages' => Message::count(),
        ];

        return view('admin.dashboard', [
            'stats' => $stats,
            'latestUsers' => User::with('profile')->latest()->take(5)->get(),
            'topSkills' => Skill::withCount('userSkills')->orderByDesc('user_skills_count')->take(6)->get(),
        ]);
    }
}
