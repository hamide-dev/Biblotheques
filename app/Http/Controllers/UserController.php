<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Requests\UserRequest;
use App\Http\Requests\UserRequestUpdate;

class UserController extends Controller
{

    public function index(User $user)
    {
        if ($user->isAdmin()) {
            $user = User::query();
            $users = $user->orderBy('created_at', 'desc')->where('role', '!=', 'admin')->paginate(25);
            return view('Admin.Users.index', ['users' => $users]);
        }
        return redirect()->route('Home');
    }


    public function create()
    {
        $user = new User();

        if ($user->isAdmin()) {
            return view('Admin.Users.form', ["user" => $user]);
        }
        return redirect()->route('Home');
    }


    public function store(UserRequest $request, User $user)
    {
        if ($user->isAdmin()) {
            $user::create($request->validated());
            return to_route('Administrateur.users.index')->with('success', 'un nouvel utilisateur à été creer ');
        }
        return redirect()->route('Home');
    }


    public function edit(User $user)
    {
        if ($user->isAdmin()) {
            return view('Admin.Users.form', ['user' => $user]);
        }
        return redirect()->route('Home');
    }


    public function update(UserRequestUpdate $request, User $user)
    {
        if ($user->isAdmin()) {
            $user->update($request->validated());
            return to_route('Administrateur.users.index')->with('success', ' les information de cette utilisateur on été Modifié');
        }
        return redirect()->route('Home');
    }


    public function destroy(User $user)
    {
        if ($user->isAdmin()) {
            $user->delete();
            return to_route('Administrateur.users.index')->with('success', 'l\'utilisateur à été supprimé');
        }
        return redirect()->route('Home');

    }
}
