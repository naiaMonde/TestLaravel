<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Voiture;

class VehiculeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $voitures = Voiture::all();
        return $voitures;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('voitures.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $newVoiture = $request->validate([
            'marque' => 'required|string',
            'modele' => 'required|string',
            'type' => 'required|string',
            'id_employe' => 'required|integer|exists:employes,id',
        ]);

        Voiture::create($newVoiture);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $voiture = Voiture::findOrFail($id);
        $employe = $voiture->employe()->get();


        return view('voitures.show', compact('voiture', 'employe'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $voiture = Voiture::findOrFail($id);
        $updatedVoiture = $request->validate([
            'marque' => 'required|string',
            'modele' => 'required|string',
            'type' => 'required|string',
            'id_employe' => 'required|integer|exists:employes,id',
        ]);

        $voiture->update($updatedVoiture);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $voiture = Voiture::findOrFail($id);
        $voiture->delete();
    }

    // Ajoute une voiture pour un Employe
    public function createForEmploye($id)
    {
        $employe = \App\Models\Employe::findOrFail($id);
        return view('voitures.create_for_employe', compact('employe'));
    }

}
