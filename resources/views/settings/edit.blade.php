@extends('layouts.app')
@section('title', 'Paramètres du compte')
@section('content')
<h3 class="mb-4">Paramètres du compte</h3>
<div class="row g-4" style="max-width:1000px">
    <div class="col-lg-6">
        <form method="POST" action="{{ route('settings.password') }}" class="sb-card p-4 h-100">
            @csrf @method('PUT')
            <h5 class="mb-3">Modifier le mot de passe</h5>
            <div class="mb-3">
                <label for="current_password" class="form-label">Mot de passe actuel</label>
                <input type="password" id="current_password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" required>
                @error('current_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Nouveau mot de passe</label>
                <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-4">
                <label for="password_confirmation" class="form-label">Confirmer</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
            </div>
            <button class="btn btn-sb">Mettre à jour</button>
        </form>
    </div>
    @unless (auth()->user()->isAdmin())
        <div class="col-lg-6">
            <form method="POST" action="{{ route('settings.destroy') }}" class="sb-card p-4 h-100" onsubmit="return confirm('Supprimer définitivement ton compte ?')">
                @csrf @method('DELETE')
                <h5 class="mb-2 text-danger">Supprimer mon compte</h5>
                <p class="text-muted-sb">Cette action est définitive : profil, compétences, demandes et messages seront effacés.</p>
                <label for="del_password" class="form-label">Confirme avec ton mot de passe</label>
                <input type="password" id="del_password" name="password" class="form-control mb-3" required>
                <button class="btn btn-outline-danger rounded-3">Supprimer mon compte</button>
            </form>
        </div>
    @endunless
</div>
@endsection
