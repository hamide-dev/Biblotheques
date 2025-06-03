@extends('base')
@section('title', 'Bibliothèques')
@section('content')

<x-header></x-header>

<main class="container my-5">
    <div class="container ">
        <form action="{{ url()->current() }}" method="GET" class="float-end">
            <div class="container d-flex justify-content-center">
                <input type="text" name="search" class="form-control w-100 border-3 border-dark" placeholder="Rechercher">
                <button type="submit" class="btn btn-primary ms-2">Rechercher</button>
            </div>
        </form>
    </div>
    <h1 class="text-center mb-5 display-4 fw-bold text-primary">Liste des Livres</h1>
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        @foreach($books as $book)
        <div class="col">
            <div class="card h-100 shadow-lg border-0 rounded-lg overflow-hidden">

                <div class="card-header bg-light p-0 overflow-hidden">
                    @if($book->cover_image)
                    <img src="/storage/{{$book->cover_image}}" alt="Image de couverture" class="img-fluid w-100" style="height: 300px; object-fit: cover;">
                    @else
                    <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 300px;">
                        <span class="h5">Pas d'image disponible</span>
                    </div>
                    @endif
                </div>


                <div class="card-body p-4">
                    <h5 class="card-title fw-bold text-dark mb-3">{{ $book->title }}</h5>
                    <h6 class="card-subtitle mb-3 text-muted">Auteur : {{ $book->author }}</h6>
                    <p class="card-text text-secondary mb-2">Genre : {{ $book->genre }}</p>
                    <p class="card-text text-secondary mb-2">
                        Copies disponibles : <span class="fw-bold">{{ $book->available_copies }} / {{ $book->total_copies }}</span>
                    </p>
                    <p class="card-text mb-3">
                        Statut :
                        @if($book->status)
                        <span class="badge bg-success p-2 fs-6">Disponible</span>
                        @else
                        <span class="badge bg-danger p-2 fs-6">Indisponible</span>
                        @endif
                    </p>
                </div>


                <div class="card-footer bg-white border-0 p-4">
                    <div class="d-grid gap-2">
                        <a href="{{ route('show', ['slug' => $book->getSlug(), 'book' => $book]) }}" class="btn btn-primary btn-lg shadow-sm">
                            Plus d'informations <i class="fas fa-arrow-right ms-2"></i>
                        </a>
                        <a href="{{ route('Administrateur.loans.create') }}" class="btn btn-outline-primary btn-lg shadow-sm">
                            emprunter ce livre <i class="fas fa-plus ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</main>

<x-footer></x-footer>

@endsection