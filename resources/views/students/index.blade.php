@extends('layouts.app')
@section('title', 'Rechercher des étudiants')
@section('content')
<h3 class="mb-3">Rechercher des étudiants</h3>
<form method="GET" action="{{ route('students.index') }}" class="sb-card p-3 mb-4">
    <div class="row g-2">
        <div class="col-md-6">
            <label for="q" class="visually-hidden">Nom ou compétence</label>
            <input id="q" name="q" value="{{ $q }}" class="form-control" placeholder="Nom d'un étudiant ou compétence (ex. Laravel)">
        </div>
        <div class="col-md-4">
            <label for="category" class="visually-hidden">Domaine</label>
            <select id="category" name="category" class="form-select">
                <option value="">Tous les domaines</option>
                @foreach ($categories as $c)
                    <option value="{{ $c }}" @selected($category === $c)>{{ $c }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-grid"><button class="btn btn-sb"><i class="bi bi-search"></i> Chercher</button></div>
    </div>
</form>

<div class="row g-3">
    @forelse ($students as $student)
        <div class="col-md-6 col-xl-4"><x-student-card :student="$student" /></div>
    @empty
        <div class="col-12"><div class="sb-card p-5 text-center text-muted-sb">Aucun étudiant ne correspond à cette recherche. Essaie un autre mot-clé ou un autre domaine.</div></div>
    @endforelse
</div>
<div class="mt-4">{{ $students->links() }}</div>
@endsection
