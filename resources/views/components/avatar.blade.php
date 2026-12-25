@props(['user', 'size' => 44])
@if ($user->photoUrl())
    <img src="{{ $user->photoUrl() }}" alt="Photo de {{ $user->name }}" class="sb-avatar" style="width:{{ $size }}px;height:{{ $size }}px">
@else
    <span class="sb-avatar" style="width:{{ $size }}px;height:{{ $size }}px;font-size:{{ round($size * 0.38) }}px">{{ $user->initials() }}</span>
@endif
