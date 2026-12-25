@extends('layouts.app')
@section('title', 'Notifications')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">Notifications</h3>
    <form method="POST" action="{{ route('notifications.readAll') }}">@csrf <button class="btn btn-outline-sb btn-sm">Tout marquer comme lu</button></form>
</div>
<div class="sb-card p-2" style="max-width:820px">
    @forelse ($notifications as $n)
        <a href="{{ route('notifications.open', $n) }}" class="sb-notif {{ $n->read_at ? '' : 'unread' }}">
            <div class="ico"><i class="bi {{ $n->icon() }}"></i></div>
            <div><div>{{ $n->message }}</div><small class="text-muted-sb">{{ $n->created_at->diffForHumans() }}</small></div>
        </a>
    @empty
        <p class="text-center text-muted-sb p-5 mb-0">Tu n'as aucune notification.</p>
    @endforelse
</div>
<div class="mt-3">{{ $notifications->links() }}</div>
@endsection
