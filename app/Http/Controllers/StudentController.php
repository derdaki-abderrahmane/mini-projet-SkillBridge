<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use App\Models\User;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $category = $request->query('category');

        $students = User::with('profile', 'userSkills.skill')
            ->where('role', 'student')->where('is_active', true)->where('id', '!=', auth()->id())
            ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")
                    ->orWhereHas('userSkills.skill', fn ($s) => $s->where('name', 'like', "%{$q}%"));
            }))
            ->when($category, fn ($query) => $query->whereHas('userSkills.skill', fn ($s) => $s->where('category', $category)))
            ->orderBy('name')->paginate(9)->withQueryString();

        return view('students.index', [
            'students' => $students,
            'categories' => Skill::CATEGORIES,
            'q' => $q,
            'category' => $category,
        ]);
    }

    public function show(User $student)
    {
        abort_if(! $student->is_active && ! auth()->user()->isAdmin(), 404);

        return view('students.show', ['student' => $student->load('profile', 'userSkills.skill')]);
    }
}
