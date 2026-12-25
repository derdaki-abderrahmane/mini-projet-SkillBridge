@extends('layouts.app')
@section('title', 'Gestion des demandes')
@section('content')
<h3 class="mb-4">Demandes d'échange</h3>
<div class="sb-card p-2 table-responsive">
    <table class="table align-middle mb-0">
        <thead><tr><th>Demandeur</th><th>Destinataire</th><th>Échange</th><th>Statut</th><th>Date</th><th class="text-end">Action</th></tr></thead>
        <tbody>
        @forelse ($requests as $r)
            <tr>
                <td>{{ $r->requester->name }}</td><td>{{ $r->receiver->name }}</td>
                <td><span class="badge-offered">{{ $r->offeredSkill->name }}</span> ⇄ <span class="badge-wanted">{{ $r->wantedSkill->name }}</span></td>
                <td><span class="badge text-bg-{{ $r->statusClass() }}">{{ $r->statusLabel() }}</span></td>
                <td><small>{{ $r->created_at->format('d/m/Y H:i') }}</small></td>
                <td class="text-end"><form method="POST" action="{{ route('admin.exchanges.destroy', $r) }}" onsubmit="return confirm('Supprimer cette demande ?')">@csrf @method('DELETE')<button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button></form></td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted-sb p-4">Aucune demande.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $requests->links() }}</div>
@endsection
