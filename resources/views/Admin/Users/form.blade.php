@extends('base')
@section('title',$user->exists ? 'Modifier le Livre' : 'Ajouter un Livre')
@section('content')
<form action="{{ route( $user->exists ? 'Administrateur.users.update':'Administrateur.users.store' ,$user) }}" method="POST" class="container mt-4">
    @csrf
    @method($user->exists ? 'PUT': 'POST')
    <h3 class="text-center mb-4">{{ $user->exists ? 'Modifier un utilisateur' : 'Ajouter un utilisateur' }}</h3>
    <div class="form-group mb-3">
        <label for="name">Nom</label>
        <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name',$user->name) }}" placeholder="Entrez votre nom">
        @error('name')
        <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
        @enderror
    </div>


    <div class="form-group mb-3">
        <label for="Email">Email</label>
        <input type="email" id="Email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email',$user->email) }}" placeholder="entrez votre email">
        @error('email')
        <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
        @enderror
    </div>


    <div class="form-group mb-3">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" value="" placeholder="Entrez votre mots de passe">
        @error('genre')
        <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
        @enderror
    </div>

    @if($user->exists)
    <div class="form-group mb-3">
        <label for="role">Rôle</label>
        <input type="text" id="password" name="role" class="form-control @error('role') is-invalid @enderror" value="{{$user->role}}">
        @error('role')
        <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
        @enderror
    </div>
    @endif

    <div class="form-group d-flex justify-content-between mt-4">
        <button type="submit" class="btn btn-success">{{ $user->exists  ? 'Mettre à jour' : 'Enregistrer' }}</button>
        <button type="reset" class="btn btn-secondary">Réinitialiser</button>
    </div>
</form>

@endsection