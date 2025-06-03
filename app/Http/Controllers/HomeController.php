<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\books;
use App\Http\Requests\searchRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class HomeController extends Controller
{
    public function index(searchRequest $request , User $user)
    {
        /* $user::create([
            'name' => 'admin',
            'email' => 'admin@gmail.com',
            'role'=> 'admin',
            'password' => Hash::make('123456'),
        ]) ; */

        $query = books::query();

        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where('title', 'like', '%' . $search . '%');
        }

        $books = $query->paginate(16);

        return view('vues.home', ['books' => $books]);
    }

    public function show(String $slug, books $book)
    {
        if ($slug !== $book->getSlug()) {
            return to_route('show', ['slug' => $book->getSlug(), 'book' => $book]);
        }
        return view('vues.show', ['book' => $book]);
    }
}
