<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreExchangeRequest;
use App\Models\Conversation;
use App\Models\ExchangeRequest;
use App\Models\User;
use App\Models\UserNotification;

class ExchangeController extends Controller
{
    /** Liste : $mode = received | sent | accepted */
    public function index(string $mode)
    {
        $me = auth()->id();

        $query = ExchangeRequest::with('requester.profile', 'receiver.profile', 'offeredSkill', 'wantedSkill', 'conversation')->latest();

        match ($mode) {
            'received' => $query->where('receiver_id', $me),
            'sent' => $query->where('requester_id', $me),
            default => $query->involving($me)->where('status', 'accepted'),
        };

        return view('exchanges.index', ['requests' => $query->paginate(10), 'mode' => $mode]);
    }

    public function create(User $student)
    {
        abort_if($student->id === auth()->id() || ! $student->is_active, 404);

        return view('exchanges.create', [
            'student' => $student->load('profile'),
            'mine' => auth()->user()->offeredSkills()->with('skill')->get(),
            'theirs' => $student->offeredSkills()->with('skill')->get(),
        ]);
    }

    public function store(StoreExchangeRequest $request, User $student)
    {
        $exists = ExchangeRequest::where('requester_id', $request->user()->id)
            ->where('receiver_id', $student->id)->where('status', 'pending')
            ->where('offered_skill_id', $request->offered_skill_id)
            ->where('wanted_skill_id', $request->wanted_skill_id)->exists();

        if ($exists) {
            return back()->withInput()->withErrors(['offered_skill_id' => 'Une demande identique est déjà en attente.']);
        }

        ExchangeRequest::create([
            'requester_id' => $request->user()->id,
            'receiver_id' => $student->id,
            'offered_skill_id' => $request->offered_skill_id,
            'wanted_skill_id' => $request->wanted_skill_id,
            'message' => $request->message,
        ]);

        UserNotification::send(
            $student->id, 'request',
            $request->user()->name . ' vous a envoyé une demande d\'échange.',
            route('exchanges.received', [], false)
        );

        return redirect()->route('exchanges.sent')->with('success', 'Demande envoyée.');
    }

    public function accept(ExchangeRequest $exchange)
    {
        $this->authorizeReceiver($exchange);

        $exchange->update(['status' => 'accepted']);

        $conversation = Conversation::firstOrCreate(
            ['exchange_request_id' => $exchange->id],
            ['user_one_id' => $exchange->requester_id, 'user_two_id' => $exchange->receiver_id]
        );

        UserNotification::send(
            $exchange->requester_id, 'accepted',
            auth()->user()->name . ' a accepté votre demande d\'échange.',
            route('conversations.show', $conversation, false)
        );

        return redirect()->route('conversations.show', $conversation)->with('success', 'Demande acceptée. Vous pouvez discuter !');
    }

    public function decline(ExchangeRequest $exchange)
    {
        $this->authorizeReceiver($exchange);

        $exchange->update(['status' => 'declined']);

        UserNotification::send(
            $exchange->requester_id, 'declined',
            auth()->user()->name . ' a refusé votre demande d\'échange.',
            route('exchanges.sent', [], false)
        );

        return back()->with('success', 'Demande refusée.');
    }

    private function authorizeReceiver(ExchangeRequest $exchange): void
    {
        abort_unless($exchange->receiver_id === auth()->id() && $exchange->status === 'pending', 403);
    }
}
