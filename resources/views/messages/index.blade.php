@extends('layouts.app')
@section('title', 'Messagerie')
@section('content')
<h3 class="mb-4">Messagerie</h3>
<div class="sb-card p-2" style="max-width:820px">
    @forelse ($conversations as $c)
        @php $other = $c->otherUser(auth()->id()); @endphp
        <a href="{{ route('conversations.show', $c) }}" class="sb-notif align-items-center">
            <x-avatar :user="$other" :size="50" />
            <div class="flex-grow-1 min-w-0">
                <div class="d-flex justify-content-between">
                    <strong>{{ $other->name }}</strong>
                    <small class="text-muted-sb">{{ ($c->latestMessage?->created_at ?? $c->created_at)->diffForHumans() }}</small>
                </div>
                <div class="text-muted-sb text-truncate">{{ $c->latestMessage?->body ?? 'Dites bonjour !' }}</div>
                <small><span class="badge-offered">{{ $c->exchangeRequest->offeredSkill->name }}</span> ⇄ <span class="badge-wanted">{{ $c->exchangeRequest->wantedSkill->name }}</span></small>
            </div>
        </a>
    @empty
        <p class="text-center text-muted-sb p-5 mb-0">Aucune conversation. Elles apparaissent dès qu'une demande d'échange est acceptée.</p>
    @endforelse
</div>
@endsection
