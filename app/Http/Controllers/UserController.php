<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        return view('users.index', [
            'users' => User::query()->latest()->paginate(20),
        ]);
    }

    public function edit(User $user)
    {
        return view('users.form', [
            'user' => $user,
            'roles' => User::ROLES,
        ]);
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user)],
            'role' => ['required', Rule::in(User::ROLES)],
        ]);

        if ($user->email === User::PRIMARY_ADMIN_EMAIL) {
            $data['role'] = User::ROLE_ADMINISTRATEUR;
        }

        $user->update($data);

        return redirect()->route('users.index')->with('status', 'Utilisateur mis a jour.');
    }

    public function destroy(Request $request, User $user)
    {
        abort_if($request->user()->is($user), 403, 'Vous ne pouvez pas supprimer votre propre compte.');
        abort_if($user->email === User::PRIMARY_ADMIN_EMAIL, 403, 'L administrateur principal ne peut pas etre supprime.');

        $user->delete();

        return back()->with('status', 'Utilisateur supprime.');
    }
}
