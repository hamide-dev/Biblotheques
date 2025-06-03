<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\loginRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\NewAccountRequest;


class loginController extends Controller
{
    public function login()
    {
        return view('Login.form');
    }

    public function dologin(loginRequest $request)
    {

        if(Auth::attempt($request->validated())){
            $request->session()->regenerate();
            return redirect()->intended(route('Administrateur.books.index'));
        }
        return to_route('login')->withErrors(['error'=>'Votre nom d\'utilisateur ou votre mot de passe est incorrect.']);
    }

    public function logout()
    {
        Auth::logout();
        return to_route('login');
    }

    public function new_account()
    {
        return view('login.new_account');
    }

    public function sig_in(NewAccountRequest $request)
    {
        $validatedData = $request->validated();
        $validatedData['password'] = Hash::make($validatedData['password']);
        User::create($request->validated());
        return redirect()->route('Home')->with('success','votre compte à bien ete creer avec succes ');
    }
}




