@extends('layouts.app')
@section('title', 'Gestion des compétences')
@section('content')
<h3 class="mb-4">Gestion des compétences</h3>
<form method="POST" action="{{ route('admin.skills.store') }}" class="sb-card p-3 mb-4">
    @csrf
    <div class="row g-2 align-items-end">
        <div class="col-md-5">
            <label for="name" class="form-label">Nouvelle compétence</label>
            <input id="name" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required>
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-5">
            <label for="category" class="form-label">Domaine</label>
            <select id="category" name="category" class="form-select">@foreach ($categories as $c)<option>{{ $c }}</option>@endforeach</select>
        </div>
        <div class="col-md-2 d-grid"><button class="btn btn-sb">Ajouter</button></div>
    </div>
</form>
<div class="sb-card p-2 table-responsive">
    <table class="table align-middle mb-0">
        <thead><tr><th>Compétence</th><th>Domaine</th><th>Utilisée par</th><th class="text-end">Action</th></tr></thead>
        <tbody>
        @foreach ($skills as $s)
            <tr>
                <td class="fw-semibold">{{ $s->name }}</td><td>{{ $s->category }}</td><td>{{ $s->user_skills_count }} étudiant(s)</td>
                <td class="text-end"><form method="POST" action="{{ route('admin.skills.destroy', $s) }}" onsubmit="return confirm('Supprimer cette compétence ? Les demandes liées seront aussi supprimées.')">@csrf @method('DELETE')<button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button></form></td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $skills->links() }}</div>
@endsection
