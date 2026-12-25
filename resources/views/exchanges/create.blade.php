@extends('layouts.app')
@section('title', 'Proposer un échange')
@section('content')
<h3 class="mb-4">Proposer un échange à {{ $student->name }}</h3>
@if ($mine->isEmpty() || $theirs->isEmpty())
    <div class="sb-card p-4" style="max-width:640px">
        @if ($mine->isEmpty())
            <p>Pour proposer un échange, ajoute d'abord une compétence que tu maîtrises.</p>
            <a href="{{ route('skills.create', ['type' => 'offered']) }}" class="btn btn-sb">Ajouter une compétence</a>
        @else
            <p class="mb-0">{{ $student->name }} n'a encore proposé aucune compétence : impossible de lui envoyer une demande pour le moment.</p>
        @endif
    </div>
@else
    <form method="POST" action="{{ route('exchanges.store', $student) }}" class="sb-card p-4" style="max-width:640px">
        @csrf
        <div class="mb-3">
            <label for="offered_skill_id" class="form-label">Je lui enseigne</label>
            <select id="offered_skill_id" name="offered_skill_id" class="form-select @error('offered_skill_id') is-invalid @enderror" required>
                @foreach ($mine as $us)
                    <option value="{{ $us->skill_id }}" @selected(old('offered_skill_id') == $us->skill_id)>{{ $us->skill->name }} ({{ $us->levelLabel() }})</option>
                @endforeach
            </select>
            @error('offered_skill_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label for="wanted_skill_id" class="form-label">Je voudrais apprendre</label>
            <select id="wanted_skill_id" name="wanted_skill_id" class="form-select @error('wanted_skill_id') is-invalid @enderror" required>
                @foreach ($theirs as $us)
                    <option value="{{ $us->skill_id }}" @selected(old('wanted_skill_id') == $us->skill_id)>{{ $us->skill->name }} ({{ $us->levelLabel() }})</option>
                @endforeach
            </select>
            @error('wanted_skill_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-4">
            <label for="message" class="form-label">Message (facultatif)</label>
            <textarea id="message" name="message" rows="3" maxlength="500" class="form-control @error('message') is-invalid @enderror" placeholder="Présente-toi en quelques mots…">{{ old('message') }}</textarea>
            @error('message') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-sb"><i class="bi bi-send"></i> Envoyer la demande</button>
            <a href="{{ route('students.show', $student) }}" class="btn btn-light rounded-3">Annuler</a>
        </div>
    </form>
@endif
@endsection
