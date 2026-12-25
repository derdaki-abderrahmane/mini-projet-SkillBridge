<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Skill extends Model
{
    public const CATEGORIES = [
        'Développement', 'Design', 'Réseaux et systèmes', 'Cybersécurité',
        'Données', 'Bureautique', 'Langues', 'Autre',
    ];

    protected $fillable = ['name', 'category'];

    public function userSkills(): HasMany
    {
        return $this->hasMany(UserSkill::class);
    }
}
