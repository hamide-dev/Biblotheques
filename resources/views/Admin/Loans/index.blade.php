@extends('base')
@section('title', "Liste des Emprunts")

@section('content')
<x-header></x-header>
@if(session('success'))
    <div class="container alert alert-success mt-3">
        <p class="text-center fw-bold fs-4">{{ session('success') }}</p>
    </div>
@endif
<main class="mb-5">
    <h3 class="text-center mt-5">Liste des Emprunts</h3>
    <div class="container-fluid">
        <a href="{{ route('Administrateur.loans.create') }}" class="btn btn-primary float-end mb-3">Ajouter un emprunt</a>
        <table class="table table-striped">
            <thead>
                <tr class="table-dark">
                    <td>#</td>
                    <td>Utilisateur</td>
                    <td>Livre</td>
                    <td>Date d'emprunt</td>
                    <td>Date de retour prévue</td>
                    <td>Date de retour réelle</td>
                    <td>Status</td>
                    <td>Actions</td>
                </tr>
            </thead>
            <tbody>
                @foreach($loans as $loan)
                <tr>
                    <td>{{ $loan->id }}</td>
                    <td>{{ $loan->user->name }}</td>
                    <td>{{ $loan->book->title }}</td>
                    <td>{{ $loan->borrowed_at }}</td>
                    <td>{{ $loan->due_date }}</td>
                    <td>{{ $loan->returned_at ?? 'Non retourné' }}</td>
                    <td>
                        @if($loan->returned_at)
                            <span class="badge bg-success">Terminé</span>
                        @else
                            <span class="badge bg-warning">En cours</span>
                        @endif
                    </td>
                    <td>
                        <div class="container d-flex justify-content-center gap-2">
                            <a href="{{ route('Administrateur.loans.edit', $loan->id) }}" class="btn btn-primary">Éditer</a>
                            <form action="{{ route('Administrateur.loans.destroy', $loan->id) }}" method="post" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet emprunt ?')">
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
