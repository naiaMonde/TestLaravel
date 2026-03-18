@extends('layouts.app')

@section('title', 'Profil de ' . $employe->nom)

@section('breadcrumb')
    <a href="/">Accueil</a> / <a href="/employes">Employés</a> / Profil
@endsection

@section('content')
    <h2>Profil Employé</h2>
    
    <div class="info-box">
        <p><strong>Nom :</strong> {{ $employe->nom }}</p>
        <p><strong>Prénom :</strong> {{ $employe->prenom }}</p>
        <p><strong>Email :</strong> {{ $employe->email }}</p>
        <p><strong>NbVoitures :</strong> {{ $employe->countVoitures() }}</p>
    </div>

    <h3>Activité</h3>
    <p><strong>Statut :</strong> {{ $employe->getStatut() }}</p>

    <div> 
        <h3>Voitures :</h3> 
        <form action="{{ route('employes.check', $employe->id) }}" method="GET"> 
            <input type="text" name="modele" placeholder="Modèle à chercher"> 
            <button type="submit">Vérifier</button>
            <span> 
    @if(request()->has('modele')) 
{{ $employe->checkModele(request('modele')) ? 'YES' : 'NO' }} 
    @else 
YES/NO 
    @endif 
</span> 
        </form> 
    </div>
    <ul> 
        @for($i = 0; $i < $employe->countVoitures(); $i++) 
            <li> 
                <strong>Voiture {{ $i + 1 }}</strong> 
                <a href="{{ route('voitures.show', $employe->voitures[$i]->id) }}"> Voir </a> 
            </li> 
        @endfor 
    </ul>
@endsection
