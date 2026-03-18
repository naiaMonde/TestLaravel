@extends('layouts.app')

@section('title', 'Liste des employés')

@section('breadcrumb')
    <a href="/~iirazoqui001/testlaravel/public/">Accueil</a> / Liste des employés
@endsection

@section('content')
    <h2>Liste des employés</h2>
    <table border="1">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Email</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($employes as $employe)
            <tr>
                <td>{{ $employe->nom }}</td>
                <td>{{ $employe->prenom }}</td>
                <td>{{ $employe->email }}</td>
                <td>
                    <a href="{{ route('employes.show', $employe->id) }}">Voir</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection
