@extends('base')
@section('title','Se Connecter')
@section('content')
<form action="{{ route('sign up') }}" method="POST" class="container mt-4">
    @csrf
    <h3 class="text-center mb-4">S'inscrire</h3>

    <div class="form-group mb-3">
        <label for="name">Nom</label>
        <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('title') }}" placeholder="Entrez votre nom" >
        @error('name')
        <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
        @enderror
    </div>

    <div class="form-group mb-3">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="Entrez votre email" >
        @error('email')
        <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
        @enderror
    </div>


    <div class="form-group mb-3">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" value="" placeholder="Entrez votre mots de passe" >
        @error('genre')
        <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
        @enderror
    </div>

    <div class="form-group d-flex justify-content-between mt-4">
        <button type="submit" class="btn btn-success">inscrivez vous</button>
        <button type="reset" class="btn btn-secondary">Réinitialiser</button>
    </div>
</form>

@endsection