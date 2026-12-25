@extends('layouts.guest')
@section('title', 'Échange de compétences entre étudiants')
@section('content')
<nav class="navbar navbar-expand bg-white py-3">
    <div class="container">
        <a class="navbar-brand fw-bold fs-4" href="{{ route('home') }}"><i class="bi bi-mortarboard-fill text-primary"></i> SkillBridge</a>
        <div class="ms-auto d-flex gap-2">
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-sb">Mon espace</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline-sb">Connexion</a>
                <a href="{{ route('register') }}" class="btn btn-sb">Créer un compte</a>
            @endauth
        </div>
    </div>
</nav>

<section class="landing-hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <h1 class="fw-bold mb-3">Tu maîtrises PHP. Elle maîtrise Photoshop. Échangez.</h1>
                <p class="fs-5 mb-4" style="color:#d5dcff;max-width:560px">SkillBridge met en relation les étudiants de l'ESTO pour s'enseigner mutuellement leurs compétences, gratuitement.</p>
                <a href="{{ route('register') }}" class="btn btn-light btn-lg rounded-3 fw-semibold px-4 me-2">Commencer</a>
                <a href="#comment" class="btn btn-outline-light btn-lg rounded-3 px-4">Comment ça marche</a>
            </div>
            <div class="col-lg-5">
                <div class="sb-card p-4 text-dark">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <span class="sb-avatar" style="width:48px;height:48px">YE</span>
                        <div><strong>Yassine</strong><br><span class="badge-offered">PHP</span> <span class="badge-offered">Laravel</span></div>
                    </div>
                    <div class="text-center text-muted-sb my-2"><i class="bi bi-arrow-down-up fs-4"></i></div>
                    <div class="d-flex align-items-center gap-3">
                        <span class="sb-avatar" style="width:48px;height:48px">SB</span>
                        <div><strong>Salma</strong><br><span class="badge-wanted">Photoshop</span> <span class="badge-wanted">Design UI/UX</span></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container py-5" id="comment">
    <div class="row g-4">
        @foreach ([
            ['bi-person-badge', 'Crée ton profil', 'Indique ce que tu maîtrises et ce que tu veux apprendre, avec ton niveau.'],
            ['bi-search-heart', 'Trouve ton binôme', 'Cherche par compétence, par nom ou par domaine et consulte les profils.'],
            ['bi-arrow-left-right', 'Propose un échange', 'Envoie une demande : ta compétence contre la sienne. Il accepte ou refuse.'],
            ['bi-chat-dots', 'Discutez', 'Une fois la demande acceptée, la messagerie privée s\'ouvre pour organiser vos séances.'],
        ] as [$icon, $title, $text])
            <div class="col-md-6 col-lg-3">
                <div class="sb-card p-4 h-100">
                    <div class="feature-ico mb-3"><i class="bi {{ $icon }}"></i></div>
                    <h5>{{ $title }}</h5>
                    <p class="text-muted-sb mb-0">{{ $text }}</p>
                </div>
            </div>
        @endforeach
    </div>
</section>

<footer class="text-center text-muted-sb py-4">SkillBridge · Projet universitaire ESTO Oujda · Laravel 12</footer>
@endsection
