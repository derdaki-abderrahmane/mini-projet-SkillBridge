@extends('layouts.app')
@section('title', 'Mes compétences')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">Mes compétences</h3>
    <a href="{{ route('skills.create') }}" class="btn btn-sb"><i class="bi bi-plus-lg"></i> Ajouter</a>
</div>
<div class="row g-4">
    @foreach ([['offered', 'Je maîtrise', $offered, 'bi-mortarboard'], ['wanted', 'Je veux apprendre', $wanted, 'bi-search-heart']] as [$type, $title, $list, $icon])
        <div class="col-lg-6">
            <div class="sb-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0"><i class="bi {{ $icon }}"></i> {{ $title }} <span class="badge bg-light text-dark">{{ $list->count() }}</span></h5>
                    <a href="{{ route('skills.create', ['type' => $type]) }}" class="small">Ajouter</a>
                </div>
                @forelse ($list as $us)
                    <div class="d-flex align-items-center justify-content-between border-bottom py-2">
                        <div>
                            <strong>{{ $us->skill->name }}</strong>
                            <span class="badge-{{ $type }} ms-1">{{ $us->levelLabel() }}</span><br>
                            <small class="text-muted-sb">{{ $us->skill->category }}</small>
                        </div>
                        <div class="d-flex gap-1">
                            <a href="{{ route('skills.edit', $us) }}" class="btn btn-sm btn-light" aria-label="Modifier {{ $us->skill->name }}"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('skills.destroy', $us) }}" onsubmit="return confirm('Supprimer cette compétence ?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-light text-danger" aria-label="Supprimer {{ $us->skill->name }}"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-muted-sb mb-0">Rien ici pour l'instant. <a href="{{ route('skills.create', ['type' => $type]) }}">Ajoute ta première compétence.</a></p>
                @endforelse
            </div>
        </div>
    @endforeach
</div>
@endsection
