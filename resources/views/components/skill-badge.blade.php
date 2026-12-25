@props(['us'])
<span class="badge-{{ $us->type }} d-inline-block mb-1" title="Niveau : {{ $us->levelLabel() }}">
    {{ $us->skill->name }} <small class="opacity-75">· {{ $us->levelLabel() }}</small>
</span>
