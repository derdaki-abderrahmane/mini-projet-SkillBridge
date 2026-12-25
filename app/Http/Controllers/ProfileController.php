<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateProfileRequest;
use App\Models\Profile;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show()
    {
        $user = auth()->user()->load('profile', 'userSkills.skill');

        return view('students.show', ['student' => $user]);
    }

    public function edit()
    {
        return view('profile.edit', ['user' => auth()->user()->load('profile'), 'levels' => Profile::LEVELS]);
    }

    public function update(UpdateProfileRequest $request)
    {
        $user = $request->user();
        $user->update($request->safe()->only(['name', 'email']));

        $data = $request->safe()->only(['institution', 'field_of_study', 'study_level', 'bio']);

        if ($request->hasFile('photo')) {
            if ($old = $user->profile?->photo) {
                Storage::disk('public')->delete($old);
            }
            $data['photo'] = $request->file('photo')->store('avatars', 'public');
        }

        $user->profile()->updateOrCreate(['user_id' => $user->id], $data);

        return redirect()->route('profile.show')->with('success', 'Profil mis à jour.');
    }
}
