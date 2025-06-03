@extends('base')
@section('title', "Accueil")

@section('content')
<x-header></x-header>
@if(session('success'))
    <div class="container alert alert-success mt-3">
        <p class="text-center fw-bold fs-4">{{ session('success') }}</p>
    </div>
@endif
<main class="mb-5">
    <h3 class="text-center mt-5">Liste des Livres</h3>
    <div class="container-fluid">
        <a href="{{ route('Administrateur.books.create') }}" class="btn btn-primary float-end mb-3">Ajouter un livre</a>
        <table class="table table-striped">
            <thead>
                <tr class="table-dark">
                    <td>Titre</td>
                    <td>Auteur</td>
                    <td>Description</td>
                    <td>Genre</td>
                    <td>Maison d'édition</td>
                    <td>Année de publication</td>
                    <td>Copies totales</td>
                    <td>Copies disponibles</td>
                    <td>Langue</td>
                    <td>Statut</td>
                    <td>Actions</td>
                </tr>
            </thead>
            <tbody>
                @foreach($books as $book)
                <tr>
                    <td>{{ $book->title }}</td>
                    <td>{{ $book->author }}</td>
                    <td>{{ $book->description }}</td>
                    <td>{{ $book->genre }}</td>
                    <td>{{ $book->publisher }}</td>
                    <td>{{ $book->publication_year }}</td>
                    <td>{{ $book->total_copies }}</td>
                    <td>{{ $book->available_copies }}</td>
                    <td>{{ $book->language }}</td>
                    <td>
                        @if($book->status)
                            <span class="badge bg-success">Actif</span>
                        @else
                            <span class="badge bg-danger">Inactif</span>
                        @endif
                    </td>
                    <td>
                        <div class="container d-flex justify-content-center gap-2">
                            <a href="{{ route('Administrateur.books.edit', $book) }}" class="btn btn-primary">Éditer</a>
                            <form action="{{ route('Administrateur.books.destroy', $book) }}" method="post" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce livre ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Supprimer</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</main>

<x-footer></x-footer>
@endsection
