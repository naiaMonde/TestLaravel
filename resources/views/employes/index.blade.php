@extends('layouts.app')

@section('title', 'Liste des Employés')

@section('content')
    <div class="container">
        <h1>Liste des Employés</h1>
        <table class="table table-bordered">
            <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Poste</th>
            </tr>
        </thead>
        <tbody>
            @foreach($employes as $employe)
                <tr>
                    <td>{{ $employe->id }}</td>
                    <td>{{ $employe->nom }}</td>
                    <td>{{ $employe->email }}</td>
                    <td>{{ $employe->poste }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

