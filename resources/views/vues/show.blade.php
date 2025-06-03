@extends('base')
@section('title', 'Détails du Livre - Bibliothèque')
@section('content')

<x-header></x-header>

<main class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <h1 class="text-center fw-bold mb-4 display-4 text-primary">{{ $book->title }}</h1>

            <div class="card shadow-lg border-0 rounded-lg overflow-hidden">
                <div class="row g-0">

                    <div class="col-md-4 d-flex align-items-center justify-content-center p-3 bg-light">
                        @if($book->cover_image)
                        <img src="/storage/{{ $book->cover_image }}" alt="Image de couverture" class="img-fluid rounded" style="max-height: 300px;">
                        @else
                        <div class="text-center text-secondary">
                            <i class="fas fa-book fa-5x"></i>
                            <p class="mt-2">Pas d'image disponible</p>
                        </div>
                        @endif
                    </div>

 
                    <div class="col-md-8">
                        <div class="card-body p-4">
                            <table class="table table-striped mb-0">
                                <tbody>
                                    <tr>
                                        <th scope="row" class="text-secondary">Auteur</th>
                                        <td class="fw-bold">{{ $book->author }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row" class="text-secondary">Titre</th>
                                        <td class="fw-bold">{{ $book->title }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row" class="text-secondary">Genre</th>
                                        <td class="fw-bold">{{ $book->genre }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row" class="text-secondary">Description</th>
                                        <td>{{ $book->description ?? 'Non spécifiée' }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row" class="text-secondary">Année de Publication</th>
                                        <td>{{ $book->publication_year ?? 'Non spécifiée' }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row" class="text-secondary">Maison d'édition</th>
                                        <td>{{ $book->publisher }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row" class="text-secondary">Langue</th>
                                        <td>{{ $book->language ?? 'Non spécifiée' }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row" class="text-secondary">Copies Disponibles</th>
                                        <td>{{ $book->available_copies }} / {{ $book->total_copies }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row" class="text-secondary">Statut</th>
                                        <td>
                                            @if($book->status)
                                            <span class="badge bg-success p-2">Disponible</span>
                                            @else
                                            <span class="badge bg-danger p-2">Indisponible</span>
                                            @endif
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-4">
                <a href="{{ route('Administrateur.books.index') }}" class="btn btn-outline-primary btn-lg">
                    <i class="fas fa-arrow-left me-2"></i> Retour à la liste
                </a>
            </div>
        </div>
    </div>
</main>

<x-footer></x-footer>

@endsection