@extends('layouts.app')
@section('title', 'Modifier mon profil')
@section('content')
<h3 class="mb-4">Modifier mon profil</h3>
<form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="sb-card p-4" style="max-width:820px">
    @csrf @method('PUT')
    <div class="d-flex align-items-center gap-3 mb-4">
        <x-avatar :user="$user" :size="80" />
        <div class="flex-grow-1">
            <label for="photo" class="form-label">Photo de profil</label>
            <input type="file" id="photo" name="photo" accept="image/png,image/jpeg,image/webp" class="form-control @error('photo') is-invalid @enderror">
            <div class="form-text">JPG, PNG ou WEBP, 2 Mo maximum.</div>
            @error('photo') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>
    <div class="row g-3">
        <div class="col-md-6">
            <label for="name" class="form-label">Nom et prénom</label>
            <input id="name" name="name" value="{{ old('name', $user->name) }}" class="form-control @error('name') is-invalid @enderror" required>
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6">
            <label for="email" class="form-label">Adresse e-mail</label>
            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" class="form-control @error('email') is-invalid @enderror" required>
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6">
            <label for="institution" class="form-label">Établissement</label>
            <input id="institution" name="institution" value="{{ old('institution', $user->profile?->institution) }}" class="form-control @error('institution') is-invalid @enderror">
            @error('institution') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6">
            <label for="field_of_study" class="form-label">Filière</label>
            <input id="field_of_study" name="field_of_study" value="{{ old('field_of_study', $user->profile?->field_of_study) }}" class="form-control @error('field_of_study') is-invalid @enderror">
            @error('field_of_study') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-12">
            <label for="study_level" class="form-label">Niveau d'études</label>
            <select id="study_level" name="study_level" class="form-select @error('study_level') is-invalid @enderror">
                <option value="">— Choisir —</option>
                @foreach ($levels as $level)
                    <option value="{{ $level }}" @selected(old('study_level', $user->profile?->study_level) === $level)>{{ $level }}</option>
                @endforeach
            </select>
            @error('study_level') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-12">
            <label for="bio" class="form-label">Description personnelle</label>
            <textarea id="bio" name="bio" rows="4" class="form-control @error('bio') is-invalid @enderror" maxlength="1000">{{ old('bio', $user->profile?->bio) }}</textarea>
            @error('bio') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>
    <div class="mt-4 d-flex gap-2">
        <button class="btn btn-sb">Enregistrer</button>
        <a href="{{ route('profile.show') }}" class="btn btn-light rounded-3">Annuler</a>
    </div>
</form>
@endsection
