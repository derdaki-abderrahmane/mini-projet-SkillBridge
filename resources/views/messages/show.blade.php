@extends('layouts.app')
@section('title', 'Conversation avec ' . $other->name)
@section('content')
<div style="max-width:820px">
    <div class="d-flex align-items-center gap-3 mb-3">
        <a href="{{ route('conversations.index') }}" class="btn btn-light rounded-circle" aria-label="Retour"><i class="bi bi-arrow-left"></i></a>
        <x-avatar :user="$other" :size="48" />
        <div>
            <h5 class="mb-0"><a href="{{ route('students.show', $other) }}" class="text-reset">{{ $other->name }}</a></h5>
            <small><span class="badge-offered">{{ $conversation->exchangeRequest->offeredSkill->name }}</span> ⇄ <span class="badge-wanted">{{ $conversation->exchangeRequest->wantedSkill->name }}</span></small>
        </div>
    </div>
    <div class="sb-card p-3">
        <div class="chat-box" id="chat">
            @forelse ($conversation->messages as $m)
                @php $mine = $m->sender_id === auth()->id(); @endphp
                <div class="d-flex">
                    <div class="bubble {{ $mine ? 'me' : 'them' }}">
                        @unless ($mine)<strong class="small">{{ $m->sender->name }}</strong><br>@endunless
                        {{ $m->body }}
                        <small>{{ $m->created_at->translatedFormat('d M Y, H:i') }}</small>
                    </div>
                </div>
            @empty
                <p class="text-center text-muted-sb mt-5">Aucun message. Lance la conversation !</p>
            @endforelse
        </div>
        <form method="POST" action="{{ route('conversations.store', $conversation) }}" class="d-flex gap-2 mt-3">
            @csrf
            <div class="flex-grow-1">
                <label for="body" class="visually-hidden">Message</label>
                <textarea id="body" name="body" rows="2" maxlength="2000" class="form-control @error('body') is-invalid @enderror" placeholder="Écris ton message…" required></textarea>
                @error('body') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <button class="btn btn-sb align-self-end" aria-label="Envoyer"><i class="bi bi-send-fill"></i></button>
        </form>
    </div>
</div>
@endsection
@push('scripts')
<script>const chat = document.getElementById('chat'); chat.scrollTop = chat.scrollHeight;</script>
@endpush
