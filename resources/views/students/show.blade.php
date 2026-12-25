@extends('layouts.app')
@section('title', $student->name)
@section('content')
@php $own = $student->id === auth()->id(); @endphp
<div class="sb-card p-4 mb-4">
    <div class="d-flex flex-wrap align-items-center gap-4">
        <x-avatar :user="$student" :size="96" />
        <div class="flex-grow-1">
            <h3 class="mb-1">{{ $student->name }}</h3>
            <p class="text-muted-sb mb-1">
                <i class="bi bi-building"></i> {{ $student->profile?->institution ?? 'Établissement non renseigné' }}
                @if ($student->profile?->field_of_study) · {{ $student->profile->field_of_study }} @endif
                @if ($student->profile?->study_level) · {{ $student->profile->study_level }} @endif
            </p>
            @if ($own || auth()->user()->isAdmin())
                <p class="text-muted-sb mb-0"><i class="bi bi-envelope"></i> {{ $student->email }}</p>
            @endif
        </div>
        <div>
            @if ($own)
                <a href="{{ route('profile.edit') }}" class="btn btn-sb"><i class="bi bi-pencil"></i> Modifier mon profil</a>
            @elseif (! auth()->user()->isAdmin())
                <a href="{{ route('exchanges.create', $student) }}" class="btn btn-sb"><i class="bi bi-arrow-left-right"></i> Proposer un échange</a>
            @endif
        </div>
    </div>
    @if ($student->profile?->bio)
        <hr>
        <p class="mb-0" style="white-space:pre-line">{{ $student->profile->bio }}</p>
    @endif
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="sb-card p-4 h-100">
            <h5 class="mb-3"><i class="bi bi-mortarboard text-primary"></i> Compétences maîtrisées</h5>
            @forelse ($student->userSkills->where('type', 'offered') as $us)
                <x-skill-badge :us="$us" />
            @empty
                <p class="text-muted-sb mb-0">Aucune compétence proposée.</p>
            @endforelse
        </div>
    </div>
    <div class="col-md-6">
        <div class="sb-card p-4 h-100">
            <h5 class="mb-3"><i class="bi bi-search-heart" style="color:var(--sb-violet)"></i> Souhaite apprendre</h5>
            @forelse ($student->userSkills->where('type', 'wanted') as $us)
                <x-skill-badge :us="$us" />
            @empty
                <p class="text-muted-sb mb-0">Aucune compétence recherchée.</p>
            @endforelse
        </div>
    </div>
</div>
@if ($own)
    <div class="mt-3"><a href="{{ route('skills.index') }}" class="btn btn-outline-sb">Gérer mes compétences</a></div>
@endif
@endsection
