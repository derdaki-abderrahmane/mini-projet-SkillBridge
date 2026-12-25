@extends('layouts.guest')
@section('title', 'Inscription')
@section('content')
<div class="auth-wrap py-4">
    <div class="container" style="max-width:640px">
        <a href="{{ route('home') }}" class="d-block text-center text-white fs-3 fw-bold mb-4"><i class="bi bi-mortarboard-fill"></i> SkillBridge</a>
        <div class="sb-card p-4 p-md-5">
            <h3 class="mb-1">Crée ton compte étudiant</h3>
            <p class="text-muted-sb mb-4">Quelques informations suffisent, tu pourras compléter ton profil ensuite.</p>
            <form method="POST" action="{{ route('register') }}" class="row g-3">
                @csrf
                <div class="col-md-6">
                    <label for="name" class="form-label">Nom et prénom</label>
                    <input id="name" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required autofocus>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label for="email" class="form-label">Adresse e-mail</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label for="institution" class="form-label">Établissement</label>
                    <input id="institution" name="institution" value="{{ old('institution', 'ESTO Oujda') }}" class="form-control @error('institution') is-invalid @enderror">
                    @error('institution') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label for="field_of_study" class="form-label">Filière</label>
                    <input id="field_of_study" name="field_of_study" value="{{ old('field_of_study') }}" class="form-control @error('field_of_study') is-invalid @enderror">
                    @error('field_of_study') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-12">
                    <label for="study_level" class="form-label">Niveau d'études</label>
                    <select id="study_level" name="study_level" class="form-select @error('study_level') is-invalid @enderror">
                        <option value="">— Choisir —</option>
                        @foreach ($levels as $level)
                            <option value="{{ $level }}" @selected(old('study_level') === $level)>{{ $level }}</option>
                        @endforeach
                    </select>
                    @error('study_level') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label for="password" class="form-label">Mot de passe</label>
                    <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" required aria-describedby="pwdHelp">
                    <div id="pwdHelp" class="form-text">8 caractères minimum, avec lettres et chiffres.</div>
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label for="password_confirmation" class="form-label">Confirmer le mot de passe</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                </div>
                <div class="col-12"><button class="btn btn-sb w-100 py-2">Créer mon compte</button></div>
            </form>
            <p class="text-center mt-4 mb-0">Déjà inscrit ? <a href="{{ route('login') }}" class="fw-semibold">Connexion</a></p>
        </div>
    </div>
</div>
@endsection
