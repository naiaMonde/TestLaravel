@extends('layouts.app')

@section('title', 'Détail Employé')

@section('content')

@if(session('bus_warning'))
    <div class="alert alert-danger fw-bold">
        {{ session('bus_warning') }}
    </div>
@endif

<div class="container">
    <h1>Voitures {{ $voiture->modele }}</h1>
    <p>id : {{ $voiture->id }}</p>
    <p>nombre de places : {{ $voiture->nb_places }}</p>

    <div>
        @foreach($employe as $emp)
        <p>{{$emp->nom}}</p>
        <p>{{$emp->prenom}}</p>
        <a href="{{ route('employes.show', $emp->id) }}" class="btn btn-primary">Retour</a>
    </div>
@endforeach
    
</div>
@endsection