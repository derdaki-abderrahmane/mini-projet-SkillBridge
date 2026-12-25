<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreExchangeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->route('student')->id !== $this->user()->id;
    }

    public function rules(): array
    {
        return [
            // La compétence proposée doit faire partie de MES compétences proposées
            'offered_skill_id' => ['required', Rule::exists('user_skills', 'skill_id')
                ->where('user_id', $this->user()->id)->where('type', 'offered')],
            // La compétence demandée doit être proposée par le destinataire
            'wanted_skill_id' => ['required', Rule::exists('user_skills', 'skill_id')
                ->where('user_id', $this->route('student')->id)->where('type', 'offered')],
            'message' => ['nullable', 'string', 'max:500'],
        ];
    }
}
