<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\books;
use App\Http\Requests\BooksRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;


class BookController extends Controller
{

    public function index(User $user)
    {


        if ($user->isAdmin()) {
            $books = books::orderBy('created_at', 'desc')->paginate(25);
            return view('Admin.Books.index', ["books" => $books]);
        }
        return redirect()->route('Home');
    }


    public function create(User $user)
    {
        if ($user->isAdmin()) {
            $book = new books();
            return view('Admin.Books.form', ["book" => $book]);
        }
        return redirect()->route('Home');
    }


    public function store(BooksRequest $request, User $user)
    {
        if ($user->isAdmin()) {
            books::create($this->delete_data(new books(), $request));

            return redirect()->route('Administrateur.books.index')
                ->with('success', 'Le livre a été ajouté avec succès dans la base de données.');
        }
        return redirect()->route('Home');
    }


    public function edit(books $book, User $user)
    {
        if ($user->isAdmin()) {
            return view('Admin.Books.form', ["book" => $book]);
        }
        return redirect()->route('Home');
    }


    public function update(BooksRequest $request, books $book, User $user)
    {
        if ($user->isAdmin()) {
            $book->update($this->delete_data($book, $request));
            return redirect()->route('Administrateur.books.index')
                ->with('success', 'Le livre a été modifié avec succès.');
        }
        return redirect()->route('Home');
    }


    public function destroy(books $book, User $user)
    {
        if ($user->isAdmin()) {
            if ($book->cover_image) {
                Storage::disk('public')->delete($book->cover_image);
            }
            $book->delete();
            return redirect()->route('Administrateur.books.index')
                ->with('success', 'Le livre a été supprimé avec succès.');
        }
        return redirect()->route('Home');
    }


    private function delete_data(books $book, BooksRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('cover_image')) {
            if ($book->cover_image) {
                Storage::disk('public')->delete($book->cover_image);
            }
            $data['cover_image'] = $request->file('cover_image')->store('book', 'public');
        }

        return $data;
    }
}
