<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Profile extends Model
{
    public const LEVELS = [
        'DUT 1ère année', 'DUT 2ème année', 'Licence Pro', 'Licence',
        'Master', 'Ingénieur', 'Doctorat', 'Autre',
    ];

    protected $fillable = ['user_id', 'photo', 'institution', 'field_of_study', 'study_level', 'bio'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
