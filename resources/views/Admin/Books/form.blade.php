@extends('base')
@section('title', $book->exists ? 'Modifier le Livre' : 'Ajouter un Livre')
@section('content')



<form action="{{ route($book->exists ? 'Administrateur.books.update' : 'Administrateur.books.store', $book) }}" method="POST" class="container mt-4" enctype="multipart/form-data">
    @csrf
    @method($book->exists ? 'PUT' : 'POST')

    <h3 class="text-center mb-4">{{ $book->exists ? 'Modifier le Livre' : 'Ajouter un Livre' }}</h3>

 
    <div class="form-group mb-3">
        <label for="title">Titre du Livre</label>
        <input type="text" id="title" name="title" class="form-control @error('title') is-invalid @enderror"
               value="{{ old('title', $book->title) }}" placeholder="Entrez le titre du livre">
        @error('title')
        <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
        @enderror
    </div>


    <div class="form-group mb-3">
        <label for="author">Auteur</label>
        <input type="text" id="author" name="author" class="form-control @error('author') is-invalid @enderror"
               value="{{ old('author', $book->author) }}" placeholder="Nom de l'auteur">
        @error('author')
        <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
        @enderror
    </div>


    <div class="form-group mb-3">
        <label for="description">Description</label>
        <textarea id="description" name="description" class="form-control @error('description') is-invalid @enderror"
                  rows="3" placeholder="Entrez une description">{{ old('description', $book->description) }}</textarea>
        @error('description')
        <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
        @enderror
    </div>


    <div class="form-group mb-3">
        <label for="genre">Genre</label>
        <input type="text" id="genre" name="genre" class="form-control @error('genre') is-invalid @enderror"
               value="{{ old('genre', $book->genre) }}" placeholder="Exemple : Science Fiction, Roman">
        @error('genre')
        <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
        @enderror
    </div>


    <div class="form-group mb-3">
        <label for="publisher">Maison d'édition</label>
        <input type="text" id="publisher" name="publisher" class="form-control @error('publisher') is-invalid @enderror"
               value="{{ old('publisher', $book->publisher) }}" placeholder="Nom de la maison d'édition">
        @error('publisher')
        <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
        @enderror
    </div>

    <div class="form-group mb-3">
        <label for="publication_year">Année de Publication</label>
        <input type="number" id="publication_year" name="publication_year"
               class="form-control @error('publication_year') is-invalid @enderror"
               value="{{ old('publication_year', $book->publication_year) }}" placeholder="Exemple : 2023">
        @error('publication_year')
        <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
        @enderror
    </div>


    <div class="form-group mb-3">
        <label for="total_copies">Nombre Total de Copies</label>
        <input type="number" id="total_copies" name="total_copies"
               class="form-control @error('total_copies') is-invalid @enderror"
               value="{{ old('total_copies', $book->total_copies) }}" placeholder="Exemple : 10">
        @error('total_copies')
        <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
        @enderror
    </div>


    <div class="form-group mb-3">
        <label for="available_copies">Copies Disponibles</label>
        <input type="number" id="available_copies" name="available_copies"
               class="form-control @error('available_copies') is-invalid @enderror"
               value="{{ old('available_copies', $book->available_copies) }}" placeholder="Exemple : 5">
        @error('available_copies')
        <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
        @enderror
    </div>


    <div class="form-group mb-3">
        <label for="language">Langue</label>
        <input type="text" id="language" name="language" class="form-control @error('language') is-invalid @enderror"
               value="{{ old('language', $book->language) }}" placeholder="Exemple : Français, Anglais">
        @error('language')
        <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
        @enderror
    </div>

    <div class="form-group mb-3">
        <label for="cover_image">Image</label>
        <input type="file" id="cover_image" name="cover_image" class="form-control @error('cover_image') is-invalid @enderror"
               value="{{ old('cover_image', $book->cover_image) }}">
        @error('cover_image')
        <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
        @enderror
    </div>


    <div class="form-group mb-3">
        <label for="status">Statut</label>
        <select id="status" name="status" class="form-control @error('status') is-invalid @enderror">
            <option value="1" {{ old('status', $book->status) == 1 ? 'selected' : '' }}>Actif</option>
            <option value="0" {{ old('status', $book->status) == 0 ? 'selected' : '' }}>Inactif</option>
        </select>
        @error('status')
        <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
        @enderror
    </div>


    <div class="form-group d-flex justify-content-between mt-4">
        <button type="submit" class="btn btn-success">{{ $book->exists ? 'Mettre à jour' : 'Enregistrer' }}</button>
