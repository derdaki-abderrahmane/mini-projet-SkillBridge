<?php

namespace App\Http\Requests;

use App\Models\Skill;
use App\Models\UserSkill;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserSkillRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'type' => ['required', Rule::in(array_keys(UserSkill::TYPES))],
            'level' => ['required', Rule::in(array_keys(UserSkill::LEVELS))],
        ];

        // Le nom de la compétence n'est demandé qu'à la création
        if ($this->isMethod('post')) {
            $rules['skill_name'] = ['required', 'string', 'max:100'];
            $rules['category'] = ['nullable', Rule::in(Skill::CATEGORIES)];
        }

        return $rules;
    }
}
