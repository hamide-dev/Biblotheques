@extends('base')
@section('title',"Acceuil")

@section('content')
<x-header></x-header>
@if(session('success'))
<div class="container alert alert-success mt-3">
    <p class="text-center fw-bold fs-4">{{session('success')}}</p>
</div>
@endif
<main class="mb-5">
    <h3 class="text-center mt-5">liste des utilisateurs </h3>
    <div class="container-fluid">
        <a href="{{ route('Administrateur.users.create') }}" class="btn btn-primary float-end mb-3">Ajouter un nouvel utilisateurs </a>
        <table class="table table-striped">
            <thead>
                <tr class="table-dark">
                    <th>Name</th>
                    <th>Email</th>
                    <th>Rôle</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{$user->role}}</td>
                    <td>
                        <div class="container d-flex justify-content-center gap-2">
                            <a href="{{route('Administrateur.users.edit' ,$user)}}" class="btn btn-primary">editer</a>
                            <form action="{{route('Administrateur.users.destroy',$user)}}" method="post" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">delete</button>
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