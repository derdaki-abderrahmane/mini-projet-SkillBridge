<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserSkillRequest;
use App\Models\Skill;
use App\Models\UserSkill;

// Gestion des compétences de l'étudiant connecté (table user_skills).
class SkillController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        return view('skills.index', [
            'offered' => $user->offeredSkills()->with('skill')->get(),
            'wanted' => $user->wantedSkills()->with('skill')->get(),
        ]);
    }

    public function create()
    {
        return view('skills.form', [
            'userSkill' => new UserSkill(['type' => request('type', 'offered'), 'level' => 'debutant']),
            'skillNames' => Skill::orderBy('name')->pluck('name'),
        ]);
    }

    public function store(UserSkillRequest $request)
    {
        $skill = Skill::firstOrCreate(
            ['name' => trim($request->skill_name)],
            ['category' => $request->category ?: 'Autre']
        );

        $request->user()->userSkills()->updateOrCreate(
            ['skill_id' => $skill->id, 'type' => $request->type],
            ['level' => $request->level]
        );

        return redirect()->route('skills.index')->with('success', 'Compétence enregistrée.');
    }

    public function edit(UserSkill $userSkill)
    {
        $this->authorizeOwner($userSkill);

        return view('skills.form', ['userSkill' => $userSkill->load('skill'), 'skillNames' => collect()]);
    }

    public function update(UserSkillRequest $request, UserSkill $userSkill)
    {
        $this->authorizeOwner($userSkill);

        $duplicate = UserSkill::where('user_id', $userSkill->user_id)
            ->where('skill_id', $userSkill->skill_id)->where('type', $request->type)
            ->where('id', '!=', $userSkill->id)->exists();

        if ($duplicate) {
            return back()->withErrors(['type' => 'Cette compétence existe déjà dans cette liste.']);
        }

        $userSkill->update($request->only('type', 'level'));

        return redirect()->route('skills.index')->with('success', 'Compétence modifiée.');
    }

    public function destroy(UserSkill $userSkill)
    {
        $this->authorizeOwner($userSkill);
        $userSkill->delete();

        return redirect()->route('skills.index')->with('success', 'Compétence supprimée.');
    }

    private function authorizeOwner(UserSkill $userSkill): void
    {
        abort_unless($userSkill->user_id === auth()->id(), 403);
    }
}
