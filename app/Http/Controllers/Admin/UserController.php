<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));

        $users = User::with('profile')->withCount('userSkills')
            ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%")))
            ->latest()->paginate(10)->withQueryString();

        return view('admin.users', compact('users', 'q'));
    }

    public function toggleActive(User $user)
    {
        abort_if($user->id === auth()->id(), 403);
        $user->update(['is_active' => ! $user->is_active]);

        return back()->with('success', 'État du compte mis à jour.');
    }

    public function toggleRole(User $user)
    {
        abort_if($user->id === auth()->id(), 403);
        $user->update(['role' => $user->isAdmin() ? 'student' : 'admin']);

        return back()->with('success', 'Rôle mis à jour.');
    }

    public function destroy(User $user)
    {
        abort_if($user->id === auth()->id(), 403);
        $user->delete();

        return back()->with('success', 'Utilisateur supprimé.');
    }
}
