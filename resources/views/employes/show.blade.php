{{-- resources/views/employes/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Détail Employé')

@section('content')
    <div class="container">
        <h1>{{ $employe->prenom }} {{ $employe->nom }}</h1>
        <p>Email : {{ $employe->email }}</p>
        <p>Statut : {{ $employe->getStatus($employe->id) }}</p>

        <h2>Voitures ({{ $nbVoitures }})</h2>

        @if($voitures->isEmpty())
            <p>Aucune voiture.</p>
        @else
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Modèle</th>
                        <th>Places</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($voitures as $voiture)
                        <tr>
                            <td>{{ $voiture->id }}</td>
                            <td>{{ $voiture->modele }}</td>
                            <td>{{ $voiture->nb_places }}</td>
                            <td>
                                <a href="{{ route('voiture.show', $voiture->id) }}" class="btn btn-primary">Voir</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        <a href="{{ route('employes.index') }}" class="btn btn-primary">Retour</a>
    </div>
@endsection