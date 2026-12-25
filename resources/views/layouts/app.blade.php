<!DOCTYPE html>
<html lang="fr">
<head>
    @include('layouts.head')
</head>
<body>
@php
    $me = auth()->user();
    $unread = $me->appNotifications()->whereNull('read_at')->count();
@endphp
<div class="sb-shell">
    {{-- ===== Barre latérale ===== --}}
    <aside class="sb-sidebar offcanvas-lg offcanvas-start" tabindex="-1" id="sidebar" aria-label="Navigation principale">
        <div class="offcanvas-body">
            <a href="{{ $me->isAdmin() ? route('admin.dashboard') : route('dashboard') }}" class="sb-brand"><i class="bi bi-mortarboard-fill"></i> SkillBridge</a>
            <nav class="sb-nav flex-grow-1 overflow-auto">
                @if ($me->isAdmin())
                    <div class="label">Administration</div>
                    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2"></i> Vue d'ensemble</a>
                    <a href="{{ route('admin.users') }}" class="{{ request()->routeIs('admin.users*') ? 'active' : '' }}"><i class="bi bi-people"></i> Étudiants</a>
                    <a href="{{ route('admin.skills') }}" class="{{ request()->routeIs('admin.skills*') ? 'active' : '' }}"><i class="bi bi-stars"></i> Compétences</a>
                    <a href="{{ route('admin.exchanges') }}" class="{{ request()->routeIs('admin.exchanges*') ? 'active' : '' }}"><i class="bi bi-arrow-left-right"></i> Demandes d'échange</a>
                @else
                    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"><i class="bi bi-grid-1x2"></i> Tableau de bord</a>
                    <a href="{{ route('students.index') }}" class="{{ request()->routeIs('students.index') ? 'active' : '' }}"><i class="bi bi-search"></i> Rechercher</a>
                    <a href="{{ route('skills.index') }}" class="{{ request()->routeIs('skills.*') ? 'active' : '' }}"><i class="bi bi-lightbulb"></i> Mes compétences</a>
                    <div class="label">Échanges</div>
                    <a href="{{ route('exchanges.received') }}" class="{{ request()->routeIs('exchanges.received') ? 'active' : '' }}"><i class="bi bi-inbox"></i> Demandes reçues</a>
                    <a href="{{ route('exchanges.sent') }}" class="{{ request()->routeIs('exchanges.sent') ? 'active' : '' }}"><i class="bi bi-send"></i> Demandes envoyées</a>
                    <a href="{{ route('exchanges.accepted') }}" class="{{ request()->routeIs('exchanges.accepted') ? 'active' : '' }}"><i class="bi bi-check2-circle"></i> Échanges acceptés</a>
                    <a href="{{ route('conversations.index') }}" class="{{ request()->routeIs('conversations.*') ? 'active' : '' }}"><i class="bi bi-chat-dots"></i> Messagerie</a>
                @endif
                <div class="label">Compte</div>
                @unless ($me->isAdmin())
                    <a href="{{ route('profile.show') }}" class="{{ request()->routeIs('profile.*') ? 'active' : '' }}"><i class="bi bi-person-circle"></i> Mon profil</a>
                @endunless
                <a href="{{ route('notifications.index') }}" class="{{ request()->routeIs('notifications.*') ? 'active' : '' }}"><i class="bi bi-bell"></i> Notifications
                    @if ($unread) <span class="badge rounded-pill bg-danger ms-auto">{{ $unread }}</span> @endif
                </a>
                <a href="{{ route('settings.edit') }}" class="{{ request()->routeIs('settings.*') ? 'active' : '' }}"><i class="bi bi-gear"></i> Paramètres</a>
            </nav>
            <form method="POST" action="{{ route('logout') }}" class="sb-nav">
                @csrf
                <button type="submit"><i class="bi bi-box-arrow-left"></i> Déconnexion</button>
            </form>
        </div>
    </aside>

    {{-- ===== Contenu ===== --}}
    <div class="sb-main">
        <header class="sb-topbar">
            <div class="container-fluid px-3 px-lg-4 d-flex align-items-center gap-3">
                <button class="btn btn-light d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-label="Ouvrir le menu"><i class="bi bi-list fs-5"></i></button>
                @unless ($me->isAdmin())
                    <form action="{{ route('students.index') }}" method="GET" class="sb-search-wrap">
                        <i class="bi bi-search"></i>
                        <input type="search" name="q" class="form-control sb-search" placeholder="Rechercher un étudiant ou une compétence…" aria-label="Rechercher">
                    </form>
                @endunless
                <div class="ms-auto d-flex align-items-center gap-3">
                    <a href="{{ route('notifications.index') }}" class="btn btn-white bg-white rounded-circle position-relative" style="width:42px;height:42px" aria-label="Notifications">
                        <i class="bi bi-bell"></i>
                        @if ($unread) <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">{{ $unread }}</span> @endif
                    </a>
                    <a href="{{ $me->isAdmin() ? route('admin.dashboard') : route('profile.show') }}" class="d-flex align-items-center gap-2 text-dark">
                        <x-avatar :user="$me" :size="42" />
                        <span class="d-none d-md-inline fw-semibold">{{ $me->name }}</span>
                    </a>
                </div>
            </div>
        </header>

        <main class="container-fluid px-3 px-lg-4 py-4">
            @include('layouts.flash')
            @yield('content')
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
