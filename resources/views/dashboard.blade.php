@extends('layouts.app')
@section('title', 'Tableau de bord')
@section('content')
<div class="sb-hero p-4 p-md-5 mb-4">
    <h2 class="mb-1">Bonjour {{ explode(' ', auth()->user()->name)[0] }} 👋</h2>
    <p class="text-muted-sb mb-3">Voici l'état de tes échanges de compétences.</p>
    <a href="{{ route('students.index') }}" class="btn btn-soft me-2"><i class="bi bi-search"></i> Trouver un étudiant</a>
    <a href="{{ route('skills.create') }}" class="btn btn-outline-light rounded-3"><i class="bi bi-plus-lg"></i> Ajouter une compétence</a>
</div>

<div class="row g-3 mb-4">
    @foreach ([
        ['offered', 'Compétences proposées', 'bi-mortarboard', '', 'skills.index'],
        ['wanted', 'Compétences recherchées', 'bi-search-heart', 'violet', 'skills.index'],
        ['received', 'Demandes reçues', 'bi-inbox', '', 'exchanges.received'],
        ['sent', 'Demandes envoyées', 'bi-send', 'violet', 'exchanges.sent'],
        ['accepted', 'Échanges acceptés', 'bi-check2-circle', '', 'exchanges.accepted'],
        ['unread', 'Notifications non lues', 'bi-bell', 'violet', 'notifications.index'],
    ] as [$key, $label, $icon, $color, $route])
        <div class="col-6 col-xl-4">
            <a href="{{ route($route) }}" class="sb-card sb-card-hover sb-stat {{ $color }} text-decoration-none text-reset">
                <div class="icon"><i class="bi {{ $icon }}"></i></div>
                <div><div class="num">{{ $stats[$key] }}</div><small class="text-muted-sb">{{ $label }}</small></div>
            </a>
        </div>
    @endforeach
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="sb-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center px-2 mb-2">
                <h5 class="mb-0">Dernières notifications</h5>
                <a href="{{ route('notifications.index') }}" class="small">Tout voir</a>
            </div>
            @forelse ($notifications as $n)
                <a href="{{ route('notifications.open', $n) }}" class="sb-notif {{ $n->read_at ? '' : 'unread' }}">
                    <div class="ico"><i class="bi {{ $n->icon() }}"></i></div>
                    <div><div>{{ $n->message }}</div><small class="text-muted-sb">{{ $n->created_at->diffForHumans() }}</small></div>
                </a>
            @empty
                <p class="text-muted-sb p-3 mb-0">Aucune notification pour le moment.</p>
            @endforelse
        </div>
    </div>
    <div class="col-lg-6">
        <div class="sb-card p-3 h-100">
            <h5 class="px-2 mb-3">Étudiants suggérés</h5>
            @forelse ($suggestions as $s)
                <a href="{{ route('students.show', $s) }}" class="sb-notif">
                    <x-avatar :user="$s" :size="44" />
                    <div class="min-w-0">
                        <strong>{{ $s->name }}</strong><br>
                        @foreach ($s->userSkills->where('type', 'offered')->take(3) as $us)
                            <span class="badge-offered">{{ $us->skill->name }}</span>
                        @endforeach
                    </div>
                </a>
            @empty
                <p class="text-muted-sb p-3 mb-0">Pas encore de suggestion. Ajoute des compétences pour en recevoir.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
