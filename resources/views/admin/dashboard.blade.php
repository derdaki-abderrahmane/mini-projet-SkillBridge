@extends('layouts.app')
@section('title', 'Administration')
@section('content')
<div class="sb-hero p-4 p-md-5 mb-4">
    <h2 class="mb-1">Administration</h2>
    <p class="text-muted-sb mb-0">Vue d'ensemble de la plateforme SkillBridge.</p>
</div>
<div class="row g-3 mb-4">
    @foreach ([
        ['students', 'Étudiants inscrits', 'bi-people', ''], ['active', 'Comptes actifs', 'bi-person-check', 'violet'],
        ['skills', 'Compétences', 'bi-stars', ''], ['requests', 'Demandes d\'échange', 'bi-arrow-left-right', 'violet'],
        ['pending', 'En attente', 'bi-hourglass-split', ''], ['accepted', 'Acceptées', 'bi-check2-circle', 'violet'],
        ['declined', 'Refusées', 'bi-x-circle', ''], ['messages', 'Messages échangés', 'bi-chat-dots', 'violet'],
    ] as [$key, $label, $icon, $color])
        <div class="col-6 col-xl-3">
            <div class="sb-card sb-stat {{ $color }}"><div class="icon"><i class="bi {{ $icon }}"></i></div><div><div class="num">{{ $stats[$key] }}</div><small class="text-muted-sb">{{ $label }}</small></div></div>
        </div>
    @endforeach
</div>
<div class="row g-4">
    <div class="col-lg-6">
        <div class="sb-card p-4 h-100">
            <h5 class="mb-3">Derniers inscrits</h5>
            @foreach ($latestUsers as $u)
                <div class="d-flex align-items-center gap-3 py-2 border-bottom">
                    <x-avatar :user="$u" :size="40" />
                    <div class="flex-grow-1"><strong>{{ $u->name }}</strong><br><small class="text-muted-sb">{{ $u->email }}</small></div>
                    <small class="text-muted-sb">{{ $u->created_at->diffForHumans() }}</small>
                </div>
            @endforeach
        </div>
    </div>
    <div class="col-lg-6">
        <div class="sb-card p-4 h-100">
            <h5 class="mb-3">Compétences les plus utilisées</h5>
            @php $max = max(1, $topSkills->max('user_skills_count')); @endphp
            @foreach ($topSkills as $s)
                <div class="mb-3">
                    <div class="d-flex justify-content-between"><span>{{ $s->name }}</span><strong>{{ $s->user_skills_count }}</strong></div>
                    <div class="progress" style="height:8px"><div class="progress-bar" style="width:{{ $s->user_skills_count / $max * 100 }}%;background:var(--sb-violet)"></div></div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
