@extends('base')
@section('title','Se Connecter')
@section('content')

@if($errors->has('error'))
<div class=" container alert alert-danger text-center mt-5 w-50">
    {{ $errors->first('error') }}
</div>
@endif
<form action="{{ route('dologin') }}" method="POST" class="container mt-4">
    @csrf
    <h3 class="text-center mb-4">veuillez vous connecter</h3>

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
        <label for="password">Password</label>
        <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" value="" placeholder="Entrez votre mots de passe" >
        @error('genre')
        <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
        @enderror
    </div>

    <div class="form-group d-flex justify-content-between mt-4">
        <button type="submit" class="btn btn-success">Se Connecter</button>
        <button type="reset" class="btn btn-secondary">Réinitialiser</button>
    </div>
</form>
<div class="container d-flex justify-content-center text-center">
    <p><a href="{{route('new')}}" class="text-primary fs-4 mt-4 text-center">S'inscrire</a></p>
</div>

@endsection