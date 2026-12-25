@extends('layouts.app')
@php
    $titles = ['received' => 'Demandes reçues', 'sent' => 'Demandes envoyées', 'accepted' => 'Échanges acceptés'];
@endphp
@section('title', $titles[$mode])
@section('content')
<h3 class="mb-4">{{ $titles[$mode] }}</h3>
<ul class="nav nav-pills mb-4 gap-2">
    @foreach ($titles as $key => $label)
        <li class="nav-item"><a class="nav-link rounded-3 {{ $mode === $key ? 'active' : 'bg-white text-dark' }}" href="{{ route('exchanges.' . $key) }}">{{ $label }}</a></li>
    @endforeach
</ul>

@forelse ($requests as $req)
    @php
        $me = auth()->id();
        $other = $req->requester_id === $me ? $req->receiver : $req->requester;
    @endphp
    <div class="sb-card p-3 p-md-4 mb-3">
        <div class="d-flex flex-wrap align-items-center gap-3">
            <x-avatar :user="$other" :size="52" />
            <div class="flex-grow-1">
                <a href="{{ route('students.show', $other) }}" class="fw-bold text-reset">{{ $other->name }}</a>
                <span class="badge text-bg-{{ $req->statusClass() }} ms-2">{{ $req->statusLabel() }}</span><br>
                @if ($req->requester_id === $me)
                    <small>Tu enseignes <span class="badge-offered">{{ $req->offeredSkill->name }}</span> contre <span class="badge-wanted">{{ $req->wantedSkill->name }}</span></small>
                @else
                    <small>Il/elle t'enseigne <span class="badge-offered">{{ $req->offeredSkill->name }}</span> et veut apprendre <span class="badge-wanted">{{ $req->wantedSkill->name }}</span></small>
                @endif
                <br><small class="text-muted-sb">{{ $req->created_at->translatedFormat('d F Y à H:i') }}</small>
            </div>
            <div class="d-flex gap-2">
                @if ($req->status === 'pending' && $req->receiver_id === $me)
                    <form method="POST" action="{{ route('exchanges.accept', $req) }}">@csrf <button class="btn btn-sb btn-sm"><i class="bi bi-check-lg"></i> Accepter</button></form>
                    <form method="POST" action="{{ route('exchanges.decline', $req) }}">@csrf <button class="btn btn-outline-danger btn-sm rounded-3"><i class="bi bi-x-lg"></i> Refuser</button></form>
                @elseif ($req->status === 'accepted' && $req->conversation)
                    <a href="{{ route('conversations.show', $req->conversation) }}" class="btn btn-outline-sb btn-sm"><i class="bi bi-chat-dots"></i> Discuter</a>
                @endif
            </div>
        </div>
        @if ($req->message)
            <div class="mt-3 p-3 rounded-3" style="background:#f3f5fb;white-space:pre-line">{{ $req->message }}</div>
        @endif
    </div>
@empty
    <div class="sb-card p-5 text-center text-muted-sb">
        Aucune demande ici pour l'instant.
        <div class="mt-3"><a href="{{ route('students.index') }}" class="btn btn-sb">Trouver un étudiant</a></div>
    </div>
@endforelse
{{ $requests->links() }}
@endsection
