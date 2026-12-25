@extends('layouts.guest')
@section('title', 'Connexion')
@section('content')
<div class="auth-wrap py-4">
    <div class="container" style="max-width:460px">
        <a href="{{ route('home') }}" class="d-block text-center text-white fs-3 fw-bold mb-4"><i class="bi bi-mortarboard-fill"></i> SkillBridge</a>
        <div class="sb-card p-4 p-md-5">
            <h3 class="mb-1">Content de te revoir</h3>
            <p class="text-muted-sb mb-4">Connecte-toi pour retrouver tes échanges.</p>
            @include('layouts.flash')
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label">Adresse e-mail</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required autofocus>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Mot de passe</label>
                    <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label" for="remember">Rester connecté</label>
                </div>
                <button class="btn btn-sb w-100 py-2">Se connecter</button>
            </form>
            <p class="text-center mt-4 mb-0">Pas encore de compte ? <a href="{{ route('register') }}" class="fw-semibold">Inscris-toi</a></p>
        </div>
    </div>
</div>
@endsection
