@extends('layouts.app')
@php $editing = $userSkill->exists; @endphp
@section('title', $editing ? 'Modifier une compétence' : 'Ajouter une compétence')
@section('content')
<h3 class="mb-4">{{ $editing ? 'Modifier la compétence' : 'Ajouter une compétence' }}</h3>
<form method="POST" action="{{ $editing ? route('skills.update', $userSkill) : route('skills.store') }}" class="sb-card p-4" style="max-width:640px">
    @csrf
    @if ($editing) @method('PUT') @endif
    <div class="mb-3">
        <label for="skill_name" class="form-label">Compétence</label>
        @if ($editing)
            <input id="skill_name" class="form-control" value="{{ $userSkill->skill->name }}" disabled>
        @else
            <input id="skill_name" name="skill_name" list="skillList" value="{{ old('skill_name') }}" class="form-control @error('skill_name') is-invalid @enderror" placeholder="Ex. PHP, Photoshop, Excel…" required>
            <datalist id="skillList">@foreach ($skillNames as $n)<option value="{{ $n }}">@endforeach</datalist>
            @error('skill_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        @endif
    </div>
    @unless ($editing)
        <div class="mb-3">
            <label for="category" class="form-label">Domaine (si la compétence est nouvelle)</label>
            <select id="category" name="category" class="form-select">
                @foreach (\App\Models\Skill::CATEGORIES as $c)
                    <option value="{{ $c }}" @selected(old('category') === $c)>{{ $c }}</option>
                @endforeach
            </select>
        </div>
    @endunless
    <div class="mb-3">
        <label for="type" class="form-label">Type</label>
        <select id="type" name="type" class="form-select @error('type') is-invalid @enderror">
            @foreach (\App\Models\UserSkill::TYPES as $value => $label)
                <option value="{{ $value }}" @selected(old('type', $userSkill->type) === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-4">
        <label for="level" class="form-label">Niveau</label>
        <select id="level" name="level" class="form-select @error('level') is-invalid @enderror">
            @foreach (\App\Models\UserSkill::LEVELS as $value => $label)
                <option value="{{ $value }}" @selected(old('level', $userSkill->level) === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('level') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-sb">{{ $editing ? 'Enregistrer' : 'Ajouter' }}</button>
        <a href="{{ route('skills.index') }}" class="btn btn-light rounded-3">Annuler</a>
    </div>
</form>
@endsection
