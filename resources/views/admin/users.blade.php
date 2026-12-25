@extends('layouts.app')
@section('title', 'Gestion des étudiants')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h3 class="mb-0">Gestion des utilisateurs</h3>
    <form method="GET" class="d-flex gap-2">
        <input name="q" value="{{ $q }}" class="form-control" placeholder="Nom ou e-mail" aria-label="Rechercher">
        <button class="btn btn-sb"><i class="bi bi-search"></i></button>
    </form>
</div>
<div class="sb-card p-2 table-responsive">
    <table class="table align-middle mb-0">
        <thead><tr><th>Utilisateur</th><th>Rôle</th><th>Compétences</th><th>Statut</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
        @foreach ($users as $u)
            <tr>
                <td><div class="d-flex align-items-center gap-2"><x-avatar :user="$u" :size="38" /><div><a href="{{ route('students.show', $u) }}" class="fw-semibold text-reset">{{ $u->name }}</a><br><small class="text-muted-sb">{{ $u->email }}</small></div></div></td>
                <td><span class="badge {{ $u->isAdmin() ? 'text-bg-dark' : 'text-bg-light' }}">{{ $u->isAdmin() ? 'Administrateur' : 'Étudiant' }}</span></td>
                <td>{{ $u->user_skills_count }}</td>
                <td><span class="badge text-bg-{{ $u->is_active ? 'success' : 'secondary' }}">{{ $u->is_active ? 'Actif' : 'Désactivé' }}</span></td>
                <td class="text-end">
                    @if ($u->id !== auth()->id())
                        <form method="POST" action="{{ route('admin.users.active', $u) }}" class="d-inline">@csrf @method('PATCH')<button class="btn btn-sm btn-light" title="Activer / désactiver"><i class="bi bi-power"></i></button></form>
                        <form method="POST" action="{{ route('admin.users.role', $u) }}" class="d-inline" onsubmit="return confirm('Changer le rôle de cet utilisateur ?')">@csrf @method('PATCH')<button class="btn btn-sm btn-light" title="Changer le rôle"><i class="bi bi-shield-check"></i></button></form>
                        <form method="POST" action="{{ route('admin.users.destroy', $u) }}" class="d-inline" onsubmit="return confirm('Supprimer définitivement {{ addslashes($u->name) }} ?')">@csrf @method('DELETE')<button class="btn btn-sm btn-light text-danger" title="Supprimer"><i class="bi bi-trash"></i></button></form>
                    @else
                        <small class="text-muted-sb">Vous</small>
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $users->links() }}</div>
@endsection
