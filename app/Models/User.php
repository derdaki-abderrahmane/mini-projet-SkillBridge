<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory;

    protected $fillable = ['name', 'email', 'password', 'role', 'is_active'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function profile(): HasOne
    {
        return $this->hasOne(Profile::class);
    }

    public function userSkills(): HasMany
    {
        return $this->hasMany(UserSkill::class);
    }

    public function offeredSkills(): HasMany
    {
        return $this->hasMany(UserSkill::class)->where('type', 'offered');
    }

    public function wantedSkills(): HasMany
    {
        return $this->hasMany(UserSkill::class)->where('type', 'wanted');
    }

    public function sentRequests(): HasMany
    {
        return $this->hasMany(ExchangeRequest::class, 'requester_id');
    }

    public function receivedRequests(): HasMany
    {
        return $this->hasMany(ExchangeRequest::class, 'receiver_id');
    }

    public function appNotifications(): HasMany
    {
        return $this->hasMany(UserNotification::class)->latest();
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function initials(): string
    {
        $parts = preg_split('/\s+/', trim($this->name));
        $letters = mb_substr($parts[0] ?? '', 0, 1) . mb_substr($parts[1] ?? '', 0, 1);

        return mb_strtoupper($letters);
    }

    public function photoUrl(): ?string
    {
        $photo = $this->profile?->photo;

        return $photo ? asset('storage/' . $photo) : null;
    }
}
