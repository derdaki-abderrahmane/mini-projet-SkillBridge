<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMessageRequest;
use App\Models\Conversation;
use App\Models\UserNotification;

class ConversationController extends Controller
{
    public function index()
    {
        $conversations = Conversation::forUser(auth()->id())
            ->with('userOne.profile', 'userTwo.profile', 'latestMessage', 'exchangeRequest.offeredSkill', 'exchangeRequest.wantedSkill')
            ->latest('updated_at')->get();

        return view('messages.index', compact('conversations'));
    }

    public function show(Conversation $conversation)
    {
        $this->authorizeParticipant($conversation);

        // Marque comme lues les notifications liées à cette conversation
        auth()->user()->appNotifications()->whereNull('read_at')
            ->where('link', route('conversations.show', $conversation, false))
            ->update(['read_at' => now()]);

        return view('messages.show', [
            'conversation' => $conversation->load('messages.sender.profile', 'exchangeRequest.offeredSkill', 'exchangeRequest.wantedSkill'),
            'other' => $conversation->otherUser(auth()->id())->load('profile'),
        ]);
    }

    public function store(StoreMessageRequest $request, Conversation $conversation)
    {
        $this->authorizeParticipant($conversation);

        $conversation->messages()->create(['sender_id' => $request->user()->id, 'body' => $request->body]);
        $conversation->touch();

        UserNotification::send(
            $conversation->otherUser($request->user()->id)->id, 'message',
            'Nouveau message de ' . $request->user()->name . '.',
            route('conversations.show', $conversation, false)
        );

        return redirect()->route('conversations.show', $conversation);
    }

    // Seuls les deux participants peuvent accéder à la conversation
    private function authorizeParticipant(Conversation $conversation): void
    {
        abort_unless($conversation->includes(auth()->id()), 403);
    }
}
