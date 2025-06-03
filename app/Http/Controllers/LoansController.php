<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\LonsRequest;
use App\Models\Loans;
use App\Models\books;
use App\Models\User;


class LoansController extends Controller
{

    public function index(User $user)
    {
        if ($user->isAdmin()) {
            $loans = Loans::orderBy('created_at', 'desc')->paginate(25);
            return view('Admin.Loans.index', ['loans' => $loans]);
        }
        return redirect()->route('Home');
    }


    public function create()
    {
        $users = User::query();
        $users = $users->where('role', '!=', 'admin')->get();
        $books = books::where('available_copies', '>', 0)->get();
        $loan = new Loans();
        return view('Admin.Loans.form', ['loan' => $loan, 'users' => $users, 'books' => $books]);
    }


    public function store(LonsRequest $request)
    {

        Loans::create($request->validated());

        return to_route('Administrateur.loans.index')->with('success', 'Un nouvel emprunt a été créé.');
    }


    public function edit(Loans $loan, User $user)
    {
        if ($user->isAdmin()) {
            $users = User::query();
            $users = $users->where('role', '!=', 'admin')->get();
            $books = books::all();
            return view('Admin.Loans.form', ['loan' => $loan, 'users' => $users, 'books' => $books]);
        }
        return redirect()->route("Home");
    }


    public function update(LonsRequest $request, Loans $loan, User $user)
    {
        if ($user->isAdmin()) {
            $loan->update($request->validated());
            return to_route('Administrateur.loans.index')->with('success', 'Les informations de l\'emprunt ont été modifiées.');
        }
        return redirect()->route("Home");
    }


    public function destroy(Loans $loan, User $user)
    {
        if ($user->isAdmin()) {
            $loan->delete();
            return to_route('Administrateur.loans.index')->with('success', 'L\'emprunt a été supprimé.');
        }
        return redirect()->route("Home");
    }
}
