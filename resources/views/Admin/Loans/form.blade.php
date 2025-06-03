@extends('base')
@section('title', $loan->exists ? 'Modifier un Emprunt' : 'Créer un Emprunt')
@section('content')

<x-header></x-header>

<div class="container mt-5">
    <h3 class="text-center">{{ $loan->exists ? 'Modifier un Emprunt' : 'Créer un Emprunt' }}</h3>
    <form action="{{ $loan->exists ? route('Administrateur.loans.update', $loan) : route('Administrateur.loans.store') }}" method="POST" class="mt-4">
        @csrf
        @if($loan->exists)
        @method('PUT')
        @endif


        <div class="form-group mb-3">
            <div class="form-group mb-3">
                <label for="user_id">Utilisateur</label>
                @if(auth::user()->role ==="admin")
                <select name="user_id" id="user_id" class="form-control">
                    <option value="">-- Sélectionnez un livre --</option>
                    @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ old('book_id', $loan->book_id ?? '') == $user->id ? 'selected' : '' }}>
                        {{ $user->name }}
                    </option>
                    @endforeach
                </select>
                @else
                <input type="text" class="form-control" value="{{ auth()->user()->name }}" readonly>
                <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">
                @endif

            </div>

            @error('user_id')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
            @enderror
        </div>


        <div class="form-group mb-3">
            <label for="book_id">Livre</label>
            <select name="book_id" id="book_id" class="form-control @error('book_id') is-invalid @enderror">
                <option value="">-- Sélectionnez un livre --</option>
                @foreach($books as $book)
                <option value="{{ $book->id }}" {{ old('book_id', $loan->book_id ?? '') == $book->id ? 'selected' : '' }}>
                    {{ $book->title }}
                </option>
                @endforeach
            </select>
            @error('book_id')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
            @enderror
        </div>


        <div class="form-group mb-3">
            <label for="borrowed_at">Date d'emprunt</label>
            <input type="date" id="borrowed_at" name="borrowed_at" class="form-control @error('borrowed_at') is-invalid @enderror"
                value="{{ old('borrowed_at', $loan->borrowed_at ?? '') }}" required>
            @error('borrowed_at')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
            @enderror
        </div>


        <div class="form-group mb-3">
            <label for="due_date">Date de retour prévue</label>
            <input type="date" id="due_date" name="due_date" class="form-control @error('due_date') is-invalid @enderror"
                value="{{ old('due_date', $loan->due_date ?? '') }}" required>
            @error('due_date')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
            @enderror
        </div>


        @if($loan->exists)
        <div class="form-group mb-3">
            <label for="returned_at">Date de retour effective</label>
            <input type="date" id="returned_at" name="returned_at" class="form-control @error('returned_at') is-invalid @enderror"
                value="{{ old('returned_at', $loan->returned_at ?? '') }}">
            @error('returned_at')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
            @enderror
        </div>
        @endif


        <button type="submit" class="btn btn-{{ $loan->exists ? 'primary' : 'success' }}">
            {{ $loan->exists ? 'Modifier' : 'Créer' }}
        </button>
    </form>
</div>

<x-footer></x-footer>
@endsection