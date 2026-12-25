<?php

namespace App\Http\Controllers;

use App\Models\ExchangeRequest;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $stats = [
            'offered' => $user->offeredSkills()->count(),
            'wanted' => $user->wantedSkills()->count(),
            'received' => $user->receivedRequests()->count(),
            'sent' => $user->sentRequests()->count(),
            'accepted' => ExchangeRequest::involving($user->id)->where('status', 'accepted')->count(),
            'unread' => $user->appNotifications()->whereNull('read_at')->count(),
        ];

        $notifications = $user->appNotifications()->take(5)->get();

        // Suggestions : étudiants qui proposent ce que je cherche, ou cherchent ce que je propose
        $wantedIds = $user->wantedSkills()->pluck('skill_id')->all();
        $offeredIds = $user->offeredSkills()->pluck('skill_id')->all();

        $base = User::with('profile', 'userSkills.skill')
            ->where('role', 'student')->where('is_active', true)->where('id', '!=', $user->id);

        $suggestions = (clone $base)->where(function ($q) use ($wantedIds, $offeredIds) {
            $q->whereHas('userSkills', fn ($s) => $s->where('type', 'offered')->whereIn('skill_id', $wantedIds))
                ->orWhereHas('userSkills', fn ($s) => $s->where('type', 'wanted')->whereIn('skill_id', $offeredIds));
        })->take(4)->get();

        if ($suggestions->isEmpty()) {
            $suggestions = $base->latest()->take(4)->get();
        }

        return view('dashboard', compact('stats', 'notifications', 'suggestions'));
    }
}
