<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SkillController extends Controller
{
    public function index()
    {
        return view('admin.skills', [
            'skills' => Skill::withCount('userSkills')->orderBy('category')->orderBy('name')->paginate(15),
            'categories' => Skill::CATEGORIES,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:skills,name'],
            'category' => ['required', Rule::in(Skill::CATEGORIES)],
        ]);

        Skill::create($data);

        return back()->with('success', 'Compétence ajoutée.');
    }

    public function destroy(Skill $skill)
    {
        $skill->delete();

        return back()->with('success', 'Compétence supprimée.');
    }
}
