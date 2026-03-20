@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <h1>Ce formulaire n'est pas fonctionnelle</h1>

    <h2>{{ $employe->prenom }} {{ $employe->nom }} n'a pas de voiture</h2>

    <form action="" method="POST">
        @csrf

        <div class="mb-3">
            <label>Modèle</label>
            <input type="text" name="modele" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Nombre de places</label>
            <input type="number" name="nb_places" class="form-control" required min="1">
        </div>

        <button type="submit" class="btn btn-success">Enregister</button>
    </form>

    <br>

    <a href="{{ route('employes.index') }}" class="btn btn-primary">Retour</a>

</div>
@endsection