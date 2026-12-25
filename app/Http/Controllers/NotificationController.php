<?php

namespace App\Http\Controllers;

use App\Models\UserNotification;

class NotificationController extends Controller
{
    public function index()
    {
        return view('notifications.index', ['notifications' => auth()->user()->appNotifications()->paginate(15)]);
    }

    public function open(UserNotification $notification)
    {
        abort_unless($notification->user_id === auth()->id(), 403);

        $notification->update(['read_at' => $notification->read_at ?? now()]);

        return redirect($notification->link ?: route('notifications.index'));
    }

    public function readAll()
    {
        auth()->user()->appNotifications()->whereNull('read_at')->update(['read_at' => now()]);

        return back()->with('success', 'Toutes les notifications sont lues.');
    }
}
