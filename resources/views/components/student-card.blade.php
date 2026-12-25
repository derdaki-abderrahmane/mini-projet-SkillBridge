@props(['student'])
<div class="sb-card sb-card-hover h-100 p-3">
    <div class="d-flex align-items-center gap-3 mb-3">
        <x-avatar :user="$student" :size="54" />
        <div class="min-w-0">
            <h6 class="mb-0 text-truncate">{{ $student->name }}</h6>
            <small class="text-muted-sb">{{ $student->profile?->field_of_study ?? 'Étudiant' }}@if($student->profile?->study_level), {{ $student->profile->study_level }}@endif</small>
        </div>
    </div>
    <div class="mb-2">
        <small class="text-muted-sb d-block mb-1"><i class="bi bi-mortarboard"></i> Maîtrise</small>
        @forelse ($student->userSkills->where('type', 'offered')->take(4) as $us)
            <x-skill-badge :us="$us" />
        @empty
            <small class="text-muted-sb">Aucune compétence proposée</small>
        @endforelse
    </div>
    <div class="mb-3">
        <small class="text-muted-sb d-block mb-1"><i class="bi bi-search-heart"></i> Veut apprendre</small>
        @forelse ($student->userSkills->where('type', 'wanted')->take(4) as $us)
            <x-skill-badge :us="$us" />
        @empty
            <small class="text-muted-sb">Aucune compétence recherchée</small>
        @endforelse
    </div>
    <a href="{{ route('students.show', $student) }}" class="btn btn-outline-sb btn-sm w-100">Voir le profil</a>
</div>
