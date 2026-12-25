<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ExchangeRequest extends Model
{
    protected $fillable = ['requester_id', 'receiver_id', 'offered_skill_id', 'wanted_skill_id', 'message', 'status'];

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requester_id');
    }

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    public function offeredSkill(): BelongsTo
    {
        return $this->belongsTo(Skill::class, 'offered_skill_id');
    }

    public function wantedSkill(): BelongsTo
    {
        return $this->belongsTo(Skill::class, 'wanted_skill_id');
    }

    public function conversation(): HasOne
    {
        return $this->hasOne(Conversation::class);
    }

    public function scopeInvolving($query, int $userId)
    {
        return $query->where(fn ($q) => $q->where('requester_id', $userId)->orWhere('receiver_id', $userId));
    }

    public function statusLabel(): string
    {
        return ['pending' => 'En attente', 'accepted' => 'Acceptée', 'declined' => 'Refusée'][$this->status] ?? $this->status;
    }

    public function statusClass(): string
    {
        return ['pending' => 'warning', 'accepted' => 'success', 'declined' => 'danger'][$this->status] ?? 'secondary';
    }
}
